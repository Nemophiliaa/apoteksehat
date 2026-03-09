<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 w-64 bg-[#3771C8] flex flex-col
              transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">

    {{-- Logo --}}
    <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
        <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center">
            <i class="fa-solid fa-pills text-white text-base"></i>
        </div>
        <div>
            <h1 class="font-bold text-white text-base leading-tight">Apoteksehat</h1>
            <p class="text-white/50 text-[10px]">Admin Panel</p>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 px-4 py-5 space-y-1 overflow-y-auto">

        @php
            $navItems = [
                ['route' => 'admin.dashboard',     'icon' => 'fa-house',         'label' => 'Dashboard'],
                ['route' => 'admin.orders',         'icon' => 'fa-bag-shopping',  'label' => 'Kelola Pesanan'],
                ['route' => 'admin.prescriptions',  'icon' => 'fa-file-medical',  'label' => 'Validasi Resep'],
                ['route' => 'admin.products',       'icon' => 'fa-pills',         'label' => 'Kelola Produk'],
            ];
        @endphp

        @foreach($navItems as $item)
            @php $isActive = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-150
                   {{ $isActive
                       ? 'bg-white text-[#3771C8] shadow-[0_2px_12px_rgba(0,0,0,0.12)]'
                       : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid {{ $item['icon'] }} w-4 text-center text-sm"></i>
                {{ $item['label'] }}
            </a>
        @endforeach

    </nav>

    {{-- Bottom section --}}
    <div class="px-4 pb-5 space-y-2">

        {{-- Kembali ke toko --}}
        <a href="{{ route('home') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-white/70 hover:bg-white/10 hover:text-white transition-all duration-150 border border-white/10">
            <i class="fa-solid fa-arrow-left w-4 text-center text-sm"></i>
            Kembali ke Toko
        </a>

        {{-- Divider + user info + logout --}}
        <div class="border-t border-white/10 pt-3">
            <div class="flex items-center gap-3 px-2 mb-3">
                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-user text-white text-xs"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-white text-xs font-semibold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-white/50 text-[10px] truncate">Administrator</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 text-white/70 hover:text-white text-xs py-2 rounded-xl hover:bg-white/10 transition-colors duration-150">
                    <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>

</aside>

{{-- Mobile overlay --}}
<div id="sidebarOverlay"
     class="fixed inset-0 bg-black/40 z-30 lg:hidden hidden"
     onclick="toggleSidebar()"></div>