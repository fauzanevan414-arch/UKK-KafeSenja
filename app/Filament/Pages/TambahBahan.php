<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class TambahBahan extends Page
{
    protected string $view = 'filament.pages.tambah-bahan';

    protected static ?string $navigationLabel = 'Tambah Bahan';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Stok';

    protected static ?string $title = 'Tambah Bahan';

    protected static ?string $slug = 'tambah-bahan';

    protected static bool $shouldRegisterNavigation = false;
}