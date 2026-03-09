<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Keranjang</title>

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

    {{-- Main Header --}}
    <x-header/>

    <main class="pt-3">
        <section>
            <div class="w-[92%] max-w-6xl mx-auto py-10">

                {{-- Headline --}}
                <header class="text-center space-y-2 mb-10">
                    <h1 class="font-bold text-2xl lg:text-3xl text-slate-800">Keranjang Belanja</h1>
                    <p class="text-slate-500 text-sm">Periksa kembali pesanan Anda sebelum checkout.</p>
                </header>

                @if($cartItems->isEmpty())
                    {{-- Empty State --}}
                    <div class="flex flex-col items-center justify-center py-24 text-center">
                        <div class="w-20 h-20 rounded-full bg-[#EEF3FB] flex items-center justify-center mb-5">
                            <i class="fa-solid fa-cart-shopping text-3xl text-[#3771C8]"></i>
                        </div>
                        <h2 class="text-lg font-semibold text-slate-700 mb-1">Keranjang masih kosong</h2>
                        <p class="text-sm text-slate-400 mb-6">Yuk, tambahkan produk ke keranjang kamu!</p>
                        <a href="{{ route('katalok') }}"
                           class="inline-flex items-center gap-2 bg-[#3771C8] text-white text-sm font-semibold px-5 py-2.5 rounded-xl hover:bg-[#2b5fb3] transition-colors duration-150">
                            <i class="fa-solid fa-arrow-left text-xs"></i>
                            Lihat Katalog
                        </a>
                    </div>
                @else

                    {{-- Toolbar: Select All + Delete --}}
                    <div class="flex items-center justify-between bg-white border border-[#EEF1F7] rounded-2xl px-5 py-3.5 mb-4 shadow-[0_1px_8px_rgba(55,113,200,0.06)]">
                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                id="selectAll"
                                class="w-4 h-4 rounded accent-[#3771C8] cursor-pointer"
                                onchange="
                                    document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = this.checked);
                                    recalcSummary();
                                ">
                            <span class="text-sm font-medium text-slate-600">Pilih Semua</span>
                        </label>

                        <button
                            id="deleteSelected"
                            disabled
                            onclick="
                                const checked = document.querySelectorAll('.item-checkbox:checked');
                                if (!checked.length) return;
                                if (!confirm('Hapus ' + checked.length + ' item dari keranjang?')) return;
                                const container = document.getElementById('bulkDeleteInputs');
                                container.innerHTML = '';
                                checked.forEach(cb => {
                                    const inp = document.createElement('input');
                                    inp.type = 'hidden';
                                    inp.name = 'ids[]';
                                    inp.value = cb.dataset.id;
                                    container.appendChild(inp);
                                });
                                document.getElementById('bulkDeleteForm').submit();
                            "
                            class="flex items-center gap-2 text-sm font-medium text-red-500 hover:text-white hover:bg-red-500 border border-red-200 hover:border-red-500 px-4 py-2 rounded-xl transition-all duration-150 disabled:opacity-40 disabled:cursor-not-allowed">
                            <i class="fa-regular fa-trash-can text-sm"></i>
                            Hapus
                        </button>
                    </div>

                    {{-- Layout: Cart Items + Summary --}}
                    <div class="flex flex-col lg:flex-row gap-5 items-start">

                        {{-- Cart Items --}}
                        <div class="flex flex-col gap-4 flex-1 w-full">
                            @foreach($cartItems as $item)
                                <div
                                    class="cart-card bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-5 animate__animated animate__fadeIn"
                                    data-price="{{ $item->product->price }}"
                                    data-id="{{ $item->id }}">

                                    <div class="flex gap-4 items-start">

                                        {{-- Checkbox --}}
                                        <div class="pt-1">
                                            <input
                                                type="checkbox"
                                                class="item-checkbox w-4 h-4 rounded accent-[#3771C8] cursor-pointer"
                                                data-id="{{ $item->id }}"
                                                onchange="
                                                    const all = document.querySelectorAll('.item-checkbox');
                                                    const chk = document.querySelectorAll('.item-checkbox:checked');
                                                    const sa  = document.getElementById('selectAll');
                                                    sa.checked = all.length === chk.length;
                                                    sa.indeterminate = chk.length > 0 && chk.length < all.length;
                                                    recalcSummary();
                                                ">
                                        </div>

                                        {{-- Image --}}
                                        <div class="relative w-24 h-24 shrink-0 rounded-xl overflow-hidden bg-[#EEF3FB] group">
                                                <img
                                                src="{{ $item->product->image ? Storage::url($item->product->image) : asset('assets/img/product-placeholder.png') }}"
                                                alt="{{ $item->product->name }}"
                                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.05]">

                                            @if($item->product->requires_prescription)
                                                <div class="absolute top-1.5 right-1.5 bg-red-500 text-white text-[9px] font-semibold px-1.5 py-0.5 rounded-full leading-tight">
                                                    Resep
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Info --}}
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-start justify-between gap-2">
                                                <div>
                                                    {{-- Category --}}
                                                    <div class="inline-flex items-center gap-1 bg-[#EEF3FB] text-[#3771C8] text-[11px] font-medium px-2.5 py-0.5 rounded-full mb-1.5">
                                                        <i class="fa-solid fa-tag text-[9px]"></i>
                                                        {{ $item->product->category->name }}
                                                    </div>

                                                    {{-- Name --}}
                                                    <h2 class="font-semibold text-slate-800 text-sm lg:text-base leading-snug truncate max-w-[200px] lg:max-w-xs">
                                                        {{ $item->product->name }}
                                                    </h2>

                                                    {{-- Price --}}
                                                    <p class="text-[#3771C8] font-bold text-base mt-1">
                                                        Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                                    </p>
                                                </div>

                                                {{-- Delete Single --}}
                                                <form action="{{ route('keranjang.destroy', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="w-8 h-8 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors duration-150 shrink-0">
                                                        <i class="fa-regular fa-trash-can text-sm"></i>
                                                    </button>
                                                </form>
                                            </div>

                                            {{-- Stock + Qty --}}
                                            <div class="flex flex-wrap items-center gap-3 mt-3">
                                                @if($item->product->stock > 0)
                                                    <div class="inline-flex items-center gap-1 text-green-700 bg-green-50 border border-green-200 text-[11px] font-medium px-2.5 py-0.5 rounded-full">
                                                        <i class="fa-solid fa-circle-check text-[9px]"></i>
                                                        {{ $item->product->stock }} tersedia
                                                    </div>
                                                @else
                                                    <div class="inline-flex items-center gap-1 text-red-600 bg-red-50 border border-red-200 text-[11px] font-medium px-2.5 py-0.5 rounded-full">
                                                        <i class="fa-solid fa-circle-xmark text-[9px]"></i>
                                                        Stok Habis
                                                    </div>
                                                @endif

                                                {{-- Quantity Update Form --}}
                                                <form action="{{ route('keranjang.update', $item->id) }}" method="POST" class="flex items-center">
                                                    @csrf
                                                    @method('PATCH')

                                                    <div class="flex items-center bg-[#F7F9FC] border-[1.5px] border-slate-200 rounded-xl overflow-hidden">
                                                        <button
                                                            type="button"
                                                            onclick="
                                                                const inp = this.parentElement.querySelector('input[name=quantity]');
                                                                const val = parseInt(inp.value) - 1;
                                                                if (val >= parseInt(inp.min)) { inp.value = val; inp.closest('form').submit(); }
                                                            "
                                                            class="w-8 h-8 flex items-center justify-center text-base text-[#3771C8] hover:bg-[#EEF3FB] transition-colors duration-150 select-none">
                                                            −
                                                        </button>

                                                        <input
                                                            type="number"
                                                            name="quantity"
                                                            value="{{ $item->quantity }}"
                                                            min="1"
                                                            max="{{ $item->product->stock }}"
                                                            onchange="this.closest('form').submit()"
                                                            class="w-10 h-8 text-center border-x-[1.5px] border-slate-200 bg-white font-semibold text-sm text-slate-800 outline-none appearance-none [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none [-moz-appearance:textfield]">

                                                        <button
                                                            type="button"
                                                            onclick="
                                                                const inp = this.parentElement.querySelector('input[name=quantity]');
                                                                const val = parseInt(inp.value) + 1;
                                                                if (val <= parseInt(inp.max)) { inp.value = val; inp.closest('form').submit(); }
                                                            "
                                                            class="w-8 h-8 flex items-center justify-center text-base text-[#3771C8] hover:bg-[#EEF3FB] transition-colors duration-150 select-none">
                                                            +
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Order Summary --}}
                        <div class="w-full lg:w-80 shrink-0 lg:sticky lg:top-6">
                            <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_16px_rgba(55,113,200,0.06)] p-6">
                                <h2 class="text-base font-bold text-slate-800 mb-5">Ringkasan Pemesanan</h2>

                                <div class="space-y-3 text-sm text-slate-600 mb-4">
                                    <div class="flex justify-between items-center">
                                        <span>Harga Barang</span>
                                        <span class="font-semibold text-slate-800" id="summarySubtotal"></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span>Biaya Pengiriman</span>
                                        <span class="font-semibold text-slate-800">Rp 15.000</span>
                                    </div>
                                </div>

                                <hr class="border-[#EEF1F7] my-4">

                                <div class="flex justify-between items-center text-base font-bold text-slate-800 mb-6">
                                    <span>Total Harga</span>
                                    <span class="text-[#3771C8]" id="summaryTotal">Rp 15.000</span>
                                </div>

                                <form action="{{ route('checkout') }}" method="POST" id="checkoutForm">
                                    @csrf
                                    <div id="checkoutInputs"></div>
                                    <button
                                        id="checkoutBtn"
                                        disabled
                                        class="w-full flex items-center justify-center gap-2 cursor-pointer bg-[#3771C8] hover:bg-[#2b5fb3] text-white py-3.5 rounded-[14px] font-semibold text-sm shadow-[0_4px_18px_rgba(55,113,200,0.22)] hover:shadow-[0_6px_24px_rgba(55,113,200,0.30)] hover:-translate-y-px active:translate-y-0 transition-all duration-150 disabled:bg-slate-300 disabled:cursor-not-allowed disabled:shadow-none disabled:translate-y-0">
                                        <i class="fa-solid fa-lock text-xs"></i>
                                        Checkout
                                    </button>
                                </form>

                                <p class="text-center text-[11px] text-slate-400 mt-3" id="summaryHint">
                                    Pilih produk untuk melanjutkan
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Hidden bulk delete form --}}
                    <form id="bulkDeleteForm" action="{{ route('keranjang.destroyBulk') }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                        <div id="bulkDeleteInputs"></div>
                    </form>

                @endif
            </div>
        </section>
    </main>
    
    {{-- Main Footer --}}
    <x-footer/>
    <script>
        function recalcSummary() {
            const checked  = document.querySelectorAll('.item-checkbox:checked');
            const SHIPPING = {{ $shippingCost }};
            let subtotal   = 0;

            checked.forEach(cb => {
                const card  = cb.closest('.cart-card');
                const price = parseFloat(card.dataset.price);
                const qty   = parseInt(card.querySelector('input[name="quantity"]').value);
                subtotal   += price * qty;
            });

            const total = subtotal + (checked.length > 0 ? SHIPPING : 0);
            const fmt   = n => 'Rp ' + n.toLocaleString('id-ID');

            document.getElementById('summarySubtotal').textContent = fmt(subtotal);
            document.getElementById('summaryTotal').textContent    = fmt(total);

            const checkoutBtn     = document.getElementById('checkoutBtn');
            const hint            = document.getElementById('summaryHint');
            const deleteBtn       = document.getElementById('deleteSelected');
            const checkoutInputs  = document.getElementById('checkoutInputs');

            // Inject cart_ids yang dicentang ke form checkout
            checkoutInputs.innerHTML = '';
            checked.forEach(cb => {
                const inp = document.createElement('input');
                inp.type  = 'hidden';
                inp.name  = 'cart_ids[]';
                inp.value = cb.dataset.id;
                checkoutInputs.appendChild(inp);
            });

            if (checked.length > 0) {
                checkoutBtn.removeAttribute('disabled');
                deleteBtn.removeAttribute('disabled');
                hint.textContent = checked.length + ' produk dipilih';
            } else {
                checkoutBtn.setAttribute('disabled', true);
                deleteBtn.setAttribute('disabled', true);
                hint.textContent = 'Pilih produk untuk melanjutkan';
            }
        }

        window.addEventListener('DOMContentLoaded', recalcSummary);
    </script>
</body>
</html>