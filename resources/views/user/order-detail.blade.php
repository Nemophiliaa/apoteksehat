<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Pesanan</title>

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

<body class="font-[poppins] bg-[#F7F9FC] min-h-screen">

    {{-- Top accent bar --}}
    <div class="fixed top-0 left-0 right-0 h-[3px] bg-gradient-to-r from-[#3771C8] to-[#6fa3f5] z-50"></div>

    {{-- Main Header --}}
    <x-header/>

    <main class="pt-3">
        <section>
            <div class="w-[92%] max-w-4xl mx-auto py-10">

                {{-- Back --}}
                <a href="{{ route('pesanan.index') }}"
                   class="inline-flex items-center gap-2 text-slate-500 text-sm font-medium px-4 py-2 rounded-xl mb-7 hover:text-[#3771C8] hover:bg-[#EEF3FB] transition-colors duration-150">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                    <span>Kembali ke Pesanan</span>
                </a>

                {{-- Flash --}}
                @if(session('success'))
                    <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-2xl px-5 py-3.5 mb-5 text-sm">
                        <i class="fa-solid fa-circle-check shrink-0"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-3.5 mb-5 text-sm">
                        <i class="fa-solid fa-circle-xmark shrink-0"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @php
                    $statusConfig = [
                        'waiting_prescription_validation' => ['label' => 'Menunggu Validasi Resep', 'color' => 'text-amber-600',  'bg' => 'bg-amber-50 border-amber-200',   'dot' => 'bg-amber-400',  'icon' => 'fa-file-medical'],
                        'pending_payment'                 => ['label' => 'Menunggu Pembayaran',      'color' => 'text-orange-600', 'bg' => 'bg-orange-50 border-orange-200', 'dot' => 'bg-orange-400', 'icon' => 'fa-clock'],
                        'paid'                            => ['label' => 'Pembayaran Diterima',      'color' => 'text-teal-600',   'bg' => 'bg-teal-50 border-teal-200',     'dot' => 'bg-teal-400',   'icon' => 'fa-circle-check'],
                        'processing'                      => ['label' => 'Sedang Diproses',          'color' => 'text-blue-600',   'bg' => 'bg-blue-50 border-blue-200',     'dot' => 'bg-blue-400',   'icon' => 'fa-gear'],
                        'shipped'                         => ['label' => 'Sedang Dikirim',           'color' => 'text-indigo-600', 'bg' => 'bg-indigo-50 border-indigo-200', 'dot' => 'bg-indigo-400', 'icon' => 'fa-truck'],
                        'completed'                       => ['label' => 'Selesai',                  'color' => 'text-green-600',  'bg' => 'bg-green-50 border-green-200',   'dot' => 'bg-green-500',  'icon' => 'fa-circle-check'],
                        'cancelled'                       => ['label' => 'Dibatalkan',               'color' => 'text-red-500',    'bg' => 'bg-red-50 border-red-200',       'dot' => 'bg-red-400',    'icon' => 'fa-ban'],
                        'rejected'                        => ['label' => 'Ditolak',                  'color' => 'text-red-600',    'bg' => 'bg-red-50 border-red-200',       'dot' => 'bg-red-500',    'icon' => 'fa-circle-xmark'],
                    ];

                    $cfg = $statusConfig[$order->status] ?? [
                        'label' => ucfirst($order->status),
                        'color' => 'text-slate-500',
                        'bg'    => 'bg-slate-50 border-slate-200',
                        'dot'   => 'bg-slate-400',
                        'icon'  => 'fa-circle',
                    ];

                    $canCancel  = in_array($order->status, ['waiting_prescription_validation', 'pending_payment', 'processing'])
                                  && !($order->payment_method === 'e_wallet' && $order->status === 'processing');
                    $canPay     = $order->status === 'pending_payment' && $order->payment_method === 'e_wallet';
                    $canConfirm = $order->status === 'shipped';
                    $hasResep   = $order->items->contains(fn($i) => $i->product && $i->product->requires_prescription);
                @endphp

                <div class="flex flex-col gap-5 animate__animated animate__fadeIn">

                    {{-- ── 1. Order Header Card ─────────────────────── --}}
                    <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <i class="fa-solid fa-bag-shopping text-[#3771C8] text-xs"></i>
                                    <span class="text-xs font-semibold text-slate-400 tracking-wide uppercase">Nomor Pesanan</span>
                                </div>
                                <h1 class="text-lg font-bold text-slate-800">{{ $order->order_number }}</h1>
                                <p class="text-xs text-slate-400 mt-1">
                                    <i class="fa-regular fa-clock mr-1"></i>
                                    {{ $order->created_at->format('d M Y, H:i') }} WIB
                                </p>
                            </div>

                            {{-- Status Badge --}}
                            <div class="inline-flex items-center gap-2 {{ $cfg['bg'] }} {{ $cfg['color'] }} px-4 py-2 rounded-full border text-sm font-semibold self-start sm:self-center">
                                <span class="w-2 h-2 rounded-full {{ $cfg['dot'] }}"></span>
                                <i class="fa-solid {{ $cfg['icon'] }} text-xs"></i>
                                {{ $cfg['label'] }}
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col lg:flex-row gap-5 items-start">

                        {{-- ── LEFT COLUMN ──────────────────────────────── --}}
                        <div class="flex flex-col gap-5 flex-1 w-full">

                            {{-- ── 2. Order Summary Card ─────────────────── --}}
                            <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                                <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-5">
                                    <span class="w-7 h-7 rounded-full bg-[#EEF3FB] flex items-center justify-center">
                                        <i class="fa-solid fa-circle-info text-[#3771C8] text-xs"></i>
                                    </span>
                                    Ringkasan Pesanan
                                </h2>

                                <div class="space-y-3.5 text-sm">
                                    {{-- Status --}}
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="text-slate-500 flex items-center gap-2">
                                            <i class="fa-solid fa-tag text-[10px] text-slate-300 w-3"></i>
                                            Status
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 {{ $cfg['bg'] }} {{ $cfg['color'] }} text-[11px] font-semibold px-2.5 py-0.5 rounded-full border">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $cfg['dot'] }}"></span>
                                            {{ $cfg['label'] }}
                                        </span>
                                    </div>

                                    {{-- Payment Method --}}
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="text-slate-500 flex items-center gap-2">
                                            <i class="fa-solid fa-{{ $order->payment_method === 'e_wallet' ? 'wallet' : 'truck' }} text-[10px] text-slate-300 w-3"></i>
                                            Metode Pembayaran
                                        </span>
                                        <span class="font-semibold text-slate-700">
                                            {{ $order->payment_method === 'e_wallet' ? 'E-Wallet' : 'Cash on Delivery' }}
                                        </span>
                                    </div>

                                    {{-- Tanggal --}}
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="text-slate-500 flex items-center gap-2">
                                            <i class="fa-regular fa-calendar text-[10px] text-slate-300 w-3"></i>
                                            Tanggal Pesanan
                                        </span>
                                        <span class="font-semibold text-slate-700">
                                            {{ $order->created_at->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Admin Notes (resep) --}}
                                @if($hasResep)
                                    <hr class="border-[#EEF1F7] my-4">
                                    <div class="flex items-start gap-3 bg-amber-50 border border-amber-200 rounded-xl p-4">
                                        <i class="fa-solid fa-file-medical text-amber-500 text-sm mt-0.5 shrink-0"></i>
                                        <div class="min-w-0">
                                            <p class="text-xs font-semibold text-amber-700 mb-1">Catatan Admin (Validasi Resep)</p>
                                            <p class="text-sm text-amber-800 leading-relaxed">
                                                {{ $order->admin_notes ?? 'Belum ada catatan dari admin.' }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- ── 3. Customer Detail Card ───────────────── --}}
                            <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                                <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-5">
                                    <span class="w-7 h-7 rounded-full bg-[#EEF3FB] flex items-center justify-center">
                                        <i class="fa-solid fa-location-dot text-[#3771C8] text-xs"></i>
                                    </span>
                                    Informasi Pengiriman
                                </h2>

                                <div class="space-y-3.5 text-sm">
                                    <div class="flex items-start justify-between gap-4">
                                        <span class="text-slate-500 flex items-center gap-2 shrink-0">
                                            <i class="fa-regular fa-user text-[10px] text-slate-300 w-3"></i>
                                            Nama Penerima
                                        </span>
                                        <span class="font-semibold text-slate-700 text-right">{{ $order->recipient_name }}</span>
                                    </div>

                                    <div class="flex items-start justify-between gap-4">
                                        <span class="text-slate-500 flex items-center gap-2 shrink-0">
                                            <i class="fa-solid fa-phone text-[10px] text-slate-300 w-3"></i>
                                            No. Telepon
                                        </span>
                                        <span class="font-semibold text-slate-700 text-right">{{ $order->recipient_phone }}</span>
                                    </div>

                                    <div class="flex items-start justify-between gap-4">
                                        <span class="text-slate-500 flex items-center gap-2 shrink-0">
                                            <i class="fa-solid fa-map-pin text-[10px] text-slate-300 w-3"></i>
                                            Kode Pos
                                        </span>
                                        <span class="font-semibold text-slate-700 text-right">{{ $order->postal_code }}</span>
                                    </div>

                                    <div class="flex items-start justify-between gap-4">
                                        <span class="text-slate-500 flex items-center gap-2 shrink-0">
                                            <i class="fa-solid fa-map text-[10px] text-slate-300 w-3"></i>
                                            Alamat Lengkap
                                        </span>
                                        <span class="font-semibold text-slate-700 text-right max-w-[220px]">{{ $order->full_address }}</span>
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- ── RIGHT COLUMN ─────────────────────────────── --}}
                        <div class="w-full lg:w-[360px] shrink-0 flex flex-col gap-5 lg:sticky lg:top-6">

                            {{-- ── 4. Order Items Card ───────────────────── --}}
                            <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                                <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-5">
                                    <span class="w-7 h-7 rounded-full bg-[#EEF3FB] flex items-center justify-center">
                                        <i class="fa-solid fa-box text-[#3771C8] text-xs"></i>
                                    </span>
                                    Barang Dipesan
                                    <span class="ml-auto text-xs font-medium text-slate-400">{{ $order->items->count() }} item</span>
                                </h2>

                                <div class="flex flex-col gap-4">
                                    @foreach($order->items as $item)
                                        <div class="flex items-center gap-3">
                                            {{-- Image --}}
                                            <div class="relative w-14 h-14 shrink-0 rounded-xl overflow-hidden bg-[#EEF3FB]">
                                                @if($item->product)
                                                    <img src="{{ $item->product->image ? Storage::url($item->product->image) : asset('assets/img/product-placeholder.png') }}"
                                                         alt="{{ $item->product->name }}"
                                                         class="w-full h-full object-cover">
                                                @endif
                                                @if($item->product && $item->product->requires_prescription)
                                                    <div class="absolute top-0.5 right-0.5 bg-amber-400 text-white text-[7px] font-bold px-1 py-0.5 rounded leading-tight">
                                                        Resep
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- Info --}}
                                            <div class="flex-1 min-w-0">
                                                @if($item->product)
                                                    <div class="inline-flex items-center gap-1 bg-[#EEF3FB] text-[#3771C8] text-[10px] font-medium px-2 py-0.5 rounded-full mb-1">
                                                        <i class="fa-solid fa-tag text-[8px]"></i>
                                                        {{ $item->product->category->name ?? '-' }}
                                                    </div>
                                                    <p class="font-semibold text-slate-800 text-sm leading-snug truncate">
                                                        {{ $item->product->name }}
                                                    </p>
                                                @else
                                                    <p class="text-sm text-slate-400 italic">Produk tidak tersedia</p>
                                                @endif
                                                <div class="flex items-center justify-between mt-1">
                                                    <p class="text-[11px] text-slate-400">
                                                        {{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}
                                                    </p>
                                                    <p class="text-sm font-bold text-[#3771C8]">
                                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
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

                            {{-- ── 5. Payment Summary Card ───────────────── --}}
                            <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                                <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-5">
                                    <span class="w-7 h-7 rounded-full bg-[#EEF3FB] flex items-center justify-center">
                                        <i class="fa-solid fa-receipt text-[#3771C8] text-xs"></i>
                                    </span>
                                    Rincian Pembayaran
                                </h2>

                                <div class="space-y-3 text-sm text-slate-600 mb-4">
                                    <div class="flex justify-between items-center">
                                        <span>Subtotal ({{ $order->items->count() }} item)</span>
                                        <span class="font-semibold text-slate-800">
                                            Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span>Biaya Pengiriman</span>
                                        <span class="font-semibold text-slate-800">
                                            Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <hr class="border-[#EEF1F7] my-4">

                                <div class="flex justify-between items-center mb-6">
                                    <span class="font-bold text-slate-800">Total Pembayaran</span>
                                    <span class="text-xl font-bold text-[#3771C8]">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </span>
                                </div>

                                {{-- Action Buttons --}}
                                <div class="flex flex-col gap-2">

                                    {{-- Bayar --}}
                                    @if($canPay)
                                        <form action="{{ route('pesanan.pay', $order->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="w-full flex items-center justify-center gap-2 bg-[#3771C8] hover:bg-[#2b5fb3] text-white py-3 rounded-[14px] font-semibold text-sm shadow-[0_4px_18px_rgba(55,113,200,0.22)] hover:shadow-[0_6px_24px_rgba(55,113,200,0.30)] hover:-translate-y-px active:translate-y-0 transition-all duration-150">
                                                <i class="fa-solid fa-wallet text-xs"></i>
                                                Bayar Sekarang
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Konfirmasi Diterima --}}
                                    @if($canConfirm)
                                        <form action="{{ route('pesanan.confirm', $order->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="w-full flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white py-3 rounded-[14px] font-semibold text-sm shadow-[0_4px_14px_rgba(34,197,94,0.22)] hover:shadow-[0_6px_20px_rgba(34,197,94,0.30)] hover:-translate-y-px active:translate-y-0 transition-all duration-150">
                                                <i class="fa-solid fa-circle-check text-xs"></i>
                                                Konfirmasi Diterima
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Batalkan --}}
                                    @if($canCancel)
                                        <form action="{{ route('pesanan.cancel', $order->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="w-full flex items-center justify-center gap-2 border border-red-200 text-red-500 hover:bg-red-500 hover:text-white hover:border-red-500 py-3 rounded-[14px] font-semibold text-sm transition-all duration-150">
                                                <i class="fa-solid fa-ban text-xs"></i>
                                                Batalkan Pesanan
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    {{-- Main Footer --}}
    <x-footer/>
</body>
</html>