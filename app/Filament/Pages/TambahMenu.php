<?php

namespace App\Filament\Pages;

use App\Models\Bahan;
use App\Models\Menu;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TambahMenu extends Page
{
    protected string $view = 'filament.pages.tambah-menu';

    protected static ?string $navigationLabel = 'Tambah Menu';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Menu';

    protected static ?string $title = 'Tambah Menu';

    protected static ?string $slug = 'tambah-menu';

    protected static bool $shouldRegisterNavigation = false;

    public string $nama = '';

    public string $kategori = '';

    public string $harga_jual = '';

    public string $status_menu = 'Aktif';

    public array $resep = [
        ['bahan_id' => '', 'takaran' => ''],
    ];

    public function getBahanProperty()
    {
        return Bahan::orderBy('nama')->get();
    }

    public function tambahBahanResep(): void
    {
        $this->resep[] = [
            'bahan_id' => '',
            'takaran' => '',
        ];
    }

    public function hapusBahanResep(int $index): void
    {
        if (count($this->resep) > 1) {
            unset($this->resep[$index]);
            $this->resep = array_values($this->resep);
        }
    }

    public function simpan()
    {
        $this->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:Makanan,Minuman',
            'harga_jual' => 'required|numeric|min:0',
            'status_menu' => 'required|in:Aktif,Nonaktif,Habis',
            'resep' => 'required|array|min:1',
            'resep.*.bahan_id' => 'required|exists:bahans,id',
            'resep.*.takaran' => 'required|numeric|gt:0',
        ]);

        $bahanIds = array_column($this->resep, 'bahan_id');

        if (count($bahanIds) !== count(array_unique($bahanIds))) {
            throw ValidationException::withMessages([
                'resep' => 'Bahan yang sama tidak boleh dimasukkan dua kali. Gabungkan takarannya.',
            ]);
        }

        DB::transaction(function () {
            $nomor = 1;

            do {
                $kode = 'MNU-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);
                $sudahAda = Menu::where('kode', $kode)->exists();
                $nomor++;
            } while ($sudahAda);

            $menu = Menu::create([
                'kode' => $kode,
                'nama' => trim($this->nama),
                'kategori' => $this->kategori,
                'harga_jual' => $this->harga_jual,
                'status_menu' => $this->status_menu,
            ]);

            foreach ($this->resep as $item) {
                DB::table('detail_reseps')->insert([
                    'menu_id' => $menu->id,
                    'bahan_id' => $item['bahan_id'],
                    'takaran' => $item['takaran'],
                ]);
            }
        });

        return redirect()
            ->to(MenuResep::getUrl())
            ->with('success', 'Menu dan resep berhasil disimpan.');
    }
}
