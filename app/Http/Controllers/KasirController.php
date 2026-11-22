<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Menu;
use App\Models\Bahan;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\DetailResep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;


class KasirController extends Controller
{

    public function buatPesanan(): View
    {
        $menus = Menu::where('status_menu', 'Aktif')
            ->whereHas('detailReseps')
            ->whereDoesntHave('detailReseps', function ($query) {
                $query->whereHas('bahan', function ($bahan) {
                    $bahan->whereColumn(
                        'bahans.stok',
                        '<',
                        'detail_reseps.takaran'
                    );
                });
            })
            ->with('detailReseps.bahan')
            ->orderBy('nama')
            ->paginate(4);

        $keranjang = session()->get('keranjang_kasir', []);

        $subtotal = collect($keranjang)->sum(function ($item) {
            return $item['harga'] * $item['jumlah'];
        });

        $service = $subtotal * 0.05;
        $pajak = ($subtotal + $service) * 0.10;
        $total = $subtotal + $service + $pajak;

        return view('kasir.pesanan-buat', compact(
            'menus',
            'keranjang',
            'subtotal',
            'service',
            'pajak',
            'total'
        ));
    }


    public function tambahMenu(Request $request, int $id)
    {
        $menu = Menu::with('detailReseps.bahan')
            ->where('status_menu', 'Aktif')
            ->findOrFail($id);

        if (
            $menu->detailReseps->isEmpty() ||
            $menu->detailReseps->contains(function ($detail) {
                return !$detail->bahan ||
                    (float) $detail->bahan->stok < (float) $detail->takaran;
            })
        ) {
            return back()->with('error', 'Menu sedang habis atau stok bahan tidak mencukupi.');
        }

        $keranjang = session()->get('keranjang_kasir', []);

        if (isset($keranjang[$id])) {
            $keranjang[$id]['jumlah']++;
        } else {
            $keranjang[$id] = [
                'id' => $menu->id,
                'nama' => $menu->nama,
                'harga' => (float) $menu->harga_jual,
                'jumlah' => 1,
            ];
        }

        session()->put('keranjang_kasir', $keranjang);

        return back()->with('success', $menu->nama . ' ditambahkan ke pesanan.');
    }



    public function ubahJumlah(Request $request, int $id)
    {
        $request->validate([
            'aksi' => 'required|in:tambah,kurang',
        ]);

        $keranjang = session()->get('keranjang_kasir', []);

        if (!isset($keranjang[$id])) {
            return back();
        }

        if ($request->aksi === 'tambah') {
            $menu = Menu::with('detailReseps.bahan')->findOrFail($id);

            foreach ($menu->detailReseps as $detail) {
                $bahan = $detail->bahan;

                $kebutuhan = (float) $detail->takaran
                    * ($keranjang[$id]['jumlah'] + 1);

                if (!$bahan || (float) $bahan->stok < $kebutuhan) {
                    return back()->with(
                        'error',
                        'Stok bahan ' . ($bahan->nama ?? 'tidak ditemukan')
                            . ' tidak mencukupi untuk menambah '
                            . $menu->nama . '.'
                    );
                }
            }

            $keranjang[$id]['jumlah']++;
        } else {
            $keranjang[$id]['jumlah']--;

            if ($keranjang[$id]['jumlah'] <= 0) {
                unset($keranjang[$id]);
            }
        }

        session()->put('keranjang_kasir', $keranjang);

        return back();
    }


    public function hapusMenu(int $id)
    {
        $keranjang = session()->get('keranjang_kasir', []);

        unset($keranjang[$id]);

        session()->put('keranjang_kasir', $keranjang);

        return back()->with('success', 'Menu dihapus dari pesanan.');
    }

    public function prosesPesanan(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|integer|between:1,10',
            'metode_pembayaran' => 'required|in:Tunai,QRIS',
        ]);

        $keranjang = session()->get('keranjang_kasir', []);

        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang pesanan masih kosong.');
        }

        $pesanan = DB::transaction(function () use ($request, $keranjang) {

            $menuIds = array_keys($keranjang);

            $menus = Menu::whereIn('id', $menuIds)
                ->where('status_menu', 'Aktif')
                ->get()
                ->keyBy('id');

            if ($menus->count() !== count($keranjang)) {
                throw ValidationException::withMessages([
                    'menu' => 'Ada menu yang sudah tidak aktif atau tidak tersedia.',
                ]);
            }

            $subtotal = 0;
            $kebutuhanBahan = [];

            foreach ($keranjang as $menuId => $item) {
                $menu = $menus[$menuId];

                $resep = DetailResep::where('menu_id', $menuId)->get();

                if ($resep->isEmpty()) {
                    throw ValidationException::withMessages([
                        'menu' => "Menu {$menu->nama} belum memiliki resep.",
                    ]);
                }

                $jumlah = (int) $item['jumlah'];

                if ($jumlah < 1) {
                    throw ValidationException::withMessages([
                        'menu' => 'Jumlah pesanan tidak valid.',
                    ]);
                }

                $subtotal += (float) $menu->harga_jual * $jumlah;

                foreach ($resep as $detail) {
                    $bahanId = $detail->bahan_id;

                    $kebutuhanBahan[$bahanId] =
                        ($kebutuhanBahan[$bahanId] ?? 0)
                        + ((float) $detail->takaran * $jumlah);
                }
            }

            // Kunci stok agar tidak berubah saat transaksi berlangsung.
            $bahans = Bahan::whereIn('id', array_keys($kebutuhanBahan))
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
                'pelanggan_id' => null,
                'kasir_id' => Auth::id(),
                'nomor_meja' => $request->nomor_meja,
                'metode_bayar' => $request->metode_pembayaran,
                'status' => 'Baru',
                'subtotal' => $subtotal,
                'service_charge' => $service,
                'pajak' => $pajak,
                'total' => $total,
                'dibuat_pada' => now(),
            ]);

            foreach ($keranjang as $menuId => $item) {
                $menu = $menus[$menuId];

                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id' => $menu->id,
                    'jumlah_porsi' => $item['jumlah'],
                    'harga_jual_saat_pesan' => $menu->harga_jual,
                ]);
            }

            foreach ($kebutuhanBahan as $bahanId => $kebutuhan) {
                $bahan = $bahans[$bahanId];
                $bahan->stok -= $kebutuhan;
                $bahan->save();
            }

            return $pesanan;
        });

        session()->forget('keranjang_kasir');

        return redirect()
            ->route('kasir.pesanan.buat')
            ->with('success', 'Pesanan berhasil dibuat. Nomor pesanan: ' . $pesanan->id);
    }


    public function daftarPesanan(Request $request): View
    {
        $query = Pesanan::query();

        // Pencarian nomor pesanan
        if ($request->filled('cari')) {
            $cari = preg_replace('/\D/', '', $request->cari);

            if ($cari !== '') {
                $query->where('id', $cari);
            }
        }

        // Filter status
        if ($request->filled('status') && $request->status !== 'Semua Status') {
            $query->where('status', $request->status);
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('dibuat_pada', $request->tanggal);
        }

        return view('kasir.pesanan-daftar', [
            'totalPesanan' => Pesanan::count(),
            'pesananBaru' => Pesanan::where('status', 'Baru')->count(),
            'pesananSelesai' => Pesanan::where('status', 'Selesai')->count(),

            'daftarPesanan' => $query
                ->latest('dibuat_pada')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }


    public function detailPesanan(int $id): View
    {
        $pesanan = Pesanan::with([
            'detailPesanans.menu.detailReseps.bahan',
        ])->findOrFail($id);

        return view('kasir.pesanan-detail', compact('pesanan'));
    }

    public function ubahStatusPesanan(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:Diproses,Selesai,Dibatalkan',
        ]);

        DB::transaction(function () use ($request, $id) {
            $pesanan = Pesanan::with('detailPesanans.menu.detailReseps.bahan')
                ->lockForUpdate()
                ->findOrFail($id);

            $statusBaru = $request->status;

            // Pesanan Baru boleh diproses atau dibatalkan.
            if ($pesanan->status === 'Baru') {

                if (!in_array($statusBaru, ['Diproses', 'Dibatalkan'])) {
                    throw ValidationException::withMessages([
                        'status' => 'Perubahan status tidak diizinkan.',
                    ]);
                }

                // Jika dibatalkan, kembalikan stok bahan.
                if ($statusBaru === 'Dibatalkan') {
                    $kebutuhanBahan = [];

                    foreach ($pesanan->detailPesanans as $detail) {
                        foreach ($detail->menu->detailReseps as $resep) {
                            $bahanId = $resep->bahan_id;

                            $kebutuhanBahan[$bahanId] =
                                ($kebutuhanBahan[$bahanId] ?? 0)
                                + ((float) $resep->takaran * $detail->jumlah_porsi);
                        }
                    }

                    $bahans = Bahan::whereIn('id', array_keys($kebutuhanBahan))
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

                    foreach ($kebutuhanBahan as $bahanId => $jumlah) {
                        if (isset($bahans[$bahanId])) {
                            $bahans[$bahanId]->stok += $jumlah;
                            $bahans[$bahanId]->save();
                        }
                    }
                }
            }

            // Pesanan Diproses hanya boleh diselesaikan.
            elseif ($pesanan->status === 'Diproses') {
                if ($statusBaru !== 'Selesai') {
                    throw ValidationException::withMessages([
                        'status' => 'Pesanan yang sudah diproses tidak dapat dibatalkan.',
                    ]);
                }
            } else {
                throw ValidationException::withMessages([
                    'status' => 'Status pesanan ini tidak dapat diubah lagi.',
                ]);
            }

            $pesanan->status = $statusBaru;
            $pesanan->save();
        });

        return redirect()
            ->route('kasir.pesanan.detail', $id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function resetPasswordPelanggan(Request $request)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string'],
            'temporary_password' => ['required', 'string', 'min:8'],
        ], [
            'phone.required' => 'Nomor HP wajib diisi.',
            'temporary_password.required' => 'Password sementara wajib diisi.',
            'temporary_password.min' => 'Password sementara minimal 8 karakter.',
        ]);

        $pelanggan = User::where('role', 'pelanggan')
            ->where('phone', $validated['phone'])
            ->first();

        if (!$pelanggan) {
            return back()
                ->withErrors(['phone' => 'Akun pelanggan tidak ditemukan.'])
                ->withInput();
        }

        $pelanggan->update([
            'password' => $validated['temporary_password'],
            'wajib_ganti_password' => true,
        ]);

        $pelanggan->tokens()->delete();

        return back()->with(
            'success',
            'Password berhasil direset. Berikan password sementara kepada pelanggan.'
        );
    }
}
