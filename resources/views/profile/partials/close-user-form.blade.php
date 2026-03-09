<section class="bg-white rounded-3xl shadow-sm p-8 border border-red-200">

    <div class="mb-6">
        <h2 class="text-xl font-semibold text-red-600">
            Zona Berbahaya
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Setelah akun Anda dihapus, semua data dan sumber daya yang terkait akan terhapus secara permanen dan tidak dapat dipulihkan. 
            Silakan masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda benar-benar ingin menghapus akun ini. 
            Jika Anda hanya ingin keluar tanpa menghapus akun, gunakan tombol <strong>Log Out</strong> untuk keluar dari sesi Anda dengan aman.
        </p>
    </div>

    <div class="flex flex-col sm:flex-row gap-4">

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-red-500 flex items-center justify-center gap-2 px-5 py-2.5 border border-red-500 rounded-xl hover:bg-red-50 hover:gap-3 transition-all duration-200">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span class="font-medium text-sm">Log Out</span>
            </button>
        </form>

        {{-- Delete Account --}}
        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <x-danger-button
                onclick="return confirm('Yakin ingin menghapus akun?')"
                class="rounded-xl bg-red-500 hover:bg-red-600 text-white transition">
                Hapus Akun
            </x-danger-button>
        </form>
    </div>
</section>