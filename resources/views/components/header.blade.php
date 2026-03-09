<header class="sticky z-50 top-0 left-0">
    <nav class="bg-[#EFF6FF] border-b border-slate-500/15 p-5.5 flex items-center justify-between">
        {{-- Brand --}}
        <div class="flex items-center gap-1.5">
            <div>
                <img src="{{ asset('assets/icon/personal-brand-logo.svg') }}" alt="brand-logo">
            </div>
            <h1 class="font-semibold text-2xl tracking-wide">Apoteksehat</h1>
        </div>

        {{-- Toggle (Mobile) --}}
        <div>
            <button id="openToggle" type="button"
                    class="text-2xl p-1.5 outline-transparent outline-2 rounded-xl cursor-pointer focus:outline-[#3771C8] lg:hidden">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        {{-- Sidebar (Mobile) --}}
        <div id="sidebar"
             class="animate__animated animate__fadeInRight animate__faster bg-white min-h-screen w-75 hidden fixed right-0 top-0 z-100 border-l border-slate-500/15 rounded-tl-3xl lg:hidden">

            {{-- Sidebar Header --}}
            <header class="flex items-center justify-between px-5.5 py-10 border-b border-slate-500/15">
                <div class="flex items-center gap-3.5">
                    <div>   
                        <img src="{{ asset('assets/icon/personal-brand-logo.svg') }}" alt="">
                    </div>
                    <div>
                        <h1 class="font-bold text-2xl">Apoteksehat</h1>
                    </div>
                </div>
                <div>
                    <button id="closeToggle" type="button"
                            class="text-2xl p-1.5 outline-transparent outline-2 rounded-xl cursor-pointer focus:outline-[#66D1FB] lg:hidden">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </header>

            {{-- Sidebar Body --}}
            <div class="py-10 p-5.5">
                <ul class="space-y-5.5 mb-10">
                    <li><a href="{{ route('home') }}"         class="font-medium text-lg flex px-3.5 py-3.5 rounded-xl transition-all duration-200 hover:bg-[#DCFCE7]">Beranda</a></li>
                    <li><a href="{{ route('katalok') }}"      class="font-medium text-lg flex px-3.5 py-3.5 rounded-xl transition-all duration-200 hover:bg-[#DCFCE7]">Katalog Produk</a></li>
                    <li><a href="{{ route('resep.index') }}"  class="font-medium text-lg flex px-3.5 py-3.5 rounded-xl transition-all duration-200 hover:bg-[#DCFCE7]">Resep Dokter</a></li>
                    <li><a href="{{ route('keranjang') }}"    class="font-medium text-lg flex px-3.5 py-3.5 rounded-xl transition-all duration-200 hover:bg-[#DCFCE7]">Keranjang</a></li>
                    <li><a href="{{ route('pesanan.index') }}" class="font-medium text-lg flex px-3.5 py-3.5 rounded-xl transition-all duration-200 hover:bg-[#DCFCE7]">Pesanan</a></li>
                </ul>

                @auth
                    {{-- Admin shortcut (mobile) --}}
                    @if(Auth::user()->role === 'admin')
                        <div class="mb-4 absolute right-5 translate-y-5.5">
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center justify-center gap-2.5 px-5.5 py-1.5 rounded-full bg-[#3771C8] text-white font-semibold text-sm transition-all duration-200 hover:bg-[#2b5fb3]">
                                <i class="fa-solid fa-gauge text-sm"></i>
                                Admin
                            </a>
                        </div>
                    @endif

                    <div class="border-t border-slate-500/15">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 py-3.5 rounded-xl">
                            <img src="{{ asset('assets/icon/profile-icon-white.svg') }}"
                                 title="{{ Auth::user()->name }}"
                                 alt="{{ Auth::user()->name }}"
                                 class="w-8.5 flex-shrink-0">
                            <span class="font-semibold text-lg text-slate-900">{{ Auth::user()->name }}</span>
                        </a>
                    </div>
                @else
                    <div>
                        <a href="{{ route('login') }}"
                           class="w-full px-5.5 py-2.5 gap-3.5 relative overflow-hidden rounded-lg text-white bg-[#00b3f8] font-semibold border border-white/[0.16] flex items-center justify-center text-center shadow-[0px_2px_10px_rgba(0,179,248,0.1),0px_4px_10px_rgba(0,179,248,0.15),0px_8px_15px_rgba(0,114,248,0.3),0px_20px_30px_rgba(0,114,248,0.3)]">
                            <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            Masuk
                        </a>
                    </div>
                @endauth
            </div>
        </div>

        {{-- Desktop Navigation --}}
        <ul class="hidden gap-3.5 items-center lg:flex">
            <li><a href="{{ route('home') }}"         class="group font-medium p-1.5 outline-transparent outline-2 rounded-xl focus:outline-[#3771C8] transition-colors duration-200 ease-in-out hover:text-blue-700 transform hover:-translate-y-0.5"><span class="relative inline-block">Beranda<span class="absolute left-0 -bottom-1 h-0.5 w-full bg-blue-500 scale-x-0 origin-left transform transition-transform duration-300 group-hover:scale-x-100"></span></span></a></li>
            <li><a href="{{ route('katalok') }}"      class="group font-medium p-1.5 outline-transparent outline-2 rounded-xl focus:outline-[#3771C8] transition-colors duration-200 ease-in-out hover:text-blue-700 transform hover:-translate-y-0.5"><span class="relative inline-block">Katalog Produk<span class="absolute left-0 -bottom-1 h-0.5 w-full bg-blue-500 scale-x-0 origin-left transform transition-transform duration-300 group-hover:scale-x-100"></span></span></a></li>
            <li><a href="{{ route('resep.index') }}"  class="group font-medium p-1.5 outline-transparent outline-2 rounded-xl focus:outline-[#3771C8] transition-colors duration-200 ease-in-out hover:text-blue-700 transform hover:-translate-y-0.5"><span class="relative inline-block">Resep Dokter<span class="absolute left-0 -bottom-1 h-0.5 w-full bg-blue-500 scale-x-0 origin-left transform transition-transform duration-300 group-hover:scale-x-100"></span></span></a></li>
            <li><a href="{{ route('keranjang') }}"    class="group font-medium p-1.5 outline-transparent outline-2 rounded-xl focus:outline-[#3771C8] transition-colors duration-200 ease-in-out hover:text-blue-700 transform hover:-translate-y-0.5"><span class="relative inline-block">Keranjang<span class="absolute left-0 -bottom-1 h-0.5 w-full bg-blue-500 scale-x-0 origin-left transform transition-transform duration-300 group-hover:scale-x-100"></span></span></a></li>
            <li><a href="{{ route('pesanan.index') }}" class="group font-medium p-1.5 outline-transparent outline-2 rounded-xl focus:outline-[#3771C8] transition-colors duration-200 ease-in-out hover:text-blue-700 transform hover:-translate-y-0.5"><span class="relative inline-block">Pesanan<span class="absolute left-0 -bottom-1 h-0.5 w-full bg-blue-500 scale-x-0 origin-left transform transition-transform duration-300 group-hover:scale-x-100"></span></span></a></li>

            @auth
                {{-- Admin button (desktop) --}}
                @if(Auth::user()->role === 'admin')
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#3771C8] text-white text-sm font-semibold hover:bg-[#2b5fb3] transition-all duration-150 shadow-[0_2px_12px_rgba(55,113,200,0.22)] hover:shadow-[0_4px_18px_rgba(55,113,200,0.30)] hover:-translate-y-0.5">
                            <i class="fa-solid fa-gauge text-xs"></i>
                            Admin
                        </a>
                    </li>
                @endif

                <div>
                    <a href="{{ route('profile.edit') }}"
                       class="group flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-blue-50 transition-all duration-300">
                        <img src="{{ asset('assets/icon/profile-icon-white.svg') }}"
                             title="{{ Auth::user()->name }}"
                             alt="{{ Auth::user()->name }}"
                             class="w-8.5 flex-shrink-0">
                        <span class="font-semibold text-slate-900 opacity-0 group-hover:opacity-100 transition-opacity duration-300 w-0 group-hover:w-auto overflow-hidden">{{ Auth::user()->name }}</span>
                    </a>
                </div>
            @else
                <div>
                    <a href="{{ route('login') }}"
                       class="w-full px-3.5 py-2.5 gap-3.5 relative overflow-hidden rounded-lg text-white bg-[#00b3f8] font-semibold border border-white/[0.16] flex items-center justify-center text-center shadow-[0px_2px_10px_rgba(0,179,248,0.1),0px_4px_10px_rgba(0,179,248,0.15),0px_8px_15px_rgba(0,114,248,0.3),0px_20px_30px_rgba(0,114,248,0.3)]">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        Masuk
                    </a>
                </div>
            @endauth
        </ul>
    </nav>
</header>