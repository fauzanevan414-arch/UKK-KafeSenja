
<x-filament-panels::page>
    <div class="space-y-6">

        {{-- HEADER DAN FILTER PERIODE --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#38261E]">
                    Laporan Penjualan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Laporan penjualan, persediaan bahan, dan margin menu Kedai Kopi Senja.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-600">
                        Tanggal Mulai
                    </label>
                    <input type="date"
                        wire:model.live="tanggalMulai"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-600">
                        Tanggal Akhir
                    </label>
                    <input type="date"
                        wire:model.live="tanggalAkhir"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        {{-- RINGKASAN PENJUALAN --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Total Penjualan</p>
                <h3 class="mt-2 text-2xl font-bold text-[#38261E]">
                    Rp{{ number_format($totalPenjualan, 0, ',', '.') }}
                </h3>
                <p class="mt-2 text-xs text-gray-400">
                    Dari pesanan selesai
                </p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Jumlah Pesanan</p>
                <h3 class="mt-2 text-2xl font-bold text-[#38261E]">
                    {{ $jumlahPesanan }}
                </h3>
                <p class="mt-2 text-xs text-gray-400">
                    Pesanan selesai
                </p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Menu Terjual</p>
                <h3 class="mt-2 text-2xl font-bold text-[#38261E]">
                    {{ $menuTerjual }}
                </h3>
                <p class="mt-2 text-xs text-gray-400">
                    Total porsi terjual
                </p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Estimasi Margin</p>
                <h3 class="mt-2 text-2xl font-bold text-green-700">
                    Rp{{ number_format($marginPerMenu->sum('total_margin'), 0, ',', '.') }}
                </h3>
                <p class="mt-2 text-xs text-gray-400">
                    Berdasarkan HPP saat ini
                </p>
            </div>

        </div>

        {{-- LAPORAN PENJUALAN PER MENU --}}
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">

            <div class="border-b border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-[#38261E]">
                    Penjualan per Menu
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Jumlah menu dan pendapatan berdasarkan periode yang dipilih.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#EFE6D8] text-[#38261E]">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Nama Menu</th>
                            <th class="px-5 py-4">Jumlah Terjual</th>
                            <th class="px-5 py-4">Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse ($penjualanPerMenu as $index => $item)
                            <tr>
                                <td class="px-5 py-4">{{ $index + 1 }}</td>
                                <td class="px-5 py-4 font-medium text-[#38261E]">
                                    {{ $item['nama'] }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $item['terjual'] }} porsi
                                </td>
                                <td class="px-5 py-4 font-medium">
                                    Rp{{ number_format($item['pendapatan'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-gray-500">
                                    Belum ada penjualan selesai pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- PERINGATAN STOK BAHAN --}}
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">

            <div class="border-b border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-[#38261E]">
                    Daftar Bahan Menipis
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Bahan yang stoknya mencapai batas minimum atau sudah habis.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#EFE6D8] text-[#38261E]">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Nama Bahan</th>
                            <th class="px-5 py-4">Stok Saat Ini</th>
                            <th class="px-5 py-4">Stok Minimum</th>
                            <th class="px-5 py-4">Satuan</th>
                            <th class="px-5 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse ($bahanMenipis as $index => $bahan)
                            <tr>
                                <td class="px-5 py-4">{{ $index + 1 }}</td>
                                <td class="px-5 py-4 font-medium text-[#38261E]">
                                    {{ $bahan->nama }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ number_format((float) $bahan->stok, 2, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ number_format((float) $bahan->batas_minimum, 2, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $bahan->satuan_dasar }}
                                </td>
                                <td class="px-5 py-4">
                                    @if ((float) $bahan->stok <= 0)
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                            Habis
                                        </span>
                                    @else
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                                            Menipis
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-gray-500">
                                    Tidak ada bahan yang menipis atau habis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- MARGIN PER MENU --}}
        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">

            <div class="border-b border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-[#38261E]">
                    Margin per Menu
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Perbandingan harga jual, harga pokok produksi, dan margin menu.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#EFE6D8] text-[#38261E]">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Nama Menu</th>
                            <th class="px-5 py-4">Harga Jual</th>
                            <th class="px-5 py-4">HPP</th>
                            <th class="px-5 py-4">Margin per Porsi</th>
                            <th class="px-5 py-4">Terjual</th>
                            <th class="px-5 py-4">Total Margin</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse ($marginPerMenu as $index => $item)
                            <tr>
                                <td class="px-5 py-4">{{ $index + 1 }}</td>
                                <td class="px-5 py-4 font-medium text-[#38261E]">
                                    {{ $item['nama'] }}
                                </td>
                                <td class="px-5 py-4">
                                    Rp{{ number_format($item['harga_jual'], 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">
                                    Rp{{ number_format($item['hpp'], 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 font-medium {{ $item['margin'] >= 0 ? 'text-green-700' : 'text-red-600' }}">
                                    Rp{{ number_format($item['margin'], 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $item['terjual'] }} porsi
                                </td>
                                <td class="px-5 py-4 font-semibold {{ $item['total_margin'] >= 0 ? 'text-green-700' : 'text-red-600' }}">
                                    Rp{{ number_format($item['total_margin'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                    Belum ada data menu.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-5 py-4 text-xs text-gray-400">
                HPP dan margin merupakan estimasi berdasarkan harga bahan yang tersimpan saat ini.
            </div>

        </div>

    </div>
</x-filament-panels::page>
