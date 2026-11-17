@extends('kasir.layouts.app')

@section('title', 'Detail Pesanan')
@section('breadcrumb', 'Kasir / Daftar Pesanan / Detail')

@section('content')
    <div class="space-y-6">

        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#38261E]">Detail Pesanan</h1>
                <p class="mt-1 text-sm text-gray-500">
                    PS-{{ str_pad($pesanan->id, 3, '0', STR_PAD_LEFT) }}
                </p>
            </div>

            <a href="{{ route('kasir.pesanan.daftar') }}"
                class="rounded-lg border border-[#70452F] px-4 py-2 text-sm font-semibold text-[#70452F]">
                ← Kembali
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-lg bg-green-100 p-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            <div class="space-y-6 lg:col-span-2">

                {{-- INFORMASI PESANAN --}}
                <div class="rounded-xl border bg-white p-5 shadow-sm">
                    <h2 class="mb-4 font-semibold text-[#38261E]">
                        Informasi Pesanan
                    </h2>

                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Kode Pesanan</p>
                            <p class="mt-1 font-semibold">
                                PS-{{ str_pad($pesanan->id, 3, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Nomor Meja</p>
                            <p class="mt-1 font-semibold">
                                Meja {{ $pesanan->nomor_meja }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Tanggal Pesanan</p>
                            <p class="mt-1 font-semibold">
                                {{ \Carbon\Carbon::parse($pesanan->dibuat_pada)->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Metode Pembayaran</p>
                            <p class="mt-1 font-semibold">
                                {{ $pesanan->metode_bayar }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- DETAIL MENU --}}
                <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
                    <div class="border-b p-5">
                        <h2 class="font-semibold text-[#38261E]">
                            Rincian Menu
                        </h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-[#FAF8F4]">
                                <tr>
                                    <th class="px-5 py-3">Menu</th>
                                    <th class="px-5 py-3">Jumlah</th>
                                    <th class="px-5 py-3">Harga</th>
                                    <th class="px-5 py-3">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @foreach ($pesanan->detailPesanans as $detail)
                                    <tr>
                                        <td class="px-5 py-4 font-medium">
                                            {{ $detail->menu->nama }}
                                        </td>
                                        <td class="px-5 py-4">
                                            {{ $detail->jumlah_porsi }}
                                        </td>
                                        <td class="px-5 py-4">
                                            Rp{{ number_format((float) $detail->harga_jual_saat_pesan, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-4">
                                            Rp{{ number_format((float) $detail->harga_jual_saat_pesan * $detail->jumlah_porsi, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="space-y-3 border-t p-5 text-sm">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span>Rp{{ number_format((float) $pesanan->subtotal, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Service Charge</span>
                            <span>Rp{{ number_format((float) $pesanan->service_charge, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Pajak</span>
                            <span>Rp{{ number_format((float) $pesanan->pajak, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between border-t pt-3 text-base font-bold">
                            <span>Total</span>
                            <span>Rp{{ number_format((float) $pesanan->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>


            {{-- STATUS DAN AKSI --}}
            <div>
                <div class="rounded-xl border bg-white p-5 shadow-sm">
                    <h2 class="font-semibold text-[#38261E]">
                        Status Pesanan
                    </h2>

                    <div class="mt-4">
                        @php
                            $warna = [
                                'Baru' => 'background:#FFF0D9; color:#A65B16;',
                                'Diproses' => 'background:#EFE6D8; color:#70452F;',
                                'Selesai' => 'background:#E5EFE5; color:#386641;',
                                'Dibatalkan' => 'background:#F3E5E1; color:#8B3A2B;',
                            ];
                        @endphp

                        <span class="rounded-full px-3 py-2 text-sm font-semibold"
                            style="{{ $warna[$pesanan->status] ?? '' }}">
                            {{ $pesanan->status }}
                        </span>
                    </div>

                    @if ($pesanan->status === 'Baru')
                        <div class="mt-6 space-y-3">

                            <form action="{{ route('kasir.pesanan.status', $pesanan->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="Diproses">

                                <button type="submit"
                                    style="width:100%; padding:12px; background:#70452F; color:white; border-radius:8px; font-weight:600;"
                                    onmouseover="this.style.background='#38261E'"
                                    onmouseout="this.style.background='#70452F'">
                                    Proses Pesanan
                                </button>
                            </form>

                            <form action="{{ route('kasir.pesanan.status', $pesanan->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                @csrf
                                <input type="hidden" name="status" value="Dibatalkan">

                                <button type="submit"
                                    style="width:100%; padding:12px; background:#F3E5E1; color:#8B3A2B; border:1px solid #D9B8AE; border-radius:8px; font-weight:600;"
                                    onmouseover="this.style.background='#EBD5CE'"
                                    onmouseout="this.style.background='#F3E5E1'">
                                    Batalkan Pesanan
                                </button>
                            </form>

                        </div>
                    @elseif ($pesanan->status === 'Diproses')
                        <form action="{{ route('kasir.pesanan.status', $pesanan->id) }}" method="POST" class="mt-6">
                            @csrf
                            <input type="hidden" name="status" value="Selesai">

                            <button type="submit"
                                style="width:100%; padding:12px; background:#386641; color:white; border-radius:8px; font-weight:600;"
                                onmouseover="this.style.background='#294D31'" onmouseout="this.style.background='#386641'">
                                Selesaikan Pesanan
                            </button>
                        </form>

                        <p class="mt-3 text-xs text-gray-500">
                            Pesanan yang sudah diproses tidak dapat dibatalkan.
                        </p>
                    @elseif ($pesanan->status === 'Selesai')
                        <p class="mt-5 text-sm text-green-700">
                            Pesanan telah selesai.
                        </p>
                    @else
                        <p class="mt-5 text-sm text-[#8B3A2B]">
                            Pesanan telah dibatalkan.
                        </p>
                    @endif

                </div>
            </div>


        </div>
    </div>
@endsection
