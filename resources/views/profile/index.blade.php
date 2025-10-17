@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Profil Card -->
            <div class="md:col-span-1">
                <x-profile-card :user="Auth::user()">
                    <div class="flex flex-col space-y-2">
                        <a href="{{ route('profile.edit') }}" class="flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-tickle-me-pink-400 rounded-md hover:bg-tickle-me-pink-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tickle-me-pink-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                            </svg>
                            Edit Profil
                        </a>
                        <a href="{{ route('profile.password') }}" class="flex items-center justify-center px-4 py-2 text-sm font-medium text-tickle-me-pink-400 bg-white border border-tickle-me-pink-400 rounded-md hover:bg-tickle-me-pink-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tickle-me-pink-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                            Ubah Password
                        </a>
                    </div>
                </x-profile-card>
            </div>
            
            <!-- Informasi Profil -->
            <div class="md:col-span-2">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Profil</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Nama Lengkap</h3>
                                <p class="mt-1 text-sm text-gray-900">{{ Auth::user()->name }}</p>
                            </div>
                            
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Email</h3>
                                <p class="mt-1 text-sm text-gray-900">{{ Auth::user()->email }}</p>
                            </div>
                            
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Jenis DM</h3>
                                <p class="mt-1 text-sm text-gray-900">{{ Auth::user()->jenis_dm ?? 'Belum diisi' }}</p>
                            </div>
                            
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Status Hubungan</h3>
                                <p class="mt-1 text-sm text-gray-900">{{ Auth::user()->status_hubungan ?? 'Belum diisi' }}</p>
                            </div>
                            
                            @if(Auth::user()->bio)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Bio</h3>
                                <p class="mt-1 text-sm text-gray-900">{{ Auth::user()->bio }}</p>
                            </div>
                            @endif
                            
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Tanggal Bergabung</h3>
                                <p class="mt-1 text-sm text-gray-900">{{ Auth::user()->created_at->format('d F Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h2>
                        
                        <div class="space-y-4">
                            <!-- Contoh aktivitas, bisa disesuaikan dengan data sebenarnya -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="h-8 w-8 rounded-full bg-tickle-me-pink-100 flex items-center justify-center text-tickle-me-pink-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">Login terakhir</p>
                                    <p class="text-sm text-gray-500">{{ now()->format('d F Y, H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Riwayat Kuesioner -->
                <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold text-gray-800">Riwayat Kuesioner</h2>
                        </div>
                        
                        @php
                            $jawabanKuesioners = Auth::user()->jawabanKuesioners()->with(['kuesioner', 'interpretasi'])->latest()->get();
                        @endphp
                        
                        @if($jawabanKuesioners->count() > 0)
                            <div class="space-y-4">
                                @foreach($jawabanKuesioners as $jawaban)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h3 class="font-medium text-gray-900">{{ $jawaban->kuesioner->name }}</h3>
                                                <p class="text-sm text-gray-500">Diisi pada: {{ $jawaban->created_at->format('d F Y, H:i') }}</p>
                                            </div>
                                            <div>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $jawaban->total_skor >= 17 ? 'bg-green-100 text-green-800' : ($jawaban->total_skor >= 12 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                    Skor: {{ $jawaban->total_skor }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        @if($jawaban->interpretasi)
                                            <div class="mt-2">
                                                <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-medium">
                                                    {{ $jawaban->interpretasi->label }}
                                                </span>
                                                <p class="mt-1 text-sm text-gray-600">{{ $jawaban->interpretasi->deskripsi }}</p>
                                            </div>
                                        @endif
                                        
                                        <div class="mt-3 flex justify-end">
                                            <a href="{{ route('kuesioner.hasil', $jawaban->kuesioner_id) }}" class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-tickle-me-pink-700 bg-tickle-me-pink-100 hover:bg-tickle-me-pink-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tickle-me-pink-500">
                                                Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada kuesioner yang diisi</h3>
                                <p class="mt-1 text-sm text-gray-500">Mulai isi kuesioner untuk melihat hasilnya di sini.</p>
                                <div class="mt-6">
                                    <a href="{{ url('/kuesioner') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-tickle-me-pink-500 hover:bg-tickle-me-pink-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tickle-me-pink-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        Isi Kuesioner
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection