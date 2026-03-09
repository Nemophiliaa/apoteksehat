<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Resep</title>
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
        @include('admin.partials.topbar', ['title' => 'Validasi Resep'])

        <main class="flex-1 p-6">

            @if(session('success'))
                <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-2xl px-5 py-3.5 mb-6 text-sm animate__animated animate__fadeIn">
                    <i class="fa-solid fa-circle-check shrink-0"></i> {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-3.5 mb-6 text-sm animate__animated animate__fadeIn">
                    <i class="fa-solid fa-circle-xmark shrink-0 mt-0.5"></i>
                    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            {{-- Filter Tabs --}}
            @php
                $tabs = [
                    'semua'    => 'Semua',
                    'pending'  => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                ];
            @endphp

            <div class="flex gap-2 mb-6 flex-wrap">
                @foreach($tabs as $key => $label)
                    <a href="{{ route('admin.prescriptions', ['status' => $key]) }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium transition-all duration-150
                           {{ $status === $key
                               ? 'bg-[#3771C8] text-white shadow-[0_2px_12px_rgba(55,113,200,0.25)]'
                               : 'bg-white text-slate-500 border border-[#EEF1F7] hover:text-[#3771C8] hover:border-[#3771C8] hover:bg-[#EEF3FB]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            {{-- Grid --}}
            @if($prescriptions->isEmpty())
                <div class="bg-white rounded-2xl border border-[#EEF1F7] p-20 text-center">
                    <div class="w-16 h-16 rounded-full bg-[#EEF3FB] flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-file-medical text-2xl text-[#3771C8]"></i>
                    </div>
                    <p class="text-sm text-slate-400">Tidak ada resep untuk filter ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($prescriptions as $resep)
                        @php
                            $sc = [
                                'pending'  => ['label' => 'Menunggu',  'color' => 'text-amber-600', 'bg' => 'bg-amber-50 border-amber-200',  'dot' => 'bg-amber-400'],
                                'approved' => ['label' => 'Disetujui', 'color' => 'text-green-600', 'bg' => 'bg-green-50 border-green-200',  'dot' => 'bg-green-500'],
                                'rejected' => ['label' => 'Ditolak',   'color' => 'text-red-600',   'bg' => 'bg-red-50 border-red-200',      'dot' => 'bg-red-500'],
                            ][$resep->status] ?? ['label' => $resep->status, 'color' => 'text-slate-500', 'bg' => 'bg-slate-50 border-slate-200', 'dot' => 'bg-slate-400'];

                            $ext   = strtolower(pathinfo($resep->file_path, PATHINFO_EXTENSION));
                            $isPdf = $ext === 'pdf';
                        @endphp

                        <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_12px_rgba(55,113,200,0.06)] overflow-hidden animate__animated animate__fadeIn">

                            {{-- File preview --}}
                            <div class="relative h-52 bg-[#EEF3FB] overflow-hidden">
                                @if($isPdf)
                                    <div class="w-full h-full flex flex-col items-center justify-center gap-2">
                                        <i class="fa-solid fa-file-pdf text-5xl text-red-400"></i>
                                        <span class="text-xs text-slate-500">File PDF</span>
                                        <a href="{{ Storage::url($resep->file_path) }}" target="_blank"
                                           class="text-xs font-semibold text-[#3771C8] underline mt-1">Buka PDF</a>
                                    </div>
                                @else
                                    <a href="{{ Storage::url($resep->file_path) }}" target="_blank">
                                        <img src="{{ Storage::url($resep->file_path) }}"
                                             alt="Resep"
                                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-300 cursor-zoom-in">
                                    </a>
                                @endif

                                <div class="absolute top-2.5 right-2.5 inline-flex items-center gap-1.5 {{ $sc['bg'] }} {{ $sc['color'] }} text-[10px] font-semibold px-2.5 py-1 rounded-full border">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sc['dot'] }}"></span>
                                    {{ $sc['label'] }}
                                </div>
                            </div>

                            <div class="p-4">
                                {{-- User --}}
                                <div class="flex items-center gap-2.5 mb-3">
                                    <div class="w-8 h-8 rounded-full bg-[#EEF3FB] flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-user text-[#3771C8] text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800 text-sm">{{ $resep->user->name ?? '-' }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $resep->user->email ?? '-' }}</p>
                                    </div>
                                </div>

                                <p class="text-[11px] text-slate-400 mb-3">
                                    <i class="fa-regular fa-clock mr-1"></i>
                                    {{ $resep->created_at->format('d M Y, H:i') }}
                                </p>

                                @if($resep->status === 'approved' && $resep->expired_at)
                                    <div class="bg-green-50 border border-green-200 rounded-xl px-3 py-2 mb-3 text-xs text-green-700">
                                        <i class="fa-solid fa-calendar-check mr-1"></i>
                                        Berlaku hingga: <strong>{{ \Carbon\Carbon::parse($resep->expired_at)->format('d M Y') }}</strong>
                                    </div>
                                @endif

                                @if($resep->admin_notes)
                                    <div class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 mb-3 text-xs text-slate-600">
                                        <p class="font-semibold text-slate-700 mb-0.5">Catatan Admin:</p>
                                        <p class="line-clamp-2">{{ $resep->admin_notes }}</p>
                                    </div>
                                @endif

                                @if($resep->status === 'pending')
                                    <button onclick="openResepModal(
                                        {{ $resep->id }},
                                        '{{ addslashes($resep->user->name ?? '') }}'
                                    )"
                                            class="w-full flex items-center justify-center gap-2 bg-[#3771C8] hover:bg-[#2b5fb3] text-white py-2.5 rounded-xl text-sm font-semibold transition-colors shadow-[0_2px_10px_rgba(55,113,200,0.20)]">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                        Proses Resep
                                    </button>
                                @else
                                    <div class="text-center text-xs text-slate-300 font-medium py-1">Sudah diproses</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </main>
    </div>
</div>

{{-- ── RESEP MODAL ──────────────────────────────────────────────────────── --}}
<div id="resepModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeModal('resepModal')"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md animate__animated animate__fadeInUp animate__faster">

        <div class="flex items-center justify-between p-6 border-b border-[#EEF1F7]">
            <div>
                <h3 class="font-bold text-slate-800">Validasi Resep</h3>
                <p id="resepUserName" class="text-xs text-slate-400 mt-0.5"></p>
            </div>
            <button onclick="closeModal('resepModal')"
                    class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-[#EEF3FB] text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="resepForm" action="" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Keputusan <span class="text-red-400">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2.5 border-2 border-[#EEF1F7] rounded-xl p-3.5 cursor-pointer hover:border-green-300 has-[:checked]:border-green-500 has-[:checked]:bg-green-50 transition-all">
                        <input type="radio" name="status" value="approved" class="text-green-500 focus:ring-green-400" required>
                        <span class="text-sm font-semibold text-slate-700">
                            <i class="fa-solid fa-circle-check text-green-500 mr-1"></i>Setujui
                        </span>
                    </label>
                    <label class="flex items-center gap-2.5 border-2 border-[#EEF1F7] rounded-xl p-3.5 cursor-pointer hover:border-red-300 has-[:checked]:border-red-500 has-[:checked]:bg-red-50 transition-all">
                        <input type="radio" name="status" value="rejected" class="text-red-500 focus:ring-red-400">
                        <span class="text-sm font-semibold text-slate-700">
                            <i class="fa-solid fa-circle-xmark text-red-500 mr-1"></i>Tolak
                        </span>
                    </label>
                </div>
            </div>

            {{-- Expired date — hanya muncul saat approved --}}
            <div id="expiredWrapper">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Tanggal Kadaluarsa Resep <span class="text-red-400">*</span>
                </label>
                <input type="date" name="expired_at" id="expiredAt"
                       min="{{ now()->addDay()->format('Y-m-d') }}"
                       class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition">
                <p class="text-[10px] text-slate-400 mt-1">Resep berlaku hingga tanggal ini untuk digunakan user.</p>
            </div>

            {{-- Admin notes — wajib saat rejected, opsional saat approved --}}
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Catatan Admin
                    <span id="notesLabel" class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <textarea name="admin_notes" id="adminNotes" rows="3"
                          placeholder="Tulis catatan untuk pasien..."
                          class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition resize-none"></textarea>
                <p id="notesWarning" class="hidden text-xs text-red-500 mt-1">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                    Catatan wajib diisi saat menolak resep.
                </p>
            </div>

            <div class="flex gap-3 pt-1">
                <button type="button" onclick="closeModal('resepModal')"
                        class="flex-1 py-2.5 rounded-xl border border-[#EEF1F7] text-sm font-medium text-slate-500 hover:bg-[#F7F9FC] transition">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-[#3771C8] hover:bg-[#2b5fb3] text-white text-sm font-semibold transition shadow-[0_2px_12px_rgba(55,113,200,0.22)]">
                    Simpan Keputusan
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
    function openResepModal(id, userName) {
        document.getElementById('resepForm').action = `/admin/prescriptions/${id}`;
        document.getElementById('resepUserName').textContent = 'Pasien: ' + userName;
        // reset form state
        document.querySelectorAll('input[name="status"]').forEach(r => r.checked = false);
        document.getElementById('expiredWrapper').style.display = 'block';
        document.getElementById('expiredAt').required = true;
        document.getElementById('adminNotes').value = '';
        document.getElementById('adminNotes').required = false;
        document.getElementById('notesLabel').textContent = '(opsional)';
        document.getElementById('notesWarning').classList.add('hidden');
        openModal('resepModal');
    }

    document.querySelectorAll('input[name="status"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            const expiredWrapper = document.getElementById('expiredWrapper');
            const expiredAt      = document.getElementById('expiredAt');
            const adminNotes     = document.getElementById('adminNotes');
            const notesLabel     = document.getElementById('notesLabel');
            const notesWarning   = document.getElementById('notesWarning');

            if (this.value === 'approved') {
                expiredWrapper.style.display = 'block';
                expiredAt.required = true;
                adminNotes.required = false;
                notesLabel.textContent = '(opsional)';
                notesWarning.classList.add('hidden');
            } else {
                // rejected
                expiredWrapper.style.display = 'none';
                expiredAt.required = false;
                adminNotes.required = true;
                notesLabel.textContent = '(wajib diisi)';
                notesWarning.classList.remove('hidden');
            }
        });
    });
</script>

</body>
</html>