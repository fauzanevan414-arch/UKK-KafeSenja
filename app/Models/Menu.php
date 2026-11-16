<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'harga_jual',
        'status_menu',
    ];

    protected $casts = [
        'harga_jual' => 'decimal:2',
    ];

    public function detailReseps(): HasMany
    {
        return $this->hasMany(DetailResep::class);
    }

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }
}
