<section class="bg-white rounded-3xl shadow-sm p-8 border border-slate-200">    
    <div class="flex flex-col justify-center">

        <div class="bg-[#E3EDFB] w-fit p-3.5 rounded-3xl mb-5">
            <img 
                src="{{ asset('assets/icon/profile-icon-white.svg') }}" 
                alt="{{ Auth::user()->name }}" 
                class="w-12"
            >
        </div>

        <h2 class="text-xl font-semibold text-slate-800">
            {{ Auth::user()->name }}
        </h2>

        <p class="text-slate-500 text-sm">
            {{ Auth::user()->email }}
        </p>

        <div class="mt-6 w-full">
            <div class="bg-blue-50 text-blue-700 text-xs py-2 px-3 rounded-xl">
                Akun aktif dan terverifikasi
            </div>
        </div>

    </div>

</section>