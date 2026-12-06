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
            ['Pengunjung Kawasan Konservasi', '6.587.484', 'orang', '2025', 'Direktorat Pemanfaatan Jasa Lingkungan'],
            ['Produksi Kayu Bulat PBPH', '61.903.082,42', 'm³', '2025', 'Data Kehutanan Triwulanan, BPS'],
            ['Nilai Ekspor Produk Industri Kehutanan', '12.591.800.988,03', 'USD', '2024', 'Sekretariat Direktorat Jenderal Pengelolaan Hutan Lestarin'],
            ['Jumlah Kasus yang Berhasil Ditangani Hingga P21 Berdasarkan Tipologi', '197', 'kasus (P21)', '31 Desember 2024', 'Sekretariat Direktorat Jenderal Penegakan Hukum Kehutanan'],
            ['Jumlah Penyuluh Kehutanan (PNS), PKSM, PKS, dan PPPK', '9.870', 'orang', '2026 (Jan–Des 2026, tanpa tanggal pembaruan)', 'SIMP2SDM BP2SDM (pnylh_pns_pksm_pks)'],
            ['Luas Kawasan Hutan Dan Kawasan Konservasi Perairan Indonesia Berdasarkan Surat Keterangan Menteri Lingkungan Hidup Dan Kehutanan', '120.219.978,80', 'Ha', '2024', 'Sekretariat Direktorat Jenderal Planologi Kehutanan'],
            ['Luas Lahan Kritis', '12.294.321', 'Ha', '2024', 'Kepmenhut No. 406 Tahun 2025 (Lampiran III)'],
            ['Luas Kebakaran Hutan', '202.010,96', 'Ha', 'Juli 2026', 'SIPONGI KEMENHUT'],
            ['Luas Area Rehabilitasi', '217.974,42', 'Ha', '31 Desember 2024', 'Sekretariat Direktorat Jenderal PDASRH'],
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
