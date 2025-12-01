<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Achievement;
use App\Models\Registration;
use App\Models\ContactMessage;

class PublicController extends Controller
{
    /**
     * PRESTASI (halaman depan)
     */
    public function achievements()
    {
        $achievements = Achievement::orderBy('tanggal', 'desc')->paginate(10);

        // view: resources/views/prestasi/index.blade.php
        return view('prestasi.index', compact('achievements'));
    }

    /**
     * FORM PPDB (GET)
     */
    public function ppdbForm()
    {
        return view('ppdb');
    }

    /**
     * SUBMIT PPDB (POST)
     */
    public function ppdbSubmit(Request $request)
    {
        $data = $request->validate([
            'nama'          => 'required|string|max:255',
            'nisn'          => 'nullable|string|max:50',
            'asal_sekolah'  => 'nullable|string|max:255',
            'no_hp'         => 'nullable|string|max:50',
            'alamat'        => 'nullable|string',
        ]);

        Registration::create($data);

        return back()->with('success', 'Pendaftaran PPDB berhasil dikirim.');
    }

    /**
     * FORM KONTAK (GET)
     */
    public function contactForm()
    {
        return view('kontak');
    }

    /**
     * SUBMIT KONTAK (POST)
     */
    public function contactSubmit(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'required|email|max:255',
            'subjek' => 'nullable|string|max:255',
            'pesan'  => 'required|string',
        ]);

        ContactMessage::create($data);

        return back()->with('success', 'Pesan Anda berhasil dikirim.');
    }

    /**
     * FORM LOGIN ADMIN
     */
    public function adminLoginForm()
    {
        // view: resources/views/admin/auth/login.blade.php
        return view('admin.auth.login');
    }

    /**
     * PROSES LOGIN ADMIN
     */
    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // login super-sederhana, sesuaikan dengan kebutuhanmu
        // misalnya username: admin, password: admin123
        if ($credentials['username'] === 'admin' && $credentials['password'] === 'admin123') {
            $request->session()->put('is_admin', true);

            return redirect()->route('admin.news.index')
                ->with('success', 'Berhasil login sebagai admin.');
        }

        return back()
            ->withInput()
            ->withErrors(['username' => 'Username / password salah.']);
    }

    /**
     * LOGOUT ADMIN
     */
    public function adminLogout(Request $request)
    {
        $request->session()->forget('is_admin');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * DATA PPDB (ADMIN)
     */
    public function adminRegistrations()
    {
        $registrations = Registration::orderBy('created_at', 'desc')->paginate(20);

        // view: resources/views/admin/registrations/index.blade.php
        return view('admin.registrations.index', compact('registrations'));
    }

    /**
     * PESAN KONTAK (ADMIN)
     */
    public function adminContacts()
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->paginate(20);

        // view: resources/views/admin/contacts/index.blade.php
        return view('admin.contacts.index', compact('messages'));
    }
}
