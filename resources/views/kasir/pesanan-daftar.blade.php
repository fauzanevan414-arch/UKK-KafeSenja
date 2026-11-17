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
                <h2 class="mt-2 text-2xl font-bold text-[#38261E]">{{ $totalPesanan }}</h2>
            </div>

            <div class="rounded-xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Pesanan Baru</p>
                <h2 class="mt-2 text-2xl font-bold text-orange-600">{{ $pesananBaru }}</h2>
            </div>

            <div class="rounded-xl border bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Pesanan Selesai</p>
                <h2 class="mt-2 text-2xl font-bold text-green-600">{{ $pesananSelesai }}</h2>
            </div>
        </div>


        {{-- FILTER --}}
        <form action="{{ route('kasir.pesanan.daftar') }}" method="GET" class="rounded-xl border bg-white p-5 shadow-sm">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-medium">Cari Pesanan</label>
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Nomor pesanan..."
                        class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">Status Pesanan</label>
                    <select name="status" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Semua Status</option>
                        @foreach (['Baru', 'Diproses', 'Selesai', 'Dibatalkan'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium">Tanggal Pesanan</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                        class="w-full rounded-lg border-gray-300 text-sm">
                </div>
            </div>

            <button type="submit" class="mt-4 rounded-lg bg-[#70452F] px-4 py-2 text-sm font-semibold text-white">
                Cari Pesanan
            </button>
            <a href="{{ route('kasir.pesanan.daftar') }}"
                class="mt-4 inline-block rounded-lg border border-[#70452F] px-4 py-2 text-sm font-semibold text-[#70452F] hover:bg-[#F5EEE6]">
                Reset Pencarian
            </a>
        </form>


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
                        @forelse ($daftarPesanan as $index => $pesanan)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4">
                                    {{ $daftarPesanan->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4 font-semibold text-[#70452F]">
                                    {{ 'PS-' . str_pad($pesanan->id, 3, '0', STR_PAD_LEFT) }}
                                </td>

                                <td class="px-5 py-4">
                                    Meja {{ $pesanan->nomor_meja }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ \Carbon\Carbon::parse($pesanan->dibuat_pada)->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-5 py-4">
                                    Rp{{ number_format((float) $pesanan->total, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $pesanan->metode_bayar }}
                                </td>

                                <td class="px-5 py-4">
                                    @php
                                        $warna = [
                                            'Baru' => 'bg-orange-100 text-orange-700',
                                            'Diproses' => 'bg-blue-100 text-blue-700',
                                            'Selesai' => 'bg-green-100 text-green-700',
                                            'Dibatalkan' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp

                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-semibold {{ $warna[$pesanan->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $pesanan->status }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <a href="{{ route('kasir.pesanan.detail', $pesanan->id) }}"
                                        class="font-medium text-[#70452F] hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-8 text-center text-gray-500">
                                    Belum ada pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
                <div class="border-t px-5 py-4">
                    {{ $daftarPesanan->links() }}
                </div>
            </div>
        </div>

    </div>
@endsection
