<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminBookController extends Controller
{
    public function index()
    {
        $books = Book::orderBy('created_at', 'desc')->get();
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author_name' => 'required|string|max:100',
            'synopsis' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:segera_hadir,tersedia,habis',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('books', 'public');
        }

        Book::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'author_name' => $request->author_name,
            'author_bio' => $request->author_bio,
            'cover_url' => $coverPath,
            'synopsis' => $request->synopsis,
            'launch_date' => $request->launch_date,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => $request->status,
            'order_link' => $request->order_link,
            'featured' => $request->has('featured') ? true : false,
        ]);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author_name' => 'required|string|max:100',
            'synopsis' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:segera_hadir,tersedia,habis',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $book = Book::findOrFail($id);
        $coverPath = $book->cover_url;

        if ($request->hasFile('cover')) {
            if ($book->cover_url && Storage::disk('public')->exists($book->cover_url)) {
                Storage::disk('public')->delete($book->cover_url);
            }
            $coverPath = $request->file('cover')->store('books', 'public');
        }

        $book->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'author_name' => $request->author_name,
            'author_bio' => $request->author_bio,
            'cover_url' => $coverPath,
            'synopsis' => $request->synopsis,
            'launch_date' => $request->launch_date,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => $request->status,
            'order_link' => $request->order_link,
            'featured' => $request->has('featured') ? true : false,
        ]);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        
        if ($book->cover_url && Storage::disk('public')->exists($book->cover_url)) {
            Storage::disk('public')->delete($book->cover_url);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus permanen!');
    }
}
