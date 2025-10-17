@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Navigation and Actions -->
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('konsultasi.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
            <div class="flex space-x-2">
                @if (Auth::user()->isAdmin() && $konsultasi->isOpen())
                    <form action="{{ route('konsultasi.close', $konsultasi) }}" method="POST" class="inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-400" onclick="return confirm('Yakin ingin menutup konsultasi ini?')">
                            <i class="fas fa-lock mr-1"></i> Tutup Konsultasi
                        </button>
                    </form>
                @endif
                @if (Auth::user()->isAdmin() && $konsultasi->isClosed())
                    <form action="{{ route('konsultasi.reopen', $konsultasi) }}" method="POST" class="inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-400">
                            <i class="fas fa-unlock mr-1"></i> Buka Kembali
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif
        
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <!-- Consultation Details -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
            <div class="px-4 py-5 sm:px-6 bg-tickle-me-pink-500 text-white">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl leading-6 font-medium">{{ $konsultasi->judul }}</h3>
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $konsultasi->isOpen() ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $konsultasi->isOpen() ? 'Open' : 'Closed' }}
                    </span>
                </div>
                <p class="mt-1 max-w-2xl text-sm">
                    Dibuat oleh: 
                    @if($konsultasi->user->is_anonymous)
                        <span class="blur-sm select-none">{{ $konsultasi->user->name }}</span>
                    @else
                        {{ $konsultasi->user->name }}
                    @endif
                    pada {{ $konsultasi->created_at->format('d M Y H:i') }}
                </p>
                @if ($konsultasi->isClosed())
                    <p class="mt-1 max-w-2xl text-sm">
                        Ditutup oleh: {{ $konsultasi->closedBy->name ?? 'Admin' }} pada {{ $konsultasi->closed_at->format('d M Y H:i') }}
                    </p>
                @endif
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:p-6 bg-gray-50">
                <div class="prose max-w-none">
                    {!! nl2br(e($konsultasi->deskripsi)) !!}
                </div>
            </div>
            
            <!-- Admin Only: User Profile Details -->
            @if(Auth::user()->isAdmin())
                <div class="border-t border-gray-200 px-4 py-5 sm:p-6 bg-blue-50">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Detail Profil Pengguna <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Admin Only</span></h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Nama Lengkap:</p>
                            <p class="mt-1 text-sm text-gray-900">
                                @if($konsultasi->user->is_anonymous)
                                    <span class="blur-sm select-none">{{ $konsultasi->user->name }}</span>
                                @else
                                    {{ $konsultasi->user->name }}
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Email:</p>
                            <p class="mt-1 text-sm text-gray-900">
                                @if($konsultasi->user->is_anonymous)
                                    <span class="blur-sm select-none">{{ $konsultasi->user->email }}</span>
                                @else
                                    {{ $konsultasi->user->email }}
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Status Anonim:</p>
                            <p class="mt-1 text-sm">
                                @if($konsultasi->user->is_anonymous)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Aktif</span>
                                @else
                                    <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">Tidak Aktif</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Tanggal Bergabung:</p>
                            <p class="mt-1 text-sm text-gray-900">{{ $konsultasi->user->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Admin Only: User Questionnaire Details -->
                <div class="border-t border-gray-200 px-4 py-5 sm:p-6 bg-yellow-50">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Detail Kuesioner Pengguna <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full">Admin Only</span></h4>
                    
                    @php
                        $jawabanKuesioner = $konsultasi->user->jawabanKuesioners()->with(['kuesioner', 'interpretasi'])->latest()->first();
                    @endphp
                    
                    @if($jawabanKuesioner)
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Status Kuesioner:</p>
                                <p class="mt-1 text-sm">
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Sudah Diisi</span>
                                </p>
                            </div>
                            
                            <div>
                                <p class="text-sm font-medium text-gray-500">Tanggal Pengisian:</p>
                                <p class="mt-1 text-sm text-gray-900">{{ $jawabanKuesioner->created_at->format('d M Y') }}</p>
                            </div>
                            
                            <div>
                                <p class="text-sm font-medium text-gray-500">Skor:</p>
                                <p class="mt-1 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $jawabanKuesioner->total_skor >= 17 ? 'bg-green-100 text-green-800' : ($jawabanKuesioner->total_skor >= 12 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $jawabanKuesioner->total_skor }}
                                    </span>
                                </p>
                            </div>
                            
                            @if($jawabanKuesioner->interpretasi)
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Interpretasi:</p>
                                    <p class="mt-1 text-sm">
                                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-medium">
                                            {{ $jawabanKuesioner->interpretasi->label }}
                                        </span>
                                    </p>
                                    <p class="mt-1 text-sm text-gray-600">{{ $jawabanKuesioner->interpretasi->deskripsi }}</p>
                                </div>
                            @endif
                            
                            <div class="border-t border-gray-200 pt-4">
                                <p class="text-sm font-medium text-gray-500 mb-2">Jawaban Kuesioner:</p>
                                <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                                    <div class="space-y-4">
                                        @php
                                            $jawabans = App\Models\JawabanPertanyaan::where('jawaban_kuesioner_id', $jawabanKuesioner->id)
                                                ->with('pertanyaan')
                                                ->get();
                                        @endphp
                                        
                                        @if(count($jawabans) > 0)
                                            @foreach($jawabans as $jawaban)
                                                <div class="border-b border-gray-100 pb-3">
                                                    <p class="text-sm font-medium text-gray-700">{{ $jawaban->pertanyaan->pertanyaan }}</p>
                                                    <p class="mt-1 text-sm text-gray-900">{{ $jawaban->jawaban }}</p>
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="text-sm text-gray-700">Tidak ada jawaban kuesioner yang tersedia.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                            <p class="text-sm text-gray-700">Pengguna belum mengisi kuesioner.</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Discussion Section -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
            <div class="px-4 py-5 sm:px-6 bg-gray-100">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Diskusi</h3>
            </div>
            
            @if (count($konsultasi->komentarKonsultasis) > 0)
                <div class="divide-y divide-gray-200">
                    @foreach ($konsultasi->komentarKonsultasis as $komentar)
                        <div class="px-4 py-5 sm:px-6 {{ $komentar->is_admin_reply ? 'bg-blue-50' : 'bg-white' }}">
                            <div class="flex justify-between items-start">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div class="h-10 w-10 rounded-full bg-{{ $komentar->is_admin_reply ? 'blue' : 'gray' }}-200 flex items-center justify-center">
                                            <span class="text-{{ $komentar->is_admin_reply ? 'blue' : 'gray' }}-700 font-medium">{{ substr($komentar->user->name, 0, 1) }}</span>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">
                                            @if($komentar->user->is_anonymous)
                                                <span class="blur-sm select-none">{{ $komentar->user->name }}</span>
                                            @else
                                                {{ $komentar->user->name }}
                                            @endif
                                            @if ($komentar->is_admin_reply)
                                                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Admin</span>
                                            @endif
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $komentar->created_at->format('d M Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 text-sm text-gray-700 space-y-4">
                                {!! nl2br(e($komentar->komentar)) !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="px-4 py-5 sm:px-6 text-center">
                    <p class="text-gray-500">Belum ada diskusi untuk konsultasi ini.</p>
                </div>
            @endif
        </div>

        <!-- Comment Form -->
        @if ($konsultasi->isOpen())
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Tambahkan Komentar</h3>
                    <form action="{{ route('konsultasi.komentar.store', $konsultasi) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="komentar" class="block text-sm font-medium text-gray-700 mb-1">
                                Komentar <span class="text-red-500">*</span>
                            </label>
                            <textarea id="komentar" name="komentar" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400 @error('komentar') border-red-500 @enderror" placeholder="Tulis komentar Anda di sini..." required>{{ old('komentar') }}</textarea>
                            @error('komentar')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-tickle-me-pink-500 text-white rounded hover:bg-tickle-me-pink-600 focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400">
                                <i class="fas fa-paper-plane mr-1"></i> Kirim Komentar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            Konsultasi ini telah ditutup. Tidak dapat menambahkan komentar baru.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection