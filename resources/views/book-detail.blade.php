@extends('layouts.app')

@section('content')
    <div class="py-12 lg:py-16 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Tombol Kembali -->
            <a href="{{ route('books.public.index') }}" class="inline-flex items-center gap-2 text-xs uppercase tracking-widest text-stone-500 hover:text-[#14532D] mb-8 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Katalog Buku
            </a>

            <!-- Konten Utama -->
            <div class="bg-white border border-stone-200 p-6 sm:p-10 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                
                <!-- Kolom Kiri: Sampul Buku -->
                <div class="lg:col-span-5 max-w-sm mx-auto w-full">
                    <div class="aspect-[3/4] border border-stone-200 bg-stone-100 overflow-hidden">
                        @if($book->cover_url)
                            <img src="{{ asset('storage/' . $book->cover_url) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">Tanpa Sampul</div>
                        @endif
                    </div>
                </div>

                <!-- Kolom Kanan: Informasi Buku -->
                <div class="lg:col-span-7 space-y-6">
                    
                    <!-- Status & Peluncuran -->
                    <div class="flex flex-wrap items-center gap-2 text-xs text-stone-500">
                        <span class="font-semibold uppercase tracking-wider
                            {{ $book->status === 'tersedia' ? 'text-[#14532D]' : '' }}
                            {{ $book->status === 'habis' ? 'text-red-700' : '' }}
                            {{ $book->status === 'segera_hadir' ? 'text-[#78350F]' : '' }}">
                            Status: {{ str_replace('_', ' ', $book->status) }}
                        </span>
                        
                        @if($book->is_demo)
                            <span aria-hidden="true">·</span>
                            <span>Data Demo</span>
                        @endif
                        
                        @if($book->launch_date)
                            <span aria-hidden="true">·</span>
                            <span>Tanggal Peluncuran: {{ $book->launch_date }}</span>
                        @endif
                    </div>

                    <!-- Judul & Penulis -->
                    <h1 class="font-serif text-3xl sm:text-4xl text-stone-900 font-medium leading-tight">
                        {{ $book->title }}
                    </h1>
                    <p class="text-base text-stone-700">
                        Penulis: <strong class="text-stone-900 font-medium">{{ $book->author_name }}</strong>
                    </p>

                    <!-- Info Grid (Status, Harga, Ketersediaan) -->
                    <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4 py-4 border-y border-stone-200 text-sm tabular-nums">
                        <div>
                            <dt class="text-xs uppercase tracking-wider text-stone-400">Status</dt>
                            <dd class="font-medium text-stone-900 mt-1">{{ ucwords(str_replace('_', ' ', $book->status)) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wider text-stone-400">Harga</dt>
                            <dd class="font-medium text-stone-900 mt-1">
                                @if($book->status === 'segera_hadir')
                                    Menunggu Peluncuran
                                @elseif($book->price > 0)
                                    Rp {{ number_format($book->price, 0, ',', '.') }}
                                @else
                                    Segera Diumumkan
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wider text-stone-400">Ketersediaan</dt>
                            <dd class="font-medium text-stone-900 mt-1">
                                @if($book->status === 'tersedia')
                                    {{ $book->stock }} eksemplar
                                @else
                                    {{ ucwords(str_replace('_', ' ', $book->status)) }}
                                @endif
                            </dd>
                        </div>
                    </dl>

                    <!-- Sinopsis -->
                    <div>
                        <h2 class="font-serif text-xl text-stone-900 mb-3">Sinopsis</h2>
                        <p class="text-base text-stone-700 leading-relaxed whitespace-pre-line">
                            {{ $book->synopsis }}
                        </p>
                    </div>

                    <!-- Tentang Penulis -->
                    @if($book->author_bio)
                        <div class="bg-[#FBF9F5] border border-stone-200 p-6">
                            <h2 class="font-serif text-lg text-stone-900 mb-2">Tentang Penulis</h2>
                            <p class="text-sm text-stone-600 leading-relaxed whitespace-pre-line">{{ $book->author_bio }}</p>
                        </div>
                    @endif

                    <!-- Tombol Aksi Dinamis -->
                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        @if($book->status === 'segera_hadir')
                            <button type="button" onclick="showNotification()" class="inline-flex items-center gap-2 px-6 py-3 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                Nantikan Peluncurannya
                            </button>
                        @endif

                        @if($book->status === 'tersedia' && $book->order_link)
                            <a href="{{ $book->order_link }}" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors">
                                Pesan Buku Sekarang
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            </a>
                        @endif

                        @if($book->status === 'habis')
                            <span class="px-5 py-2.5 bg-stone-100 text-stone-600 text-sm border border-stone-200">
                                Stok Sedang Habis — Nantikan Cetakan Berikutnya
                            </span>
                        @endif
                    </div>

                    <!-- Kotak Notifikasi Interaktif -->
                    <div id="notification-box" class="hidden text-xs text-[#14532D] bg-[#F4EFE6] border border-stone-200 p-3 mt-3">
                        Informasi resmi pemesanan dan harga akan langsung aktif di halaman ini segera
                        setelah Admin memperbarui status peluncuran buku.
                    </div>

                    <!-- Share Buttons -->
                    <div class="mt-8 pt-6 border-t border-stone-200 flex items-center gap-4">
                        <span class="text-sm font-medium text-stone-700">Bagikan:</span>
                        <a href="https://wa.me/?text={{ urlencode($book->title . ' - ' . url()->current()) }}" target="_blank" class="text-sm text-stone-500 hover:text-[#14532D] underline underline-offset-4">WhatsApp</a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($book->title) }}&url={{ url()->current() }}" target="_blank" class="text-sm text-stone-500 hover:text-[#14532D] underline underline-offset-4">Twitter</a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank" class="text-sm text-stone-500 hover:text-[#14532D] underline underline-offset-4">Facebook</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Interaktif -->
    <script>
        function showNotification() {
            const box = document.getElementById('notification-box');
            if (box) {
                box.classList.remove('hidden');
            }
        }
    </script>
@endsection