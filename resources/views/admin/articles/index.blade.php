@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="font-serif text-3xl text-[#111827]">Artikel & Berita</h2>
            <p class="text-[#475569]">Kelola semua konten tulisan Anda di sini.</p>
        </div>
        <a href="{{ route('articles.create') }}" class="px-4 py-2 bg-[#162B4D] text-white font-medium hover:bg-[#0f1f38]">
            + Tambah Artikel
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700">{{ session('success') }}</div>
    @endif

    <div class="bg-white border border-[#CBD5E1] overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F2F5F9] border-b border-[#CBD5E1] text-xs uppercase tracking-wider text-[#475569]">
                <tr>
                    <th class="px-4 py-3">Gambar</th>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Rubrik</th>
                    <th class="px-4 py-3">Penulis</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#CBD5E1]">
                @forelse($articles as $art)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            @if($art->image_url)
                                <img src="{{ asset('storage/' . $art->image_url) }}" class="w-16 h-12 object-cover border">
                            @else
                                <span class="text-xs text-gray-400">Tidak ada</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium text-[#111827]">{{ $art->title }}</td>
                        <td class="px-4 py-3 capitalize">{{ $art->section }}</td>
                        <td class="px-4 py-3">{{ $art->author_name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <!-- TAMBAHKAN TOMBOL INI -->
                                <a href="{{ route('article.show', $art->slug) }}" target="_blank" class="px-3 py-1.5 bg-green-50 text-green-700 border border-green-200 hover:bg-green-100 text-xs font-medium">
                                    Lihat
                                </a>
                                <!-- Tombol Edit -->
                                <a href="{{ route('articles.edit', $art->id) }}" class="px-3 py-1.5 bg-blue-50 text-blue-600 border border-blue-200 hover:bg-blue-100 transition-colors text-xs font-medium">
                                    Edit
                                </a>

                                <!-- Form Hapus (Disembunyikan, hanya untuk menampung data) -->
                                <form id="delete-form-{{ $art->id }}" action="{{ route('articles.destroy', $art->id) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>

                                <!-- Tombol Pemicu Modal -->
                                <button type="button" onclick="openDeleteModal('delete-form-{{ $art->id }}', '{{ addslashes($art->title) }}')" class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 transition-colors text-xs font-medium">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-[#475569]">Belum ada artikel. Silakan tambah baru.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

        <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-sm w-full p-6 transform transition-all scale-100">
            
            <div class="flex items-center justify-center w-14 h-14 mx-auto bg-red-100 rounded-full mb-5">
                <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>

            <h3 class="text-xl font-serif text-center text-gray-900 mb-2">Hapus Artikel?</h3>
            <p class="text-sm text-center text-gray-500 mb-6">
                Anda akan menghapus <br>
                <strong class="text-gray-800" id="deleteArticleTitle"></strong><br>
                Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="flex justify-center gap-3">
                <button type="button" onclick="closeDeleteModal()" class="px-5 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="button" id="confirmDeleteBtn" class="px-5 py-2.5 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700 transition-colors">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        let formToSubmit = null;

        function openDeleteModal(formId, articleTitle) {
            formToSubmit = document.getElementById(formId);
            document.getElementById('deleteArticleTitle').innerText = '"' + articleTitle + '"';
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            formToSubmit = null;
            document.getElementById('deleteModal').classList.add('hidden');
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (formToSubmit) {
                formToSubmit.submit(); // Kirim form hapus yang sesuai
            }
        });

        // Opsional: Tutup modal jika area gelap di luar kotak diklik
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>
@endsection