@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-white to-gray-100">
    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    <span class="text-tickle-me-pink-400">Motoliango Digital</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-600 mb-6">Seksualitas Sehat, Hidup Lebih Berkualitas</p>
                <p class="text-gray-600 mb-8">Platform digital khusus untuk penderita Diabetes Mellitus, pasangan, dan tenaga kesehatan yang fokus pada kesehatan seksual dan kualitas hidup.</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-tickle-me-pink-500 hover:bg-tickle-me-pink-600">
                        Mulai Sekarang
                    </a>
                    <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-tickle-me-pink-500 text-base font-medium rounded-md text-tickle-me-pink-500 bg-white hover:bg-gray-50">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            <div class="flex justify-center">
                <svg class="w-full max-w-md" viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                    <rect x="50" y="50" width="400" height="300" rx="20" fill="#f9a8c6" opacity="0.2"/>
                    <circle cx="250" cy="200" r="100" fill="#f476a2" opacity="0.6"/>
                    <path d="M150 250 Q 250 350, 350 250" stroke="#db2758" stroke-width="8" fill="none"/>
                    <circle cx="200" cy="150" r="20" fill="#fce7ef"/>
                    <circle cx="300" cy="150" r="20" fill="#fce7ef"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Layanan Kami</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Solusi komprehensif untuk meningkatkan kualitas hidup penderita Diabetes Mellitus.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-tickle-me-pink-400">
                <div class="w-12 h-12 bg-tickle-me-pink-100 rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-tickle-me-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Edukasi</h3>
                <p class="text-gray-600">Materi edukasi tentang kesehatan seksual bagi penderita diabetes dan pasangannya.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-tickle-me-pink-400">
                <div class="w-12 h-12 bg-tickle-me-pink-100 rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-tickle-me-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Konsultasi</h3>
                <p class="text-gray-600">Layanan konsultasi dengan tenaga kesehatan profesional yang berpengalaman.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-tickle-me-pink-400">
                <div class="w-12 h-12 bg-tickle-me-pink-100 rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-tickle-me-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Komunitas</h3>
                <p class="text-gray-600">Forum diskusi dan dukungan sesama penderita diabetes dan pasangannya.</p>
            </div>
        </div>
    </div>

    <!-- Education Section -->
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-education-list :educations="$latestEducations" title="Edukasi Terbaru" :showViewAll="true" />
        </div>
    </div>

    <!-- Video Section -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-video-list :videos="$latestVideos" title="Video Terbaru" :showViewAll="true" />
        </div>
    </div>

    <!-- Infografis Section -->
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-infografis-list :infografis="$latestInfografis" title="Infografis Terbaru" :showViewAll="true" />
        </div>
    </div>

    <!-- Kuesioner Section -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-kuesioner-list :kuesioners="$kuesioners" title="Kuesioner Kesehatan" :showViewAll="true" />
        </div>
    </div>

    <!-- Testimonial Section -->
    <div class="bg-tickle-me-pink-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Testimoni Pengguna</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Apa kata mereka tentang Motoliango Digital?</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="h-12 w-12 rounded-full bg-tickle-me-pink-200 flex items-center justify-center text-tickle-me-pink-500 font-bold text-xl">
                            A
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-semibold">Andi Pratama</h4>
                            <p class="text-gray-500">Penderita DM Tipe 2</p>
                        </div>
                    </div>
                    <p class="text-gray-600">"Motoliango Digital membantu saya memahami hubungan antara diabetes dan kesehatan seksual. Kini saya lebih percaya diri dalam menjalani kehidupan."</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="h-12 w-12 rounded-full bg-tickle-me-pink-200 flex items-center justify-center text-tickle-me-pink-500 font-bold text-xl">
                            S
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-semibold">Siti Rahayu</h4>
                            <p class="text-gray-500">Pasangan Penderita DM</p>
                        </div>
                    </div>
                    <p class="text-gray-600">"Platform ini memberikan informasi yang sangat berharga bagi saya sebagai pasangan penderita diabetes. Komunikasi kami menjadi lebih baik."</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <div class="h-12 w-12 rounded-full bg-tickle-me-pink-200 flex items-center justify-center text-tickle-me-pink-500 font-bold text-xl">
                            D
                        </div>
                        <div class="ml-4">
                            <h4 class="text-lg font-semibold">Dr. Budi Santoso</h4>
                            <p class="text-gray-500">Dokter Spesialis</p>
                        </div>
                    </div>
                    <p class="text-gray-600">"Sebagai tenaga kesehatan, saya merekomendasikan Motoliango Digital kepada pasien diabetes saya. Materi edukasinya sangat komprehensif."</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-tickle-me-pink-400 rounded-lg shadow-xl overflow-hidden">
            <div class="px-6 py-12 md:p-12 text-center md:text-left md:flex md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-white mb-2">Siap untuk meningkatkan kualitas hidup Anda?</h2>
                    <p class="text-tickle-me-pink-100">Bergabunglah dengan Motoliango Digital sekarang dan rasakan manfaatnya.</p>
                </div>
                <div class="mt-8 md:mt-0 flex justify-center md:justify-end">
                    <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-tickle-me-pink-500 bg-white hover:bg-gray-50">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection