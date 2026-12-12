@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h2 class="font-serif text-3xl text-[#111827]">Tambah Artikel Baru</h2>
    </div>

    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-[#CBD5E1] p-6 lg:p-8 max-w-4xl space-y-5">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Judul Artikel</label>
                <input type="text" name="title" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Nama Penulis</label>
                <input type="text" name="author_name" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Rubrik / Kategori Utama</label>
                <select name="section" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D] bg-white">
                    <option value="berita">Berita</option>
                    <option value="artikel-opini">Artikel & Opini</option>
                    <option value="rohani">Rubrik Rohani</option>
                    <option value="motivasi">Motivasi</option>
                    <option value="puisi">Puisi</option>
                    <option value="seni-lukis">Seni Lukis</option>
                </select>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Label Kategori (Bebas)</label>
                <input type="text" name="category" placeholder="Contoh: Literasi Nasional" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]">
            </div>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Gambar Sampul (Opsional)</label>
            <input type="file" name="image" accept="image/*" class="block w-full text-sm text-[#475569] file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-medium file:bg-[#162B4D] file:text-white cursor-pointer">
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Ringkasan (Summary)</label>
            <textarea name="summary" rows="2" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]"></textarea>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Isi Konten Lengkap</label>
            <textarea name="content" rows="8" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]"></textarea>
        </div>

        <div class="pt-4 border-t border-[#CBD5E1] flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-[#162B4D] text-white font-medium hover:bg-[#0f1f38]">Simpan Artikel</button>
            <a href="{{ route('articles.index') }}" class="px-6 py-2.5 bg-gray-200 text-gray-800 font-medium hover:bg-gray-300">Batal</a>
        </div>
    </form>
@endsection