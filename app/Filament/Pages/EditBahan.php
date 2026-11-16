<?php

namespace App\Filament\Pages;

use App\Models\Bahan;
use Filament\Pages\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class EditBahan extends Page
{
    protected string $view = 'filament.pages.edit-bahan';

    protected static bool $shouldRegisterNavigation = false;

    public ?Bahan $bahan = null;

    public string $nama = '';
    public string $batas_minimum = '0';
    public string $harga_per_satuan_dasar = '';

    public function mount(): void
    {
        $id = request()->query('record');

        $this->bahan = Bahan::findOrFail($id);

        $this->nama = $this->bahan->nama;
        $this->batas_minimum = (string) $this->bahan->batas_minimum;
        $this->harga_per_satuan_dasar =
            (string) ($this->bahan->harga_per_satuan_dasar ?? '');
    }

    public function simpan(): RedirectResponse
    {
        $this->validate([
            'nama' => 'required|string|max:255',
            'batas_minimum' => 'required|numeric|min:0',
            'harga_per_satuan_dasar' => 'nullable|numeric|min:0',
        ]);

        $this->bahan->update([
            'nama' => trim($this->nama),
            'batas_minimum' => $this->batas_minimum,
            'harga_per_satuan_dasar' =>
                $this->harga_per_satuan_dasar === ''
                    ? null
                    : $this->harga_per_satuan_dasar,
        ]);

        return Redirect::to(BahanStok::getUrl())
            ->with('success', 'Data bahan berhasil diperbarui.');
    }
}
