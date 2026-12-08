<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IndicatorDataset extends Model
{
    protected $fillable = [
        'indicator_id',
        'tab_label',
        'year',
        'caption',
        'columns',
        'rows',
    ];

    protected $casts = [
        'columns' => 'array',
        'rows' => 'array',
    ];

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(Indicator::class);
    }

    public function buildTable(): array
    {
        $tree = $this->columns ?? [];
        $maxDepth = $this->getDepth($tree);
        $headerRows = array_fill(0, max($maxDepth, 1), []);
        $leaves = [];
        $grandGroups = [];

        $this->flattenHeaders($tree, 0, $maxDepth, $headerRows, $leaves, $grandGroups);

        // Resolve rows (including any 'sum_of' computed columns)
        $resolvedRows = [];
        $colTotals = array_fill_keys(array_column($leaves, 'key'), 0.0);

        foreach ($this->rows ?? [] as $rawRow) {
            $row = $rawRow;
            foreach ($leaves as $col) {
                $key = $col['key'];
                if (isset($col['sum_of']) && is_array($col['sum_of'])) {
                    $row[$key] = collect($col['sum_of'])->sum(fn ($k) => (float) ($row[$k] ?? 0));
                }
                if (! empty($col['sum'])) {
                    $colTotals[$key] += (float) ($row[$key] ?? 0);
                }
            }
            $resolvedRows[] = $row;
        }

        // Compute max per bar-enabled column
        $barMax = [];
        foreach ($leaves as $col) {
            if (! empty($col['bar'])) {
                $key = $col['key'];
                $barMax[$key] = collect($resolvedRows)->max(fn ($r) => (float) ($r[$key] ?? 0)) ?: 1;
            }
        }

        // Resolve Grand Total group spans if any column groups set 'grand_total' => true
        $hasGrandTotal = collect($grandGroups)->contains(fn ($g) => ! empty($g['grand_total']));
        $grandCells = [];
        if ($hasGrandTotal) {
            $labelSpan = 0;
            foreach ($leaves as $col) {
                if (empty($col['sum']) && empty($col['grand_group'])) {
                    $labelSpan++;
                } else {
                    break;
                }
            }
            if ($labelSpan > 0) {
                $grandCells[] = ['label' => 'Grand Total', 'colspan' => $labelSpan, 'is_label' => true];
            }

            $visitedGroups = [];
            foreach ($leaves as $idx => $col) {
                if ($idx < $labelSpan) {
                    continue;
                }
                $grpId = $col['grand_group'] ?? null;
                if ($grpId !== null) {
                    if (isset($visitedGroups[$grpId])) {
                        continue;
                    }
                    $visitedGroups[$grpId] = true;
                    $grp = $grandGroups[$grpId];
                    $grpSum = collect($grp['leaf_keys'])->sum(fn ($k) => $colTotals[$k] ?? 0);
                    $grandCells[] = [
                        'value' => $grpSum,
                        'decimals' => $col['decimals'] ?? 0,
                        'colspan' => count($grp['leaf_keys']),
                        'is_label' => false,
                    ];
                } else {
                    $grandCells[] = [
                        'value' => $colTotals[$col['key']] ?? 0,
                        'decimals' => $col['decimals'] ?? 0,
                        'colspan' => 1,
                        'is_label' => false,
                    ];
                }
            }
        }

        return [
            'headerRows' => $headerRows,
            'leaves' => $leaves,
            'rows' => $resolvedRows,
            'barMax' => $barMax,
            'hasFooter' => collect($leaves)->contains(fn ($c) => ! empty($c['sum'])),
            'colTotals' => $colTotals,
            'grandCells' => $grandCells,
        ];
    }

    private function getDepth(array $nodes): int
    {
        $max = 0;
        foreach ($nodes as $node) {
            $d = isset($node['children']) ? 1 + $this->getDepth($node['children']) : 1;
            $max = max($max, $d);
        }
        return $max;
    }

    private function countLeaves(array $node): int
    {
        if (! isset($node['children'])) {
            return 1;
        }
        return array_sum(array_map(fn ($c) => $this->countLeaves($c), $node['children']));
    }

    private function collectLeafKeys(array $node): array
    {
        if (! isset($node['children'])) {
            return [$node['key']];
        }
        $keys = [];
        foreach ($node['children'] as $child) {
            $keys = array_merge($keys, $this->collectLeafKeys($child));
        }
        return $keys;
    }

    private function flattenHeaders(
        array $nodes,
        int $depth,
        int $maxDepth,
        array &$headerRows,
        array &$leaves,
        array &$grandGroups,
        ?string $activeGrandGroup = null
    ): void {
        foreach ($nodes as $node) {
            if (isset($node['children'])) {
                $grpId = $activeGrandGroup;
                if (! empty($node['grand_total'])) {
                    $grpId = uniqid('grp_');
                    $grandGroups[$grpId] = [
                        'grand_total' => true,
                        'leaf_keys' => $this->collectLeafKeys($node),
                    ];
                }

                $headerRows[$depth][] = [
                    'label' => $node['group'],
                    'colspan' => $this->countLeaves($node),
                    'rowspan' => 1,
                    'align' => 'center',
                ];

                $this->flattenHeaders($node['children'], $depth + 1, $maxDepth, $headerRows, $leaves, $grandGroups, $grpId);
            } else {
                $node['grand_group'] = $activeGrandGroup;
                $headerRows[$depth][] = [
                    'label' => $node['label'],
                    'colspan' => 1,
                    'rowspan' => $maxDepth - $depth,
                    'align' => $node['align'] ?? (($node['type'] ?? '') === 'number' ? 'right' : 'left'),
                ];
                $leaves[] = $node;
            }
        }
    }
}