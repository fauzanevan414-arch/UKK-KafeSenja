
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

            <form wire:submit.prevent="simpan" class="space-y-5">

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Tanggal Stok Masuk
                    </label>
                    <input type="date"
                        wire:model="tanggal"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                    @error('tanggal')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Nama Bahan
                    </label>
                    <select wire:model.live="bahan_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                        <option value="">Pilih bahan</option>
                        @foreach ($this->bahan as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->kode }} - {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('bahan_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Jumlah Stok Masuk
                        </label>
                        <input type="number"
                            min="0.01"
                            step="0.01"
                            wire:model="jumlah"
                            placeholder="Contoh: 500"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                        @error('jumlah')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Satuan
                        </label>
                        <input type="text"
                            value="{{ $this->satuan ?: 'Pilih bahan terlebih dahulu' }}"
                            disabled
                            class="w-full rounded-lg border border-gray-300 bg-gray-100 px-4 py-3 text-sm">
                    </div>

                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Harga Pembelian Total (Rp)
                    </label>
                    <input type="number"
                        min="0"
                        step="0.01"
                        wire:model="harga_total"
                        placeholder="Contoh: 150000"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm">
                    @error('harga_total')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Keterangan
                    </label>
                    <textarea rows="3"
                        wire:model="keterangan"
                        placeholder="Contoh: Pembelian bahan dari supplier"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"></textarea>
                    @error('keterangan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-lg bg-amber-50 p-4 text-sm text-amber-800">
                    Stok bahan akan otomatis bertambah setelah transaksi berhasil disimpan.
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">

                    <a href="{{ \App\Filament\Pages\StokMasuk::getUrl() }}"
                        class="rounded-lg border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700">
                        Batal
                    </a>

                    <button type="submit"
                        wire:loading.attr="disabled"
                        class="rounded-lg bg-[#70452F] px-5 py-3 text-sm font-semibold text-white hover:bg-[#5B3828]">
                        <span wire:loading.remove wire:target="simpan">
                            Simpan Stok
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
