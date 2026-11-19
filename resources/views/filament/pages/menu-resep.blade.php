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
            <div class="flex flex-wrap gap-2">
                <button type="button" wire:click="openImportMenuModal"
                    class="rounded-lg border border-[#70452F] px-5 py-3 font-semibold text-[#70452F] hover:bg-[#EFE6D8]">
                    + Impor Menu
                </button>

                <button type="button" wire:click="openImportResepModal"
                    class="rounded-lg border border-[#70452F] px-5 py-3 font-semibold text-[#70452F] hover:bg-[#EFE6D8]">
                    + Impor Resep
                </button>

                <a href="{{ \App\Filament\Pages\TambahMenu::getUrl() }}"
                    class="rounded-lg bg-[#70452F] px-5 py-3 font-semibold text-white hover:bg-[#5B3828]">
                    + Tambah Menu
                </a>
            </div>
        </div>

        {{-- Modal Impor Menu --}}
        @if ($showImportMenuModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="w-full max-w-xl rounded-xl bg-white p-6 shadow-xl">

                    <div class="mb-5 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-[#38261E]">Impor Data Menu</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Pilih file menu dan kategori.
                            </p>
                        </div>

                        <button type="button" wire:click="closeImportMenuModal"
                            class="text-2xl text-gray-500">&times;</button>
                    </div>

                    <form wire:submit.prevent="importMenu" class="space-y-5">

                        <div>
                            <label class="mb-2 block text-sm font-semibold">File menu.csv</label>
                            <input type="file" wire:model="fileMenu" accept=".csv"
                                class="w-full rounded-lg border border-gray-300 p-3">

                            @if ($fileMenu)
                                <p class="mt-2 text-sm text-green-700">
                                    {{ $fileMenu->getClientOriginalName() }}
                                </p>
                            @endif

                            @error('fileMenu')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold">
                                File master_kategori_menu.csv
                            </label>
                            <input type="file" wire:model="fileKategori" accept=".csv"
                                class="w-full rounded-lg border border-gray-300 p-3">

                            @if ($fileKategori)
                                <p class="mt-2 text-sm text-green-700">
                                    {{ $fileKategori->getClientOriginalName() }}
                                </p>
                            @endif

                            @error('fileKategori')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-3 border-t pt-4">
                            <button type="button" wire:click="closeImportMenuModal"
                                class="rounded-lg border px-4 py-2">
                                Batal
                            </button>

                            <button type="submit" wire:loading.attr="disabled"
                                class="rounded-lg bg-[#70452F] px-5 py-2 font-semibold text-white">
                                <span wire:loading.remove wire:target="importMenu">
                                    Impor Sekarang
                                </span>
                                <span wire:loading wire:target="importMenu">
                                    Mengimpor...
                                </span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        @endif


        {{-- Modal Impor Resep --}}
        @if ($showImportResepModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
                <div class="w-full max-w-xl rounded-xl bg-white p-6 shadow-xl">

                    <div class="mb-5 flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-[#38261E]">Impor Data Resep</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Pilih file resep.csv.
                            </p>
                        </div>

                        <button type="button" wire:click="closeImportResepModal"
                            class="text-2xl text-gray-500">&times;</button>
                    </div>

                    <form wire:submit.prevent="importResep" class="space-y-5">

                        <div>
                            <label class="mb-2 block text-sm font-semibold">File resep.csv</label>
                            <input type="file" wire:model="fileResep" accept=".csv"
                                class="w-full rounded-lg border border-gray-300 p-3">

                            @if ($fileResep)
                                <p class="mt-2 text-sm text-green-700">
                                    {{ $fileResep->getClientOriginalName() }}
                                </p>
                            @endif

                            @error('fileResep')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-3 border-t pt-4">
                            <button type="button" wire:click="closeImportResepModal"
                                class="rounded-lg border px-4 py-2">
                                Batal
                            </button>

                            <button type="submit" wire:loading.attr="disabled"
                                class="rounded-lg bg-[#70452F] px-5 py-2 font-semibold text-white">
                                <span wire:loading.remove wire:target="importResep">
                                    Impor Sekarang
                                </span>

                                <span wire:loading wire:target="importResep">
                                    Mengimpor...
                                </span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        @endif

        {{-- Ringkasan --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Total Menu</p>
                <h3 class="mt-2 text-3xl font-bold text-[#38261E]">
                    {{ $totalMenu }}
                </h3>
                <p class="mt-1 text-xs text-gray-400">Semua menu</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Menu Tersedia</p>
                <h3 class="mt-2 text-3xl font-bold text-green-700">
                    {{ $menuTersedia }}
                </h3>
                <p class="mt-1 text-xs text-gray-400">Status aktif</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">Menu Tidak Tersedia</p>
                <h3 class="mt-2 text-3xl font-bold text-red-600">
                    {{ $menuTidakTersedia }}
                </h3>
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
                    Daftar menu, harga jual, dan komposisi resep.
                </p>

                <div class="mt-4">
                    <input type="search" wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama atau kode menu..." class="w-full rounded-lg border-gray-300 sm:max-w-sm">
                </div>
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
                            <th class="px-5 py-4">Komposisi Resep</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse ($daftarMenu as $index => $menu)
                            <tr>
                                <td class="px-5 py-4">
                                    {{ $daftarMenu->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-medium text-[#38261E]">
                                        {{ $menu->nama }}
                                    </div>
                                    <div class="mt-1 text-xs text-gray-400">
                                        {{ $menu->kode }}
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    {{ $menu->kategori }}
                                </td>

                                <td class="px-5 py-4">
                                    Rp{{ number_format((float) $menu->harga_jual, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">

                                    @if ($menu->status_ketersediaan === 'Tersedia')
                                        <span
                                            class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            Tersedia
                                        </span>
                                    @elseif ($menu->status_ketersediaan === 'Habis')
                                        <span
                                            class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                            Habis
                                        </span>
                                    @else
                                        <span
                                            class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                            Nonaktif
                                        </span>
                                    @endif

                                </td>

                                <td class="px-5 py-4">
                                    @forelse ($menu->detailReseps as $detail)
                                        <div class="mb-1">
                                            {{ $detail->bahan?->nama ?? 'Bahan tidak ditemukan' }}
                                            <span class="text-gray-500">
                                                ({{ number_format((float) $detail->takaran, 2, ',', '.') }}
                                                {{ $detail->bahan?->satuan_dasar ?? '' }})
                                            </span>
                                        </div>
                                    @empty
                                        <span class="text-xs text-gray-400">
                                            Belum ada resep
                                        </span>
                                    @endforelse
                                </td>
                                {{-- Aksi aktif/nonaktif --}}
                                <td class="px-5 py-4 text-center">
                                    @if ($menu->status_menu === 'Aktif')
                                        <button type="button" wire:click="ubahStatusMenu({{ $menu->id }})"
                                            wire:confirm="Yakin ingin menonaktifkan menu {{ $menu->nama }}?"
                                            wire:loading.attr="disabled"
                                            wire:target="ubahStatusMenu({{ $menu->id }})"
                                            class="whitespace-nowrap rounded-lg bg-[#70452F] px-3 py-2 text-xs font-semibold text-white hover:bg-[#5B3828] disabled:opacity-50">
                                            Nonaktifkan
                                        </button>
                                    @else
                                        <button type="button" wire:click="ubahStatusMenu({{ $menu->id }})"
                                            wire:confirm="Yakin ingin mengaktifkan kembali menu {{ $menu->nama }}?"
                                            wire:loading.attr="disabled"
                                            wire:target="ubahStatusMenu({{ $menu->id }})"
                                            class="whitespace-nowrap rounded-lg border border-[#70452F] px-3 py-2 text-xs font-semibold text-[#70452F] hover:bg-[#EFE6D8] disabled:opacity-50">
                                            Aktifkan
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-gray-500">
                                    @if ($search !== '')
                                        Menu yang dicari tidak ditemukan.
                                    @else
                                        Belum ada data menu.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>


            <button type="button" wire:click="previousPage" @disabled($halaman <= 1)
                class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-[#70452F] disabled:opacity-40">
                ← Sebelumnya
            </button>

            <span class="rounded-lg bg-[#70452F] px-3 py-2 text-sm font-semibold text-white">
                {{ $daftarMenu->currentPage() }}
            </span>

            <button type="button" wire:click="nextPage" @disabled(!$daftarMenu->hasMorePages())
                class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-[#70452F] disabled:opacity-40">
                Selanjutnya →
            </button>


        </div>
</x-filament-panels::page>
