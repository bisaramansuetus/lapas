<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminArticleController extends Controller
{
    // 1. Menampilkan Daftar Artikel
    public function index()
    {
        // Ambil semua artikel, urutkan dari yang terbaru
        $articles = Article::orderBy('created_at', 'desc')->get();
        return view('admin.articles.index', compact('articles'));
    }

    // 2. Menampilkan Form Tambah Artikel
    public function create()
    {
        return view('admin.articles.create');
    }

    // 3. Memproses Simpan Artikel Baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'section' => 'required|string',
            'category' => 'required|string|max:100',
            'author_name' => 'required|string|max:100',
            'summary' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            // Simpan gambar ke folder 'articles'
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        Article::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(), // Membuat slug unik
            'section' => $request->section,
            'category' => $request->category,
            'author_name' => $request->author_name,
            'image_url' => $imagePath,
            'summary' => $request->summary,
            'content' => $request->content,
            'status' => 'published', // Sementara kita set langsung published
            'published_at' => now(),
        ]);

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil ditambahkan!');
    }

    // 4. Menampilkan Form Edit Artikel
    public function edit($id)
    {
        $article = Article::findOrFail($id);
        return view('admin.articles.edit', compact('article'));
    }

    // 5. Memproses Perubahan Artikel
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'section' => 'required|string',
            'category' => 'required|string|max:100',
            'author_name' => 'required|string|max:100',
            'summary' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $article = Article::findOrFail($id);
        $imagePath = $article->image_url; // Simpan path gambar lama sebagai default

        // Jika admin mengunggah gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage jika ada
            if ($article->image_url && Storage::disk('public')->exists($article->image_url)) {
                Storage::disk('public')->delete($article->image_url);
            }
            // Simpan gambar baru
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        $article->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(), // Perbarui slug agar sesuai judul baru
            'section' => $request->section,
            'category' => $request->category,
            'author_name' => $request->author_name,
            'image_url' => $imagePath,
            'summary' => $request->summary,
            'content' => $request->content,
        ]);

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    // 6. Menghapus Artikel
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        
        // Hapus gambar dari storage agar tidak menumpuk
        if ($article->image_url && Storage::disk('public')->exists($article->image_url)) {
            Storage::disk('public')->delete($article->image_url);
        }

        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil dihapus permanen!');
    }
}
