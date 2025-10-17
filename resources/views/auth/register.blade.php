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
                
                <div class="bg-tickle-me-pink-50 p-6 rounded-lg border-l-4 border-tickle-me-pink-400 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Bergabunglah dengan Komunitas Kami</h3>
                    <p class="text-gray-600">Dapatkan akses ke materi edukasi, konsultasi dengan tenaga kesehatan, dan dukungan dari sesama anggota.</p>
                </div>
                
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
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Daftar Akun Baru</h2>
                    <p class="text-gray-600">Bergabung dengan Motoliango Digital</p>
                </div>
                
                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf
                    
                    <x-form-input 
                        type="text" 
                        name="name" 
                        label="Nama Lengkap" 
                        placeholder="Masukkan nama lengkap Anda" 
                        required="true" 
                    />
                    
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
                    
                    <x-form-input 
                        type="password" 
                        name="password_confirmation" 
                        label="Konfirmasi Password" 
                        placeholder="Masukkan ulang password Anda" 
                        required="true" 
                    />
                    
                    <div>
                        <x-button type="submit" variant="primary" class="w-full py-3">
                            Daftar Sekarang
                        </x-button>
                    </div>
                </form>
                
                <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-600">
                        Sudah memiliki akun? 
                        <a href="{{ route('login') }}" class="text-tickle-me-pink-500 hover:text-tickle-me-pink-600 font-medium">
                            Masuk sekarang
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection