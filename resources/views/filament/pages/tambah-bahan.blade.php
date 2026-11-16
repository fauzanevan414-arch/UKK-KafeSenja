
<x-filament-panels::page>
    <div class="max-w-3xl space-y-6">

        <div>
            <h2 class="text-2xl font-bold text-[#38261E]">
                Tambah Bahan Baku
            </h2>
            <p class="text-gray-500 mt-1">
                Masukkan informasi bahan baku baru.
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <form wire:submit.prevent="simpan" class="space-y-5">

                <div>
                    <label class="mb-2 block font-medium">Nama Bahan</label>
                    <input type="text"
                        wire:model="nama"
                        placeholder="Contoh: Biji Kopi Arabika"
                        class="w-full rounded-lg border-gray-300 focus:border-[#70452F] focus:ring-[#70452F]">
                    @error('nama')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block font-medium">Satuan Dasar</label>
                    <select wire:model="satuan_dasar"
                        class="w-full rounded-lg border-gray-300 focus:border-[#70452F] focus:ring-[#70452F]">
                        <option value="">Pilih satuan</option>
                        <option value="g">Gram (g)</option>
                        <option value="ml">Mililiter (ml)</option>
                        <option value="pcs">Pieces (pcs)</option>
                    </select>
                    @error('satuan_dasar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block font-medium">Stok Minimum</label>
                    <input type="number" step="0.01" min="0"
                        wire:model="batas_minimum"
                        placeholder="Masukkan batas minimum stok"
                        class="w-full rounded-lg border-gray-300 focus:border-[#70452F] focus:ring-[#70452F]">
                    @error('batas_minimum')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block font-medium">
                        Harga per Satuan Dasar (Rp)
                    </label>
                    <input type="number" step="0.01" min="0"
                        wire:model="harga_per_satuan_dasar"
                        placeholder="Masukkan harga"
                        class="w-full rounded-lg border-gray-300 focus:border-[#70452F] focus:ring-[#70452F]">
                    @error('harga_per_satuan_dasar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-lg bg-amber-50 p-4 text-sm text-amber-800">
                    Stok awal bahan otomatis 0. Penambahan stok dilakukan melalui menu Stok Masuk.
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ \App\Filament\Pages\BahanStok::getUrl() }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-gray-700">
                        Batal
                    </a>

                    <button type="submit"
                        wire:loading.attr="disabled"
                        class="rounded-lg bg-[#70452F] px-5 py-2.5 font-semibold text-white hover:bg-[#5B3828]">
                        <span wire:loading.remove wire:target="simpan">
                            Simpan Bahan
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
