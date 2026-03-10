<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Beranda</title>

    {{-- Tailwind CDN --}} 
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> 

    {{-- Font Awesome CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    {{-- Animate CSS CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    {{-- Font Google CDN --}} 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet"> 

    {{-- Vite JS Loader (Custom JS only) --}}
    @vite(['resources/js/app.js'])
</head>
<body class="font-[poppins]">
    {{-- Main Header --}}
    <x-header/>

    <main class="space-y-5.5">  
        {{-- Hero Section Start --}}
        <section> 
            {{-- Hero --}} 
            <div class="py-15 space-y-7.5 lg:py-20">
                {{-- Hero Headline --}} 
                <div class="w-[90%] max-w-4xl mx-auto text-center space-y-5.5"> 
                    {{-- Main Headline --}}
                    <div class="animate__animated animate__fadeInUp animate__fast">
                        <h1 class="font-semibold text-3xl lg:text-4xl transition-all duration-200">Apotek Sehat</h1>  
                        <h1 class="text-[#3771C8] font-semibold text-2xl lg:text-3xl transition-all duration-200">Solusi Kesehatan Keluarga Anda</h1>
                    </div>  

                    {{-- Description --}} 
                    <div class="animate__animated animate__fadeInUp animate__fast">
                        <p class="text-slate-500 text-sm md:text-base">Dapatkan obat, vitamin, dan produk kesehatan terpercaya dengan mudah, cepat, dan aman. Apotek Sehat hadir untuk memenuhi kebutuhan kesehatan Anda kapan saja, di mana saja.</p>
                    </div>
                </div>  

                {{-- Hero Paralax Scrolling --}} 
                <div class="w-full flex flex-nowrap overflow-x-clip justify-between px-5.5">
                    {{--  Image --}}
                    <div>
                        <img src="{{ asset('assets/image/parallax-image-2.svg') }}" alt="">
                    </div>
                    <div>
                        <img src="{{ asset('assets/image/parallax-image-1.svg') }}" class="" alt="">
                    </div>
                    <div>
                        <img src="{{ asset('assets/image/parallax-image-3.svg') }}" alt="">
                    </div>
                    <div>
                        <img src="{{ asset('assets/image/parallax-image-4.svg') }}" alt="">
                    </div>
                </div>
            </div>
        </section>        
        {{-- Hero Section End --}} 

        {{-- Benefits Section Star--}}
        <section class="bg-[#EFF6FF]">
            <div class="animate__animated animate__fadeInUp animate__fast w-[90%] grid gap-6 px-5.5 py-10 mx-auto md:grid-cols-2 lg:flex lg:items-center lg:justify-between">
                {{-- License Card --}} 
                <div class="space-y-5.5">
                    <header class="bg-[#E3EDFB] mx-auto w-15 h-15 flex items-center justify-center rounded-xl">
                        <img src="{{ asset('assets/icon/shield-regular-icon.svg') }}" class="w-6" alt="">
                    </header> 

                    <div class="space-y-1.5 text-center">
                        <h1 class="font-medium text-lg">Apotek Berlisensi</h1> 
                        <p class="text-slate-500">Berlisensi dan teregulasi sepenuhnya.</p>
                    </div> 
                </div>  
                
                {{-- Qualitas Card --}}
                <div class="space-y-5.5">
                    <header class="bg-[#E3EDFB] mx-auto w-15 h-15 flex items-center justify-center rounded-xl">
                        <img src="{{ asset('assets/icon/medal-solid-icon.svg') }}" class="w-6" alt="">
                    </header> 

                    <div class="space-y-1.5 text-center">
                        <h1 class="font-medium text-lg">Kualitas Terjamin</h1> 
                        <p class="text-slate-500">Produk 100%</p>
                    </div> 
                </div>  

                {{-- Delivery Card --}}
                <div class="space-y-5.5">
                    <header class="bg-[#E3EDFB] mx-auto w-15 h-15 flex items-center justify-center rounded-xl">
                        <img src="{{ asset('assets/icon/delivery-truck-icon.svg') }}" class="w-6" alt="">
                    </header> 

                    <div class="space-y-1.5 text-center">
                        <h1 class="font-medium text-lg">Fast Delivery</h1> 
                        <p class="text-slate-500">Opsi pengiriman di hari yang sama & ekspres</p>
                    </div> 
                </div>  

                {{-- 24/7 Card --}}
                <div class="space-y-5.5">
                    <header class="bg-[#E3EDFB] mx-auto w-15 h-15 flex items-center justify-center rounded-xl">
                        <img src="{{ asset('assets/icon/24-hours-icon.svg') }}" class="w-6" alt="">
                    </header> 

                    <div class="space-y-1.5 text-center">
                        <h1 class="font-medium text-lg">24/7 Support</h1> 
                        <p class="text-slate-500">Bantuan Ahli Kapan Aja</p>
                    </div> 
                </div>
            </div>
        </section>

        {{-- Info Product Section Start --}} 
        <section>
            <div class="w-[90%] mx-auto py-10 lg:flex lg:justify-between gap-1.5"> 
                {{-- Big Image --}}
                <div class="hidden lg:inline-block">
                    <img src="{{ asset('assets/image/big-image-1.svg') }}" alt="">
                </div> 

                {{-- Card --}} 
                <div class="space-y-5.5">
                    {{-- Headline --}} 
                    <div class="animate__animated animate__fadeInUp">
                        <h1 class="font-semibold text-2xl lg:text-3xl transition-all duration-200">Belanja Aneka Produk Kesehatan</h1> 
                        <h1 class="text-[#3771C8] font-semibold text-2xl lg:text-3xl transition-all duration-200">Mulai Obat Sampai Produk Kecantikan</h1>
                    </div> 

                    {{-- Card Container --}} 
                    <div class="animate__animated animate__fadeInUp animate__fast grid gap-6 grid-cols-2  md:grid-cols-3">
                        {{-- Drug Card --}} 
                        <div class="bg-[#3771C8] flex flex-col items-center justify-center gap-2.5 p-5 shadow-sm rounded-xl">
                            <img src="{{ asset('assets/icon/medicine-solid-icon-white.svg') }}" class="w-13" alt=""> 
                            <h1 class="text-slate-100 font-medium">Obat</h1>
                        </div> 

                        {{-- Suplemen Card --}}
                        <div class="flex flex-col items-center justify-center gap-2.5 p-5 shadow-sm border border-slate-500/15 rounded-xl">
                            <img src="{{ asset('assets/icon/medicine-bottle-regular-icon.svg') }}" class="w-13" alt=""> 
                            <h1 class="font-medium">Suplemen</h1>
                        </div>  

                        {{-- Nutrision Card --}}
                        <div class="flex flex-col items-center justify-center gap-2.5 p-5 shadow-sm border border-slate-500/15 rounded-xl">
                            <img src="{{ asset('assets/icon/medicine-syrup-regular-icon.svg') }}" class="w-13" alt=""> 
                            <h1 class="font-medium">Nutrisi</h1>
                        </div>  

                        {{-- Herbal Card --}}
                        <div class="flex flex-col items-center justify-center gap-2.5 p-5 shadow-sm border border-slate-500/15 rounded-xl">
                            <img src="{{ asset('assets/icon/tradisional-medicine-regular-icon.svg') }}" class="w-13" alt=""> 
                            <h1 class="font-medium">Herbal</h1>
                        </div>  
                    </div>
                </div>
            </div>
        </section>
        {{-- Info Product Section End --}}  

        {{-- Recept Doctor Info Section Start --}}
        <section class="bg-[#EFF6FF]">
            <div class="w-[90%] mx-auto px-5.5 py-10 lg:grid lg:grid-cols-2 lg:justify-items-center">
                {{-- Card --}} 
                <div class="space-y-5.5">
                    {{-- Headline --}} 
                    <div class="animate__animated animate__fadeInUp animate__fast">
                        <h1 class="font-semibold text-2xl lg:text-3xl transition-all duration-200">Unggah Resep Dokter Anda dan Dapatkan Obat Yang Diberi</h1>
                    </div> 

                    {{-- Card Container --}} 
                    <div class="animate__animated animate__fadeInUp animate__fast grid gap-5.5 sm:grid-cols-2">
                        {{-- Easy Card --}} 
                        <div class="bg-[#E3EDFB] flex flex-col gap-3.5 p-5.5 border border-[#96C4FF] rounded-xl md:flex-row">
                            {{-- Icon --}} 
                            <div class="bg-white relative flex items-center p-5.5 justify-center h-13 w-13 shadow-sm rounded-2xl">
                                <img src="{{ asset('assets/icon/uploads-solid-icon.svg') }}" class="absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2" alt="">
                            </div> 

                            <div>
                                <h1 class="font-semibold text-lg">Unggah Mudah</h1>
                                <p class="text-slate-500">Cukup ambil foto atau unggah resep Anda.</p>
                            </div>
                        </div>

                        {{-- Safe Card --}}
                        <div class="bg-[#E3EDFB] flex flex-col gap-3.5 p-5.5 border border-[#96C4FF] rounded-xl md:flex-row">
                            {{-- Icon --}} 
                            <div class="bg-white relative flex items-center p-5.5 justify-center h-13 w-13 shadow-sm rounded-2xl">
                                <img src="{{ asset('assets/icon/medal-solid-icon.svg') }}" class="absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2" alt="">
                            </div> 

                            <div>
                                <h1 class="font-semibold text-lg">Safe & Compliant</h1>
                                <p class="text-slate-500">100% sesuai dengan peraturan farmas</p>
                            </div>
                        </div> 

                        {{-- Prosess Card --}}
                        <div class="bg-[#E3EDFB] flex flex-col gap-3.5 p-5.5 border border-[#96C4FF] rounded-xl md:flex-row">
                            {{-- Icon --}} 
                            <div class="bg-white relative flex items-center p-5.5 justify-center h-13 w-13 shadow-sm rounded-2xl">
                                <img src="{{ asset('assets/icon/delivery-truck-icon.svg') }}" class="absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2" alt="">
                            </div> 

                            <div>
                                <h1 class="font-semibold text-lg">Pemrosesan Cepat</h1>
                                <p class="text-slate-500">Siapkan obat-obatan Anda dalam waktu 2-3 jam.</p>
                            </div>
                        </div> 
                        
                        {{-- Verification Card --}}
                        <div class="bg-[#E3EDFB] flex flex-col gap-3.5 p-5.5 border border-[#96C4FF] rounded-xl md:flex-row">
                            {{-- Icon --}} 
                            <div class="bg-white relative flex items-center p-5.5 justify-center h-13 w-13 shadow-sm rounded-2xl">
                                <img src="{{ asset('assets/icon/shield-regular-icon.svg') }}" class="absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2" alt="">
                            </div> 

                            <div>
                                <h1 class="font-semibold text-lg">Diverifikasi oleh Apoteker</h1>
                                <p class="text-slate-500">Setiap resep ditinjau oleh apoteker berlisensi kami</p>
                            </div>
                        </div> 
                    </div>  
                </div>

                {{-- Image --}} 
                <div class="hidden lg:inline lg:justify-self-end">
                    <img src="{{ asset('assets/image/big-image-2.svg') }}" class="" alt="">
                </div>
            </div> 
        </section> 
        {{-- Recept Doctor Info Section End --}}

        {{-- Artikel Section Start --}} 
        <section>
            <div class="w-[90%] mx-auto px-5.5 py-12">
                {{-- Headline --}}
                <div class="text-center mb-10">
                    <span class="inline-flex items-center gap-2 bg-[#EEF3FB] text-[#3771C8] text-xs font-semibold px-3 py-1 rounded-full mb-3">
                        <i class="fa-solid fa-newspaper text-[10px]"></i>
                        Artikel Kesehatan
                    </span>
                    <h1 class="font-bold text-2xl lg:text-3xl text-slate-800">Tips &amp; Edukasi Kesehatan</h1>
                    <p class="text-slate-500 mt-2 text-sm max-w-lg mx-auto">
                        Informasi kesehatan terpercaya untuk Anda dan keluarga, dikurasi oleh tim apoteker kami.
                    </p>
                </div>

                {{-- ── Grid: 1 big left + 2 stacked right ─────────── --}}
                <div class="flex flex-col lg:flex-row gap-5">

                    {{-- LEFT: Feature Card --}}
                    <a href="{{ route('artikel.show', 'makanan-bergizi-untuk-imunitas') }}"
                       class="article-card lg:flex-1 bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_20px_rgba(55,113,200,0.07)] overflow-hidden block group">

                        <div class="relative h-56 lg:h-72 overflow-hidden bg-[#EEF3FB]">
                            <img class="article-img w-full h-full object-cover"
                                 src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800&q=80&auto=format&fit=crop"
                                 alt="Makanan Bergizi">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center gap-1.5 bg-[#3771C8] text-white text-[11px] font-semibold px-3 py-1 rounded-full shadow-sm">
                                    <i class="fa-solid fa-apple-whole text-[9px]"></i>
                                    Nutrisi
                                </span>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="flex items-center gap-3 text-[11px] text-slate-400 mb-3">
                                <span class="flex items-center gap-1">
                                    <i class="fa-regular fa-calendar text-[10px]"></i>
                                    10 Maret 2025
                                </span>
                                <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                <span class="flex items-center gap-1">
                                    <i class="fa-regular fa-clock text-[10px]"></i>
                                    5 menit baca
                                </span>
                            </div>
                            <h2 class="font-bold text-slate-800 text-lg lg:text-xl leading-snug mb-3 group-hover:text-[#3771C8] transition-colors duration-150">
                                7 Makanan Bergizi yang Wajib Ada di Meja Makan untuk Menjaga Imunitas Keluarga
                            </h2>
                            <p class="text-slate-500 text-sm leading-relaxed line-clamp-3">
                                Imunitas tubuh yang kuat dimulai dari pola makan yang tepat. Temukan 7 makanan bergizi tinggi yang mudah ditemukan di pasar Indonesia dan terbukti secara ilmiah meningkatkan daya tahan tubuh seluruh anggota keluarga.
                            </p>
                            <div class="flex items-center gap-2 mt-5 text-[#3771C8] text-sm font-semibold">
                                Baca Selengkapnya
                                <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-150"></i>
                            </div>
                        </div>
                    </a>

                    {{-- RIGHT: Two stacked cards --}}
                    <div class="lg:flex-1 flex flex-col gap-5">

                        {{-- Card 2 --}}
                        <a href="{{ route('artikel.show', 'gaya-hidup-sehat') }}"
                           class="article-card bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_20px_rgba(55,113,200,0.07)] overflow-hidden flex group">
                            <div class="relative w-36 sm:w-44 shrink-0 overflow-hidden bg-[#EEF3FB]">
                                <img class="article-img w-full h-full object-cover"
                                     src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&q=80&auto=format&fit=crop"
                                     alt="Gaya Hidup Sehat">
                            </div>
                            <div class="p-4 flex flex-col justify-between flex-1 min-w-0">
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 border border-green-200 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                            <i class="fa-solid fa-heart-pulse text-[8px]"></i>
                                            Gaya Hidup
                                        </span>
                                        <span class="text-[10px] text-slate-400 flex items-center gap-1">
                                            <i class="fa-regular fa-clock text-[9px]"></i> 4 menit
                                        </span>
                                    </div>
                                    <h2 class="font-bold text-slate-800 text-sm leading-snug mb-2 group-hover:text-[#3771C8] transition-colors duration-150 line-clamp-2">
                                        Rahasia Gaya Hidup Sehat: Kebiasaan Kecil yang Berdampak Besar pada Kesehatan Jangka Panjang
                                    </h2>
                                    <p class="text-slate-500 text-xs leading-relaxed line-clamp-2">
                                        Perubahan besar dimulai dari kebiasaan kecil. Pelajari 6 kebiasaan sederhana yang bisa langsung kamu terapkan mulai hari ini.
                                    </p>
                                </div>
                                <div class="flex items-center gap-1 mt-3 text-[#3771C8] text-xs font-semibold">
                                    Baca Selengkapnya
                                    <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform duration-150"></i>
                                </div>
                            </div>
                        </a>

                        {{-- Card 3 --}}
                        <a href="{{ route('artikel.show', 'tidur-cukup-untuk-kesehatan') }}"
                           class="article-card bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_20px_rgba(55,113,200,0.07)] overflow-hidden flex group">
                            <div class="relative w-36 sm:w-44 shrink-0 overflow-hidden bg-[#EEF3FB]">
                                <img class="article-img w-full h-full object-cover"
                                     src="https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?w=400&q=80&auto=format&fit=crop"
                                     alt="Tidur Cukup">
                            </div>
                            <div class="p-4 flex flex-col justify-between flex-1 min-w-0">
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="inline-flex items-center gap-1 bg-purple-50 text-purple-700 border border-purple-200 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                            <i class="fa-solid fa-moon text-[8px]"></i>
                                            Istirahat
                                        </span>
                                        <span class="text-[10px] text-slate-400 flex items-center gap-1">
                                            <i class="fa-regular fa-clock text-[9px]"></i> 3 menit
                                        </span>
                                    </div>
                                    <h2 class="font-bold text-slate-800 text-sm leading-snug mb-2 group-hover:text-[#3771C8] transition-colors duration-150 line-clamp-2">
                                        Mengapa Tidur 7–8 Jam Sehari Adalah Investasi Terbaik untuk Kesehatan Anda
                                    </h2>
                                    <p class="text-slate-500 text-xs leading-relaxed line-clamp-2">
                                        Kurang tidur bukan sekadar bikin ngantuk. Pelajari dampaknya terhadap imunitas, berat badan, dan kesehatan jantung Anda.
                                    </p>
                                </div>
                                <div class="flex items-center gap-1 mt-3 text-[#3771C8] text-xs font-semibold">
                                    Baca Selengkapnya
                                    <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform duration-150"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        {{-- Artikel Section End --}}
    </main> 
    <x-footer/>
</body>
</html>