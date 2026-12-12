@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h2 class="font-serif text-3xl text-[#111827]">Edit Artikel</h2>
    </div>

    <!-- Form action mengarah ke rute update, dengan method PUT -->
    <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-[#CBD5E1] p-6 lg:p-8 max-w-4xl space-y-5">
        @csrf
        @method('PUT') <!-- Wajib untuk proses update di Laravel -->

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Judul Artikel</label>
                <input type="text" name="title" value="{{ $article->title }}" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Nama Penulis</label>
                <input type="text" name="author_name" value="{{ $article->author_name }}" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Rubrik / Kategori Utama</label>
                <select name="section" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D] bg-white">
                    <option value="berita" {{ $article->section == 'berita' ? 'selected' : '' }}>Berita</option>
                    <option value="artikel-opini" {{ $article->section == 'artikel-opini' ? 'selected' : '' }}>Artikel & Opini</option>
                    <option value="rohani" {{ $article->section == 'rohani' ? 'selected' : '' }}>Rubrik Rohani</option>
                    <option value="motivasi" {{ $article->section == 'motivasi' ? 'selected' : '' }}>Motivasi</option>
                    <option value="puisi" {{ $article->section == 'puisi' ? 'selected' : '' }}>Puisi</option>
                    <option value="seni-lukis" {{ $article->section == 'seni-lukis' ? 'selected' : '' }}>Seni Lukis</option>
                </select>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Label Kategori (Bebas)</label>
                <input type="text" name="category" value="{{ $article->category }}" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]">
            </div>
        </div>

        <div class="p-4 bg-[#F2F5F9] border border-[#CBD5E1]">
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Gambar Sampul</label>
            
            @if($article->image_url)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $article->image_url) }}" alt="Preview" class="h-32 object-cover border border-[#CBD5E1]">
                    <p class="text-xs text-gray-500 mt-1">Gambar saat ini</p>
                </div>
            @endif

            <input type="file" name="image" accept="image/*" class="block w-full text-sm text-[#475569] file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-medium file:bg-[#162B4D] file:text-white cursor-pointer">
            <p class="text-xs text-stone-500 mt-1">Biarkan kosong jika tidak ingin mengganti gambar. (Maks. 5MB)</p>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Ringkasan (Summary)</label>
            <textarea name="summary" rows="2" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]">{{ $article->summary }}</textarea>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Isi Konten Lengkap</label>
            <textarea name="content" rows="8" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]">{{ $article->content }}</textarea>
        </div>

        <div class="pt-4 border-t border-[#CBD5E1] flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-[#162B4D] text-white font-medium hover:bg-[#0f1f38]">Simpan Perubahan</button>
            <a href="{{ route('articles.index') }}" class="px-6 py-2.5 bg-gray-200 text-gray-800 font-medium hover:bg-gray-300">Batal</a>
        </div>
    </form>
@endsection