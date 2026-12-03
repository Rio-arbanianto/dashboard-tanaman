<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('detail_transaksi', function (Blueprint $table) {
            // Drop constraint foreign key lama
            $table->dropForeign(['id_tanaman']);
        });

        Schema::table('detail_transaksi', function (Blueprint $table) {
            // Buat id_tanaman nullable agar bisa ON DELETE SET NULL
            $table->string('id_tanaman', 20)->nullable()->change();

            // Kolom snapshot historis
            $table->string('nama_tanaman', 100)->nullable()->after('id_tanaman');
            $table->string('kelompok', 50)->nullable()->after('nama_tanaman');
            $table->decimal('harga_beli_terbaru', 12, 2)->nullable()->default(0)->after('subtotal');

            // Tambahkan kembali foreign key dengan onDelete set null
            $table->foreign('id_tanaman')
                ->references('id_tanaman')
                ->on('tanaman')
                ->onDelete('set null')
                ->onUpdate('cascade');
        });

        // Backfill data snapshot untuk transaksi yang sudah ada
        $details = DB::table('detail_transaksi')
            ->join('tanaman', 'detail_transaksi.id_tanaman', '=', 'tanaman.id_tanaman')
            ->select('detail_transaksi.id_detail', 'detail_transaksi.id_tanaman', 'tanaman.nama_tanaman', 'tanaman.kelompok')
            ->get();

        foreach ($details as $d) {
            DB::table('detail_transaksi')
                ->where('id_detail', $d->id_detail)
                ->update([
                    'nama_tanaman' => $d->nama_tanaman,
                    'kelompok' => $d->kelompok,
                ]);
        }

        // Backfill harga_beli_terbaru untuk transaksi Keluar yang sudah ada
        $allMasuk = DB::table('detail_transaksi')
            ->join('transaksi', 'detail_transaksi.id_transaksi', '=', 'transaksi.id_transaksi')
            ->where('transaksi.jenis_aksi', 'Masuk')
            ->select('detail_transaksi.id_tanaman', 'detail_transaksi.harga_satuan', 'transaksi.tanggal', 'detail_transaksi.id_detail')
            ->orderBy('transaksi.tanggal', 'desc')
            ->orderByDesc('detail_transaksi.id_detail')
            ->get();

        $masukByTanaman = [];
        foreach ($allMasuk as $m) {
            $masukByTanaman[$m->id_tanaman][] = [
                'tanggal' => $m->tanggal,
                'harga' => (float) $m->harga_satuan,
            ];
        }

        $allKeluar = DB::table('detail_transaksi')
            ->join('transaksi', 'detail_transaksi.id_transaksi', '=', 'transaksi.id_transaksi')
            ->where('transaksi.jenis_aksi', 'Keluar')
            ->select('detail_transaksi.id_detail', 'detail_transaksi.id_tanaman', 'transaksi.tanggal')
            ->get();

        foreach ($allKeluar as $k) {
            $hargaBeli = 0.0;
            if (! empty($k->id_tanaman) && ! empty($masukByTanaman[$k->id_tanaman])) {
                foreach ($masukByTanaman[$k->id_tanaman] as $itemMasuk) {
                    if ($itemMasuk['tanggal'] <= $k->tanggal) {
                        $hargaBeli = $itemMasuk['harga'];
                        break;
                    }
                }
            }

            DB::table('detail_transaksi')
                ->where('id_detail', $k->id_detail)
                ->update([
                    'harga_beli_terbaru' => $hargaBeli,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_transaksi', function (Blueprint $table) {
            $table->dropForeign(['id_tanaman']);
            $table->dropColumn(['nama_tanaman', 'kelompok', 'harga_beli_terbaru']);
        });

        Schema::table('detail_transaksi', function (Blueprint $table) {
            $table->string('id_tanaman', 20)->nullable(false)->change();
            $table->foreign('id_tanaman')
                ->references('id_tanaman')
                ->on('tanaman')
                ->onDelete('restrict')
                ->onUpdate('cascade');
        });
    }
};
