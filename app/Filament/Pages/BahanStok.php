<?php

namespace App\Filament\Pages;

use App\Models\Bahan;
use Filament\Pages\Page;

class BahanStok extends Page
{
    protected string $view = 'filament.pages.bahan-stok';
    public string $search = '';
    protected function getViewData(): array
    {
        $semuaBahan = Bahan::all();

        $bahan = Bahan::query()
            ->when($this->search, function ($query) {
                $query->where('nama', 'like', '%' . $this->search . '%')
                    ->orWhere('kode', 'like', '%' . $this->search . '%');
            })
            ->orderBy('nama')
            ->get();

        return [
            'bahan' => $bahan,
            'totalBahan' => $semuaBahan->count(),
            'stokAman' => $semuaBahan->filter(
                fn($item) => $item->stok > $item->batas_minimum
            )->count(),
            'stokMenipis' => $semuaBahan->filter(
                fn($item) => $item->stok > 0 && $item->stok <= $item->batas_minimum
            )->count(),
            'stokHabis' => $semuaBahan->filter(
                fn($item) => $item->stok <= 0
            )->count(),
        ];
    }
}
