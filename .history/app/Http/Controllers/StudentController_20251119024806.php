<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // LIST SISWA DI ADMIN
    public function index()
    {
        $students = Student::orderBy('nama')->paginate(10);

        return view('admin.students.index', compact('students'));
    }

    // FORM TAMBAH
    public function create()
    {
        // tidak perlu kirim data kelas lagi, karena kelas ditulis manual
        return view('admin.students.create');
    }

    // SIMPAN
    public function store(Request $request)
    {
        $request->validate([
            'nis'           => 'required|max:50|unique:students,nis',
            'nama'          => 'required|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas'         => 'nullable|max:50',
            'tanggal_lahir' => 'nullable|date',
            'tahun_masuk'   => 'nullable|integer|min:1901|max:2155',
            'alamat'        => 'nullable',
            'nama_ortu'     => 'nullable|max:255',
            'no_hp_ortu'    => 'nullable|max:50',
        ]);

        Student::create($request->only([
            'nis',
            'nama',
            'jenis_kelamin',
            'kelas',
            'tanggal_lahir',
            'tahun_masuk',
            'alamat',
            'nama_ortu',
            'no_hp_ortu',
        ]));

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.students.edit', compact('student'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'nis'           => 'required|max:50|unique:students,nis,' . $student->id,
            'nama'          => 'required|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas'         => 'nullable|max:50',
            'tanggal_lahir' => 'nullable|date',
            'tahun_masuk'   => 'nullable|integer|min:1901|max:2155',
            'alamat'        => 'nullable',
            'nama_ortu'     => 'nullable|max:255',
            'no_hp_ortu'    => 'nullable|max:50',
        ]);

        $student->update($request->only([
            'nis',
            'nama',
            'jenis_kelamin',
            'kelas',
            'tanggal_lahir',
            'tahun_masuk',
            'alamat',
            'nama_ortu',
            'no_hp_ortu',
        ]));

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    // HAPUS
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
