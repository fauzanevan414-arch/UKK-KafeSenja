<?php

namespace App\Filament\Pages;

use App\Models\Menu;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class MenuResep extends Page
{
    protected string $view = 'filament.pages.menu-resep';

    public string $search = '';

    public int $halaman = 1;

    public function getViewData(): array
    {
        $semuaMenu = Menu::with('detailReseps.bahan')->get();

        foreach ($semuaMenu as $menu) {
            $menu->status_ketersediaan = $this->cekKetersediaan($menu);
        }

        $totalMenu = $semuaMenu->count();

        $menuTersedia = $semuaMenu->where('status_ketersediaan', 'Tersedia')->count();

        $menuTidakTersedia = $totalMenu - $menuTersedia;

        $query = Menu::with('detailReseps.bahan');

        if (trim($this->search) !== '') {
            $query->where(function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                    ->orWhere('kode', 'like', '%' . $this->search . '%');
            });
        }

        $jumlahHasil = (clone $query)->count();
        $jumlahHalaman = max(1, (int) ceil($jumlahHasil / 10));

        $this->halaman = min($this->halaman, $jumlahHalaman);

        $daftarMenu = $query
            ->orderBy('nama')
            ->paginate(10, ['*'], 'page', $this->halaman);

        foreach ($daftarMenu as $menu) {
            $menu->status_ketersediaan = $this->cekKetersediaan($menu);
        }

        return [
            'totalMenu' => $totalMenu,
            'menuTersedia' => $menuTersedia,
            'menuTidakTersedia' => $menuTidakTersedia,
            'daftarMenu' => $daftarMenu,
            'halaman' => $this->halaman,
        ];
    }

    private function cekKetersediaan(Menu $menu): string
    {
        if ($menu->status_menu !== 'Aktif') {
            return 'Nonaktif';
        }

        if ($menu->detailReseps->isEmpty()) {
            return 'Habis';
        }

        foreach ($menu->detailReseps as $detail) {
            $bahan = $detail->bahan;

            if (!$bahan || (float) $bahan->stok < (float) $detail->takaran) {
                return 'Habis';
            }
        }

        return 'Tersedia';
    }

    public function ubahStatusMenu(int $menuId): void
    {
        $menu = Menu::findOrFail($menuId);

        $menu->status_menu = $menu->status_menu === 'Aktif'
            ? 'Nonaktif'
            : 'Aktif';

        $menu->save();

        Notification::make()
            ->title('Status menu berhasil diperbarui')
            ->body($menu->nama . ' sekarang ' . $menu->status_menu . '.')
            ->success()
            ->send();
    }

    public function nextPage(): void
    {
        $this->halaman++;
    }

    public function previousPage(): void
    {
        $this->halaman = max(1, $this->halaman - 1);
    }
}
