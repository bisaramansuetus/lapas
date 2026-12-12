@extends('layouts.app')

@section('content')
    @php
        // Mapping nama kategori dan link kembalinya
        $sectionRoutes = [
            'berita' => ['label' => 'Berita', 'route' => route('category.show', 'berita')],
            'artikel-opini' => ['label' => 'Artikel & Opini', 'route' => route('category.show', 'artikel-opini')],
            'rohani' => ['label' => 'Rubrik Rohani', 'route' => route('category.show', 'rohani')],
            'motivasi' => ['label' => 'Motivasi', 'route' => route('category.show', 'motivasi')],
            'puisi' => ['label' => 'Puisi', 'route' => route('category.show', 'puisi')],
            'seni-lukis' => ['label' => 'Seni Lukis', 'route' => route('category.show', 'seni-lukis')],
        ];
        $sectionInfo = $sectionRoutes[$article->section] ?? ['label' => 'Beranda', 'route' => '/'];
        $isPoem = $article->section === 'puisi';
        
        // Memisahkan konten berdasarkan baris kosong (paragraf)
        $paragraphs = preg_split('/\n\s*\n/', trim($article->content));
    @endphp

    <article class="py-12 lg:py-16 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Tombol Kembali -->
            <a href="{{ $sectionInfo['route'] }}" class="inline-flex items-center gap-2 text-xs uppercase tracking-widest text-stone-500 hover:text-[#14532D] mb-8 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke {{ $sectionInfo['label'] }}
            </a>

            <!-- Header Artikel -->
            <header class="mb-10">
                <div class="flex flex-wrap items-center gap-2 text-xs text-stone-500 mb-4">
                    <span class="font-medium text-[#14532D]">{{ $sectionInfo['label'] }}</span>
                    <span aria-hidden="true">·</span>
                    <span>{{ $article->category }}</span>
                    <span aria-hidden="true">·</span>
                    <span>{{ \Carbon\Carbon::parse($article->published_at)->translatedFormat('d F Y') }}</span>
                </div>

                <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl text-stone-900 font-medium leading-[1.18] mb-5">
                    {{ $article->title }}
                </h1>

                <p class="text-lg text-stone-600 leading-relaxed mb-6">{{ $article->summary }}</p>

                <div class="pt-4 border-t border-stone-200 flex items-center justify-between text-sm text-stone-700">
                    <span>Ditulis oleh <strong class="font-medium text-stone-900">{{ $article->author_name }}</strong></span>
                </div>
            </header>

            <!-- Gambar Utama -->
            @if($article->image_url)
                <figure class="mb-10">
                    <div class="aspect-[16/10] border border-stone-200 bg-stone-100 overflow-hidden">
                        <img src="{{ asset('storage/' . $article->image_url) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                    </div>
                    <figcaption class="text-xs font-serif italic text-stone-500 mt-2.5">
                        Ilustrasi editorial — {{ $article->title }}
                        @if($article->medium)
                            ({{ $article->medium }})
                        @endif
                    </figcaption>
                </figure>
            @endif

            <!-- Isi Konten -->
            <div class="bg-white border border-stone-200 p-6 sm:p-10 lg:p-12 mb-16">
                <div class="max-w-2xl mx-auto">
                    
                    @if($isPoem)
                        <!-- Format Khusus Puisi -->
                        <div class="font-serif text-lg sm:text-xl text-stone-800 leading-loose whitespace-pre-line italic py-4">
                            {{ $article->content }}
                        </div>
                    @else
                        <!-- Format Artikel Biasa dengan Dropcap di Paragraf Pertama -->
                        <div class="space-y-6 text-base sm:text-[17px] text-stone-800 leading-[1.85]">
                            @foreach($paragraphs as $index => $para)
                                <p class="{{ $index === 0 ? 'first-letter:float-left first-letter:text-6xl first-letter:pr-3 first-letter:font-serif first-letter:font-bold first-letter:leading-none first-letter:text-[#14532D]' : '' }}">
                                    {{ $para }}
                                </p>
                            @endforeach
                        </div>
                    @endif

                    <!-- Share Buttons -->
                    <div class="mt-10 pt-6 border-t border-stone-100 flex items-center gap-4">
                        <span class="text-sm font-medium text-stone-700">Bagikan:</span>
                        <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . url()->current()) }}" target="_blank" class="text-sm text-stone-500 hover:text-[#14532D] underline underline-offset-4">WhatsApp</a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ url()->current() }}" target="_blank" class="text-sm text-stone-500 hover:text-[#14532D] underline underline-offset-4">Twitter</a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank" class="text-sm text-stone-500 hover:text-[#14532D] underline underline-offset-4">Facebook</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bacaan Terkait (Related Articles) -->
        @if($related->count() > 0)
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-t border-stone-200 pt-12">
                <h2 class="font-serif text-2xl text-stone-900 mb-8">Bacaan Terkait</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($related as $item)
                        <a href="{{ route('article.show', $item->slug) }}" class="group block bg-[#FBF9F5] border border-stone-200 hover:border-[#14532D] transition-colors">
                            <div class="aspect-[16/10] bg-stone-100 overflow-hidden">
                                @if($item->image_url)
                                    <img src="{{ asset('storage/' . $item->image_url) }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Tanpa Gambar</div>
                                @endif
                            </div>
                            <div class="p-6">
                                <div class="text-xs font-medium text-[#14532D] mb-2 uppercase">{{ $item->category }}</div>
                                <h3 class="font-serif text-xl text-stone-900 leading-snug mb-2 group-hover:text-[#14532D]">{{ $item->title }}</h3>
                                <p class="text-sm text-stone-600 line-clamp-2">{{ $item->summary }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection