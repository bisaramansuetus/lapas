@extends('layouts.admin')

@section('content')
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h2 class="font-serif text-3xl text-[#111827]">Tindak Lanjut Konsultasi</h2>
            <p class="text-[#475569]">Baca pesan dan perbarui status penanganan.</p>
        </div>
        <a href="{{ route('consultations.index') }}" class="text-sm font-medium text-gray-600 hover:text-black">&larr; Kembali ke Kotak Masuk</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Kolom Kiri: Detail Pesan (Read Only) -->
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white border border-[#CBD5E1] p-6 lg:p-8">
                <h3 class="text-xl font-serif text-[#111827] border-b pb-3 mb-5">{{ $consultation->topic }}</h3>
                
                <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                    <div>
                        <p class="text-gray-500 mb-1">Nama Pengirim</p>
                        <p class="font-medium">{{ $consultation->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">Tanggal Masuk</p>
                        <p class="font-medium">{{ $consultation->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">Email</p>
                        <p class="font-medium">{{ $consultation->email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">WhatsApp</p>
                        <p class="font-medium">{{ $consultation->whatsapp }}</p>
                    </div>
                </div>

                <div class="p-4 bg-[#F2F5F9] border border-[#CBD5E1] text-sm leading-relaxed whitespace-pre-line">
                    {{ $consultation->description }}
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Form Tindak Lanjut -->
        <div class="md:col-span-1">
            <form action="{{ route('consultations.update', $consultation->id) }}" method="POST" class="bg-white border border-[#CBD5E1] p-6 sticky top-24 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Status Penanganan</label>
                    <select name="status" class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D] bg-white font-medium">
                        <option value="baru" {{ $consultation->status == 'baru' ? 'selected' : '' }}>Baru Masuk</option>
                        <option value="ditinjau" {{ $consultation->status == 'ditinjau' ? 'selected' : '' }}>Sedang Ditinjau</option>
                        <option value="selesai" {{ $consultation->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Catatan Internal Admin</label>
                    <textarea name="admin_notes" rows="6" placeholder="Tulis ringkasan tanggapan atau catatan di sini..." class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D] text-sm">{{ $consultation->admin_notes }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Catatan ini hanya terlihat oleh admin.</p>
                </div>

                <button type="submit" class="w-full px-6 py-2.5 bg-[#162B4D] text-white font-medium hover:bg-[#0f1f38] transition-colors">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
@endsection