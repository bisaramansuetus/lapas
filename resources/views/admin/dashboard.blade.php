@extends('layouts.admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 mb-8 border-b border-stone-200">
        <div>
            <p class="text-xs uppercase tracking-widest text-stone-500">Panel Redaksi</p>
            <h1 class="font-serif text-3xl text-stone-900 font-medium">Dashboard Ikhtisar</h1>
        </div>
        <div class="flex items-center gap-3">
            <a href="/" target="_blank" class="px-4 py-2 border border-stone-300 bg-white text-xs font-medium text-stone-700 hover:border-[#14532D] transition-colors">
                Lihat Website Publik
            </a>
            <form action="{{ route('logout') }}" method="POST" class="lg:hidden">
                @csrf
                <button type="submit" class="px-3 py-2 border border-stone-300 bg-white text-xs text-stone-700">Keluar</button>
            </form>
        </div>
    </div>

    <div class="space-y-8">
        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white border border-stone-200 p-5 shadow-sm">
                <p class="text-xs text-stone-500 mb-1">Jumlah Artikel</p>
                <p class="font-serif text-3xl text-stone-900 tabular-nums">{{ $totalArticles }}</p>
            </div>
            <div class="bg-white border border-stone-200 p-5 shadow-sm">
                <p class="text-xs text-stone-500 mb-1">Jumlah Berita</p>
                <p class="font-serif text-3xl text-stone-900 tabular-nums">{{ $totalNews }}</p>
            </div>
            <div class="bg-white border border-stone-200 p-5 shadow-sm">
                <p class="text-xs text-stone-500 mb-1">Jumlah Buku</p>
                <p class="font-serif text-3xl text-stone-900 tabular-nums">{{ $totalBooks }}</p>
            </div>
            <div class="bg-white border border-stone-200 p-5 shadow-sm">
                <p class="text-xs text-stone-500 mb-1">Konsultasi Hukum</p>
                <p class="font-serif text-3xl text-stone-900 tabular-nums">{{ $totalConsultations }}</p>
            </div>
            <div class="bg-white border border-stone-200 p-5 shadow-sm">
                <p class="text-xs text-stone-500 mb-1">Menunggu Moderasi</p>
                <p class="font-serif text-3xl text-[#78350F] tabular-nums">{{ $pendingSubmissions }}</p>
            </div>
        </div>

        <!-- Info Tambahan (Opsional) -->
        <div class="bg-white border border-stone-200 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6 shadow-sm">
            <div class="max-w-xl">
                <h2 class="font-serif text-xl text-stone-900 mb-2">Selamat Datang di Panel Admin</h2>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Gunakan menu di sebelah kiri untuk mengelola konten website. Anda dapat menulis artikel baru, mengunggah buku, membalas pesan konsultasi, dan memoderasi karya yang dikirim oleh pengunjung.
                </p>
            </div>
            <div class="shrink-0 bg-[#F4EFE6] p-4 border border-[#14532D]/20 text-[#14532D] rounded-sm">
                <p class="text-sm font-medium">Status Sistem: <span class="text-green-700">Aktif & Terhubung ke MySQL</span></p>
            </div>
        </div>
    </div>
@endsection