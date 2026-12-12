@extends('layouts.app')

@section('content')
    <div class="py-12 lg:py-16 bg-[#FBF9F5] min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Dinamis -->
            <header class="pb-8 mb-10 border-b border-stone-200 max-w-3xl">
                <p class="text-xs uppercase tracking-[0.2em] text-[#14532D] mb-2 font-medium">
                    {{ $cfg['kicker'] }}
                </p>
                <h1 class="font-serif text-4xl text-stone-900 font-medium mb-3">
                    {{ $cfg['title'] }}
                </h1>
                @if($cfg['subtitle'])
                    <p class="text-base text-stone-600 leading-relaxed">{{ $cfg['subtitle'] }}</p>
                @endif
            </header>

            <!-- Tombol Filter Kategori -->
            <div class="flex flex-wrap items-center gap-2 mb-10">
                @foreach($categories as $cat)
                    <button type="button" onclick="filterArticles('{{ $cat }}')" id="btn-{{ Str::slug($cat) }}" class="filter-btn px-3.5 py-1.5 text-xs font-medium border transition-colors cursor-pointer whitespace-nowrap {{ $cat === 'Semua' ? 'bg-[#14532D] text-white border-[#14532D]' : 'bg-white text-stone-700 border-stone-300 hover:border-[#14532D]' }}">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <!-- Daftar Artikel -->
            <div class="space-y-8" id="article-list">
                @forelse($articles as $art)
                    <!-- data-category digunakan untuk filter JavaScript -->
                    <article class="article-item bg-white border border-stone-200 grid grid-cols-1 md:grid-cols-12 overflow-hidden hover:border-stone-300 transition-colors" data-category="{{ $art->category }}">
                        
                        <!-- Gambar Kiri -->
                        <a href="{{ route('article.show', $art->slug) }}" class="md:col-span-4 block overflow-hidden group">
                            <div class="aspect-[4/3] md:h-full bg-stone-100">
                                @if($art->image_url)
                                    <img src="{{ asset('storage/' . $art->image_url) }}" alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Tanpa Gambar</div>
                                @endif
                            </div>
                        </a>

                        <!-- Teks Kanan -->
                        <div class="md:col-span-8 p-6 sm:p-8 flex flex-col justify-center">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-stone-500 mb-2.5">
                                <span class="font-medium text-[#14532D]">{{ $art->category }}</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ \Carbon\Carbon::parse($art->published_at)->translatedFormat('d F Y') }}</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ $art->author_name }}</span>
                            </div>
                            <h2 class="font-serif text-2xl text-stone-900 font-medium mb-3">
                                <a href="{{ route('article.show', $art->slug) }}" class="hover:text-[#14532D] transition-colors">
                                    {{ $art->title }}
                                </a>
                            </h2>
                            <p class="text-sm sm:text-base text-stone-600 leading-relaxed mb-5 max-w-2xl line-clamp-3">
                                {{ $art->summary }}
                            </p>
                            <div>
                                <a href="{{ route('article.show', $art->slug) }}" class="text-xs font-medium text-[#14532D] hover:underline underline-offset-4">
                                    Baca Refleksi Utuh &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="bg-white border border-stone-200 p-12 text-center">
                        <h2 class="font-serif text-2xl text-stone-900 mb-2">Belum Ada Tulisan di {{ $cfg['title'] }}</h2>
                        <p class="text-stone-600">Pilih tema lain atau nantikan pembaruan tulisan terbaru dari redaksi LapAs.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pesan Kosong saat Filter tidak menemukan hasil -->
            <div id="empty-filter-message" class="hidden bg-white border border-stone-200 p-12 text-center mt-8">
                <h2 class="font-serif text-2xl text-stone-900 mb-2">Tidak Ada Tulisan di Kategori Ini</h2>
                <p class="text-stone-600">Silakan pilih kategori lain.</p>
            </div>

        </div>
    </div>

    <!-- Script Filter Instan (Vanilla JS) -->
    <script>
        function filterArticles(category) {
            // 1. Atur Gaya Tombol
            const buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-[#14532D]', 'text-white', 'border-[#14532D]');
                btn.classList.add('bg-white', 'text-stone-700', 'border-stone-300');
            });

            const activeBtn = document.getElementById('btn-' + category.toLowerCase().replace(/[^a-z0-9]+/g, '-'));
            if (activeBtn) {
                activeBtn.classList.remove('bg-white', 'text-stone-700', 'border-stone-300');
                activeBtn.classList.add('bg-[#14532D]', 'text-white', 'border-[#14532D]');
            }

            // 2. Sembunyikan/Tampilkan Artikel
            const articles = document.querySelectorAll('.article-item');
            let visibleCount = 0;

            articles.forEach(article => {
                const articleCategory = article.getAttribute('data-category');
                
                if (category === 'Semua' || articleCategory === category) {
                    article.classList.remove('hidden');
                    visibleCount++;
                } else {
                    article.classList.add('hidden');
                }
            });

            // 3. Tampilkan pesan jika kosong
            const emptyMessage = document.getElementById('empty-filter-message');
            if (visibleCount === 0) {
                emptyMessage.classList.remove('hidden');
            } else {
                emptyMessage.classList.add('hidden');
            }
        }
    </script>
@endsection