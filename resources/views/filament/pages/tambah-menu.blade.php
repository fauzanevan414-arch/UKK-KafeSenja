<x-filament-panels::page>
    <div class="max-w-4xl space-y-6">

        <div>
            <h2 class="text-2xl font-bold text-[#38261E]">
                Tambah Menu Baru
            </h2>
            <p class="text-gray-500 mt-1">
                Lengkapi informasi menu dan bahan yang digunakan.
            </p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <form wire:submit.prevent="simpan" class="space-y-5">

                {{-- INFORMASI MENU --}}
                <div>
                    <label class="mb-2 block font-medium">Nama Menu</label>
                    <input type="text" wire:model="nama" placeholder="Contoh: Es Kopi Susu"
                        class="w-full rounded-lg border-gray-300 focus:border-[#70452F] focus:ring-[#70452F]">

                    @error('nama')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block font-medium">Kategori Menu</label>
                        <select wire:model="kategori" class="w-full rounded-lg border-gray-300">
                            <option value="">Pilih kategori</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Makanan">Makanan</option>
                        </select>

                        @error('kategori')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block font-medium">Harga Jual (Rp)</label>
                        <input type="number" wire:model="harga_jual" min="0" placeholder="Contoh: 18000"
                            class="w-full rounded-lg border-gray-300">

                        @error('harga_jual')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-2 block font-medium">Status Menu</label>
                    <select wire:model="status_menu" class="w-full rounded-lg border-gray-300">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                        <option value="Habis">Habis</option>
                    </select>

                    @error('status_menu')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- RESEP MENU --}}
                <div class="space-y-4 border-t border-gray-200 pt-5">
                    <div>
                        <h3 class="text-lg font-bold text-[#38261E]">
                            Resep Menu
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Tentukan bahan baku dan takaran untuk satu porsi menu.
                        </p>
                    </div>

                    @foreach ($resep as $index => $item)
                        <div wire:key="resep-{{ $index }}" class="rounded-lg border border-gray-200 p-4">

                            <div class="mb-3 flex items-center justify-between">
                                <span class="font-semibold text-[#38261E]">
                                    Bahan Resep {{ $index + 1 }}
                                </span>

                                @if (count($resep) > 1)
                                    <button type="button" wire:click="hapusBahanResep({{ $index }})"
                                        class="text-sm font-medium text-red-600">
                                        Hapus
                                    </button>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <label class="mb-2 block font-medium">
                                        Nama Bahan
                                    </label>

                                    <select wire:model="resep.{{ $index }}.bahan_id"
                                        class="w-full rounded-lg border-gray-300">
                                        <option value="">Pilih bahan</option>

                                        @foreach ($this->bahan as $bahan)
                                            <option value="{{ $bahan->id }}">
                                                {{ $bahan->nama }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error("resep.$index.bahan_id")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block font-medium">
                                        Takaran
                                    </label>

                                    <input type="number" min="0" step="0.01"
                                        wire:model="resep.{{ $index }}.takaran" placeholder="Contoh: 15"
                                        class="w-full rounded-lg border-gray-300">

                                    @error("resep.$index.takaran")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <p class="mt-3 text-sm text-gray-500">
                                Satuan:
                                @php
                                    $bahanTerpilih = $this->bahan->firstWhere('id', $item['bahan_id'] ?? null);
                                @endphp

                                <span class="font-semibold text-[#70452F]">
                                    {{ $bahanTerpilih?->satuan_dasar ?? 'Pilih bahan terlebih dahulu' }}
                                </span>
                            </p>
                        </div>
                    @endforeach

                    @error('resep')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <button type="button" wire:click="tambahBahanResep"
                        class="rounded-lg border border-[#70452F] px-4 py-2 font-medium text-[#70452F] hover:bg-[#F5EEE6]">
                        + Tambah Bahan Resep
                    </button>
                </div>

                {{-- TOMBOL --}}
                <div class="flex justify-end gap-3 border-t border-gray-200 pt-5">
                    <a href="{{ \App\Filament\Pages\MenuResep::getUrl() }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-gray-700">
                        Batal
                    </a>

                    <button type="submit" wire:loading.attr="disabled"
                        class="rounded-lg bg-[#70452F] px-5 py-2.5 font-semibold text-white disabled:opacity-50">
                        <span wire:loading.remove wire:target="simpan">
                            Simpan Menu
                        </span>
                        <span wire:loading wire:target="simpan">
                            Menyimpan...
                        </span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-filament-panels::page>
