<?php

namespace App\Services;

use App\Models\Bahan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Throwable;

class SupplierService
{
    public function sinkronisasi(): array
    {
        try {
            $url = rtrim(config('services.supplier.url'), '/');

            $response = Http::withHeaders([
                'X-API-Key' => config('services.supplier.api_key'),
            ])->timeout(10)->get($url . '/harga-bahan');

            if (!$response->successful()) {
                return [
                    'berhasil' => false,
                    'pesan' => 'Supplier tidak dapat dihubungi. Harga terakhir tetap digunakan.',
                ];
            }

            $hasil = $response->json();
            $tanggal = $hasil['diperbarui'] ?? null;
            $data = $hasil['data'] ?? [];

            if (!$tanggal || !is_array($data)) {
                return [
                    'berhasil' => false,
                    'pesan' => 'Format data Supplier tidak valid.',
                ];
            }

            $jumlah = 0;

            DB::transaction(function () use ($data, $tanggal, &$jumlah) {
                foreach ($data as $item) {
                    if (
                        empty($item['kode']) ||
                        !isset($item['harga_per_satuan']) ||
                        !is_numeric($item['harga_per_satuan'])
                    ) {
                        continue;
                    }

                    $bahan = Bahan::where('kode', $item['kode'])->first();

                    if (!$bahan) {
                        continue;
                    }

                    if ($bahan->satuan_dasar !== ($item['satuan_dasar'] ?? null)) {
                        continue;
                    }

                    $bahan->update([
                        'harga_per_satuan_dasar' => $item['harga_per_satuan'],
                        'harga_diperbarui_pada' => $tanggal,
                    ]);

                    $jumlah++;
                }
            });

            return [
                'berhasil' => true,
                'pesan' => "Sinkronisasi berhasil. {$jumlah} bahan diperbarui.",
                'jumlah' => $jumlah,
            ];

        } catch (Throwable $e) {
            report($e);

            return [
                'berhasil' => false,
                'pesan' => 'Supplier tidak tersedia. Harga terakhir tetap digunakan.',
            ];
        }
    }
}
