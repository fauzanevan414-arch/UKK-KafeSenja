<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FAF8F4] text-gray-800">

    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        <aside class="w-64 shrink-0 bg-[#38261E] text-white">
            <div class="border-b border-white/10 px-6 py-6">
                <h1 class="text-xl font-bold">Kedai Kopi Senja</h1>
                <p class="mt-1 text-xs text-[#EFE6D8]">WEB KASIR</p>
            </div>

            <nav class="space-y-2 p-4">
                <a href="{{ route('kasir.pesanan.buat') }}"
                    class="block rounded-lg px-4 py-3 hover:bg-white/10
                   {{ request()->routeIs('kasir.pesanan.buat') ? 'bg-white/10' : '' }}">
                    Buat Pesanan
                </a>

                <a href="{{ route('kasir.pesanan.daftar') }}"
                    class="block rounded-lg px-4 py-3 hover:bg-white/10
                   {{ request()->routeIs('kasir.pesanan.daftar') ? 'bg-white/10' : '' }}">
                    Daftar Pesanan
                </a>

                <a href="{{ route('kasir.reset-password') }}"
                    class="block rounded-lg px-4 py-3 hover:bg-white/10
                   {{ request()->routeIs('kasir.reset-password') ? 'bg-white/10' : '' }}">
                    Reset Password Pelanggan
                </a>

                <a href="{{ route('kasir.ganti-password') }}"
                    class="block rounded-lg px-4 py-3 hover:bg-white/10 {{ request()->routeIs('kasir.ganti-password') ? 'bg-white/10' : '' }}">
                    Ganti Password Kasir
                </a>

                <form action="{{ route('kasir.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                        Logout
                    </button>
                </form>

            </nav>
        </aside>

        {{-- KONTEN UTAMA --}}
        <div class="min-w-0 flex-1">

            <header class="flex h-[70px] items-center justify-between border-b border-gray-200 bg-white px-8">
                <div>
                    <p class="text-sm text-gray-500">Halaman Kasir</p>
                    <p class="font-semibold text-[#38261E]">@yield('breadcrumb')</p>
                </div>

                <div
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-[#38261E] font-semibold text-white">
                    K
                </div>
            </header>

            <main class="p-8">
                @yield('content')
            </main>

        </div>
    </div>

</body>

</html>
