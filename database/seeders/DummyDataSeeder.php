<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use App\Models\Tanaman;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Tanaman
        $tanamanList = [
            [
                'id_tanaman' => 'TNM-001',
                'nama_tanaman' => 'Anggrek Bulan',
                'kelompok' => 'outdoor',
                'harga_jual' => 75000,
                'batas_stok' => 5,
                'stok_sekarang' => 12,
            ],
            [
                'id_tanaman' => 'TNM-002',
                'nama_tanaman' => 'Monstera Deliciosa',
                'kelompok' => 'indoor',
                'harga_jual' => 125000,
                'batas_stok' => 10,
                'stok_sekarang' => 0, // Habis
            ],
            [
                'id_tanaman' => 'TNM-003',
                'nama_tanaman' => 'Sansevieria Trifasciata',
                'kelompok' => 'indoor',
                'harga_jual' => 50000,
                'batas_stok' => 12,
                'stok_sekarang' => 6, // Hampir Habis
            ],
            [
                'id_tanaman' => 'TNM-004',
                'nama_tanaman' => 'Aglonema Suksom',
                'kelompok' => 'indoor',
                'harga_jual' => 95000,
                'batas_stok' => 15,
                'stok_sekarang' => 38, // Aman
            ],
            [
                'id_tanaman' => 'TNM-005',
                'nama_tanaman' => 'Lavender French',
                'kelompok' => 'outdoor',
                'harga_jual' => 42000,
                'batas_stok' => 8,
                'stok_sekarang' => 4, // Hampir Habis
            ],
            [
                'id_tanaman' => 'TNM-006',
                'nama_tanaman' => 'Melati Jasmin',
                'kelompok' => 'outdoor',
                'harga_jual' => 30000,
                'batas_stok' => 6,
                'stok_sekarang' => 0, // Habis
            ],
            [
                'id_tanaman' => 'TNM-007',
                'nama_tanaman' => 'Palm Mini Kuning',
                'kelompok' => 'indoor',
                'harga_jual' => 70000,
                'batas_stok' => 10,
                'stok_sekarang' => 22, // Aman
            ],
            [
                'id_tanaman' => 'TNM-008',
                'nama_tanaman' => 'Pucuk Merah',
                'kelompok' => 'outdoor',
                'harga_jual' => 35000,
                'batas_stok' => 15,
                'stok_sekarang' => 30, // Aman
            ],
            [
                'id_tanaman' => 'TNM-009',
                'nama_tanaman' => 'Philodendron Birkin',
                'kelompok' => 'indoor',
                'harga_jual' => 85000,
                'batas_stok' => 8,
                'stok_sekarang' => 5, // Hampir Habis
            ],
            [
                'id_tanaman' => 'TNM-010',
                'nama_tanaman' => 'Kaktus Koboi',
                'kelompok' => 'outdoor',
                'harga_jual' => 65000,
                'batas_stok' => 5,
                'stok_sekarang' => 18, // Aman
            ],
            [
                'id_tanaman' => 'INV-001',
                'nama_tanaman' => 'Pot Keramik 20cm',
                'kelompok' => 'inventaris',
                'harga_jual' => 35000,
                'batas_stok' => 20,
                'stok_sekarang' => 60, // Aman
            ],
            [
                'id_tanaman' => 'INV-002',
                'nama_tanaman' => 'Pupuk Organik Kompos',
                'kelompok' => 'inventaris',
                'harga_jual' => 20000,
                'batas_stok' => 15,
                'stok_sekarang' => 8, // Hampir Habis
            ],
            [
                'id_tanaman' => 'INV-003',
                'nama_tanaman' => 'Media Tanam Cocopeat',
                'kelompok' => 'inventaris',
                'harga_jual' => 15000,
                'batas_stok' => 10,
                'stok_sekarang' => 0, // Habis
            ],
        ];

        foreach ($tanamanList as $data) {
            Tanaman::updateOrCreate(
                ['id_tanaman' => $data['id_tanaman']],
                $data
            );
        }

        // Hapus transaksi dummy lama jika ada (hanya transaksi yang diawali TRX-DUMMY-)
        $dummyTrxIds = Transaksi::where('id_transaksi', 'like', 'TRX-DUMMY-%')->pluck('id_transaksi');
        DetailTransaksi::whereIn('id_transaksi', $dummyTrxIds)->delete();
        Transaksi::whereIn('id_transaksi', $dummyTrxIds)->delete();

        // 2. Generate Transaksi Dummy dari 2024 sampai 2026
        $tanamanModels = Tanaman::all()->keyBy('id_tanaman');
        $trxCounter = 1;

        // Rentang: Januari 2024 - Oktober 2026
        $years = [2024, 2025, 2026];
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');

        foreach ($years as $yr) {
            $maxMonth = ($yr === $currentYear) ? $currentMonth : 12;

            for ($m = 1; $m <= $maxMonth; $m++) {
                // Tiap bulan buat sekitar 8-15 transaksi penjualan (Keluar)
                $numTrx = rand(8, 14);

                for ($i = 0; $i < $numTrx; $i++) {
                    $day = rand(1, 28);
                    $date = Carbon::create($yr, $m, $day, rand(8, 17), rand(0, 59), rand(0, 59));

                    // Lewati jika tanggal di masa depan
                    if ($date->isFuture()) {
                        continue;
                    }

                    $trxId = sprintf('TRX-DUMMY-%04d%02d-%05d', $yr, $m, $trxCounter++);

                    // Pilih 1 - 3 jenis tanaman
                    $selectedTanaman = $tanamanModels->random(rand(1, 3));
                    $totalBayar = 0;
                    $detailRows = [];

                    foreach ($selectedTanaman as $t) {
                        $qty = rand(1, 5);
                        $hargaSatuan = $t->harga_jual;
                        $subtotal = $qty * $hargaSatuan;
                        $totalBayar += $subtotal;

                        $detailRows[] = [
                            'id_transaksi' => $trxId,
                            'id_tanaman' => $t->id_tanaman,
                            'jumlah' => $qty,
                            'harga_satuan' => $hargaSatuan,
                            'subtotal' => $subtotal,
                            'created_at' => $date,
                            'updated_at' => $date,
                        ];
                    }

                    Transaksi::create([
                        'id_transaksi' => $trxId,
                        'tanggal' => $date,
                        'jenis_aksi' => 'Keluar',
                        'total_bayar' => $totalBayar,
                        'keterangan' => 'Penjualan ritel toko',
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);

                    foreach ($detailRows as $row) {
                        DetailTransaksi::create($row);
                    }
                }
            }
        }
    }
}
