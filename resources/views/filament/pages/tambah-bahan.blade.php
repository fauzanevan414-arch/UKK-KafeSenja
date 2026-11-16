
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

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <form class="space-y-5">

                <div>
                    <label class="block font-medium mb-2">Nama Bahan</label>
                    <input type="text"
                        placeholder="Contoh: Biji Kopi Arabika"
                        class="w-full rounded-lg border-gray-300 focus:border-[#70452F] focus:ring-[#70452F]">
                </div>

                <div>
                    <label class="block font-medium mb-2">Satuan Dasar</label>
                    <select class="w-full rounded-lg border-gray-300 focus:border-[#70452F] focus:ring-[#70452F]">
                        <option value="">Pilih satuan</option>
                        <option value="g">Gram (g)</option>
                        <option value="ml">Mililiter (ml)</option>
                        <option value="pcs">Pieces (pcs)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-2">Stok Minimum</label>
                    <input type="number" step="0.01" min="0"
                        placeholder="Masukkan batas minimum stok"
                        class="w-full rounded-lg border-gray-300 focus:border-[#70452F] focus:ring-[#70452F]">
                </div>

                <div>
                    <label class="block font-medium mb-2">Harga per Satuan Dasar</label>
                    <input type="number" min="0"
                        placeholder="Masukkan harga"
                        class="w-full rounded-lg border-gray-300 focus:border-[#70452F] focus:ring-[#70452F]">
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ \App\Filament\Pages\BahanStok::getUrl() }}"
                        class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700">
                        Batal
                    </a>

                    <button type="button"
                        class="px-5 py-2.5 rounded-lg bg-[#70452F] text-white font-semibold">
                        Simpan Bahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-filament-panels::page>
