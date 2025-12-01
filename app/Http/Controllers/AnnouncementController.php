<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    // ================= HALAMAN DEPAN =================

    // /pengumuman -> list pengumuman aktif untuk user
    public function frontIndex()
    {
        $announcements = Announcement::where('is_active', true)
            ->orderBy('start_date', 'desc')
            ->paginate(10);

        return view('pengumuman.index', compact('announcements'));
    }

    // ================== HALAMAN ADMIN ==================

    // ADMIN: list
    public function index()
    {
        $announcements = Announcement::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.announcements.index', compact('announcements'));
    }

    // ADMIN: form tambah
    public function create()
    {
        return view('admin.announcements.create');
    }

    // ADMIN: simpan pengumuman
    public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required|max:255',
            'isi'        => 'required',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'is_active'  => 'nullable',
        ]);

        Announcement::create([
            'judul'      => $request->judul,
            'isi'        => $request->isi,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'is_active'  => $request->has('is_active'),
        ]);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    // ADMIN: form edit
    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        return view('admin.announcements.edit', compact('announcement'));
    }

    // ADMIN: update
    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);

        $request->validate([
            'judul'      => 'required|max:255',
            'isi'        => 'required',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'is_active'  => 'nullable',
        ]);

        $announcement->update([
            'judul'      => $request->judul,
            'isi'        => $request->isi,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'is_active'  => $request->has('is_active'),
        ]);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    // ADMIN: hapus
    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
