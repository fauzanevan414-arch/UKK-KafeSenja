<?php

namespace App\Filament\Pages;

use App\Models\Menu;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Livewire\WithFileUploads;
use App\Models\Bahan;
use App\Models\DetailResep;
use Illuminate\Support\Facades\DB;

class MenuResep extends Page
{
    use WithFileUploads;

    public bool $showImportMenuModal = false;
    public bool $showImportResepModal = false;

    public bool $showEditMenuModal = false;

    public ?int $editMenuId = null;
    public string $editNama = '';
    public string $editKategori = '';
    public $editHarga = '';

    public array $editResep = [];

    public $fileMenu = null;
    public $fileKategori = null;
    public $fileResep = null;

    public function openImportMenuModal(): void
    {
        $this->reset(['fileMenu', 'fileKategori']);
        $this->showImportMenuModal = true;
    }

    public function closeImportMenuModal(): void
    {
        $this->showImportMenuModal = false;
        $this->reset(['fileMenu', 'fileKategori']);
    }

    public function openImportResepModal(): void
    {
        $this->reset(['fileResep']);
        $this->showImportResepModal = true;
    }

    public function closeImportResepModal(): void
    {
        $this->showImportResepModal = false;
        $this->reset(['fileResep']);
    }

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

            'daftarKategori' => Menu::whereNotNull('kategori')
                ->distinct()
                ->orderBy('kategori')
                ->pluck('kategori'),

            'daftarBahan' => Bahan::orderBy('nama')->get(),
        ];
    }

    public function importMenu(): void
    {
        $this->validate([
            'fileMenu' => 'required|file|mimes:csv,txt|max:5120',
            'fileKategori' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $kategori = $this->readCsv($this->fileKategori->getRealPath());
        $dataMenu = $this->readCsv($this->fileMenu->getRealPath());

        // Ambil nama kategori dari file master
        $daftarKategori = [];

        foreach ($kategori as $row) {
            $daftarKategori[] = trim($row['nama_kategori']);
        }

        $jumlahBerhasil = 0;
        $dilewati = 0;

        DB::transaction(function () use ($dataMenu, $daftarKategori, &$jumlahBerhasil, &$dilewati) {
            foreach ($dataMenu as $row) {
                $kode = trim($row['kode']);
                $nama = trim($row['nama_menu']);
                $kategori = trim($row['kategori']);
                $harga = (float) $row['harga_jual'];

                if (!in_array($kategori, $daftarKategori)) {
                    throw new \RuntimeException("Kategori {$kategori} tidak ditemukan.");
                }

                // Lewati menu yang sudah ada
                if (Menu::where('kode', $kode)->exists()) {
                    $dilewati++;
                    continue;
                }

                Menu::create([
                    'kode' => $kode,
                    'nama' => $nama,
                    'kategori' => $kategori,
                    'harga_jual' => $harga,
                    'status_menu' => 'Aktif',
                ]);

                $jumlahBerhasil++;
            }
        });

        $this->closeImportMenuModal();

        Notification::make()
            ->title('Impor menu berhasil')
            ->body("{$jumlahBerhasil} menu ditambahkan, {$dilewati} menu dilewati.")
            ->success()
            ->send();
    }


    public function importResep(): void
    {
        $this->validate([
            'fileResep' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $dataResep = $this->readCsv($this->fileResep->getRealPath());

        $berhasil = 0;
        $dilewati = 0;

        DB::transaction(function () use ($dataResep, &$berhasil, &$dilewati) {
            foreach ($dataResep as $row) {
                $kodeMenu = trim($row['kode_menu']);
                $namaBahan = trim($row['nama_bahan']);
                $takaran = $row['takaran'];
                $satuan = strtolower(trim($row['satuan']));

                if (!is_numeric($takaran) || (float) $takaran <= 0) {
                    $dilewati++;
                    continue;
                }

                $takaran = (float) $takaran;

                // Cari menu berdasarkan kode
                $menu = Menu::where('kode', $kodeMenu)->first();

                if (!$menu) {
                    $dilewati++;
                    continue;
                }

                // Samakan penulisan nama bahan
                if (strtolower($namaBahan) == 'biji kopi arabica') {
                    $namaBahan = 'Biji kopi arabika';
                }

                // Cari bahan berdasarkan nama
                $bahan = Bahan::whereRaw(
                    'LOWER(nama) = ?',
                    [strtolower($namaBahan)]
                )->first();

                if (!$bahan) {
                    $dilewati++;
                    continue;
                }

                // Periksa satuan
                if ($satuan != $bahan->satuan_dasar) {
                    $dilewati++;
                    continue;
                }

                // Lewati resep yang sudah ada
                $sudahAda = DetailResep::where('menu_id', $menu->id)
                    ->where('bahan_id', $bahan->id)
                    ->exists();

                if ($sudahAda) {
                    $dilewati++;
                    continue;
                }

                DetailResep::create([
                    'menu_id' => $menu->id,
                    'bahan_id' => $bahan->id,
                    'takaran' => $takaran,
                    'created_at' => now(),
                    'updated_at' => now(),

                ]);

                $berhasil++;
            }
        });

        $this->closeImportResepModal();

        Notification::make()
            ->title('Impor resep berhasil')
            ->body("{$berhasil} resep ditambahkan, {$dilewati} data dilewati.")
            ->success()
            ->send();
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

    public function openEditMenuModal(int $menuId): void
    {
        $menu = Menu::with('detailReseps')->findOrFail($menuId);

        $this->editMenuId = $menu->id;
        $this->editNama = $menu->nama;
        $this->editKategori = $menu->kategori;
        $this->editHarga = $menu->harga_jual;

        $this->editResep = $menu->detailReseps->map(function ($detail) {
            return [
                'id' => $detail->id,
                'bahan_id' => $detail->bahan_id,
                'takaran' => $detail->takaran,
            ];
        })->toArray();

        $this->showEditMenuModal = true;
    }

    public function tambahBarisResep(): void
    {
        $this->editResep[] = [
            'id' => null,
            'bahan_id' => '',
            'takaran' => '',
        ];
    }

    public function hapusBarisResep(int $index): void
    {
        unset($this->editResep[$index]);

        $this->editResep = array_values($this->editResep);
    }

    public function simpanEditMenu(): void
    {
        $this->validate([
            'editNama' => 'required|string|max:255',
            'editKategori' => 'required|string|max:100',
            'editHarga' => 'required|numeric|min:1',
            'editResep' => 'required|array|min:1',
            'editResep.*.bahan_id' => 'required|exists:bahans,id',
            'editResep.*.takaran' => 'required|numeric|min:0.01',
        ]);

        $menu = Menu::findOrFail($this->editMenuId);

        $bahanIds = array_column($this->editResep, 'bahan_id');

        if (count($bahanIds) !== count(array_unique($bahanIds))) {
            $this->addError('editResep', 'Bahan yang sama tidak boleh dipilih dua kali.');
            return;
        }

        foreach ($this->editResep as $resep) {
            $bahan = Bahan::findOrFail($resep['bahan_id']);

            if (!in_array($bahan->satuan_dasar, ['g', 'ml', 'pcs'], true)) {
                $this->addError('editResep', 'Satuan bahan tidak valid.');
                return;
            }
        }

        DB::transaction(function () use ($menu) {
            $menu->update([
                'nama' => $this->editNama,
                'kategori' => $this->editKategori,
                'harga_jual' => $this->editHarga,
            ]);

            DB::table('detail_reseps')
                ->where('menu_id', $menu->id)
                ->delete();

            foreach ($this->editResep as $resep) {
                DB::table('detail_reseps')->insert([
                    'menu_id' => $menu->id,
                    'bahan_id' => $resep['bahan_id'],
                    'takaran' => $resep['takaran'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        $this->showEditMenuModal = false;
        $this->reset(['editMenuId', 'editNama', 'editKategori', 'editHarga', 'editResep']);

        Notification::make()
            ->title('Menu berhasil diperbarui')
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

    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');

        if (!$handle) {
            throw new \RuntimeException('File CSV tidak dapat dibaca.');
        }

        $header = fgetcsv($handle);

        if (!$header) {
            fclose($handle);
            throw new \RuntimeException('Header CSV tidak ditemukan.');
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

        $header = array_map('trim', $header);
        $hasil = [];

        while (($data = fgetcsv($handle)) !== false) {
            if (count($data) == count($header)) {
                $hasil[] = array_combine($header, $data);
            }
        }

        fclose($handle);

        return $hasil;
    }
}
