<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Models\Article;
use App\Models\Book;
use App\Models\Contributor;

class HomeController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        
        // Ambil semua artikel published
        $articles = Article::where('status', 'published')->orderBy('published_at', 'desc')->get();

        // Pisahkan berdasarkan section
        $newsAndOpinions = $articles->whereIn('section', ['berita', 'artikel-opini'])->values();
        $leadArticle = $newsAndOpinions->first();
        $secondaryArticles = $newsAndOpinions->slice(1, 3);

        $poems = $articles->where('section', 'puisi')->take(2);
        $paintings = $articles->where('section', 'seni-lukis')->take(2);
        $rohaniList = $articles->where('section', 'rohani')->take(2);
        $motivasiList = $articles->where('section', 'motivasi')->take(2);

        $featuredBook = Book::where('featured', true)->first() ?? Book::first();
        $contributors = Contributor::where('status', 'published')->take(3)->get();

        return view('home', compact(
            'settings', 'leadArticle', 'secondaryArticles', 
            'poems', 'paintings', 'rohaniList', 'motivasiList', 
            'featuredBook', 'contributors'
        ));
    }

    public function show($slug)
    {
        // Ambil artikel berdasarkan slug
        $article = Article::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $settings = SiteSetting::first();

        // Ambil 3 artikel terkait dari kategori yang sama (kecuali artikel ini)
        $related = Article::where('status', 'published')
            ->where('section', $article->section)
            ->where('id', '!=', $article->id)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('article-detail', compact('article', 'settings', 'related'));
    }

    // Fungsi untuk menampilkan halaman berdasarkan kategori
    public function category($section)
    {
        $settings = SiteSetting::first();
        
        $articles = Article::where('status', 'published')
                           ->where('section', $section)
                           ->orderBy('published_at', 'desc')
                           ->get();

        // Konfigurasi Teks untuk masing-masing rubrik
        $configs = [
            'rohani' => [
                'kicker' => 'Publikasi · Pencerahan Batin',
                'title' => 'Rubrik Rohani',
                'subtitle' => 'Renungan, refleksi iman, nilai kehidupan, dan pemikiran spiritual yang mengajak kita melepaskan amarah dan memanggil Allah dalam setiap langkah.',
                'default_categories' => ['Semua', 'Renungan', 'Refleksi Iman', 'Nilai Kehidupan', 'Pemikiran Spiritual']
            ],
            'motivasi' => [
                'kicker' => 'Publikasi · Keteguhan Langkah',
                'title' => 'Motivasi',
                'subtitle' => 'Motivasi kehidupan, pengembangan diri, ketekunan, harapan, dan refleksi perjalanan hidup yang hangat dan membumi.',
                'default_categories' => ['Semua', 'Motivasi Kehidupan', 'Pengembangan Diri', 'Ketekunan', 'Harapan', 'Perjalanan Hidup']
            ]
        ];

        // Fallback jika yang diakses adalah kategori lain (seperti berita/puisi)
        $cfg = $configs[$section] ?? [
            'kicker' => 'Kategori Publikasi',
            'title' => ucwords(str_replace('-', ' ', $section)),
            'subtitle' => '',
            'default_categories' => ['Semua']
        ];

        // Ambil kategori unik dari artikel yang ada di database
        $dbCategories = $articles->pluck('category')->unique()->filter()->toArray();
        // Gabungkan kategori bawaan dengan kategori dari database
        $categories = array_unique(array_merge($cfg['default_categories'], $dbCategories));

        return view('category', compact('settings', 'articles', 'section', 'cfg', 'categories'));
    }

    // Fungsi untuk menampilkan halaman Tentang LapAs
    public function about()
    {
        $settings = SiteSetting::first();
        return view('about', compact('settings'));
    }

    // Fungsi khusus untuk halaman Galeri Seni Lukis
    public function seniLukis()
    {
        $settings = SiteSetting::first();
        
        $artworks = Article::where('status', 'published')
                           ->where('section', 'seni-lukis')
                           ->orderBy('published_at', 'desc')
                           ->get();

        return view('seni-lukis', compact('settings', 'artworks'));
    }

    // Fungsi untuk halaman Salam Kenal (Kontributor)
    public function salamKenal()
    {
        $settings = SiteSetting::first();
        
        // Ambil semua kontributor yang statusnya published
        $contributors = Contributor::where('status', 'published')
                                   ->orderBy('created_at', 'desc')
                                   ->get();

        return view('salam-kenal', compact('settings', 'contributors'));
    }

    // Fungsi untuk halaman Puisi
    public function puisi()
    {
        $settings = SiteSetting::first();
        
        $poems = Article::where('status', 'published')
                        ->where('section', 'puisi')
                        ->orderBy('published_at', 'desc')
                        ->get();

        return view('puisi', compact('settings', 'poems'));
    }
}
