<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bahan extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'satuan_dasar',
        'stok',
        'batas_minimum',
        'harga_per_satuan_dasar',
        'harga_diperbarui_pada',
    ];

    protected $casts = [
        'stok' => 'decimal:2',
        'batas_minimum' => 'decimal:2',
        'harga_per_satuan_dasar' => 'decimal:2',
        'harga_diperbarui_pada' => 'date',
    ];

    public function detailReseps(): HasMany
    {
        return $this->hasMany(DetailResep::class);
    }

    public function stokMasuks(): HasMany
    {
        return $this->hasMany(StokMasuk::class);
    }
}
