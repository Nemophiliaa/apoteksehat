<header class="bg-white border-b border-[#EEF1F7] px-6 py-4 flex items-center justify-between sticky top-0 z-20">
    <div class="flex items-center gap-4">
        {{-- Mobile hamburger --}}
        <button onclick="toggleSidebar()"
                class="lg:hidden w-9 h-9 flex items-center justify-center rounded-xl border border-[#EEF1F7] text-slate-500 hover:text-[#3771C8] hover:bg-[#EEF3FB] transition-colors">
            <i class="fa-solid fa-bars text-sm"></i>
        </button>

        <div>
            <h1 class="font-bold text-slate-800 text-base">{{ $title ?? 'Admin' }}</h1>
            <p class="text-xs text-slate-400">{{ now()->format('l, d F Y') }}</p>
        </div>
    </div>

    <div class="flex items-center gap-3">
        {{-- Notif resep pending --}}
        @php $pendingResep = \App\Models\Prescription::where('status', 'pending')->count(); @endphp
        @if($pendingResep > 0)
            <a href="{{ route('admin.prescriptions') }}"
               class="relative flex items-center justify-center w-9 h-9 rounded-xl border border-amber-200 bg-amber-50 text-amber-500 hover:bg-amber-100 transition-colors">
                <i class="fa-solid fa-file-medical text-sm"></i>
                <span class="absolute -top-1 -right-1 w-4 h-4 bg-amber-400 text-white text-[9px] font-bold rounded-full flex items-center justify-center">
                    {{ $pendingResep }}
                </span>
            </a>
        @endif

        <div class="hidden sm:flex items-center gap-2 bg-[#EEF3FB] rounded-xl px-3 py-2">
            <div class="w-6 h-6 rounded-full bg-[#3771C8] flex items-center justify-center">
                <i class="fa-solid fa-user text-white text-[9px]"></i>
            </div>
            <span class="text-xs font-semibold text-slate-700">{{ auth()->user()->name }}</span>
        </div>
    </div>
</header>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>