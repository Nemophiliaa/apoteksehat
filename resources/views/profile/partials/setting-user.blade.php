<section class="bg-white rounded-3xl shadow-sm p-8 border border-slate-200 space-y-10">

    {{-- PROFILE UPDATE --}}
    <div>
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-slate-800">
                Informasi Profil
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Perbarui nama dan email akun Anda.
            </p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
            @csrf
            @method('patch')

            <div>
                <label class="text-sm font-medium text-slate-700">Nama</label>
                <input 
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    class="mt-2 w-full rounded-xl border border-slate-300 focus:border-[#3771C8] focus:ring-[#3771C8]"
                >
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700">Email</label>
                <input 
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    class="mt-2 w-full rounded-xl border border-slate-300 focus:border-[#3771C8] focus:ring-[#3771C8]"
                >
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button class="bg-[#3771C8] hover:bg-[#2563EB] text-white px-6 py-2 rounded-xl transition">
                Simpan Perubahan
            </button>
        </form>
    </div>

    <div class="border-t border-slate-200 pt-10"></div>

    {{-- PASSWORD UPDATE --}}
    <div>
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-slate-800">
                Ubah Password
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Gunakan password yang kuat untuk keamanan akun.
            </p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
            @csrf
            @method('put')

            <div>
                <label class="text-sm font-medium text-slate-700">Password Lama</label>
                <input 
                    type="password"
                    name="current_password"
                    class="mt-2 w-full rounded-xl border border-slate-300 focus:border-[#3771C8] focus:ring-[#3771C8]"
                >
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700">Password Baru</label>
                <input 
                    type="password"
                    name="password"
                    class="mt-2 w-full rounded-xl border border-slate-300 focus:border-[#3771C8] focus:ring-[#3771C8]"
                >
            </div>

            <div>
                <label class="text-sm font-medium text-slate-700">Konfirmasi Password</label>
                <input 
                    type="password"
                    name="password_confirmation"
                    class="mt-2 w-full rounded-xl border border-slate-300 focus:border-[#3771C8] focus:ring-[#3771C8]"
                >
            </div>

            <button class="bg-[#3771C8] hover:bg-[#2563EB] text-white px-6 py-2 rounded-xl transition">
                Update Password
            </button>
        </form>
    </div>

</section>