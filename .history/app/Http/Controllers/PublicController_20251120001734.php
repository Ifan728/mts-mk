<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\ContactMessage;
use App\Models\Registration;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * HALAMAN PRESTASI (FRONT)
     */
    public function achievements()
    {
        $achievements = Achievement::orderBy('tanggal', 'desc')->paginate(10);

        return view('prestasi.index', compact('achievements'));
    }

    /**
     * FORM PPDB (FRONT)
     */
    public function ppdbForm()
    {
        return view('ppdb');
    }

    /**
     * SUBMIT FORM PPDB (FRONT)
     */
    public function ppdbSubmit(Request $request)
{
    // validasi input
    $data = $request->validate([
        'nama_lengkap'   => 'required|string|max:255',
        'nisn'           => 'nullable|string|max:50',
        'jenis_kelamin'  => 'required|in:L,P',
        'tanggal_lahir'  => 'required|date',
        'asal_sekolah'   => 'nullable|string|max:255',
        'alamat'         => 'required|string',
        'nama_ortu'      => 'nullable|string|max:255',
        'no_hp_ortu'     => 'nullable|string|max:50',
    ]);

    // mapping nama_lengkap -> nama (sesuai kolom di tabel registrations)
    $data['nama'] = $data['nama_lengkap'];
    unset($data['nama_lengkap']);

    // status awal pendaftar
    $data['status'] = 'baru';

    // simpan ke database
    Registration::create($data);

    return redirect()
        ->route('ppdb')
        ->with('success', 'Pendaftaran PPDB berhasil dikirim. Admin akan memverifikasi data Anda.');
}

    /**
     * FORM KONTAK (FRONT)
     */
    public function contactForm()
    {
        return view('kontak');
    }

    /**
     * SUBMIT FORM KONTAK (FRONT)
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

        return redirect()
            ->route('kontak')
            ->with('success', 'Pesan berhasil dikirim. Terima kasih telah menghubungi kami.');
    }

    /* ==========================
     * AUTH ADMIN SEDERHANA
     * ========================== */

    public function adminLoginForm()
    {
        if (session('is_admin')) {
            return redirect()->route('admin.news.index');
        }

        return view('auth.login');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->username;
        $password = $request->password;

        // contoh paling simpel
        if ($username === 'admin' && $password === 'admin123') {
            session(['is_admin' => true]);

            return redirect()
                ->route('admin.news.index')
                ->with('success', 'Berhasil login sebagai admin.');
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah.');
    }

    public function adminLogout(Request $request)
    {
        $request->session()->forget('is_admin');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Anda telah logout.');
    }

    /* ==========================
     * ADMIN – DATA PPDB
     * ========================== */

    public function adminRegistrations()
    {
        if (!session('is_admin')) {
            return redirect()->route('admin.login.form')
                ->with('error', 'Silakan login sebagai admin.');
        }

        $registrations = Registration::orderBy('created_at', 'desc')->paginate(20);

        return view('admin.registrations.index', compact('registrations'));
    }

    // <<<=== METHOD YANG DICARI LARAVEL
    public function adminUpdateRegistrationStatus(Request $request, $id)
    {
        if (!session('is_admin')) {
            return redirect()->route('admin.login.form')
                ->with('error', 'Silakan login sebagai admin.');
        }

        $data = $request->validate([
            'status' => 'required|in:baru,diterima,ditolak',
        ]);

        $reg = Registration::findOrFail($id);
        $reg->status = $data['status'];
        $reg->save();

        return redirect()
            ->route('admin.registrations.index')
            ->with('success', 'Status pendaftar berhasil diperbarui.');
    }

    public function adminDeleteRegistration($id)
    {
        if (!session('is_admin')) {
            return redirect()->route('admin.login.form')
                ->with('error', 'Silakan login sebagai admin.');
        }

        $reg = Registration::findOrFail($id);
        $reg->delete();

        return redirect()
            ->route('admin.registrations.index')
            ->with('success', 'Data pendaftar berhasil dihapus.');
    }

    /* ==========================
     * ADMIN – PESAN KONTAK
     * ========================== */

    public function adminContacts()
    {
        if (!session('is_admin')) {
            return redirect()->route('admin.login.form')
                ->with('error', 'Silakan login sebagai admin.');
        }

        $messages = ContactMessage::orderBy('created_at', 'desc')->paginate(20);

        return view('admin.contacts.index', compact('messages'));
    }

    public function adminDeleteContact($id)
{
    if (!session('is_admin')) {
        return redirect()->route('admin.login.form')
            ->with('error', 'Silakan login sebagai admin.');
    }

    $msg = ContactMessage::findOrFail($id);
    $msg->delete();

    return redirect()
        ->route('admin.contacts.index')
        ->with('success', 'Pesan kontak berhasil dihapus.');
}

}
