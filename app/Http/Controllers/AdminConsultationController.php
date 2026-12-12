<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consultation;

class AdminConsultationController extends Controller
{
    // 1. Menampilkan daftar konsultasi
    public function index()
    {
        // Urutkan dari yang terbaru
        $consultations = Consultation::orderBy('created_at', 'desc')->get();
        return view('admin.consultations.index', compact('consultations'));
    }

    // 2. Menampilkan form tindak lanjut (baca pesan & ubah status)
    public function edit($id)
    {
        $consultation = Consultation::findOrFail($id);
        return view('admin.consultations.edit', compact('consultation'));
    }

    // 3. Memproses perubahan status dan catatan admin
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:baru,ditinjau,selesai',
            'admin_notes' => 'nullable|string',
        ]);

        $consultation = Consultation::findOrFail($id);
        
        $consultation->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        return redirect()->route('consultations.index')->with('success', 'Status konsultasi berhasil diperbarui!');
    }

    // 4. Menghapus data konsultasi
    public function destroy($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->delete();

        return redirect()->route('consultations.index')->with('success', 'Data konsultasi berhasil dihapus!');
    }
}
