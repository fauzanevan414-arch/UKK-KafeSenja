<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GantiPasswordController extends Controller
{
    // Halaman Ganti Password Kasir
    public function kasir()
    {
        abort_unless(Auth::user()?->role === 'kasir', 403);

        return view('kasir.ganti-password');
    }

    // Proses Ganti Password
    public function update(Request $request)
    {
        abort_unless(Auth::user()?->role === 'kasir', 403);

        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password_baru' => ['required', 'min:8', 'confirmed'],
        ], [
            'password_lama.current_password' => 'Password lama tidak sesuai.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->password = $data['password_baru'];
        $user->save();

        return back()->with('success', 'Password berhasil diubah.');
    }
}
