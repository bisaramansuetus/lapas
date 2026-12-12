@php
    $settings = \App\Models\SiteSetting::first();
@endphp

<footer class="bg-[#111D16] text-stone-200 border-t border-[#1E3327] mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-white/10">
            
            <!-- Brand Column -->
            <div class="space-y-4">
                <a href="/" class="inline-flex items-center shrink-0 gap-2 bg-[#FBF9F5] px-3 py-1.5 rounded-sm border border-white/15 mb-4">
                    <img src="{{ asset('sketsa-penjara.png') }}" alt="Sketsa penjara" class="h-8 w-auto object-contain mix-blend-multiply">
                    <span class="font-serif font-medium tracking-tight text-stone-900 whitespace-nowrap text-xl">
                        {{ $settings->site_name ?? 'LapAs' }}
                    </span>
                    <img src="{{ asset('sketsa-berdoa.png') }}" alt="Sketsa berdoa" class="h-8 w-auto object-contain mix-blend-multiply">
                </a>
                <p class="text-xs uppercase tracking-widest text-[#D6CEBE]">
                    {{ $settings->tagline ?? 'Lepaskan Amarahmu Panggil Allah Selalu' }}
                </p>
                <p class="text-sm text-stone-300 leading-relaxed">
                    Media literasi, publikasi, refleksi rohani, edukasi hukum, dan ruang ekspresi digital
                    bagi masyarakat Indonesia.
                </p>
            </div>

            <!-- Navigasi Website -->
            <div>
                <h3 class="font-serif text-sm font-semibold text-white tracking-wide mb-4">Navigasi Website</h3>
                <ul class="space-y-2.5 text-sm text-stone-300">
                    <li><a href="/" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ route('consultation.index') }}" class="hover:text-white transition-colors">Konsultasi Hukum</a></li>
                    <li><a href="{{ route('books.public.index') }}" class="hover:text-white transition-colors">Katalog Buku</a></li>
                    <li><a href="{{ route('salam-kenal.index') }}" class="hover:text-white transition-colors">Salam Kenal</a></li>
                    <li><a href="{{ route('submission.create') }}" class="hover:text-white transition-colors">Kirim Karya</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Tentang LapAs</a></li>
                </ul>
            </div>

            <!-- Kategori Publikasi -->
            <div>
                <h3 class="font-serif text-sm font-semibold text-white tracking-wide mb-4">Kategori Publikasi</h3>
                <ul class="space-y-2.5 text-sm text-stone-300">
                    <li><a href="{{ route('category.show', 'berita') }}" class="hover:text-white transition-colors">Berita</a></li>
                    <li><a href="{{ route('category.show', 'artikel-opini') }}" class="hover:text-white transition-colors">Artikel & Opini</a></li>
                    <li><a href="{{ route('category.show', 'rohani') }}" class="hover:text-white transition-colors">Rubrik Rohani</a></li>
                    <li><a href="{{ route('category.show', 'motivasi') }}" class="hover:text-white transition-colors">Motivasi</a></li>
                    <li><a href="{{ route('category.show', 'puisi') }}" class="hover:text-white transition-colors">Puisi</a></li>
                    <li><a href="{{ route('category.show', 'seni-lukis') }}" class="hover:text-white transition-colors">Seni Lukis</a></li>
                </ul>
            </div>

            <!-- Kontak & Sosial -->
            <div class="space-y-4">
                <h3 class="font-serif text-sm font-semibold text-white tracking-wide">Kontak & Media Sosial</h3>
                <div class="space-y-2 text-sm text-stone-300">
                    <p>{{ $settings->contact_email ?? 'redaksi@lapas.com' }}</p>
                    <p>{{ $settings->contact_whatsapp ?? '+62 811-0000-0000' }}</p>
                    <p class="text-stone-400 text-xs leading-relaxed">{{ $settings->contact_address ?? 'Indonesia' }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-4 pt-1 text-sm">
                    @if($settings->social_instagram)
                        <a href="{{ $settings->social_instagram }}" target="_blank" class="text-stone-300 hover:text-white underline underline-offset-4 transition-colors">Instagram</a>
                    @endif
                    @if($settings->social_youtube)
                        <a href="{{ $settings->social_youtube }}" target="_blank" class="text-stone-300 hover:text-white underline underline-offset-4 transition-colors">YouTube</a>
                    @endif
                    @if($settings->social_facebook)
                        <a href="{{ $settings->social_facebook }}" target="_blank" class="text-stone-300 hover:text-white underline underline-offset-4 transition-colors">Facebook</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="pt-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-stone-400">
            <p>
                &copy; {{ date('Y') }} {{ $settings->site_name ?? 'LapAs' }} — {{ $settings->tagline ?? 'Lepaskan Amarahmu Panggil Allah Selalu' }}. Seluruh hak cipta dilindungi.
            </p>
            <div class="flex items-center gap-6">
                <a href="{{ route('about') }}" class="hover:text-stone-200 transition-colors">Identitas & Visi</a>
                <a href="{{ url('/admin/login') }}" class="hover:text-stone-200 transition-colors">Dashboard Admin</a>
            </div>
        </div>
    </div>
</footer>