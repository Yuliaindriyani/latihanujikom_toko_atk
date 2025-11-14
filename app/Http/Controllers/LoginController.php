<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        // Cek apakah kasir sudah login, jika iya redirect ke dashboard
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('login'); // Tampilkan halaman login jika belum login
    }

    /**
     * Menangani proses login.
     */
    public function actionLogin(Request $request)
    {
        // Validasi input email dan password
        $credentials = $request->only('email', 'password');

        // Cek kredensial dengan model Kasir
        if (Auth::guard('web')->attempt($credentials)) { // Pastikan menggunakan guard 'web'
            // Ambil kasir yang login
            $kasir = Auth::user(); // Mengambil user yang login (kasir)

            // Simpan kasir_id ke dalam sesi
            session(['kasir_id' => $kasir->id]);

            // Redirect ke dashboard setelah login berhasil
            return redirect()->route('dashboard.index');
        }

        // Jika login gagal
        return redirect()->route('login')->withErrors('Email atau password salah!');
    }

    /**
     * Menangani proses logout.
     */
    public function actionLogout(Request $request)
    {
        // Logout dan hapus sesi
        Auth::logout();
        $request->session()->invalidate(); // Hapus sesi lama
        $request->session()->regenerateToken(); // Regenerasi CSRF token

        return redirect('/login')->with('success', 'Anda Berhasil Logout');
    }
}
