@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Statistik Pengguna -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-tickle-me-pink bg-opacity-10">
                <svg class="w-8 h-8 text-tickle-me-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-600 text-sm">Total Pengguna</h2>
                <p class="text-2xl font-semibold text-gray-800">{{ \App\Models\User::count() }}</p>
            </div>
        </div>
        <div class="mt-4">
            <div class="flex items-center">
                @php
                    $currentMonth = \Carbon\Carbon::now()->month;
                    $lastMonth = \Carbon\Carbon::now()->subMonth()->month;
                    
                    $currentMonthUsers = \App\Models\User::whereMonth('created_at', $currentMonth)->count();
                    $lastMonthUsers = \App\Models\User::whereMonth('created_at', $lastMonth)->count();
                    
                    $percentChange = $lastMonthUsers > 0 
                        ? round((($currentMonthUsers - $lastMonthUsers) / $lastMonthUsers) * 100, 1)
                        : 0;
                @endphp
                
                <span class="{{ $percentChange >= 0 ? 'text-green-500' : 'text-red-500' }} text-sm font-medium flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $percentChange >= 0 ? 'M5 10l7-7m0 0l7 7m-7-7v18' : 'M19 14l-7 7m0 0l-7-7m7 7V3' }}"></path>
                    </svg>
                    {{ abs($percentChange) }}%
                </span>
                <span class="text-gray-500 text-sm ml-2">Dari bulan lalu</span>
            </div>
        </div>
    </div>

    <!-- Statistik Edukasi -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-500 bg-opacity-10">
                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-600 text-sm">Total Edukasi</h2>
                <p class="text-2xl font-semibold text-gray-800">{{ \App\Models\Edukasi::count() }}</p>
            </div>
        </div>
        <div class="mt-4">
            <div class="flex items-center">
                @php
                    $currentMonthEdukasi = \App\Models\Edukasi::whereMonth('created_at', $currentMonth)->count();
                    $lastMonthEdukasi = \App\Models\Edukasi::whereMonth('created_at', $lastMonth)->count();
                    
                    $percentChangeEdukasi = $lastMonthEdukasi > 0 
                        ? round((($currentMonthEdukasi - $lastMonthEdukasi) / $lastMonthEdukasi) * 100, 1)
                        : 0;
                @endphp
                
                <span class="{{ $percentChangeEdukasi >= 0 ? 'text-green-500' : 'text-red-500' }} text-sm font-medium flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $percentChangeEdukasi >= 0 ? 'M5 10l7-7m0 0l7 7m-7-7v18' : 'M19 14l-7 7m0 0l-7-7m7 7V3' }}"></path>
                    </svg>
                    {{ abs($percentChangeEdukasi) }}%
                </span>
                <span class="text-gray-500 text-sm ml-2">Dari bulan lalu</span>
            </div>
        </div>
    </div>

    <!-- Statistik Konsultasi -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-500 bg-opacity-10">
                <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-600 text-sm">Total Konsultasi</h2>
                <p class="text-2xl font-semibold text-gray-800">{{ \App\Models\Konsultasi::count() }}</p>
            </div>
        </div>
        <div class="mt-4">
            <div class="flex items-center">
                @php
                    $currentMonthKonsultasi = \App\Models\Konsultasi::whereMonth('created_at', $currentMonth)->count();
                    $lastMonthKonsultasi = \App\Models\Konsultasi::whereMonth('created_at', $lastMonth)->count();
                    
                    $percentChangeKonsultasi = $lastMonthKonsultasi > 0 
                        ? round((($currentMonthKonsultasi - $lastMonthKonsultasi) / $lastMonthKonsultasi) * 100, 1)
                        : 0;
                @endphp
                
                <span class="{{ $percentChangeKonsultasi >= 0 ? 'text-green-500' : 'text-red-500' }} text-sm font-medium flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $percentChangeKonsultasi >= 0 ? 'M5 10l7-7m0 0l7 7m-7-7v18' : 'M19 14l-7 7m0 0l-7-7m7 7V3' }}"></path>
                    </svg>
                    {{ abs($percentChangeKonsultasi) }}%
                </span>
                <span class="text-gray-500 text-sm ml-2">Dari bulan lalu</span>
            </div>
        </div>
    </div>

    <!-- Statistik Video -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-500 bg-opacity-10">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-gray-600 text-sm">Total Video</h2>
                <p class="text-2xl font-semibold text-gray-800">{{ \App\Models\Video::count() }}</p>
            </div>
        </div>
        <div class="mt-4">
            <div class="flex items-center">
                @php
                    $currentMonthVideo = \App\Models\Video::whereMonth('created_at', $currentMonth)->count();
                    $lastMonthVideo = \App\Models\Video::whereMonth('created_at', $lastMonth)->count();
                    
                    $percentChangeVideo = $lastMonthVideo > 0 
                        ? round((($currentMonthVideo - $lastMonthVideo) / $lastMonthVideo) * 100, 1)
                        : 0;
                @endphp
                
                <span class="{{ $percentChangeVideo >= 0 ? 'text-green-500' : 'text-red-500' }} text-sm font-medium flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $percentChangeVideo >= 0 ? 'M5 10l7-7m0 0l7 7m-7-7v18' : 'M19 14l-7 7m0 0l-7-7m7 7V3' }}"></path>
                    </svg>
                    {{ abs($percentChangeVideo) }}%
                </span>
                <span class="text-gray-500 text-sm ml-2">Dari bulan lalu</span>
            </div>
        </div>
    </div>
</div>

<!-- Grafik dan Tabel -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    <!-- Aktivitas Pengguna -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Pengguna</h2>
        <div class="h-80 flex items-center justify-center bg-gray-50 rounded-lg">
            <p class="text-gray-500">Grafik aktivitas pengguna akan ditampilkan di sini</p>
        </div>
    </div>

    <!-- Konsultasi Terbaru -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Konsultasi Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengguna</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
                        $recentKonsultasi = \App\Models\Konsultasi::with('user')->latest()->take(5)->get();
                    @endphp
                    
                    @forelse($recentKonsultasi as $konsultasi)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">#{{ $konsultasi->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($konsultasi->user->is_anonymous)
                                    <span class="blur-sm select-none">{{ $konsultasi->user->name }}</span>
                                @else
                                    {{ $konsultasi->user->name }}
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $konsultasi->is_open ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $konsultasi->is_open ? 'Open' : 'Closed' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $konsultasi->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data konsultasi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection