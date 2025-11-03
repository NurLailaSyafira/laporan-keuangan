<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaporanKeuanganSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk mengisi data awal laporan_keuangan.
     */
    public function run(): void
    {
        DB::table('laporan_keuangan')->insert([
            [
                'periode' => 'Januari 2025',
                'total_pemasukan' => 10000000,
                'total_pengeluaran' => 5000000,
                'laba_rugi' => 5000000,
                'disetujui_oleh' => 'Manajer A',
                'dibuat_oleh' => 'Admin',
                'catatan' => 'Laporan keuangan bulan Januari.',
                'status' => 'Disetujui',
                'nomor_dokumen' => 'DOC-2025-001',
            ],
            [
                'periode' => 'Februari 2025',
                'total_pemasukan' => 12500000,
                'total_pengeluaran' => 6000000,
                'laba_rugi' => 6500000,
                'disetujui_oleh' => 'Manajer B',
                'dibuat_oleh' => 'Admin',
                'catatan' => 'Pendapatan meningkat karena promo.',
                'status' => 'Menunggu',
                'nomor_dokumen' => 'DOC-2025-002',
            ],
            [
                'periode' => 'Maret 2025',
                'total_pemasukan' => 11000000,
                'total_pengeluaran' => 7000000,
                'laba_rugi' => 4000000,
                'disetujui_oleh' => 'Manajer C',
                'dibuat_oleh' => 'Admin',
                'catatan' => 'Biaya operasional meningkat.',
                'status' => 'Disetujui',
                'nomor_dokumen' => 'DOC-2025-003',
            ],
            [
                'periode' => 'April 2025',
                'total_pemasukan' => 9500000,
                'total_pengeluaran' => 8000000,
                'laba_rugi' => 1500000,
                'disetujui_oleh' => 'Manajer D',
                'dibuat_oleh' => 'Admin',
                'catatan' => 'Pendapatan stabil, pengeluaran meningkat.',
                'status' => 'Ditolak',
                'nomor_dokumen' => 'DOC-2025-004',
            ],
            [
                'periode' => 'Mei 2025',
                'total_pemasukan' => 14000000,
                'total_pengeluaran' => 9000000,
                'laba_rugi' => 5000000,
                'disetujui_oleh' => 'Manajer E',
                'dibuat_oleh' => 'Admin',
                'catatan' => 'Pendapatan meningkat signifikan karena event spesial.',
                'status' => 'Menunggu',
                'nomor_dokumen' => 'DOC-2025-005',
            ],
        ]);
    }
}
