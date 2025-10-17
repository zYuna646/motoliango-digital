@extends('layouts.dashboard')

@section('title', 'Edit User')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Edit User: {{ $user->name }}</h2>
        <p class="text-gray-600 mt-1">Silakan edit form berikut untuk memperbarui user.</p>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        
        @include('admin.users.form')
        
        <div class="flex items-center justify-end mt-6">
            <a href="{{ url()->previous() }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md mr-2 hover:bg-gray-400 transition-colors duration-200">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-tickle-me-pink text-white rounded-md hover:bg-opacity-90 transition-colors duration-200">
                Perbarui
            </button>
        </div>
    </form>
</div>
@endsection