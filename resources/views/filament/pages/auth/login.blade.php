
<x-filament-panels::page.simple>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-[#38261E]">
            Kedai Kopi Senja
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Sistem Manajemen Kedai Kopi
        </p>
    </div>

    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold text-[#38261E]">
            Login Manajer
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Silakan masuk menggunakan akun Manajer.
        </p>
    </div>

    {{ $this->getFormContentComponent() }}
</x-filament-panels::page.simple>