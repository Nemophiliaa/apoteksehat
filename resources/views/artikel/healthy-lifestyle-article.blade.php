<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rahasia Gaya Hidup Sehat — Apotek Sehat</title>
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
         class="fixed top-0 left-0 h-[3px] bg-gradient-to-r from-green-500 to-[#3771C8] z-[100]"
         style="width:0%">
    </div>

    <main class="pt-3">

        {{-- Hero Image --}}
        <div class="w-full h-64 lg:h-[420px] overflow-hidden relative">
            <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=1600&q=85&auto=format&fit=crop"
                 alt="Gaya Hidup Sehat"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
            <div class="absolute bottom-6 left-6">
                <span class="inline-flex items-center gap-1.5 bg-green-600 text-white text-xs font-semibold px-3 py-1.5 rounded-full shadow-md">
                    <i class="fa-solid fa-heart-pulse text-[10px]"></i>
                    Gaya Hidup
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
                <span class="flex items-center gap-1.5"><i class="fa-regular fa-calendar"></i> 5 Maret 2025</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-user-doctor"></i> Tim Apoteker Apotek Sehat</span>
                <span class="flex items-center gap-1.5"><i class="fa-regular fa-clock"></i> 4 menit baca</span>
            </div>

            {{-- Title --}}
            <h1 class="font-bold text-2xl lg:text-3xl text-slate-800 leading-snug mb-6">
                Rahasia Gaya Hidup Sehat: Kebiasaan Kecil yang Berdampak Besar pada Kesehatan Jangka Panjang
            </h1>

            <hr class="border-[#EEF1F7] mb-8">

            {{-- Intro --}}
            <p class="text-slate-500 leading-[1.8] text-[15px] mb-6">
                Kesehatan jangka panjang bukan soal diet ekstrem atau olahraga maraton — melainkan tentang
                konsistensi dalam kebiasaan kecil sehari-hari. Penelitian menunjukkan bahwa perubahan kecil
                yang dilakukan secara konsisten menghasilkan dampak jauh lebih besar dibandingkan perubahan
                drastis yang tidak bertahan lama. Berikut 6 kebiasaan sederhana yang bisa langsung kamu mulai hari ini.
            </p>

            {{-- Habit Card 1 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-4 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center shrink-0 text-xl">🌅</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">1. Mulai Pagi dengan Segelas Air Putih</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Setelah 7–8 jam tidur, tubuh kamu dalam kondisi dehidrasi ringan. Minum segelas air
                            (250ml) begitu bangun tidur membantu mengaktifkan organ internal, meningkatkan metabolisme,
                            dan memulai proses detoksifikasi alami tubuh.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Habit Card 2 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-4 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center shrink-0 text-xl">🚶</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">2. Bergerak 30 Menit Setiap Hari</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Tidak harus gym — jalan kaki santai, bersepeda, atau bahkan naik tangga sudah cukup.
                            WHO merekomendasikan minimal 150 menit aktivitas fisik sedang per minggu. Pecah menjadi
                            30 menit per hari, 5 hari seminggu, dan rasakan perbedaannya dalam sebulan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Habit Card 3 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-4 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-green-50 flex items-center justify-center shrink-0 text-xl">🥗</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">3. Isi Setengah Piring dengan Sayur dan Buah</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Metode "Isi Piringku" dari Kemenkes RI menyarankan setengah piring diisi sayur dan buah,
                            seperempat protein, dan seperempat karbohidrat. Cara sederhana ini memastikan kamu
                            mendapat nutrisi seimbang tanpa perlu menghitung kalori.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Habit Card 4 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-4 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0 text-xl">📱</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">4. Batasi Screen Time Sebelum Tidur</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Cahaya biru dari layar HP mengganggu produksi melatonin — hormon tidur. Matikan gadget
                            minimal 30 menit sebelum tidur. Ganti dengan membaca buku, stretching ringan, atau
                            meditasi singkat untuk kualitas tidur yang lebih baik.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Habit Card 5 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-4 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-purple-50 flex items-center justify-center shrink-0 text-xl">🧘</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">5. Kelola Stres dengan Teknik Pernapasan</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            Stres kronis melemahkan sistem imun. Teknik 4-7-8: tarik napas 4 detik, tahan 7 detik,
                            buang 8 detik. Lakukan 3–4 kali saat merasa tegang. Terbukti secara klinis menurunkan
                            kadar kortisol (hormon stres) dalam waktu singkat.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Habit Card 6 --}}
            <div class="bg-white border border-[#EEF1F7] rounded-2xl p-5 mb-8 hover:shadow-[0_8px_24px_rgba(55,113,200,0.10)] transition-shadow duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-yellow-50 flex items-center justify-center shrink-0 text-xl">☀️</div>
                    <div>
                        <h3 class="font-bold text-[17px] text-slate-800 mb-2">6. Paparan Sinar Matahari Pagi</h3>
                        <p class="text-slate-500 leading-[1.8] text-[15px]">
                            10–15 menit di bawah sinar matahari pagi (sebelum jam 9) membantu tubuh memproduksi
                            vitamin D secara alami. Vitamin D berperan dalam regulasi sistem imun, kesehatan tulang,
                            dan menjaga mood tetap positif sepanjang hari.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Closing --}}
            <h3 class="font-bold text-[18px] text-slate-800 mb-3">Kunci Suksesnya: Konsistensi, Bukan Kesempurnaan</h3>
            <p class="text-slate-500 leading-[1.8] text-[15px] mb-8">
                Jangan mencoba menerapkan semua kebiasaan sekaligus. Mulai dari satu kebiasaan saja,
                lakukan selama 21 hari hingga menjadi rutinitas, lalu tambahkan kebiasaan berikutnya.
                Ingat: progress, bukan perfection.
            </p>

            {{-- CTA Box --}}
            <div class="bg-green-50 border border-green-200 rounded-2xl p-6 mb-10">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-green-500 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-heart text-white text-sm"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 mb-1">Dukung Gaya Hidup Sehatmu</h4>
                        <p class="text-sm text-slate-500 mb-3">
                            Lengkapi perjalanan sehat kamu dengan vitamin dan suplemen berkualitas dari Apotek Sehat.
                        </p>
                        <a href="{{ route('katalok') }}"
                           class="inline-flex items-center gap-2 bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-xl hover:bg-green-700 transition-colors duration-150">
                            <i class="fa-solid fa-bag-shopping text-xs"></i>
                            Belanja Suplemen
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