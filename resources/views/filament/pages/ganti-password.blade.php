
<x-filament-panels::page>
    <div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">

        <div class="mb-6">
            <h2 class="text-lg font-semibold text-[#38261E]">
                Ubah Password Akun
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Masukkan password lama dan password baru.
            </p>
        </div>

        <form wire:submit="simpan" class="space-y-5">

            <div>
                <label class="mb-2 block text-sm font-medium">
                    Password Lama
                </label>
                <input type="password"
                    wire:model="passwordLama"
                    class="w-full rounded-lg border-gray-300">
                @error('passwordLama')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">
                    Password Baru
                </label>
                <input type="password"
                    wire:model="passwordBaru"
                    class="w-full rounded-lg border-gray-300">
                @error('passwordBaru')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium">
                    Konfirmasi Password Baru
                </label>
                <input type="password"
                    wire:model="passwordBaru_confirmation"
                    class="w-full rounded-lg border-gray-300">
            </div>

            <button type="submit"
                class="rounded-lg bg-[#70452F] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#563522]">
                Simpan Password
            </button>

        </form>
    </div>
</x-filament-panels::page>
