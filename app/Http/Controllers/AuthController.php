<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan form login.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('petugas.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Memproses permintaan login dengan ID Pegawai & Password.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'id_pegawai' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'id_pegawai.required' => 'ID Pegawai wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = $request->user();

            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors([
                        'id_pegawai' => 'Akun Anda dinonaktifkan. Silakan hubungi Administrator.',
                    ])
                    ->onlyInput('id_pegawai');
            }

            $request->session()->regenerate();

            $targetRoute = $user->role === 'admin'
                ? route('admin.dashboard')
                : route('petugas.dashboard');

            return redirect()->intended($targetRoute);
        }

        return back()
            ->withErrors([
                'id_pegawai' => 'ID Pegawai atau password yang Anda masukkan tidak sesuai.',
            ])
            ->onlyInput('id_pegawai');
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah berhasil keluar dari sistem.');
    }
}
