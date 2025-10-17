@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 bg-tickle-me-pink-500 text-white">
            <h1 class="text-2xl font-bold">Hasil Kuesioner: {{ $kuesioner->name }}</h1>
        </div>

        <div class="p-6">
            <div class="mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200">
                <h2 class="text-xl font-semibold mb-2">Skor Total: {{ $totalSkor }}</h2>
                
                @if($interpretasi)
                    <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <h3 class="text-lg font-medium text-blue-800 mb-2">Interpretasi Hasil</h3>
                        <div class="mb-2">
                            <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded font-medium">{{ $interpretasi->label }}</span>
                        </div>
                        <p class="text-blue-700">{{ $interpretasi->deskripsi }}</p>
                        
                        @if(isset($interpretasi->rekomendasi) && $interpretasi->rekomendasi)
                            <h4 class="text-md font-medium text-blue-800 mt-4 mb-1">Rekomendasi</h4>
                            <p class="text-blue-700">{{ $interpretasi->rekomendasi }}</p>
                        @endif
                    </div>
                @endif
            </div>

            <h3 class="text-lg font-semibold mb-4">Detail Jawaban</h3>
            
            <div class="space-y-4">
                @foreach($jawabanDetail as $index => $detail)
                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <h4 class="font-medium">{{ $index + 1 }}. {{ $detail['pertanyaan'] }}</h4>
                        <div class="mt-2 flex justify-between">
                            <span class="text-gray-700">Jawaban: {{ $detail['jawaban'] }}</span>
                            <span class="text-gray-700">Skor: {{ $detail['skor'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 flex justify-between">
                <a href="{{ url('/kuesioner') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md transition duration-150 ease-in-out">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Daftar Kuesioner
                </a>
                
                <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-md transition duration-150 ease-in-out">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Hasil
                </button>
            </div>
        </div>
    </div>
</div>
@endsection