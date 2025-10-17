@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">
            <!-- Navigation -->
            <div class="flex justify-end mb-6">
                <a href="{{ route('konsultasi.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>

            <!-- Form Card -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 bg-tickle-me-pink-500 text-white">
                    <h3 class="text-xl leading-6 font-medium">Buat Konsultasi Baru</h3>
                    <p class="mt-1 max-w-2xl text-sm">Ajukan pertanyaan dan dapatkan jawaban dari tim ahli kami.</p>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <form method="POST" action="{{ route('konsultasi.store') }}">
                        @csrf

                        <div class="mb-6">
                            <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">
                                Judul Konsultasi <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400 @error('judul') border-red-500 @enderror" 
                                id="judul" 
                                name="judul" 
                                value="{{ old('judul') }}" 
                                placeholder="Masukkan judul konsultasi Anda"
                                required 
                                autofocus>
                            @error('judul')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">
                                Deskripsi Masalah <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400 @error('deskripsi') border-red-500 @enderror" 
                                id="deskripsi" 
                                name="deskripsi" 
                                rows="8" 
                                placeholder="Jelaskan masalah atau pertanyaan Anda secara detail"
                                required>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-sm text-gray-500">
                                Jelaskan masalah atau pertanyaan Anda secara detail untuk mendapatkan bantuan yang lebih baik.
                            </p>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-tickle-me-pink-500 text-white rounded-md hover:bg-tickle-me-pink-600 transition-colors duration-200">
                                <i class="fas fa-paper-plane mr-1"></i> Kirim Konsultasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection