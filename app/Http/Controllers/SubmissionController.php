<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function create()
    {
        $settings = SiteSetting::first();
        return view('submit-work', compact('settings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'submitter_name' => 'required|string|max:100',
            'submitter_email' => 'required|email|max:100',
            'type' => 'required|in:puisi,seni-lukis,tulisan,salam-kenal',
            'title' => 'required|string|max:200',
            'content' => 'required|string|min:10',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('submissions', 'public');
        }

        Submission::create([
            'submitter_name' => $request->submitter_name,
            'submitter_email' => $request->submitter_email,
            'city' => $request->city,
            'type' => $request->type,
            'title' => $request->title,
            'category' => $request->category, // Tangkap kategori
            'content' => $request->content,
            'image_url' => $imagePath,
            'bio' => $request->bio, // Tangkap bio
            'status' => 'pending',
        ]);

        return redirect()->route('submission.create')->with('success', 'Karya berhasil dikirim!');
    }
}
