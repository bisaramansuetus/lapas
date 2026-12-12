<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LapAs — Lepaskan Amarahmu Panggil Allah Selalu</title>
    
    <!-- Google Fonts: Playfair Display (Serif) & Inter (Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">

    <!-- Panggil Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#FBF9F5] text-[#1C1917]">

    <!-- Panggil Navbar -->
    @include('components.navbar')

    <!-- Konten Utama -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Panggil Footer -->
    @include('components.footer')

    <!-- Search Modal -->
    <div id="search-modal" class="fixed inset-0 z-50 hidden bg-stone-950/50 backdrop-blur-[2px] flex items-start justify-center pt-16 sm:pt-24 px-4" role="dialog" aria-modal="true">
        <div class="bg-[#FBF9F5] border border-stone-300 w-full max-w-2xl shadow-lg overflow-hidden flex flex-col">
            
            <!-- Input Pencarian -->
            <div class="flex items-center gap-3 px-5 py-4 bg-white border-b border-stone-200 shrink-0">
                <svg class="w-5 h-5 text-stone-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input
                    type="search"
                    id="search-input"
                    autocomplete="off"
                    placeholder="Cari berita, opini, renungan, puisi, karya seni, atau buku..."
                    class="w-full text-sm sm:text-base text-stone-900 placeholder:text-stone-400 focus:outline-none bg-transparent"
                />
                <button type="button" onclick="closeSearch()" aria-label="Tutup pencarian" class="p-1.5 text-stone-500 hover:text-stone-900 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Area Hasil Pencarian -->
            <div class="max-h-[65vh] overflow-y-auto p-5 space-y-6" id="search-results">
                <p class="text-sm text-stone-500 py-4 text-center">Memuat indeks bacaan...</p>
            </div>
        </div>
    </div>

        <script>
        let searchData = { articles: [], books: [] };
        let isDataLoaded = false;

        const sectionLabels = {
            'berita': 'Berita',
            'artikel-opini': 'Artikel & Opini',
            'rohani': 'Rubrik Rohani',
            'motivasi': 'Motivasi',
            'puisi': 'Puisi',
            'seni-lukis': 'Seni Lukis'
        };

        // 1. Fungsi Membuka Modal
        async function openSearch() {
            const modal = document.getElementById('search-modal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Cegah scroll background
            document.getElementById('search-input').focus();

            if (!isDataLoaded) {
                try {
                    const response = await fetch('{{ route('search.data') }}');
                    searchData = await response.json();
                    isDataLoaded = true;
                    renderSearchResults(''); // Tampilkan data default
                } catch (error) {
                    document.getElementById('search-results').innerHTML = '<p class="text-sm text-red-500 py-4 text-center">Gagal memuat data pencarian.</p>';
                }
            }
        }

        // 2. Fungsi Menutup Modal
        function closeSearch() {
            document.getElementById('search-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            document.getElementById('search-input').value = '';
        }

        // 3. Fungsi Merender Hasil (Filter)
        function renderSearchResults(query) {
            const q = query.toLowerCase().trim();
            const resultsContainer = document.getElementById('search-results');

            // Filter Artikel
            const filteredArticles = searchData.articles.filter(a => {
                if (!q) return true;
                return a.title.toLowerCase().includes(q) || 
                       a.summary.toLowerCase().includes(q) || 
                       a.category.toLowerCase().includes(q) || 
                       a.author_name.toLowerCase().includes(q);
            }).slice(0, q ? 8 : 5); // Ambil 8 jika mencari, 5 jika kosong

            // Filter Buku
            const filteredBooks = searchData.books.filter(b => {
                if (!q) return true;
                return b.title.toLowerCase().includes(q) || 
                       b.author_name.toLowerCase().includes(q) || 
                       b.synopsis.toLowerCase().includes(q);
            }).slice(0, q ? 4 : 2);

            let html = '';

            // Render Artikel
            html += `<div>
                <p class="text-xs uppercase tracking-widest text-stone-500 mb-3">${q ? 'Hasil Publikasi & Karya' : 'Publikasi Terbaru'}</p>`;
            if (filteredArticles.length === 0) {
                html += `<p class="text-sm text-stone-500">Tidak ada publikasi yang cocok dengan kata kunci tersebut.</p>`;
            } else {
                html += `<div class="divide-y divide-stone-200 bg-white border border-stone-200">`;
                filteredArticles.forEach(art => {
                    html += `
                        <a href="/baca/${art.slug}" class="block p-4 hover:bg-[#F4EFE6]/60 transition-colors">
                            <div class="flex items-center gap-2 text-xs text-stone-500 mb-1">
                                <span>${sectionLabels[art.section] || art.section}</span>
                                <span>·</span>
                                <span>${art.category}</span>
                            </div>
                            <p class="font-serif text-base text-stone-900 font-medium">${art.title}</p>
                        </a>`;
                });
                html += `</div>`;
            }
            html += `</div>`;

            // Render Buku
            html += `<div>
                <p class="text-xs uppercase tracking-widest text-stone-500 mb-3">Katalog Buku</p>`;
            if (filteredBooks.length === 0) {
                html += `<p class="text-sm text-stone-500">Tidak ada buku yang cocok.</p>`;
            } else {
                html += `<div class="divide-y divide-stone-200 bg-white border border-stone-200">`;
                filteredBooks.forEach(book => {
                    html += `
                        <a href="/buku/${book.slug}" class="block p-4 hover:bg-[#F4EFE6]/60 transition-colors">
                            <div class="flex items-center gap-2 text-xs text-stone-500 mb-1">
                                <span>Buku</span>
                                <span>·</span>
                                <span>${book.author_name}</span>
                            </div>
                            <p class="font-serif text-base text-stone-900 font-medium">${book.title}</p>
                        </a>`;
                });
                html += `</div>`;
            }
            html += `</div>`;

            resultsContainer.innerHTML = html;
        }

        // 4. Event Listener untuk Input (Real-time)
        document.getElementById('search-input').addEventListener('input', function(e) {
            renderSearchResults(e.target.value);
        });

        // 5. Event Listener untuk Tombol Escape (Tutup Modal)
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSearch();
            }
        });

        // 6. Tutup Modal jika area luar diklik
        document.getElementById('search-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSearch();
            }
        });
    </script>

</body>
</html>