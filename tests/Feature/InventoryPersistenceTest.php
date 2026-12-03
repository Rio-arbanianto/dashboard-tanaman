<?php

use App\Models\DetailTransaksi;
use App\Models\Tanaman;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('persists inventory and transaction records with their relations', function () {
    $user = User::factory()->create();
    $tanaman = Tanaman::create([
        'id_tanaman' => 'TNM-001',
        'nama_tanaman' => 'Tomat',
        'kelompok' => 'indoor',
        'harga_jual' => 15000,
        'batas_stok' => 5,
        'stok_sekarang' => 10,
    ]);
    $transaksi = Transaksi::create([
        'id_transaksi' => 'TRX-001',
        'tanggal' => '2026-10-13 10:00:00',
        'jenis_aksi' => 'Masuk',
        'total_bayar' => 30000,
        'keterangan' => 'Stok awal',
    ]);

    $detail = DetailTransaksi::create([
        'id_transaksi' => $transaksi->id_transaksi,
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 2,
        'harga_satuan' => 15000,
        'subtotal' => 30000,
    ]);

    $this->assertModelExists($user);
    $this->assertModelExists($tanaman);
    $this->assertModelExists($transaksi);
    $this->assertModelExists($detail);

    expect($detail->tanaman->is($tanaman))->toBeTrue()
        ->and($detail->transaksi->is($transaksi))->toBeTrue()
        ->and($transaksi->detailTransaksi)->toHaveCount(1);
});
