@props(['infografis'])

<div class="bg-white rounded-lg shadow-md overflow-hidden transition-transform duration-300 hover:shadow-lg hover:-translate-y-1">
    <div class="relative h-48 overflow-hidden">
        @if($infografis->file)
            <img src="{{ asset($infografis->file) }}" alt="{{ $infografis->name }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full bg-tickle-me-pink-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-tickle-me-pink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
        @endif
    </div>
    <div class="p-4">
        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">{{ $infografis->name }}</h3>
        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit($infografis->content, 100) }}</p>
        <div class="flex justify-between items-center">
            <a href="{{ route('infografis.show', $infografis) }}" class="text-tickle-me-pink-500 hover:text-tickle-me-pink-700 text-sm font-medium">
                Lihat Infografis
            </a>
        </div>
    </div>
</div>