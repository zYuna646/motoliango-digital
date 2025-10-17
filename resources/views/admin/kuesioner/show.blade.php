@extends('layouts.dashboard')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-semibold text-gray-900">Detail Kuesioner</h1>
            <div class="flex space-x-3">
                <a href="{{ route('admin.kuesioner.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tickle-me-pink-500">
                    <svg class="-ml-1 mr-2 h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Kembali
                </a>
                <a href="{{ route('admin.kuesioner.edit', $kuesioner->id) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-tickle-me-pink-600 hover:bg-tickle-me-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tickle-me-pink-500">
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                    </svg>
                    Edit
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8 mt-6">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $kuesioner->name }}</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">{{ $kuesioner->description ?? '-' }}</p>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Jumlah Pertanyaan: {{ $kuesioner->pertanyaans->count() }}</p>
            </div>
            
            <div class="border-t border-gray-200">
                <dl>
                    <!-- Daftar Pertanyaan -->
                    <div class="bg-white px-4 py-5 sm:px-6">
                        <dt class="text-lg font-medium text-gray-900">Daftar Pertanyaan</dt>
                        <dd class="mt-4">
                            <div class="space-y-6">
                                @foreach($kuesioner->pertanyaans as $index => $pertanyaan)
                                <div class="bg-gray-50 shadow overflow-hidden sm:rounded-lg">
                                    <div class="px-4 py-3 border-b border-gray-200">
                                        <h4 class="text-md font-medium text-gray-700">Pertanyaan {{ $index + 1 }}</h4>
                                    </div>
                                    <div class="px-4 py-4">
                                        <p class="mb-4 text-gray-800">{{ $pertanyaan->pertanyaan }}</p>
                                        
                                        <div class="overflow-x-auto">
                                            <table class="min-w-full divide-y divide-gray-200">
                                                <thead>
                                                    <tr class="bg-gray-100">
                                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pilihan Jawaban</th>
                                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Skor</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    @foreach($pertanyaan->pilihanJawabans as $pIndex => $pilihan)
                                                    <tr>
                                                        <td class="px-4 py-2 text-sm text-gray-600">{{ $pIndex + 1 }}</td>
                                                        <td class="px-4 py-2 text-sm text-gray-600">{{ $pilihan->jawaban }}</td>
                                                        <td class="px-4 py-2 text-sm text-gray-600">{{ $pilihan->skor }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </dd>
                    </div>
                    
                    <!-- Interpretasi Hasil -->
                    <div class="bg-gray-50 px-4 py-5 sm:px-6">
                        <dt class="text-lg font-medium text-gray-900">Interpretasi Hasil</dt>
                        <dd class="mt-4">
                            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead>
                                            <tr class="bg-gray-100">
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rentang Skor</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Label</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($kuesioner->interpretasiHasils as $index => $interpretasi)
                                            <tr>
                                                <td class="px-4 py-3 text-sm text-gray-600">{{ $index + 1 }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-600">{{ $interpretasi->skor_min }} - {{ $interpretasi->skor_max }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-600">{{ $interpretasi->label }}</td>
                                                <td class="px-4 py-3 text-sm text-gray-600">{{ $interpretasi->deskripsi ?? '-' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </dd>
                    </div>
                    
                    <!-- Informasi Tambahan -->
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Dibuat pada</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ $kuesioner->created_at->format('d M Y H:i') }}
                        </dd>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Diperbarui pada</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ $kuesioner->updated_at->format('d M Y H:i') }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection