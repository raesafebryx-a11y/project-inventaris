<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function index()
    {
        return view('auth.login'); // Pastikan path file blade Anda benar
    }

    /**
     * Proses Autentikasi Login
     */
    public function login(Request $request)
    {
        // 1. Validasi input dari form
        // Kita memvalidasi field 'login', bukan 'email'
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required'    => 'Username atau Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // 2. Tentukan apakah input 'login' adalah Email atau Username
        // Jika input mengandung format email, kita gunakan kolom 'email'
        // Jika tidak, kita gunakan kolom 'username'
        $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // 3. Siapkan data untuk dicocokkan ke database
        $credentials = [
            $loginType => $request->login,
            'password' => $request->password,
        ];

        // 4. Proses Login menggunakan Attempt
        if (Auth::attempt($credentials, $request->remember)) {
            // Jika sukses, buat ulang session untuk keamanan
            $request->session()->regenerate();

            // Redirect ke halaman dashboard atau halaman yang dituju sebelumnya
            return redirect()->intended('/dashboard')
                ->with('success', 'Selamat datang kembali!');
        }

        // 5. Jika gagal, balikkan ke halaman login dengan pesan error
        return back()->withErrors([
            'login' => 'Kredensial yang Anda masukkan tidak terdaftar di sistem kami.',
        ])->onlyInput('login'); // Agar input 'login' tidak hilang saat refresh
    }

    /**
     * Proses Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}