@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Hasil Kuesioner: {{ $kuesioner->name }}</h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="display-4 font-weight-bold">{{ $totalSkor }}</div>
                        <p class="lead">Total Skor Anda</p>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Interpretasi Hasil</h5>
                        </div>
                        <div class="card-body">
                            <h4 class="mb-3">{{ $interpretasi->label }}</h4>
                            @if($interpretasi->deskripsi)
                            <p>{{ $interpretasi->deskripsi }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Ringkasan Jawaban</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Pertanyaan</th>
                                            <th>Jawaban Anda</th>
                                            <th>Skor</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($jawabanDetail as $jawaban)
                                        <tr>
                                            <td>{{ $jawaban['pertanyaan'] }}</td>
                                            <td>{{ $jawaban['jawaban'] }}</td>
                                            <td>{{ $jawaban['skor'] }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="bg-light">
                                            <th colspan="2" class="text-right">Total Skor:</th>
                                            <th>{{ $totalSkor }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('kuesioner.isi', $kuesioner->id) }}" class="btn btn-outline-primary">Isi Kuesioner Lagi</a>
                        <a href="{{ url('/') }}" class="btn btn-secondary">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection