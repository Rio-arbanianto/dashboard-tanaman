<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id('id_detail');
            $table->string('id_transaksi', 30);
            $table->string('id_tanaman', 20);
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 15, 2);

            // Relasi (Foreign Keys)
            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')
                ->onDelete('cascade')->onUpdate('cascade');

            $table->foreign('id_tanaman')->references('id_tanaman')->on('tanaman')
                ->onDelete('restrict')->onUpdate('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};
