
@extends('kasir.layouts.app')

@section('title', 'Login Kasir')

@section('content')
<div class="flex min-h-[75vh] items-center justify-center">
    <div class="w-full max-w-md rounded-xl border bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-[#38261E]">
            Login Kasir
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Masuk menggunakan akun kasir.
        </p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg bg-red-100 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('kasir.login.proses') }}" method="POST"
            class="mt-6 space-y-4">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium">Username</label>
                <input type="text" name="username"
                    value="{{ old('username') }}" required
                    class="w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">Password</label>
                <input type="password" name="password" required
                    class="w-full rounded-lg border-gray-300">
            </div>

            <button type="submit"
                class="w-full rounded-lg bg-[#70452F] py-3 font-semibold text-white hover:bg-[#38261E]">
                Login
            </button>
        </form>
    </div>
</div>
@endsection
