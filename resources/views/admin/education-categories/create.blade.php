@extends('layouts.dashboard')

@section('title', 'Tambah Kategori Edukasi')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Tambah Kategori Edukasi Baru</h2>
        <p class="text-gray-600 mt-1">Silakan isi form berikut untuk menambahkan kategori edukasi baru.</p>
    </div>

    <form action="{{ route('admin.education-categories.store') }}" method="POST">
        @csrf
        @include('admin.education-categories.form')
        
        <div class="flex items-center justify-end mt-6">
            <a href="{{ route('admin.education-categories.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md mr-2 hover:bg-gray-400 transition-colors duration-200">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-tickle-me-pink text-white rounded-md hover:bg-opacity-90 transition-colors duration-200">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection