
@extends('kasir.layouts.app')

@section('title', 'Ganti Password')
@section('breadcrumb', 'Kasir / Ganti Password')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-[#38261E]">
            Ganti Password
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Ubah password akun Kasir untuk menjaga keamanan akun.
        </p>
    </div>

    {{-- INFORMASI --}}
    <div class="flex gap-4 rounded-xl border border-blue-200 bg-blue-50 p-5">
        <div class="text-2xl">ℹ️</div>
        <div>
            <h3 class="font-semibold text-blue-900">
                Informasi Keamanan
            </h3>
            <p class="mt-1 text-sm leading-relaxed text-blue-800">
                Gunakan password baru yang mudah diingat tetapi sulit
                ditebak orang lain. Jangan membagikan password kepada siapa pun.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- FORM GANTI PASSWORD --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">

            <div class="mb-6 border-b border-gray-100 pb-4">
                <h2 class="text-lg font-semibold text-[#38261E]">
                    Form Ganti Password
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Masukkan password lama dan password baru.
                </p>
            </div>

            {{-- NOTIFIKASI BERHASIL --}}
            @if(session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- NOTIFIKASI ERROR --}}
            @if($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kasir.ganti-password.update') }}"
                method="POST"
                class="space-y-5">

                @csrf

                {{-- PASSWORD LAMA --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Password Lama
                    </label>
                    <input type="password"
                        name="password_lama"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password lama"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-[#70452F] focus:ring-[#70452F]">
                </div>

                {{-- PASSWORD BARU --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Password Baru
                    </label>
                    <input type="password"
                        name="password_baru"
                        required
                        autocomplete="new-password"
                        placeholder="Masukkan password baru"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-[#70452F] focus:ring-[#70452F]">
                    <p class="mt-2 text-xs text-gray-400">
                        Password baru minimal 8 karakter.
                    </p>
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password"
                        name="password_baru_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi password baru"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-[#70452F] focus:ring-[#70452F]">
                </div>

                {{-- TOMBOL --}}
                <div class="flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row">

                    <button type="submit"
                        class="rounded-lg bg-[#70452F] px-6 py-3 text-sm font-semibold text-white hover:bg-[#38261E]">
                        Simpan Password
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
                    Panduan Keamanan
                </h2>
            </div>

            <div class="space-y-5">

                <div class="flex gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EFE6D8] text-sm font-bold text-[#70452F]">
                        1
                    </span>
                    <div>
                        <p class="text-sm font-semibold">Masukkan Password Lama</p>
                        <p class="mt-1 text-xs leading-relaxed text-gray-500">
                            Pastikan password lama yang dimasukkan benar.
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EFE6D8] text-sm font-bold text-[#70452F]">
                        2
                    </span>
                    <div>
                        <p class="text-sm font-semibold">Buat Password Baru</p>
                        <p class="mt-1 text-xs leading-relaxed text-gray-500">
                            Gunakan password baru minimal 8 karakter.
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EFE6D8] text-sm font-bold text-[#70452F]">
                        3
                    </span>
                    <div>
                        <p class="text-sm font-semibold">Konfirmasi Password</p>
                        <p class="mt-1 text-xs leading-relaxed text-gray-500">
                            Pastikan konfirmasi sama dengan password baru.
                        </p>
                    </div>
                </div>

            </div>

            <div class="mt-6 rounded-lg bg-[#FAF8F4] p-4">
                <p class="text-xs leading-relaxed text-[#70452F]">
                    Jaga kerahasiaan password akun Kasir dan lakukan
                    penggantian secara berkala.
                </p>
            </div>

        </div>

    </div>
</div>
@endsection