<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    // ================= HALAMAN DEPAN (LIST GURU) =================

    // /guru -> daftar guru untuk pengunjung
    public function frontIndex()
    {
        $teachers = Teacher::orderBy('nama')->get();
        return view('guru.index', compact('teachers'));
    }

    // ================= HALAMAN ADMIN =================

    // LIST GURU DI ADMIN
    public function index()
    {
        $teachers = Teacher::orderBy('nama')->paginate(10);
        return view('admin.teachers.index', compact('teachers'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('admin.teachers.create');
    }

    // SIMPAN GURU BARU
    public function store(Request $request)
    {
        $request->validate([
            'nama'                 => 'required|max:255',
            'nip'                  => 'nullable|max:50',
            'jenis_kelamin'        => 'required|in:L,P',
            'pendidikan_terakhir'  => 'nullable|max:100',
            'mata_pelajaran_utama' => 'nullable|max:100',
            'no_hp'                => 'nullable|max:50',
            'alamat'               => 'nullable',
        ]);

        Teacher::create($request->only([
            'nama',
            'nip',
            'jenis_kelamin',
            'pendidikan_terakhir',
            'mata_pelajaran_utama',
            'no_hp',
            'alamat',
        ]));

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('admin.teachers.edit', compact('teacher'));
    }

    // UPDATE DATA GURU
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        $request->validate([
            'nama'                 => 'required|max:255',
            'nip'                  => 'nullable|max:50',
            'jenis_kelamin'        => 'required|in:L,P',
            'pendidikan_terakhir'  => 'nullable|max:100',
            'mata_pelajaran_utama' => 'nullable|max:100',
            'no_hp'                => 'nullable|max:50',
            'alamat'               => 'nullable',
        ]);

        $teacher->update($request->only([
            'nama',
            'nip',
            'jenis_kelamin',
            'pendidikan_terakhir',
            'mata_pelajaran_utama',
            'no_hp',
            'alamat',
        ]));

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    // HAPUS
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}
