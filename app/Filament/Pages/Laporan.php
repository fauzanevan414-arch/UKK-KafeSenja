<?php

namespace App\Filament\Pages;

use App\Models\Menu;
use App\Models\Bahan;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class Laporan extends Page
{
    protected string $view = 'filament.pages.laporan';

    public string $tanggalMulai = '';

    public string $tanggalAkhir = '';

    public function mount(): void
    {
        $this->tanggalMulai = now()->toDateString();
        $this->tanggalAkhir = now()->toDateString();
    }

    public function getViewData(): array
    {
        $mulai = $this->tanggalMulai ?: now()->toDateString();
        $akhir = $this->tanggalAkhir ?: now()->toDateString();

        // Pastikan rentang tanggal tidak terbalik.
        if ($mulai > $akhir) {
            [$mulai, $akhir] = [$akhir, $mulai];
        }

        // Pesanan yang benar-benar selesai.
        $pesananSelesai = Pesanan::where('status', 'Selesai')
            ->whereDate('dibuat_pada', '>=', $mulai)
            ->whereDate('dibuat_pada', '<=', $akhir);

        // Ringkasan penjualan.
        $totalPenjualan = (clone $pesananSelesai)->sum('total');
        $jumlahPesanan = (clone $pesananSelesai)->count();

        $detailTerjual = DetailPesanan::with('menu')
            ->whereHas('pesanan', function ($query) use ($mulai, $akhir) {
                $query->where('status', 'Selesai')
                    ->whereDate('dibuat_pada', '>=', $mulai)
                    ->whereDate('dibuat_pada', '<=', $akhir);
            })
            ->get();

        $menuTerjual = $detailTerjual->sum('jumlah_porsi');

        // Rekap penjualan per menu.
        $penjualanPerMenu = $detailTerjual
            ->groupBy('menu_id')
            ->map(function ($details) {
                $menu = $details->first()->menu;

                return [
                    'nama' => $menu?->nama ?? 'Menu tidak ditemukan',
                    'terjual' => $details->sum('jumlah_porsi'),
                    'pendapatan' => $details->sum(
                        fn ($detail) =>
                            (float) $detail->harga_jual_saat_pesan
                            * $detail->jumlah_porsi
                    ),
                ];
            })
            ->sortByDesc('terjual')
            ->values();

        // Daftar bahan menipis dan habis.
        $bahanMenipis = Bahan::whereColumn('stok', '<=', 'batas_minimum')
            ->orderBy('stok')
            ->get();

        // Hitung HPP dan margin setiap menu.
        $marginPerMenu = Menu::with('detailReseps.bahan')
            ->orderBy('nama')
            ->get()
            ->map(function ($menu) use ($detailTerjual) {
                $hpp = $menu->detailReseps->sum(function ($detail) {
                    if (!$detail->bahan) {
                        return 0;
                    }

                    return (float) $detail->takaran
                        * (float) ($detail->bahan->harga_per_satuan_dasar ?? 0);
                });

                $hargaJual = (float) $menu->harga_jual;
                $margin = $hargaJual - $hpp;

                $jumlahTerjual = $detailTerjual
                    ->where('menu_id', $menu->id)
                    ->sum('jumlah_porsi');

                return [
                    'nama' => $menu->nama,
                    'harga_jual' => $hargaJual,
                    'hpp' => $hpp,
                    'margin' => $margin,
                    'terjual' => $jumlahTerjual,
                    'total_margin' => $margin * $jumlahTerjual,
                ];
            });

        return [
            'tanggalMulai' => $mulai,
            'tanggalAkhir' => $akhir,
            'totalPenjualan' => $totalPenjualan,
            'jumlahPesanan' => $jumlahPesanan,
            'menuTerjual' => $menuTerjual,
            'penjualanPerMenu' => $penjualanPerMenu,
            'bahanMenipis' => $bahanMenipis,
            'marginPerMenu' => $marginPerMenu,
        ];
    }
}
