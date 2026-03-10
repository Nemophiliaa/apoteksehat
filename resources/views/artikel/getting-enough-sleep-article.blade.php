<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengapa Tidur 7–8 Jam Itu Penting — Apotek Sehat</title>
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
         class="fixed top-0 left-0 h-[3px] bg-gradient-to-r from-purple-600 to-purple-400 z-[100]"
         style="width:0%">
    </div>

    <main class="pt-3">

        {{-- Hero Image --}}
        <div class="w-full h-64 lg:h-[420px] overflow-hidden relative">
            <img src="https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?w=1600&q=85&auto=format&fit=crop"
                 alt="Tidur Cukup"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent"></div>
            <div class="absolute bottom-6 left-6">
                <span class="inline-flex items-center gap-1.5 bg-purple-600 text-white text-xs font-semibold px-3 py-1.5 rounded-full shadow-md">
                    <i class="fa-solid fa-moon text-[10px]"></i>
                    Istirahat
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
                <span class="flex items-center gap-1.5"><i class="fa-regular fa-calendar"></i> 1 Maret 2025</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-user-doctor"></i> Tim Apoteker Apotek Sehat</span>
                <span class="flex items-center gap-1.5"><i class="fa-regular fa-clock"></i> 3 menit baca</span>
            </div>

            {{-- Title --}}
            <h1 class="font-bold text-2xl lg:text-3xl text-slate-800 leading-snug mb-6">
                Mengapa Tidur 7–8 Jam Sehari Adalah Investasi Terbaik untuk Kesehatan Anda
            </h1>

            <hr class="border-[#EEF1F7] mb-8">

            {{-- Intro --}}
            <p class="text-slate-500 leading-[1.8] text-[15px] mb-6">
                Di era produktivitas modern, tidur sering dianggap sebagai "pemborosan waktu". Padahal,
                National Sleep Foundation menegaskan bahwa tidur cukup adalah fondasi dari semua aspek
                kesehatan fisik dan mental. Kualitas hidup kamu sangat ditentukan oleh kualitas tidurmu.
            </p>

            {{-- Stats Row --}}
            <div class="grid grid-cols-3 gap-3 mb-8">
                <div class="bg-white border border-[#EEF1F7] rounded-2xl p-4 text-center hover:shadow-[0_4px_16px_rgba(124,58,237,0.08)] transition-shadow duration-200">
                    <p class="text-2xl font-bold text-purple-600 leading-none mb-1.5">1/3</p>
                    <p class="text-[11px] text-slate-500 leading-snug">Hidup kita dihabiskan untuk tidur</p>
                </div>
                <div class="bg-white border border-[#EEF1F7] rounded-2xl p-4 text-center hover:shadow-[0_4px_16px_rgba(124,58,237,0.08)] transition-shadow duration-200">
                    <p class="text-2xl font-bold text-purple-600 leading-none mb-1.5">7–8</p>
                    <p class="text-[11px] text-slate-500 leading-snug">Jam tidur ideal untuk orang dewasa</p>
                </div>
                <div class="bg-white border border-[#EEF1F7] rounded-2xl p-4 text-center hover:shadow-[0_4px_16px_rgba(124,58,237,0.08)] transition-shadow duration-200">
                    <p class="text-2xl font-bold text-purple-600 leading-none mb-1.5">3×</p>
                    <p class="text-[11px] text-slate-500 leading-snug">Lebih rentan sakit jika tidur &lt;6 jam</p>
                </div>
            </div>

            {{-- What happens section --}}
            <h3 class="font-bold text-[18px] text-slate-800 mb-3">Apa yang Terjadi pada Tubuh Saat Kamu Tidur?</h3>
            <p class="text-slate-500 leading-[1.8] text-[15px] mb-6">
                Tidur bukan sekadar istirahat pasif. Selama tidur, tubuh menjalankan proses vital:
                memperbaiki sel-sel rusak, mengkonsolidasi memori, membuang racun dari otak
                (melalui sistem glimfatik), dan memproduksi hormon pertumbuhan. Ini semua hanya
                bisa terjadi saat kamu tidur — tidak bisa "diganti" dengan istirahat lainnya.
            </p>

            <h3 class="font-bold text-[18px] text-slate-800 mb-4">Dampak Kurang Tidur yang Sering Diabaikan</h3>

            {{-- Impact Card 1 --}}
            <div class="bg-purple-50 border border-purple-100 rounded-2xl p-5 mb-3">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center shrink-0 text-lg">🧠</div>
                    <div>
                        <p class="font-semibold text-slate-700 text-[15px] mb-1">Penurunan Fungsi Kognitif</p>
                        <p class="text-[13px] text-slate-500 leading-[1.7]">
                            Kurang tidur menurunkan konsentrasi, memori, dan kemampuan pengambilan keputusan secara signifikan — setara dengan efek mabuk alkohol.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Impact Card 2 --}}
            <div class="bg-purple-50 border border-purple-100 rounded-2xl p-5 mb-3">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-red-100 flex items-center justify-center shrink-0 text-lg">❤️</div>
                    <div>
                        <p class="font-semibold text-slate-700 text-[15px] mb-1">Risiko Penyakit Jantung</p>
                        <p class="text-[13px] text-slate-500 leading-[1.7]">
                            Tidur kurang dari 6 jam per malam meningkatkan risiko penyakit jantung koroner dan hipertensi hingga 48% menurut studi European Heart Journal.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Impact Card 3 --}}
            <div class="bg-purple-50 border border-purple-100 rounded-2xl p-5 mb-3">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-orange-100 flex items-center justify-center shrink-0 text-lg">⚖️</div>
                    <div>
                        <p class="font-semibold text-slate-700 text-[15px] mb-1">Berat Badan Naik</p>
                        <p class="text-[13px] text-slate-500 leading-[1.7]">
                            Kurang tidur meningkatkan hormon ghrelin (nafsu makan) dan menurunkan leptin (rasa kenyang), membuat kamu cenderung makan lebih banyak.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Impact Card 4 --}}
            <div class="bg-purple-50 border border-purple-100 rounded-2xl p-5 mb-8">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center shrink-0 text-lg">🛡️</div>
                    <div>
                        <p class="font-semibold text-slate-700 text-[15px] mb-1">Imunitas Melemah</p>
                        <p class="text-[13px] text-slate-500 leading-[1.7]">
                            Tidur adalah waktu tubuh memproduksi sitokin — protein yang melawan infeksi dan peradangan. Kurang tidur = pertahanan tubuh yang lebih lemah.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tips --}}
            <h3 class="font-bold text-[18px] text-slate-800 mb-4">5 Tips Praktis untuk Tidur Lebih Berkualitas</h3>
            <div class="flex flex-col gap-3 mb-5">
                <div class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-600 mt-[0.6rem] shrink-0"></span>
                    <p class="text-slate-500 text-[15px] leading-[1.7]">Tetapkan jam tidur dan bangun yang konsisten, bahkan di akhir pekan</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-600 mt-[0.6rem] shrink-0"></span>
                    <p class="text-slate-500 text-[15px] leading-[1.7]">Jaga suhu kamar antara 18–22°C — suhu ideal untuk tidur nyenyak</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-600 mt-[0.6rem] shrink-0"></span>
                    <p class="text-slate-500 text-[15px] leading-[1.7]">Hindari kafein (kopi, teh, minuman berenergi) setelah jam 2 siang</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-600 mt-[0.6rem] shrink-0"></span>
                    <p class="text-slate-500 text-[15px] leading-[1.7]">Buat rutinitas "wind-down" 30–60 menit sebelum tidur: mandi air hangat, stretching, atau membaca</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-600 mt-[0.6rem] shrink-0"></span>
                    <p class="text-slate-500 text-[15px] leading-[1.7]">Pastikan kamar benar-benar gelap — gunakan tirai blackout atau masker mata jika perlu</p>
                </div>
            </div>

            <p class="text-slate-500 leading-[1.8] text-[15px] mb-8">
                Tidur berkualitas bukan kemewahan — ini kebutuhan biologis. Mulai hargai tidurmu
                sama seperti kamu menghargai olahraga dan makanan sehat. Tubuhmu akan berterima kasih.
            </p>

            {{-- CTA Box --}}
            <div class="bg-purple-50 border border-purple-200 rounded-2xl p-6 mb-10">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-moon text-white text-sm"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 mb-1">Kesulitan Tidur?</h4>
                        <p class="text-sm text-slate-500 mb-3">
                            Apotek Sehat menyediakan suplemen melatonin dan herbal tidur berkualitas yang aman dan terstandarisasi.
                            Konsultasikan dengan apoteker kami sebelum memulai.
                        </p>
                        <a href="{{ route('katalok') }}"
                           class="inline-flex items-center gap-2 bg-purple-600 text-white text-sm font-semibold px-4 py-2 rounded-xl hover:bg-purple-700 transition-colors duration-150">
                            <i class="fa-solid fa-bag-shopping text-xs"></i>
                            Lihat Produk Tidur
                        </a>
                    </div>
                </div>
            </div>

            {{-- Other Articles --}}
            <div class="pt-8 border-t border-[#EEF1F7]">
                <h3 class="font-bold text-slate-800 mb-5">Artikel Lainnya</h3>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('artikel.show', 'makanan-bergizi-untuk-imunitas') }}"
                       class="flex-1 bg-white rounded-2xl border border-[#EEF1F7] p-4 flex items-center gap-3 hover:border-[#3771C8] hover:bg-[#EEF3FB] transition-all duration-150 group">
                        <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0">
                            <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=120&q=80&auto=format&fit=crop" class="w-full h-full object-cover" alt="">
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-[#3771C8] font-semibold mb-0.5">Nutrisi</p>
                            <p class="text-sm font-semibold text-slate-700 group-hover:text-[#3771C8] transition-colors line-clamp-2">7 Makanan Bergizi untuk Menjaga Imunitas Keluarga</p>
                        </div>
                    </a>
                    <a href="{{ route('artikel.show', 'gaya-hidup-sehat') }}"
                       class="flex-1 bg-white rounded-2xl border border-[#EEF1F7] p-4 flex items-center gap-3 hover:border-[#3771C8] hover:bg-[#EEF3FB] transition-all duration-150 group">
                        <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0">
                            <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=120&q=80&auto=format&fit=crop" class="w-full h-full object-cover" alt="">
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-green-600 font-semibold mb-0.5">Gaya Hidup</p>
                            <p class="text-sm font-semibold text-slate-700 group-hover:text-[#3771C8] transition-colors line-clamp-2">Rahasia Gaya Hidup Sehat: Kebiasaan Kecil yang Berdampak Besar</p>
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