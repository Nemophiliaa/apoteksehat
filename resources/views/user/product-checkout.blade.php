<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Checkout</title>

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

    {{-- Vite JS Loader --}}
    @vite(['resources/js/app.js'])
</head>

<body class="font-[poppins] bg-[#F7F9FC] min-h-screen"
      onload="initPaymentMethod();">

    {{-- Top accent bar --}}
    <div class="fixed top-0 left-0 right-0 h-[3px] bg-gradient-to-r from-[#3771C8] to-[#6fa3f5] z-50"></div>

    <div class="w-[92%] max-w-6xl mx-auto py-10 pt-12">

        {{-- Back --}}
        <a href="{{ route('keranjang') }}"
           class="inline-flex items-center gap-2 text-slate-500 text-sm font-medium px-4 py-2 rounded-xl mb-7 hover:text-[#3771C8] hover:bg-[#EEF3FB] transition-colors duration-150">
            <i class="fa-solid fa-arrow-left text-xs"></i>
            <span>Kembali ke Keranjang</span>
        </a>

        {{-- Headline --}}
        <header class="text-center space-y-2 mb-10">
            <h1 class="font-bold text-2xl lg:text-3xl text-slate-800">Checkout</h1>
            <p class="text-slate-500 text-sm">Isi semua data yang dibutuhkan untuk menyelesaikan pesanan.</p>
        </header>

        {{-- Prescription Warning Banner (if needed) --}}
        @if($needsPrescription)
            <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl px-5 py-4 mb-6 text-sm animate__animated animate__fadeIn">
                <i class="fa-solid fa-triangle-exclamation text-amber-500 text-base shrink-0"></i>
                <p>Beberapa produk dalam pesanan ini <span class="font-semibold">memerlukan resep dokter</span>. Silakan lampirkan resep yang valid di bawah ini.</p>
            </div>
        @endif

        {{-- Main Form --}}
        <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
            @csrf

            {{-- Pass cart_ids from previous page --}}
            @foreach($cartItems as $item)
                <input type="hidden" name="cart_ids[]" value="{{ $item->id }}">
            @endforeach

            {{-- Hidden payment method input --}}
            <input type="hidden" name="payment_method" id="paymentMethodInput" value="cod">

            {{-- Hidden prescription input --}}
            <input type="hidden" name="prescription_id" id="prescriptionIdInput" value="">

            <div class="flex flex-col lg:flex-row gap-6 items-start">

                {{-- ── LEFT COLUMN: Form + Payment ───────────────── --}}
                <div class="flex flex-col gap-5 flex-1 w-full">

                    {{-- Delivery Info Card --}}
                    <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                        <h2 class="text-base font-bold text-slate-800 mb-5 flex items-center gap-2">
                            <span class="w-7 h-7 rounded-full bg-[#EEF3FB] flex items-center justify-center">
                                <i class="fa-solid fa-location-dot text-[#3771C8] text-xs"></i>
                            </span>
                            Informasi Pengiriman
                        </h2>

                        {{-- Full Name --}}
                        <div class="mb-4">
                            <label for="recipient_name" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Nama Lengkap Penerima <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="recipient_name"
                                id="recipient_name"
                                placeholder="Contoh: Budi Santoso"
                                required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 outline-none ring-2 ring-transparent focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition-all duration-200 bg-[#F7F9FC] placeholder:text-slate-400">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            {{-- Phone --}}
                            <div>
                                <label for="recipient_phone" class="block text-sm font-medium text-slate-700 mb-1.5">
                                    No. Telepon <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="tel"
                                    name="recipient_phone"
                                    id="recipient_phone"
                                    placeholder="Contoh: 08123456789"
                                    required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 outline-none ring-2 ring-transparent focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition-all duration-200 bg-[#F7F9FC] placeholder:text-slate-400">
                            </div>

                            {{-- Postal Code --}}
                            <div>
                                <label for="postal_code" class="block text-sm font-medium text-slate-700 mb-1.5">
                                    Kode Pos <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="postal_code"
                                    id="postal_code"
                                    placeholder="Contoh: 12345"
                                    required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 outline-none ring-2 ring-transparent focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition-all duration-200 bg-[#F7F9FC] placeholder:text-slate-400">
                            </div>
                        </div>

                        {{-- Address --}}
                        <div>
                            <label for="full_address" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                name="full_address"
                                id="full_address"
                                rows="3"
                                placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan..."
                                required
                                class="w-full resize-none px-4 py-3 rounded-xl border border-slate-200 text-sm text-slate-800 outline-none ring-2 ring-transparent focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition-all duration-200 bg-[#F7F9FC] placeholder:text-slate-400"></textarea>
                        </div>
                    </div>

                    {{-- Payment Method Card --}}
                    <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                        <h2 class="text-base font-bold text-slate-800 mb-5 flex items-center gap-2">
                            <span class="w-7 h-7 rounded-full bg-[#EEF3FB] flex items-center justify-center">
                                <i class="fa-solid fa-credit-card text-[#3771C8] text-xs"></i>
                            </span>
                            Metode Pembayaran
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            {{-- COD --}}
                            <div
                                id="method-cod"
                                onclick="selectPayment('cod')"
                                class="payment-option cursor-pointer flex items-center gap-4 p-4 rounded-xl border-2 border-[#3771C8] bg-[#EEF3FB] transition-all duration-150 select-none">
                                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shrink-0 shadow-sm">
                                    <i class="fa-solid fa-truck text-[#3771C8] text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800 text-sm">Cash on Delivery</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Bayar saat barang tiba</p>
                                </div>
                                <div id="check-cod" class="ml-auto w-5 h-5 rounded-full bg-[#3771C8] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-check text-white text-[9px]"></i>
                                </div>
                            </div>

                            {{-- E-Wallet --}}
                            <div
                                id="method-e_wallet"
                                onclick="selectPayment('e_wallet')"
                                class="payment-option cursor-pointer flex items-center gap-4 p-4 rounded-xl border-2 border-slate-200 bg-white transition-all duration-150 select-none">
                                <div class="w-10 h-10 rounded-full bg-[#F7F9FC] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-wallet text-slate-400 text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800 text-sm">E-Wallet</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Bayar lewat dompet digital</p>
                                </div>
                                <div id="check-e_wallet" class="ml-auto w-5 h-5 rounded-full bg-slate-200 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-check text-white text-[9px]"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Prescription Card (only if needed) --}}
                    @if($needsPrescription)
                        <div class="bg-white rounded-2xl border border-amber-200 shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                            <h2 class="text-base font-bold text-slate-800 mb-1 flex items-center gap-2">
                                <span class="w-7 h-7 rounded-full bg-amber-50 flex items-center justify-center">
                                    <i class="fa-solid fa-file-medical text-amber-500 text-xs"></i>
                                </span>
                                Resep Dokter
                            </h2>
                            <p class="text-xs text-slate-500 mb-5 ml-9">Pilih resep yang sudah diverifikasi atau upload baru.</p>

                            @if($prescriptions->isNotEmpty())
                                {{-- Has approved prescriptions --}}
                                <div class="flex flex-col gap-3">
                                    @foreach($prescriptions as $rx)
                                        <label
                                            class="prescription-option flex items-center gap-4 p-4 rounded-xl border-2 border-slate-200 bg-[#F7F9FC] cursor-pointer hover:border-[#3771C8] hover:bg-[#EEF3FB] transition-all duration-150"
                                            onclick="selectPrescription({{ $rx->id }}, this)">
                                            <div class="w-10 h-10 rounded-xl overflow-hidden shrink-0 bg-slate-100">
                                                <img src="{{ $rx->file_path ? Storage::url($rx->file_path) : asset('assets/img/resep-placeholder.png') }}"
                                                     alt="Resep"
                                                     class="w-full h-full object-cover">
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="font-semibold text-sm text-slate-800 truncate">Resep #{{ $rx->id }}</p>
                                                <p class="text-[11px] text-slate-500 mt-0.5">
                                                    Berlaku hingga: {{ \Carbon\Carbon::parse($rx->expired_at)->format('d M Y') }}
                                                </p>
                                                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full mt-1">
                                                    <i class="fa-solid fa-circle-check text-[9px]"></i> Terverifikasi
                                                </span>
                                            </div>
                                            <div class="rx-check w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center shrink-0 transition-all duration-150">
                                                <i class="fa-solid fa-check text-white text-[9px]"></i>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>

                                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center gap-2 text-sm text-slate-500">
                                    <i class="fa-solid fa-circle-info text-[#3771C8] text-xs"></i>
                                    Resep tidak sesuai?
                                    <a href="{{ route('resep.index') }}" class="text-[#3771C8] font-semibold hover:underline">Upload resep baru</a>
                                </div>

                            @else
                                {{-- No prescriptions at all --}}
                                <div class="flex flex-col items-center justify-center py-8 text-center">
                                    <div class="w-16 h-16 rounded-full bg-amber-50 flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-file-circle-xmark text-amber-400 text-2xl"></i>
                                    </div>
                                    <p class="font-semibold text-slate-700 text-sm mb-1">Belum ada resep terverifikasi</p>
                                    <p class="text-xs text-slate-400 mb-5">Kamu perlu upload resep dokter terlebih dahulu<br>sebelum melanjutkan pesanan ini.</p>
                                    <a href="{{ route('resep.index') }}"
                                       class="inline-flex items-center gap-2 bg-[#3771C8] hover:bg-[#2b5fb3] text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors duration-150 shadow-[0_4px_14px_rgba(55,113,200,0.22)]">
                                        <i class="fa-solid fa-upload text-xs"></i>
                                        Upload Resep Sekarang
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif

                </div>

                {{-- ── RIGHT COLUMN: Order Detail + Summary ──────── --}}
                <div class="w-full lg:w-[380px] shrink-0 flex flex-col gap-5 lg:sticky lg:top-6">

                    {{-- Order Items --}}
                    <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                        <h2 class="text-base font-bold text-slate-800 mb-5 flex items-center gap-2">
                            <span class="w-7 h-7 rounded-full bg-[#EEF3FB] flex items-center justify-center">
                                <i class="fa-solid fa-box text-[#3771C8] text-xs"></i>
                            </span>
                            Detail Pesanan
                            <span class="ml-auto text-xs font-medium text-slate-400">{{ $cartItems->count() }} item</span>
                        </h2>

                        <div class="flex flex-col gap-4">
                            @foreach($cartItems as $item)
                                <div class="flex items-center gap-3">
                                    {{-- Product Image --}}
                                    <div class="relative w-16 h-16 shrink-0 rounded-xl overflow-hidden bg-[#EEF3FB]">
                                        <img
                                            src="{{ $item->product->image ? Storage::url($item->product->image) : asset('assets/img/product-placeholder.png') }}"
                                            alt="{{ $item->product->name }}"
                                            class="w-full h-full object-cover">
                                        @if($item->product->requires_prescription)
                                            <div class="absolute top-0.5 right-0.5 bg-amber-400 text-white text-[7px] font-bold px-1 py-0.5 rounded leading-tight">
                                                Resep
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Product Info --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="inline-flex items-center gap-1 bg-[#EEF3FB] text-[#3771C8] text-[10px] font-medium px-2 py-0.5 rounded-full mb-1">
                                            <i class="fa-solid fa-tag text-[8px]"></i>
                                            {{ $item->product->category->name }}
                                        </div>
                                        <p class="font-semibold text-slate-800 text-sm leading-snug truncate">{{ $item->product->name }}</p>
                                        <div class="flex items-center justify-between mt-1">
                                            <p class="text-xs text-slate-500">{{ $item->quantity }} × Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                                            <p class="text-sm font-bold text-[#3771C8]">
                                                Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                @if(!$loop->last)
                                    <hr class="border-[#EEF1F7]">
                                @endif
                            @endforeach
                        </div>
                    </div>

                    {{-- Order Summary --}}
                    <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                        <h2 class="text-base font-bold text-slate-800 mb-5 flex items-center gap-2">
                            <span class="w-7 h-7 rounded-full bg-[#EEF3FB] flex items-center justify-center">
                                <i class="fa-solid fa-receipt text-[#3771C8] text-xs"></i>
                            </span>
                            Ringkasan Pembayaran
                        </h2>

                        <div class="space-y-3 text-sm text-slate-600 mb-4">
                            <div class="flex justify-between items-center">
                                <span>Subtotal ({{ $cartItems->count() }} item)</span>
                                <span class="font-semibold text-slate-800">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span>Biaya Pengiriman</span>
                                <span class="font-semibold text-slate-800">Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <hr class="border-[#EEF1F7] my-4">

                        <div class="flex justify-between items-center mb-6">
                            <span class="font-bold text-slate-800">Total Pembayaran</span>
                            <span class="text-xl font-bold text-[#3771C8]">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        {{-- Submit --}}
                        @if($needsPrescription && $prescriptions->isEmpty())
                            {{-- Tidak bisa checkout sama sekali tanpa resep --}}
                            <button
                                type="button"
                                disabled
                                class="w-full flex items-center justify-center gap-2 bg-slate-300 text-white py-3.5 rounded-[14px] font-semibold text-sm cursor-not-allowed">
                                <i class="fa-solid fa-file-medical text-xs"></i>
                                Upload Resep Terlebih Dahulu
                            </button>
                        @elseif($needsPrescription && $prescriptions->isNotEmpty())
                            {{-- Ada resep, tapi wajib pilih dulu — tombol disabled sampai dipilih --}}
                            <button
                                id="submitBtn"
                                type="submit"
                                disabled
                                class="w-full flex items-center justify-center gap-2 bg-slate-300 text-slate-500 py-3.5 rounded-[14px] font-semibold text-sm cursor-not-allowed transition-all duration-200">
                                <i class="fa-solid fa-file-medical text-xs"></i>
                                Pilih Resep Terlebih Dahulu
                            </button>
                        @else
                            {{-- Tidak perlu resep — langsung aktif --}}
                            <button
                                id="submitBtn"
                                type="submit"
                                class="w-full flex items-center justify-center gap-2 bg-[#3771C8] hover:bg-[#2b5fb3] text-white py-3.5 rounded-[14px] font-semibold text-sm shadow-[0_4px_18px_rgba(55,113,200,0.22)] hover:shadow-[0_6px_24px_rgba(55,113,200,0.30)] hover:-translate-y-px active:translate-y-0 transition-all duration-150 cursor-pointer">
                                <i class="fa-solid fa-lock text-xs"></i>
                                Buat Pesanan
                            </button>
                        @endif

                        <p class="text-center text-[10px] text-slate-400 mt-3">
                            <i class="fa-solid fa-shield-halved mr-1"></i>
                            Data Anda aman dan terenkripsi
                        </p>
                    </div>

                </div>
            </div>
        </form>
    </div>

    {{-- Main Footer --}}
    <x-footer/>

    <script>
        // ── Payment Method Selection ─────────────────────────────
        function initPaymentMethod() {
            selectPayment('cod');
        }

        function selectPayment(method) {
            var methods = ['cod', 'e_wallet'];
            methods.forEach(function(m) {
                var card  = document.getElementById('method-' + m);
                var check = document.getElementById('check-' + m);
                if (m === method) {
                    card.classList.remove('border-slate-200', 'bg-white');
                    card.classList.add('border-[#3771C8]', 'bg-[#EEF3FB]');
                    card.querySelector('i.fa-truck, i.fa-wallet').classList.remove('text-slate-400');
                    card.querySelector('i.fa-truck, i.fa-wallet').classList.add('text-[#3771C8]');
                    card.querySelector('.w-10').classList.remove('bg-[#F7F9FC]');
                    card.querySelector('.w-10').classList.add('bg-white');
                    check.classList.remove('bg-slate-200');
                    check.classList.add('bg-[#3771C8]');
                } else {
                    card.classList.add('border-slate-200', 'bg-white');
                    card.classList.remove('border-[#3771C8]', 'bg-[#EEF3FB]');
                    card.querySelector('i.fa-truck, i.fa-wallet').classList.add('text-slate-400');
                    card.querySelector('i.fa-truck, i.fa-wallet').classList.remove('text-[#3771C8]');
                    card.querySelector('.w-10').classList.add('bg-[#F7F9FC]');
                    card.querySelector('.w-10').classList.remove('bg-white');
                    check.classList.add('bg-slate-200');
                    check.classList.remove('bg-[#3771C8]');
                }
            });
            document.getElementById('paymentMethodInput').value = method;
        }

        // ── Prescription Selection ───────────────────────────────
        function selectPrescription(id, el) {
            document.querySelectorAll('.prescription-option').forEach(function(opt) {
                opt.classList.remove('border-[#3771C8]', 'bg-[#EEF3FB]');
                opt.classList.add('border-slate-200', 'bg-[#F7F9FC]');
                var chk = opt.querySelector('.rx-check');
                chk.classList.remove('bg-[#3771C8]', 'border-[#3771C8]');
                chk.classList.add('border-slate-300');
            });
            el.classList.add('border-[#3771C8]', 'bg-[#EEF3FB]');
            el.classList.remove('border-slate-200', 'bg-[#F7F9FC]');
            var chk = el.querySelector('.rx-check');
            chk.classList.add('bg-[#3771C8]', 'border-[#3771C8]');
            chk.classList.remove('border-slate-300');
            document.getElementById('prescriptionIdInput').value = id;

            // Aktifkan tombol submit setelah resep dipilih
            var btn = document.getElementById('submitBtn');
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('bg-slate-300', 'text-slate-500', 'cursor-not-allowed');
                btn.classList.add('bg-[#3771C8]', 'hover:bg-[#2b5fb3]', 'text-white',
                                  'shadow-[0_4px_18px_rgba(55,113,200,0.22)]',
                                  'hover:shadow-[0_6px_24px_rgba(55,113,200,0.30)]',
                                  'hover:-translate-y-px', 'active:translate-y-0', 'cursor-pointer');
                btn.innerHTML = '<i class="fa-solid fa-lock text-xs"></i> Buat Pesanan';
            }
        }
    </script>
</body>
</html>