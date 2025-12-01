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
     * FORM PPDB (GET)
     */
    public function ppdbForm()
    {
        return view('ppdb');
    }

    /**
     * SIMPAN FORM PPDB (POST)
     */
    public function ppdbSubmit(Request $request)
    {
        $request->validate([
            'nama'           => 'required|string|max:255',
            'nisn'           => 'nullable|string|max:50',
            'jenis_kelamin'  => 'required|in:L,P',
            'asal_sekolah'   => 'nullable|string|max:255',
            'alamat'         => 'nullable|string',
            'no_hp'          => 'nullable|string|max:30',
            'nama_ortu'      => 'nullable|string|max:255',
        ]);

        Registration::create([
            'nama'          => $request->nama,
            'nisn'          => $request->nisn,
            'jenis_kelamin' => $request->jenis_kelamin,
            'asal_sekolah'  => $request->asal_sekolah,
            'alamat'        => $request->alamat,
            'no_hp'         => $request->no_hp,
            'nama_ortu'     => $request->nama_ortu,
            'status'        => 'baru', // default
        ]);

        return redirect()->route('ppdb')
            ->with('success', 'Pendaftaran berhasil dikirim. Silakan menunggu konfirmasi dari panitia.');
    }

    /**
     * ADMIN: DATA PENDAFTAR PPDB
     */
    public function adminRegistrations()
    {
        $registrations = Registration::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.registrations.index', compact('registrations'));
    }

    /**
     * FORM KONTAK (GET)
     */
    public function contactForm()
    {
        return view('kontak');
    }

    /**
     * SIMPAN PESAN KONTAK (POST)
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subjek'=> 'nullable|string|max:255',
            'pesan' => 'required|string',
        ]);

        ContactMessage::create([
            'nama'   => $request->nama,
            'email'  => $request->email,
            'subjek' => $request->subjek,
            'pesan'  => $request->pesan,
            'is_read'=> false,
        ]);

        return redirect()->route('kontak')
            ->with('success', 'Pesan berhasil dikirim. Terima kasih telah menghubungi kami.');
    }

    /**
     * ADMIN: PESAN KONTAK
     */
    public function adminContacts()
    {
        $contacts = ContactMessage::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.contacts.index', compact('contacts'));
    }
}
