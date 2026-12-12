@extends('layouts.app')

@section('content')
    <div class="py-12 lg:py-16 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <header class="pb-10 mb-12 border-b border-stone-200 max-w-3xl">
                <div class="inline-flex items-center gap-2 text-xs uppercase tracking-[0.2em] text-[#172554] mb-3 font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                    <span>Edukasi & Literasi Hukum</span>
                </div>
                <h1 class="font-serif text-4xl text-stone-900 font-medium mb-4">
                    Ruang Edukasi & Konsultasi Hukum
                </h1>
                <p class="text-base text-stone-600 leading-relaxed">
                    LapAs menyediakan kanal edukasi hukum agar masyarakat memiliki pemahaman awal yang
                    jernih dan berimbang sebelum mengambil keputusan atau langkah hukum.
                </p>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                
                <!-- Kolom Kiri: Penjelasan, Disclaimer, Privasi -->
                <div class="lg:col-span-5 space-y-8">
                    <div>
                        <h2 class="font-serif text-2xl text-stone-900 mb-5">Bidang Edukasi Layanan</h2>
                        <div class="space-y-4">
                            <div class="bg-white border border-stone-200 p-5">
                                <h3 class="font-serif text-lg text-stone-900 mb-1.5">Perdata & Perjanjian</h3>
                                <p class="text-sm text-stone-600 leading-relaxed">Pemahaman dasar mengenai surat perjanjian, wanprestasi, utang-piutang, dan penyelesaian sengketa secara musyawarah.</p>
                            </div>
                            <div class="bg-white border border-stone-200 p-5">
                                <h3 class="font-serif text-lg text-stone-900 mb-1.5">Hukum Keluarga & Waris</h3>
                                <p class="text-sm text-stone-600 leading-relaxed">Edukasi umum seputar hak dan kewajiban dalam keluarga, pencatatan sipil, serta pembagian waris.</p>
                            </div>
                            <div class="bg-white border border-stone-200 p-5">
                                <h3 class="font-serif text-lg text-stone-900 mb-1.5">Ketenagakerjaan & Usaha</h3>
                                <p class="text-sm text-stone-600 leading-relaxed">Pengenalan hak pekerja, kontrak kerja, serta etika kemitraan usaha kecil dan menengah.</p>
                            </div>
                            <div class="bg-white border border-stone-200 p-5">
                                <h3 class="font-serif text-lg text-stone-900 mb-1.5">Literasi Hukum & Mediasi</h3>
                                <p class="text-sm text-stone-600 leading-relaxed">Pemahaman prosedur pelaporan, hak warga negara, serta pendekatan damai sebelum menempuh jalur litigasi.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Disclaimer -->
                    <div class="bg-[#F4EFE6] border border-stone-300 p-6 space-y-3">
                        <div class="flex items-center gap-2 text-xs uppercase tracking-widest text-[#78350F] font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <span>Pernyataan Penyangkalan (Disclaimer)</span>
                        </div>
                        <p class="text-sm text-stone-700 leading-relaxed">
                            {{ $settings->legal_disclaimer ?? 'Seluruh informasi dan tanggapan pada kanal Konsultasi Hukum LapAs bersifat edukasi hukum umum, bukan merupakan nasihat hukum resmi.' }}
                        </p>
                        <p class="text-xs text-stone-600 leading-relaxed pt-2 border-t border-stone-300">
                            Penjadwalan tanggapan dilakukan oleh pengelola sesuai antrean telaah yang masuk.
                        </p>
                    </div>

                    <!-- Privasi -->
                    <div class="flex items-start gap-3 text-xs text-stone-600 bg-white border border-stone-200 p-5">
                        <svg class="w-4 h-4 text-[#14532D] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <p class="leading-relaxed">
                            Data konsultasi Anda disimpan secara privat dan <strong>hanya dapat diakses oleh admin berwenang</strong> untuk keperluan penelaahan. Pengunjung lain tidak dapat membaca pertanyaan Anda.
                        </p>
                    </div>
                </div>

                <!-- Kolom Kanan: Form -->
                <div class="lg:col-span-7">
                    @if(session('success'))
                        <!-- Tampilan Sukses -->
                        <div class="bg-white border border-stone-200 p-8 sm:p-12 text-center space-y-4 shadow-sm">
                            <svg class="w-11 h-11 text-[#14532D] mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <h2 class="font-serif text-2xl text-stone-900">Permohonan Konsultasi Diterima</h2>
                            <p class="text-sm text-stone-600 leading-relaxed max-w-md mx-auto">
                                Terima kasih, <strong>{{ session('ref_name') }}</strong>. Pesan konsultasi hukum Anda telah tercatat secara aman dengan nomor referensi 
                                <span class="font-mono text-xs bg-stone-100 px-2 py-0.5 border border-stone-200">{{ session('ref_id') }}</span>. 
                                Tim pengelola akan menelaah dan menghubungi Anda melalui kontak yang tercantum.
                            </p>
                            <div class="pt-4">
                                <a href="{{ route('consultation.index') }}" class="inline-block px-5 py-2.5 bg-[#14532D] text-white text-sm font-medium hover:bg-[#0F3D21] transition-colors">
                                    Kirim Pertanyaan Lain
                                </a>
                            </div>
                        </div>
                    @else
                        <!-- Form Konsultasi -->
                        <form action="{{ route('consultation.store') }}" method="POST" class="bg-white border border-stone-200 p-6 sm:p-10 space-y-6">
                            @csrf
                            
                            <div>
                                <h2 class="font-serif text-2xl text-stone-900 mb-1">Formulir Pengajuan Konsultasi</h2>
                                <p class="text-sm text-stone-500">Lengkapi data berikut dengan jujur dan ringkas.</p>
                            </div>

                            @if($errors->any())
                                <div class="p-4 bg-red-50 border border-red-200 text-sm text-red-800">
                                    <ul class="list-disc pl-5 space-y-1">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div>
                                <label class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Nama Lengkap *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama sesuai identitas atau panggilan" class="w-full px-3.5 py-2.5 border border-stone-300 text-sm focus:outline-none focus:border-[#14532D]">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Email *</label>
                                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full px-3.5 py-2.5 border border-stone-300 text-sm focus:outline-none focus:border-[#14532D]">
                                </div>
                                <div>
                                    <label class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Nomor WhatsApp *</label>
                                    <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="+62 812-xxxx-xxxx" class="w-full px-3.5 py-2.5 border border-stone-300 text-sm focus:outline-none focus:border-[#14532D]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Topik Hukum *</label>
                                <select name="topic" class="w-full px-3.5 py-2.5 border border-stone-300 text-sm bg-white focus:outline-none focus:border-[#14532D]">
                                    <option value="Perdata & Perjanjian" {{ old('topic') == 'Perdata & Perjanjian' ? 'selected' : '' }}>Perdata & Perjanjian</option>
                                    <option value="Hukum Keluarga & Waris" {{ old('topic') == 'Hukum Keluarga & Waris' ? 'selected' : '' }}>Hukum Keluarga & Waris</option>
                                    <option value="Ketenagakerjaan" {{ old('topic') == 'Ketenagakerjaan' ? 'selected' : '' }}>Ketenagakerjaan</option>
                                    <option value="Perlindungan Konsumen & Etika Digital" {{ old('topic') == 'Perlindungan Konsumen & Etika Digital' ? 'selected' : '' }}>Perlindungan Konsumen & Etika Digital</option>
                                    <option value="Pertanahan & Properti" {{ old('topic') == 'Pertanahan & Properti' ? 'selected' : '' }}>Pertanahan & Properti</option>
                                    <option value="Edukasi Hukum Umum Lainnya" {{ old('topic') == 'Edukasi Hukum Umum Lainnya' ? 'selected' : '' }}>Edukasi Hukum Umum Lainnya</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs uppercase tracking-wider text-stone-600 mb-2">Deskripsi Masalah *</label>
                                <textarea name="description" required rows="6" placeholder="Jelaskan kronologi singkat dan pertanyaan inti Anda (hindari mencantumkan kata sandi atau data perbankan rahasia)..." class="w-full px-3.5 py-2.5 border border-stone-300 text-sm leading-relaxed focus:outline-none focus:border-[#14532D]">{{ old('description') }}</textarea>
                            </div>

                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="consent_privacy" value="1" {{ old('consent_privacy') ? 'checked' : '' }} class="mt-1 w-4 h-4 accent-[#14532D]">
                                <span class="text-xs text-stone-600 leading-relaxed">
                                    Saya menyetujui pengolahan data kontak ini secara privat oleh admin LapAs dan memahami bahwa informasi yang diberikan bersifat <strong>edukasi hukum umum</strong>, bukan pengganti nasihat hukum profesional.
                                </span>
                            </label>

                            <button type="submit" class="w-full sm:w-auto px-7 py-3 bg-[#172554] text-white text-sm font-medium hover:bg-[#1E3A8A] transition-colors">
                                Kirim Permohonan Konsultasi
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection