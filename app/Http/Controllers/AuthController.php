<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Mengelola proses autentikasi kasir/pengguna (Login, Registrasi, dan Logout).
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman formulir login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memvalidasi kredensial dan membuat sesi login pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            // Regenerasi ID session untuk mencegah serangan Session Fixation
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Login berhasil! Selamat datang.');
        }

        // Kembalikan input email saja (tanpa password) agar pengguna tidak perlu mengetik ulang
        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Menampilkan halaman formulir pendaftaran akun kasir baru.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Menyimpan akun pengguna baru dan langsung mengautentikasinya.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'], // 'confirmed' mencocokkan field password_confirmation
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Enkripsi password sebelum masuk database
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Registrasi berhasil!');
    }

    /**
     * Menghapus sesi autentikasi pengguna dan mereset token CSRF.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus seluruh data session aktif dan buat ulang token CSRF demi keamanan
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah keluar dari sistem.');
    }
}