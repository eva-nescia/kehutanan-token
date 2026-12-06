@extends('layouts.app')

@section('content')
    <section class="w-full border-b border-gray-100 bg-white px-8 py-16">
        <div class="mx-auto flex max-w-4xl flex-col items-center text-center">
            <h1 class="text-3xl font-bold leading-snug tracking-tight text-gray-900 md:text-4xl">
                Satu sumber data kehutanan Indonesia
            </h1>
            <p class="mt-3 max-w-2xl text-base font-normal leading-relaxed text-gray-600 md:text-lg">
                Akses data statistik kehutanan resmi yang terpadu, konsisten, dan mudah diverifikasi dalam satu portal.
            </p>

            <div class="relative mt-8 w-full max-w-2xl shadow-sm">
                <span
                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[22px] text-gray-400">search</span>
                <input
                    class="w-full rounded-lg border border-gray-300 bg-white py-3.5 pl-12 pr-4 text-base text-gray-900 placeholder-gray-400 transition-all focus:border-transparent focus:outline-none focus:ring-2 focus:ring-[#0F382A]"
                    id="hero-search"
                    placeholder="Cari data indikator atau statistik kehutanan..."
                    type="text">
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-8 text-sm text-gray-600">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-[#2E7D32]">event</span>
                    <span>Pembaruan terakhir: <strong class="font-semibold text-gray-900">31 Januari 2025</strong></span>
                </div>
                <span class="hidden text-gray-300 sm:inline">•</span>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-[#2E7D32]">analytics</span>
                    <span>Jumlah indikator: <strong class="font-semibold text-gray-900">42 indikator</strong></span>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-[#F9FAFB] px-8 py-16" id="katalog-data">
        <div class="mx-auto max-w-[1440px]">
            <div class="mx-auto mb-10 max-w-2xl text-center">
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Katalog Indikator Utama</h2>
                <p class="mt-1.5 text-sm text-gray-600">Ringkasan indikator rujukan statistik kehutanan nasional terkini.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($indicators as $i)
                    <div
                        class="flex flex-col justify-between rounded-lg border border-gray-200 bg-white p-6 shadow-sm transition-colors hover:border-gray-300">
                        <div>
                            <h3 class="text-base font-bold leading-tight text-gray-900">{{ $i->name }}</h3>
                            <div class="mt-2 text-3xl font-bold tracking-tight text-[#0F382A]">
                                {{ $i->value }} {{ $i->unit }}
                            </div>
                            <div class="mt-2 text-sm font-normal text-gray-700">Data per: {{ $i->data_period }}</div>
                            @if ($i->note)
                                <div class="mt-0.5 text-xs italic text-gray-500">{{ $i->note }}</div>
                            @endif
                            <div class="mt-1 text-sm font-normal text-gray-700">Sumber: {{ $i->source_name }}</div>
                        </div>

                        <div class="mt-5 flex items-center gap-3 border-t border-gray-100 pt-4">
                            <a
                                class="flex-1 rounded bg-[#0F382A] px-3 py-2.5 text-center text-xs font-semibold text-white transition-colors hover:bg-[#09241b]"
                                href="{{ $i->source_url }}">Lihat Sumber</a>
                            <button
                                class="flex-1 rounded border border-gray-300 bg-white px-3 py-2.5 text-center text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                Unduh Data
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection