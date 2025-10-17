@extends('layouts.dashboard')

@section('title', 'Konsultasi')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Daftar Konsultasi</h2>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
        <p>{{ session('success') }}</p>
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">ID</th>
                    <th class="py-3 px-6 text-left">Judul</th>
                    <th class="py-3 px-6 text-left">Pengguna</th>
                    <th class="py-3 px-6 text-left">Status</th>
                    <th class="py-3 px-6 text-left">Tanggal</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm">
                @forelse($konsultasis as $konsultasi)
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="py-3 px-6 text-left">{{ $konsultasi->id }}</td>
                    <td class="py-3 px-6 text-left">{{ $konsultasi->judul }}</td>
                    <td class="py-3 px-6 text-left">
                        @if($konsultasi->user->is_anonymous)
                            <span class="blur-sm select-none">{{ $konsultasi->user->name }}</span>
                        @else
                            {{ $konsultasi->user->name }}
                        @endif
                    </td>
                    <td class="py-3 px-6 text-left">
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $konsultasi->isOpen() ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $konsultasi->isOpen() ? 'Open' : 'Closed' }}
                        </span>
                    </td>
                    <td class="py-3 px-6 text-left">{{ $konsultasi->created_at->format('d M Y H:i') }}</td>
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center">
                            <a href="{{ route('admin.konsultasi.show', $konsultasi) }}" class="w-4 mr-4 transform hover:text-tickle-me-pink hover:scale-110 transition-all duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            @if($konsultasi->isOpen())
                                <form action="{{ route('admin.konsultasi.close', $konsultasi) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="w-4 transform hover:text-red-500 hover:scale-110 transition-all duration-150" onclick="return confirm('Apakah Anda yakin ingin menutup konsultasi ini?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.konsultasi.reopen', $konsultasi) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="w-4 transform hover:text-green-500 hover:scale-110 transition-all duration-150">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="border-b border-gray-200">
                    <td colspan="6" class="py-3 px-6 text-center">Tidak ada data konsultasi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $konsultasis->links() }}
    </div>
</div>
@endsection