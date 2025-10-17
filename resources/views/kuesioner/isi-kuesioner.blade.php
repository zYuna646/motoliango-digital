@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">{{ $kuesioner->name }}</h4>
                </div>
                <div class="card-body">
                    @if($kuesioner->description)
                    <div class="alert alert-info">
                        {{ $kuesioner->description }}
                    </div>
                    @endif

                    <form action="{{ route('kuesioner.hasil', $kuesioner->id) }}" method="POST">
                        @csrf
                        @foreach($kuesioner->pertanyaans as $index => $pertanyaan)
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <strong>Pertanyaan {{ $index + 1 }}</strong>
                            </div>
                            <div class="card-body">
                                <p class="mb-3">{{ $pertanyaan->pertanyaan }}</p>
                                
                                <div class="form-group">
                                    @foreach($pertanyaan->pilihanJawabans as $pilihan)
                                    <div class="custom-control custom-radio mb-2">
                                        <input type="radio" id="pilihan_{{ $pertanyaan->id }}_{{ $pilihan->id }}" 
                                               name="jawaban[{{ $pertanyaan->id }}]" 
                                               value="{{ $pilihan->id }}" 
                                               class="custom-control-input" required>
                                        <label class="custom-control-label" for="pilihan_{{ $pertanyaan->id }}_{{ $pilihan->id }}">
                                            {{ $pilihan->jawaban }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Kirim Jawaban</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection