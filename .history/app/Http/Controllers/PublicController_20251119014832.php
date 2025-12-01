<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\ContactMessage;
use App\Models\Registration;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // FRONT: daftar guru
    public function guru()
    {
        $teachers = Teacher::orderBy('nama')->get();
        return view('guru.index', compact('teachers'));
    }

    // FRONT: form kontak
    public function kontakForm()
    {
        return view('kontak');
    }

    public function kontakSubmit(Request $request)
    {
        $request->validate([
            'nama'   => 'required|max:255',
            'email'  => 'required|email',
            'subjek' => 'nullable|max:255',
            'pesan'  => 'required',
        ]);

        ContactMessage::create($request->all());

        return back()->with('success', 'Pesan Anda berhasil dikirim.');
    }

    // FRONT: PPDB
    public function ppdbForm()
    {
        return view('ppdb');
    }

    public function ppdbSubmit(Request $request)
    {
        $request->validate([
            'nama'          => 'required|max:255',
            'nisn'          => 'nullable|max:50',
            'jenis_kelamin' => 'required|in:L,P',
            'asal_sekolah'  => 'nullable|max:255',
            'alamat'        => 'nullable',
            'no_hp'         => 'nullable|max:30',
            'nama_ortu'     => 'nullable|max:255',
        ]);

        Registration::create($request->all());

        return back()->with('success', 'Pendaftaran berhasil dikirim.');
    }

    // ADMIN: melihat pesan kontak
    public function adminContacts()
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.contacts.index', compact('messages'));
    }

    // ADMIN: melihat pendaftar
    public function adminRegistrations()
    {
        $registrations = Registration::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.registrations.index', compact('registrations'));
    }
}
