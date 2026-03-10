<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7 Makanan Bergizi untuk Imunitas — Apotek Sehat</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])
</head>
<body class="font-[poppins] bg-[#F7F9FC] min-h-screen">

    {{-- Reading progress bar --}}
    <div id="readProgress"
         class="fixed top-0 left-0 h-[3px] bg-gradient-to-r from-[#3771C8] to-[#6fa3f5] z-[100]"
         style="width:0%">
    </div>

    <main class="pt-3">

        {{-- Hero Image --}}
        <div class="w-full h-64 lg:h-[420px] overflow-hidden relative">
            <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=1600&q=85&auto=format&fit=crop"
                 alt="Makanan Bergizi"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
            <div class="absolute bottom-6 left-6">
                <span class="inline-flex items-center gap-1.5 bg-[#3771C8] text-white text-xs font-semibold px-3 py-1.5 rounded-full shadow-md">
                    <i class="fa-solid fa-apple-whole text-[10px]"></i>
                    Nutrisi
                </span>
            </div>
        </div>

        <div class="w-[92%] max-w-3xl mx-auto py-10 animate__animated animate__fadeIn animate__fast">

            {{-- Back --}}
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 text-slate-500 text-sm font-medium px-4 py-2 rounded-xl mb-6 hover:text-[#3771C8] hover:bg-[#EEF3FB] transition-colors duration-150">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                Kembali ke Beranda
            </a>

            {{-- Meta --}}
            <div class="flex flex-wrap items-center gap-4 text-[11px] text-slate-400 mb-4">
                <span class="flex items-center gap-1.5"><i class="fa-regular fa-calendar"></i> 10 Maret 2025</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-user-doctor"></i> Tim Apoteker Apotek Sehat</span>
                <span class="flex items-center gap-1.5"><i class="fa-regular fa-clock"></i> 5 menit baca</span>
            </div>

            {{-- Title --}}
            <h1 class="font-bold text-2xl lg:text-3xl text-slate-800 leading-snug mb-6">
                7 Makanan Bergizi yang Wajib Ada di Meja Makan untuk Menjaga Imunitas Keluarga
            </h1>

            <hr class="border-[#EEF1F7] mb-8">

            {{-- Intro --}}
            <p class="text-slate-500 leading-[1.8] text-[15px] mb-6">
                Sistem imun yang kuat adalah pertahanan pertama tubuh melawan berbagai penyakit.
                Kabar baiknya, kamu tidak perlu suplemen mahal untuk menjaganya — cukup dengan
                memilih makanan yang tepat setiap hari. Berikut 7 makanan yang secara ilmiah
                terbukti membantu memperkuat imunitas tubuh kamu dan keluarga.
            </p>

            {{-- Food Card 1 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-4 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center shrink-0 text-2xl">🍊</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">1. Jeruk dan Buah Sitrus</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Vitamin C dalam jeruk, lemon, dan grapefruit membantu meningkatkan produksi sel darah putih
                            yang berperan krusial dalam melawan infeksi. Konsumsi satu buah jeruk segar setiap hari
                            sudah cukup memenuhi kebutuhan vitamin C harianmu.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Food Card 2 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-4 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center shrink-0 text-2xl">🫑</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">2. Paprika Merah</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Mengejutkan tapi nyata: paprika merah mengandung vitamin C dua kali lebih banyak dibanding jeruk.
                            Selain itu, paprika kaya beta-karoten yang baik untuk kesehatan mata dan kulit.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Food Card 3 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-4 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0 text-2xl">🥦</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">3. Brokoli</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Brokoli adalah salah satu sayuran paling bergizi di dunia. Kaya vitamin A, C, dan E,
                            serta serat dan antioksidan. Cara terbaik memasaknya adalah dengan dikukus sebentar
                            agar nutrisinya tetap terjaga.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Food Card 4 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-4 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center shrink-0 text-2xl">🧄</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">4. Bawang Putih</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Bawang putih telah digunakan sebagai obat alami sejak ribuan tahun lalu.
                            Senyawa allicin di dalamnya terbukti memiliki sifat antimikroba dan antivirus
                            yang kuat. Tambahkan ke masakan sehari-hari untuk mendapatkan manfaatnya.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Food Card 5 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-4 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-yellow-50 flex items-center justify-center shrink-0 text-2xl">🫚</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">5. Jahe</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Jahe mengandung gingerol, senyawa bioaktif dengan efek anti-inflamasi dan antioksidan tinggi.
                            Secangkir teh jahe hangat bisa membantu meredakan tenggorokan dan memperkuat
                            pertahanan tubuh, terutama di musim hujan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Food Card 6 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-4 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0 text-2xl">🥬</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">6. Bayam</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Bayam kaya vitamin C, antioksidan, dan beta-karoten yang semuanya meningkatkan
                            kemampuan sistem imun dalam melawan infeksi. Masak sebentar agar nutrisinya
                            tetap terjaga tapi lebih mudah dicerna.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Food Card 7 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-8 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center shrink-0 text-2xl">🫙</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">7. Yogurt</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Yogurt mengandung probiotik — bakteri baik yang menjaga kesehatan usus.
                            Karena 70% sistem imun berada di saluran pencernaan, menjaga kesehatan usus
                            sama artinya dengan menjaga imunitas. Pilih yogurt plain tanpa tambahan gula berlebih.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tips --}}
            <h3 class="font-bold text-[18px] text-slate-800 mb-4">Tips Praktis Menerapkan Pola Makan Sehat</h3>
            <div class="flex flex-col gap-3 mb-8">
                <div class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#3771C8] mt-[0.6rem] shrink-0"></span>
                    <p class="text-slate-500 text-[15px] leading-[1.7]">Variasikan warna sayur dan buah dalam satu piring — semakin berwarna, semakin beragam nutrisinya</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#3771C8] mt-[0.6rem] shrink-0"></span>
                    <p class="text-slate-500 text-[15px] leading-[1.7]">Pilih metode memasak kukus atau rebus dibanding menggoreng untuk mempertahankan vitamin</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#3771C8] mt-[0.6rem] shrink-0"></span>
                    <p class="text-slate-500 text-[15px] leading-[1.7]">Konsumsi minimal 5 porsi buah dan sayuran per hari</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#3771C8] mt-[0.6rem] shrink-0"></span>
                    <p class="text-slate-500 text-[15px] leading-[1.7]">Minum air putih minimal 8 gelas sehari untuk mendukung fungsi sel imun</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#3771C8] mt-[0.6rem] shrink-0"></span>
                    <p class="text-slate-500 text-[15px] leading-[1.7]">Batasi gula dan makanan olahan yang dapat melemahkan respons imun</p>
                </div>
            </div>

            {{-- CTA Box --}}
            <div class="bg-[#EEF3FB] border border-[#d0e0f7] rounded-2xl p-6 mb-10">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#3771C8] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-pills text-white text-sm"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 mb-1">Butuh Suplemen Imunitas?</h4>
                        <p class="text-sm text-slate-500 mb-3">
                            Apotek Sehat menyediakan berbagai suplemen vitamin C, zinc, dan multivitamin berkualitas
                            yang dapat melengkapi pola makan sehatmu.
                        </p>
                        <a href="{{ route('katalok') }}"
                           class="inline-flex items-center gap-2 bg-[#3771C8] text-white text-sm font-semibold px-4 py-2 rounded-xl hover:bg-[#2b5fb3] transition-colors duration-150">
                            <i class="fa-solid fa-bag-shopping text-xs"></i>
                            Lihat Produk
                        </a>
                    </div>
                </div>
            </div>

            {{-- Other Articles --}}
            <div class="pt-8 border-t border-[#EEF1F7]">
                <h3 class="font-bold text-slate-800 mb-5">Artikel Lainnya</h3>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('artikel.show', 'gaya-hidup-sehat') }}"
                       class="flex-1 bg-white rounded-2xl border border-[#EEF1F7] p-4 flex items-center gap-3 hover:border-[#3771C8] hover:bg-[#EEF3FB] transition-all duration-150 group">
                        <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0">
                            <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=120&q=80&auto=format&fit=crop" class="w-full h-full object-cover" alt="">
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-[#3771C8] font-semibold mb-0.5">Gaya Hidup</p>
                            <p class="text-sm font-semibold text-slate-700 group-hover:text-[#3771C8] transition-colors line-clamp-2">Rahasia Gaya Hidup Sehat: Kebiasaan Kecil yang Berdampak Besar</p>
                        </div>
                    </a>
                    <a href="{{ route('artikel.show', 'tidur-cukup-untuk-kesehatan') }}"
                       class="flex-1 bg-white rounded-2xl border border-[#EEF1F7] p-4 flex items-center gap-3 hover:border-[#3771C8] hover:bg-[#EEF3FB] transition-all duration-150 group">
                        <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0">
                            <img src="https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?w=120&q=80&auto=format&fit=crop" class="w-full h-full object-cover" alt="">
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-purple-600 font-semibold mb-0.5">Istirahat</p>
                            <p class="text-sm font-semibold text-slate-700 group-hover:text-[#3771C8] transition-colors line-clamp-2">Mengapa Tidur 7–8 Jam Sehari Adalah Investasi Terbaik</p>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </main>

    <x-footer/>

    <script>
        window.addEventListener('scroll', function () {
            var s = document.body.scrollTop || document.documentElement.scrollTop;
            var h = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            document.getElementById('readProgress').style.width = ((s / h) * 100) + '%';
        }, { passive: true });
    </script>
</body>
</html>