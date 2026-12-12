@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="border-b border-stone-200 bg-[#FBF9F5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-stretch">
                
                <!-- Kolom Teks -->
                <div class="lg:col-span-6 flex flex-col justify-center">
                    
                    <!-- Logo Hero (Gabungan Gambar) -->
                    <div class="inline-flex items-center shrink-0 gap-3 mb-5">
                        <img src="{{ asset('sketsa-penjara.png') }}" alt="Sketsa penjara" class="h-14 sm:h-16 w-auto object-contain mix-blend-multiply">
                        <span class="font-serif font-medium tracking-tight text-stone-900 whitespace-nowrap text-3xl sm:text-4xl">
                            {{ $settings->site_name ?? 'LapAs' }}
                        </span>
                        <img src="{{ asset('sketsa-berdoa.png') }}" alt="Sketsa berdoa" class="h-14 sm:h-16 w-auto object-contain mix-blend-multiply">
                    </div>

                    <p class="text-xs uppercase tracking-[0.2em] text-[#78350F] font-medium mb-5">
                        {{ $settings->tagline }}
                    </p>
                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-[2.85rem] font-medium text-stone-900 leading-[1.15] mb-6 max-w-2xl">
                        {{ $settings->hero_headline }}
                    </h1>
                    <p class="text-base sm:text-lg text-stone-600 leading-relaxed max-w-xl mb-8">
                        {{ $settings->hero_subheadline }}
                    </p>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('category.show', 'artikel-opini') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors whitespace-nowrap">
                            Mulai Membaca &rarr;
                        </a>
                        <a href="{{ route('books.public.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-stone-300 text-stone-800 text-sm font-medium hover:border-[#14532D] hover:text-[#14532D] transition-colors whitespace-nowrap">
                            Jelajahi Buku
                        </a>
                    </div>
                </div>

                <!-- Kolom Gambar -->
                <div class="lg:col-span-6">
                    <div class="h-full min-h-[280px] sm:min-h-[380px] bg-stone-100 border border-stone-200 overflow-hidden">
                        <img src="{{ $settings->hero_image_url ? asset('storage/' . $settings->hero_image_url) : 'https://via.placeholder.com/800x600?text=Gambar+Belum+Diatur' }}" 
                             alt="Ruang Literasi LapAs" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita dan Artikel Pilihan -->
    <section id="pilihan-editorial" class="py-16 lg:py-20 border-b border-stone-200 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-10 border-b border-stone-200">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-stone-500 mb-2">Pilihan Redaksi</p>
                    <h2 class="font-serif text-3xl text-stone-900 font-medium">Berita & Artikel Pilihan</h2>
                </div>
                <div class="flex items-center gap-6 text-sm">
                    <a href="{{ route('category.show', 'berita') }}" class="text-[#14532D] font-medium hover:underline underline-offset-4 whitespace-nowrap">Semua Berita &rarr;</a>
                    <a href="{{ route('category.show', 'artikel-opini') }}" class="text-[#14532D] font-medium hover:underline underline-offset-4 whitespace-nowrap">Artikel & Opini &rarr;</a>
                </div>
            </div>

            @if($leadArticle)
                <!-- Lead Article -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-10 bg-white border border-stone-200">
                    <a href="{{ route('article.show', $leadArticle->slug) }}" class="lg:col-span-7 block overflow-hidden group">
                        <div class="aspect-[16/10] lg:h-full bg-stone-100">
                            @if($leadArticle->image_url)
                                <img src="{{ asset('storage/' . $leadArticle->image_url) }}" alt="{{ $leadArticle->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @endif
                        </div>
                    </a>
                    <div class="lg:col-span-5 p-6 sm:p-8 lg:p-10 flex flex-col justify-center">
                        <div class="flex items-center gap-2 text-xs text-stone-500 mb-3">
                            <span class="font-medium text-[#14532D]">{{ $leadArticle->category }}</span>
                            <span aria-hidden="true">·</span>
                            <span>{{ \Carbon\Carbon::parse($leadArticle->published_at)->translatedFormat('d F Y') }}</span>
                        </div>
                        <h3 class="font-serif text-2xl sm:text-3xl text-stone-900 font-medium leading-snug mb-4">
                            <a href="{{ route('article.show', $leadArticle->slug) }}" class="hover:text-[#14532D] transition-colors">
                                {{ $leadArticle->title }}
                            </a>
                        </h3>
                        <p class="text-sm sm:text-base text-stone-600 leading-relaxed mb-6 line-clamp-3">
                            {{ $leadArticle->summary }}
                        </p>
                        <div class="pt-5 border-t border-stone-100 flex items-center justify-between text-xs mt-auto">
                            <span class="text-stone-600">{{ $leadArticle->author_name }}</span>
                            <a href="{{ route('article.show', $leadArticle->slug) }}" class="font-medium text-[#14532D] hover:underline underline-offset-4">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Secondary Articles -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($secondaryArticles as $art)
                    <a href="{{ route('article.show', $art->slug) }}" class="group block bg-white border border-stone-200 hover:border-stone-400 transition-colors">
                        <div class="aspect-[16/10] bg-stone-100 overflow-hidden">
                            @if($art->image_url)
                                <img src="{{ asset('storage/' . $art->image_url) }}" alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-2 text-xs text-stone-500 mb-3">
                                <span class="font-medium text-[#14532D]">{{ $art->category }}</span>
                            </div>
                            <h3 class="font-serif text-xl text-stone-900 leading-snug mb-2 group-hover:text-[#14532D]">{{ $art->title }}</h3>
                            <p class="text-sm text-stone-600 line-clamp-2 mb-4">{{ $art->summary }}</p>
                            <p class="text-xs text-stone-500">{{ $art->author_name }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Ruang Ekspresi -->
    <section class="py-16 lg:py-20 bg-[#F4EFE6] border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-10 border-b border-stone-300">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-stone-600 mb-2">Galeri Sastra & Rupa</p>
                    <h2 class="font-serif text-3xl text-stone-900 font-medium">Ruang Ekspresi</h2>
                </div>
                <div class="flex flex-wrap items-center gap-5 text-sm">
                    <a href="{{ route('category.show', 'puisi') }}" class="text-stone-800 hover:text-[#14532D] font-medium underline underline-offset-4">Puisi</a>
                    <a href="{{ route('category.show', 'seni-lukis') }}" class="text-stone-800 hover:text-[#14532D] font-medium underline underline-offset-4">Seni Lukis</a>
                    <a href="{{ route('submission.create') }}" class="px-4 py-2 bg-[#14532D] text-white text-xs font-medium hover:bg-[#0F3D21] transition-colors whitespace-nowrap">Kirim Karya</a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <!-- Visual Art Showcase (Seni Lukis) -->
                <div class="lg:col-span-7 space-y-6">
                    @foreach($paintings as $art)
                        <a href="{{ route('article.show', $art->slug) }}" class="group block bg-white p-5 sm:p-6 border border-stone-200 hover:border-stone-400 transition-colors">
                            <div class="bg-stone-100 p-3 sm:p-5 mb-5 aspect-[16/10]">
                                @if($art->image_url)
                                    <img src="{{ asset('storage/' . $art->image_url) }}" alt="{{ $art->title }}" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                                @endif
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2">
                                <div>
                                    <h3 class="font-serif text-xl text-stone-900 group-hover:text-[#14532D] transition-colors">{{ $art->title }}</h3>
                                    <p class="text-xs text-stone-500 mt-1">{{ $art->author_name }}</p>
                                </div>
                                <span class="text-xs font-medium text-[#14532D] whitespace-nowrap">Lihat Galeri &rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Poetic Typography Showcase (Puisi) -->
                <div class="lg:col-span-5 space-y-6">
                    @foreach($poems as $poem)
                        <div class="bg-white border border-stone-200 p-8 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between text-xs text-stone-500 mb-4">
                                    <span class="inline-flex items-center gap-1.5 text-[#78350F] font-medium">Puisi · {{ $poem->category }}</span>
                                    <span>{{ \Carbon\Carbon::parse($poem->published_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="font-serif text-2xl text-stone-900 mb-4">
                                    <a href="{{ route('article.show', $poem->slug) }}" class="hover:text-[#14532D] transition-colors">{{ $poem->title }}</a>
                                </h3>
                                <blockquote class="font-serif italic text-stone-700 leading-loose whitespace-pre-line text-sm sm:text-base border-t border-b border-stone-100 py-5 mb-5 line-clamp-4">
                                    {{ explode("\n\n", $poem->content)[0] }}
                                </blockquote>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-stone-600">{{ $poem->author_name }}</span>
                                <a href="{{ route('article.show', $poem->slug) }}" class="font-medium text-[#14532D] hover:underline underline-offset-4">Baca Utuh &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Rubrik Rohani & Motivasi -->
    <section class="py-16 lg:py-20 bg-[#FBF9F5] border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Rohani -->
                <div>
                    <div class="flex items-end justify-between pb-4 mb-8 border-b border-stone-200">
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-stone-500 mb-1">Pencerahan Jiwa</p>
                            <h2 class="font-serif text-2xl sm:text-3xl text-stone-900 font-medium">Rubrik Rohani</h2>
                        </div>
                        <a href="{{ route('category.show', 'rohani') }}" class="text-sm font-medium text-[#14532D] hover:underline underline-offset-4 whitespace-nowrap">Lihat Semua &rarr;</a>
                    </div>
                    <div class="space-y-6">
                        @foreach($rohaniList as $item)
                            <article class="bg-white border border-stone-200 p-6 sm:p-7 hover:border-stone-300 transition-colors">
                                <div class="flex items-center gap-2 text-xs text-stone-500 mb-2">
                                    <span class="text-[#14532D] font-medium">{{ $item->category }}</span>
                                    <span aria-hidden="true">·</span>
                                    <span>{{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="font-serif text-xl text-stone-900 mb-3">
                                    <a href="{{ route('article.show', $item->slug) }}" class="hover:text-[#14532D] transition-colors">{{ $item->title }}</a>
                                </h3>
                                <p class="text-sm text-stone-600 leading-relaxed mb-4 line-clamp-2">{{ $item->summary }}</p>
                                <a href="{{ route('article.show', $item->slug) }}" class="text-xs font-medium text-[#14532D] hover:underline underline-offset-4">Renungkan Selengkapnya &rarr;</a>
                            </article>
                        @endforeach
                    </div>
                </div>
                <!-- Motivasi -->
                <div>
                    <div class="flex items-end justify-between pb-4 mb-8 border-b border-stone-200">
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-stone-500 mb-1">Langkah & Ketekunan</p>
                            <h2 class="font-serif text-2xl sm:text-3xl text-stone-900 font-medium">Motivasi</h2>
                        </div>
                        <a href="{{ route('category.show', 'motivasi') }}" class="text-sm font-medium text-[#14532D] hover:underline underline-offset-4 whitespace-nowrap">Lihat Semua &rarr;</a>
                    </div>
                    <div class="space-y-6">
                        @foreach($motivasiList as $item)
                            <article class="bg-white border border-stone-200 p-6 sm:p-7 hover:border-stone-300 transition-colors">
                                <div class="flex items-center gap-2 text-xs text-stone-500 mb-2">
                                    <span class="text-[#78350F] font-medium">{{ $item->category }}</span>
                                    <span aria-hidden="true">·</span>
                                    <span>{{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="font-serif text-xl text-stone-900 mb-3">
                                    <a href="{{ route('article.show', $item->slug) }}" class="hover:text-[#14532D] transition-colors">{{ $item->title }}</a>
                                </h3>
                                <p class="text-sm text-stone-600 leading-relaxed mb-4 line-clamp-2">{{ $item->summary }}</p>
                                <a href="{{ route('article.show', $item->slug) }}" class="text-xs font-medium text-[#14532D] hover:underline underline-offset-4">Baca Selengkapnya &rarr;</a>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Konsultasi Hukum Banner -->
    <section class="py-14 bg-[#172554] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.2em] text-stone-300 mb-3">
                    <span>Edukasi & Literasi Yuridis</span>
                </div>
                <h2 class="font-serif text-2xl sm:text-3xl font-medium text-white mb-3">Ruang Edukasi dan Konsultasi Hukum LapAs</h2>
                <p class="text-sm sm:text-base text-stone-200 leading-relaxed">LapAs menyediakan ruang edukasi hukum umum untuk membantu masyarakat memahami hak, kewajiban, dan langkah penyelesaian masalah secara tenang dan terarah.</p>
            </div>
            <div class="shrink-0">
                <a href="{{ route('consultation.index') }}" class="inline-flex items-center gap-2 px-6 py-3.5 bg-white text-[#172554] text-sm font-medium hover:bg-stone-100 transition-colors whitespace-nowrap">Pelajari Layanan &rarr;</a>
            </div>
        </div>
    </section>

    <!-- Buku Pilihan LapAs -->
    @if($featuredBook)
    <section class="py-16 lg:py-20 bg-white border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-10 border-b border-stone-200">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-stone-500 mb-2">Pustaka Penulis</p>
                    <h2 class="font-serif text-3xl text-stone-900 font-medium">Buku Pilihan LapAs</h2>
                </div>
                <a href="{{ route('books.public.index') }}" class="text-sm font-medium text-[#14532D] hover:underline underline-offset-4 whitespace-nowrap">Lihat Katalog Buku &rarr;</a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-[#FBF9F5] border border-stone-200 p-6 sm:p-10">
                <div class="lg:col-span-4 max-w-xs mx-auto w-full">
                    <div class="aspect-[3/4] border border-stone-200 bg-stone-100">
                        @if($featuredBook->cover_url)
                            <img src="{{ asset('storage/' . $featuredBook->cover_url) }}" alt="{{ $featuredBook->title }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                </div>
                <div class="lg:col-span-8 space-y-5">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-stone-600">
                        <span class="font-medium text-[#14532D]">Status: {{ strtoupper(str_replace('_', ' ', $featuredBook->status)) }}</span>
                    </div>
                    <h3 class="font-serif text-3xl text-stone-900 font-medium">{{ $featuredBook->title }}</h3>
                    <p class="text-sm text-stone-600">Oleh <span class="font-medium text-stone-800">{{ $featuredBook->author_name }}</span></p>
                    <p class="text-base text-stone-700 leading-relaxed whitespace-pre-line max-w-2xl line-clamp-3">{{ $featuredBook->synopsis }}</p>
                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        <a href="{{ route('books.public.show', $featuredBook->slug) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors">Lihat Buku &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Salam Kenal -->
    <section class="py-16 lg:py-20 bg-[#FBF9F5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-10 border-b border-stone-200">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-stone-500 mb-2">Jejaring Penulis & Pembaca</p>
                    <h2 class="font-serif text-3xl text-stone-900 font-medium">Salam Kenal</h2>
                </div>
                <div class="flex items-center gap-5 text-sm">
                    <a href="#" class="text-[#14532D] font-medium hover:underline underline-offset-4">Semua Profil &rarr;</a>
                    <a href="{{ route('submission.create') }}" class="inline-flex items-center gap-1.5 text-stone-800 hover:text-[#14532D] font-medium">Perkenalkan Diri</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($contributors as $person)
                    <div class="bg-white border border-stone-200 p-7 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-4 mb-5">
                                <div class="w-14 h-14 overflow-hidden bg-stone-100 border border-stone-200 shrink-0">
                                    @if($person->avatar_url)
                                        <img src="{{ asset('storage/' . $person->avatar_url) }}" alt="{{ $person->name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-serif text-lg text-stone-900 truncate">{{ $person->name }}</h3>
                                    <p class="text-xs text-stone-500 truncate">{{ $person->role }} · {{ $person->city }}</p>
                                </div>
                            </div>
                            <p class="text-sm text-stone-600 leading-relaxed mb-4 line-clamp-3">{{ $person->bio }}</p>
                        </div>
                        @if($person->quote)
                            <p class="text-xs font-serif italic text-stone-500 pt-4 border-t border-stone-100">&ldquo;{{ $person->quote }}&rdquo;</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection