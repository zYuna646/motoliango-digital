<?php

namespace App\Http\Controllers;

use App\Models\EducationCategory;
use Illuminate\Http\Request;

class EducationCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = EducationCategory::latest()->paginate(10);
        return view('admin.education-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.education-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        EducationCategory::create($request->all());

        return redirect()->route('admin.education-categories.index')
            ->with('success', 'Kategori edukasi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EducationCategory $educationCategory)
    {
        return view('admin.education-categories.show', compact('educationCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EducationCategory $educationCategory)
    {
        return view('admin.education-categories.edit', compact('educationCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EducationCategory $educationCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $educationCategory->update($request->all());

        return redirect()->route('admin.education-categories.index')
            ->with('success', 'Kategori edukasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EducationCategory $educationCategory)
    {
        $educationCategory->delete();

        return redirect()->route('admin.education-categories.index')
            ->with('success', 'Kategori edukasi berhasil dihapus.');
    }

}
