<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pesanan Saya</title>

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

                {{-- Headline --}}
                <header class="text-center space-y-2 mb-8">
                    <h1 class="font-bold text-2xl lg:text-3xl text-slate-800">Pesanan Saya</h1>
                    <p class="text-slate-500 text-sm">Pantau status dan riwayat semua pesananmu di sini.</p>
                </header>

                {{-- Flash success --}}
                @if(session('success'))
                    <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-2xl px-5 py-3.5 mb-5 text-sm animate__animated animate__fadeIn">
                        <i class="fa-solid fa-circle-check shrink-0"></i>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Flash error --}}
                @if(session('error'))
                    <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-3.5 mb-5 text-sm animate__animated animate__fadeIn">
                        <i class="fa-solid fa-circle-xmark shrink-0"></i>
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Filter Tabs --}}
                @php
                    $tabs = [
                        'semua'                           => ['label' => 'Semua',          'icon' => 'fa-list'],
                        'waiting_prescription_validation' => ['label' => 'Validasi Resep', 'icon' => 'fa-file-medical'],
                        'pending_payment'                 => ['label' => 'Belum Bayar',    'icon' => 'fa-clock'],
                        'paid'                            => ['label' => 'Sudah Bayar',    'icon' => 'fa-circle-check'],
                        'processing'                      => ['label' => 'Diproses',       'icon' => 'fa-gear'],
                        'shipped'                         => ['label' => 'Dikirim',        'icon' => 'fa-truck'],
                        'completed'                       => ['label' => 'Selesai',        'icon' => 'fa-flag-checkered'],
                        'cancelled'                       => ['label' => 'Dibatalkan',     'icon' => 'fa-ban'],
                        'rejected'                        => ['label' => 'Ditolak',        'icon' => 'fa-circle-xmark'],
                    ];

                    $activeTab = request('status', 'semua');

                    $statusCount = [];
                    foreach ($tabs as $key => $tab) {
                        $statusCount[$key] = $key === 'semua'
                            ? $orders->count()
                            : $orders->where('status', $key)->count();
                    }
                @endphp

                {{-- Scrollable tab bar --}}
                <div class="overflow-x-auto pb-1 mb-6">
                    <div class="flex gap-2 min-w-max">
                        @foreach($tabs as $key => $tab)
                            @php $isActive = $activeTab === $key; @endphp
                            <a href="{{ route('pesanan.index', ['status' => $key]) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium transition-all duration-150 whitespace-nowrap
                                   {{ $isActive
                                       ? 'bg-[#3771C8] text-white shadow-[0_2px_12px_rgba(55,113,200,0.25)]'
                                       : 'bg-white text-slate-500 border border-[#EEF1F7] hover:text-[#3771C8] hover:border-[#3771C8] hover:bg-[#EEF3FB]' }}">
                                <i class="fa-solid {{ $tab['icon'] }} text-xs"></i>
                                {{ $tab['label'] }}
                                @if($statusCount[$key] > 0)
                                    <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] rounded-full text-[10px] font-bold px-1
                                        {{ $isActive ? 'bg-white/25 text-white' : 'bg-[#EEF3FB] text-[#3771C8]' }}">
                                        {{ $statusCount[$key] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Filter orders by active tab --}}
                @php
                    $filtered = $activeTab === 'semua'
                        ? $orders
                        : $orders->where('status', $activeTab)->values();
                @endphp

                {{-- Orders List --}}
                @if($filtered->isEmpty())
                    <div class="flex flex-col items-center justify-center py-24 text-center animate__animated animate__fadeIn">
                        <div class="w-20 h-20 rounded-full bg-[#EEF3FB] flex items-center justify-center mb-5">
                            <i class="fa-solid fa-box-open text-3xl text-[#3771C8]"></i>
                        </div>
                        <h2 class="text-base font-semibold text-slate-700 mb-1">Belum ada pesanan</h2>
                        <p class="text-sm text-slate-400 mb-6">Pesanan dengan status ini tidak ditemukan.</p>
                        <a href="{{ route('katalok') }}"
                           class="inline-flex items-center gap-2 bg-[#3771C8] text-white text-sm font-semibold px-5 py-2.5 rounded-xl hover:bg-[#2b5fb3] transition-colors duration-150">
                            <i class="fa-solid fa-bag-shopping text-xs"></i>
                            Mulai Belanja
                        </a>
                    </div>

                @else
                    <div class="flex flex-col gap-4">
                        @foreach($filtered as $order)
                            @php
                                $status = $order->status;

                                $statusConfig = [
                                    'waiting_prescription_validation' => [
                                        'label'  => 'Menunggu Validasi Resep',
                                        'color'  => 'text-amber-600',
                                        'bg'     => 'bg-amber-50 border-amber-200',
                                        'dot'    => 'bg-amber-400',
                                        'icon'   => 'fa-file-medical',
                                        'border' => 'border-[#EEF1F7]',
                                    ],
                                    'pending_payment' => [
                                        'label'  => 'Menunggu Pembayaran',
                                        'color'  => 'text-orange-600',
                                        'bg'     => 'bg-orange-50 border-orange-200',
                                        'dot'    => 'bg-orange-400',
                                        'icon'   => 'fa-clock',
                                        'border' => 'border-[#EEF1F7]',
                                    ],
                                    'paid' => [
                                        'label'  => 'Pembayaran Diterima',
                                        'color'  => 'text-teal-600',
                                        'bg'     => 'bg-teal-50 border-teal-200',
                                        'dot'    => 'bg-teal-400',
                                        'icon'   => 'fa-circle-check',
                                        'border' => 'border-[#EEF1F7]',
                                    ],
                                    'processing' => [
                                        'label'  => 'Sedang Diproses',
                                        'color'  => 'text-blue-600',
                                        'bg'     => 'bg-blue-50 border-blue-200',
                                        'dot'    => 'bg-blue-400',
                                        'icon'   => 'fa-gear',
                                        'border' => 'border-[#EEF1F7]',
                                    ],
                                    'shipped' => [
                                        'label'  => 'Sedang Dikirim',
                                        'color'  => 'text-indigo-600',
                                        'bg'     => 'bg-indigo-50 border-indigo-200',
                                        'dot'    => 'bg-indigo-400',
                                        'icon'   => 'fa-truck',
                                        'border' => 'border-[#EEF1F7]',
                                    ],
                                    'completed' => [
                                        'label'  => 'Selesai',
                                        'color'  => 'text-green-600',
                                        'bg'     => 'bg-green-50 border-green-200',
                                        'dot'    => 'bg-green-500',
                                        'icon'   => 'fa-circle-check',
                                        'border' => 'border-[#EEF1F7]',
                                    ],
                                    'cancelled' => [
                                        'label'  => 'Dibatalkan',
                                        'color'  => 'text-red-500',
                                        'bg'     => 'bg-red-50 border-red-200',
                                        'dot'    => 'bg-red-400',
                                        'icon'   => 'fa-ban',
                                        'border' => 'border-red-200',
                                    ],
                                    'rejected' => [
                                        'label'  => 'Ditolak',
                                        'color'  => 'text-red-600',
                                        'bg'     => 'bg-red-50 border-red-200',
                                        'dot'    => 'bg-red-500',
                                        'icon'   => 'fa-circle-xmark',
                                        'border' => 'border-red-200',
                                    ],
                                ];

                                $cfg = $statusConfig[$status] ?? [
                                    'label'  => ucfirst($status),
                                    'color'  => 'text-slate-500',
                                    'bg'     => 'bg-slate-50 border-slate-200',
                                    'dot'    => 'bg-slate-400',
                                    'icon'   => 'fa-circle',
                                    'border' => 'border-[#EEF1F7]',
                                ];

                                // Tombol Cancel: muncul di waiting_prescription_validation, pending_payment, processing
                                // Kecuali: e-wallet + processing (sudah bayar, tidak bisa cancel)
                                $canCancel = in_array($status, [
                                    'waiting_prescription_validation',
                                    'pending_payment',
                                    'processing',
                                ]) && !($order->payment_method === 'e_wallet' && $status === 'processing');

                                // Tombol Bayar: hanya e-wallet + pending_payment
                                $canPay = $status === 'pending_payment' && $order->payment_method === 'e_wallet';

                                // Tombol Konfirmasi: hanya shipped
                                $canConfirm = $status === 'shipped';

                                // Status terminal (completed, cancelled, rejected) → opacity turun
                                $isTerminal = in_array($status, ['completed', 'cancelled', 'rejected']);

                                // Item pertama untuk preview gambar
                                $firstItem = $order->items->first();
                            @endphp

                            <div class="bg-white rounded-2xl border {{ $cfg['border'] }} shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-5 animate__animated animate__fadeIn
                                {{ $isTerminal ? 'opacity-75' : '' }}">

                                {{-- Top row: order number + status badge --}}
                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-solid fa-bag-shopping text-[#3771C8] text-xs"></i>
                                        <span class="text-xs font-semibold text-slate-500 tracking-wide">
                                            {{ $order->order_number }}
                                        </span>
                                    </div>
                                    <div class="inline-flex items-center gap-1.5 {{ $cfg['bg'] }} {{ $cfg['color'] }} text-[11px] font-semibold px-3 py-1 rounded-full border">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $cfg['dot'] }}"></span>
                                        {{ $cfg['label'] }}
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:items-center gap-4">

                                    {{-- Product preview --}}
                                    <div class="flex items-center gap-4 flex-1 min-w-0">
                                        <div class="w-16 h-16 shrink-0 rounded-xl overflow-hidden bg-[#EEF3FB]">
                                            @if($firstItem && $firstItem->product)
                                                <img src="{{ $firstItem->product->image ? Storage::url($firstItem->product->image) : asset('assets/img/product-placeholder.png') }}"
                                                     alt="{{ $firstItem->product->name }}"
                                                     class="w-full h-full object-cover">
                                            @endif
                                        </div>

                                        <div class="min-w-0">
                                            @if($firstItem && $firstItem->product)
                                                <h2 class="font-semibold text-slate-800 text-sm leading-snug truncate max-w-[180px] lg:max-w-xs">
                                                    {{ $firstItem->product->name }}
                                                </h2>
                                            @endif

                                            @if($order->items->count() > 1)
                                                <p class="text-[11px] text-slate-400 mt-0.5">
                                                    +{{ $order->items->count() - 1 }} produk lainnya
                                                </p>
                                            @endif

                                            {{-- Payment method badge --}}
                                            <div class="inline-flex items-center gap-1 mt-1.5 text-[10px] font-medium px-2 py-0.5 rounded-full border
                                                {{ $order->payment_method === 'e_wallet'
                                                    ? 'bg-purple-50 text-purple-600 border-purple-200'
                                                    : 'bg-[#EEF3FB] text-[#3771C8] border-[#d0e0f7]' }}">
                                                <i class="fa-solid {{ $order->payment_method === 'e_wallet' ? 'fa-wallet' : 'fa-truck' }} text-[9px]"></i>
                                                {{ $order->payment_method === 'e_wallet' ? 'E-Wallet' : 'COD' }}
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Total + date --}}
                                    <div class="sm:text-right shrink-0">
                                        <p class="text-[11px] text-slate-400">Total Pembayaran</p>
                                        <p class="text-base font-bold text-[#3771C8]">
                                            Rp {{ number_format($order->total, 0, ',', '.') }}
                                        </p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">
                                            {{ $order->created_at->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Divider --}}
                                <hr class="border-[#EEF1F7] my-4">

                                {{-- Action Buttons --}}
                                <div class="flex flex-wrap items-center gap-2 justify-end">

                                    {{-- Bayar (E-Wallet + pending_payment) --}}
                                    @if($canPay)
                                        <form action="{{ route('pesanan.pay', $order->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold bg-[#3771C8] hover:bg-[#2b5fb3] text-white transition-colors duration-150 shadow-[0_2px_10px_rgba(55,113,200,0.22)]">
                                                <i class="fa-solid fa-wallet text-xs"></i>
                                                Bayar Sekarang
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Konfirmasi Diterima (shipped) --}}
                                    @if($canConfirm)
                                        <form action="{{ route('pesanan.confirm', $order->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold bg-green-500 hover:bg-green-600 text-white transition-colors duration-150 shadow-[0_2px_10px_rgba(34,197,94,0.22)]">
                                                <i class="fa-solid fa-circle-check text-xs"></i>
                                                Konfirmasi Diterima
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Detail --}}
                                    <a href="{{ route('pesanan.show', $order->id) }}"
                                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium border border-[#EEF1F7] bg-white text-slate-600 hover:text-[#3771C8] hover:border-[#3771C8] hover:bg-[#EEF3FB] transition-all duration-150">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                        Detail
                                    </a>

                                    {{-- Batalkan --}}
                                    @if($canCancel)
                                        <form action="{{ route('pesanan.cancel', $order->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium border border-red-200 text-red-500 hover:bg-red-500 hover:text-white hover:border-red-500 transition-all duration-150">
                                                <i class="fa-solid fa-ban text-xs"></i>
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif

                                </div>

                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </section>
    </main>

    {{-- Main Footer --}}
    <x-footer/>
</body>
</html>