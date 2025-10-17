@props(['video'])

<div class="bg-white rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:shadow-lg hover:-translate-y-1">
    <div class="relative h-48 overflow-hidden">
        @if($video->file)
            <div class="w-full h-full bg-black flex items-center justify-center relative">
                <img src="{{ asset('uploads/videos/thumbnail_' . basename($video->file)) }}" 
                     alt="{{ $video->name }}" 
                     class="w-full h-full object-cover opacity-70">
                <div class="absolute inset-0 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
        @else
            <div class="w-full h-full bg-tickle-me-pink-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-tickle-me-pink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
            </div>
        @endif
    </div>
    <div class="p-4">
        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">{{ $video->name }}</h3>
        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit($video->content, 100) }}</p>
        <div class="flex justify-between items-center">
            <a href="{{ route('video.show', $video) }}" class="text-tickle-me-pink-500 hover:text-tickle-me-pink-700 text-sm font-medium">
                Tonton Video
            </a>
        </div>
    </div>
</div>