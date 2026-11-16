<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class StokMasuk extends Page
{
    protected string $view = 'filament.pages.stok-masuk';

    protected static ?string $navigationLabel = 'Riwayat Stok Masuk';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Stok';

    protected static ?string $title = 'Riwayat Stok Masuk';

    protected static ?string $slug = 'stok-masuk';
}
