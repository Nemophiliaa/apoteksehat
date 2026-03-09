<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Resep Dokter</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])
</head>

<body class="font-[poppins] bg-[#F7F9FC]">

    <x-header/>

    <main class="space-y-10">

        {{-- Upload Section --}}
        <section>
            <div class="w-[90%] mx-auto px-5.5 py-15 lg:py-20">

                <div class="text-center space-y-3.5 mb-10">
                    <h1 class="font-semibold text-3xl lg:text-4xl text-gray-800">Upload Resep Dokter</h1>
                    <p class="text-slate-500 text-sm md:text-base">Unggah resep dokter Anda dan kami akan menyiapkan obat yang dirujukkan</p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-lg max-w-2xl mx-auto">

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 mb-4 text-sm">
                            <ul class="space-y-1">
                                @foreach($errors->all() as $error)
                                    <li><i class="fa-solid fa-circle-xmark mr-1"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-3 mb-4 text-sm">
                            <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-amber-50 border border-amber-200 text-amber-700 rounded-xl p-3 mb-4 text-sm">
                            <i class="fa-solid fa-triangle-exclamation mr-2"></i>{{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data" id="prescriptionForm">
                        @csrf
                        <div class="border-2 border-dashed border-[#3771C8] rounded-xl p-8 text-center space-y-5.5">
                            <div class="flex justify-center">
                                <div class="bg-[#E3EDFB] rounded-2xl p-5.5 w-fit">
                                    <i class="fa-solid fa-cloud-arrow-up text-[#3771C8] text-4xl"></i>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <h3 class="font-semibold text-lg text-gray-800">Pilih atau Drag File Resep</h3>
                                <p class="text-slate-500 text-sm">Format: PDF, JPG, PNG (Maksimal 5MB)</p>
                            </div>
                            <label class="block">
                                <input type="file" name="file" id="fileInput" class="hidden"
                                       accept=".webp,.pdf,.jpg,.jpeg,.png"
                                       onchange="document.getElementById('fileName').textContent = this.files[0]?.name || 'Pilih File'">
                                <button type="button"
                                        class="bg-[#3771C8] text-white font-medium px-8 py-3 rounded-xl hover:bg-[#2563EB] transition-colors duration-200 cursor-pointer"
                                        onclick="document.getElementById('fileInput').click()">
                                    <i class="fa-solid fa-folder-open mr-2"></i>Pilih File
                                </button>
                                <p class="text-sm text-slate-600 mt-3" id="fileName">Belum ada file dipilih</p>
                            </label>
                        </div>
                        <div class="mt-5.5 pt-5.5 border-t border-slate-200 flex items-center justify-between">
                            <p class="text-slate-500 text-xs">
                                <i class="fa-solid fa-circle-info text-[#3771C8] mr-2"></i>
                                Resep akan diverifikasi oleh apoteker kami dalam waktu maksimal 2-3 jam
                            </p>
                            <button type="submit"
                                    class="bg-[#3771C8] text-white text-xl h-11 w-11 flex items-center justify-center p-5 rounded-2xl hover:bg-[#2563EB] transition-colors duration-200 cursor-pointer">
                                <i class="fa-solid fa-upload"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        {{-- History Section --}}
        <section class="bg-[#EFF6FF]">
            <div class="w-[90%] mx-auto px-5.5 py-10">

                <div class="mb-8 space-y-2">
                    <h2 class="font-semibold text-2xl lg:text-3xl text-gray-800">Riwayat Resep</h2>
                    <p class="text-slate-500">Lihat status dan detail resep yang sudah Anda unggah</p>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @forelse($prescriptions as $prescription)
                        @php
                            $isExpired = $prescription->expired_at && \Carbon\Carbon::parse($prescription->expired_at)->isPast();
                            $status    = $prescription->status;
                            $fileName  = basename($prescription->file_path);
                            $fileExt   = strtolower(pathinfo($prescription->file_path, PATHINFO_EXTENSION));
                            $isPdf     = $fileExt === 'pdf';

                            $borderColor = match(true) {
                                $isExpired           => 'border-gray-400',
                                $status === 'pending'  => 'border-yellow-500',
                                $status === 'approved' => 'border-green-500',
                                $status === 'rejected' => 'border-red-500',
                                default               => 'border-slate-300',
                            };

                            $statusCfg = match(true) {
                                $isExpired           => ['label' => 'Expired',   'color' => 'text-gray-600',  'bg' => 'bg-gray-100',   'icon' => 'fa-calendar-xmark'],
                                $status === 'pending'  => ['label' => 'Pending',   'color' => 'text-yellow-700','bg' => 'bg-yellow-50',  'icon' => 'fa-clock'],
                                $status === 'approved' => ['label' => 'Approved',  'color' => 'text-green-700', 'bg' => 'bg-green-50',   'icon' => 'fa-check-circle'],
                                $status === 'rejected' => ['label' => 'Rejected',  'color' => 'text-red-700',   'bg' => 'bg-red-50',     'icon' => 'fa-circle-xmark'],
                                default               => ['label' => $status,     'color' => 'text-slate-600', 'bg' => 'bg-slate-50',   'icon' => 'fa-circle'],
                            };
                        @endphp

                        <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300 border-l-4 {{ $borderColor }} {{ $isExpired ? 'opacity-75' : '' }}">
                            <div class="p-6 space-y-4">

                                {{-- Status + ID --}}
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center gap-2 {{ $statusCfg['bg'] }} {{ $statusCfg['color'] }} px-3 py-1.5 rounded-full text-sm font-medium">
                                        <i class="fa-solid {{ $statusCfg['icon'] }}"></i>
                                        {{ $statusCfg['label'] }}
                                    </span>
                                    <span class="text-xs text-slate-400">ID: #{{ str_pad($prescription->id, 3, '0', STR_PAD_LEFT) }}</span>
                                </div>

                                {{-- File info --}}
                                <div class="bg-slate-50 rounded-xl p-4">
                                    <div class="flex items-center gap-3 truncate">
                                        <div class="rounded-lg p-2 w-fit {{ $statusCfg['bg'] }}">
                                            <i class="fa-solid {{ $isPdf ? 'fa-file-pdf' : 'fa-file-image' }} {{ $statusCfg['color'] }} text-lg"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-medium text-gray-800 text-sm truncate">{{ $fileName }}</p>
                                            <p class="text-xs text-slate-500">{{ $prescription->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Info box --}}
                                @if($isExpired)
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 text-xs text-gray-700 space-y-1">
                                        <p class="font-medium">Masa berlaku habis</p>
                                        <p>Resep ini sudah kadaluarsa. Silakan dapatkan resep baru dari dokter.</p>
                                        <p class="font-medium mt-1">Expired: {{ \Carbon\Carbon::parse($prescription->expired_at)->format('d M Y') }}</p>
                                    </div>
                                @elseif($status === 'pending')
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-xs text-blue-700">
                                        <i class="fa-solid fa-info-circle mr-1"></i>
                                        Resep sedang diverifikasi oleh apoteker.
                                    </div>
                                @elseif($status === 'approved')
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-3 text-xs text-green-700 space-y-1">
                                        <p class="font-medium">Resep disetujui</p>
                                        @if($prescription->expired_at)
                                            <p>Berlaku hingga: <strong>{{ \Carbon\Carbon::parse($prescription->expired_at)->format('d M Y') }}</strong></p>
                                        @endif
                                        @if($prescription->admin_notes)
                                            <p class="line-clamp-2 mt-1">{{ $prescription->admin_notes }}</p>
                                        @endif
                                    </div>
                                @elseif($status === 'rejected')
                                    <div class="bg-red-50 border border-red-200 rounded-lg p-3 text-xs text-red-700 space-y-1">
                                        <p class="font-medium">Resep ditolak</p>
                                        @if($prescription->admin_notes)
                                            <p class="line-clamp-2">{{ $prescription->admin_notes }}</p>
                                        @endif
                                    </div>
                                @endif

                                {{-- Detail button — selalu ada --}}
                                <button
                                    onclick="openDetailModal(
                                        '{{ $statusCfg['label'] }}',
                                        '{{ $statusCfg['color'] }}',
                                        '{{ $statusCfg['bg'] }}',
                                        '{{ $statusCfg['icon'] }}',
                                        {{ $prescription->id }},
                                        '{{ addslashes($fileName) }}',
                                        '{{ $fileExt }}',
                                        {{ $isPdf ? 'true' : 'false' }},
                                        '{{ $isPdf ? '' : Storage::url($prescription->file_path) }}',
                                        '{{ $isPdf ? Storage::url($prescription->file_path) : '' }}',
                                        '{{ $prescription->created_at->format('d M Y, H:i') }}',
                                        '{{ $prescription->expired_at ? \Carbon\Carbon::parse($prescription->expired_at)->format('d M Y') : '' }}',
                                        '{{ addslashes($prescription->admin_notes ?? '') }}',
                                        {{ $isExpired ? 'true' : 'false' }}
                                    )"
                                    class="w-full flex items-center justify-center gap-2 {{ $statusCfg['bg'] }} {{ $statusCfg['color'] }} font-medium py-2.5 rounded-xl hover:opacity-80 transition-all duration-200 text-sm border border-current/10">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                    Lihat Detail
                                </button>

                            </div>
                        </div>
                    @empty
                        <div class="col-span-full flex flex-col items-center justify-center py-20 px-5.5">
                            <div class="bg-[#EFF6FF] text-[#3771C8] text-5xl h-20 w-20 flex items-center justify-center rounded-full mb-5.5">
                                <i class="fa-solid fa-inbox"></i>
                            </div>
                            <h3 class="font-semibold text-lg text-gray-800 mb-2">Belum Ada Resep</h3>
                            <p class="text-slate-500 text-center text-sm">Anda belum mengunggah resep apapun.</p>
                        </div>
                    @endforelse
                </div>

            </div>
        </section>
    </main>

    <x-footer/>

    {{-- ── DETAIL MODAL ─────────────────────────────────────────────────────── --}}
    <div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeDetailModal()"></div>

        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto animate__animated animate__fadeInUp animate__faster">

            {{-- Modal Header --}}
            <div class="flex items-center justify-between p-6 border-b border-[#EEF1F7] sticky top-0 bg-white rounded-t-2xl z-10">
                <div class="flex items-center gap-3">
                    <div id="modalIconBg" class="w-9 h-9 rounded-xl flex items-center justify-center">
                        <i id="modalIcon" class="fa-solid text-base"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800">Detail Resep</h3>
                        <p id="modalStatusLabel" class="text-xs font-semibold mt-0.5"></p>
                    </div>
                </div>
                <button onclick="closeDetailModal()"
                        class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-[#EEF3FB] text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-6 space-y-5">

                {{-- File preview --}}
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">File Resep</p>
                    <div id="modalFilePreview"
                         class="w-full rounded-xl overflow-hidden bg-[#EEF3FB] border border-[#EEF1F7]">
                        {{-- filled by JS --}}
                    </div>
                </div>

                {{-- Info rows --}}
                <div class="bg-[#F7F9FC] rounded-xl p-4 space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500 flex items-center gap-2">
                            <i class="fa-solid fa-hashtag text-[10px] text-slate-300 w-3"></i>
                            ID Resep
                        </span>
                        <span id="modalId" class="font-semibold text-slate-800"></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500 flex items-center gap-2">
                            <i class="fa-solid fa-file text-[10px] text-slate-300 w-3"></i>
                            Nama File
                        </span>
                        <span id="modalFileName" class="font-semibold text-slate-800 text-right max-w-[200px] truncate"></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500 flex items-center gap-2">
                            <i class="fa-regular fa-clock text-[10px] text-slate-300 w-3"></i>
                            Diupload
                        </span>
                        <span id="modalCreatedAt" class="font-semibold text-slate-800"></span>
                    </div>

                    {{-- Expired at — hanya jika ada --}}
                    <div id="modalExpiredRow" class="hidden justify-between items-center">
                        <span class="text-slate-500 flex items-center gap-2">
                            <i class="fa-solid fa-calendar-check text-[10px] text-slate-300 w-3"></i>
                            Berlaku Hingga
                        </span>
                        <span id="modalExpiredAt" class="font-semibold text-green-600"></span>
                    </div>

                    {{-- Expired warning --}}
                    <div id="modalExpiredWarning" class="hidden">
                        <div class="bg-gray-100 border border-gray-300 rounded-xl px-3 py-2 text-xs text-gray-600">
                            <i class="fa-solid fa-lock mr-1"></i>
                            Resep ini sudah kadaluarsa dan tidak dapat digunakan.
                        </div>
                    </div>
                </div>

                {{-- Admin notes --}}
                <div id="modalNotesWrapper" class="hidden">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Catatan Apoteker</p>
                    <div id="modalNotesBg" class="rounded-xl p-4 border">
                        <p id="modalNotes" class="text-sm leading-relaxed"></p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function openDetailModal(
            statusLabel, statusColor, statusBg, statusIcon,
            id, fileName, fileExt, isPdf, imageUrl, pdfUrl,
            createdAt, expiredAt, adminNotes, isExpired
        ) {
            // Icon + label
            const iconEl = document.getElementById('modalIcon');
            const iconBg = document.getElementById('modalIconBg');
            const labelEl = document.getElementById('modalStatusLabel');

            iconEl.className = `fa-solid ${statusIcon} text-base ${statusColor}`;
            iconBg.className = `w-9 h-9 rounded-xl flex items-center justify-center ${statusBg}`;
            labelEl.textContent = statusLabel;
            labelEl.className   = `text-xs font-semibold mt-0.5 ${statusColor}`;

            // Info
            document.getElementById('modalId').textContent       = '#' + String(id).padStart(3, '0');
            document.getElementById('modalFileName').textContent  = fileName;
            document.getElementById('modalCreatedAt').textContent = createdAt;

            // Expired
            const expiredRow     = document.getElementById('modalExpiredRow');
            const expiredWarning = document.getElementById('modalExpiredWarning');
            if (expiredAt && !isExpired) {
                document.getElementById('modalExpiredAt').textContent = expiredAt;
                expiredRow.classList.remove('hidden');
                expiredRow.classList.add('flex');
                expiredWarning.classList.add('hidden');
            } else if (isExpired) {
                expiredRow.classList.add('hidden');
                expiredWarning.classList.remove('hidden');
            } else {
                expiredRow.classList.add('hidden');
                expiredWarning.classList.add('hidden');
            }

            // File preview
            const previewEl = document.getElementById('modalFilePreview');
            if (isPdf) {
                previewEl.innerHTML = `
                    <div class="flex flex-col items-center justify-center py-10 gap-3">
                        <i class="fa-solid fa-file-pdf text-5xl text-red-400"></i>
                        <span class="text-sm text-slate-500">File PDF</span>
                        <a href="${pdfUrl}" target="_blank"
                           class="inline-flex items-center gap-2 bg-[#3771C8] text-white text-sm font-semibold px-4 py-2 rounded-xl hover:bg-[#2b5fb3] transition-colors">
                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                            Buka PDF
                        </a>
                    </div>`;
            } else {
                previewEl.innerHTML = `
                    <a href="${imageUrl}" target="_blank">
                        <img src="${imageUrl}" alt="Resep"
                             class="w-full object-contain max-h-80 cursor-zoom-in hover:opacity-90 transition-opacity">
                    </a>`;
            }

            // Admin notes
            const notesWrapper = document.getElementById('modalNotesWrapper');
            const notesBg      = document.getElementById('modalNotesBg');
            const notesEl      = document.getElementById('modalNotes');
            if (adminNotes && adminNotes.trim() !== '') {
                notesEl.textContent = adminNotes;

                // Color based on status
                if (statusLabel === 'Approved') {
                    notesBg.className = 'rounded-xl p-4 border bg-green-50 border-green-200';
                    notesEl.className = 'text-sm leading-relaxed text-green-700';
                } else if (statusLabel === 'Rejected') {
                    notesBg.className = 'rounded-xl p-4 border bg-red-50 border-red-200';
                    notesEl.className = 'text-sm leading-relaxed text-red-700';
                } else {
                    notesBg.className = 'rounded-xl p-4 border bg-slate-50 border-slate-200';
                    notesEl.className = 'text-sm leading-relaxed text-slate-700';
                }
                notesWrapper.classList.remove('hidden');
            } else {
                notesWrapper.classList.add('hidden');
            }

            // Show modal
            const modal = document.getElementById('detailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDetailModal() {
            const modal = document.getElementById('detailModal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeDetailModal();
        });
    </script>

</body>
</html>