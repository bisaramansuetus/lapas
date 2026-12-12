@extends('layouts.app')

@section('content')
    <div class="py-12 lg:py-16 bg-[#FBF9F5] min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <header class="pb-8 mb-10 border-b border-stone-200 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-[#78350F] mb-2 font-medium">
                        Ruang Ekspresi · Sastra
                    </p>
                    <h1 class="font-serif text-4xl text-stone-900 font-medium mb-3">Antologi Puisi</h1>
                    <p class="text-base text-stone-600 max-w-2xl">
                        Sajak-sajak jujur dari para penulis dan pembaca yang merangkai doa, kesabaran, serta
                        makna kehidupan dalam bait kata.
                    </p>
                </div>
                <a href="{{ route('submission.create') }}" class="px-5 py-2.5 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors whitespace-nowrap shrink-0 self-start sm:self-auto">
                    Kirim Karya Puisi
                </a>
            </header>

            <!-- Filter Tema (Diambil dari kategori unik di database) -->
            <div class="flex flex-wrap items-center gap-2 mb-10">
                <button type="button" onclick="filterPoems('Semua')" id="btn-semua" class="filter-btn px-3.5 py-1.5 text-xs font-medium border bg-[#14532D] text-white border-[#14532D] transition-colors cursor-pointer">Semua</button>
                
                @foreach($poems->pluck('category')->unique()->filter() as $cat)
                    <button type="button" onclick="filterPoems('{{ $cat }}')" id="btn-{{ Str::slug($cat) }}" class="filter-btn px-3.5 py-1.5 text-xs font-medium border bg-white text-stone-700 border-stone-300 hover:border-[#14532D] transition-colors cursor-pointer">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            @if($poems->isEmpty())
                <div class="bg-white border border-stone-200 p-12 text-center">
                    <h2 class="font-serif text-2xl text-stone-900 mb-2">Belum Ada Puisi</h2>
                    <p class="text-stone-600 mb-4">Jadilah yang pertama membagikan karya puisi Anda untuk ditinjau redaksi.</p>
                    <a href="{{ route('submission.create') }}" class="inline-block px-5 py-2.5 bg-[#14532D] text-white text-sm font-medium">Kirim Karya</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8" id="poem-list">
                    @foreach($poems as $poem)
                        <article class="poem-item bg-white border border-stone-200 p-8 sm:p-10 flex flex-col justify-between" data-category="{{ $poem->category }}">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs text-stone-500 mb-4">
                                    <span class="inline-flex items-center gap-1.5 text-[#78350F] font-medium">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        {{ $poem->category }}
                                    </span>
                                    <span>{{ \Carbon\Carbon::parse($poem->published_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h2 class="font-serif text-2xl sm:text-3xl text-stone-900 font-medium mb-6">
                                    <a href="{{ route('article.show', $poem->slug) }}" class="hover:text-[#14532D] transition-colors">
                                        {{ $poem->title }}
                                    </a>
                                </h2>
                                <!-- Tampilan Puisi (Italic & Spasi Dipertahankan) -->
                                <div class="font-serif italic text-stone-700 leading-loose whitespace-pre-line text-base border-t border-b border-stone-100 py-6 mb-6 line-clamp-[10]">
                                    {{ $poem->content }}
                                </div>
                            </div>
                            <div class="flex items-center justify-between text-xs text-stone-600">
                                <span>Karya: {{ $poem->author_name }}</span>
                                <a href="{{ route('article.show', $poem->slug) }}" class="font-medium text-[#14532D] hover:underline underline-offset-4">
                                    Bagikan & Detail &rarr;
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Script Filter Interaktif -->
    <script>
        function filterPoems(category) {
            // 1. Reset warna tombol
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-[#14532D]', 'text-white', 'border-[#14532D]');
                btn.classList.add('bg-white', 'text-stone-700', 'border-stone-300');
            });

            // 2. Warnai tombol yang aktif
            const activeBtn = document.getElementById('btn-' + category.toLowerCase().replace(/[^a-z0-9]+/g, '-'));
            if (activeBtn) {
                activeBtn.classList.remove('bg-white', 'text-stone-700', 'border-stone-300');
                activeBtn.classList.add('bg-[#14532D]', 'text-white', 'border-[#14532D]');
            }

            // 3. Filter Puisi
            document.querySelectorAll('.poem-item').forEach(item => {
                if (category === 'Semua' || item.getAttribute('data-category') === category) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        }
    </script>
@endsection