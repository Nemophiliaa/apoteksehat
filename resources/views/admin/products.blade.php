<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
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
        @include('admin.partials.topbar', ['title' => 'Kelola Produk'])

        <main class="flex-1 p-6">

            {{-- Flash --}}
            @if(session('success'))
                <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-2xl px-5 py-3.5 mb-6 text-sm animate__animated animate__fadeIn">
                    <i class="fa-solid fa-circle-check shrink-0"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-2xl px-5 py-3.5 mb-6 text-sm animate__animated animate__fadeIn">
                    <i class="fa-solid fa-circle-xmark shrink-0"></i> {{ session('error') }}
                </div>
            @endif

            {{-- Header row --}}
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="font-bold text-slate-800">Daftar Produk</h2>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $products->count() }} produk terdaftar</p>
                </div>
                <button onclick="openModal('addModal')"
                        class="inline-flex items-center gap-2 bg-[#3771C8] hover:bg-[#2b5fb3] text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors shadow-[0_2px_12px_rgba(55,113,200,0.22)]">
                    <i class="fa-solid fa-plus text-xs"></i>
                    Tambah Produk
                </button>
            </div>

            {{-- Products Grid --}}
            @if($products->isEmpty())
                <div class="bg-white rounded-2xl border border-[#EEF1F7] p-16 text-center">
                    <div class="w-16 h-16 rounded-full bg-[#EEF3FB] flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-pills text-2xl text-[#3771C8]"></i>
                    </div>
                    <p class="text-sm text-slate-400">Belum ada produk. Tambahkan produk pertamamu!</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach($products as $product)
                        <div class="bg-white rounded-2xl border border-[#EEF1F7] shadow-[0_2px_12px_rgba(55,113,200,0.06)] overflow-hidden group animate__animated animate__fadeIn">

                            {{-- Image --}}
                            <div class="relative h-44 bg-[#EEF3FB] overflow-hidden">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fa-solid fa-pills text-4xl text-[#3771C8]/30"></i>
                                    </div>
                                @endif

                                {{-- Resep badge --}}
                                @if($product->requires_prescription)
                                    <div class="absolute top-2.5 left-2.5 bg-amber-400 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                                        Resep
                                    </div>
                                @endif

                                {{-- Stock badge --}}
                                <div class="absolute top-2.5 right-2.5 {{ $product->stock > 0 ? 'bg-green-500' : 'bg-red-500' }} text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                                    Stok: {{ $product->stock }}
                                </div>
                            </div>

                            <div class="p-4">
                                {{-- Category --}}
                                <span class="inline-flex items-center gap-1 bg-[#EEF3FB] text-[#3771C8] text-[10px] font-medium px-2 py-0.5 rounded-full mb-2">
                                    <i class="fa-solid fa-tag text-[8px]"></i>
                                    {{ $product->category->name ?? '-' }}
                                </span>

                                <h3 class="font-semibold text-slate-800 text-sm leading-snug mb-1 line-clamp-2">{{ $product->name }}</h3>
                                <p class="text-[#3771C8] font-bold text-base mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                                {{-- Actions --}}
                                <div class="flex gap-2">
                                    <button onclick="openEditModal({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->category_id }}, '{{ addslashes($product->description ?? '') }}', '{{ addslashes($product->storage_instruction ?? '') }}', {{ $product->price }}, {{ $product->stock }}, {{ $product->requires_prescription ? 1 : 0 }}, '{{ $product->image ? Storage::url($product->image) : '' }}')"
                                            class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-xl border border-[#EEF1F7] text-sm font-medium text-slate-600 hover:text-[#3771C8] hover:border-[#3771C8] hover:bg-[#EEF3FB] transition-all duration-150">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-10 h-10 flex items-center justify-center rounded-xl border border-red-200 text-red-400 hover:bg-red-500 hover:text-white hover:border-red-500 transition-all duration-150">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </main>
    </div>
</div>

{{-- ── ADD MODAL ─────────────────────────────────────────────────────────── --}}
<div id="addModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeModal('addModal')"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto animate__animated animate__fadeInUp animate__faster">

        <div class="flex items-center justify-between p-6 border-b border-[#EEF1F7]">
            <h3 class="font-bold text-slate-800">Tambah Produk Baru</h3>
            <button onclick="closeModal('addModal')" class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-[#EEF3FB] text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Produk <span class="text-red-400">*</span></label>
                <input type="text" name="name" required placeholder="cth. Paracetamol 500mg"
                       class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kategori <span class="text-red-400">*</span></label>
                <select name="category_id" required
                        class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition bg-white">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="3" placeholder="Deskripsi produk..."
                          class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition resize-none"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Cara Penyimpanan</label>
                <textarea name="storage_instruction" rows="2" placeholder="cth. Simpan di tempat sejuk dan kering, jauhkan dari sinar matahari..."
                          class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition resize-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Harga (Rp) <span class="text-red-400">*</span></label>
                    <input type="number" name="price" required min="0" placeholder="0"
                           class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Stok <span class="text-red-400">*</span></label>
                    <input type="number" name="stock" required min="0" placeholder="0"
                           class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Gambar Produk</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-500 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EEF3FB] file:text-[#3771C8] hover:file:bg-[#dce9f9] transition cursor-pointer">
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" name="requires_prescription" id="add_resep" value="1"
                       class="w-4 h-4 rounded border-slate-300 text-[#3771C8] focus:ring-[#3771C8]">
                <label for="add_resep" class="text-sm text-slate-600 cursor-pointer">Membutuhkan Resep Dokter</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeModal('addModal')"
                        class="flex-1 py-2.5 rounded-xl border border-[#EEF1F7] text-sm font-medium text-slate-500 hover:bg-[#F7F9FC] transition">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-[#3771C8] hover:bg-[#2b5fb3] text-white text-sm font-semibold transition shadow-[0_2px_12px_rgba(55,113,200,0.22)]">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── EDIT MODAL ────────────────────────────────────────────────────────── --}}
<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeModal('editModal')"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto animate__animated animate__fadeInUp animate__faster">

        <div class="flex items-center justify-between p-6 border-b border-[#EEF1F7]">
            <h3 class="font-bold text-slate-800">Edit Produk</h3>
            <button onclick="closeModal('editModal')" class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-[#EEF3FB] text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editForm" action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Produk <span class="text-red-400">*</span></label>
                <input type="text" id="edit_name" name="name" required
                       class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kategori <span class="text-red-400">*</span></label>
                <select id="edit_category" name="category_id" required
                        class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition bg-white">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi</label>
                <textarea id="edit_description" name="description" rows="3"
                          class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition resize-none"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Cara Penyimpanan</label>
                <textarea id="edit_storage_instruction" name="storage_instruction" rows="2"
                          placeholder="cth. Simpan di tempat sejuk dan kering..."
                          class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition resize-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Harga (Rp) <span class="text-red-400">*</span></label>
                    <input type="number" id="edit_price" name="price" required min="0"
                           class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Stok <span class="text-red-400">*</span></label>
                    <input type="number" id="edit_stock" name="stock" required min="0"
                           class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3771C8]/30 focus:border-[#3771C8] transition">
                </div>
            </div>

            {{-- Current image preview --}}
            <div id="editImagePreviewWrapper" class="hidden">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Gambar Saat Ini</label>
                <img id="editImagePreview" src="" alt="current"
                     class="w-24 h-24 object-cover rounded-xl border border-[#EEF1F7]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ganti Gambar <span class="text-slate-400 font-normal">(kosongkan jika tidak ingin ganti)</span></label>
                <input type="file" name="image" accept="image/*"
                       class="w-full border border-[#EEF1F7] rounded-xl px-4 py-2.5 text-sm text-slate-500 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EEF3FB] file:text-[#3771C8] hover:file:bg-[#dce9f9] transition cursor-pointer">
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" id="edit_resep" name="requires_prescription" value="1"
                       class="w-4 h-4 rounded border-slate-300 text-[#3771C8] focus:ring-[#3771C8]">
                <label for="edit_resep" class="text-sm text-slate-600 cursor-pointer">Membutuhkan Resep Dokter</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeModal('editModal')"
                        class="flex-1 py-2.5 rounded-xl border border-[#EEF1F7] text-sm font-medium text-slate-500 hover:bg-[#F7F9FC] transition">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-[#3771C8] hover:bg-[#2b5fb3] text-white text-sm font-semibold transition shadow-[0_2px_12px_rgba(55,113,200,0.22)]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        const el = document.getElementById(id);
        el.classList.remove('hidden');
        el.classList.add('flex');
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        el.classList.remove('flex');
        el.classList.add('hidden');
    }

    function openEditModal(id, name, categoryId, description, storageInstruction, price, stock, requiresPrescription, imageUrl) {
        document.getElementById('editForm').action = `/admin/products/${id}`;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_category').value = categoryId;
        document.getElementById('edit_description').value = description;
        document.getElementById('edit_storage_instruction').value = storageInstruction;
        document.getElementById('edit_price').value = price;
        document.getElementById('edit_stock').value = stock;
        document.getElementById('edit_resep').checked = requiresPrescription === 1;

        const preview = document.getElementById('editImagePreview');
        const wrapper = document.getElementById('editImagePreviewWrapper');
        if (imageUrl) {
            preview.src = imageUrl;
            wrapper.classList.remove('hidden');
        } else {
            wrapper.classList.add('hidden');
        }

        openModal('editModal');
    }
</script>

</body>
</html>