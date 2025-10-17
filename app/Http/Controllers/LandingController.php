<?php

namespace App\Http\Controllers;

use App\Models\Edukasi;
use App\Models\Kuesioner;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Menampilkan halaman landing
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get latest 6 education content with their categories
        $latestEducations = Edukasi::with('category')->latest()->take(6)->get();
        
        // Get latest 6 videos
        $latestVideos = \App\Models\Video::latest()->take(6)->get();
        
        // Get latest 6 infographics
        $latestInfografis = \App\Models\Infografis::latest()->take(6)->get();
        
        // Get all questionnaires
        $kuesioners = Kuesioner::withCount('pertanyaans')->latest()->get();
        
        return view('welcome', compact('latestEducations', 'latestVideos', 'latestInfografis', 'kuesioners'));
    }

    /**
     * Menampilkan halaman daftar kuesioner
     *
     * @return \Illuminate\View\View
     */
    public function kuesionerIndex()
    {
        // Get all questionnaires with question count
        $kuesioners = Kuesioner::withCount('pertanyaans')->latest()->paginate(9);
        
        return view('kuesioner.index', compact('kuesioners'));
    }
}