
<x-filament-panels::page>
    <div class="mx-auto max-w-2xl space-y-6">

        <div>
            <h2 class="text-2xl font-bold text-[#38261E]">Edit Bahan</h2>
            <p class="mt-1 text-sm text-gray-500">
                Ubah informasi bahan baku.
            </p>
        </div>

        <div class="space-y-5 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">

            <div>
                <label class="mb-2 block text-sm font-semibold">Kode Bahan</label>
                <input type="text" value="{{ $bahan->kode }}" disabled
                    class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-3">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold">Nama Bahan</label>
                <input type="text" wire:model="nama"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold">Satuan Dasar</label>
                <input type="text" value="{{ $bahan->satuan_dasar }}" disabled
                    class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-3">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold">Stok Saat Ini</label>
                <input type="text"
                    value="{{ number_format($bahan->stok, 2, ',', '.') }} {{ $bahan->satuan_dasar }}"
                    disabled
                    class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-3">
                <p class="mt-1 text-xs text-gray-500">
                    Perubahan stok dilakukan melalui fitur Stok Masuk.
                </p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold">Batas Stok Minimum</label>
                <input type="number" step="0.01" min="0"
                    wire:model="batas_minimum"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('batas_minimum') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold">Harga per Satuan Dasar (Rp)</label>
                <input type="number" step="0.01" min="0"
                    wire:model="harga_per_satuan_dasar"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @error('harga_per_satuan_dasar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <a href="{{ \App\Filament\Pages\BahanStok::getUrl() }}"
                    class="rounded-lg border border-gray-300 px-5 py-3 font-semibold text-gray-600">
                    Batal
                </a>

                <button wire:click="simpan"
                    wire:loading.attr="disabled"
                    class="rounded-lg bg-[#70452F] px-5 py-3 font-semibold text-white hover:bg-[#5B3828]">
                    Simpan Perubahan
                </button>
            </div>

        </div>
    </div>
</x-filament-panels::page>
