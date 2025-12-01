<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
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
            'nama'                  => 'required|max:255',
            'nip'                   => 'nullable|max:50',
            'jenis_kelamin'         => 'required|in:L,P',
            'pendidikan_terakhir'   => 'nullable|max:100',
            'mata_pelajaran_utama'  => 'nullable|max:100',
            'no_hp'                 => 'nullable|max:30',
            'alamat'                => 'nullable',
        ]);

        Teacher::create([
            'nama'                  => $request->nama,
            'nip'                   => $request->nip,
            'jenis_kelamin'         => $request->jenis_kelamin,
            'pendidikan_terakhir'   => $request->pendidikan_terakhir,
            'mata_pelajaran_utama'  => $request->mata_pelajaran_utama,
            'no_hp'                 => $request->no_hp,
            'alamat'                => $request->alamat,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        return view('admin.teachers.edit', compact('teacher'));
    }

    // UPDATE GURU
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'                  => 'required|max:255',
            'nip'                   => 'nullable|max:50',
            'jenis_kelamin'         => 'required|in:L,P',
            'pendidikan_terakhir'   => 'nullable|max:100',
            'mata_pelajaran_utama'  => 'nullable|max:100',
            'no_hp'                 => 'nullable|max:30',
            'alamat'                => 'nullable',
        ]);

        $teacher = Teacher::findOrFail($id);
        $teacher->update([
            'nama'                  => $request->nama,
            'nip'                   => $request->nip,
            'jenis_kelamin'         => $request->jenis_kelamin,
            'pendidikan_terakhir'   => $request->pendidikan_terakhir,
            'mata_pelajaran_utama'  => $request->mata_pelajaran_utama,
            'no_hp'                 => $request->no_hp,
            'alamat'                => $request->alamat,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    // HAPUS GURU
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}
