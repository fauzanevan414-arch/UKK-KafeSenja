<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\DetailResep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PelangganPesananController extends Controller
{
    public function index(Request $request)
    {
        $pesanan = Pesanan::with('detailPesanans.menu')
            ->where('pelanggan_id', $request->user()->id)
            ->latest('dibuat_pada')
            ->get();

        return response()->json([
            'pesanan' => $pesanan,
        ]);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_meja' => 'required|integer|between:1,10',
            'metode_bayar' => 'required|in:Tunai,QRIS',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|integer|distinct',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        $pesanan = DB::transaction(function () use ($request, $data) {

            $pelangganId = $request->user()->id;

            // Kunci akun agar tidak bisa membuat dua pesanan Baru bersamaan.
            $request->user()->newQuery()
                ->whereKey($pelangganId)
                ->lockForUpdate()
                ->firstOrFail();

            $pesananAktif = Pesanan::where('pelanggan_id', $pelangganId)
                ->where('status', 'Baru')
                ->exists();

            if ($pesananAktif) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Anda masih memiliki pesanan berstatus Baru.',
                ]);
            }

            $items = collect($data['items'])->keyBy('menu_id');
            $menuIds = $items->keys()->all();

            $menus = Menu::whereIn('id', $menuIds)
                ->where('status_menu', 'Aktif')
                ->get()
                ->keyBy('id');

            if ($menus->count() !== count($menuIds)) {
                throw ValidationException::withMessages([
                    'menu' => 'Ada menu yang tidak aktif atau tidak tersedia.',
                ]);
            }

            $subtotal = 0;
            $kebutuhanBahan = [];
            $detailPesanan = [];

            foreach ($items as $menuId => $item) {
                $menu = $menus->get($menuId);

                $resep = DetailResep::where('menu_id', $menuId)->get();

                if ($resep->isEmpty()) {
                    throw ValidationException::withMessages([
                        'menu' => "Menu {$menu->nama} belum memiliki resep.",
                    ]);
                }

                $jumlah = (int) $item['jumlah'];

                $subtotal += (float) $menu->harga_jual * $jumlah;

                $detailPesanan[] = [
                    'menu_id' => $menu->id,
                    'jumlah_porsi' => $jumlah,
                    'harga_jual_saat_pesan' => $menu->harga_jual,
                ];

                foreach ($resep as $detail) {
                    $bahanId = $detail->bahan_id;

                    $kebutuhanBahan[$bahanId] =
                        ($kebutuhanBahan[$bahanId] ?? 0)
                        + ((float) $detail->takaran * $jumlah);
                }
            }

            // Kunci stok semua bahan selama transaksi.
            $bahans = Bahan::whereIn('id', array_keys($kebutuhanBahan))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $bahanKurang = [];

            foreach ($kebutuhanBahan as $bahanId => $kebutuhan) {
                $bahan = $bahans->get($bahanId);

                if (!$bahan || (float) $bahan->stok < $kebutuhan) {
                    $nama = $bahan?->nama ?? "Bahan ID {$bahanId}";
                    $stok = (float) ($bahan?->stok ?? 0);

                    $bahanKurang[] =
                        "{$nama} (stok: {$stok}, kebutuhan: {$kebutuhan})";
                }
            }

            if (!empty($bahanKurang)) {
                throw ValidationException::withMessages([
                    'stok' => 'Stok bahan tidak mencukupi: '
                        . implode('; ', $bahanKurang),
                ]);
            }

            $service = $subtotal * 0.05;
            $pajak = ($subtotal + $service) * 0.10;
            $total = $subtotal + $service + $pajak;

            $pesanan = Pesanan::create([
                'pelanggan_id' => $pelangganId,
                'kasir_id' => null,
                'nomor_meja' => $data['nomor_meja'],
                'metode_bayar' => $data['metode_bayar'],
                'status' => 'Baru',
                'subtotal' => $subtotal,
                'service_charge' => $service,
                'pajak' => $pajak,
                'total' => $total,
                'dibuat_pada' => now(),
            ]);

            foreach ($detailPesanan as $detail) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    ...$detail,
                ]);
            }

            foreach ($kebutuhanBahan as $bahanId => $kebutuhan) {
                $bahans[$bahanId]->stok -= $kebutuhan;
                $bahans[$bahanId]->save();
            }

            return $pesanan;
        });

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'pesanan' => $pesanan->load('detailPesanans.menu'),
        ], 201);
    }
}
