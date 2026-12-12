<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\Article;
use App\Models\Contributor;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminSubmissionController extends Controller
{
    public function index()
    {
        $submissions = Submission::orderBy('created_at', 'desc')->get();
        return view('admin.submissions.index', compact('submissions'));
    }

    // Fungsi untuk menyetujui karya
    public function approve($id)
    {
        $submission = Submission::findOrFail($id);
        $submission->update(['status' => 'approved']);

        // Jika kiriman berupa SALAM KENAL, buat Profil Kontributor
        if ($submission->type === 'salam-kenal') {
            Contributor::create([
                'name' => $submission->submitter_name,
                'role' => $submission->category ?? 'Sahabat LapAs',
                'city' => $submission->city ?? 'Indonesia',
                'bio' => $submission->bio ?? $submission->content,
                'quote' => $submission->title,
                'avatar_url' => $submission->image_url,
                'status' => 'published',
            ]);
        } 
        // Jika PUISI / TULISAN / SENI LUKIS, buat Artikel Baru
        else {
            $section = 'artikel-opini'; // Default
            if ($submission->type === 'puisi') $section = 'puisi';
            if ($submission->type === 'seni-lukis') $section = 'seni-lukis';

            Article::create([
                'title' => $submission->title,
                'slug' => Str::slug($submission->title) . '-' . time(),
                'section' => $section,
                'category' => $submission->category ?? 'Karya Pembaca',
                'author_name' => $submission->submitter_name,
                'image_url' => $submission->image_url,
                'summary' => Str::limit($submission->content, 150),
                'content' => $submission->content,
                'status' => 'published',
                'published_at' => now(),
                'featured' => false,
                'medium' => $submission->type === 'seni-lukis' ? 'Karya Kiriman Pembaca' : null,
            ]);
        }

        return back()->with('success', 'Karya berhasil disetujui dan dipublikasikan!');
    }

    // Fungsi untuk menolak karya
    public function reject($id)
    {
        $submission = Submission::findOrFail($id);
        $submission->update(['status' => 'rejected']);
        
        return back()->with('success', 'Karya telah ditolak dan tidak akan dipublikasikan.');
    }

    // Fungsi Hapus
    public function destroy($id)
    {
        $submission = Submission::findOrFail($id);
        
        // Hapus gambar jika ada
        if ($submission->image_url && Storage::disk('public')->exists($submission->image_url)) {
            Storage::disk('public')->delete($submission->image_url);
        }
        
        $submission->delete();
        return back()->with('success', 'Data kiriman berhasil dihapus permanen.');
    }
}
