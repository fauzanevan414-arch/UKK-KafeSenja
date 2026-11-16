<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Header halaman --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#38261E]">
                    Menu & Resep
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola daftar menu dan komposisi resep Kedai Kopi Senja.
                </p>
            </div>


            <a href="{{ \App\Filament\Pages\TambahMenu::getUrl() }}"
                class="px-5 py-3 rounded-lg bg-[#70452F] text-white font-semibold hover:bg-[#5B3828]">
                + Tambah Menu
            </a>

        </div>

        {{-- Ringkasan --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Total Menu</p>
                <h3 class="mt-2 text-3xl font-bold text-[#38261E]">12</h3>
                <p class="mt-1 text-xs text-gray-400">Semua menu</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Menu Tersedia</p>
                <h3 class="mt-2 text-3xl font-bold text-green-700">10</h3>
                <p class="mt-1 text-xs text-gray-400">Status aktif</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Menu Tidak Tersedia</p>
                <h3 class="mt-2 text-3xl font-bold text-red-600">2</h3>
                <p class="mt-1 text-xs text-gray-400">Status habis / nonaktif</p>
            </div>

        </div>

        {{-- Tabel menu --}}
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">

            <div class="border-b border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-[#38261E]">
                    Daftar Menu
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar menu dan informasi harga jual.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#EFE6D8] text-[#38261E]">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Nama Menu</th>
                            <th class="px-5 py-4">Kategori</th>
                            <th class="px-5 py-4">Harga Jual</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        <tr>
                            <td class="px-5 py-4">1</td>
                            <td class="px-5 py-4 font-medium">Kopi Susu Senja</td>
                            <td class="px-5 py-4">Coffee</td>
                            <td class="px-5 py-4">Rp18.000</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Tersedia
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <button type="button" class="font-medium text-[#70452F]">Detail</button>
                                <span class="mx-1 text-gray-300">|</span>
                                <button type="button" class="font-medium text-gray-500">Edit</button>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-5 py-4">2</td>
                            <td class="px-5 py-4 font-medium">Americano</td>
                            <td class="px-5 py-4">Coffee</td>
                            <td class="px-5 py-4">Rp15.000</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Tersedia
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <button type="button" class="font-medium text-[#70452F]">Detail</button>
                                <span class="mx-1 text-gray-300">|</span>
                                <button type="button" class="font-medium text-gray-500">Edit</button>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-5 py-4">3</td>
                            <td class="px-5 py-4 font-medium">Matcha Latte</td>
                            <td class="px-5 py-4">Non Coffee</td>
                            <td class="px-5 py-4">Rp20.000</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                    Habis
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <button type="button" class="font-medium text-[#70452F]">Detail</button>
                                <span class="mx-1 text-gray-300">|</span>
                                <button type="button" class="font-medium text-gray-500">Edit</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-5 py-4 text-xs text-gray-400">
                Data di atas hanya contoh tampilan mockup.
            </div>
        </div>

    </div>
</x-filament-panels::page>
