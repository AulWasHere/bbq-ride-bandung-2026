<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input dari Flutter
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // 3. Cek apakah user ada dan passwordnya benar (Bcrypt)
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau Password Salah!'
            ], 401);
        }

        // 4. Jika sukses, kirim data user dan ROLE ke Flutter
        return response()->json([
            'success' => true,
            'message' => 'Login Berhasil',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role, // Data ini yang menentukan menu di Flutter
            ]
        ]);
    }
}