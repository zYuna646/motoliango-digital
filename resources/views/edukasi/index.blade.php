@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Edukasi Kesehatan</h1>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Temukan berbagai informasi dan artikel tentang kesehatan seksual bagi penderita diabetes dan pasangannya.</p>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form action="{{ route('edukasi.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Kata Kunci</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-tickle-me-pink-500 focus:ring-tickle-me-pink-500"
                            placeholder="Cari artikel...">
                    </div>
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="category" id="category" 
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-tickle-me-pink-500 focus:ring-tickle-me-pink-500">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-tickle-me-pink-500 hover:bg-tickle-me-pink-600 text-white font-medium py-2 px-4 rounded-md">
                            Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Quick Category Links -->
        <div class="flex flex-wrap gap-2 mb-8 justify-center">
            <a href="{{ route('edukasi.index') }}" class="inline-block px-4 py-2 rounded-full {{ !request('category') ? 'bg-tickle-me-pink-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Semua
            </a>
            @foreach($categories as $category)
                <a href="{{ route('edukasi.index', ['category' => $category->id]) }}" 
                   class="inline-block px-4 py-2 rounded-full {{ request('category') == $category->id ? 'bg-tickle-me-pink-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <!-- Results -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @forelse($educations as $education)
                <x-education-card :education="$education" />
            @empty
                <div class="col-span-full text-center py-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada edukasi ditemukan</h3>
                    <p class="text-gray-500">Coba ubah filter pencarian Anda atau kembali lagi nanti.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $educations->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection