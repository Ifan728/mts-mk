<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // LIST SISWA DI ADMIN
    public function index()
    {
        $students = Student::with('classroom')
            ->orderBy('nama')
            ->paginate(10);

        return view('admin.students.index', compact('students'));
    }

    // FORM TAMBAH
    public function create()
    {
        $classes = Classroom::orderBy('nama_kelas')->get();
        return view('admin.students.create', compact('classes'));
    }

    // SIMPAN
    public function store(Request $request)
    {
        $request->validate([
            'nis'           => 'required|max:50|unique:students,nis',
            'nama'          => 'required|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'kelas_id'      => 'nullable|exists:classes,id',
            // tahun_masuk wajib angka 4 digit antara 1901–2155
            'tahun_masuk'   => 'nullable|integer|min:1901|max:2155',
        ]);

        Student::create($request->all());

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classes = Classroom::orderBy('nama_kelas')->get();
        return view('admin.students.edit', compact('student', 'classes'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'nis'           => 'required|max:50|unique:students,nis,' . $student->id,
            'nama'          => 'required|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'kelas_id'      => 'nullable|exists:classes,id',
            'tahun_masuk'   => 'nullable|integer|min:1901|max:2155',
        ]);

        $student->update($request->all());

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
