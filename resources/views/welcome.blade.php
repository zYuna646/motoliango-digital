@extends('layouts.app')

@push('styles')
<!-- AOS CSS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    .parallax-section {
        background-attachment: fixed;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
    }
    .feature-card {
        transition: all 0.3s ease;
    }
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
</style>
@endpush

@section('content')
<div class="bg-gradient-to-b from-white to-gray-100">
    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 relative overflow-hidden">
        <!-- Animated background elements -->
        <div class="absolute inset-0 z-0 overflow-hidden">
            <div class="absolute -top-10 -right-10 w-72 h-72 bg-tickle-me-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob"></div>
            <div class="absolute top-0 -left-4 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob animation-delay-4000"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center relative z-10">
            <div data-aos="fade-right" data-aos-duration="1000">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    <span class="text-tickle-me-pink-400">Motoliango Digital</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-600 mb-6">Seksualitas Sehat, Hidup Lebih Berkualitas</p>
                <p class="text-gray-600 mb-8">Platform digital khusus untuk penderita Diabetes Mellitus, pasangan, dan tenaga kesehatan yang fokus pada kesehatan seksual dan kualitas hidup.</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-tickle-me-pink-500 hover:bg-tickle-me-pink-600 transform transition hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z" clip-rule="evenodd" />
                        </svg>
                        Mulai Sekarang
                    </a>
                    <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-tickle-me-pink-500 text-base font-medium rounded-md text-tickle-me-pink-500 bg-white hover:bg-gray-50 transform transition hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            <div class="flex justify-center" data-aos="fade-up" data-aos-duration="1200">
                <img src="https://img.freepik.com/free-vector/doctors-concept-illustration_114360-1515.jpg" alt="Healthcare Illustration" class="w-full max-w-md rounded-lg shadow-2xl transform transition hover:scale-105 duration-700">
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-block px-3 py-1 bg-tickle-me-pink-100 text-tickle-me-pink-800 rounded-full text-sm font-semibold mb-3">LAYANAN KAMI</span>
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Solusi Komprehensif untuk Anda</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Meningkatkan kualitas hidup penderita Diabetes Mellitus melalui pendekatan holistik.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="feature-card bg-white p-8 rounded-xl shadow-lg border-b-4 border-tickle-me-pink-400" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-tickle-me-pink-100 rounded-full flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-tickle-me-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-3">Edukasi</h3>
                <p class="text-gray-600 mb-4">Materi edukasi komprehensif tentang kesehatan seksual bagi penderita diabetes dan pasangannya.</p>
                <a href="#" class="inline-flex items-center text-tickle-me-pink-500 hover:text-tickle-me-pink-700">
                    Pelajari lebih lanjut
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
                <img src="https://img.freepik.com/free-vector/online-education-concept-illustration_114360-4896.jpg" alt="Edukasi" class="w-full h-40 object-cover rounded-lg mt-6">
            </div>
            <div class="feature-card bg-white p-8 rounded-xl shadow-lg border-b-4 border-tickle-me-pink-400" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-tickle-me-pink-100 rounded-full flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-tickle-me-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-3">Konsultasi</h3>
                <p class="text-gray-600 mb-4">Layanan konsultasi dengan tenaga kesehatan profesional yang berpengalaman dan terpercaya.</p>
                <a href="#" class="inline-flex items-center text-tickle-me-pink-500 hover:text-tickle-me-pink-700">
                    Pelajari lebih lanjut
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
                <img src="https://img.freepik.com/free-vector/doctor-patient-illustration-concept_114360-1363.jpg" alt="Konsultasi" class="w-full h-40 object-cover rounded-lg mt-6">
            </div>
            <div class="feature-card bg-white p-8 rounded-xl shadow-lg border-b-4 border-tickle-me-pink-400" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-tickle-me-pink-100 rounded-full flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-tickle-me-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-3">Komunitas</h3>
                <p class="text-gray-600 mb-4">Forum diskusi dan dukungan sesama penderita diabetes dan pasangannya untuk berbagi pengalaman.</p>
                <a href="#" class="inline-flex items-center text-tickle-me-pink-500 hover:text-tickle-me-pink-700">
                    Pelajari lebih lanjut
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
                <img src="https://img.freepik.com/free-vector/group-therapy-illustration-concept_114360-1488.jpg" alt="Komunitas" class="w-full h-40 object-cover rounded-lg mt-6">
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

    <!-- FAQ Section -->
    <div class="bg-gray-50 py-16 parallax-section" style="background-image: url('https://img.freepik.com/free-vector/abstract-medical-wallpaper-template-design_53876-61802.jpg'); background-size: cover;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white/90 backdrop-blur-sm p-8 rounded-2xl shadow-xl">
                <div class="text-center mb-12" data-aos="fade-up">
                    <span class="inline-block px-3 py-1 bg-tickle-me-pink-100 text-tickle-me-pink-800 rounded-full text-sm font-semibold mb-3">FAQ</span>
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Pertanyaan yang Sering Diajukan</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Temukan jawaban atas pertanyaan umum tentang kesehatan seksual dan diabetes.</p>
                </div>
                
                <div class="max-w-3xl mx-auto space-y-4">
                    <!-- FAQ Item 1 -->
                    <div class="border border-gray-200 rounded-lg overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                        <button class="faq-toggle flex justify-between items-center w-full px-6 py-4 text-left bg-white hover:bg-gray-50 focus:outline-none">
                            <span class="text-lg font-medium text-gray-900">Apakah diabetes mempengaruhi kesehatan seksual?</span>
                            <svg class="faq-icon h-6 w-6 text-tickle-me-pink-500 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="faq-content hidden px-6 py-4 bg-gray-50">
                            <p class="text-gray-600">Ya, diabetes dapat mempengaruhi kesehatan seksual baik pada pria maupun wanita. Pada pria, diabetes dapat menyebabkan disfungsi ereksi karena kerusakan saraf dan pembuluh darah. Pada wanita, diabetes dapat menyebabkan penurunan gairah seksual, kesulitan mencapai orgasme, dan masalah lubrikasi vagina.</p>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 2 -->
                    <div class="border border-gray-200 rounded-lg overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                        <button class="faq-toggle flex justify-between items-center w-full px-6 py-4 text-left bg-white hover:bg-gray-50 focus:outline-none">
                            <span class="text-lg font-medium text-gray-900">Bagaimana cara mengatasi masalah seksual akibat diabetes?</span>
                            <svg class="faq-icon h-6 w-6 text-tickle-me-pink-500 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="faq-content hidden px-6 py-4 bg-gray-50">
                            <p class="text-gray-600">Pengelolaan diabetes yang baik adalah langkah pertama untuk mengatasi masalah seksual. Menjaga kadar gula darah dalam rentang target, berolahraga secara teratur, makan makanan sehat, dan menghindari merokok dan alkohol dapat membantu. Konsultasi dengan profesional kesehatan juga penting untuk mendapatkan pengobatan yang tepat.</p>
                        </div>
                    </div>
                    
                    <!-- FAQ Item 3 -->
                    <div class="border border-gray-200 rounded-lg overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                        <button class="faq-toggle flex justify-between items-center w-full px-6 py-4 text-left bg-white hover:bg-gray-50 focus:outline-none">
                            <span class="text-lg font-medium text-gray-900">Apakah aman bagi penderita diabetes untuk menggunakan obat peningkat gairah?</span>
                            <svg class="faq-icon h-6 w-6 text-tickle-me-pink-500 transform transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="faq-content hidden px-6 py-4 bg-gray-50">
                            <p class="text-gray-600">Penggunaan obat peningkat gairah pada penderita diabetes harus selalu di bawah pengawasan dokter. Beberapa obat dapat berinteraksi dengan obat diabetes atau mempengaruhi kondisi kesehatan lain yang sering dialami penderita diabetes, seperti penyakit jantung atau tekanan darah tinggi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" data-aos="fade-up">
        <div class="bg-tickle-me-pink-400 rounded-lg shadow-xl overflow-hidden transform transition-all hover:scale-105 duration-300">
            <div class="px-6 py-12 md:p-12 text-center md:text-left md:flex md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-white mb-2">Siap untuk meningkatkan kualitas hidup Anda?</h2>
                    <p class="text-tickle-me-pink-100">Bergabunglah dengan Motoliango Digital sekarang dan rasakan manfaatnya.</p>
                </div>
                <div class="mt-8 md:mt-0 flex justify-center md:justify-end">
                    <a href="#" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-tickle-me-pink-500 bg-white hover:bg-gray-50 transform transition hover:scale-110 duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
        
        // Add animation classes
        document.querySelectorAll('.animate-blob').forEach(element => {
            element.style.animation = 'blob 7s infinite';
        });
        
        // FAQ Accordion
        document.querySelectorAll('.faq-toggle').forEach(button => {
            button.addEventListener('click', () => {
                const content = button.nextElementSibling;
                const icon = button.querySelector('.faq-icon');
                
                // Toggle content visibility
                if (content.classList.contains('hidden')) {
                    content.classList.remove('hidden');
                    icon.classList.add('rotate-180');
                } else {
                    content.classList.add('hidden');
                    icon.classList.remove('rotate-180');
                }
            });
        });
    });
</script>
<style>
    @keyframes blob {
        0% {
            transform: translate(0px, 0px) scale(1);
        }
        33% {
            transform: translate(30px, -50px) scale(1.1);
        }
        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }
        100% {
            transform: translate(0px, 0px) scale(1);
        }
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>
@endpush

@endsection