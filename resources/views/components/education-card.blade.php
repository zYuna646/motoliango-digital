@props(['education'])

<div class="bg-white rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:shadow-lg hover:-translate-y-1">
    <div class="relative h-48 overflow-hidden">
        @if($education->cover)
            <img src="{{ asset($education->cover) }}" alt="{{ $education->name }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full bg-tickle-me-pink-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-tickle-me-pink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
        @endif
        @if($education->category)
            <div class="absolute top-2 right-2">
                <span class="bg-tickle-me-pink-500 text-white text-xs px-2 py-1 rounded-full">
                    {{ $education->category->name }}
                </span>
            </div>
        @endif
    </div>
    <div class="p-4">
        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">{{ $education->name }}</h3>
        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $education->short_content }}</p>
        <div class="flex justify-between items-center">
            <span class="text-xs text-gray-500">{{ $education->created_at->diffForHumans() }}</span>
            <a href="{{ route('edukasi.show', $education) }}" class="text-tickle-me-pink-500 hover:text-tickle-me-pink-700 text-sm font-medium">
                Baca Selengkapnya
            </a>
        </div>
    </div>
</div>