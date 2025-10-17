<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InterpretasiHasil;
use App\Models\Kuesioner;
use App\Models\Pertanyaan;
use App\Models\PilihanJawaban;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KuesionerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kuesioners = Kuesioner::latest()->paginate(10);
        return view('admin.kuesioner.index', compact('kuesioners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kuesioner.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'pertanyaans' => 'required|array|min:1',
            'pertanyaans.*.pertanyaan' => 'required|string',
            'pertanyaans.*.urutan' => 'required|integer',
            'pertanyaans.*.pilihan' => 'required|array|min:1',
            'pertanyaans.*.pilihan.*.jawaban' => 'required|string',
            'pertanyaans.*.pilihan.*.skor' => 'required|integer',
            'interpretasi' => 'required|array|min:1',
            'interpretasi.*.skor_min' => 'required|integer',
            'interpretasi.*.skor_max' => 'required|integer',
            'interpretasi.*.label' => 'required|string',
            'interpretasi.*.deskripsi' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Buat kuesioner
            $kuesioner = Kuesioner::create([
                'name' => $request->name,
                'description' => $request->description,
            ]);

            // Buat pertanyaan dan pilihan jawaban
            foreach ($request->pertanyaans as $pertanyaanData) {
                $pertanyaan = Pertanyaan::create([
                    'kuesioner_id' => $kuesioner->id,
                    'pertanyaan' => $pertanyaanData['pertanyaan'],
                    'urutan' => $pertanyaanData['urutan'],
                ]);

                // Buat pilihan jawaban untuk pertanyaan ini
                if (isset($pertanyaanData['pilihan'])) {
                    foreach ($pertanyaanData['pilihan'] as $pilihanData) {
                        PilihanJawaban::create([
                            'pertanyaan_id' => $pertanyaan->id,
                            'jawaban' => $pilihanData['jawaban'],
                            'skor' => $pilihanData['skor'],
                        ]);
                    }
                }
            }

            // Buat interpretasi hasil
            foreach ($request->interpretasi as $interpretasiData) {
                InterpretasiHasil::create([
                    'kuesioner_id' => $kuesioner->id,
                    'skor_min' => $interpretasiData['skor_min'],
                    'skor_max' => $interpretasiData['skor_max'],
                    'label' => $interpretasiData['label'],
                    'deskripsi' => $interpretasiData['deskripsi'],
                ]);
            }

            DB::commit();
            return redirect()->route('admin.kuesioner.index')
                ->with('success', 'Kuesioner berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Kuesioner $kuesioner)
    {
        $kuesioner->load(['pertanyaans.pilihanJawabans', 'interpretasiHasils']);
        return view('admin.kuesioner.show', compact('kuesioner'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kuesioner $kuesioner)
    {
        $kuesioner->load(['pertanyaans.pilihanJawabans', 'interpretasiHasils']);
        return view('admin.kuesioner.edit', compact('kuesioner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kuesioner $kuesioner)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $kuesioner->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.kuesioner.index')
            ->with('success', 'Kuesioner berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kuesioner $kuesioner)
    {
        $kuesioner->delete();
        return redirect()->route('admin.kuesioner.index')
            ->with('success', 'Kuesioner berhasil dihapus');
    }

    /**
     * Tampilkan form untuk mengisi kuesioner
     */
    public function isiKuesioner(Kuesioner $kuesioner)
    {
        $kuesioner->load(['pertanyaans.pilihanJawabans']);
        return view('kuesioner.isi', compact('kuesioner'));
    }

    /**
     * Proses hasil kuesioner
     */
    public function hasilKuesioner(Request $request, Kuesioner $kuesioner)
    {
        $request->validate([
            'jawaban' => 'required|array',
            'jawaban.*' => 'required|exists:pilihan_jawabans,id',
        ]);

        $totalSkor = 0;
        $jawabanDetail = [];

        foreach ($request->jawaban as $pertanyaanId => $pilihanId) {
            $pilihan = PilihanJawaban::findOrFail($pilihanId);
            $pertanyaan = Pertanyaan::findOrFail($pertanyaanId);
            
            $totalSkor += $pilihan->skor;
            
            $jawabanDetail[] = [
                'pertanyaan' => $pertanyaan->pertanyaan,
                'jawaban' => $pilihan->jawaban,
                'skor' => $pilihan->skor
            ];
        }

        $interpretasi = $kuesioner->getInterpretasi($totalSkor);
        
        // Simpan jawaban user
        $userId = auth()->check() ? auth()->id() : null;
        
        \App\Models\JawabanKuesioner::create([
            'user_id' => $userId,
            'kuesioner_id' => $kuesioner->id,
            'total_skor' => $totalSkor,
            'detail_jawaban' => $jawabanDetail,
            'interpretasi_id' => $interpretasi ? $interpretasi->id : null
        ]);

        return view('kuesioner.hasil', compact('kuesioner', 'totalSkor', 'jawabanDetail', 'interpretasi'));
    }
    
    /**
     * Lihat hasil kuesioner
     */
    public function lihatHasil(Kuesioner $kuesioner)
    {
        // Jika user login, cari jawaban kuesioner terakhir
        if (auth()->check()) {
            $jawabanKuesioner = \App\Models\JawabanKuesioner::where('user_id', auth()->id())
                ->where('kuesioner_id', $kuesioner->id)
                ->latest()
                ->first();
                
            if ($jawabanKuesioner) {
                $totalSkor = $jawabanKuesioner->total_skor;
                $jawabanDetail = $jawabanKuesioner->detail_jawaban;
                $interpretasi = $jawabanKuesioner->interpretasi;
                
                return view('kuesioner.hasil', compact('kuesioner', 'totalSkor', 'jawabanDetail', 'interpretasi'));
            }
        }
        
        // Jika tidak ada jawaban, redirect ke halaman isi kuesioner
        return redirect()->route('kuesioner.isi', $kuesioner)->with('info', 'Silakan isi kuesioner terlebih dahulu');
    }
}
