<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Book;
use App\Models\Consultation;
use App\Models\Submission;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalArticles = Article::count();
        $totalNews = Article::where('section', 'berita')->count();
        $totalBooks = Book::count();
        $totalConsultations = Consultation::count();
        $pendingSubmissions = Submission::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalArticles', 'totalNews', 'totalBooks', 'totalConsultations', 'pendingSubmissions'
        ));
    }
}
