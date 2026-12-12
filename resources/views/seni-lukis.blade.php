@extends('layouts.app')

@section('content')
    <div class="py-12 lg:py-16 bg-[#F4EFE6] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <header class="pb-8 mb-12 border-b border-stone-300 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-stone-600 mb-2">
                        Ruang Ekspresi · Galeri Visual
                    </p>
                    <h1 class="font-serif text-4xl text-stone-900 font-medium mb-3">
                        Galeri Seni Lukis
                    </h1>
                    <p class="text-base text-stone-700 max-w-2xl">
                        Karya rupa yang merekam keheningan, alam, cahaya, dan perjalanan jiwa dalam sapuan
                        kuas yang teduh.
                    </p>
                </div>
                <a href="{{ route('submission.create') }}" class="px-5 py-2.5 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors whitespace-nowrap shrink-0 self-start sm:self-auto">
                    Kirim Karya Seni
                </a>
            </header>

            @if($artworks->isEmpty())
                <div class="bg-white border border-stone-200 p-12 text-center">
                    <h2 class="font-serif text-2xl text-stone-900 mb-2">Galeri Masih Kosong</h2>
                    <p class="text-stone-600 mb-4">Kirimkan karya seni lukis Anda untuk dikurasi oleh tim redaksi LapAs.</p>
                    <a href="{{ route('submission.create') }}" class="inline-block px-5 py-2.5 bg-[#14532D] text-white text-sm font-medium">Kirim Karya</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    @foreach($artworks as $work)
                        <figure class="bg-white border border-stone-200 p-6 sm:p-8 flex flex-col justify-between">
                            <div>
                                <!-- Tombol Gambar untuk Buka Lightbox -->
                                <button type="button" onclick="openLightbox({{ $work->id }})" class="w-full text-left bg-stone-100 p-4 sm:p-6 mb-6 cursor-pointer group block overflow-hidden">
                                    <div class="aspect-[4/3]">
                                        @if($work->image_url)
                                            <img src="{{ asset('storage/' . $work->image_url) }}" alt="{{ $work->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Tanpa Gambar</div>
                                        @endif
                                    </div>
                                </button>

                                <div class="flex items-center justify-between text-xs text-stone-500 mb-2">
                                    <span>{{ $work->category }}</span>
                                    <span>{{ \Carbon\Carbon::parse($work->published_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h2 class="font-serif text-2xl text-stone-900 font-medium mb-1">{{ $work->title }}</h2>
                                <p class="text-sm font-medium text-[#14532D] mb-4">{{ $work->author_name }}</p>
                                <p class="text-sm text-stone-600 leading-relaxed mb-4 line-clamp-3">{{ $work->summary }}</p>
                            </div>

                            @if($work->medium || $work->dimensions)
                                <dl class="pt-4 border-t border-stone-100 grid grid-cols-2 gap-4 text-xs text-stone-500">
                                    @if($work->medium)
                                        <div>
                                            <dt class="uppercase tracking-wider text-stone-400">Medium</dt>
                                            <dd class="text-stone-700 mt-0.5">{{ $work->medium }}</dd>
                                        </div>
                                    @endif
                                    @if($work->dimensions)
                                        <div>
                                            <dt class="uppercase tracking-wider text-stone-400">Dimensi</dt>
                                            <dd class="text-stone-700 mt-0.5">{{ $work->dimensions }}</dd>
                                        </div>
                                    @endif
                                </dl>
                            @endif
                            
                            <!-- Data tersembunyi untuk Lightbox -->
                            <div id="work-data-{{ $work->id }}" 
                                 data-title="{{ $work->title }}" 
                                 data-author="{{ $work->author_name }}" 
                                 data-medium="{{ $work->medium }}" 
                                 data-dimensions="{{ $work->dimensions }}" 
                                 data-image="{{ $work->image_url ? asset('storage/' . $work->image_url) : '' }}" 
                                 data-content="{{ $work->content }}"
                                 class="hidden">
                            </div>
                        </figure>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="fixed inset-0 z-50 hidden bg-stone-950/80 flex items-center justify-center p-4 sm:p-8" role="dialog" aria-modal="true">
        <div class="bg-white max-w-4xl w-full max-h-[90vh] overflow-y-auto p-6 sm:p-8 relative">
            
            <!-- Tombol Tutup -->
            <button type="button" onclick="closeLightbox()" aria-label="Tutup tampilan karya" class="absolute top-4 right-4 p-2 text-stone-500 hover:text-stone-900 cursor-pointer bg-white/80 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <!-- Gambar Besar -->
            <div class="bg-stone-100 p-4 mb-6 flex items-center justify-center min-h-[300px]">
                <img id="lightbox-image" src="" alt="Karya Seni" class="w-full max-h-[55vh] object-contain mx-auto">
            </div>

            <!-- Detail Teks -->
            <h3 id="lightbox-title" class="font-serif text-2xl text-stone-900 mb-1"></h3>
            <p id="lightbox-author" class="text-sm text-[#14532D] font-medium mb-3"></p>
            <p id="lightbox-content" class="text-sm text-stone-700 leading-relaxed whitespace-pre-line"></p>
        </div>
    </div>

    <!-- Script Lightbox -->
    <script>
        function openLightbox(id) {
            const data = document.getElementById('work-data-' + id).dataset;
            
            // Isi konten modal
            document.getElementById('lightbox-title').innerText = data.title;
            
            let authorInfo = data.author;
            if (data.medium) authorInfo += ' · ' + data.medium;
            if (data.dimensions) authorInfo += ' · ' + data.dimensions;
            document.getElementById('lightbox-author').innerText = authorInfo;
            
            document.getElementById('lightbox-content').innerText = data.content;
            
            const imgElement = document.getElementById('lightbox-image');
            if (data.image) {
                imgElement.src = data.image;
                imgElement.classList.remove('hidden');
            } else {
                imgElement.classList.add('hidden');
            }

            // Tampilkan modal
            document.getElementById('lightbox').classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Cegah scroll di background
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.add('hidden');
            document.body.style.overflow = 'auto'; // Kembalikan scroll
        }

        // Tutup modal jika area luar diklik
        document.getElementById('lightbox').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });
    </script>
@endsection