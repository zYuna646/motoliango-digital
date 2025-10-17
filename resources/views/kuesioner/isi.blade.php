@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 bg-tickle-me-pink-500 text-white">
            <h1 class="text-2xl font-bold">{{ $kuesioner->name }}</h1>
            @if($kuesioner->description)
                <p class="mt-2">{{ $kuesioner->description }}</p>
            @endif
        </div>

        <form action="{{ route('kuesioner.hasil', $kuesioner->id) }}" method="POST" class="p-6">
            @csrf
            
            @if($kuesioner->pertanyaans->isEmpty())
                <div class="text-center py-8">
                    <p class="text-gray-500">Belum ada pertanyaan untuk kuesioner ini.</p>
                </div>
            @else
                <div class="space-y-8">
                    @foreach($kuesioner->pertanyaans as $index => $pertanyaan)
                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                            <h3 class="text-lg font-semibold mb-3">{{ $index + 1 }}. {{ $pertanyaan->pertanyaan }}</h3>
                            
                            @if($pertanyaan->pilihanJawabans->isEmpty())
                                <p class="text-red-500">Belum ada pilihan jawaban.</p>
                            @else
                                <div class="space-y-3">
                                    @foreach($pertanyaan->pilihanJawabans as $pilihan)
                                        <div class="flex items-start">
                                            <input type="radio" 
                                                id="jawaban_{{ $pertanyaan->id }}_{{ $pilihan->id }}" 
                                                name="jawaban[{{ $pertanyaan->id }}]" 
                                                value="{{ $pilihan->id }}"
                                                class="mt-1 mr-3" 
                                                required>
                                            <label for="jawaban_{{ $pertanyaan->id }}_{{ $pilihan->id }}" class="text-gray-700">
                                                {{ $pilihan->jawaban }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    <button type="submit" class="w-full bg-tickle-me-pink-500 hover:bg-tickle-me-pink-600 text-white font-bold py-3 px-4 rounded focus:outline-none focus:shadow-outline transition duration-150 ease-in-out">
                        Kirim Jawaban
                    </button>
                </div>
            @endif
        </form>
    </div>
</div>
@endsection