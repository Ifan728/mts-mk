<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NewsController extends Controller
{
    // BERANDA
    public function home()
    {
        $latestNews = News::orderBy('created_at', 'desc')->take(3)->get();

        // statistik sederhana (boleh 0 kalau datanya belum ada)
        $stats = [
            'guru'   => DB::table('teachers')->count(),
            'siswa'  => DB::table('students')->count(),
            'kelas'  => DB::table('classes')->count(),
            'ekskul' => DB::table('extracurriculars')->count(),
        ];

        return view('home', compact('latestNews', 'stats'));
    }

    // LIST BERITA (FRONT)
    public function index()
    {
        $news = News::orderBy('created_at', 'desc')->paginate(6);
        return view('news.index', compact('news'));
    }

    // DETAIL BERITA (FRONT)
    public function show($slug)
    {
        $item = News::where('slug', $slug)->firstOrFail();
        return view('news.show', compact('item'));
    }

    // ====== ADMIN SEDERHANA ======

    // daftar berita di admin
    public function adminIndex()
    {
        $news = News::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    // form tambah
    public function create()
    {
        return view('admin.news.create');
    }

    // simpan berita baru
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|max:255',
            'content' => 'required',
        ]);

        News::create([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    // form edit
    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('admin.news.edit', compact('news'));
    }

    // update berita
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'   => 'required|max:255',
            'content' => 'required',
        ]);

        $news = News::findOrFail($id);
        $news->update([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    // hapus berita
    public function destroy($id)
    {
        $news = News::findOrFail($id);
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
