<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\KomentarKonsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KonsultasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $konsultasis = Konsultasi::with('user')
            ->when(!$user->isAdmin(), function ($query) use ($user) {
                return $query->where('user_id', $user->id);
            })
            ->latest()
            ->paginate(10);
            
        return view('konsultasi.index', compact('konsultasis'));
    }

    public function create()
    {
        return view('konsultasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        $konsultasi = Konsultasi::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status' => 'open',
        ]);

        return redirect()->route('konsultasi.show', $konsultasi)
            ->with('success', 'Konsultasi berhasil dibuat.');
    }

    public function show(Konsultasi $konsultasi)
    {
        $user = Auth::user();
        
        // Hanya admin atau pemilik konsultasi yang bisa melihat detail
        if (!$user->isAdmin() && $konsultasi->user_id !== $user->id) {
            abort(403);
        }
        
        $konsultasi->load(['user', 'komentarKonsultasis.user']);
        
        return view('konsultasi.show', compact('konsultasi'));
    }

    public function storeKomentar(Request $request, Konsultasi $konsultasi)
    {
        $request->validate([
            'komentar' => 'required|string',
        ]);

        $user = Auth::user();
        
        // Hanya admin atau pemilik konsultasi yang bisa menambah komentar
        if (!$user->isAdmin() && $konsultasi->user_id !== $user->id) {
            abort(403);
        }
        
        // Jika konsultasi sudah ditutup, tidak bisa menambah komentar
        if ($konsultasi->isClosed()) {
            return back()->with('error', 'Konsultasi ini sudah ditutup.');
        }

        KomentarKonsultasi::create([
            'konsultasi_id' => $konsultasi->id,
            'user_id' => $user->id,
            'komentar' => $request->komentar,
            'is_admin_reply' => $user->isAdmin(),
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function close(Konsultasi $konsultasi)
    {
        $user = Auth::user();
        
        // Hanya admin yang bisa menutup konsultasi
        if (!$user->isAdmin()) {
            abort(403);
        }
        
        $konsultasi->close($user->id);
        
        return back()->with('success', 'Konsultasi berhasil ditutup.');
    }

    public function reopen(Konsultasi $konsultasi)
    {
        $user = Auth::user();
        
        // Hanya admin yang bisa membuka kembali konsultasi
        if (!$user->isAdmin()) {
            abort(403);
        }
        
        $konsultasi->reopen();
        
        return back()->with('success', 'Konsultasi berhasil dibuka kembali.');
    }
}