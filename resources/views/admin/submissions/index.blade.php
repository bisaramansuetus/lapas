@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h2 class="font-serif text-3xl text-[#111827]">Moderasi Kiriman Karya</h2>
        <p class="text-[#475569]">Tinjau karya yang dikirim oleh pengunjung sebelum dipublikasikan.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700">{{ session('success') }}</div>
    @endif

    <div class="space-y-6">
        @forelse($submissions as $sub)
            <div class="bg-white border border-[#CBD5E1] p-6 flex flex-col md:flex-row gap-6">
                
                <!-- Gambar (Jika ada) -->
                @if($sub->image_url)
                    <div class="w-full md:w-48 shrink-0">
                        <img src="{{ asset('storage/' . $sub->image_url) }}" alt="Karya" class="w-full h-auto max-h-64 object-cover border border-[#CBD5E1]">
                    </div>
                @endif

                <!-- Detail Karya -->
                <div class="flex-1 flex flex-col">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#9A6F28]">{{ $sub->type }}</span>
                            <h3 class="font-serif text-2xl text-[#111827] mt-1">{{ $sub->title }}</h3>
                            <p class="text-sm text-[#475569]">Oleh: {{ $sub->submitter_name }} ({{ $sub->submitter_email }}) {{ $sub->city ? '· ' . $sub->city : '' }}</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-bold uppercase rounded-sm
                            {{ $sub->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $sub->status == 'approved' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $sub->status == 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ $sub->status }}
                        </span>
                    </div>

                    <div class="bg-[#F2F5F9] p-4 text-sm text-[#475569] my-4 flex-1 max-h-48 overflow-y-auto whitespace-pre-line border border-[#CBD5E1]">
                        {{ $sub->content }}
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex flex-wrap gap-3 mt-auto">
                        @if($sub->status == 'pending')
                            <form action="{{ route('submissions.approve', $sub->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-5 py-2 bg-[#162B4D] text-white text-sm font-medium hover:bg-[#0f1f38]">Setujui & Publikasikan</button>
                            </form>
                            <form action="{{ route('submissions.reject', $sub->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-5 py-2 bg-amber-100 text-amber-800 border border-amber-300 text-sm font-medium hover:bg-amber-200">Tolak Karya</button>
                            </form>
                        @endif

                        <!-- Tombol Hapus (Selalu Ada) -->
                        <!-- Form disembunyikan -->
                        <form id="delete-form-{{ $sub->id }}" action="{{ route('submissions.destroy', $sub->id) }}" method="POST" class="hidden">
                            @csrf 
                            @method('DELETE')
                        </form>
                        <!-- Tombol memanggil modal -->
                        <button type="button" onclick="openDeleteModal('delete-form-{{ $sub->id }}', '{{ addslashes($sub->title) }}')" class="px-4 py-2 bg-red-50 text-red-600 border border-red-200 text-sm font-medium hover:bg-red-100 transition-colors">
                            Hapus Permanen
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-[#CBD5E1] p-10 text-center text-[#475569]">
                Belum ada kiriman karya dari pengunjung.
            </div>
        @endforelse
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-sm w-full p-6 transform transition-all scale-100">
            
            <div class="flex items-center justify-center w-14 h-14 mx-auto bg-red-100 rounded-full mb-5">
                <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>

            <h3 class="text-xl font-serif text-center text-gray-900 mb-2">Hapus Kiriman Karya?</h3>
            <p class="text-sm text-center text-gray-500 mb-6">
                Anda akan menghapus karya berjudul <br>
                <strong class="text-gray-800" id="deleteItemTitle"></strong><br>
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

        function openDeleteModal(formId, title) {
            formToSubmit = document.getElementById(formId);
            // Mengisi teks judul ke dalam modal
            document.getElementById('deleteItemTitle').innerText = '"' + title + '"';
            // Menampilkan modal
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            formToSubmit = null;
            // Menyembunyikan modal
            document.getElementById('deleteModal').classList.add('hidden');
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (formToSubmit) {
                formToSubmit.submit(); // Mengirim form yang sesuai
            }
        });

        // Menutup modal jika area luar (background gelap) diklik
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>
@endsection