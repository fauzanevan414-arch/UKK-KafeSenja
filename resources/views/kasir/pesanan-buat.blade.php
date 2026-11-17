@extends('kasir.layouts.app')

@section('title', 'Buat Pesanan')
@section('breadcrumb', 'Kasir / Buat Pesanan')

@section('content')
    <div class="space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-[#38261E]">Buat Pesanan</h1>
            <p class="mt-1 text-sm text-gray-500">
                Pilih menu dan buat pesanan pelanggan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- DAFTAR MENU --}}
            <div class="space-y-4 lg:col-span-2">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-[#38261E]">
                        Daftar Menu
                    </h2>
                    <span class="text-sm text-gray-500">Menu tersedia</span>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    @forelse ($menus as $menu)
                        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                            <div class="mb-4 flex h-28 items-center justify-center rounded-lg bg-[#FAF8F4]">
                                <span class="text-4xl">☕</span>
                            </div>

                            <p class="text-xs text-gray-500">
                                {{ $menu->kategori }}
                            </p>

                            <h3 class="mt-1 font-semibold text-[#38261E]">
                                {{ $menu->nama }}
                            </h3>

                            <div class="mt-4 flex items-center justify-between">
                                <span class="font-bold text-[#70452F]">
                                    Rp{{ number_format((float) $menu->harga_jual, 0, ',', '.') }}
                                </span>

                                <form action="{{ route('kasir.menu.tambah', $menu->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="rounded-lg bg-[#70452F] px-4 py-2 text-sm font-medium text-white hover:bg-[#38261E]">
                                        + Tambah
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-gray-300 bg-white p-8 text-center sm:col-span-2">
                            <p class="font-medium text-gray-600">
                                Belum ada menu yang tersedia.
                            </p>
                            <p class="mt-1 text-sm text-gray-400">
                                Menu aktif akan ditampilkan di sini.
                            </p>
                        </div>
                    @endforelse

                </div>
                {{-- PAGINATION MENU --}}
                @if ($menus->hasPages())
                    <div
                        class="mt-6 flex items-center justify-between rounded-xl border border-gray-200 bg-white px-4 py-3">

                        <p class="text-sm text-gray-500">
                            Halaman {{ $menus->currentPage() }}
                            dari {{ $menus->lastPage() }}
                        </p>

                        <div class="flex items-center gap-2">

                            @if ($menus->onFirstPage())
                                <span class="cursor-not-allowed rounded-lg border px-3 py-2 text-sm text-gray-300">
                                    ← Sebelumnya
                                </span>
                            @else
                                <a href="{{ $menus->previousPageUrl() }}"
                                    class="rounded-lg border border-[#70452F] px-3 py-2 text-sm text-[#70452F] hover:bg-[#F5EEE6]">
                                    ← Sebelumnya
                                </a>
                            @endif

                            @if ($menus->hasMorePages())
                                <a href="{{ $menus->nextPageUrl() }}"
                                    class="rounded-lg bg-[#70452F] px-3 py-2 text-sm font-medium text-white hover:bg-[#38261E]">
                                    Selanjutnya →
                                </a>
                            @else
                                <span class="cursor-not-allowed rounded-lg bg-gray-200 px-3 py-2 text-sm text-gray-400">
                                    Selanjutnya →
                                </span>
                            @endif

                        </div>
                    </div>
                @endif
            </div>



            {{-- RINGKASAN PESANAN --}}
            <div>
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-semibold text-[#38261E]">
                        Ringkasan Pesanan
                    </h2>

                    {{-- NOTIFIKASI --}}
                    @if (session('success'))
                        <div class="mt-4 rounded-lg bg-green-100 p-3 text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mt-4 rounded-lg bg-red-100 p-3 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-4 rounded-lg bg-red-100 p-3 text-sm text-red-700">
                            <ul class="list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mt-5 space-y-4">

                        {{-- NOMOR MEJA --}}
                        <div>
                            <label class="mb-2 block text-sm font-medium">
                                Nomor Meja
                            </label>

                            <select name="nomor_meja" form="form-pesanan" required
                                class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="">Pilih Meja</option>
                                @foreach (range(1, 10) as $meja)
                                    <option value="{{ $meja }}">
                                        Meja {{ $meja }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- DETAIL MENU --}}
                        <div class="border-t border-gray-200 pt-4">
                            <p class="mb-3 text-sm font-semibold">Detail Menu</p>

                            @forelse ($keranjang as $item)
                                <div class="border-b border-gray-100 py-3">
                                    <div class="flex justify-between gap-2 text-sm">
                                        <span class="font-medium text-[#38261E]">
                                            {{ $item['nama'] }}
                                        </span>

                                        <span>
                                            Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="mt-2 flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <form action="{{ route('kasir.menu.ubah-jumlah', $item['id']) }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="aksi" value="kurang">
                                                <button type="submit" class="rounded border px-2 text-[#70452F]">
                                                    −
                                                </button>
                                            </form>

                                            <span class="text-sm">{{ $item['jumlah'] }}</span>

                                            <form action="{{ route('kasir.menu.ubah-jumlah', $item['id']) }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="aksi" value="tambah">
                                                <button type="submit" class="rounded border px-2 text-[#70452F]">
                                                    +
                                                </button>
                                            </form>
                                        </div>

                                        <form action="{{ route('kasir.menu.hapus', $item['id']) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-red-600">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="py-4 text-sm text-gray-400">
                                    Belum ada menu yang dipilih.
                                </p>
                            @endforelse
                        </div>

                        {{-- METODE PEMBAYARAN --}}
                        <div class="border-t border-gray-200 pt-4">
                            <label class="mb-3 block text-sm font-medium">
                                Metode Pembayaran
                            </label>

                            <div class="space-y-3 text-sm">
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="metode_pembayaran" form="form-pesanan" value="Tunai"
                                        checked>
                                    Tunai
                                </label>

                                <label class="flex items-center gap-2">
                                    <input type="radio" name="metode_pembayaran" form="form-pesanan" value="QRIS">
                                    QRIS
                                </label>
                            </div>
                        </div>

                        {{-- TOTAL --}}
                        <div class="space-y-3 border-t border-gray-200 pt-4 text-sm">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between">
                                <span>Service Charge (5%)</span>
                                <span>Rp{{ number_format($service, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between">
                                <span>Pajak (10%)</span>
                                <span>Rp{{ number_format($pajak, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between border-t pt-4 text-base font-bold text-[#38261E]">
                                <span>Total</span>
                                <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        {{-- FORM CHECKOUT --}}
                        <form id="form-pesanan" action="{{ route('kasir.pesanan.proses') }}" method="POST">
                            @csrf
                        </form>

                        <button type="submit" form="form-pesanan" {{ empty($keranjang) ? 'disabled' : '' }}
                            class="w-full rounded-lg py-3 font-semibold text-white
                {{ empty($keranjang) ? 'cursor-not-allowed bg-gray-300' : 'bg-[#70452F] hover:bg-[#38261E]' }}">
                            Proses Pesanan
                        </button>

                    </div>
                </div>
            </div>


        </div>
    </div>
@endsection
