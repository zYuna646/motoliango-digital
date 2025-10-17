@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Konsultasi</h1>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Ajukan pertanyaan dan dapatkan jawaban dari tim ahli kami.</p>
        </div>

        <!-- Action Button -->
        <div class="mb-6 flex justify-end">
            <a href="{{ route('konsultasi.create') }}" class="px-4 py-2 bg-tickle-me-pink-500 text-white rounded-md hover:bg-tickle-me-pink-600 transition-colors duration-200">
                <i class="fas fa-plus mr-1"></i> Buat Konsultasi Baru
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (count($konsultasis) > 0)
            <div class="bg-white shadow overflow-hidden sm:rounded-md mb-8">
                <ul class="divide-y divide-gray-200">
                    @foreach ($konsultasis as $konsultasi)
                        <li>
                            <div class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div class="flex flex-col">
                                        <p class="text-sm font-medium text-tickle-me-pink-600 truncate">
                                            #{{ $konsultasi->id }} - {{ $konsultasi->judul }}
                                        </p>
                                        <p class="flex items-center text-sm text-gray-500">
                                            <span>Dibuat: {{ $konsultasi->created_at->format('d M Y H:i') }}</span>
                                            @if (Auth::user()->isAdmin())
                                                <span class="mx-2">•</span>
                                                <span>Oleh: {{ $konsultasi->user->name }}</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $konsultasi->isOpen() ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }} mr-3">
                                            {{ $konsultasi->isOpen() ? 'Open' : 'Closed' }}
                                        </span>
                                        <a href="{{ route('konsultasi.show', $konsultasi) }}" class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-5 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Lihat
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            
            <div class="mt-8">
                {{ $konsultasis->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada konsultasi</h3>
                <p class="text-gray-500 mb-6">Klik tombol "Buat Konsultasi Baru" untuk memulai konsultasi pertama Anda.</p>
                <a href="{{ route('konsultasi.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tickle-me-pink-500 hover:bg-tickle-me-pink-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Konsultasi Baru
                </a>
            </div>
        @endif
    </div>
</div>
@endsection