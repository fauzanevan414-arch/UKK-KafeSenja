<?php

namespace App\Filament\Pages;

use App\Models\Bahan;
use App\Models\StokMasuk;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\WithFileUploads;
use Illuminate\Validation\ValidationException;
use App\Services\SupplierService;

class BahanStok extends Page
{
    use WithFileUploads;

    protected string $view = 'filament.pages.bahan-stok';

    public string $search = '';

    public bool $showImportModal = false;

    public $fileBahan = null;

    public $fileStokDemo = null;

    public function sinkronisasiSupplier(): void
    {
        $hasil = app(SupplierService::class)->sinkronisasi();

        $notifikasi = \Filament\Notifications\Notification::make()
            ->title($hasil['berhasil'] ? 'Sinkronisasi Supplier Berhasil' : 'Sinkronisasi Supplier Gagal')
            ->body($hasil['pesan']);

        if ($hasil['berhasil']) {
            $notifikasi->success();
        } else {
            $notifikasi->warning();
        }

        $notifikasi->send();
    }

    public function openImportModal(): void
    {
        $this->reset(['fileBahan', 'fileStokDemo']);
        $this->showImportModal = true;
    }

    public function closeImportModal(): void
    {
        $this->showImportModal = false;
        $this->reset(['fileBahan', 'fileStokDemo']);
    }

    public function importBahan(): void
    {
        $this->validate([
            'fileBahan' => 'required|file|mimes:csv,txt|max:5120',
            'fileStokDemo' => 'required|file|mimes:csv,txt|max:5120',
        ], [
            'fileBahan.required' => 'Silakan pilih file bahan.csv.',
            'fileStokDemo.required' => 'Silakan pilih file seed_stok_demo.csv.',
            '*.mimes' => 'File harus berformat CSV.',
            '*.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $manajerId = Auth::id();

        if (!$manajerId) {
            throw ValidationException::withMessages([
                'fileBahan' => 'Sesi login tidak ditemukan. Silakan login kembali.',
            ]);
        }

        $jumlahBahan = 0;
        $jumlahStok = 0;
        $dilewati = 0;

        DB::transaction(function () use (
            $manajerId,
            &$jumlahBahan,
            &$jumlahStok,
            &$dilewati
        ) {
            // 1. Impor master bahan dan stok awal
            $dataBahan = $this->readCsv($this->fileBahan->getRealPath());

            foreach ($dataBahan as $row) {
                $kode = trim($row['kode'] ?? '');
                $nama = trim($row['nama_bahan'] ?? '');
                $stok = (float) ($row['stok_awal'] ?? 0);
                $satuan = strtolower(trim($row['satuan'] ?? ''));
                $harga = (float) ($row['harga_per_satuan'] ?? 0);

                if ($kode === '' || $nama === '') {
                    throw new \RuntimeException(
                        'Ditemukan baris bahan tanpa kode atau nama.'
                    );
                }

                if (!in_array($satuan, ['kg', 'liter', 'g', 'ml', 'pcs'])) {
                    throw new \RuntimeException(
                        "Satuan bahan {$nama} tidak dikenali: {$satuan}."
                    );
                }

                // Konversi ke satuan dasar database
                if ($satuan === 'kg') {
                    $stok *= 1000;
                    $harga /= 1000;
                    $satuanDasar = 'g';
                } elseif ($satuan === 'liter') {
                    $stok *= 1000;
                    $harga /= 1000;
                    $satuanDasar = 'ml';
                } else {
                    $satuanDasar = $satuan;
                }

                $sudahAda = Bahan::where('kode', $kode)
                    ->orWhereRaw('LOWER(nama) = ?', [mb_strtolower($nama)])
                    ->exists();

                if ($sudahAda) {
                    $dilewati++;
                    continue;
                }

                Bahan::create([
                    'kode' => $kode,
                    'nama' => $nama,
                    'satuan_dasar' => $satuanDasar,
                    'stok' => $stok,
                    'batas_minimum' => 0,
                    'harga_per_satuan_dasar' => $harga,
                    'harga_diperbarui_pada' => null,
                ]);

                $jumlahBahan++;
            }

            // 2. Impor tambahan stok demo
            $dataStok = $this->readCsv($this->fileStokDemo->getRealPath());

            foreach ($dataStok as $row) {
                $nama = trim($row['nama_bahan'] ?? '');
                $jumlah = (float) ($row['jumlah'] ?? 0);
                $satuan = strtolower(trim($row['satuan'] ?? ''));

                if ($nama === '' || $jumlah <= 0) {
                    throw new \RuntimeException(
                        'Ditemukan baris stok demo yang tidak valid.'
                    );
                }

                if (!in_array($satuan, ['kg', 'liter', 'g', 'ml', 'pcs'])) {
                    throw new \RuntimeException(
                        "Satuan stok demo {$nama} tidak dikenali."
                    );
                }

                if ($satuan === 'kg' || $satuan === 'liter') {
                    $jumlah *= 1000;
                }

                $bahan = Bahan::whereRaw(
                    'LOWER(nama) = ?',
                    [mb_strtolower($nama)]
                )->first();

                if (!$bahan) {
                    throw new \RuntimeException(
                        "Bahan {$nama} dari seed_stok_demo.csv tidak ditemukan."
                    );
                }

                // Pastikan satuan sesuai satuan dasar bahan
                $satuanDasar = match ($satuan) {
                    'kg' => 'g',
                    'liter' => 'ml',
                    default => $satuan,
                };

                if ($satuanDasar !== $bahan->satuan_dasar) {
                    throw new \RuntimeException(
                        "Satuan {$nama} tidak sesuai dengan satuan dasar bahan."
                    );
                }

                // Tambahkan stok, bukan mengganti stok lama
                $bahan->increment('stok', $jumlah);

                // Catat sebagai transaksi stok masuk
                StokMasuk::create([
                    'bahan_id' => $bahan->id,
                    'manajer_id' => $manajerId,
                    'tanggal' => now()->toDateString(),
                    'jumlah' => $jumlah,
                    'harga_total' => 0,
                    'keterangan' => 'Stok awal dari CSV demo',
                ]);

                $jumlahStok++;
            }
        });

        $this->closeImportModal();

        \Filament\Notifications\Notification::make()
            ->title('Impor bahan berhasil')
            ->body(
                "{$jumlahBahan} bahan ditambahkan, {$jumlahStok} stok masuk dicatat, {$dilewati} data bahan dilewati karena sudah ada."
            )
            ->success()
            ->send();
    }

    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');

        if (!$handle) {
            throw new \RuntimeException('File CSV tidak dapat dibaca.');
        }

        $barisPertama = fgets($handle);
        rewind($handle);

        // Deteksi pemisah kolom CSV
        $jumlahKoma = substr_count($barisPertama, ',');
        $jumlahTitikKoma = substr_count($barisPertama, ';');
        $delimiter = $jumlahTitikKoma > $jumlahKoma ? ';' : ',';

        $header = fgetcsv($handle, 0, $delimiter);

        if (!$header) {
            fclose($handle);
            throw new \RuntimeException('Header CSV tidak ditemukan.');
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
        $header = array_map(
            fn($item) => strtolower(trim($item)),
            $header
        );

        $hasil = [];

        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count($data) !== count($header)) {
                continue;
            }

            $hasil[] = array_combine($header, $data);
        }

        fclose($handle);

        return $hasil;
    }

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
