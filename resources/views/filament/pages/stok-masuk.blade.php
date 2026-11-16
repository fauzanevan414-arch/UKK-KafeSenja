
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
                <h3 class="mt-2 text-3xl font-bold text-[#38261E]">
                    {{ $totalPencatatan }}
                </h3>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Bahan Ditambahkan</p>
                <h3 class="mt-2 text-3xl font-bold text-green-700">
                    {{ $bahanDitambahkan }}
                </h3>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Pencatatan Hari Ini</p>
                <h3 class="mt-2 text-3xl font-bold text-[#70452F]">
                    {{ $pencatatanHariIni }}
                </h3>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
            <div class="border-b border-gray-200 p-5">
                <h3 class="text-lg font-semibold text-[#38261E]">
                    Daftar Riwayat Stok
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Data riwayat penambahan stok bahan baku.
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
                        @forelse ($stokMasuk as $index => $item)
                            <tr>
                                <td class="px-5 py-4">
                                    {{ $stokMasuk->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                </td>

                                <td class="px-5 py-4 font-medium">
                                    {{ $item->bahan?->nama ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ number_format((float) $item->jumlah, 2, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $item->bahan?->satuan_dasar ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $item->keterangan ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-gray-500">
                                    Belum ada riwayat stok masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-5 py-4">
                {{ $stokMasuk->links() }}
            </div>
        </div>

    </div>
</x-filament-panels::page>
