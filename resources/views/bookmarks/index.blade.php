@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('landing') }}" class="text-gray-700 hover:text-tickle-me-pink-500">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        Beranda
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-500 md:ml-2">Bookmark Saya</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="bg-white rounded-lg shadow-md overflow-hidden p-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Bookmark Saya</h1>
            
            @if($bookmarks->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($bookmarks as $bookmark)
                        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow duration-300">
                            <a href="{{ route('edukasi.show', $bookmark->edukasi->id) }}" class="block">
                                @if($bookmark->edukasi->cover)
                                    <div class="h-48 overflow-hidden">
                                        <img src="{{ asset($bookmark->edukasi->cover) }}" alt="{{ $bookmark->edukasi->name }}" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div class="h-48 bg-tickle-me-pink-100 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-tickle-me-pink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                @endif
                                
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h2 class="text-xl font-semibold text-gray-900 line-clamp-2">{{ $bookmark->edukasi->name }}</h2>
                                        <button 
                                            class="remove-bookmark text-gray-400 hover:text-tickle-me-pink-500" 
                                            data-edukasi-id="{{ $bookmark->edukasi->id }}"
                                            title="Hapus dari bookmark">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    @if($bookmark->edukasi->category)
                                        <span class="inline-block bg-tickle-me-pink-100 text-tickle-me-pink-800 text-xs px-2 py-1 rounded-full mb-2">
                                            {{ $bookmark->edukasi->category->name }}
                                        </span>
                                    @endif
                                    
                                    <p class="text-gray-600 text-sm line-clamp-3 mb-2">
                                        {{ Str::limit(strip_tags($bookmark->edukasi->content), 150) }}
                                    </p>
                                    
                                    <div class="text-xs text-gray-500">
                                        <span>Disimpan pada {{ $bookmark->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-8">
                    {{ $bookmarks->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada bookmark</h3>
                    <p class="text-gray-600 mb-6">Anda belum menyimpan konten edukasi apapun</p>
                    <a href="{{ route('edukasi.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tickle-me-pink-600 hover:bg-tickle-me-pink-700">
                        Jelajahi Edukasi
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const removeButtons = document.querySelectorAll('.remove-bookmark');
    
    removeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const edukasiId = this.getAttribute('data-edukasi-id');
            const card = this.closest('.bg-white.border');
            
            fetch(`/bookmarks/${edukasiId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'removed') {
                    card.remove();
                    
                    // Check if there are no more bookmarks
                    const remainingCards = document.querySelectorAll('.remove-bookmark');
                    if (remainingCards.length === 0) {
                        location.reload(); // Reload to show empty state
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });
});
</script>
@endsection