<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class TambahStok extends Page
{
    protected string $view = 'filament.pages.tambah-stok';

    protected static ?string $navigationLabel = 'Tambah Stok';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Stok';

    protected static ?string $title = 'Tambah Stok';

    protected static ?string $slug = 'tambah-stok';

    protected static bool $shouldRegisterNavigation = false;
}
