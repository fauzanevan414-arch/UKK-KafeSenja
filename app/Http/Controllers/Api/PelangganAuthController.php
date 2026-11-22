<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PelangganAuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'phone' => [
                'required',
                'string',
                'regex:/^[0-9]{10,20}$/',
                'unique:users,phone',
            ],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'phone.regex' => 'Nomor HP harus berupa angka dan minimal 10 digit.',
            'phone.unique' => 'Nomor HP sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $pelanggan = User::create([
            'username' => $validated['username'],
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'role' => 'pelanggan',
            'wajib_ganti_password' => false,
        ]);

        return response()->json([
            'message' => 'Registrasi berhasil. Silakan login.',
            'user' => [
                'id' => $pelanggan->id,
                'username' => $pelanggan->username,
                'phone' => $pelanggan->phone,
                'role' => $pelanggan->role,
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string',
        ]);

        $pelanggan = User::where('phone', $request->phone)
            ->where('role', 'pelanggan')
            ->first();

        if (!$pelanggan || !Hash::check($request->password, $pelanggan->password)) {
            return response()->json([
                'message' => 'Nomor HP atau password salah.',
            ], 401);
        }

        $token = $pelanggan->createToken('pelanggan-ionic')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => [
                'id' => $pelanggan->id,
                'username' => $pelanggan->username,
                'phone' => $pelanggan->phone,
                'role' => $pelanggan->role,
                'wajib_ganti_password' => $pelanggan->wajib_ganti_password,
            ],
        ], 200);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $pelanggan = $request->user();

        if (!Hash::check($request->old_password, $pelanggan->password)) {
            return response()->json([
                'message' => 'Password lama tidak sesuai.',
            ], 422);
        }

        $pelanggan->update([
            'password' => $request->new_password,
        ]);

        return response()->json([
            'message' => 'Password berhasil diubah.',
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ], 200);
    }

    public function updateProfile(Request $request)
    {
        $pelanggan = $request->user();

        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone,' . $pelanggan->id,
        ]);

        $pelanggan->update($validated);

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
            'user' => [
                'id' => $pelanggan->id,
                'username' => $pelanggan->username,
                'phone' => $pelanggan->phone,
                'role' => $pelanggan->role,
                'wajib_ganti_password' => $pelanggan->wajib_ganti_password,
            ],
        ], 200);
    }
}
