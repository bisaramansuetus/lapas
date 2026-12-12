<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\SiteSetting;

class BookController extends Controller
{
    // Menampilkan semua daftar buku (Katalog)
    public function index()
    {
        $books = Book::whereIn('status', ['tersedia', 'segera_hadir', 'habis'])
                     ->orderBy('created_at', 'desc')
                     ->get();
        
        $settings = SiteSetting::first(); // Untuk Navbar
        return view('books', compact('books', 'settings'));
    }

    // Menampilkan detail satu buku
    public function show($slug)
    {
        $book = Book::where('slug', $slug)->firstOrFail();
        $settings = SiteSetting::first();
        
        return view('book-detail', compact('book', 'settings'));
    }
}
