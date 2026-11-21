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
                <button type="button" wire:click="openImportModal"
                    class="px-5 py-3 rounded-lg border border-[#70452F] text-[#70452F] font-semibold hover:bg-[#F5EEE6]">
                    + Impor Bahan
                </button>
                <button type="button" wire:click="sinkronisasiSupplier" wire:loading.attr="disabled"
                    class="px-5 py-3 rounded-lg border border-green-700 text-green-700 font-semibold hover:bg-green-50">

                    <span wire:loading.remove wire:target="sinkronisasiSupplier">
                        ↻ Sinkronisasi Supplier
                    </span>

                    <span wire:loading wire:target="sinkronisasiSupplier">
                        Menyinkronkan...
                    </span>
                </button>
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

        {{-- Modal Impor Bahan --}}
        @if ($showImportModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="w-full max-w-xl rounded-xl bg-white p-6 shadow-xl">

                    <div class="mb-5 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-[#38261E]">
                                Impor Data Bahan
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Pilih dua file CSV berikut.
                            </p>
                        </div>

                        <button type="button" wire:click="closeImportModal" class="text-2xl text-gray-500">
                            &times;
                        </button>
                    </div>

                    <form wire:submit="importBahan" class="space-y-5">

                        {{-- File bahan --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold">
                                File bahan.csv
                            </label>

                            <input type="file" wire:model="fileBahan" accept=".csv"
                                class="w-full rounded-lg border border-gray-300 p-3">

                            @if ($fileBahan)
                                <p class="mt-2 text-sm text-green-700">
                                    {{ $fileBahan->getClientOriginalName() }}
                                </p>
                            @endif

                            @error('fileBahan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- File stok demo --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold">
                                File seed_stok_demo.csv
                            </label>

                            <input type="file" wire:model="fileStokDemo" accept=".csv"
                                class="w-full rounded-lg border border-gray-300 p-3">

                            @if ($fileStokDemo)
                                <p class="mt-2 text-sm text-green-700">
                                    {{ $fileStokDemo->getClientOriginalName() }}
                                </p>
                            @endif

                            @error('fileStokDemo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tombol --}}
                        <div class="flex justify-end gap-3 border-t pt-4">
                            <button type="button" wire:click="closeImportModal" class="rounded-lg border px-4 py-2">
                                Batal
                            </button>

                            <button type="submit" wire:loading.attr="disabled"
                                class="rounded-lg bg-[#70452F] px-5 py-2 font-semibold text-white">
                                <span wire:loading.remove wire:target="importBahan">
                                    Impor Sekarang
                                </span>

                                <span wire:loading wire:target="importBahan">
                                    Mengimpor...
                                </span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        @endif

        {{-- Ringkasan --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Total Bahan</p>
                <h3 class="mt-2 text-3xl font-bold text-[#38261E]">{{ $totalBahan }}</h3>
                <p class="mt-1 text-xs text-gray-400">Jenis bahan baku</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Stok Aman</p>
                <h3 class="mt-2 text-3xl font-bold text-green-700">{{ $stokAman }}</h3>
                <p class="mt-1 text-xs text-gray-400">Bahan tersedia</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Stok Menipis</p>
                <h3 class="mt-2 text-3xl font-bold text-amber-600">{{ $stokMenipis }}</h3>
                <p class="mt-1 text-xs text-gray-400">Perlu diperhatikan</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Stok Habis</p>
                <h3 class="mt-2 text-3xl font-bold text-red-600">{{ $stokHabis }}</h3>
                <p class="mt-1 text-xs text-gray-400">Tidak tersedia</p>
            </div>

        </div>

        {{-- Peringatan stok --}}
        @if ($stokMenipis > 0 || $stokHabis > 0)
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                <div class="flex items-start gap-3">
                    <span class="text-xl">⚠</span>
                    <div>
                        <h3 class="font-semibold text-amber-800">Perhatian Stok Bahan</h3>
                        <p class="mt-1 text-sm text-amber-700">
                            Terdapat {{ $stokMenipis }} bahan menipis dan
                            {{ $stokHabis }} bahan habis.
                        </p>
                    </div>
                </div>
            </div>
        @endif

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

                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari bahan..."
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm sm:w-64">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#EFE6D8] text-[#38261E]">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Kode</th>
                            <th class="px-5 py-4">Nama Bahan</th>
                            <th class="px-5 py-4">Stok Saat Ini</th>
                            <th class="px-5 py-4">Satuan</th>
                            <th class="px-5 py-4">Stok Minimum</th>
                            <th class="px-5 py-4">Harga/Satuan</th>
                            <th class="px-5 py-4">Tanggal Update Harga</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse ($bahan as $index => $item)
                            <tr>
                                <td class="px-5 py-4">{{ $index + 1 }}</td>
                                <td class="px-5 py-4">{{ $item->kode }}</td>
                                <td class="px-5 py-4 font-medium">{{ $item->nama }}</td>
                                <td class="px-5 py-4">
                                    {{ number_format($item->stok, 2, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">{{ $item->satuan_dasar }}</td>
                                <td class="px-5 py-4">
                                    {{ number_format($item->batas_minimum, 2, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">
                                    @if ($item->harga_per_satuan_dasar !== null)
                                        Rp{{ number_format($item->harga_per_satuan_dasar, 2, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if ($item->harga_diperbarui_pada)
                                        {{ $item->harga_diperbarui_pada->format('d-m-Y') }}
                                    @else
                                        <span class="text-gray-400">Belum diperbarui</span>
                                    @endif
                                <td class="px-5 py-4">
                                    @if ($item->stok <= 0)
                                        <span
                                            class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                            Habis
                                        </span>
                                    @elseif ($item->stok <= $item->batas_minimum)
                                        <span
                                            class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                                            Menipis
                                        </span>
                                    @else
                                        <span
                                            class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            Aman
                                        </span>
                                    @endif
                                </td>
                                {{-- Aksi --}}
                                <td class="px-5 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ \App\Filament\Pages\EditBahan::getUrl(['record' => $item->id]) }}"
                                            class="rounded-lg bg-[#70452F] px-3 py-2 text-xs font-semibold text-white hover:bg-[#5B3828]">
                                            Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-5 py-8 text-center text-gray-500">
                                    Tidak ada bahan yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-5 py-4 text-xs text-gray-400">
                Menampilkan {{ $bahan->count() }} bahan dari database.
            </div>
        </div>

    </div>
</x-filament-panels::page>
