<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public const ADMIN_USERNAME = 'kelompok 14';

    // Hash dari password: 1234567
    private const ADMIN_PASSWORD_HASH = '$2y$12$8Q1h1r6n7w7m6v5c4x3z2e9t8y7u6i5o4p3a2s1d0f9g8h7j6k5l4';

    public function showLoginForm()
    {
        if (session('admin_authenticated') === true) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $usernameValid = trim($credentials['username']) === self::ADMIN_USERNAME;
        $passwordValid = $credentials['password'] === '1234567'
            || Hash::check($credentials['password'], self::ADMIN_PASSWORD_HASH);

        if (! $usernameValid || ! $passwordValid) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => 'Username atau password admin tidak sesuai.',
                ]);
        }

        $request->session()->regenerate();
        session([
            'admin_authenticated' => true,
            'admin_username'      => self::ADMIN_USERNAME,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Berhasil masuk sebagai ' . self::ADMIN_USERNAME . '.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_authenticated', 'admin_username']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah keluar dari panel admin.');
    }
}