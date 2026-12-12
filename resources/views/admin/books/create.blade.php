@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h2 class="font-serif text-3xl text-[#111827]">Tambah Buku Baru</h2>
    </div>

    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-[#CBD5E1] p-6 lg:p-8 max-w-4xl space-y-5">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Judul Buku</label>
                <input type="text" name="title" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Nama Penulis</label>
                <input type="text" name="author_name" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]">
            </div>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Biografi Singkat Penulis</label>
            <textarea name="author_bio" rows="2" class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Harga (Rp)</label>
                <input type="number" name="price" value="0" min="0" required class="w-full px-3 py-2 border border-[#CBD5E1]">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Stok</label>
                <input type="number" name="stock" value="0" min="0" required class="w-full px-3 py-2 border border-[#CBD5E1]">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-[#CBD5E1] bg-white">
                    <option value="segera_hadir">Segera Hadir</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="habis">Habis</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Tanggal Peluncuran (Opsional)</label>
                <input type="text" name="launch_date" placeholder="Contoh: Desember 2026" class="w-full px-3 py-2 border border-[#CBD5E1]">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Link Pemesanan (Opsional)</label>
                <input type="url" name="order_link" placeholder="https://wa.me/..." class="w-full px-3 py-2 border border-[#CBD5E1]">
            </div>
        </div>

        <div class="p-4 bg-[#F2F5F9] border border-[#CBD5E1]">
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Gambar Sampul</label>
            <input type="file" name="cover" accept="image/*" class="block w-full text-sm text-[#475569] file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-medium file:bg-[#162B4D] file:text-white cursor-pointer">
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-[#475569] mb-1.5">Sinopsis</label>
            <textarea name="synopsis" rows="5" required class="w-full px-3 py-2 border border-[#CBD5E1] focus:border-[#162B4D]"></textarea>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="featured" id="featured" class="w-4 h-4 text-[#162B4D] border-[#CBD5E1] rounded">
            <label for="featured" class="text-sm text-[#475569]">Jadikan Buku Utama (Tampil di Beranda)</label>
        </div>

        <div class="pt-4 border-t border-[#CBD5E1] flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-[#162B4D] text-white font-medium hover:bg-[#0f1f38]">Simpan Buku</button>
            <a href="{{ route('books.index') }}" class="px-6 py-2.5 bg-gray-200 text-gray-800 font-medium hover:bg-gray-300">Batal</a>
        </div>
    </form>
@endsection