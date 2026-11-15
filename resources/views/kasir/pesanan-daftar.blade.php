
@extends('kasir.layouts.app')

@section('title', 'Daftar Pesanan')
@section('breadcrumb', 'Kasir / Daftar Pesanan')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-[#38261E]">Daftar Pesanan</h1>
            <p class="mt-1 text-sm text-gray-500">
                Pantau dan kelola pesanan pelanggan.
            </p>
        </div>

        <a href="{{ route('kasir.pesanan.buat') }}"
           class="rounded-lg bg-[#70452F] px-5 py-3 text-center text-sm font-semibold text-white hover:bg-[#38261E]">
            + Buat Pesanan
        </a>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Pesanan</p>
            <h2 class="mt-2 text-2xl font-bold text-[#38261E]">24</h2>
        </div>

        <div class="rounded-xl border bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Pesanan Baru</p>
            <h2 class="mt-2 text-2xl font-bold text-orange-600">05</h2>
        </div>

        <div class="rounded-xl border bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Pesanan Selesai</p>
            <h2 class="mt-2 text-2xl font-bold text-green-600">16</h2>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="rounded-xl border bg-white p-5 shadow-sm">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="mb-2 block text-sm font-medium">Cari Pesanan</label>
                <input type="text" placeholder="Nomor pesanan..."
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-[#70452F] focus:ring-[#70452F]">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Status Pesanan</label>
                <select class="w-full rounded-lg border-gray-300 text-sm">
                    <option>Semua Status</option>
                    <option>Baru</option>
                    <option>Diproses</option>
                    <option>Selesai</option>
                    <option>Dibatalkan</option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Tanggal Pesanan</label>
                <input type="date"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-[#70452F] focus:ring-[#70452F]">
            </div>
        </div>
    </div>

    {{-- TABEL PESANAN --}}
    <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
        <div class="border-b px-5 py-4">
            <h2 class="font-semibold text-[#38261E]">Riwayat Pesanan</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF8F4] text-gray-600">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Kode Pesanan</th>
                        <th class="px-5 py-4">Meja</th>
                        <th class="px-5 py-4">Waktu</th>
                        <th class="px-5 py-4">Total</th>
                        <th class="px-5 py-4">Pembayaran</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach ([
                        ['kode'=>'PS-001','meja'=>'03','waktu'=>'10:15','total'=>'20.790','bayar'=>'QRIS','status'=>'Baru'],
                        ['kode'=>'PS-002','meja'=>'05','waktu'=>'10:30','total'=>'35.000','bayar'=>'Tunai','status'=>'Diproses'],
                        ['kode'=>'PS-003','meja'=>'02','waktu'=>'10:45','total'=>'45.000','bayar'=>'QRIS','status'=>'Selesai'],
                        ['kode'=>'PS-004','meja'=>'07','waktu'=>'11:00','total'=>'18.000','bayar'=>'Tunai','status'=>'Dibatalkan'],
                    ] as $index => $pesanan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">{{ $index + 1 }}</td>
                            <td class="px-5 py-4 font-semibold text-[#70452F]">
                                {{ $pesanan['kode'] }}
                            </td>
                            <td class="px-5 py-4">Meja {{ $pesanan['meja'] }}</td>
                            <td class="px-5 py-4">{{ $pesanan['waktu'] }}</td>
                            <td class="px-5 py-4">Rp{{ $pesanan['total'] }}</td>
                            <td class="px-5 py-4">{{ $pesanan['bayar'] }}</td>
                            <td class="px-5 py-4">
                                @php
                                    $warna = [
                                        'Baru' => 'bg-orange-100 text-orange-700',
                                        'Diproses' => 'bg-blue-100 text-blue-700',
                                        'Selesai' => 'bg-green-100 text-green-700',
                                        'Dibatalkan' => 'bg-red-100 text-red-700',
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $warna[$pesanan['status']] }}">
                                    {{ $pesanan['status'] }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <button type="button"
                                    class="font-medium text-[#70452F] hover:underline">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
