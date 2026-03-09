<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])
</head>

<body class="font-[poppins] bg-[#F7F9FC] min-h-screen">

    <div class="flex min-h-screen">

        {{-- ── SIDEBAR ──────────────────────────────────────────────────── --}}
        @include('admin.partials.sidebar')

        {{-- ── MAIN CONTENT ─────────────────────────────────────────────── --}}
        <div class="flex-1 lg:ml-64 flex flex-col min-h-screen">

            {{-- Top Bar --}}
            @include('admin.partials.topbar', ['title' => 'Dashboard'])

            <main class="flex-1 p-6">

                {{-- Flash --}}
                @if(session('success'))
                    <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-2xl px-5 py-3.5 mb-6 text-sm animate__animated animate__fadeIn">
                        <i class="fa-solid fa-circle-check shrink-0"></i> {{ session('success') }}
                    </div>
                @endif

                {{-- Stats Grid --}}
                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">

                    @php
                        $statCards = [
                            ['icon' => 'fa-bag-shopping',    'color' => 'text-[#3771C8]',  'bg' => 'bg-[#EEF3FB]',      'label' => 'Total Pesanan',   'value' => $stats['total_orders'],    'suffix' => ''],
                            ['icon' => 'fa-clock',           'color' => 'text-amber-500',  'bg' => 'bg-amber-50',        'label' => 'Perlu Diproses',  'value' => $stats['pending_orders'],  'suffix' => ''],
                            ['icon' => 'fa-file-medical',    'color' => 'text-purple-500', 'bg' => 'bg-purple-50',       'label' => 'Resep Pending',   'value' => $stats['pending_resep'],   'suffix' => ''],
                            ['icon' => 'fa-pills',           'color' => 'text-teal-500',   'bg' => 'bg-teal-50',         'label' => 'Total Produk',    'value' => $stats['total_products'],  'suffix' => ''],
                            ['icon' => 'fa-users',           'color' => 'text-indigo-500', 'bg' => 'bg-indigo-50',       'label' => 'Total User',      'value' => $stats['total_users'],     'suffix' => ''],
                            ['icon' => 'fa-circle-dollar-to-slot', 'color' => 'text-green-600', 'bg' => 'bg-green-50',  'label' => 'Pendapatan',      'value' => 'Rp ' . number_format($stats['revenue'], 0, ',', '.'), 'suffix' => ''],
                        ];
                    @endphp

                    @foreach($statCards as $card)
                        <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_12px_rgba(55,113,200,0.06)] p-5 flex flex-col gap-3 animate__animated animate__fadeIn">
                            <div class="w-10 h-10 rounded-xl {{ $card['bg'] }} flex items-center justify-center">
                                <i class="fa-solid {{ $card['icon'] }} {{ $card['color'] }} text-base"></i>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400 font-medium">{{ $card['label'] }}</p>
                                <p class="text-xl font-bold text-slate-800 leading-tight mt-0.5">{{ $card['value'] }}</p>
                            </div>
                        </div>
                    @endforeach

                </div>

                {{-- Recent Orders --}}
                <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="font-bold text-slate-800 flex items-center gap-2">
                            <span class="w-7 h-7 rounded-full bg-[#EEF3FB] flex items-center justify-center">
                                <i class="fa-solid fa-list text-[#3771C8] text-xs"></i>
                            </span>
                            Pesanan Terbaru
                        </h2>
                        <a href="{{ route('admin.orders') }}"
                           class="text-xs font-semibold text-[#3771C8] hover:underline">
                            Lihat semua →
                        </a>
                    </div>

                    @if($recentOrders->isEmpty())
                        <p class="text-sm text-slate-400 text-center py-8">Belum ada pesanan.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-[#EEF1F7]">
                                        <th class="text-left text-xs font-semibold text-slate-400 pb-3 pr-4">No. Order</th>
                                        <th class="text-left text-xs font-semibold text-slate-400 pb-3 pr-4">Pelanggan</th>
                                        <th class="text-left text-xs font-semibold text-slate-400 pb-3 pr-4">Total</th>
                                        <th class="text-left text-xs font-semibold text-slate-400 pb-3 pr-4">Metode</th>
                                        <th class="text-left text-xs font-semibold text-slate-400 pb-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#EEF1F7]">
                                    @foreach($recentOrders as $order)
                                        @php
                                            $sc = [
                                                'waiting_prescription_validation' => ['label' => 'Validasi Resep', 'class' => 'bg-amber-50 text-amber-600 border-amber-200'],
                                                'pending_payment'  => ['label' => 'Belum Bayar',  'class' => 'bg-orange-50 text-orange-600 border-orange-200'],
                                                'paid'             => ['label' => 'Dibayar',       'class' => 'bg-teal-50 text-teal-600 border-teal-200'],
                                                'processing'       => ['label' => 'Diproses',      'class' => 'bg-blue-50 text-blue-600 border-blue-200'],
                                                'shipped'          => ['label' => 'Dikirim',       'class' => 'bg-indigo-50 text-indigo-600 border-indigo-200'],
                                                'completed'        => ['label' => 'Selesai',       'class' => 'bg-green-50 text-green-600 border-green-200'],
                                                'cancelled'        => ['label' => 'Dibatalkan',    'class' => 'bg-red-50 text-red-500 border-red-200'],
                                                'rejected'         => ['label' => 'Ditolak',       'class' => 'bg-red-50 text-red-600 border-red-200'],
                                            ][$order->status] ?? ['label' => $order->status, 'class' => 'bg-slate-50 text-slate-500 border-slate-200'];
                                        @endphp
                                        <tr class="hover:bg-[#F7F9FC] transition-colors">
                                            <td class="py-3.5 pr-4 font-semibold text-slate-700 text-xs">{{ $order->order_number }}</td>
                                            <td class="py-3.5 pr-4 text-slate-600">{{ $order->user->name ?? '-' }}</td>
                                            <td class="py-3.5 pr-4 font-semibold text-[#3771C8]">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                            <td class="py-3.5 pr-4">
                                                <span class="inline-flex items-center gap-1 text-[10px] font-medium px-2 py-0.5 rounded-full border
                                                    {{ $order->payment_method === 'e_wallet' ? 'bg-purple-50 text-purple-600 border-purple-200' : 'bg-[#EEF3FB] text-[#3771C8] border-[#d0e0f7]' }}">
                                                    <i class="fa-solid {{ $order->payment_method === 'e_wallet' ? 'fa-wallet' : 'fa-truck' }} text-[8px]"></i>
                                                    {{ $order->payment_method === 'e_wallet' ? 'E-Wallet' : 'COD' }}
                                                </span>
                                            </td>
                                            <td class="py-3.5">
                                                <span class="inline-flex items-center text-[10px] font-semibold px-2.5 py-0.5 rounded-full border {{ $sc['class'] }}">
                                                    {{ $sc['label'] }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            </main>
        </div>
    </div>

</body>
</html>