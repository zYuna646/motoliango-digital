<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    // Admin index
    public function index()
    {
        $videos = Video::latest()->paginate(9);
        return view('video.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.video.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'nullable|string',
            'file' => 'required|file|mimes:mp4,mov,avi|max:102400',
        ]);

        $data = $request->only(['name', 'content']);
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/videos'), $filename);
            $data['file'] = 'uploads/videos/' . $filename;
        }

        Video::create($data);

        return redirect()->route('admin.video.index')
            ->with('success', 'Video berhasil ditambahkan');
    }

    public function show(Video $video)
    {
        return view('video.show', compact('video'));
    }

    public function edit(Video $video)
    {
        return view('admin.video.edit', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'nullable|string',
            'file' => 'nullable|file|mimes:mp4,mov,avi|max:102400',
        ]);

        $data = $request->only(['name', 'content']);
        
        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($video->file && file_exists(public_path($video->file))) {
                unlink(public_path($video->file));
            }
            
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/videos'), $filename);
            $data['file'] = 'uploads/videos/' . $filename;
        }

        $video->update($data);

        return redirect()->route('admin.video.index')
            ->with('success', 'Video berhasil diperbarui');
    }

    public function destroy(Video $video)
    {
        // Hapus file jika ada
        if ($video->file && file_exists(public_path($video->file))) {
            unlink(public_path($video->file));
        }
        
        $video->delete();

        return redirect()->route('admin.video.index')
            ->with('success', 'Video berhasil dihapus');
    }
}
