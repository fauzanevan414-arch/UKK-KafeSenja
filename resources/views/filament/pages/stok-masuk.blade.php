
<x-filament-panels::page>
    <div class="space-y-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#38261E]">
                    Riwayat Stok Masuk
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Catatan seluruh penambahan stok bahan baku.
                </p>
            </div>

            <a href="{{ \App\Filament\Pages\TambahStok::getUrl() }}"
                class="rounded-lg bg-[#70452F] px-4 py-3 text-center text-sm font-semibold text-white">
                + Tambah Stok
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Total Pencatatan</p>
                <h3 class="mt-2 text-3xl font-bold text-[#38261E]">12</h3>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Bahan Ditambahkan</p>
                <h3 class="mt-2 text-3xl font-bold text-green-700">8</h3>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Pencatatan Hari Ini</p>
                <h3 class="mt-2 text-3xl font-bold text-[#70452F]">3</h3>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
            <div class="border-b border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-[#38261E]">
                    Daftar Riwayat Stok
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Data contoh pencatatan stok masuk.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#EFE6D8] text-[#38261E]">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Tanggal</th>
                            <th class="px-5 py-4">Nama Bahan</th>
                            <th class="px-5 py-4">Jumlah Masuk</th>
                            <th class="px-5 py-4">Satuan</th>
                            <th class="px-5 py-4">Keterangan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        <tr>
                            <td class="px-5 py-4">1</td>
                            <td class="px-5 py-4">16 Nov 2026</td>
                            <td class="px-5 py-4 font-medium">Susu UHT</td>
                            <td class="px-5 py-4">5</td>
                            <td class="px-5 py-4">Liter</td>
                            <td class="px-5 py-4">Pembelian bahan</td>
                        </tr>

                        <tr>
                            <td class="px-5 py-4">2</td>
                            <td class="px-5 py-4">15 Nov 2026</td>
                            <td class="px-5 py-4 font-medium">Biji Kopi Arabika</td>
                            <td class="px-5 py-4">2</td>
                            <td class="px-5 py-4">Kg</td>
                            <td class="px-5 py-4">Pembelian bahan</td>
                        </tr>

                        <tr>
                            <td class="px-5 py-4">3</td>
                            <td class="px-5 py-4">14 Nov 2026</td>
                            <td class="px-5 py-4 font-medium">Gula Aren</td>
                            <td class="px-5 py-4">3</td>
                            <td class="px-5 py-4">Kg</td>
                            <td class="px-5 py-4">Penambahan persediaan</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-5 py-4 text-xs text-gray-400">
                Data hanya contoh untuk tampilan.
            </div>
        </div>

    </div>
</x-filament-panels::page>
