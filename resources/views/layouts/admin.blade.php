<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — LapAs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen bg-[#FBF9F5] text-stone-900 flex flex-col lg:flex-row">

    <!-- Sidebar -->
    <aside class="lg:w-64 bg-[#111D16] text-stone-200 shrink-0 border-r border-[#1E3327] flex flex-col min-h-screen">
        
        <!-- Logo -->
        <div class="p-5 border-b border-white/10 flex items-center justify-between">
            <a href="/" class="inline-flex items-center gap-2 text-white">
                <img src="{{ asset('sketsa-penjara.png') }}" alt="Logo" class="h-7 w-auto object-contain mix-blend-screen invert brightness-200">
                <span class="font-serif text-lg font-semibold">LapAs Admin</span>
            </a>
        </div>

        <!-- Menu Navigasi -->
        <nav class="p-3 space-y-1 overflow-x-auto lg:overflow-visible flex lg:flex-col gap-1 flex-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 text-xs sm:text-sm font-medium transition-colors whitespace-nowrap lg:w-full text-left {{ request()->routeIs('admin.dashboard') ? 'bg-[#14532D] text-white' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="truncate">Dashboard</span>
            </a>

            <a href="{{ route('articles.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 text-xs sm:text-sm font-medium transition-colors whitespace-nowrap lg:w-full text-left {{ request()->routeIs('articles.*') ? 'bg-[#14532D] text-white' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                <span class="truncate">Artikel & Berita</span>
            </a>

            <a href="{{ route('books.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 text-xs sm:text-sm font-medium transition-colors whitespace-nowrap lg:w-full text-left {{ request()->routeIs('books.*') ? 'bg-[#14532D] text-white' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span class="truncate">Katalog Buku</span>
            </a>

            <a href="{{ route('consultations.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 text-xs sm:text-sm font-medium transition-colors whitespace-nowrap lg:w-full text-left {{ request()->routeIs('consultations.*') ? 'bg-[#14532D] text-white' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                <span class="truncate">Konsultasi Hukum</span>
            </a>

            <a href="{{ route('submissions.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 text-xs sm:text-sm font-medium transition-colors whitespace-nowrap lg:w-full text-left {{ request()->routeIs('submissions.*') ? 'bg-[#14532D] text-white' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <span class="truncate">Pengiriman Karya</span>
            </a>

            <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 text-xs sm:text-sm font-medium transition-colors whitespace-nowrap lg:w-full text-left {{ request()->routeIs('admin.settings.*') ? 'bg-[#14532D] text-white' : 'text-stone-300 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="truncate">Pengaturan Website</span>
            </a>
        </nav>

        <!-- Profil & Logout -->
        <div class="p-4 border-t border-white/10 mt-auto hidden lg:block">
            <p class="text-xs text-stone-400 truncate mb-2">{{ auth()->user()->email }}</p>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 text-xs text-stone-300 hover:text-white cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar Admin
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-4 sm:p-8 lg:p-10 max-w-6xl overflow-x-auto">
        @yield('content')
    </main>

</body>
</html>