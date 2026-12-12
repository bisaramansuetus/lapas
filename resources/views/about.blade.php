@extends('layouts.app')

@section('content')
    <div class="py-12 lg:py-16 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            
            <!-- Header -->
            <header class="pb-8 border-b border-stone-200">
                <div class="inline-flex items-center gap-2.5 text-[#14532D] mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <span class="text-xs uppercase tracking-[0.2em] font-medium">
                        Identitas & Manifestasi
                    </span>
                </div>
                <h1 class="font-serif text-4xl sm:text-5xl text-stone-900 font-medium mb-4">
                    Tentang {{ $settings->site_name ?? 'LapAs' }}
                </h1>
                <p class="text-lg font-serif italic text-[#78350F]">{{ $settings->tagline }}</p>
            </header>

            <!-- Profil LapAs -->
            <section>
                <div class="bg-white border border-stone-200 p-8 sm:p-10">
                    <h2 class="font-serif text-2xl text-stone-900 mb-4">Profil LapAs</h2>
                    <p class="text-sm sm:text-base text-stone-700 leading-relaxed whitespace-pre-line">
                        {{ $settings->about_profile ?? 'Profil belum diatur.' }}
                    </p>
                </div>
            </section>

            <!-- Visi, Misi, Tujuan -->
            <section class="bg-white border border-stone-200 p-8 sm:p-10 space-y-8">
                <div>
                    <h2 class="font-serif text-2xl text-stone-900 mb-3">Visi</h2>
                    <p class="text-base text-stone-700 leading-relaxed whitespace-pre-line">
                        {{ $settings->vision ?? 'Visi belum diatur.' }}
                    </p>
                </div>

                <div class="pt-8 border-t border-stone-200">
                    <h2 class="font-serif text-2xl text-stone-900 mb-3">Misi</h2>
                    <p class="text-base text-stone-700 leading-relaxed whitespace-pre-line">
                        {{ $settings->mission ?? 'Misi belum diatur.' }}
                    </p>
                </div>

                <div class="pt-8 border-t border-stone-200">
                    <h2 class="font-serif text-2xl text-stone-900 mb-3">Tujuan</h2>
                    <p class="text-base text-stone-700 leading-relaxed whitespace-pre-line">
                        {{ $settings->goals ?? 'Tujuan belum diatur.' }}
                    </p>
                </div>
            </section>

            <!-- Profil Pendiri / Penulis -->
            <section class="bg-white border border-stone-200 p-8 sm:p-10">
                <p class="text-xs uppercase tracking-[0.2em] text-stone-500 mb-2">
                    Pemrakarsa & Penulis
                </p>
                <h2 class="font-serif text-2xl text-stone-900 mb-1">{{ $settings->founder_name ?? 'Nama Pendiri' }}</h2>
                <p class="text-sm text-[#14532D] font-medium mb-4">{{ $settings->founder_role ?? 'Peran' }}</p>
                <p class="text-base text-stone-700 leading-relaxed whitespace-pre-line max-w-3xl">
                    {{ $settings->founder_bio ?? 'Biografi pendiri belum diatur.' }}
                </p>
            </section>

            <!-- Kontak -->
            <section class="bg-[#111D16] text-stone-200 p-8 sm:p-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="space-y-2">
                    <h2 class="font-serif text-2xl text-white">Kontak Redaksi</h2>
                    <p class="text-sm text-stone-300">Email: {{ $settings->contact_email ?? '-' }}</p>
                    <p class="text-sm text-stone-300">WhatsApp: {{ $settings->contact_whatsapp ?? '-' }}</p>
                    <p class="text-xs text-stone-400">{{ $settings->contact_address ?? '-' }}</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('submission.create') }}" class="px-5 py-2.5 bg-white text-stone-900 text-sm font-medium hover:bg-stone-100 transition-colors">
                        Kirim Karya
                    </a>
                    <a href="{{ route('consultation.index') }}" class="px-5 py-2.5 border border-white/30 text-white text-sm font-medium hover:border-white transition-colors">
                        Konsultasi Hukum
                    </a>
                </div>
            </section>
        </div>
    </div>
@endsection