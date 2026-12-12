@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h2 class="font-serif text-3xl text-[#111827]">Kotak Masuk Konsultasi</h2>
        <p class="text-[#475569]">Daftar pertanyaan hukum yang dikirim oleh pengunjung.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700">{{ session('success') }}</div>
    @endif

    <div class="bg-white border border-[#CBD5E1] overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F2F5F9] border-b border-[#CBD5E1] text-xs uppercase tracking-wider text-[#475569]">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Nama Pengirim</th>
                    <th class="px-4 py-3">Topik</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#CBD5E1]">
                @forelse($consultations as $con)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ $con->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 font-medium text-[#111827]">{{ $con->name }}</td>
                        <td class="px-4 py-3">{{ $con->topic }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs font-bold uppercase rounded-sm
                                {{ $con->status == 'baru' ? 'bg-red-100 text-red-700' : '' }}
                                {{ $con->status == 'ditinjau' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $con->status == 'selesai' ? 'bg-green-100 text-green-700' : '' }}">
                                {{ $con->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('consultations.edit', $con->id) }}" class="px-3 py-1.5 bg-blue-50 text-blue-600 border border-blue-200 hover:bg-blue-100 text-xs font-medium">Buka Pesan</a>
                                
                                <form id="delete-form-{{ $con->id }}" action="{{ route('consultations.destroy', $con->id) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                                <button type="button" onclick="openDeleteModal('delete-form-{{ $con->id }}', '{{ addslashes($con->name) }}')" class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 text-xs font-medium">Hapus</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-[#475569]">Belum ada pesan konsultasi yang masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-sm w-full p-6">
            <div class="flex items-center justify-center w-14 h-14 mx-auto bg-red-100 rounded-full mb-5">
                <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h3 class="text-xl font-serif text-center text-gray-900 mb-2">Hapus Konsultasi?</h3>
            <p class="text-sm text-center text-gray-500 mb-6">Anda akan menghapus pesan dari <br><strong class="text-gray-800" id="deleteArticleTitle"></strong><br>Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex justify-center gap-3">
                <button type="button" onclick="closeDeleteModal()" class="px-5 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded hover:bg-gray-200">Batal</button>
                <button type="button" id="confirmDeleteBtn" class="px-5 py-2.5 bg-red-600 text-white text-sm font-medium rounded hover:bg-red-700">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <script>
        let formToSubmit = null;
        function openDeleteModal(formId, title) {
            formToSubmit = document.getElementById(formId);
            document.getElementById('deleteArticleTitle').innerText = '"' + title + '"';
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            formToSubmit = null;
            document.getElementById('deleteModal').classList.add('hidden');
        }
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (formToSubmit) formToSubmit.submit();
        });
    </script>
@endsection