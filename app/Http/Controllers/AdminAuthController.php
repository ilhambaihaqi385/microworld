<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return response()->view('admin.login');
    }

    public function login(Request $request)
    {
        $loginValue = $request->input('email') ?? $request->input('username') ?? $request->input('name');

        $request->validate([
            'password' => ['required'],
        ]);

        if (blank($loginValue)) {
            return back()->withErrors([
                'email' => 'Email atau username wajib diisi.',
            ])->onlyInput('email', 'username', 'name');
        }

        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $credentials = [
            $field     => $loginValue,
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        // Fallback jika user mengetik email di field username atau sebaliknya
        if ($field === 'name' && Auth::attempt(['email' => $loginValue, 'password' => $request->input('password')], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email/username atau password tidak sesuai.',
        ])->onlyInput('email', 'username', 'name');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}