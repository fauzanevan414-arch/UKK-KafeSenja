<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bahan extends Model
{
    protected $fillable = [
        'nama',
        'satuan_dasar',
        'stok',
        'batas_minimum',
        'harga_per_satuan_dasar',
        'harga_diperbarui_pada',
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