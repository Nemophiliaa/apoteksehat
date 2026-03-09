<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Midtrans Snap JS --}}
    @if(config('midtrans.is_production'))
        <script src="https://app.midtrans.com/snap/snap.js"
                data-client-key="{{ config('midtrans.client_key') }}"></script>
    @else
        <script src="https://app.sandbox.midtrans.com/snap/snap.js"
                data-client-key="{{ config('midtrans.client_key') }}"></script>
    @endif

    @vite(['resources/js/app.js'])
</head>

<body class="font-[poppins] bg-[#F7F9FC] min-h-screen flex items-center justify-center">

    <div class="fixed top-0 left-0 right-0 h-[3px] bg-gradient-to-r from-[#3771C8] to-[#6fa3f5] z-50"></div>

    <div class="w-[92%] max-w-md mx-auto py-16 text-center">

        <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_4px_32px_rgba(55,113,200,0.10)] p-10">

            <div class="w-20 h-20 rounded-full bg-[#EEF3FB] flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-wallet text-3xl text-[#3771C8]"></i>
            </div>

            <h1 class="text-xl font-bold text-slate-800 mb-2">Selesaikan Pembayaran</h1>
            <p class="text-sm text-slate-500 mb-1">{{ $order->order_number }}</p>
            <p class="text-2xl font-bold text-[#3771C8] mb-8">
                Rp {{ number_format($order->total, 0, ',', '.') }}
            </p>

            <button
                id="payBtn"
                onclick="openSnap()"
                class="w-full flex items-center justify-center gap-2.5 bg-[#3771C8] hover:bg-[#2b5fb3] text-white py-3.5 rounded-[14px] font-semibold text-[15px] shadow-[0_4px_18px_rgba(55,113,200,0.22)] hover:shadow-[0_6px_24px_rgba(55,113,200,0.30)] hover:-translate-y-px active:translate-y-0 transition-all duration-150">
                <i class="fa-solid fa-lock text-sm"></i>
                Bayar Sekarang
            </button>

            <a href="{{ route('pesanan.index') }}"
               class="inline-flex items-center justify-center gap-2 mt-4 w-full py-3 rounded-[14px] border border-[#EEF1F7] text-sm font-medium text-slate-500 hover:text-[#3771C8] hover:border-[#3771C8] hover:bg-[#EEF3FB] transition-all duration-150">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                Kembali ke Pesanan
            </a>

        </div>
    </div>

    <script>
        function openSnap() {
            var token = '{{ $order->snap_token }}';
            snap.pay(token, {
                onSuccess: function(result) {
                    // Redirect ke pesanan setelah sukses
                    window.location.href = '{{ route('pesanan.index') }}?status=paid';
                },
                onPending: function(result) {
                    window.location.href = '{{ route('pesanan.index') }}?status=pending_payment';
                },
                onError: function(repsult) {
                    alert('Pembayaran gagal. Silakan coba lagi.');
                },
                onClose: function() {
                    // User menutup popup tanpa bayar, tidak perlu redirect
                }
            });
        }
    </script>
</body>
</html>