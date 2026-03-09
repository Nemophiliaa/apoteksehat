<x-guest-layout>
    <header class="text-center mb-7.5 space-y-3.5">
        <h1 class="font-semibold text-xl">
            Selamat Datang di
            <span class="text-[#01B3F8]">Apoteksehat</span>
        </h1>
        <p class="text-slate-500 text-sm">Daftar Menggunakan Email Atau Nomor Handphoen Untuk Dapat Mengaskses Semua Fitur Di Apoteksehat</p>
    </header>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            {{-- <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a> --}}

            <x-primary-button>
                {{ __('Daftar') }}
            </x-primary-button>
        </div> 

        <div class="my-5">
            <p class="text-center text-slate-500">atau</p>
        </div>

        {{-- Google Button --}}
        <div class="flex items-center">   
            <a href="{{ route('auth.google') }}" type="button" class="bg-white w-full flex item-center justify-center px-5.5 py-2.5 gap-2.5 border border-slate-500/15 rounded-lg transition-all duration-200 hover:scale-[1.05]"> 
                <img src="{{ asset('assets/icon/google-icon.svg') }}" class="w-5" alt=""> 
                Daftar Dengan Google
            </a>
        </div>

        {{-- Register Link --}}
        <div class="my-5 py-1.5 text-center">
            <p class="text-sm font-light text-slate-500">
                Sudah Punya Akun? <a href="{{ route('login')}}" class="font-medium text-slate-950 ring-2 ring-transparent transition-all duration-200 focus:ring-indigo-500">Daftar disini</a>
            </p>
        </div>
    </form>
</x-guest-layout>
