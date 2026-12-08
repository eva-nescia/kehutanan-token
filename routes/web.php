<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Indicator;
use Illuminate\Support\Str;

Route::get('/', function () {
    return view('home', ['indicators' => Indicator::all()]);
})->name('home');

Route::get('/indikator/{indicator}', function (Request $request, Indicator $indicator) {
    $datasets = $indicator->datasets()->orderByDesc('year')->get();

    $tabs = $datasets->pluck('tab_label')->unique()->values();
    $activeTab = $request->query('tab', $tabs->first());
    if (! $tabs->contains($activeTab)) {
        $activeTab = $tabs->first();
    }

    $tablesByTab = [];
    foreach ($tabs as $tab) {
        $tabItems = $datasets->where('tab_label', $tab);
        $tabYears = $tabItems->pluck('year')->unique()->sortDesc()->values();
        $byYear = [];

        foreach ($tabYears as $y) {
            $ds = $tabItems->firstWhere('year', $y);
            $byYear[$y] = [
                'caption' => $ds->caption,
                'table' => $ds->buildTable(),
            ];
        }

        $tablesByTab[$tab] = [
            'years' => $tabYears,
            'byYear' => $byYear,
        ];
    }

    $years = collect($tablesByTab[$activeTab]['years'] ?? []);
    $year = (int) $request->query('tahun', $years->first());
    if (! $years->contains($year)) {
        $year = $years->first();
    }

    $activeSlice = $tablesByTab[$activeTab]['byYear'][$year] ?? null;
    $activeDataset = $datasets->where('tab_label', $activeTab)->firstWhere('year', $year);
    $table = $activeSlice['table'] ?? null;

    return view('details', compact(
        'indicator',
        'tabs',
        'activeTab',
        'years',
        'year',
        'activeDataset',
        'table',
        'tablesByTab'
    ));
})->name('indikator.show');

Route::get('/indikator/{indicator}/unduh', function (Request $request, Indicator $indicator) {
    $datasets = $indicator->datasets()->orderByDesc('year')->get();
    $tab = $request->query('tab', $datasets->first()?->tab_label);
    $year = (int) $request->query('tahun', $datasets->where('tab_label', $tab)->max('year'));

    $dataset = $datasets->where('tab_label', $tab)->firstWhere('year', $year) ?? $datasets->first();
    abort_unless($dataset, 404);

    $table = $dataset->buildTable();
    $filename = str($indicator->title)->slug() . "-{$dataset->year}.csv";

    return response()->streamDownload(function () use ($table) {
        $out = fopen('php://output', 'w');
        fputcsv($out, array_column($table['leaves'], 'label'));
        foreach ($table['rows'] as $row) {
            fputcsv($out, array_map(fn ($col) => $row[$col['key']] ?? '', $table['leaves']));
        }
        fclose($out);
    }, $filename, ['Content-Type' => 'text/csv']);
})->name('indikator.download');

Route::get('/katalog', function (Request $request) {
    $q = $request->query('q');
    $indicators = Indicator::when($q, fn ($query) => $query->where('name', 'like', "%{$q}%"))->get();
    return view('katalog', compact('indicators'));
})->name('katalog');

Route::permanentRedirect('/forestix', '/');
Route::permanentRedirect('/statistik', '/');

Route::get('/indikator/{indicator}/unduh', function (Indicator $indicator) {
    $path = public_path('downloads/' . $indicator->id . '.csv');
    abort_unless(file_exists($path), 404);

    return response()->download(
        $path,
        Str::slug($indicator->name) . '.csv',
        ['Content-Type' => 'text/csv; charset=UTF-8']
    );
})->name('indikator.unduh');