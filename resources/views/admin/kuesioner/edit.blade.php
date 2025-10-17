@extends('layouts.dashboard')

@section('title', 'Edit Kuesioner')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Edit Kuesioner</h2>
        <a href="{{ route('admin.kuesioner.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-opacity-90 transition-colors duration-200">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
        <p>{{ session('error') }}</p>
    </div>
    @endif

    <form action="{{ route('admin.kuesioner.update', $kuesioner->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        @include('admin.kuesioner.form')
        
        <div class="mt-6">
            <button type="submit" class="px-6 py-2 bg-tickle-me-pink text-white rounded-md hover:bg-opacity-90 transition-colors duration-200">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection