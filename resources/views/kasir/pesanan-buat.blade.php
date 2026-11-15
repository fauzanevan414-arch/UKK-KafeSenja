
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

                @foreach ([
                    ['nama' => 'Kopi Susu Senja', 'kategori' => 'Coffee', 'harga' => '18.000'],
                    ['nama' => 'Americano', 'kategori' => 'Coffee', 'harga' => '15.000'],
                    ['nama' => 'Cappuccino', 'kategori' => 'Coffee', 'harga' => '20.000'],
                    ['nama' => 'Cokelat Panas', 'kategori' => 'Non Coffee', 'harga' => '17.000'],
                ] as $menu)
                    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div class="mb-4 flex h-28 items-center justify-center rounded-lg bg-[#FAF8F4]">
                            <span class="text-4xl">☕</span>
                        </div>

                        <p class="text-xs text-gray-500">{{ $menu['kategori'] }}</p>
                        <h3 class="mt-1 font-semibold text-[#38261E]">
                            {{ $menu['nama'] }}
                        </h3>

                        <div class="mt-4 flex items-center justify-between">
                            <span class="font-bold text-[#70452F]">
                                Rp{{ $menu['harga'] }}
                            </span>

                            <button type="button"
                                class="rounded-lg bg-[#70452F] px-4 py-2 text-sm font-medium text-white hover:bg-[#38261E]">
                                + Tambah
                            </button>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>

        {{-- RINGKASAN PESANAN --}}
        <div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-[#38261E]">
                    Ringkasan Pesanan
                </h2>

                <div class="mt-5 space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Nomor Meja
                        </label>
                        <select class="w-full rounded-lg border-gray-300 text-sm">
                            <option>Pilih Meja</option>
                            @foreach (range(1, 10) as $meja)
                                <option>Meja {{ $meja }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <p class="mb-3 text-sm font-semibold">Detail Menu</p>

                        <div class="flex justify-between text-sm">
                            <span>Kopi Susu Senja × 1</span>
                            <span>Rp18.000</span>
                        </div>
                        <p class="mt-2 text-xs text-gray-400">
                            Contoh tampilan pesanan
                        </p>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <label class="mb-3 block text-sm font-medium">
                            Metode Pembayaran
                        </label>

                        <div class="space-y-3 text-sm">
                            <label class="flex items-center gap-2">
                                <input type="radio" name="metode" checked>
                                Tunai
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="radio" name="metode">
                                QRIS
                            </label>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex justify-between text-sm">
                            <span>Subtotal</span>
                            <span>Rp18.000</span>
                        </div>
                        <div class="mt-2 flex justify-between text-sm">
                            <span>Service Charge</span>
                            <span>Rp900</span>
                        </div>
                        <div class="mt-2 flex justify-between text-sm">
                            <span>Pajak</span>
                            <span>Rp1.890</span>
                        </div>

                        <div class="mt-4 flex justify-between border-t pt-4 font-bold text-[#38261E]">
                            <span>Total</span>
                            <span>Rp20.790</span>
                        </div>
                    </div>

                    <button type="button"
                        class="w-full rounded-lg bg-[#70452F] py-3 font-semibold text-white hover:bg-[#38261E]">
                        Proses Pesanan
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
