<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use App\Models\KomentarKonsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KonsultasiController extends Controller
{
    public function index()
    {
        $konsultasis = Konsultasi::with('user')->latest()->paginate(10);
        return view('admin.konsultasi.index', compact('konsultasis'));
    }

    public function show(Konsultasi $konsultasi)
    {
        $user = Auth::user();
        
        // Admin bisa melihat semua konsultasi
        if (!$user->isAdmin()) {
            abort(403);
        }
        
        $konsultasi->load(['user', 'komentarKonsultasis.user', 'closedBy']);
        
        return view('admin.konsultasi.show', compact('konsultasi'));
    }

    public function close(Konsultasi $konsultasi)
    {
        $konsultasi->closed_at = now();
        $konsultasi->closed_by = Auth::id();
        $konsultasi->save();

        return redirect()->back()->with('success', 'Konsultasi berhasil ditutup.');
    }

    public function reopen(Konsultasi $konsultasi)
    {
        $konsultasi->closed_at = null;
        $konsultasi->closed_by = null;
        $konsultasi->save();

        return redirect()->back()->with('success', 'Konsultasi berhasil dibuka kembali.');
    }

    public function storeKomentar(Request $request, Konsultasi $konsultasi)
    {
        $request->validate([
            'komentar' => 'required|string'
        ]);

        $komentar = new KomentarKonsultasi();
        $komentar->konsultasi_id = $konsultasi->id;
        $komentar->user_id = Auth::id();
        $komentar->komentar = $request->komentar;
        $komentar->is_admin_reply = true;
        $komentar->save();

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan.');
    }
}