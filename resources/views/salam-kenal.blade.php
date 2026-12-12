@extends('layouts.app')

@section('content')
    <div class="py-12 lg:py-16 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <header class="pb-8 mb-10 border-b border-stone-200 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-stone-500 mb-2 font-medium">
                        Ruang Ekspresi · Jejaring Komunitas
                    </p>
                    <h1 class="font-serif text-4xl text-stone-900 font-medium mb-3">Salam Kenal</h1>
                    <p class="text-base text-stone-600 max-w-2xl">
                        Mengenal lebih dekat para penulis, kontributor, perupa, dan pembaca yang ikut merawat
                        ruang literasi LapAs dari berbagai daerah di Indonesia.
                    </p>
                </div>
                <a href="{{ route('submission.create') }}" class="px-5 py-2.5 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors whitespace-nowrap shrink-0 self-start sm:self-auto">
                    Kirim Karya / Perkenalan
                </a>
            </header>

            @if($contributors->isEmpty())
                <!-- Tampilan Jika Kosong -->
                <div class="bg-white border border-stone-200 p-12 text-center">
                    <h2 class="font-serif text-2xl text-stone-900 mb-2">Belum Ada Profil Dipublikasikan</h2>
                    <p class="text-stone-600 mb-4">Perkenalkan diri Anda atau kirimkan karya melalui formulir Ruang Ekspresi.</p>
                    <a href="{{ route('submission.create') }}" class="inline-block px-5 py-2.5 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors">Kirim Karya</a>
                </div>
            @else
                <!-- Grid Kontributor -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($contributors as $person)
                        <article class="bg-white border border-stone-200 p-8 flex flex-col justify-between">
                            <div>
                                <!-- Foto & Info Utama -->
                                <div class="flex items-center gap-4 mb-5">
                                    <div class="w-16 h-16 bg-stone-100 border border-stone-200 overflow-hidden shrink-0">
                                        @if($person->avatar_url)
                                            <img src="{{ asset('storage/' . $person->avatar_url) }}" alt="{{ $person->name }}" class="w-full h-full object-cover">
                                        @else
                                            <!-- Placeholder jika tidak ada foto -->
                                            <div class="w-full h-full flex items-center justify-center text-stone-400">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h2 class="font-serif text-xl text-stone-900 truncate">{{ $person->name }}</h2>
                                        <p class="text-xs text-[#14532D] font-medium mt-0.5 truncate">{{ $person->role ?? 'Sahabat LapAs' }}</p>
                                        <p class="text-xs text-stone-500 mt-0.5 truncate">{{ $person->city ?? 'Indonesia' }}</p>
                                    </div>
                                </div>

                                <!-- Biografi -->
                                <p class="text-sm text-stone-600 leading-relaxed mb-5 line-clamp-4">{{ $person->bio }}</p>
                            </div>

                            <!-- Kutipan -->
                            @if($person->quote)
                                <blockquote class="font-serif italic text-xs text-stone-500 pt-4 border-t border-stone-100">
                                    &ldquo;{{ $person->quote }}&rdquo;
                                </blockquote>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection