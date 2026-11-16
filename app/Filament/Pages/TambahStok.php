<?php

namespace App\Filament\Pages;

use App\Models\Bahan;
use Illuminate\Support\Facades\Auth;
use App\Models\StokMasuk as ModelStokMasuk;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TambahStok extends Page
{
    protected string $view = 'filament.pages.tambah-stok';

    protected static ?string $navigationLabel = 'Tambah Stok';

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Stok';

    protected static ?string $title = 'Tambah Stok';

    protected static ?string $slug = 'tambah-stok';

    protected static bool $shouldRegisterNavigation = false;

    public string $tanggal = '';

    public ?int $bahan_id = null;

    public string $jumlah = '';

    public string $harga_total = '';

    public string $keterangan = '';

    public function mount(): void
    {
        $this->tanggal = now()->format('Y-m-d');
    }

    public function getBahanProperty()
    {
        return Bahan::orderBy('nama')->get();
    }

    public function getSatuanProperty(): string
    {
        return $this->bahan_id
            ? (string) Bahan::find($this->bahan_id)?->satuan_dasar
            : '';
    }

    public function simpan()
    {
        $this->validate([
            'tanggal' => 'required|date',
            'bahan_id' => 'required|exists:bahans,id',
            'jumlah' => 'required|numeric|gt:0',
            'harga_total' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () {
            $bahan = Bahan::whereKey($this->bahan_id)
                ->lockForUpdate()
                ->firstOrFail();

            $jumlah = (float) $this->jumlah;
            $hargaTotal = (float) $this->harga_total;

            ModelStokMasuk::create([
                'bahan_id' => $bahan->id,
                'manajer_id' => Auth::id(),
                'tanggal' => $this->tanggal,
                'jumlah' => $jumlah,
                'harga_total' => $hargaTotal,
                'keterangan' => $this->keterangan ?: null,
            ]);

            $stokLama = (float) $bahan->stok;
            $hargaLama = (float) ($bahan->harga_per_satuan_dasar ?? 0);

            $stokBaru = $stokLama + $jumlah;

            if ($hargaTotal > 0 && $stokBaru > 0) {
                $totalNilaiLama = $stokLama * $hargaLama;

                $hargaBaru = (
                    $totalNilaiLama + $hargaTotal
                ) / $stokBaru;

                $bahan->harga_per_satuan_dasar = $hargaBaru;
                $bahan->harga_diperbarui_pada = $this->tanggal;
            }

            $bahan->stok = $stokBaru;
            $bahan->save();
        });

        return redirect()
            ->to(StokMasuk::getUrl())
            ->with('success', 'Stok berhasil ditambahkan.');
    }
}
