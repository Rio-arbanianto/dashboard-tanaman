<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['id_tanaman', 'nama_tanaman', 'kelompok', 'harga_jual', 'batas_stok', 'stok_sekarang'])]
class Tanaman extends Model
{
    protected $table = 'tanaman';

    protected $primaryKey = 'id_tanaman';

    public $incrementing = false;

    protected $keyType = 'string';

    protected function casts(): array
    {
        return [
            'harga_jual' => 'decimal:2',
            'batas_stok' => 'integer',
            'stok_sekarang' => 'integer',
        ];
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'id_tanaman', 'id_tanaman');
    }
}
