@extends('layouts.app')

@section('content')
  <main class="max-w-7xl mx-auto px-6 py-8 space-y-8">
    <!-- Breadcrumb & Back Link -->
    <div class="flex flex-wrap items-center justify-between gap-4">
      <nav class="flex items-center gap-2 text-xs text-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-primary font-medium">Beranda</a>
        <span>/</span>
        <a href="{{ route('katalog') }}" class="hover:text-primary font-medium">Katalog Data</a>
        <span>/</span>
        <span class="text-primary font-semibold">{{ $indicator->name }}</span>
      </nav>
    </div>

    <!-- Title Banner -->
    <section class="bg-surface-container-lowest border border-outline-variant/100 rounded-2xl p-6 shadow-sm">
      <div class="flex flex-wrap items-center gap-2 mb-3">
        <span class="bg-primary text-on-primary text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded">Data Resmi</span>
        <span class="text-xs text-on-surface-variant font-mono">Data per: {{ $indicator->data_period }}</span>
      </div>
      <h1 class="text-2xl md:text-3xl font-extrabold text-primary tracking-tight">
        {{ $indicator->name }}
      </h1>
      <div class="mt-4 pt-3 border-t border-outline-variant/100 flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-[16px] text-secondary">menu_book</span>
        <span>Sumber Resmi: <strong class="text-primary font-semibold">{{ $indicator->source_name }}</strong></span>
      </div>
    </section>

    <div class="bg-surface-container-lowest border border-outline-variant/100 rounded-xl p-4">
      <span class="text-[11px] font-bold uppercase text-on-surface-variant">{{ $indicator->name }}</span>
      <div class="text-2xl font-extrabold text-primary mt-1 font-mono">{{ $indicator->value }} {{ $indicator->unit }}</div>
      <span class="text-xs text-secondary font-medium">Data per: {{ $indicator->data_period }}</span>
    </div>

@if ($activeDataset && $table)
    <section class="bg-surface-container-lowest border border-outline-variant/100 rounded-2xl p-6 shadow-sm">
      <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="space-y-2">
          <h2 id="rincian-heading" class="text-lg font-bold text-primary">Rincian {{ $activeTab }}</h2>

          @if ($tabs->count() > 1)
          <div id="dataset-tabs" class="inline-flex flex-wrap gap-1.5 p-1 rounded-xl bg-surface-container-low border border-outline-variant/60">
            @foreach ($tabs as $tab)
              <button
                type="button"
                data-tab="{{ $tab }}"
                class="dataset-tab px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $tab === $activeTab ? 'bg-primary text-on-primary shadow-xs' : 'text-on-surface-variant hover:text-primary' }}"
              >
                {{ $tab }}
              </button>
            @endforeach
          </div>
          @endif
        </div>

        <div class="flex items-center gap-2 text-sm">
          <label for="tahun" class="text-on-surface-variant">Tahun</label>
          <select id="tahun" name="tahun" class="border border-outline-variant rounded-lg pl-3 pr-8 py-1.5 bg-white text-on-surface">
            @foreach ($years as $y)
              <option value="{{ $y }}" @selected($y == $year)>{{ $y }}</option>
            @endforeach
          </select>
        </div>
      </div>

      @php
        $isGrouped = count($table['headerRows']) > 1;
      @endphp

      <div id="table-wrapper" class="overflow-x-auto {{ $isGrouped ? 'rounded-xl border border-outline-variant' : '' }}">
        <table id="dataset-table" class="w-full {{ $isGrouped ? 'text-xs border-collapse' : 'text-sm' }}">
          <thead id="dataset-thead" class="{{ $isGrouped ? 'bg-primary text-on-primary font-semibold' : 'text-xs uppercase text-on-surface-variant border-b border-outline-variant' }}">
            @foreach ($table['headerRows'] as $hRow)
              <tr>
                @foreach ($hRow as $th)
                  <th
                    colspan="{{ $th['colspan'] }}"
                    rowspan="{{ $th['rowspan'] }}"
                    class="{{ $isGrouped ? 'border border-white/15 px-3 py-2 whitespace-nowrap' : 'py-2' }} text-{{ $th['align'] }}"
                  >
                    {{ $th['label'] }}
                  </th>
                  @if (! empty($th['bar']))
                    <th class="py-2 pl-4 w-5/12"></th>
                  @endif
                @endforeach
              </tr>
            @endforeach
          </thead>

          <tbody id="dataset-tbody" class="divide-y divide-outline-variant/30">
            @foreach ($table['rows'] as $row)
              <tr class="hover:bg-surface-container-low/50">
                @foreach ($table['leaves'] as $col)
                  @php
                    $val = $row[$col['key']] ?? '';
                    $isNum = ($col['type'] ?? '') === 'number';
                    $dec = $col['decimals'] ?? 0;
                    $align = $col['align'] ?? ($isNum ? 'right' : 'left');
                    $hasBar = ! empty($col['bar']) && $isNum;
                  @endphp

                  @if ($hasBar)
                    @php
                      $numVal = (float) $val;
                      $max = $table['barMax'][$col['key']] ?? 1;
                      $pct = $numVal > 0 ? max(($numVal / $max) * 100, 0.5) : 0;
                    @endphp
                    <td class="py-1.5 text-right font-mono">{{ number_format($numVal, $dec, ',', '.') }}</td>
                    <td class="py-1.5 pl-4 w-5/12">
                      <div class="h-3 rounded bg-surface-container-low overflow-hidden">
                        <div class="h-3 rounded bg-primary" style="width: {{ number_format($pct, 2, '.', '') }}%"></div>
                      </div>
                    </td>
                  @else
                    <td class="{{ $isGrouped ? 'px-3 py-2' : 'py-1.5 pr-3' }} text-{{ $align }} {{ $isNum ? 'font-mono' : 'text-on-surface-variant' }} {{ ! empty($col['bold']) ? 'font-bold text-primary bg-surface-container-low/50' : '' }} whitespace-nowrap">
                      {{ $isNum ? number_format((float) $val, $dec, ',', '.') : $val }}
                    </td>
                  @endif
                @endforeach
              </tr>
            @endforeach
          </tbody>

          <tfoot id="dataset-tfoot" class="{{ $isGrouped ? 'bg-primary text-on-primary font-bold' : 'border-t border-outline-variant font-bold text-primary' }} {{ $table['hasFooter'] ? '' : 'hidden' }}">
            @if ($table['hasFooter'])
              <tr>
                @php
                  $firstSumIdx = collect($table['leaves'])->search(fn ($c) => ! empty($c['sum']));
                @endphp
                @if ($firstSumIdx > 0)
                  <td colspan="{{ $firstSumIdx }}" class="{{ $isGrouped ? 'border border-white/15 px-3 py-2.5' : 'py-2' }}">Total</td>
                @endif

                @foreach ($table['leaves'] as $idx => $col)
                  @continue($idx < $firstSumIdx)
                  <td class="{{ $isGrouped ? 'border border-white/15 px-3 py-2.5' : 'py-2' }} text-right font-mono">
                    @if (! empty($col['sum']))
                      {{ number_format($table['colTotals'][$col['key']] ?? 0, $col['decimals'] ?? 0, ',', '.') }}
                    @endif
                  </td>
                  @if (! empty($col['bar']))
                    <td></td>
                  @endif
                @endforeach
              </tr>

              @if (! empty($table['grandCells']))
                <tr>
                  @foreach ($table['grandCells'] as $gc)
                    <td
                      colspan="{{ $gc['colspan'] }}"
                      class="border border-white/15 px-3 py-2.5 {{ $gc['is_label'] ? 'text-left' : 'text-center font-mono' }}"
                    >
                      {{ $gc['is_label'] ? $gc['label'] : number_format((float) $gc['value'], $gc['decimals'], ',', '.') }}
                    </td>
                  @endforeach
                </tr>
              @endif
            @endif
          </tfoot>
        </table>
      </div>

      <p class="mt-3 text-xs text-on-surface-variant">
        Sumber: {{ $indicator->source_name }}. <span id="dataset-caption">{{ $activeDataset->caption ?? ($isGrouped ? 'Geser tabel ke samping untuk melihat seluruh kolom.' : '') }}</span>
      </p>
    </section>
    @endif

    <!-- Right Sticky Action Panel -->
    <aside id="unduh" class="lg:col-span-4 space-y-5 lg:sticky lg:top-28">
      <div class="bg-surface-container-lowest border border-outline-variant/100 rounded-2xl p-5 shadow-sm space-y-4">
        <h3 class="text-sm font-bold uppercase tracking-wider text-primary border-b border-outline-variant/30 pb-2">Unduh & Gunakan Data</h3>
        <div class="space-y-2.5">
          @if ($activeDataset)
          <a id="unduh-csv-link" href="{{ route('indikator.unduh', ['indicator' => $indicator, 'tab' => $activeTab, 'tahun' => $year]) }}" class="w-full bg-primary hover:bg-primary-container text-on-primary text-sm font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-colors">
            <span class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">table_view</span>Unduh Data (CSV)</span>
          </a>
          @endif
          <button type="button" onclick="navigator.clipboard && navigator.clipboard.writeText('Kementerian Kehutanan RI. {{ addslashes($indicator->name) }}, data per {{ $indicator->data_period }}. Portal Satu Data Kehutanan, {{ addslashes($indicator->source_name) }}.'); this.querySelector('span:last-child').textContent='Sitasi Disalin ✓';" class="w-full bg-white hover:bg-surface-container-low border border-outline-variant text-on-surface text-sm font-semibold py-2.5 px-4 rounded-xl flex items-center justify-center gap-2 transition-colors">
            <span class="material-symbols-outlined text-[18px]">content_copy</span>
            <span>Salin Sumber Resmi</span>
          </button>
        </div>
        <div class="bg-surface-container-low/70 border border-outline-variant/1 rounded-xl p-3 text-xs text-on-surface-variant leading-relaxed">
          <div class="font-bold text-primary mb-1">Cara Mengutip Data Ini:</div>
          <p class="italic">Kementerian Kehutanan RI. {{ $indicator->name }}, data per {{ $indicator->data_period }}. Portal Satu Data Kehutanan, {{ $indicator->source_name }}.</p>
        </div>
      </div>
    </aside>
  </main>
  @if ($activeDataset && $table)
  <script>
    const tablesByTab = @json($tablesByTab);
    let currentTab = @json($activeTab);

    const headingEl = document.getElementById('rincian-heading');
    const yearSelect = document.getElementById('tahun');
    const wrapperEl = document.getElementById('table-wrapper');
    const tableEl = document.getElementById('dataset-table');
    const theadEl = document.getElementById('dataset-thead');
    const tbodyEl = document.getElementById('dataset-tbody');
    const tfootEl = document.getElementById('dataset-tfoot');
    const captionEl = document.getElementById('dataset-caption');
    const csvLinkEl = document.getElementById('unduh-csv-link');
    const tabBtns = document.querySelectorAll('.dataset-tab');

    const formatters = {};
    function fmtNum(val, dec = 0) {
      if (!formatters[dec]) {
        formatters[dec] = new Intl.NumberFormat('id-ID', {
          minimumFractionDigits: dec,
          maximumFractionDigits: dec,
        });
      }
      return formatters[dec].format(Number(val) || 0);
    }

    function esc(str) {
      const div = document.createElement('div');
      div.textContent = str ?? '';
      return div.innerHTML;
    }

    function renderDataset(tab, yr) {
      const slice = tablesByTab[tab]?.byYear?.[yr];
      if (!slice) return;

      const t = slice.table;
      const isGrouped = (t.headerRows || []).length > 1;

      headingEl.textContent = `Rincian ${tab}`;
      captionEl.textContent = slice.caption ?? (isGrouped ? 'Geser tabel ke samping untuk melihat seluruh kolom.' : '');

      wrapperEl.className = `overflow-x-auto ${isGrouped ? 'rounded-xl border border-outline-variant' : ''}`;
      tableEl.className = `w-full ${isGrouped ? 'text-xs border-collapse' : 'text-sm'}`;
      theadEl.className = isGrouped
        ? 'bg-primary text-on-primary font-semibold'
        : 'text-xs uppercase text-on-surface-variant border-b border-outline-variant';

      theadEl.innerHTML = (t.headerRows || []).map(hRow => `
        <tr>
          ${hRow.map(th => `
            <th
              colspan="${th.colspan}"
              rowspan="${th.rowspan}"
              class="${isGrouped ? 'border border-white/15 px-3 py-2 whitespace-nowrap' : 'py-2'} text-${th.align}"
            >${esc(th.label)}</th>
            ${th.bar ? '<th class="py-2 pl-4 w-5/12"></th>' : ''}
          `).join('')}
        </tr>
      `).join('');

      tbodyEl.innerHTML = (t.rows || []).map(row => `
        <tr class="hover:bg-surface-container-low/50">
          ${(t.leaves || []).map(col => {
            const val = row[col.key] ?? '';
            const isNum = col.type === 'number';
            const dec = col.decimals ?? 0;
            const align = col.align ?? (isNum ? 'right' : 'left');
            const hasBar = Boolean(col.bar) && isNum;

            if (hasBar) {
              const numVal = Number(val) || 0;
              const max = t.barMax?.[col.key] || 1;
              const pct = numVal > 0 ? Math.max((numVal / max) * 100, 0.5).toFixed(2) : '0.00';
              return `
                <td class="py-1.5 text-right font-mono">${fmtNum(numVal, dec)}</td>
                <td class="py-1.5 pl-4 w-5/12">
                  <div class="h-3 rounded bg-surface-container-low overflow-hidden">
                    <div class="h-3 rounded bg-primary" style="width: ${pct}%"></div>
                  </div>
                </td>
              `;
            }

            return `
              <td class="${isGrouped ? 'px-3 py-2' : 'py-1.5 pr-3'} text-${align} ${isNum ? 'font-mono' : 'text-on-surface-variant'} ${col.bold ? 'font-bold text-primary bg-surface-container-low/50' : ''} whitespace-nowrap">
                ${isNum ? fmtNum(val, dec) : esc(val)}
              </td>
            `;
          }).join('')}
        </tr>
      `).join('');

      if (t.hasFooter) {
        tfootEl.className = isGrouped
          ? 'bg-primary text-on-primary font-bold'
          : 'border-t border-outline-variant font-bold text-primary';

        const leaves = t.leaves || [];
        const firstSumIdx = leaves.findIndex(c => Boolean(c.sum));
        let footerHtml = '<tr>';

        if (firstSumIdx > 0) {
          footerHtml += `<td colspan="${firstSumIdx}" class="${isGrouped ? 'border border-white/15 px-3 py-2.5' : 'py-2'}">Total</td>`;
        }

        leaves.forEach((col, idx) => {
          if (idx < firstSumIdx) return;
          footerHtml += `<td class="${isGrouped ? 'border border-white/15 px-3 py-2.5' : 'py-2'} text-right font-mono">${col.sum ? fmtNum(t.colTotals?.[col.key] ?? 0, col.decimals ?? 0) : ''}</td>`;
          if (col.bar) footerHtml += '<td></td>';
        });
        footerHtml += '</tr>';

        if ((t.grandCells || []).length > 0) {
          footerHtml += '<tr>' + t.grandCells.map(gc => `
            <td colspan="${gc.colspan}" class="border border-white/15 px-3 py-2.5 ${gc.is_label ? 'text-left' : 'text-center font-mono'}">
              ${gc.is_label ? esc(gc.label) : fmtNum(gc.value, gc.decimals ?? 0)}
            </td>
          `).join('') + '</tr>';
        }

        tfootEl.innerHTML = footerHtml;
      } else {
        tfootEl.classList.add('hidden');
        tfootEl.innerHTML = '';
      }

      const pageUrl = new URL(window.location);
      pageUrl.searchParams.set('tab', tab);
      pageUrl.searchParams.set('tahun', yr);
      window.history.replaceState({}, '', pageUrl);

      if (csvLinkEl) {
        const dlUrl = new URL(csvLinkEl.href);
        dlUrl.searchParams.set('tab', tab);
        dlUrl.searchParams.set('tahun', yr);
        csvLinkEl.href = dlUrl.toString();
      }
    }

    tabBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        const nextTab = btn.dataset.tab;
        if (!tablesByTab[nextTab] || nextTab === currentTab) return;

        currentTab = nextTab;
        tabBtns.forEach(b => {
          const active = b.dataset.tab === currentTab;
          b.classList.toggle('bg-primary', active);
          b.classList.toggle('text-on-primary', active);
          b.classList.toggle('shadow-xs', active);
          b.classList.toggle('text-on-surface-variant', !active);
          b.classList.toggle('hover:text-primary', !active);
        });

        const availYears = tablesByTab[currentTab].years;
        const preferred = Number(yearSelect.value);
        const nextYear = availYears.includes(preferred) ? preferred : availYears[0];

        yearSelect.innerHTML = availYears
          .map(y => `<option value="${y}" ${y === nextYear ? 'selected' : ''}>${y}</option>`)
          .join('');

        renderDataset(currentTab, nextYear);
      });
    });

    yearSelect?.addEventListener('change', e => {
      renderDataset(currentTab, Number(e.target.value));
    });
  </script>
  @endif
@endsection