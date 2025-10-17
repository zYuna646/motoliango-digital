@extends('layouts.dashboard')

@section('title', 'Detail User')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Detail User: {{ $user->name }}</h2>
        <div>
            <a href="{{ route('admin.users.edit', $user) }}" class="px-4 py-2 bg-tickle-me-pink text-white rounded-md hover:bg-opacity-90 transition-colors duration-200 mr-2">
                <i class="fas fa-edit mr-2"></i> Edit
            </a>
            <a href="{{ $user->role === 'admin' ? route('admin.users.admin') : route('admin.users.user') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">ID</h3>
                <p class="mt-1 text-base text-gray-900">{{ $user->id }}</p>
            </div>
            
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Nama</h3>
                <p class="mt-1 text-base text-gray-900">
                    @if($user->is_anonymous)
                        <span class="blur-sm select-none">{{ $user->name }}</span>
                    @else
                        {{ $user->name }}
                    @endif
                </p>
            </div>
            
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Email</h3>
                <p class="mt-1 text-base text-gray-900">
                    @if($user->is_anonymous)
                        <span class="blur-sm select-none">{{ $user->email }}</span>
                    @else
                        {{ $user->email }}
                    @endif
                </p>
            </div>
            
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Role</h3>
                <p class="mt-1">
                    @if($user->role === 'admin')
                        <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs">Admin</span>
                    @else
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">User</span>
                    @endif
                </p>
            </div>
        </div>
        
        <div>
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Status Anonim</h3>
                <p class="mt-1">
                    @if($user->is_anonymous)
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Aktif</span>
                    @else
                        <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-xs">Tidak Aktif</span>
                    @endif
                </p>
            </div>
            
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Tanggal Dibuat</h3>
                <p class="mt-1 text-base text-gray-900">{{ $user->created_at->format('d M Y, H:i') }}</p>
            </div>
            
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Terakhir Diperbarui</h3>
                <p class="mt-1 text-base text-gray-900">{{ $user->updated_at->format('d M Y, H:i') }}</p>
            </div>
            
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Jenis DM</h3>
                <p class="mt-1 text-base text-gray-900">
                    @if($user->jenis_dm)
                        @if($user->jenis_dm == 'individu')
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Individu</span>
                            <span class="text-xs text-gray-500 ml-2">Sesi konseling pribadi</span>
                        @elseif($user->jenis_dm == 'pasangan')
                            <span class="px-2 py-1 bg-pink-100 text-pink-800 rounded-full text-xs">Pasangan</span>
                            <span class="text-xs text-gray-500 ml-2">Sesi konseling untuk dua orang dalam hubungan</span>
                        @elseif($user->jenis_dm == 'grup')
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Grup</span>
                            <span class="text-xs text-gray-500 ml-2">Sesi diskusi bersama beberapa peserta</span>
                        @endif
                    @else
                        <span class="text-gray-500 italic">Tidak ditentukan</span>
                    @endif
                </p>
            </div>
            
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500">Status Hubungan</h3>
                <p class="mt-1 text-base text-gray-900">
                    @if($user->status_hubungan)
                        {{ $user->status_hubungan }}
                    @else
                        <span class="text-gray-500 italic">Tidak ditentukan</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
    
    <div class="mt-6">
        <h3 class="text-sm font-medium text-gray-500 mb-2">Bio</h3>
        <div class="p-4 bg-gray-50 rounded-md">
            @if($user->bio)
                <p class="text-gray-800">{{ $user->bio }}</p>
            @else
                <p class="text-gray-500 italic">Tidak ada bio</p>
            @endif
        </div>
    </div>
</div>
@endsection