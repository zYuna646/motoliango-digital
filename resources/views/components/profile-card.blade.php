@props(['user'])

<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="bg-tickle-me-pink-400 h-32 flex items-center justify-center">
        <div class="h-24 w-24 rounded-full bg-white flex items-center justify-center text-tickle-me-pink-500 border-4 border-white shadow-lg">
            <span class="text-3xl font-bold">{{ substr($user->name ?? Auth::user()->name, 0, 1) }}</span>
        </div>
    </div>
    
    <div class="p-6 text-center">
        <h2 class="text-xl font-semibold text-gray-800">{{ $user->name ?? Auth::user()->name }}</h2>
        <p class="text-gray-500">{{ $user->email ?? Auth::user()->email }}</p>
        
        <div class="mt-6 border-t border-gray-200 pt-4">
            {{ $slot }}
        </div>
    </div>
</div>