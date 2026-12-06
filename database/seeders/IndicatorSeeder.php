<?php

namespace Database\Seeders;
use App\Models\Indicator;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IndicatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            ['Pengunjung Kawasan Konservasi', '6.590.982', 'orang', 'Februari 2025', 'Data Kunjungan Konservasi'],
            ['Produksi Kayu Bulat PBPH', '3.701.343,15', 'm³', 'Januari 2025', 'Laporan Produksi Hasil Hutan Kayu'],
            ['Nilai Ekspor Produk Industri Kehutanan', '1.696.719.022,21', 'USD', 'Januari 2025', 'Statistik Ekspor Komoditas Kehutanan'],
            ['Penyelesaian Sengketa Hutan', '197', 'kasus (P21)', 'Desember 2024', 'Data Penegakan Hukum Kehutanan'],
            ['Jumlah Penyuluh Kehutanan', '10.259', 'orang', 'Desember 2024', 'Database Ketenagaan & Penyuluhan Kehutanan'],
            ['Luas Kawasan Hutan Daratan dan Perairan', '125.541.298,80', 'Ha', 'Desember 2024', 'Neraca Sumber Daya Hutan Nasional'],
            ['Luas Lahan Kritis', '12.744.925,32', 'Ha', 'Desember 2024', 'Pemetaan Lahan Kritis Nasional', 'Diperbarui tiap 5 tahun, ditinjau ulang tiap 2 tahun'],
            ['Luas Kebakaran Hutan', '376.805,05', 'Ha', 'Desember 2024', 'Pemantauan SiPongi Karhutla'],
            ['Luas Area Rehabilitasi', '56.221,76', 'Ha', 'Desember 2024', 'Realisasi Rehabilitasi Hutan dan Lahan'],
        ];

        foreach ($rows as $r) {
            Indicator::create([
                'name' => $r[0], 'value' => $r[1], 'unit' => $r[2],
                'data_period' => $r[3], 'source_name' => $r[4],
                'note' => $r[5] ?? null,
            ]);
        }
    }
}
