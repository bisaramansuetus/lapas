<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Book;

class SearchController extends Controller
{
    public function index()
    {
        // Ambil data yang dibutuhkan saja untuk menghemat memori
        $articles = Article::where('status', 'published')
            ->select('id', 'title', 'slug', 'section', 'category', 'author_name', 'summary')
            ->get();

        $books = Book::select('id', 'title', 'slug', 'author_name', 'synopsis')
            ->get();

        return response()->json([
            'articles' => $articles,
            'books' => $books
        ]);
    }
}
