@props(['kuesioners', 'title' => 'Kuesioner', 'showViewAll' => false])

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-3xl font-bold text-gray-900">{{ $title }}</h2>
        @if($showViewAll)
            <a href="{{ url('/kuesioner') }}" class="text-tickle-me-pink-500 hover:text-tickle-me-pink-700">
                Lihat Semua
            </a>
        @endif
    </div>

    @if($kuesioners->isEmpty())
    <div class="text-center py-8">
        <p class="text-gray-500">Belum ada kuesioner yang tersedia.</p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($kuesioners as $kuesioner)
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition-shadow duration-300">
            <div class="p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $kuesioner->name }}</h3>
                <div class="flex items-center text-gray-500 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span>{{ $kuesioner->pertanyaans_count }} Pertanyaan</span>
                </div>
                @if($kuesioner->description)
                <p class="text-gray-600 mb-4 line-clamp-2">{{ $kuesioner->description }}</p>
                @endif
                <a href="{{ route('kuesioner.isi', $kuesioner->id) }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tickle-me-pink-500 hover:bg-tickle-me-pink-600 w-full">
                    Isi Kuesioner
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>