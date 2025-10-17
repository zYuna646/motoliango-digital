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
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('edukasi.index') }}" class="ml-1 text-gray-700 hover:text-tickle-me-pink-500 md:ml-2">Edukasi</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-500 md:ml-2 line-clamp-1">{{ $edukasi->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Lightbox Modal -->
        <div id="lightbox-modal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-90 flex items-center justify-center p-4">
            <button id="close-lightbox" class="absolute top-4 right-4 text-white hover:text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <img id="lightbox-image" src="" alt="Lightbox image" class="max-h-screen max-w-full object-contain">
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Article Header -->
            <div class="relative">
                @if($edukasi->cover)
                    <div class="h-64 md:h-96 overflow-hidden">
                        <img src="{{ asset($edukasi->cover) }}" alt="{{ $edukasi->name }}" class="w-full h-full object-cover cursor-pointer lightbox-trigger" data-img-src="{{ asset($edukasi->cover) }}">
                    </div>
                @else
                    <div class="h-64 md:h-96 bg-tickle-me-pink-100 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-tickle-me-pink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                @endif
                
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6">
                    <h1 class="text-2xl md:text-4xl font-bold text-white mb-2">{{ $edukasi->name }}</h1>
                    <div class="flex flex-wrap items-center gap-4">
                        @if($edukasi->category)
                            <span class="bg-tickle-me-pink-500 text-white text-sm px-3 py-1 rounded-full">
                                {{ $edukasi->category->name }}
                            </span>
                        @endif
                        <span class="text-white text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $edukasi->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Article Content -->
            <div class="p-6 md:p-8">
                @auth
                <div class="flex justify-end mb-4">
                    <button id="bookmark-button" 
                            data-edukasi-id="{{ $edukasi->id }}" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md 
                            {{ auth()->user()->hasBookmarked($edukasi->id) 
                                ? 'text-white bg-tickle-me-pink-600 hover:bg-tickle-me-pink-700' 
                                : 'text-tickle-me-pink-700 bg-tickle-me-pink-100 hover:bg-tickle-me-pink-200' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="{{ auth()->user()->hasBookmarked($edukasi->id) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                        </svg>
                        <span id="bookmark-text">{{ auth()->user()->hasBookmarked($edukasi->id) ? 'Tersimpan' : 'Simpan' }}</span>
                    </button>
                </div>
                @endauth
                <div class="prose prose-lg max-w-none">
                    {!! $edukasi->content !!}
                </div>
            </div>
            
            <!-- Image Gallery (if any) -->
            @if($edukasi->images && count($edukasi->images) > 0)
                <div class="p-6 md:p-8 bg-gray-50 border-t border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Galeri Gambar</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($edukasi->images as $image)
                            <div class="aspect-w-1 aspect-h-1 rounded-lg overflow-hidden">
                                <img src="{{ asset($image) }}" alt="Gambar {{ $loop->iteration }}" class="w-full h-full object-cover cursor-pointer lightbox-trigger" data-img-src="{{ asset($image) }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            
            <!-- Related Articles -->
            @if(isset($relatedEducations) && $relatedEducations->count() > 0)
                <div class="p-6 md:p-8 bg-white border-t border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Artikel Terkait</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($relatedEducations as $related)
                            <a href="{{ route('edukasi.show', $related) }}" class="group">
                                <div class="bg-gray-50 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
                                    <div class="aspect-w-16 aspect-h-9">
                                        @if($related->cover)
                                            <img src="{{ asset($related->cover) }}" alt="{{ $related->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-tickle-me-pink-100 flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-tickle-me-pink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-4">
                                        <h4 class="text-sm font-medium text-gray-900 line-clamp-2 group-hover:text-tickle-me-pink-500">{{ $related->name }}</h4>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Navigation -->
        <div class="mt-8 flex justify-center">
            <a href="{{ route('edukasi.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-tickle-me-pink-500 hover:bg-tickle-me-pink-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Edukasi
            </a>
        </div>
    </div>
</div>

<!-- Lightbox JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const lightboxModal = document.getElementById('lightbox-modal');
        const lightboxImage = document.getElementById('lightbox-image');
        const closeLightbox = document.getElementById('close-lightbox');
        const lightboxTriggers = document.querySelectorAll('.lightbox-trigger');
        
        // Bookmark functionality
        const bookmarkButton = document.getElementById('bookmark-button');
        if (bookmarkButton) {
            bookmarkButton.addEventListener('click', function() {
                const edukasiId = this.getAttribute('data-edukasi-id');
                const bookmarkText = document.getElementById('bookmark-text');
                const bookmarkIcon = this.querySelector('svg');
                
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
                    if (data.status === 'added') {
                        bookmarkText.textContent = 'Tersimpan';
                        bookmarkButton.classList.remove('text-tickle-me-pink-700', 'bg-tickle-me-pink-100', 'hover:bg-tickle-me-pink-200');
                        bookmarkButton.classList.add('text-white', 'bg-tickle-me-pink-600', 'hover:bg-tickle-me-pink-700');
                        bookmarkIcon.setAttribute('fill', 'currentColor');
                    } else {
                        bookmarkText.textContent = 'Simpan';
                        bookmarkButton.classList.remove('text-white', 'bg-tickle-me-pink-600', 'hover:bg-tickle-me-pink-700');
                        bookmarkButton.classList.add('text-tickle-me-pink-700', 'bg-tickle-me-pink-100', 'hover:bg-tickle-me-pink-200');
                        bookmarkIcon.setAttribute('fill', 'none');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            });
        }
        
        // Open lightbox when clicking on an image
        lightboxTriggers.forEach(function(trigger) {
            trigger.addEventListener('click', function() {
                const imgSrc = this.getAttribute('data-img-src');
                lightboxImage.src = imgSrc;
                lightboxModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden'); // Prevent scrolling when lightbox is open
            });
        });
        
        // Close lightbox when clicking the close button
        closeLightbox.addEventListener('click', function() {
            lightboxModal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        });
        
        // Close lightbox when clicking outside the image
        lightboxModal.addEventListener('click', function(e) {
            if (e.target === lightboxModal) {
                lightboxModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });
        
        // Close lightbox when pressing Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !lightboxModal.classList.contains('hidden')) {
                lightboxModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });
</script>
@endsection