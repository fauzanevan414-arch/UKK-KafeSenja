
<x-filament-panels::page>
    <div class="space-y-6">

        <div>
            <h2 class="text-2xl font-bold text-[#38261E]">
                Tambah Stok Bahan
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Catat penambahan persediaan bahan baku Kedai Kopi Senja.
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">

            <h3 class="mb-6 text-lg font-semibold text-[#38261E]">
                Form Stok Masuk
            </h3>

            <form class="space-y-5">

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Tanggal Stok Masuk
                    </label>
                    <input
                        type="date"
                        value="2026-11-16"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#70452F] focus:ring-[#70452F]"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Nama Bahan
                    </label>
                    <select
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#70452F] focus:ring-[#70452F]"
                    >
                        <option value="">Pilih bahan</option>
                        <option>Biji Kopi Arabika</option>
                        <option>Susu UHT</option>
                        <option>Gula Aren</option>
                        <option>Gula Pasir</option>
                        <option>Gelas Plastik</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Jumlah Stok Masuk
                        </label>
                        <input
                            type="number"
                            min="0"
                            step="0.01"
                            placeholder="Contoh: 5"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#70452F] focus:ring-[#70452F]"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Satuan
                        </label>
                        <select
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#70452F] focus:ring-[#70452F]"
                        >
                            <option value="">Pilih satuan</option>
                            <option>Gram (g)</option>
                            <option>Mililiter (ml)</option>
                            <option>Pieces (pcs)</option>
                        </select>
                    </div>

                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Harga Pembelian Total (Rp)
                    </label>
                    <input
                        type="number"
                        min="0"
                        placeholder="Contoh: 150000"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#70452F] focus:ring-[#70452F]"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Keterangan
                    </label>
                    <textarea
                        rows="3"
                        placeholder="Contoh: Pembelian bahan dari supplier"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-[#70452F] focus:ring-[#70452F]"
                    ></textarea>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">

                    <a
                        href="{{ \App\Filament\Pages\StokMasuk::getUrl() }}"
                        class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700"
                    >
                        Batal
                    </a>

                    <button
                        type="button"
                        class="rounded-lg bg-[#70452F] px-5 py-3 text-sm font-semibold text-white"
                    >
                        Simpan Stok
                    </button>

                </div>

            </form>
        </div>

    </div>
</x-filament-panels::page>
