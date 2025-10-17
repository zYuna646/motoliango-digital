<?php

namespace App\Http\Controllers;

use App\Models\Kuesioner;
use Illuminate\Http\Request;

class KuesionerController extends Controller
{
    /**
     * Menampilkan daftar kuesioner
     */
    public function index()
    {
        $kuesioners = Kuesioner::withCount('pertanyaans')->latest()->paginate(12);
        return view('kuesioner.index', compact('kuesioners'));
    }

    /**
     * Tampilkan form untuk mengisi kuesioner
     */
    public function isiKuesioner(Kuesioner $kuesioner)
    {
        $kuesioner->load(['pertanyaans.pilihanJawabans']);
        return view('kuesioner.isi-kuesioner', compact('kuesioner'));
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
            $pilihan = \App\Models\PilihanJawaban::findOrFail($pilihanId);
            $pertanyaan = \App\Models\Pertanyaan::findOrFail($pertanyaanId);
            
            $totalSkor += $pilihan->skor;
            
            $jawabanDetail[] = [
                'pertanyaan' => $pertanyaan->pertanyaan,
                'jawaban' => $pilihan->jawaban,
                'skor' => $pilihan->skor
            ];
        }

        $interpretasi = $kuesioner->getInterpretasi($totalSkor);

        return view('kuesioner.hasil-kuesioner', compact('kuesioner', 'totalSkor', 'jawabanDetail', 'interpretasi'));
    }
}