<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\StokMasuk as ModelStokMasuk;

class StokMasuk extends Page
{
    protected string $view = 'filament.pages.stok-masuk';

    protected static ?string $navigationLabel = 'Riwayat Stok Masuk';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Stok';

    protected static ?string $title = 'Riwayat Stok Masuk';

    protected static ?string $slug = 'stok-masuk';

    public function getViewData(): array
    {
        return [
            'totalPencatatan' => ModelStokMasuk::count(),

            'bahanDitambahkan' => ModelStokMasuk::distinct('bahan_id')
                ->count('bahan_id'),

            'pencatatanHariIni' => ModelStokMasuk::whereDate(
                'tanggal',
                today()
            )->count(),

            'stokMasuk' => ModelStokMasuk::with('bahan')
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->paginate(10),
        ];
    }
}
