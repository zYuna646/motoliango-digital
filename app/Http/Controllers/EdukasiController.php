<?php

namespace App\Http\Controllers;

use App\Models\Edukasi;
use App\Models\EducationCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EdukasiController extends Controller
{
    /**
     * Display a listing of the resource for admin.
     */
    public function index()
    {
        $edukasis = Edukasi::latest()->paginate(10);
        return view('admin.edukasi.index', compact('edukasis'));
    }

    /**
     * Display a listing of the resource for public.
     */
    public function publicIndex(Request $request)
    {
        $query = Edukasi::with('category')->latest();
        
        // Filter by search term
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('content', 'like', "%{$searchTerm}%")
                  ->orWhere('excerpt', 'like', "%{$searchTerm}%");
            });
        }
        
        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->whereNotNull('education_category_id')
                  ->where('education_category_id', $request->category);
        }
        
        $educations = $query->paginate(9);
        $categories = EducationCategory::all();
        
        return view('edukasi.index', compact('educations', 'categories'));
    }

    /**
     * Display the specified resource for public.
     */
    public function publicShow(Edukasi $edukasi)
    {
        // Get related educations from the same category if category exists
        $relatedEducations = collect();
        
        if ($edukasi->education_category_id) {
            $relatedEducations = Edukasi::where('education_category_id', $edukasi->education_category_id)
                ->where('id', '!=', $edukasi->id)
                ->latest()
                ->take(4)
                ->get();
        } else {
            // If no category, just get latest educations
            $relatedEducations = Edukasi::where('id', '!=', $edukasi->id)
                ->latest()
                ->take(4)
                ->get();
        }
            
        return view('edukasi.show', compact('edukasi', 'relatedEducations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = EducationCategory::all();
        return view('admin.edukasi.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'education_category_id' => 'required|exists:education_categories,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'content', 'excerpt', 'education_category_id']);
        
        // Generate excerpt if not provided
        if (empty($data['excerpt'])) {
            $data['excerpt'] = Str::limit(strip_tags($data['content']), 150);
        }
        
        if ($request->hasFile('cover')) {
            $coverFile = $request->file('cover');
            $coverName = time() . '_' . $coverFile->getClientOriginalName();
            $coverFile->move(public_path('uploads/edukasi/covers'), $coverName);
            $data['cover'] = 'uploads/edukasi/covers/' . $coverName;
        }
        
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/edukasi/images'), $imageName);
                $images[] = 'uploads/edukasi/images/' . $imageName;
            }
            $data['images'] = $images;
        }

        Edukasi::create($data);
        
        return redirect()->route('admin.edukasi.index')->with('success', 'Edukasi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Edukasi $edukasi)
    {
        return view('admin.edukasi.show', compact('edukasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Edukasi $edukasi)
    {
        $categories = EducationCategory::all();
        return view('admin.edukasi.edit', compact('edukasi', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Edukasi $edukasi)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'education_category_id' => 'required|exists:education_categories,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'content', 'excerpt', 'education_category_id']);
        
        // Generate excerpt if not provided
        if (empty($data['excerpt'])) {
            $data['excerpt'] = Str::limit(strip_tags($data['content']), 150);
        }
        
        if ($request->hasFile('cover')) {
            // Hapus cover lama jika ada
            if ($edukasi->cover && file_exists(public_path($edukasi->cover))) {
                unlink(public_path($edukasi->cover));
            }
            
            $coverFile = $request->file('cover');
            $coverName = time() . '_' . $coverFile->getClientOriginalName();
            $coverFile->move(public_path('uploads/edukasi/covers'), $coverName);
            $data['cover'] = 'uploads/edukasi/covers/' . $coverName;
        }
        
        if ($request->hasFile('images')) {
            // Hapus gambar lama jika ada
            if ($edukasi->images) {
                foreach ($edukasi->images as $oldImage) {
                    if (file_exists(public_path($oldImage))) {
                        unlink(public_path($oldImage));
                    }
                }
            }
            
            $images = [];
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/edukasi/images'), $imageName);
                $images[] = 'uploads/edukasi/images/' . $imageName;
            }
            $data['images'] = $images;
        }

        $edukasi->update($data);
        
        return redirect()->route('admin.edukasi.index')->with('success', 'Edukasi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Edukasi $edukasi)
    {
        // Hapus cover jika ada
        if ($edukasi->cover && file_exists(public_path($edukasi->cover))) {
            unlink(public_path($edukasi->cover));
        }
        
        // Hapus gambar jika ada
        if ($edukasi->images) {
            foreach ($edukasi->images as $image) {
                if (file_exists(public_path($image))) {
                    unlink(public_path($image));
                }
            }
        }
        
        $edukasi->delete();
        
        return redirect()->route('admin.edukasi.index')->with('success', 'Edukasi berhasil dihapus');
    }
}
