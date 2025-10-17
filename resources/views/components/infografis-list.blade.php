@props(['infografis', 'title' => 'Infografis Terbaru', 'showViewAll' => true])

<div class="w-full">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900">{{ $title }}</h2>
        @if($showViewAll)
            <a href="{{ route('infografis.index') }}" class="text-tickle-me-pink-500 hover:text-tickle-me-pink-700">
                Lihat Semua
            </a>
        @endif
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($infografis as $info)
            <x-infografis-card :infografis="$info" />
        @empty
            <div class="col-span-full text-center py-8">
                <p class="text-gray-500">Belum ada infografis tersedia.</p>
            </div>
        @endforelse
    </div>
</div>