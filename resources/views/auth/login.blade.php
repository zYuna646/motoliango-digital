@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-white to-gray-100 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="hidden md:block">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    <span class="text-tickle-me-pink-400">Motoliango Digital</span>
                </h1>
                <p class="text-xl text-gray-600 mb-6">Seksualitas Sehat, Hidup Lebih Berkualitas</p>
                <p class="text-gray-600 mb-8">Platform digital khusus untuk penderita Diabetes Mellitus, pasangan, dan tenaga kesehatan yang fokus pada kesehatan seksual dan kualitas hidup.</p>
                
                <svg class="w-full max-w-md" viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                    <rect x="50" y="50" width="400" height="300" rx="20" fill="#f9a8c6" opacity="0.2"/>
                    <circle cx="250" cy="200" r="100" fill="#f476a2" opacity="0.6"/>
                    <path d="M150 250 Q 250 350, 350 250" stroke="#db2758" stroke-width="8" fill="none"/>
                    <circle cx="200" cy="150" r="20" fill="#fce7ef"/>
                    <circle cx="300" cy="150" r="20" fill="#fce7ef"/>
                </svg>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-lg border-t-4 border-tickle-me-pink-400 max-w-md mx-auto md:mx-0">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Masuk ke Akun</h2>
                    <p class="text-gray-600">Selamat datang kembali di Motoliango Digital</p>
                </div>
                
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    
                    <x-form-input 
                        type="email" 
                        name="email" 
                        label="Email" 
                        placeholder="Masukkan email Anda" 
                        required="true" 
                    />
                    
                    <x-form-input 
                        type="password" 
                        name="password" 
                        label="Password" 
                        placeholder="Masukkan password Anda" 
                        required="true" 
                    />
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-tickle-me-pink-500 focus:ring-tickle-me-pink-400 border-gray-300 rounded">
                            <label for="remember_me" class="ml-2 block text-sm text-gray-700">Ingat saya</label>
                        </div>
                        
                        <a href="#" class="text-sm text-tickle-me-pink-500 hover:text-tickle-me-pink-600 font-medium">Lupa password?</a>
                    </div>
                    
                    <div>
                        <x-button type="submit" variant="primary" class="w-full py-3">
                            Masuk
                        </x-button>
                    </div>
                </form>
                
                <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-600">
                        Belum memiliki akun? 
                        <a href="{{ route('register') }}" class="text-tickle-me-pink-500 hover:text-tickle-me-pink-600 font-medium">
                            Daftar sekarang
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection