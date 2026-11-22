@extends('kasir.layouts.app')

@section('title', 'Reset Password Pelanggan')
@section('breadcrumb', 'Kasir / Reset Password Pelanggan')

@section('content')
    <div class="space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-[#38261E]">
                Reset Password Pelanggan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Bantu pelanggan mengatur ulang password akun mereka.
            </p>
        </div>

        {{-- INFORMASI --}}
        <div class="flex gap-4 rounded-xl border border-blue-200 bg-blue-50 p-5">
            <div class="text-2xl">ℹ️</div>
            <div>
                <h3 class="font-semibold text-blue-900">Informasi Reset Password</h3>
                <p class="mt-1 text-sm leading-relaxed text-blue-800">
                    Gunakan fitur ini apabila pelanggan lupa password.
                    Kasir dapat mencari akun pelanggan dan memberikan password
                    sementara agar pelanggan dapat masuk kembali ke aplikasi.
                </p>
            </div>
        </div>

        @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            {{-- FORM RESET --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">

                <div class="mb-6 border-b border-gray-100 pb-4">
                    <h2 class="text-lg font-semibold text-[#38261E]">
                        Form Reset Password
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Masukkan nomor telepon pelanggan yang terdaftar.
                    </p>
                </div>

                <form action="{{ route('kasir.reset-password.proses') }}" method="POST" class="space-y-5">

                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Nomor Telepon Pelanggan
                        </label>

                        <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 081234567890"
                            required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#70452F] focus:ring-[#70452F]">

                        @error('phone')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-gray-400">
                            Gunakan nomor telepon yang terdaftar pada akun pelanggan.
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Password Sementara
                        </label>

                        <input type="text" name="temporary_password" placeholder="Masukkan password sementara" required
                            minlength="8"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#70452F] focus:ring-[#70452F]">

                        @error('temporary_password')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-gray-400">
                            Minimal 8 karakter. Berikan password ini kepada pelanggan.
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row">
                        <button type="submit"
                            class="rounded-lg bg-[#70452F] px-6 py-3 text-sm font-semibold text-white hover:bg-[#38261E]">
                            Reset Password
                        </button>

                        <button type="reset"
                            class="rounded-lg border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                            Reset Form
                        </button>
                    </div>

                </form>
            </div>

            {{-- PANDUAN --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-[#FAF8F4] text-2xl">
                        🔐
                    </div>
                    <h2 class="text-lg font-semibold text-[#38261E]">
                        Panduan Kasir
                    </h2>
                </div>

                <div class="space-y-5">
                    <div class="flex gap-3">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EFE6D8] text-sm font-bold text-[#70452F]">1</span>
                        <div>
                            <p class="text-sm font-semibold">Cari Akun</p>
                            <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                Masukkan nomor telepon pelanggan.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EFE6D8] text-sm font-bold text-[#70452F]">2</span>
                        <div>
                            <p class="text-sm font-semibold">Buat Password</p>
                            <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                Tentukan password sementara untuk pelanggan.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <span
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EFE6D8] text-sm font-bold text-[#70452F]">3</span>
                        <div>
                            <p class="text-sm font-semibold">Informasikan</p>
                            <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                Berikan password sementara kepada pelanggan secara langsung.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 rounded-lg bg-[#FAF8F4] p-4">
                    <p class="text-xs leading-relaxed text-[#70452F]">
                        Demi keamanan, pelanggan sebaiknya segera mengganti
                        password sementara setelah berhasil login.
                    </p>
                </div>
            </div>

        </div>
    </div>
@endsection
