<header class="sticky top-0 z-40 bg-[#FBF9F5]/95 backdrop-blur border-b border-stone-200 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-16 sm:h-20 flex items-center justify-between gap-4">
            
            <!-- Logo -->
            <a href="/" class="inline-flex items-center shrink-0 gap-2">
                <img src="{{ asset('sketsa-penjara.png') }}" alt="Sketsa penjara" class="h-8 sm:h-9 w-auto object-contain mix-blend-multiply">
                <span class="font-serif font-medium tracking-tight text-stone-900 whitespace-nowrap text-xl sm:text-2xl">
                    LapAs
                </span>
                <img src="{{ asset('sketsa-berdoa.png') }}" alt="Sketsa berdoa" class="h-8 sm:h-9 w-auto object-contain mix-blend-multiply">
            </a>

            <!-- Navigasi Desktop -->
            <nav class="hidden lg:flex items-center gap-6 text-sm">
                <a href="/" class="{{ request()->is('/') ? 'text-[#14532D] font-medium border-b border-[#14532D] pb-0.5' : 'text-stone-700 hover:text-[#14532D] transition-colors' }}">
                    Beranda
                </a>

                <!-- Dropdown Publikasi -->
                <div class="relative">
                    <button type="button" onclick="toggleDropdown('dropdown-publikasi')" class="inline-flex items-center gap-1 text-stone-700 hover:text-[#14532D] transition-colors cursor-pointer">
                        <span>Publikasi</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div id="dropdown-publikasi" class="hidden absolute left-0 mt-2 w-48 bg-white border border-stone-200 shadow-sm py-1.5 z-50">
                        <a href="{{ route('category.show', 'berita') }}" class="block px-4 py-2 text-stone-700 hover:bg-stone-50 hover:text-[#14532D]">Berita</a>
                        <a href="{{ route('category.show', 'artikel-opini') }}" class="block px-4 py-2 text-stone-700 hover:bg-stone-50 hover:text-[#14532D]">Artikel & Opini</a>
                        <a href="{{ route('category.show', 'rohani') }}" class="block px-4 py-2 text-stone-700 hover:bg-stone-50 hover:text-[#14532D]">Rubrik Rohani</a>
                        <a href="{{ route('category.show', 'motivasi') }}" class="block px-4 py-2 text-stone-700 hover:bg-stone-50 hover:text-[#14532D]">Motivasi</a>
                    </div>
                </div>

                <!-- Dropdown Ruang Ekspresi -->
                <div class="relative">
                    <button type="button" onclick="toggleDropdown('dropdown-ekspresi')" class="inline-flex items-center gap-1 text-stone-700 hover:text-[#14532D] transition-colors cursor-pointer">
                        <span>Ruang Ekspresi</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div id="dropdown-ekspresi" class="hidden absolute left-0 mt-2 w-48 bg-white border border-stone-200 shadow-sm py-1.5 z-50">
                        <a href="{{ route('puisi.index') }}" class="block px-4 py-2 text-stone-700 hover:bg-stone-50 hover:text-[#14532D]">Puisi</a>
                        <a href="{{ route('seni-lukis.index') }}" class="block px-4 py-2 text-stone-700 hover:bg-stone-50 hover:text-[#14532D]">Seni Lukis</a>
                        <a href="{{ route('submission.create') }}" class="block px-4 py-2 text-stone-700 hover:bg-stone-50 hover:text-[#14532D]">Kirim Karya</a>
                    </div>
                </div>

                <a href="{{ route('consultation.index') }}" class="{{ request()->is('konsultasi-hukum') ? 'text-[#14532D] font-medium border-b border-[#14532D] pb-0.5' : 'text-stone-700 hover:text-[#14532D] transition-colors' }}">
                    Konsultasi Hukum
                </a>
                <a href="{{ route('books.public.index') }}" class="{{ request()->is('buku*') ? 'text-[#14532D] font-medium border-b border-[#14532D] pb-0.5' : 'text-stone-700 hover:text-[#14532D] transition-colors' }}">
                    Buku
                </a>
                <a href="{{ route('about') }}" class="{{ request()->is('tentang') ? 'text-[#14532D] font-medium border-b border-[#14532D] pb-0.5' : 'text-stone-700 hover:text-[#14532D] transition-colors' }}">
                    Tentang LapAs
                </a>
            </nav>

            <!-- Tombol Cari & Menu Mobile -->
            <div class="flex items-center gap-2">
                <button type="button" onclick="openSearch()" class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 text-xs sm:text-sm text-stone-700 bg-white border border-stone-200 hover:border-stone-300 transition-colors cursor-pointer">
                <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <span>Cari</span>
            </button>
            </button>

                <button type="button" onclick="toggleMobileMenu()" class="lg:hidden p-2 text-stone-700 hover:text-stone-900" aria-label="Toggle Menu">
                    <svg id="icon-menu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-stone-200 py-4 space-y-2 text-sm h-[85vh] overflow-y-auto">
            <a href="/" class="block py-2 text-stone-800 hover:text-[#14532D]">Beranda</a>
            <a href="{{ route('category.show', 'berita') }}" class="block py-2 text-stone-800 hover:text-[#14532D]">Berita</a>
            <a href="{{ route('category.show', 'artikel-opini') }}" class="block py-2 text-stone-800 hover:text-[#14532D]">Artikel & Opini</a>
            <a href="{{ route('category.show', 'rohani') }}" class="block py-2 text-stone-800 hover:text-[#14532D]">Rubrik Rohani</a>
            <a href="{{ route('category.show', 'motivasi') }}" class="block py-2 text-stone-800 hover:text-[#14532D]">Motivasi</a>
            <a href="{{ route('puisi.index') }}" class="block px-4 py-2 text-stone-700 hover:bg-stone-50 hover:text-[#14532D]">Puisi</a>
            <a href="{{ route('category.show', 'seni-lukis') }}" class="block py-2 text-stone-800 hover:text-[#14532D]">Seni Lukis</a>
            <a href="{{ route('submission.create') }}" class="block py-2 text-stone-800 hover:text-[#14532D]">Kirim Karya</a>
            <a href="{{ route('consultation.index') }}" class="block py-2 text-stone-800 hover:text-[#14532D]">Konsultasi Hukum</a>
            <a href="{{ route('books.public.index') }}" class="block py-2 text-stone-800 hover:text-[#14532D]">Buku</a>
            <a href="{{ route('about') }}" class="block py-2 text-stone-800 hover:text-[#14532D]">Tentang LapAs</a>
        </div>
    </div>
</header>

<script>
    function toggleDropdown(id) {
        document.getElementById('dropdown-publikasi').classList.add('hidden');
        document.getElementById('dropdown-ekspresi').classList.add('hidden');
        document.getElementById(id).classList.toggle('hidden');
    }

    document.addEventListener('click', function(event) {
        const isClickInside = event.target.closest('.relative');
        if (!isClickInside) {
            document.getElementById('dropdown-publikasi').classList.add('hidden');
            document.getElementById('dropdown-ekspresi').classList.add('hidden');
        }
    });

    function toggleMobileMenu() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
        document.getElementById('icon-menu').classList.toggle('hidden');
        document.getElementById('icon-close').classList.toggle('hidden');
    }
</script>