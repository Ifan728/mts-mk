<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    // FRONT: daftar prestasi
    public function frontIndex()
    {
        $achievements = Achievement::orderBy('tanggal', 'desc')->paginate(10);
        return view('prestasi.index', compact('achievements'));
    }

    // ADMIN: list
    public function index()
    {
        $achievements = Achievement::orderBy('tanggal', 'desc')->paginate(10);
        return view('admin.achievements.index', compact('achievements'));
    }

    public function create()
    {
        return view('admin.achievements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'        => 'required|max:255',
            'tingkat'      => 'nullable|max:50',
            'penyelenggara'=> 'nullable|max:100',
            'tanggal'      => 'nullable|date',
            'deskripsi'    => 'nullable',
        ]);

        Achievement::create($request->all());

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $achievement = Achievement::findOrFail($id);
        return view('admin.achievements.edit', compact('achievement'));
    }

    public function update(Request $request, $id)
    {
        $achievement = Achievement::findOrFail($id);

        $request->validate([
            'judul'        => 'required|max:255',
            'tingkat'      => 'nullable|max:50',
            'penyelenggara'=> 'nullable|max:100',
            'tanggal'      => 'nullable|date',
            'deskripsi'    => 'nullable',
        ]);

        $achievement->update($request->all());

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Prestasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $achievement = Achievement::findOrFail($id);
        $achievement->delete();

        return redirect()->route('admin.achievements.index')
            ->with('success', 'Prestasi berhasil dihapus.');
    }
}
