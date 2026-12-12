@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h2 class="font-serif text-3xl text-[#111827]">Pengaturan Website</h2>
        <p class="text-[#475569]">Ubah teks sambutan dan gambar utama di halaman Beranda.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-[#CBD5E1] p-6 lg:p-8 max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <!-- Upload Gambar -->
        <div class="p-4 bg-[#F2F5F9] border border-[#CBD5E1] space-y-3">
            <label class="block text-xs uppercase tracking-wider text-[#475569] font-medium">Gambar Ilustrasi Beranda (Hero)</label>
            
            @if($settings->hero_image_url)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $settings->hero_image_url) }}" alt="Preview" class="h-32 object-cover border border-[#CBD5E1]">
                </div>
            @endif

            <input type="file" name="hero_image" accept="image/*" class="block w-full text-sm text-[#475569] file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-medium file:bg-[#162B4D] file:text-white hover:file:bg-[#0f1f38] cursor-pointer">
            <p class="text-xs text-[#475569]">Biarkan kosong jika tidak ingin mengubah gambar. (Maks. 5MB)</p>
        </div>

        <!-- Tagline -->
        <div>
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Tagline (Teks Kecil Atas)</label>
            <input type="text" name="tagline" value="{{ $settings->tagline }}" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:outline-none focus:border-[#162B4D]">
        </div>

        <!-- Headline -->
        <div>
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Headline Beranda</label>
            <textarea name="hero_headline" rows="2" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:outline-none focus:border-[#162B4D]">{{ $settings->hero_headline }}</textarea>
        </div>

        <!-- Subheadline -->
        <div>
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Subheadline Beranda</label>
            <textarea name="hero_subheadline" rows="3" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:outline-none focus:border-[#162B4D]">{{ $settings->hero_subheadline }}</textarea>
        </div>

        <div class="pt-4 border-t border-[#CBD5E1]">
            <button type="submit" class="px-6 py-2.5 bg-[#162B4D] text-white font-medium hover:bg-[#0f1f38] transition-colors">
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection