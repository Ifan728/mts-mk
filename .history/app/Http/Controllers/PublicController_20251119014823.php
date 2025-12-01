<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Registration;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /* ==========================
     * HALAMAN FRONT
     * ========================== */

    // PRESTASI – hal. publik
    public function achievements()
    {
        // paginate 10, terbaru duluan
        $achievements = Achievement::orderBy('tanggal', 'desc')->paginate(10);

        // pastikan view-nya: resources/views/prestasi/index.blade.php
        return view('prestasi.index', compact('achievements'));
    }

    // FORM PPDB (GET)
    public function ppdbForm()
    {
        return view('ppdb');
    }

    // SUBMIT PPDB (POST)
    public function ppdbSubmit(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'nisn'           => 'nullable|string|max:50',
            'jenis_kelamin'  => 'required|in:L,P',
            'tanggal_lahir'  => 'required|date',
            'alamat'         => 'required|string',
            'asal_sekolah'   => 'nullable|string|max:255',
            'nama_ortu'      => 'nullable|string|max:255',
            'no_hp_ortu'     => 'nullable|string|max:50',
            'tahun_masuk'    => 'nullable|string|max:4',
        ]);

        // default status "baru"
        $data['status'] = 'baru';

        Registration::create($data);

        return redirect()
            ->route('ppdb')
            ->with('success', 'Pendaftaran berhasil dikirim. Terima kasih!');
    }

    // FORM KONTAK (GET)
    public function contactForm()
    {
        return view('kontak');
    }

    // SUBMIT KONTAK (POST)
    public function contactSubmit(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'nullable|email|max:255',
            'subjek' => 'nullable|string|max:255',
            'pesan'  => 'required|string',
        ]);

        ContactMessage::create($data);

        return redirect()
            ->route('kontak')
            ->with('success', 'Pesan berhasil dikirim.');
    }

    /* ==========================
     * AUTH ADMIN SEDERHANA
     * ========================== */

    public function adminLoginForm()
    {
        // kalau sudah login admin, lempar ke beranda atau halaman admin lain
        if (session('is_admin')) {
            return redirect()->route('home');
        }

        // resources/views/admin/auth/login.blade.php
        return view('admin.auth.login');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // super sederhana: user = admin, password = admin123
        // silakan ganti sesuai kebutuhan
        if ($request->username === 'admin' && $request->password === 'admin123') {
            $request->session()->put('is_admin', true);

            return redirect()
                ->route('home')
                ->with('success', 'Berhasil login sebagai admin.');
        }

        return back()
            ->withErrors(['username' => 'Username atau password salah.'])
            ->withInput();
    }

    public function adminLogout(Request $request)
    {
        $request->session()->forget('is_admin');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Berhasil logout.');
    }

    /* ==========================
     * HALAMAN ADMIN (PPDB & KONTAK)
     * ========================== */

    // LIST DATA PPDB
    public function adminRegistrations()
    {
        // kalau mau dibatasi cuma admin:
        if (!session('is_admin')) {
            return redirect()
                ->route('admin.login.form')
                ->with('error', 'Silakan login dulu sebagai admin.');
        }

        $registrations = Registration::orderBy('created_at', 'desc')
            ->paginate(20);

        // resources/views/admin/registrations/index.blade.php
        return view('admin.registrations.index', compact('registrations'));
    }

    // UPDATE STATUS PPDB (dipakai form di Blade)
    public function adminUpdateRegistrationStatus(Request $request, $id)
    {
        if (!session('is_admin')) {
            return redirect()
                ->route('admin.login.form')
                ->with('error', 'Silakan login dulu sebagai admin.');
        }

        $request->validate([
            'status' => 'required|in:baru,diterima,ditolak',
        ]);

        $registration = Registration::findOrFail($id);
        $registration->status = $request->status;
        $registration->save();

        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    // LIST PESAN KONTAK
    public function adminContacts()
    {
        if (!session('is_admin')) {
            return redirect()
                ->route('admin.login.form')
                ->with('error', 'Silakan login dulu sebagai admin.');
        }

        $messages = ContactMessage::orderBy('created_at', 'desc')
            ->paginate(20);

        // resources/views/admin/contacts/index.blade.php
        return view('admin.contacts.index', compact('messages'));
    }
}
