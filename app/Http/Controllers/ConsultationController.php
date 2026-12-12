<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consultation;
use App\Models\SiteSetting;

class ConsultationController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        return view('consultation', compact('settings'));
    }

    public function store(Request $request)
    {
        // Validasi persis seperti di React
        $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:100',
            'whatsapp' => ['required', 'regex:/^\+?[0-9]{8,20}$/'], // Hanya angka dan opsional +
            'topic' => 'required|string|max:150',
            'description' => 'required|string|min:15',
            'consent_privacy' => 'accepted', // Wajib dicentang
        ], [
            'consent_privacy.accepted' => 'Anda wajib menyetujui pernyataan privasi sebelum mengirim.',
            'whatsapp.regex' => 'Mohon masukkan nomor WhatsApp yang valid (8–20 digit angka).'
        ]);

        $consultation = Consultation::create([
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'topic' => $request->topic,
            'description' => $request->description,
            'consent_privacy' => true,
            'status' => 'baru',
        ]);

        // Redirect dengan membawa nama dan ID sebagai referensi
        return redirect()->route('consultation.index')->with([
            'success' => true,
            'ref_name' => $consultation->name,
            'ref_id' => 'KONSUL-' . str_pad($consultation->id, 4, '0', STR_PAD_LEFT)
        ]);
    }
}