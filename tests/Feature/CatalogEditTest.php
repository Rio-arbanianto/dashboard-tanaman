<?php

use App\Models\Tanaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);

    $this->tanaman = Tanaman::create([
        'id_tanaman' => 'TNM-100',
        'nama_tanaman' => 'Monstera Deliciosa',
        'kelompok' => 'indoor',
        'harga_jual' => 125000,
        'batas_stok' => 10,
        'stok_sekarang' => 14,
    ]);

    Tanaman::create([
        'id_tanaman' => 'INV-001',
        'nama_tanaman' => 'Pupuk Organik',
        'kelompok' => 'inventaris',
        'harga_jual' => 30000,
        'batas_stok' => 15,
        'stok_sekarang' => 25,
    ]);
});

it('renders a modal edit action for database plants', function () {
    $this->get(route('katalog_barang'))
        ->assertOk()
        ->assertSee('Tambah Barang')
        ->assertSee('Inventaris Pendukung')
        ->assertSee('Stok')
        ->assertSee('Status')
        ->assertSee('Pupuk Organik')
        ->assertSee('data-edit-name="Monstera Deliciosa"', false)
        ->assertSee('name="nama_tanaman"', false)
        ->assertSee('name="kelompok"', false)
        ->assertSee('name="harga_jual"', false)
        ->assertSee('name="batas_stok"', false);
});

it('updates the editable plant fields without changing current stock', function () {
    $this->from(route('katalog_barang'))
        ->patch(route('tanaman.update', $this->tanaman), [
            'nama_tanaman' => 'Monstera Variegata',
            'kelompok' => 'outdoor',
            'harga_jual' => 150000,
            'batas_stok' => 8,
        ])
        ->assertRedirect(route('katalog_barang'));

    $this->assertDatabaseHas('tanaman', [
        'id_tanaman' => 'TNM-100',
        'nama_tanaman' => 'Monstera Variegata',
        'kelompok' => 'outdoor',
        'harga_jual' => 150000,
        'batas_stok' => 8,
        'stok_sekarang' => 14,
    ]);
});

it('rejects a plant group outside the enum values', function () {
    $this->from(route('katalog_barang'))
        ->patch(route('tanaman.update', $this->tanaman), [
            'nama_tanaman' => 'Monstera Variegata',
            'kelompok' => 'Tanaman Indoor',
            'harga_jual' => 150000,
            'batas_stok' => 8,
        ])
        ->assertRedirect(route('katalog_barang'))
        ->assertSessionHasErrors('kelompok');

    $this->assertDatabaseHas('tanaman', [
        'id_tanaman' => 'TNM-100',
        'nama_tanaman' => 'Monstera Deliciosa',
        'kelompok' => 'indoor',
    ]);
});

it('allows updating plant group to inventaris', function () {
    $this->from(route('katalog_barang'))
        ->patch(route('tanaman.update', $this->tanaman), [
            'nama_tanaman' => 'Pot Keramik Hijau',
            'kelompok' => 'inventaris',
            'harga_jual' => 45000,
            'batas_stok' => 5,
        ])
        ->assertRedirect(route('katalog_barang'));

    $this->assertDatabaseHas('tanaman', [
        'id_tanaman' => 'TNM-100',
        'nama_tanaman' => 'Pot Keramik Hijau',
        'kelompok' => 'inventaris',
        'harga_jual' => 45000,
    ]);
});

it('can delete a plant from catalog', function () {
    $this->from(route('katalog_barang'))
        ->delete(route('tanaman.destroy', $this->tanaman))
        ->assertRedirect(route('katalog_barang'))
        ->assertSessionHas('status', 'Barang berhasil dihapus.');

    $this->assertDatabaseMissing('tanaman', [
        'id_tanaman' => 'TNM-100',
    ]);
});

it('renders edit and delete action buttons for inventory items', function () {
    Tanaman::create([
        'id_tanaman' => 'INV-999',
        'nama_tanaman' => 'Pot Tanah Liat',
        'kelompok' => 'inventaris',
        'harga_jual' => 25000,
        'batas_stok' => 5,
        'stok_sekarang' => 20,
    ]);

    $this->get(route('katalog_barang', ['tab' => 'inventory']))
        ->assertOk()
        ->assertSee('Pot Tanah Liat')
        ->assertSee('data-edit-name="Pot Tanah Liat"', false)
        ->assertSee('data-delete-name="Pot Tanah Liat"', false);
});

it('renders search and filter controls matching stok page', function () {
    $this->get(route('katalog_barang'))
        ->assertOk()
        ->assertSee('id="catalogSearch"', false)
        ->assertSee('id="catalogGroupFilter"', false)
        ->assertSee('id="catalogStatusFilter"', false)
        ->assertSee('value="indoor"', false)
        ->assertSee('value="outdoor"', false)
        ->assertSee('value="inventaris"', false)
        ->assertSee('value="danger"', false)
        ->assertSee('value="warning"', false)
        ->assertSee('value="safe"', false);
});

it('can store a new plant and inventory item', function () {
    $this->post(route('tanaman.store'), [
        'nama_tanaman' => 'Lidah Mertua',
        'kelompok' => 'indoor',
        'harga_jual' => 45000,
        'batas_stok' => 5,
    ])->assertRedirect(route('katalog_barang'))
        ->assertSessionHas('status', 'Barang berhasil ditambahkan.');

    $this->assertDatabaseHas('tanaman', [
        'nama_tanaman' => 'Lidah Mertua',
        'kelompok' => 'indoor',
        'stok_sekarang' => 0,
    ]);

    $this->post(route('tanaman.store'), [
        'nama_tanaman' => 'Pot Plastik 15cm',
        'kelompok' => 'inventaris',
        'harga_jual' => 12000,
        'batas_stok' => 10,
    ])->assertRedirect(route('katalog_barang'));

    $this->assertDatabaseHas('tanaman', [
        'nama_tanaman' => 'Pot Plastik 15cm',
        'kelompok' => 'inventaris',
        'stok_sekarang' => 0,
    ]);
});

it('preserves transaction history and profit calculations when a plant is deleted from catalog', function () {
    $tanaman = Tanaman::create([
        'id_tanaman' => 'TNM-HAPUS-HISTORI',
        'nama_tanaman' => 'Tanaman Mau Dihapus',
        'kelompok' => 'indoor',
        'harga_jual' => 60000,
        'batas_stok' => 2,
        'stok_sekarang' => 10,
    ]);

    $currentDate = now()->format('Y-m-d');
    $currentYear = (string) now()->year;
    $currentMonth = (int) now()->month;

    // 1. Catat transaksi Masuk (Beli): harga 40.000
    $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Masuk',
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 10,
        'harga_satuan' => 40000,
        'tanggal' => $currentDate,
    ]);

    // 2. Catat transaksi Keluar (Jual): 2 pcs @ 60.000 -> Laba = (60.000 - 40.000) * 2 = 40.000
    $this->post(route('transaksi_harian.store'), [
        'jenis_aksi' => 'Keluar',
        'id_tanaman' => $tanaman->id_tanaman,
        'jumlah' => 2,
        'harga_satuan' => 60000,
        'tanggal' => $currentDate,
        'keterangan' => 'Penjualan sebelum dihapus',
    ]);

    // 3. Hapus tanaman dari katalog
    $this->delete(route('tanaman.destroy', $tanaman))
        ->assertRedirect(route('katalog_barang'))
        ->assertSessionHas('status', 'Barang berhasil dihapus.');

    $this->assertDatabaseMissing('tanaman', [
        'id_tanaman' => 'TNM-HAPUS-HISTORI',
    ]);

    // 4. Verifikasi riwayat transaksi tetap ada dan menampilkan nama tanaman snapshot
    $historyResponse = $this->get(route('transaksi_harian'));
    $historyResponse->assertOk()
        ->assertSee('Tanaman Mau Dihapus')
        ->assertSee('Penjualan sebelum dihapus');

    // 5. Verifikasi grafik laba tetap menghitung laba transaksi dari barang yang telah dihapus
    $dashboardResponse = $this->get(route('dashboard'));
    $dashboardResponse->assertOk();

    $chartData = $dashboardResponse->viewData('chartData');
    $thisMonthProfit = $chartData['monthly'][$currentYear][$currentMonth - 1]['value'];

    // Laba harus mencakup minimal 40.000 dari transaksi tanaman yang dihapus
    expect($thisMonthProfit)->toBeGreaterThanOrEqual(40000.0);
});
