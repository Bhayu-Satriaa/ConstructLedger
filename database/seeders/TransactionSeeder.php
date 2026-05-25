<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // ===== MEI 2026 =====
            // Pemasukan
            ['income', 185_000_000, 'Pembayaran Termin I Proyek Gedung Dinas PUPR Kota', '2026-05-02'],
            ['income', 95_000_000, 'Pembayaran Termin II Perumahan Citra Residence', '2026-05-07'],
            ['income', 42_500_000, 'Pelunasan Proyek Renovasi Rumah Bpk. Hartono', '2026-05-12'],
            ['income', 12_750_000, 'Jasa Konsultasi Perencanaan Jembatan', '2026-05-15'],
            ['income', 67_800_000, 'Pembayaran Termin III Proyek Saluran Drainase', '2026-05-19'],
            ['income', 28_300_000, 'Pekerjaan Tambah Kurang Proyek Ruko', '2026-05-22'],
            ['income', 156_000_000, 'Pembayaran Proyek Pembangunan Jalan Desa', '2026-05-26'],
            ['income', 8_750_000, 'Jasa Survei dan Uji Tanah', '2026-05-29'],
            // Pengeluaran
            ['expense', 45_000_000, 'Gaji Karyawan (10 orang)', '2026-05-01'],
            ['expense', 28_500_000, 'Pembelian Besi Beton & Baja Ringan', '2026-05-03'],
            ['expense', 15_200_000, 'Pembelian Semen 200 Sak', '2026-05-04'],
            ['expense', 12_800_000, 'Sewa Excavator Mini 7 Hari', '2026-05-05'],
            ['expense', 4_500_000, 'Biaya Operasional Kantor (Listrik, Air, Internet)', '2026-05-06'],
            ['expense', 3_200_000, 'Bensin & Solar Kendaraan Proyek', '2026-05-08'],
            ['expense', 6_700_000, 'Pembelian Pasir & Split', '2026-05-10'],
            ['expense', 8_900_000, 'Pembayaran Subkontraktor Pengecoran', '2026-05-13'],
            ['expense', 2_100_000, 'Konsumsi Proyek & Makan Karyawan', '2026-05-14'],
            ['expense', 5_400_000, 'Pembelian Tripleks & Kayu Bekisting', '2026-05-17'],
            ['expense', 1_800_000, 'Biaya Administrasi & Perizinan Proyek', '2026-05-20'],
            ['expense', 9_300_000, 'Pembelian Keramik & Sanitair', '2026-05-23'],
            ['expense', 3_600_000, 'Service & Perawatan Alat Berat', '2026-05-25'],
            ['expense', 2_500_000, 'Biaya Telepon & Komunikasi Proyek', '2026-05-27'],
            ['expense', 1_200_000, 'ATK & Perlengkapan Kantor', '2026-05-28'],
            ['expense', 7_400_000, 'Pembelian Cat & Kuas', '2026-05-30'],

            // ===== JUNI 2026 =====
            // Pemasukan
            ['income', 220_000_000, 'Pembayaran Termin IV Proyek Gedung Dinas PUPR Kota', '2026-06-01'],
            ['income', 15_800_000, 'Jasa Perbaikan Jalan Hotmix', '2026-06-04'],
            ['income', 53_200_000, 'Pembayaran Proyek Pagar Pabrik PT. Maju Jaya', '2026-06-08'],
            ['income', 78_000_000, 'Termin II Pembangunan Jembatan Desa Sukamaju', '2026-06-11'],
            ['income', 34_600_000, 'Pembayaran Pekerjaan Talud Penahan', '2026-06-15'],
            ['income', 11_200_000, 'Jasa Desain & RAB Proyek Perumahan', '2026-06-18'],
            ['income', 192_000_000, 'Pembayaran Proyek Pembangunan Masjid Al-Ikhlas', '2026-06-22'],
            ['income', 9_500_000, 'Fee Konsultan Pengawas Proyek Jalan', '2026-06-25'],
            ['income', 44_100_000, 'Retensi Proyek Saluran Drainase (Pelunasan)', '2026-06-28'],
            // Pengeluaran
            ['expense', 45_000_000, 'Gaji Karyawan (10 orang)', '2026-06-01'],
            ['expense', 32_100_000, 'Pembelian Besi Beton Ulir', '2026-06-02'],
            ['expense', 18_700_000, 'Sewa Truk Molen 8 Hari', '2026-06-03'],
            ['expense', 5_800_000, 'Pembelian BBM & Pelumas Alat Berat', '2026-06-05'],
            ['expense', 4_200_000, 'Biaya Operasional Kantor (Listrik, Air, Internet)', '2026-06-06'],
            ['expense', 11_500_000, 'Pembelian Batu Bata & Hebel', '2026-06-09'],
            ['expense', 7_600_000, 'Pembayaran Subkontraktor Pembesian', '2026-06-12'],
            ['expense', 2_300_000, 'Konsumsi Proyek & Makan Karyawan', '2026-06-13'],
            ['expense', 6_900_000, 'Pembelian Pipa PVC & Fitting', '2026-06-16'],
            ['expense', 3_100_000, 'Biaya Pengurusan IMB & SLF', '2026-06-19'],
            ['expense', 14_800_000, 'Pembelian Kusen Aluminium & Kaca', '2026-06-20'],
            ['expense', 2_800_000, 'Biaya Transportasi & Tol Operasional', '2026-06-23'],
            ['expense', 4_500_000, 'Service & Perawatan Kendaraan Operasional', '2026-06-26'],
            ['expense', 1_500_000, 'Pembelian Alat Tulis & Mapping', '2026-06-27'],
            ['expense', 5_200_000, 'Pembelian Lampu & Instalasi Listrik', '2026-06-29'],

            // ===== JULI 2026 =====
            // Pemasukan
            ['income', 250_000_000, 'Pembayaran Termin Akhir Proyek Gedung Dinas PUPR', '2026-07-01'],
            ['income', 62_000_000, 'Pembayaran Proyek Bronjong Tebing Sungai', '2026-07-05'],
            ['income', 87_500_000, 'Termin I Pembangunan Gedung Serbaguna Kecamatan', '2026-07-09'],
            ['income', 18_900_000, 'Jasa Pengujian Struktur Bangunan', '2026-07-13'],
            ['income', 41_000_000, 'Pembayaran Proyek Saluran Air Bersih', '2026-07-16'],
            ['income', 6_800_000, 'Jasa Perencanaan Renovasi Kantor', '2026-07-20'],
            ['income', 134_000_000, 'Pembayaran Termin I Proyek Jembatan Gantung', '2026-07-23'],
            ['income', 23_500_000, 'Pekerjaan Tambah Kurang Proyek Masjid', '2026-07-28'],
            ['income', 11_300_000, 'Fee Manajemen Proyek (Owner)', '2026-07-30'],
            // Pengeluaran
            ['expense', 45_000_000, 'Gaji Karyawan (10 orang)', '2026-07-01'],
            ['expense', 26_800_000, 'Pembelian Besi WF & CNP Baja', '2026-07-02'],
            ['expense', 9_400_000, 'Sewa Crane & Alat Angkat', '2026-07-04'],
            ['expense', 4_800_000, 'Biaya Operasional Kantor (Listrik, Air, Internet)', '2026-07-06'],
            ['expense', 13_200_000, 'Pembelian Semen & Mortar', '2026-07-08'],
            ['expense', 5_500_000, 'Bensin, Solar & Pelumas', '2026-07-10'],
            ['expense', 2_100_000, 'Konsumsi Proyek & Makan Karyawan', '2026-07-11'],
            ['expense', 8_700_000, 'Pembayaran Subkontraktor Bekisting', '2026-07-14'],
            ['expense', 3_400_000, 'Biaya K3 & Safety Proyek', '2026-07-18'],
            ['expense', 6_200_000, 'Pembelian Kaca & Bed Equipment', '2026-07-21'],
            ['expense', 16_500_000, 'Pembelian Atap Baja Ringan & Spandek', '2026-07-24'],
            ['expense', 2_900_000, 'Biaya Pengiriman Material', '2026-07-25'],
            ['expense', 4_100_000, 'Service & Sparepart Kendaraan', '2026-07-27'],
            ['expense', 1_800_000, 'Biaya Administrasi & Pajak', '2026-07-29'],
            ['expense', 7_600_000, 'Pembelian Alat Kerja (Bor, Gerinda, dll)', '2026-07-31'],
        ];

        foreach ($data as [$type, $amount, $description, $date]) {
            Transaction::create([
                'type' => $type,
                'amount' => $amount,
                'description' => $description,
                'date' => $date,
            ]);
        }
    }
}
