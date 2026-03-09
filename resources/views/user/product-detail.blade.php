<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Product</title>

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

    {{-- Vite JS Loader (Custom JS only) --}}
    @vite(['resources/js/app.js'])
</head>

<body class="font-[poppins] bg-[#F7F9FC] min-h-screen">

    {{-- Top accent bar --}}
    <div class="fixed top-0 left-0 right-0 h-[3px] bg-gradient-to-r from-[#3771C8] to-[#6fa3f5] z-50"></div>

    <div class="w-[92%] max-w-5xl mx-auto py-10 pt-12">

        {{-- Back --}}
        <a href="{{ route('katalok') }}"
           class="inline-flex items-center gap-2 text-slate-500 text-sm font-medium px-4 py-2 rounded-xl mb-7 hover:text-[#3771C8] hover:bg-[#EEF3FB] transition-colors duration-150">
            <i class="fa-solid fa-arrow-left text-xs"></i>
            <span>Kembali ke Katalog</span>
        </a>

        {{-- Card --}}
        <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_24px_0_rgba(55,113,200,0.07),0_1px_4px_0_rgba(0,0,0,0.04)] p-6 lg:p-10 animate__animated animate__fadeIn animate__faster">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-14">

                {{-- IMAGE --}}
                <div class="relative bg-[#EEF3FB] rounded-2xl overflow-hidden aspect-square group">
                    @if($product->requires_prescription)
                        <div class="absolute top-3.5 right-3.5 z-10 flex items-center gap-1.5 bg-red-500 text-white text-[11px] font-semibold tracking-wide px-3 py-1 rounded-full shadow-[0_2px_8px_rgba(239,68,68,0.22)]">
                            <i class="fa-solid fa-file-medical text-[10px]"></i>
                            Butuh Resep
                        </div>
                    @endif

                    <img src="{{ $product->image ? Storage::url($product->image) : asset('assets/img/product-placeholder.png') }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover transition-transform duration-500 ease-[cubic-bezier(.16,1,.3,1)] group-hover:scale-[1.04]">
                </div>

                {{-- DETAIL --}}
                <div class="flex flex-col justify-between py-1">
                    <div>
                        {{-- Category --}}
                        <div class="inline-flex items-center gap-1.5 bg-[#EEF3FB] text-[#3771C8] text-xs font-medium px-3 py-1 rounded-full mb-3.5">
                            <i class="fa-solid fa-tag text-[10px]"></i>
                            {{ $product->category->name }}
                        </div>

                        {{-- Name --}}
                        <h1 class="text-2xl lg:text-[28px] font-bold text-slate-800 leading-tight mb-4">
                            {{ $product->name }}
                        </h1>

                        {{-- Price & Stock --}}
                        <div class="flex flex-wrap items-center gap-4 mb-6">
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-sm font-medium text-slate-400">Rp</span>
                                <span class="text-[22px] lg:text-[28px] font-bold text-[#3771C8] tracking-tight transition-all duration-200">
                                    {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </div>

                            @if($product->stock > 0)
                                <div class="inline-flex items-center gap-1.5 text-green-700 bg-green-50 border border-green-200 text-[13px] font-medium px-3 py-1 rounded-full">
                                    <i class="fa-solid fa-circle-check text-[11px]"></i>
                                    {{ $product->stock }} tersedia
                                </div>
                            @else
                                <div class="inline-flex items-center gap-1.5 text-red-600 bg-red-50 border border-red-200 text-[13px] font-medium px-3 py-1 rounded-full">
                                    <i class="fa-solid fa-circle-xmark text-[11px]"></i>
                                    Stok Habis
                                </div>
                            @endif
                        </div>

                        {{-- Divider --}}
                        <hr class="border-none border-t border-[#EEF1F7] my-5">

                        {{-- DESCRIPTION --}}
                        <div class="mb-5">
                            <h3 class="text-[11px] font-semibold text-slate-400 uppercase tracking-[0.08em] mb-1.5">Deskripsi</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $product->description ?? '-' }}</p>
                        </div>

                        {{-- STORAGE --}}
                        <div class="mb-2">
                            <h3 class="text-[11px] font-semibold text-slate-400 uppercase tracking-[0.08em] mb-1.5">Cara Penyimpanan</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $product->storage_instruction ?? '-' }}</p>
                        </div>
                    </div>

                    {{-- Form (card) — qty synced with popup via id="cardQty" --}}
                    <form action="#" method="POST" class="mt-8">
                        @csrf

                        <div class="flex items-center gap-4 mb-5">
                            {{-- Quantity Control --}}
                            <div class="flex items-center bg-[#F7F9FC] border-[1.5px] border-slate-200 rounded-xl overflow-hidden">
                                <button
                                    type="button"
                                    onclick="
                                        var inp=document.getElementById('cardQty');
                                        var val=parseInt(inp.value)-1;
                                        if(val>=parseInt(inp.min)){inp.value=val;document.getElementById('popupQty').value=val;}
                                    "
                                    class="w-10 h-10 flex items-center justify-center text-lg text-[#3771C8] cursor-pointer hover:bg-[#EEF3FB] transition-colors duration-150 select-none">
                                    −
                                </button>

                                <input
                                    id="cardQty"
                                    type="number"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    oninput="
                                        var v=parseInt(this.value)||1;
                                        var mx=parseInt(this.max);
                                        var mn=parseInt(this.min);
                                        if(v>mx)v=mx;
                                        if(v<mn)v=mn;
                                        this.value=v;
                                        document.getElementById('popupQty').value=v;
                                    "
                                    class="w-13 h-10 text-center border-x-[1.5px] border-slate-200 bg-white font-semibold text-[15px] text-slate-800 outline-none appearance-none [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none [-moz-appearance:textfield]">

                                <button
                                    type="button"
                                    onclick="
                                        var inp=document.getElementById('cardQty');
                                        var val=parseInt(inp.value)+1;
                                        if(val<=parseInt(inp.max)){inp.value=val;document.getElementById('popupQty').value=val;}
                                    "
                                    class="w-10 h-10 flex items-center justify-center text-lg text-[#3771C8] cursor-pointer hover:bg-[#EEF3FB] transition-colors duration-150 select-none">
                                    +
                                </button>
                            </div>

                            <span class="text-xs text-slate-400">Maks. {{ $product->stock }} item</span>
                        </div>

                        {{-- Opens popup, NOT a submit --}}
                        <button
                            type="button"
                            {{ $product->stock == 0 ? 'disabled' : '' }}
                            onclick="document.getElementById('cartPopup').classList.remove('translate-y-full'); document.getElementById('cartOverlay').classList.remove('opacity-0','pointer-events-none');"
                            class="w-full flex items-center justify-center gap-2.5 bg-[#3771C8] hover:bg-[#2b5fb3] text-white py-3.5 px-6 rounded-[14px] font-semibold text-[15px] tracking-[0.01em] shadow-[0_4px_18px_rgba(55,113,200,0.22)] hover:shadow-[0_6px_24px_rgba(55,113,200,0.30)] hover:-translate-y-px active:translate-y-0 transition-all duration-150 disabled:bg-slate-300 disabled:cursor-not-allowed disabled:shadow-none disabled:translate-y-0">
                            @if($product->stock > 0)
                                <i class="fa-solid fa-cart-plus text-sm"></i>
                                Tambah ke Keranjang
                            @else
                                <i class="fa-solid fa-ban text-sm"></i>
                                Stok Habis
                            @endif
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    {{-- ── BOTTOM SHEET POPUP ──────────────────────────────── --}}

    {{-- Overlay --}}
    <div
        id="cartOverlay"
        class="fixed inset-0 bg-black/40 z-40 transition-opacity duration-300 opacity-0 pointer-events-none"
        onclick="document.getElementById('cartPopup').classList.add('translate-y-full'); document.getElementById('cartOverlay').classList.add('opacity-0','pointer-events-none');"></div>

    {{-- Bottom Sheet --}}
    <div
        id="cartPopup"
        class="fixed bottom-0 left-0 right-0 z-50 bg-white rounded-t-3xl shadow-[0_-4px_32px_rgba(55,113,200,0.13)] transition-transform duration-300 ease-[cubic-bezier(.16,1,.3,1)] translate-y-full">

        {{-- Drag handle --}}
        <div class="flex justify-center pt-3 pb-1">
            <div class="w-10 h-1 rounded-full bg-slate-200"></div>
        </div>

        {{-- Close button --}}
        <button
            type="button"
            onclick="document.getElementById('cartPopup').classList.add('translate-y-full'); document.getElementById('cartOverlay').classList.add('opacity-0','pointer-events-none');"
            class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full transition-colors duration-150">
            <i class="fa-solid fa-xmark text-base"></i>
        </button>

        <div class="px-5 pb-8 pt-2 max-w-lg mx-auto w-full">

            {{-- Product row: image + name + price --}}
            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 shrink-0 rounded-xl overflow-hidden bg-[#EEF3FB]">
                    <img src="{{ $product->image ? Storage::url($product->image) : asset('assets/img/product-placeholder.png') }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover">
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-slate-800 text-sm leading-snug line-clamp-2">{{ $product->name }}</p>
                    <p class="text-[#3771C8] font-bold text-base mt-0.5">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Divider --}}
            <hr class="border-[#EEF1F7] mb-5">

            {{-- Form → keranjang.store --}}
            <form action="{{ route('keranjang.store', $product->id) }}" method="POST">
                @csrf

                {{-- Qty label + control --}}
                <div class="flex items-center justify-between mb-6">
                    <span class="text-sm font-semibold text-slate-700">Jumlah</span>

                    <div class="flex items-center gap-3">
                        {{-- Minus --}}
                        <button
                            type="button"
                            onclick="
                                var inp=document.getElementById('popupQty');
                                var val=parseInt(inp.value)-1;
                                if(val>=parseInt(inp.min)){inp.value=val;document.getElementById('cardQty').value=val;}
                            "
                            class="w-9 h-9 flex items-center justify-center rounded-full border-[1.5px] border-slate-200 text-[#3771C8] text-lg hover:bg-[#EEF3FB] hover:border-[#3771C8] transition-all duration-150 select-none">
                            −
                        </button>

                        <input
                            id="popupQty"
                            type="number"
                            name="quantity"
                            value="1"
                            min="1"
                            max="{{ $product->stock }}"
                            oninput="
                                var v=parseInt(this.value)||1;
                                var mx=parseInt(this.max);
                                var mn=parseInt(this.min);
                                if(v>mx)v=mx;
                                if(v<mn)v=mn;
                                this.value=v;
                                document.getElementById('cardQty').value=v;
                            "
                            class="w-12 h-9 text-center border-[1.5px] border-slate-200 rounded-xl bg-white font-bold text-base text-slate-800 outline-none appearance-none [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none [-moz-appearance:textfield] focus:border-[#3771C8] transition-colors duration-150">

                        {{-- Plus --}}
                        <button
                            type="button"
                            onclick="
                                var inp=document.getElementById('popupQty');
                                var val=parseInt(inp.value)+1;
                                if(val<=parseInt(inp.max)){inp.value=val;document.getElementById('cardQty').value=val;}
                            "
                            class="w-9 h-9 flex items-center justify-center rounded-full bg-[#3771C8] text-white text-lg hover:bg-[#2b5fb3] transition-colors duration-150 select-none shadow-[0_2px_8px_rgba(55,113,200,0.25)]">
                            +
                        </button>
                    </div>

                    <span class="text-xs text-slate-400">Maks. {{ $product->stock }}</span>
                </div>

                {{-- Submit button --}}
                <button
                    type="submit"
                    class="w-full flex items-center justify-center gap-2.5 bg-[#3771C8] hover:bg-[#2b5fb3] text-white py-3.5 px-6 rounded-[14px] font-semibold text-[15px] tracking-[0.01em] shadow-[0_4px_18px_rgba(55,113,200,0.22)] hover:shadow-[0_6px_24px_rgba(55,113,200,0.30)] hover:-translate-y-px active:translate-y-0 transition-all duration-150">
                    <i class="fa-solid fa-cart-plus text-sm"></i>
                    Tambah ke Keranjang
                </button>
            </form>
        </div>
    </div>
    {{-- ── END BOTTOM SHEET ────────────────────────────────── --}}

    {{-- Main Footer --}}
    <x-footer />
</body>
</html>