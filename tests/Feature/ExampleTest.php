<?php

use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('stok page renders and contains kelompok filter options', function () {
    $response = $this->get('/stok');

    $response->assertStatus(200)
        ->assertSee('value="indoor"', false)
        ->assertSee('value="outdoor"', false)
        ->assertSee('value="inventaris"', false);
});

test('transaksi harian renders and displays plant items from database', function () {
    Tanaman::create([
        'id_tanaman' => 'TNM-TEST',
        'nama_tanaman' => 'Tanaman Uji Coba',
        'kelompok' => 'indoor',
        'harga_jual' => 30000,
        'batas_stok' => 5,
        'stok_sekarang' => 10,
    ]);

    $response = $this->get(route('transaksi_harian'));

    $response->assertStatus(200)
        ->assertSee('Tanaman Uji Coba')
        ->assertSee('data-combobox', false)
        ->assertSee('id="historySearchInput"', false);
});

test('penjualan gagal jika stok barang habis', function () {
    $tanaman = Tanaman::create([
        'id_tanaman' => 'TNM-HABIS',
        'nama_tanaman' => 'Tanaman Habis',
        'kelompok' => 'indoor',
        'harga_jual' => 20000,
        'batas_stok' => 5,
        'stok_sekarang' => 0,
    ]);

    $response = $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Keluar',
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 1,
        'harga_satuan' => 20000,
        'tanggal' => now()->toDateString(),
    ]);

    $response->assertSessionHasErrors('id_tanaman');
    expect($tanaman->fresh()->stok_sekarang)->toBe(0);
});

test('penjualan gagal jika jumlah melebihi stok yang ada', function () {
    $tanaman = Tanaman::create([
        'id_tanaman' => 'TNM-LIMIT',
        'nama_tanaman' => 'Tanaman Limit',
        'kelompok' => 'indoor',
        'harga_jual' => 20000,
        'batas_stok' => 5,
        'stok_sekarang' => 5,
    ]);

    $response = $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Keluar',
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 10,
        'harga_satuan' => 20000,
        'tanggal' => now()->toDateString(),
    ]);

    $response->assertSessionHasErrors('jumlah');
    expect($tanaman->fresh()->stok_sekarang)->toBe(5);
});

test('penjualan berhasil jika jumlah tidak melebihi stok dan stok berkurang', function () {
    $tanaman = Tanaman::create([
        'id_tanaman' => 'TNM-OK',
        'nama_tanaman' => 'Tanaman Sukses',
        'kelompok' => 'indoor',
        'harga_jual' => 25000,
        'batas_stok' => 5,
        'stok_sekarang' => 10,
    ]);

    $response = $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Keluar',
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 4,
        'harga_satuan' => 25000,
        'tanggal' => now()->toDateString(),
    ]);

    $response->assertRedirect(route('transaksi_harian'))
        ->assertSessionHas('status', 'Transaksi berhasil disimpan.');

    expect($tanaman->fresh()->stok_sekarang)->toBe(6);
});

test('riwayat transaksi menampilkan urutan berdasarkan yang terbaru', function () {
    $tanaman = Tanaman::create([
        'id_tanaman' => 'TNM-ORDER',
        'nama_tanaman' => 'Tanaman Urut',
        'kelompok' => 'indoor',
        'harga_jual' => 20000,
        'batas_stok' => 5,
        'stok_sekarang' => 50,
    ]);

    // Transaksi pertama (lebih lama)
    $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Masuk',
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 2,
        'harga_satuan' => 20000,
        'tanggal' => now()->toDateString(),
        'keterangan' => 'Transaksi Lama',
    ]);

    // Transaksi kedua (terbaru)
    $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Masuk',
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 5,
        'harga_satuan' => 20000,
        'tanggal' => now()->toDateString(),
        'keterangan' => 'Transaksi Baru',
    ]);

    $response = $this->get(route('transaksi_harian'));
    $response->assertOk();

    // Verifikasi Transaksi Baru muncul sebelum Transaksi Lama di HTML
    $content = $response->getContent();
    $posBaru = strpos($content, 'Transaksi Baru');
    $posLama = strpos($content, 'Transaksi Lama');

    expect($posBaru)->not->toBeFalse()
        ->and($posLama)->not->toBeFalse()
        ->and($posBaru)->toBeLessThan($posLama);
});

test('grafik laba menghitung laba dengan rumus harga jual dikurangi harga beli terbaru dikali jumlah', function () {
    $tanaman = Tanaman::create([
        'id_tanaman' => 'TNM-LABA',
        'nama_tanaman' => 'Tanaman Laba Test',
        'kelompok' => 'indoor',
        'harga_jual' => 50000,
        'batas_stok' => 5,
        'stok_sekarang' => 10,
    ]);

    $currentDate = now()->format('Y-m-d');
    $currentYear = (string) now()->year;
    $currentMonth = (int) now()->month;

    // 1. Transaksi Masuk (Beli) pertama: harga 30.000
    $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Masuk',
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 10,
        'harga_satuan' => 30000,
        'tanggal' => $currentDate,
    ]);

    // 2. Transaksi Masuk (Beli) kedua (terbaru): harga 35.000
    $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Masuk',
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 5,
        'harga_satuan' => 35000,
        'tanggal' => $currentDate,
    ]);

    // 3. Transaksi Keluar (Jual): 2 pcs @ 50.000
    // Laba yang diharapkan = (50.000 - 35.000) * 2 = 30.000
    $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Keluar',
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 2,
        'harga_satuan' => 50000,
        'tanggal' => $currentDate,
    ]);

    $response = $this->get(route('dashboard'));
    $response->assertOk();

    $chartData = $response->viewData('chartData');
    $monthlyValues = $chartData['monthly'][$currentYear];
    $thisMonthValue = $monthlyValues[$currentMonth - 1]['value'];

    expect($thisMonthValue)->toBe(30000.0);
});

test('dashboard menampilkan tabs metrik laba dan jumlah produk terjual beserta data tanaman dan inventaris', function () {
    $tanaman = Tanaman::create([
        'id_tanaman' => 'TNM-QTY-1',
        'nama_tanaman' => 'Monstera Deliciosa',
        'kelompok' => 'indoor',
        'harga_jual' => 75000,
        'batas_stok' => 2,
        'stok_sekarang' => 15,
    ]);

    $inventaris = Tanaman::create([
        'id_tanaman' => 'INV-QTY-1',
        'nama_tanaman' => 'Pot Keramik Putih',
        'kelompok' => 'inventaris',
        'harga_jual' => 30000,
        'batas_stok' => 2,
        'stok_sekarang' => 20,
    ]);

    $currentDate = now()->format('Y-m-d');
    $currentYear = (string) now()->year;
    $currentMonth = (int) now()->month;

    // Jual 3 Tanaman
    $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Keluar',
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 3,
        'harga_satuan' => 75000,
        'tanggal' => $currentDate,
    ]);

    // Jual 5 Inventaris
    $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Keluar',
        'id_tanaman' => $inventaris->id_tanaman,
        'jumlah' => 5,
        'harga_satuan' => 30000,
        'tanggal' => $currentDate,
    ]);

    $response = $this->get(route('dashboard'));
    $response->assertOk()
        ->assertSee('data-metric="profit"', false)
        ->assertSee('data-metric="quantity"', false)
        ->assertSee('Jumlah Terjual')
        ->assertSee('Tanaman')
        ->assertSee('Inventaris');

    $chartData = $response->viewData('chartData');
    expect($chartData)->toHaveKeys(['profit', 'quantity', 'monthly', 'weekly', 'yearly']);

    $monthlyQty = $chartData['quantity']['monthly'][$currentYear][$currentMonth - 1];
    expect($monthlyQty['tanaman'])->toBeGreaterThanOrEqual(3)
        ->and($monthlyQty['inventaris'])->toBeGreaterThanOrEqual(5)
        ->and($monthlyQty['value'])->toBeGreaterThanOrEqual(8);

    $monthlyProfit = $chartData['profit']['monthly'][$currentYear][$currentMonth - 1];
    expect($monthlyProfit)->toHaveKeys(['tanaman', 'inventaris', 'value', 'label'])
        ->and($monthlyProfit['tanaman'])->toBeGreaterThanOrEqual(0)
        ->and($monthlyProfit['inventaris'])->toBeGreaterThanOrEqual(0);
});

test('grafik laba inventaris menghitung laba dari transaksi masuk dan keluar inventaris secara terpisah', function () {
    $inventaris = Tanaman::create([
        'id_tanaman' => 'INV-TEST-PROFIT',
        'nama_tanaman' => 'Pupuk Organik 5kg',
        'kelompok' => 'inventaris',
        'harga_jual' => 45000,
        'batas_stok' => 2,
        'stok_sekarang' => 10,
    ]);

    $currentDate = now()->format('Y-m-d');
    $currentYear = (string) now()->year;
    $currentMonth = (int) now()->month;

    // Transaksi Masuk (Beli) seharga 25.000
    $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Masuk',
        'id_tanaman' => $inventaris->id_tanaman,
        'jumlah' => 10,
        'harga_satuan' => 25000,
        'tanggal' => $currentDate,
    ]);

    // Transaksi Keluar (Jual) 2 unit seharga 45.000
    // Laba = (45.000 - 25.000) * 2 = 40.000
    $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Keluar',
        'id_tanaman' => $inventaris->id_tanaman,
        'jumlah' => 2,
        'harga_satuan' => 45000,
        'tanggal' => $currentDate,
    ]);

    $response = $this->get(route('dashboard'));
    $response->assertOk();

    $chartData = $response->viewData('chartData');
    $monthlyProfit = $chartData['profit']['monthly'][$currentYear][$currentMonth - 1];

    expect($monthlyProfit['inventaris'])->toBeGreaterThanOrEqual(40000.0);
});
