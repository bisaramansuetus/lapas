<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        // Validasi input
        $request->validate([
            'tagline' => 'required|string|max:255',
            'hero_headline' => 'required|string',
            'hero_subheadline' => 'required|string',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120', // Maks 5MB
        ]);

        $settings = SiteSetting::first();

        // Logika Upload Gambar
        if ($request->hasFile('hero_image')) {
            // Hapus gambar lama jika ada
            if ($settings->hero_image_url && file_exists(public_path('storage/' . $settings->hero_image_url))) {
                Storage::disk('public')->delete($settings->hero_image_url);
            }
            
            // Simpan gambar baru ke folder 'settings' di dalam storage public
            $path = $request->file('hero_image')->store('settings', 'public');
            $settings->hero_image_url = $path;
        }

        // Simpan teks
        $settings->tagline = $request->tagline;
        $settings->hero_headline = $request->hero_headline;
        $settings->hero_subheadline = $request->hero_subheadline;
        
        $settings->save();

        return back()->with('success', 'Pengaturan website berhasil diperbarui!');
    }
}