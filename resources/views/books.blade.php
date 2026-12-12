@extends('layouts.app')

@section('content')
    <div class="py-12 lg:py-16 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <header class="pb-8 mb-12 border-b border-stone-200 max-w-3xl">
                <p class="text-xs uppercase tracking-[0.2em] text-[#14532D] mb-2 font-medium">
                    Pustaka LapAs
                </p>
                <h1 class="font-serif text-4xl text-stone-900 font-medium mb-3">
                    Katalog Buku Penulis
                </h1>
                <p class="text-base text-stone-600 leading-relaxed">
                    Rumah penerbitan karya buku LapAs. Katalog ini dirancang siap sebelum peluncuran resmi
                    sehingga pembaca dapat mengikuti kabar terbit maupun melakukan pemesanan saat buku
                    tersedia.
                </p>
            </header>

            @if($books->isEmpty())
                <div class="bg-white border border-stone-200 p-12 text-center">
                    <h2 class="font-serif text-2xl text-stone-900 mb-2">Katalog Buku Masih Kosong</h2>
                    <p class="text-stone-600">Admin dapat menambahkan data buku langsung melalui Dashboard Admin.</p>
                </div>
            @else
                <div class="space-y-10">
                    @foreach($books as $book)
                        <article class="bg-white border border-stone-200 p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                            
                            <!-- Kolom Kiri: Gambar -->
                            <div class="lg:col-span-4 max-w-xs mx-auto w-full">
                                <a href="{{ route('books.public.show', $book->slug) }}" class="block group">
                                    <div class="aspect-[3/4] border border-stone-200 bg-stone-100 overflow-hidden">
                                        @if($book->cover_url)
                                            <img src="{{ asset('storage/' . $book->cover_url) }}" alt="{{ $book->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">Tanpa Sampul</div>
                                        @endif
                                    </div>
                                </a>
                            </div>

                            <!-- Kolom Kanan: Informasi -->
                            <div class="lg:col-span-8 space-y-4">
                                
                                <!-- Status -->
                                <div class="flex flex-wrap items-center gap-2 text-xs text-stone-500">
                                    <span class="font-semibold uppercase tracking-wider
                                        {{ $book->status === 'tersedia' ? 'text-[#14532D]' : '' }}
                                        {{ $book->status === 'habis' ? 'text-red-700' : '' }}
                                        {{ $book->status === 'segera_hadir' ? 'text-[#78350F]' : '' }}">
                                        Status: {{ str_replace('_', ' ', $book->status) }}
                                    </span>
                                    
                                    @if($book->is_demo)
                                        <span aria-hidden="true">·</span>
                                        <span>Data Demo (Siap Diperbarui Admin)</span>
                                    @endif
                                    
                                    @if($book->launch_date)
                                        <span aria-hidden="true">·</span>
                                        <span>Peluncuran: {{ $book->launch_date }}</span>
                                    @endif
                                </div>

                                <!-- Judul & Penulis -->
                                <h2 class="font-serif text-3xl text-stone-900 font-medium">
                                    <a href="{{ route('books.public.show', $book->slug) }}" class="hover:text-[#14532D] transition-colors">
                                        {{ $book->title }}
                                    </a>
                                </h2>

                                <p class="text-sm text-stone-600">
                                    Penulis: <strong class="text-stone-900 font-medium">{{ $book->author_name }}</strong>
                                </p>

                                <!-- Sinopsis -->
                                <p class="text-sm sm:text-base text-stone-700 leading-relaxed whitespace-pre-line max-w-2xl line-clamp-3">
                                    {{ $book->synopsis }}
                                </p>

                                <!-- Harga & Stok (Hanya muncul jika tersedia) -->
                                @if($book->status === 'tersedia')
                                    <div class="pt-2 flex flex-wrap items-center gap-6 text-sm tabular-nums">
                                        <div>
                                            <span class="text-stone-500 mr-2">Harga:</span>
                                            <span class="font-semibold text-stone-900">
                                                {{ $book->price > 0 ? 'Rp ' . number_format($book->price, 0, ',', '.') : 'Hubungi Admin' }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="text-stone-500 mr-2">Stok:</span>
                                            <span class="font-semibold text-stone-900">{{ $book->stock }} eksemplar</span>
                                        </div>
                                    </div>
                                @endif

                                <!-- Tombol Aksi -->
                                <div class="pt-4 flex flex-wrap items-center gap-4">
                                    <!-- Detail -->
                                    <a href="{{ route('books.public.show', $book->slug) }}" class="inline-flex items-center gap-2 px-5 py-2.5 border border-stone-300 text-stone-800 text-sm font-medium hover:border-[#14532D] hover:text-[#14532D] transition-colors">
                                        Detail Buku &rarr;
                                    </a>

                                    <!-- Segera Hadir -->
                                    @if($book->status === 'segera_hadir')
                                        <button type="button" onclick="toggleAwaited('{{ $book->id }}')" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                            Nantikan Peluncurannya
                                        </button>
                                    @endif

                                    <!-- Pesan Sekarang -->
                                    @if($book->status === 'tersedia' && $book->order_link)
                                        <a href="{{ $book->order_link }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors">
                                            Pesan Buku Sekarang
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                        </a>
                                    @endif
                                </div>

                                <!-- Kotak Info Interaktif (Muncul saat tombol Nantikan diklik) -->
                                @if($book->status === 'segera_hadir')
                                    <div id="awaited-box-{{ $book->id }}" class="hidden text-xs text-[#14532D] bg-[#F4EFE6] border border-stone-200 p-3 mt-3 max-w-xl">
                                        Buku ini sedang dipersiapkan menuju peluncuran resmi. Pantau terus beranda LapAs atau hubungi redaksi untuk kabar tanggal terbit resmi.
                                    </div>
                                @endif

                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Script untuk Efek Interaktif -->
    <script>
        function toggleAwaited(id) {
            const box = document.getElementById('awaited-box-' + id);
            if (box) {
                box.classList.toggle('hidden');
            }
        }
    </script>
@endsection