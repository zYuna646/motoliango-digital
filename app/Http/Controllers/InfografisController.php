<?php

namespace App\Http\Controllers;

use App\Models\Infografis;
use Illuminate\Http\Request;

class InfografisController extends Controller
{
    public function index()
    {
        $infografis = Infografis::latest()->paginate(9);
        return view('infografis.index', compact('infografis'));
    }

    public function create()
    {
        return view('admin.infografis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'nullable|string',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        $data = $request->only(['name', 'content']);
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/infografis'), $filename);
            $data['file'] = 'uploads/infografis/' . $filename;
        }

        Infografis::create($data);

        return redirect()->route('admin.infografis.index')
            ->with('success', 'Infografis berhasil ditambahkan');
    }

    public function show(Infografis $infografis)
    {
        return view('infografis.show', compact('infografis'));
    }

    public function edit(Infografis $infografi)
    {
        return view('admin.infografis.edit', compact('infografi'));
    }

    public function update(Request $request, Infografis $infografi)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        $data = $request->only(['name', 'content']);
        
        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($infografi->file && file_exists(public_path($infografi->file))) {
                unlink(public_path($infografi->file));
            }
            
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/infografis'), $filename);
            $data['file'] = 'uploads/infografis/' . $filename;
        }

        $infografi->update($data);

        return redirect()->route('admin.infografis.index')
            ->with('success', 'Infografis berhasil diperbarui');
    }

    public function destroy(Infografis $infografi)
    {
        // Hapus file jika ada
        if ($infografi->file && file_exists(public_path($infografi->file))) {
            unlink(public_path($infografi->file));
        }
        
        $infografi->delete();

        return redirect()->route('admin.infografis.index')
            ->with('success', 'Infografis berhasil dihapus');
    }
}
