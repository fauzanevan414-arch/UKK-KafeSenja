<?php

namespace App\Filament\Pages;

use App\Models\Bahan;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TambahBahan extends Page
{
    protected string $view = 'filament.pages.tambah-bahan';

    protected static ?string $navigationLabel = 'Tambah Bahan';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Stok';

    protected static ?string $title = 'Tambah Bahan';

    protected static ?string $slug = 'tambah-bahan';

    protected static bool $shouldRegisterNavigation = false;

    public string $nama = '';
    public string $satuan_dasar = '';
    public string $batas_minimum = '0';
    public string $harga_per_satuan_dasar = '';

    public function simpan()
    {
        $this->validate([
            'nama' => 'required|string|max:255',
            'satuan_dasar' => 'required|in:g,ml,pcs',
            'batas_minimum' => 'required|numeric|min:0',
            'harga_per_satuan_dasar' => 'required|numeric|min:0',
        ]);

        $nama = trim($this->nama);

        $namaSudahAda = Bahan::whereRaw(
            'LOWER(nama) = ?',
            [mb_strtolower($nama)]
        )->exists();

        if ($namaSudahAda) {
            throw ValidationException::withMessages([
                'nama' => 'Nama bahan sudah terdaftar.',
            ]);
        }

        DB::transaction(function () use ($nama) {
            $nomor = 1;

            do {
                $kode = 'BHN-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);
                $sudahAda = Bahan::where('kode', $kode)->exists();
                $nomor++;
            } while ($sudahAda);

            Bahan::create([
                'kode' => $kode,
                'nama' => $nama,
                'satuan_dasar' => $this->satuan_dasar,
                'stok' => 0,
                'batas_minimum' => $this->batas_minimum,
                'harga_per_satuan_dasar' => $this->harga_per_satuan_dasar,
                'harga_diperbarui_pada' => null,
            ]);
        });

        return redirect()
            ->to(BahanStok::getUrl())
            ->with('success', 'Bahan berhasil ditambahkan.');
    }
}