
<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#38261E]">
                    Laporan Penjualan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Ringkasan penjualan dan performa Kedai Kopi Senja.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <input
                    type="date"
                    value="2026-11-12"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm"
                >
                <button type="button"
                    class="rounded-lg bg-[#70452F] px-4 py-2.5 text-sm font-semibold text-white">
                    Unduh Laporan
                </button>
            </div>
        </div>

        {{-- Ringkasan penjualan --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Total Penjualan</p>
                <h3 class="mt-2 text-2xl font-bold text-[#38261E]">Rp2.450.000</h3>
                <p class="mt-2 text-xs text-green-700">Pendapatan hari ini</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Jumlah Pesanan</p>
                <h3 class="mt-2 text-2xl font-bold text-[#38261E]">85</h3>
                <p class="mt-2 text-xs text-gray-400">Pesanan selesai</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Menu Terjual</p>
                <h3 class="mt-2 text-2xl font-bold text-[#38261E]">142</h3>
                <p class="mt-2 text-xs text-gray-400">Total item terjual</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Estimasi Margin</p>
                <h3 class="mt-2 text-2xl font-bold text-green-700">Rp980.000</h3>
                <p class="mt-2 text-xs text-gray-400">Margin penjualan</p>
            </div>

        </div>

        {{-- Grafik penjualan --}}
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
            <div class="mb-5">
                <h3 class="text-lg font-semibold text-[#38261E]">
                    Grafik Penjualan
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Ilustrasi penjualan selama tujuh hari terakhir.
                </p>
            </div>

            <div class="flex h-64 items-end justify-around gap-3 border-b border-l border-gray-200 px-4 pb-2">

                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <div class="w-full max-w-12 rounded-t-md bg-[#9A7255]" style="height: 45%"></div>
                    <span class="text-xs text-gray-500">Sen</span>
                </div>

                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <div class="w-full max-w-12 rounded-t-md bg-[#9A7255]" style="height: 65%"></div>
                    <span class="text-xs text-gray-500">Sel</span>
                </div>

                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <div class="w-full max-w-12 rounded-t-md bg-[#9A7255]" style="height: 55%"></div>
                    <span class="text-xs text-gray-500">Rab</span>
                </div>

                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <div class="w-full max-w-12 rounded-t-md bg-[#9A7255]" style="height: 80%"></div>
                    <span class="text-xs text-gray-500">Kam</span>
                </div>

                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <div class="w-full max-w-12 rounded-t-md bg-[#9A7255]" style="height: 70%"></div>
                    <span class="text-xs text-gray-500">Jum</span>
                </div>

                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <div class="w-full max-w-12 rounded-t-md bg-[#9A7255]" style="height: 95%"></div>
                    <span class="text-xs text-gray-500">Sab</span>
                </div>

                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <div class="w-full max-w-12 rounded-t-md bg-[#70452F]" style="height: 85%"></div>
                    <span class="text-xs text-gray-500">Min</span>
                </div>

            </div>
        </div>

        {{-- Dua kolom laporan --}}
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

            {{-- Penjualan per menu --}}
            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-lg font-semibold text-[#38261E]">
                        Penjualan per Menu
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Menu dengan penjualan tertinggi.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#EFE6D8] text-[#38261E]">
                            <tr>
                                <th class="px-5 py-3">Nama Menu</th>
                                <th class="px-5 py-3">Terjual</th>
                                <th class="px-5 py-3">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            <tr>
                                <td class="px-5 py-4 font-medium">Kopi Susu Senja</td>
                                <td class="px-5 py-4">45</td>
                                <td class="px-5 py-4">Rp810.000</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-4 font-medium">Americano</td>
                                <td class="px-5 py-4">32</td>
                                <td class="px-5 py-4">Rp480.000</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-4 font-medium">Matcha Latte</td>
                                <td class="px-5 py-4">25</td>
                                <td class="px-5 py-4">Rp500.000</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-4 font-medium">Chocolate</td>
                                <td class="px-5 py-4">18</td>
                                <td class="px-5 py-4">Rp360.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Stok menipis --}}
            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <div class="border-b border-gray-200 p-5">
                    <h3 class="text-lg font-semibold text-[#38261E]">
                        Peringatan Stok Menipis
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Bahan yang perlu segera diperiksa.
                    </p>
                </div>

                <div class="divide-y divide-gray-100">
                    <div class="flex items-center justify-between p-5">
                        <div>
                            <p class="font-medium text-[#38261E]">Susu UHT</p>
                            <p class="mt-1 text-xs text-gray-500">Stok: 500 ml</p>
                        </div>
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                            Menipis
                        </span>
                    </div>

                    <div class="flex items-center justify-between p-5">
                        <div>
                            <p class="font-medium text-[#38261E]">Gula Aren</p>
                            <p class="mt-1 text-xs text-gray-500">Stok: 0 g</p>
                        </div>
                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                            Habis
                        </span>
                    </div>

                    <div class="flex items-center justify-between p-5">
                        <div>
                            <p class="font-medium text-[#38261E]">Susu Kental Manis</p>
                            <p class="mt-1 text-xs text-gray-500">Stok: 300 ml</p>
                        </div>
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                            Menipis
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Margin per menu --}}
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
            <div class="border-b border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-[#38261E]">
                    Margin per Menu
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Perbandingan harga jual, modal, dan margin setiap menu.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#EFE6D8] text-[#38261E]">
                        <tr>
                            <th class="px-5 py-4">Nama Menu</th>
                            <th class="px-5 py-4">Harga Jual</th>
                            <th class="px-5 py-4">HPP</th>
                            <th class="px-5 py-4">Margin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        <tr>
                            <td class="px-5 py-4 font-medium">Kopi Susu Senja</td>
                            <td class="px-5 py-4">Rp18.000</td>
                            <td class="px-5 py-4">Rp8.000</td>
                            <td class="px-5 py-4 font-semibold text-green-700">Rp10.000</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4 font-medium">Americano</td>
                            <td class="px-5 py-4">Rp15.000</td>
                            <td class="px-5 py-4">Rp5.000</td>
                            <td class="px-5 py-4 font-semibold text-green-700">Rp10.000</td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4 font-medium">Matcha Latte</td>
                            <td class="px-5 py-4">Rp20.000</td>
                            <td class="px-5 py-4">Rp9.000</td>
                            <td class="px-5 py-4 font-semibold text-green-700">Rp11.000</td>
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
