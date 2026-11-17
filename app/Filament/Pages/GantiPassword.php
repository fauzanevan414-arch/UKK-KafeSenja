<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class GantiPassword extends Page
{
    protected string $view = 'filament.pages.ganti-password';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-lock-closed';

    protected static ?string $navigationLabel = 'Ganti Password';

    protected static ?string $title = 'Ganti Password';

    protected static ?int $navigationSort = 99;

    public string $passwordLama = '';

    public string $passwordBaru = '';

    public string $passwordBaru_confirmation = '';

    public function simpan(): void
    {
        $data = $this->validate([
            'passwordLama' => ['required', 'current_password'],
            'passwordBaru' => ['required', 'min:8', 'confirmed'],
        ], [
            'passwordLama.current_password' => 'Password lama tidak sesuai.',
            'passwordBaru.min' => 'Password baru minimal 8 karakter.',
            'passwordBaru.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->password = $data['passwordBaru'];
        $user->save();

        $this->reset([
            'passwordLama',
            'passwordBaru',
            'passwordBaru_confirmation',
        ]);

        Notification::make()
            ->title('Password berhasil diubah.')
            ->success()
            ->send();
    }
}
