<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    // Tampilkan form login admin
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    // Proses login admin
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // ===== CREDENSIAL ADMIN SEDERHANA =====
        $validUsername = 'admin';
        $validPassword = 'admin123'; // boleh kamu ganti

        if ($request->username === $validUsername && $request->password === $validPassword) {
            // simpan status login admin di session
            session(['is_admin' => true]);

            return redirect()->route('admin.news.index')
                ->with('success', 'Berhasil login sebagai admin.');
        }

        return back()->withInput()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    // Logout admin
    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah logout.');
    }
}
