@extends('layouts.app')

@section('content')
<section class="w-full bg-[#F9FAFB] px-8 py-16">
    <div class="mx-auto max-w-[1440px]">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Katalog Data</h1>
        <p class="mt-1.5 mb-8 text-sm text-gray-600">Semua indikator statistik kehutanan dalam satu portal.</p>

        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs font-bold uppercase text-gray-700">
                    <tr>
                        <th class="px-4 py-3">Indikator</th>
                        <th class="px-4 py-3">Nilai</th>
                        <th class="px-4 py-3">Data per</th>
                        <th class="px-4 py-3">Sumber</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($indicators as $i)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $i->name }}</td>
                        <td class="px-4 py-3">{{ $i->value }} {{ $i->unit }}</td>
                        <td class="px-4 py-3">{{ $i->data_period }}</td>
                        <td class="px-4 py-3">{{ $i->source_name }}</td>
                        <td class="px-4 py-3">
                            <a class="font-semibold text-[#0F382A] hover:underline" href="{{ route('indikator.show', $i) }}">Lihat Sumber</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection