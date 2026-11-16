<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class TambahMenu extends Page
{
    protected string $view = 'filament.pages.tambah-menu';

    protected static ?string $navigationLabel = 'Tambah Menu';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Menu';

    protected static ?string $title = 'Tambah Menu';

    protected static ?string $slug = 'tambah-menu';

    protected static bool $shouldRegisterNavigation = false;
}
