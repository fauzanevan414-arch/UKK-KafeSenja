<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#38261E]">
                    Bahan & Stok
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Pantau persediaan bahan baku Kedai Kopi Senja.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ \App\Filament\Pages\StokMasuk::getUrl() }}"
                    class="px-5 py-3 rounded-lg border border-[#70452F] text-[#70452F] font-semibold hover:bg-[#F5EEE6]">
                    + Stok Masuk
                </a>

                <a href="{{ \App\Filament\Pages\TambahBahan::getUrl() }}"
                    class="px-5 py-3 rounded-lg bg-[#70452F] text-white font-semibold hover:bg-[#5B3828]">
                    + Tambah Bahan
                </a>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Total Bahan</p>
                <h3 class="mt-2 text-3xl font-bold text-[#38261E]">15</h3>
                <p class="mt-1 text-xs text-gray-400">Jenis bahan baku</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Stok Aman</p>
                <h3 class="mt-2 text-3xl font-bold text-green-700">11</h3>
                <p class="mt-1 text-xs text-gray-400">Bahan tersedia</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Stok Menipis</p>
                <h3 class="mt-2 text-3xl font-bold text-amber-600">3</h3>
                <p class="mt-1 text-xs text-gray-400">Perlu diperhatikan</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Stok Habis</p>
                <h3 class="mt-2 text-3xl font-bold text-red-600">1</h3>
                <p class="mt-1 text-xs text-gray-400">Tidak tersedia</p>
            </div>

        </div>

        {{-- Peringatan stok --}}
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
            <div class="flex items-start gap-3">
                <span class="text-xl">⚠</span>
                <div>
                    <h3 class="font-semibold text-amber-800">
                        Perhatian Stok Bahan
                    </h3>
                    <p class="mt-1 text-sm text-amber-700">
                        Terdapat 3 bahan dengan stok menipis dan 1 bahan yang telah habis.
                    </p>
                </div>
            </div>
        </div>

        {{-- Tabel bahan --}}
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">

            <div
                class="flex flex-col gap-3 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-[#38261E]">
                        Daftar Bahan Baku
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Informasi persediaan dan harga bahan.
                    </p>
                </div>

                <input type="text" placeholder="Cari bahan..."
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm sm:w-64">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#EFE6D8] text-[#38261E]">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Nama Bahan</th>
                            <th class="px-5 py-4">Stok Saat Ini</th>
                            <th class="px-5 py-4">Satuan</th>
                            <th class="px-5 py-4">Stok Minimum</th>
                            <th class="px-5 py-4">Harga/Satuan</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        <tr>
                            <td class="px-5 py-4">1</td>
                            <td class="px-5 py-4 font-medium">Biji Kopi Arabika</td>
                            <td class="px-5 py-4">5.000</td>
                            <td class="px-5 py-4">g</td>
                            <td class="px-5 py-4">1.000 g</td>
                            <td class="px-5 py-4">Rp120</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Aman
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <button type="button" class="font-medium text-[#70452F]">Detail</button>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-5 py-4">2</td>
                            <td class="px-5 py-4 font-medium">Susu UHT</td>
                            <td class="px-5 py-4">500</td>
                            <td class="px-5 py-4">ml</td>
                            <td class="px-5 py-4">1.000 ml</td>
                            <td class="px-5 py-4">Rp25</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                                    Menipis
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <button type="button" class="font-medium text-[#70452F]">Detail</button>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-5 py-4">3</td>
                            <td class="px-5 py-4 font-medium">Gula Aren</td>
                            <td class="px-5 py-4">0</td>
                            <td class="px-5 py-4">g</td>
                            <td class="px-5 py-4">500 g</td>
                            <td class="px-5 py-4">Rp80</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                    Habis
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <button type="button" class="font-medium text-[#70452F]">Detail</button>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-5 py-4">4</td>
                            <td class="px-5 py-4 font-medium">Gelas Plastik</td>
                            <td class="px-5 py-4">300</td>
                            <td class="px-5 py-4">pcs</td>
                            <td class="px-5 py-4">100 pcs</td>
                            <td class="px-5 py-4">Rp500</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Aman
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <button type="button" class="font-medium text-[#70452F]">Detail</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-5 py-4 text-xs text-gray-400">
                Data hanya contoh untuk tampilan mockup.
            </div>
        </div>

    </div>
</x-filament-panels::page>
