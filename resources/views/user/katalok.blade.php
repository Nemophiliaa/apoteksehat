<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Katalok Produk</title>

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

    {{-- Alpine.js CDN --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Js Costum --}}
    @vite(['resources/js/app.js'])
</head>
<body class="font-[poppins]">
    {{-- Main Header --}} 
    <x-header/>

    <main> 
        <section>
            <div class="w-[90%] mx-auto px-5.5 py-10 lg:py-20">
                {{-- Headline --}} 
                <div class="text-center space-y-3.5 mb-10">
                    <h1 class="font-semibold text-3xl lg:text-4xl text-gray-800 transition duration-200">Katalok Produk</h1>
                    <p class="text-slate-500 text-sm md:text-base">Solusi kebutuhan kesehatan Anda dengan layanan cepat dan terpercaya.</p>
                </div> 

                {{-- Product Container --}}
                <div class="lg:flex lg:gap-3.5">
                    {{-- Sidebar (Hidden on mobile) --}}
                    <aside class="hidden lg:block bg-white h-85 p-5.5 border border-slate-500/15 shadow-sm rounded-2xl">
                        <ul class="space-y-5.5">
                            @foreach($categories as $category)
                                <li>    
                                    <a href="{{ route('katalok', ['category' => $category->slug]) }}"
                                    class="font-medium flex items-center gap-2.5 px-5.5 py-2.5 rounded-xl transition-colors duration-200
                                    {{ $activeCategory === $category->slug 
                                            ? 'bg-[#3771C8] text-white' 
                                            : 'hover:bg-[#EFF6FF]' }}">

                                        @if($category->icon)
                                            <img 
                                                src="{{ asset(
                                                    $activeCategory === $category->slug 
                                                    ? str_replace('.svg', '-white.svg', str_replace('public/', '', $category->icon)) 
                                                    : str_replace('public/', '', $category->icon)
                                                ) }}" 
                                                class="w-6" 
                                                alt="{{ $category->name }}"
                                            >
                                        @endif

                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </aside>

                    {{-- Card Product --}} 
                    <div class="flex-1 space-y-3.5">
                        {{-- Mobile Filter (Visible on mobile only) --}}
                        <div class="lg:hidden mb-3.5">
                            <select onchange="window.location.href = '{{ route('katalok') }}?category=' + this.value" class="w-full px-5.5 py-3.5 border border-slate-500/15 rounded-xl text-slate-600 focus:outline-[#3771C8]">
                                @foreach($categories as $category)
                                    <option value="{{ $category->slug }}" {{ $activeCategory === $category->slug ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Search Input --}} 
                        <div class="relative"> 
                            <form method="GET" action="{{ route('katalok') }}">
                                <i class="fa-solid fa-magnifying-glass absolute top-1/2 -translate-y-1/2 left-5.5"></i>
                                <input type="hidden" name="category" value="{{ $activeCategory }}">
                                <input 
                                    name="search" 
                                    type="search" 
                                    value="{{ request('search') }}" 
                                    placeholder="Cari Produk Kesehatan"
                                    class="w-full px-15.5 py-3.5 outline-transparent outline-2 ring-transparent ring-4 border border-slate-500/15 rounded-2xl transition-all duration-200 placeholder:text-slate-500 focus:outline-[#3771C8]/50 focus:ring-[#EFF6FF]"
                                >
                            </form>
                        </div>

                        {{-- Card Container --}} 
                        <div class="grid gap-5.5 grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                            @forelse($products as $product)
                                <a href="{{ route('product.show', $product) }}" class="p-5.5 border border-slate-500/15 shadow-sm rounded-xl h-70 flex flex-col relative group">
                                    {{-- Prescription Badge --}}
                                    @if($product->requires_prescription)
                                        <div class="absolute top-3.5 right-3.5 bg-red-500 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-md group-hover:scale-110 transition-transform duration-200" title="Butuh Resep Dokter">
                                            <i class="fa-solid fa-file-medical"></i>
                                        </div>
                                    @endif

                                    {{-- Card Header --}}
                                    <header class="mb-3.5">
                                        <img src="{{ Storage::url($product->image)}}" class="w-full h-35 object-cover rounded-lg" alt="">
                                    </header>

                                    {{-- Card Body --}}
                                    <div class="space-y-3.5">
                                        <div>
                                            <h1 class="font-semibold line-clamp-2">{{ $product->name }}</h1>
                                            <p class="text-sm text-slate-500">
                                                {{ $product->category->name }}
                                            </p>
                                        </div>

                                        <p class="font-medium text-right">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                </a>
                            @empty
                                <div class="col-span-2 md:col-span-3 lg:col-span-4 flex flex-col items-center justify-center py-20 px-5.5">
                                    <div class="bg-[#EFF6FF] text-[#3771C8] text-5xl h-20 w-20 flex items-center justify-center rounded-full mb-5.5">
                                        <i class="fa-solid fa-inbox"></i>
                                    </div>
                                    <h3 class="font-semibold text-lg text-gray-800 mb-2">Produk Tidak Ditemukan</h3>
                                    <p class="text-slate-500 text-center text-sm">Coba ubah kategori atau cari dengan kata kunci yang berbeda</p>
                                </div>
                            @endforelse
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