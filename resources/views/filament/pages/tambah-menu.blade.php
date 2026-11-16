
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
            <form class="space-y-5">

                {{-- INFORMASI MENU --}}
                <div>
                    <label class="block font-medium mb-2">Nama Menu</label>
                    <input type="text"
                        placeholder="Contoh: Es Kopi Susu"
                        class="w-full rounded-lg border-gray-300 focus:border-[#70452F] focus:ring-[#70452F]">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-medium mb-2">Kategori Menu</label>
                        <select class="w-full rounded-lg border-gray-300">
                            <option value="">Pilih kategori</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Makanan">Makanan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium mb-2">Harga Jual (Rp)</label>
                        <input type="number" min="0"
                            placeholder="Contoh: 18000"
                            class="w-full rounded-lg border-gray-300">
                    </div>
                </div>

                <div>
                    <label class="block font-medium mb-2">Status Menu</label>
                    <select class="w-full rounded-lg border-gray-300">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>

                {{-- RESEP MENU --}}
                <div
                    class="border-t border-gray-200 pt-5"
                    x-data="{
                        bahanResep: [
                            { bahan: '', takaran: '', satuan: '' }
                        ]
                    }"
                >
                    <h3 class="text-lg font-bold text-[#38261E]">
                        Resep Menu
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Tentukan bahan baku dan takaran untuk satu porsi menu.
                    </p>

                    <template x-for="(item, index) in bahanResep" :key="index">
                        <div class="mt-4 p-4 rounded-lg border border-gray-200">

                            <div class="flex justify-between items-center mb-3">
                                <span class="font-semibold text-[#38261E]"
                                    x-text="'Bahan Resep ' + (index + 1)">
                                </span>

                                <button
                                    type="button"
                                    x-show="bahanResep.length > 1"
                                    x-on:click="bahanResep.splice(index, 1)"
                                    class="text-red-600 text-sm font-medium">
                                    Hapus
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                                <div>
                                    <label class="block font-medium mb-2">
                                        Nama Bahan
                                    </label>

                                    <select x-model="item.bahan"
                                        class="w-full rounded-lg border-gray-300">
                                        <option value="">Pilih bahan</option>
                                        <option value="Biji Kopi Arabika">Biji Kopi Arabika</option>
                                        <option value="Susu UHT">Susu UHT</option>
                                        <option value="Gula Aren">Gula Aren</option>
                                        <option value="Gula Pasir">Gula Pasir</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block font-medium mb-2">
                                        Takaran
                                    </label>

                                    <input type="number"
                                        min="0"
                                        step="0.01"
                                        x-model="item.takaran"
                                        placeholder="Contoh: 15"
                                        class="w-full rounded-lg border-gray-300">
                                </div>

                                <div>
                                    <label class="block font-medium mb-2">
                                        Satuan
                                    </label>

                                    <select x-model="item.satuan"
                                        class="w-full rounded-lg border-gray-300">
                                        <option value="">Pilih satuan</option>
                                        <option value="g">Gram (g)</option>
                                        <option value="ml">Mililiter (ml)</option>
                                        <option value="pcs">Pieces (pcs)</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </template>

                    <button
                        type="button"
                        x-on:click="bahanResep.push({
                            bahan: '',
                            takaran: '',
                            satuan: ''
                        })"
                        class="mt-4 px-4 py-2 rounded-lg border border-[#70452F] text-[#70452F] font-medium hover:bg-[#F5EEE6]">
                        + Tambah Bahan Resep
                    </button>
                </div>

                {{-- TOMBOL --}}
                <div class="flex justify-end gap-3 border-t border-gray-200 pt-5">

                    <a href="{{ \App\Filament\Pages\MenuResep::getUrl() }}"
                        class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700">
                        Batal
                    </a>

                    <button type="button"
                        class="px-5 py-2.5 rounded-lg bg-[#70452F] text-white font-semibold">
                        Simpan Menu
                    </button>

                </div>

            </form>
        </div>
    </div>
</x-filament-panels::page>
