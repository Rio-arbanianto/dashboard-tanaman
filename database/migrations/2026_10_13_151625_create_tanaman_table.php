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
        Schema::create('tanaman', function (Blueprint $table) {
            $table->string('id_tanaman', 20)->primary();
            $table->string('nama_tanaman', 100);
            $table->string('kelompok', 50)->nullable();
            $table->decimal('harga_jual', 12, 2);
            $table->integer('batas_stok')->default(0);
            $table->integer('stok_sekarang')->default(0);
            $table->timestamps(); // Menambahkan created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanaman');
    }
};
