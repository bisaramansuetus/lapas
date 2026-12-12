@extends('layouts.app')

@section('content')
    <div class="py-12 lg:py-16 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <header class="pb-8 mb-8 border-b border-stone-200">
                <p class="text-xs uppercase tracking-[0.2em] text-[#14532D] mb-2 font-medium">
                    Ruang Ekspresi · Partisipasi Publik
                </p>
                <h1 class="font-serif text-3xl sm:text-4xl text-stone-900 font-medium mb-3">
                    Kirim Karya ke LapAs
                </h1>
                <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                    Setiap karya puisi, seni lukis, esai reflektif, maupun perkenalan Salam Kenal yang
                    Anda kirim akan berstatus <strong>menunggu moderasi</strong> dan ditinjau oleh admin
                    sebelum ditampilkan di website.
                </p>
            </header>

            @if(session('success'))
                <!-- Tampilan Sukses (Sesuai React) -->
                <div class="bg-white border border-stone-200 p-8 sm:p-10 text-center space-y-4">
                    <svg class="w-10 h-10 text-[#14532D] mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h2 class="font-serif text-2xl text-stone-900">Karya Anda Berhasil Dikirim</h2>
                    <p class="text-sm text-stone-600 leading-relaxed max-w-md mx-auto">
                        Terima kasih telah berbagi karya di Ruang Ekspresi LapAs. Kiriman Anda saat ini
                        berstatus <strong>Menunggu Moderasi</strong> dan akan diperiksa oleh tim redaksi
                        sebelum diterbitkan.
                    </p>
                    <div class="pt-4 flex flex-wrap justify-center gap-4">
                        <a href="{{ route('submission.create') }}" class="px-5 py-2.5 border border-stone-300 text-sm font-medium text-stone-700 hover:border-[#14532D] transition-colors">
                            Kirim Karya Lain
                        </a>
                        <a href="{{ route('category.show', 'puisi') }}" class="px-5 py-2.5 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors">
                            Lihat Ruang Ekspresi
                        </a>
                    </div>
                </div>
            @else
                <!-- Form Kirim Karya -->
                <form action="{{ route('submission.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-stone-200 p-6 sm:p-10 space-y-6">
                    @csrf

                    @if($errors->any())
                        <div class="p-4 bg-red-50 border border-red-200 text-sm text-red-800">
                            <ul class="list-disc pl-5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Nama Lengkap / Nama Pena *</label>
                            <input type="text" name="submitter_name" value="{{ old('submitter_name') }}" required class="w-full px-3.5 py-2.5 border border-stone-300 text-sm focus:outline-none focus:border-[#14532D]" placeholder="Contoh: Ahmad Pratama">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Alamat Email (Privat untuk Redaksi) *</label>
                            <input type="email" name="submitter_email" value="{{ old('submitter_email') }}" required class="w-full px-3.5 py-2.5 border border-stone-300 text-sm focus:outline-none focus:border-[#14532D]" placeholder="nama@email.com">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Jenis Kiriman *</label>
                            <select id="type-select" name="type" class="w-full px-3.5 py-2.5 border border-stone-300 text-sm bg-white focus:outline-none focus:border-[#14532D]">
                                <option value="puisi" {{ old('type') == 'puisi' ? 'selected' : '' }}>Puisi</option>
                                <option value="seni-lukis" {{ old('type') == 'seni-lukis' ? 'selected' : '' }}>Seni Lukis</option>
                                <option value="tulisan" {{ old('type') == 'tulisan' ? 'selected' : '' }}>Tulisan / Refleksi</option>
                                <option value="salam-kenal" {{ old('type') == 'salam-kenal' ? 'selected' : '' }}>Profil Salam Kenal</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Kota / Asal Daerah</label>
                            <input type="text" name="city" value="{{ old('city') }}" class="w-full px-3.5 py-2.5 border border-stone-300 text-sm focus:outline-none focus:border-[#14532D]" placeholder="Contoh: Bandung, Surabaya, Makassar">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label id="label-title" class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Judul Karya *</label>
                            <input type="text" name="title" id="input-title" value="{{ old('title') }}" required class="w-full px-3.5 py-2.5 border border-stone-300 text-sm focus:outline-none focus:border-[#14532D]" placeholder="Tulis judul karya Anda">
                        </div>
                        <div>
                            <label id="label-category" class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Tema / Kategori</label>
                            <input type="text" name="category" id="input-category" value="{{ old('category') }}" class="w-full px-3.5 py-2.5 border border-stone-300 text-sm focus:outline-none focus:border-[#14532D]" placeholder="Contoh: Spiritualitas, Alam, Harapan">
                        </div>
                    </div>

                    <div>
                        <label id="label-content" class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Isi Karya *</label>
                        <textarea name="content" id="input-content" required rows="7" class="w-full px-3.5 py-2.5 border border-stone-300 text-sm leading-relaxed focus:outline-none focus:border-[#14532D]" placeholder="Tuliskan naskah puisi, deskripsi karya seni, atau cerita perkenalan Anda...">{{ old('content') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Unggah Gambar Karya / Foto Profil (Opsional)</label>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <input type="file" name="image" accept="image/*" class="block w-full text-sm text-stone-600 file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-medium file:bg-[#FBF9F5] file:text-stone-700 hover:file:border-[#14532D] file:border file:cursor-pointer">
                        </div>
                        <p class="text-xs text-stone-500 mt-2">Biarkan kosong jika tidak ada gambar. Maks. 2MB.</p>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Biografi Singkat Pengirim (Opsional)</label>
                        <textarea name="bio" rows="2" class="w-full px-3.5 py-2.5 border border-stone-300 text-sm focus:outline-none focus:border-[#14532D]" placeholder="Ceritakan sedikit tentang minat literasi atau seni Anda...">{{ old('bio') }}</textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-between gap-4 flex-col sm:flex-row">
                        <p class="text-xs text-stone-500">
                            Email Anda dijaga kerahasiaannya dan hanya dilihat oleh admin redaksi.
                        </p>
                        <button type="submit" class="px-6 py-3 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors whitespace-nowrap">
                            Kirim untuk Moderasi
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <!-- Script untuk membuat Label Dinamis seperti di React -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const typeSelect = document.getElementById('type-select');
            const labelTitle = document.getElementById('label-title');
            const inputTitle = document.getElementById('input-title');
            const labelCategory = document.getElementById('label-category');
            const inputCategory = document.getElementById('input-category');
            const labelContent = document.getElementById('label-content');
            const inputContent = document.getElementById('input-content');

            function updateLabels() {
                const type = typeSelect.value;

                if (type === 'salam-kenal') {
                    labelTitle.innerText = 'Kutipan Singkat / Moto Hidup *';
                    inputTitle.placeholder = 'Contoh: Menulis adalah doa yang paling jujur...';
                    
                    labelCategory.innerText = 'Profesi / Peran';
                    inputCategory.placeholder = 'Contoh: Pembaca & Guru Sastra';
                    
                    labelContent.innerText = 'Perkenalan Diri Anda *';
                    inputContent.placeholder = 'Ceritakan latar belakang dan minat Anda...';
                } else if (type === 'seni-lukis') {
                    labelTitle.innerText = 'Judul Karya *';
                    inputTitle.placeholder = 'Tulis judul lukisan Anda';
                    
                    labelCategory.innerText = 'Tema / Kategori';
                    inputCategory.placeholder = 'Contoh: Alam, Abstrak, Spiritual';
                    
                    labelContent.innerText = 'Deskripsi Karya & Makna Lukisan *';
                    inputContent.placeholder = 'Jelaskan makna dan medium lukisan Anda...';
                } else {
                    labelTitle.innerText = 'Judul Karya *';
                    inputTitle.placeholder = 'Tulis judul karya Anda';
                    
                    labelCategory.innerText = 'Tema / Kategori';
                    inputCategory.placeholder = 'Contoh: Spiritualitas, Alam, Harapan';
                    
                    labelContent.innerText = 'Isi Karya *';
                    inputContent.placeholder = 'Tuliskan naskah puisi atau esai Anda...';
                }
            }

            // Jalankan saat pertama kali load, dan saat dropdown diubah
            updateLabels();
            typeSelect.addEventListener('change', updateLabels);
        });
    </script>
@endsection