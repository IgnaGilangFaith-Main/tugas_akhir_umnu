<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function login()
    {
        return view('login');
    }

    /**
     * Proses autentikasi user
     */
    public function authenticating(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $this->audit('login-sukses', ['email' => Auth::user()->email]);
            sweetalert()->info('Selamat datang '.Auth::user()->name.'!');

            return redirect()->intended('/dashboard');
        } else {
            // Email disimpan dalam bentuk hash (bukan teks asli) agar log tidak berisi data pribadi
            // pengguna, tetapi percobaan login gagal ke akun yang sama tetap bisa dilacak karena hash-nya sama.
            $this->audit('login-gagal', ['email_hash' => hash_hmac('sha256', strtolower($credentials['email']), config('app.key'))]);
            sweetalert()->error('Login Gagal! Email atau Password Salah!');

            return redirect('/login')->withInput();
        }
    }

    /**
     * Logout user dan hapus session
     */
    public function logout(Request $request)
    {
        // Simpan identitas sebelum logout, karena auth()->id() menjadi null setelahnya.
        $this->audit('logout', ['user_id' => Auth::id()]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        sweetalert()->success('Berhasil logout!');

        return redirect('/login');
    }
}
