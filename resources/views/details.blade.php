@extends('layouts.app')

@section('content')
  <main class="max-w-7xl mx-auto px-6 py-8 space-y-8">
    <!-- Breadcrumb & Back Link -->
    <div class="flex flex-wrap items-center justify-between gap-4">
      <nav class="flex items-center gap-2 text-xs text-on-surface-variant">
        <a href="../932d7b0d02d64e4e9f52b5194466b980/index.html" class="hover:text-primary font-medium">Beranda</a>
        <span>/</span>
        <a href="../11b3b894b3844af1892933859a7db96e/index.html" class="hover:text-primary font-medium">Katalog Data</a>
        <span>/</span>
        <span class="text-primary font-semibold">Pengunjung Taman Nasional</span>
      </nav>
      <a href="../11b3b894b3844af1892933859a7db96e/index.html" class="inline-flex items-center gap-1.5 text-xs font-semibold text-secondary hover:underline">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        <span>Kembali ke Katalog Data</span>
      </a>
    </div>

    <!-- Title Banner -->
    <section class="bg-surface-container-lowest border border-outline-variant/40 rounded-2xl p-6 shadow-sm">
      <div class="flex flex-wrap items-center gap-2 mb-3">
        <span class="bg-primary text-on-primary text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded">Data Resmi</span>
        <span class="text-xs text-on-surface-variant font-mono">Data per: {{ $indicator->data_period }}</span>
      </div>
      <h1 class="text-2xl md:text-3xl font-extrabold text-primary tracking-tight">
        {{ $indicator->name }}
      </h1>
      <div class="mt-4 pt-3 border-t border-outline-variant/20 flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">
        <span class="material-symbols-outlined text-[16px] text-secondary">menu_book</span>
        <span>Sumber Resmi: <strong class="text-primary font-semibold">{{ $indicator->source_name }}</strong></span>
      </div>
    </section>

    <div class="bg-surface-container-lowest border border-outline-variant/40 rounded-xl p-4">
        <span class="text-[11px] font-bold uppercase text-on-surface-variant">{{ $indicator->name }}</span>
        <div class="text-2xl font-extrabold text-primary mt-1 font-mono">{{ $indicator->value }} {{ $indicator->unit }}</div>
        <span class="text-xs text-secondary font-medium">Data per: {{ $indicator->data_period }}</span>
    </div>

      <!-- Right Sticky Action Panel (4 cols) -->
      <aside id="unduh" class="lg:col-span-4 space-y-5 lg:sticky lg:top-28">
        <div class="bg-surface-container-lowest border border-outline-variant/50 rounded-2xl p-5 shadow-sm space-y-4">
          <h3 class="text-sm font-bold uppercase tracking-wider text-primary border-b border-outline-variant/30 pb-2">Unduh &amp; Gunakan Data</h3>
          <div class="space-y-2.5">
                @if (file_exists(public_path('downloads/' . $indicator->id . '.csv')))
                <a href="{{ asset('downloads/' . $indicator->id . '.csv') }}" download class="w-full bg-primary hover:bg-primary-container text-on-primary text-sm font-semibold py-3 px-4 rounded-xl flex items-center justify-between transition-colors">
                <span class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">table_view</span>Unduh Data (CSV)</span>
                </a>
                @endif
            <button type="button" onclick="navigator.clipboard && navigator.clipboard.writeText('Kementerian Kehutanan RI. {{ addslashes($indicator->name) }}, data per {{ $indicator->data_period }}. Portal Satu Data Kehutanan, {{ addslashes($indicator->source_name) }}.'); this.querySelector('span:last-child').textContent='Sitasi Disalin ✓';" class="w-full bg-white hover:bg-surface-container-low border border-outline-variant text-on-surface text-sm font-semibold py-2.5 px-4 rounded-xl flex items-center justify-center gap-2 transition-colors">
              <span class="material-symbols-outlined text-[18px]">content_copy</span>
              <span>Salin Sumber Resmi</span>
            </button>
          </div>
          <div class="bg-surface-container-low/70 border border-outline-variant/30 rounded-xl p-3 text-xs text-on-surface-variant leading-relaxed">
            <div class="font-bold text-primary mb-1">Cara Mengutip Data Ini:</div>
            <p class="italic">Kementerian Kehutanan RI. {{ $indicator->name }}, data per {{ $indicator->data_period }}. Portal Satu Data Kehutanan, {{ $indicator->source_name }}.</p>
          </div>
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant/50 rounded-2xl p-5 shadow-sm space-y-3 text-sm">
          <h3 class="text-sm font-bold uppercase tracking-wider text-primary border-b border-outline-variant/30 pb-2">Keterangan Resmi</h3>
          <div class="flex justify-between gap-2">
                <span class="text-on-surface-variant">Sumber</span>
                <span class="font-semibold text-primary text-right">{{ $indicator->source_name }}</span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-on-surface-variant">Data per</span>
                <span class="font-medium text-on-surface text-right">{{ $indicator->data_period }}</span>
            </div>
        </div>
      </aside>
    </div>
  </main>
@endsection


