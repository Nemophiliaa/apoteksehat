<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])
</head>

<body class="font-[poppins] bg-[#F7F9FC] min-h-screen">
<div class="flex min-h-screen">

    @include('admin.partials.sidebar')

    <div class="flex-1 lg:ml-64 flex flex-col min-h-screen">
        @include('admin.partials.topbar', ['title' => 'Kelola Pesanan'])

        <main class="flex-1 p-6">

            @if(session('success'))
                <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-2xl px-5 py-3.5 mb-6 text-sm animate__animated animate__fadeIn">
                    <i class="fa-solid fa-circle-check shrink-0"></i> {{ session('success') }}
                </div>
            @endif

            {{-- Filter Tabs --}}
            @php
                $tabs = [
                    'semua'                           => ['label' => 'Semua',          'icon' => 'fa-list'],
                    'waiting_prescription_validation' => ['label' => 'Validasi Resep', 'icon' => 'fa-file-medical'],
                    'pending_payment'                 => ['label' => 'Belum Bayar',    'icon' => 'fa-clock'],
                    'paid'                            => ['label' => 'Dibayar',        'icon' => 'fa-circle-check'],
                    'processing'                      => ['label' => 'Diproses',       'icon' => 'fa-gear'],
                    'shipped'                         => ['label' => 'Dikirim',        'icon' => 'fa-truck'],
                    'completed'                       => ['label' => 'Selesai',        'icon' => 'fa-flag-checkered'],
                    'cancelled'                       => ['label' => 'Dibatalkan',     'icon' => 'fa-ban'],
                    'rejected'                        => ['label' => 'Ditolak',        'icon' => 'fa-circle-xmark'],
                ];
            @endphp

            <div class="overflow-x-auto pb-1 mb-6">
                <div class="flex gap-2 min-w-max">
                    @foreach($tabs as $key => $tab)
                        <a href="{{ route('admin.orders', ['status' => $key]) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium transition-all duration-150 whitespace-nowrap
                               {{ $status === $key
                                   ? 'bg-[#3771C8] text-white shadow-[0_2px_12px_rgba(55,113,200,0.25)]'
                                   : 'bg-white text-slate-500 border border-[#EEF1F7] hover:text-[#3771C8] hover:border-[#3771C8] hover:bg-[#EEF3FB]' }}">
                            <i class="fa-solid {{ $tab['icon'] }} text-xs"></i>
                            {{ $tab['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] overflow-hidden">

                @if($orders->isEmpty())
                    <div class="text-center py-20">
                        <div class="w-16 h-16 rounded-full bg-[#EEF3FB] flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-bag-shopping text-2xl text-[#3771C8]"></i>
                        </div>
                        <p class="text-sm text-slate-400">Tidak ada pesanan untuk filter ini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-[#F7F9FC] border-b border-[#EEF1F7]">
                                <tr>
                                    <th class="text-left text-xs font-semibold text-slate-400 px-5 py-3.5">No. Order</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 px-5 py-3.5">Pelanggan</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 px-5 py-3.5">Produk</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 px-5 py-3.5">Total</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 px-5 py-3.5">Metode</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 px-5 py-3.5">Status</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 px-5 py-3.5">Aksi Admin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EEF1F7]">
                                @foreach($orders as $order)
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

                                        $firstItem = $order->items->first();

                                        // Cek apakah order mengandung produk resep
                                        $hasResep = $order->items->contains(fn($item) => $item->product && $item->product->requires_prescription);

                                        // URL gambar resep (jika ada)
                                        $prescriptionImageUrl = '';
                                        $prescriptionIsPdf    = false;
                                        if ($hasResep && $order->prescription) {
                                            $ext = strtolower(pathinfo($order->prescription->file_path, PATHINFO_EXTENSION));
                                            $prescriptionIsPdf    = $ext === 'pdf';
                                            $prescriptionImageUrl = Storage::url($order->prescription->file_path);
                                        }

                                        // Admin hanya bisa update jika status bukan terminal (completed/cancelled/rejected)
                                        // dan bukan status yang dihandle sistem (pending_payment, paid)
                                        $adminCanUpdate = in_array($order->status, [
                                            'waiting_prescription_validation',
                                            'processing',
                                            'shipped',
                                        ]);

                                        // Apakah admin perlu opsi pending_payment?
                                        // Hanya saat waiting_prescription_validation + metode e_wallet
                                        $needsPendingPayment = $order->status === 'waiting_prescription_validation'
                                            && $order->payment_method === 'e_wallet';
                                    @endphp
                                    <tr class="hover:bg-[#F7F9FC] transition-colors">
                                        <td class="px-5 py-4">
                                            <p class="font-semibold text-slate-700 text-xs">{{ $order->order_number }}</p>
                                            <p class="text-[10px] text-slate-400 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                        </td>
                                        <td class="px-5 py-4 text-slate-600 text-sm">{{ $order->user->name ?? '-' }}</td>
                                        <td class="px-5 py-4">
                                            @if($firstItem)
                                                <p class="text-slate-700 font-medium text-xs max-w-[140px] truncate">{{ $firstItem->product->name ?? '-' }}</p>
                                                @if($order->items->count() > 1)
                                                    <p class="text-[10px] text-slate-400">+{{ $order->items->count() - 1 }} lainnya</p>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 font-bold text-[#3771C8]">
                                            Rp {{ number_format($order->total, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="inline-flex items-center gap-1 text-[10px] font-medium px-2 py-0.5 rounded-full border
                                                {{ $order->payment_method === 'e_wallet' ? 'bg-purple-50 text-purple-600 border-purple-200' : 'bg-[#EEF3FB] text-[#3771C8] border-[#d0e0f7]' }}">
                                                <i class="fa-solid {{ $order->payment_method === 'e_wallet' ? 'fa-wallet' : 'fa-truck' }} text-[8px]"></i>
                                                {{ $order->payment_method === 'e_wallet' ? 'E-Wallet' : 'COD' }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="inline-flex items-center text-[10px] font-semibold px-2.5 py-0.5 rounded-full border {{ $sc['class'] }}">
                                                {{ $sc['label'] }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-4">
                                            @if($adminCanUpdate)
                                                <button onclick="openOrderModal(
                                                    {{ $order->id }},
                                                    '{{ addslashes($order->order_number) }}',
                                                    '{{ $order->status }}',
                                                    '{{ addslashes($order->admin_notes ?? '') }}',
                                                    {{ $hasResep ? 'true' : 'false' }},
                                                    '{{ $prescriptionImageUrl }}',
                                                    {{ $prescriptionIsPdf ? 'true' : 'false' }},
                                                    {{ $needsPendingPayment ? 'true' : 'false' }}
                                                )"
                                                        class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-xl bg-[#EEF3FB] text-[#3771C8] hover:bg-[#3771C8] hover:text-white transition-all duration-150">
                                                    <i class="fa-solid fa-pen text-[9px]"></i>
                                                    Update
                                                </button>
                                            @else
                                                <span class="text-xs text-slate-300 font-medium italic">
                                                    {{ in_array($order->status, ['pending_payment', 'paid']) ? 'Menunggu pembayaran' : 'Selesai' }}
                                                </span>
                                            @endif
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

{{-- ── ORDER STATUS MODAL ───────────────────────────────────────────────── --}}
<div id="orderModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeModal('orderModal')"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg animate__animated animate__fadeInUp animate__faster overflow-y-auto max-h-[90vh]">

        <div class="flex items-center justify-between p-6 border-b border-[#EEF1F7] sticky top-0 bg-white rounded-t-2xl z-10">
            <div>
                <h3 class="font-bold text-slate-800">Update Status Pesanan</h3>
                <p id="orderModalNumber" class="text-xs text-slate-400 mt-0.5"></p>
            </div>
            <button onclick="closeModal('orderModal')"
                    class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-[#EEF3FB] text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="orderForm" action="" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')

            {{-- Gambar Resep (muncul jika order ada resep) --}}
            <div id="prescriptionPreviewBlock" class="hidden">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">
                    <i class="fa-solid fa-file-medical text-amber-500 mr-1"></i>
                    Resep Dokter dari Pasien
                </p>
                <div id="prescriptionPreviewContent"
                     class="rounded-xl overflow-hidden border border-amber-200 bg-amber-50">
                    {{-- Filled by JS --}}
                </div>
            </div>

            {{-- Info: admin tidak bisa cancel --}}
            <div class="flex items-start gap-2.5 bg-[#EEF3FB] border border-[#d0e0f7] rounded-xl p-3.5 text-xs text-[#3771C8]">
                <i class="fa-solid fa-circle-info shrink-0 mt-0.5"></i>
                <p>Pembatalan pesanan hanya bisa dilakukan oleh pelanggan. Admin hanya dapat mengubah ke status di bawah.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status Baru <span class="text-red-400">*</span></label>
                <select id="orderStatus" name="status" required
                        class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition bg-white">
                    {{-- pending_payment hanya muncul jika e-wallet + waiting_prescription_validation --}}
                    <option value="pending_payment" id="pendingPaymentOption" style="display:none">
                        Setujui Resep → Menunggu Pembayaran (E-Wallet)
                    </option>
                    <option value="processing" id="processingOption">
                        Setujui & Proses Langsung (COD / sudah bayar)
                    </option>
                    <option value="shipped">Dikirim</option>
                    <option value="completed">Selesai</option>
                    <option value="rejected" id="rejectOption">Tolak — Stok akan dikembalikan</option>
                </select>
                {{-- Helper text --}}
                <p id="statusHint" class="text-[11px] text-slate-400 mt-1 hidden"></p>
            </div>

            {{-- Warning rejected --}}
            <div id="rejectWarning" class="hidden items-start gap-2.5 bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                <i class="fa-solid fa-triangle-exclamation text-red-400 shrink-0 mt-0.5"></i>
                <p>Menolak pesanan akan <strong>otomatis mengembalikan stok</strong> semua produk dalam pesanan ini.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Catatan Admin
                    <span id="notesHint" class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <textarea id="orderNotes" name="admin_notes" rows="3"
                          placeholder="Tulis catatan untuk pelanggan..."
                          class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition resize-none"></textarea>
            </div>

            <div class="flex gap-3 pt-1">
                <button type="button" onclick="closeModal('orderModal')"
                        class="flex-1 py-2.5 rounded-xl border border-[#EEF1F7] text-sm font-medium text-slate-500 hover:bg-[#F7F9FC] transition">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-[#3771C8] hover:bg-[#2b5fb3] text-white text-sm font-semibold transition shadow-[0_2px_12px_rgba(55,113,200,0.22)]">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.getElementById(id).classList.add('flex');
    }
    function closeModal(id) {
        document.getElementById(id).classList.remove('flex');
        document.getElementById(id).classList.add('hidden');
    }

    function openOrderModal(id, orderNumber, currentStatus, adminNotes, hasResep, prescriptionUrl, prescriptionIsPdf, needsPendingPayment) {
        document.getElementById('orderForm').action = `/admin/orders/${id}`;
        document.getElementById('orderModalNumber').textContent = orderNumber;
        document.getElementById('orderNotes').value = adminNotes;

        // ── Prescription preview ────────────────────────────
        const previewBlock   = document.getElementById('prescriptionPreviewBlock');
        const previewContent = document.getElementById('prescriptionPreviewContent');

        if (hasResep && prescriptionUrl) {
            previewBlock.classList.remove('hidden');
            if (prescriptionIsPdf) {
                previewContent.innerHTML = `
                    <div class="flex flex-col items-center justify-center py-8 gap-3">
                        <i class="fa-solid fa-file-pdf text-4xl text-red-400"></i>
                        <span class="text-sm text-slate-500">File Resep PDF</span>
                        <a href="${prescriptionUrl}" target="_blank"
                           class="inline-flex items-center gap-2 bg-[#3771C8] text-white text-xs font-semibold px-4 py-2 rounded-xl hover:bg-[#2b5fb3] transition">
                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                            Buka PDF
                        </a>
                    </div>`;
            } else {
                previewContent.innerHTML = `
                    <a href="${prescriptionUrl}" target="_blank">
                        <img src="${prescriptionUrl}" alt="Resep Dokter"
                             class="w-full object-contain max-h-52 cursor-zoom-in hover:opacity-90 transition-opacity rounded-xl">
                    </a>
                    <p class="text-center text-[10px] text-amber-600 py-1.5">Klik gambar untuk zoom</p>`;
            }
        } else {
            previewBlock.classList.add('hidden');
        }

        // ── Status options ──────────────────────────────────
        const pendingOpt    = document.getElementById('pendingPaymentOption');
        const processingOpt = document.getElementById('processingOption');
        const rejectOpt     = document.getElementById('rejectOption');
        const sel           = document.getElementById('orderStatus');
        const statusHint    = document.getElementById('statusHint');

        // Reset semua option
        pendingOpt.style.display    = 'none';
        processingOpt.style.display = '';
        rejectOpt.style.display     = hasResep ? '' : 'none';

        if (currentStatus === 'waiting_prescription_validation') {
            // Mode validasi resep
            if (needsPendingPayment) {
                // E-Wallet: admin setujui → set ke pending_payment dulu
                pendingOpt.style.display    = '';
                processingOpt.textContent   = 'Setujui & Proses Langsung (COD)';
                sel.value = 'pending_payment';
                statusHint.textContent      = 'Pilih "Menunggu Pembayaran" agar user melanjutkan bayar via e-wallet.';
                statusHint.classList.remove('hidden');
            } else {
                // COD: langsung processing
                processingOpt.textContent   = 'Setujui Resep → Proses Pesanan (COD)';
                sel.value = 'processing';
                statusHint.textContent      = 'Resep disetujui, pesanan langsung diproses karena COD.';
                statusHint.classList.remove('hidden');
            }
        } else {
            processingOpt.textContent = 'Diproses';
            sel.value = currentStatus === 'rejected' ? 'processing' : currentStatus;
            statusHint.classList.add('hidden');
        }

        // ── Reset warning & notes ───────────────────────────
        document.getElementById('rejectWarning').classList.add('hidden');
        document.getElementById('rejectWarning').classList.remove('flex');
        document.getElementById('notesHint').textContent = '(opsional)';
        document.getElementById('orderNotes').required   = false;

        openModal('orderModal');
    }

    document.getElementById('orderStatus').addEventListener('change', function () {
        const warning = document.getElementById('rejectWarning');
        const hint    = document.getElementById('notesHint');
        const notes   = document.getElementById('orderNotes');
        if (this.value === 'rejected') {
            warning.classList.remove('hidden');
            warning.classList.add('flex');
            hint.textContent  = '(wajib diisi saat menolak)';
            notes.required    = true;
        } else {
            warning.classList.add('hidden');
            warning.classList.remove('flex');
            hint.textContent  = '(opsional)';
            notes.required    = false;
        }
    });
</script>

</body>
</html>