<x-app-layout>
    <div class="bg-[#F8FBFF] min-h-screen py-16">
        <div class="max-w-6xl mx-auto px-6">

            <div class="mb-10">
                <h1 class="text-3xl font-semibold text-slate-800">Pengaturan Akun</h1>
                <p class="text-slate-500 text-sm mt-1">
                    Kelola informasi akun, keamanan, dan pengaturan lainnya.
                </p>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">

                {{-- Left Side - Profile Info --}}
                <div class="lg:col-span-1">
                    @include('profile.partials.information-user')
                </div>

                {{-- Right Side - Settings --}}
                <div class="lg:col-span-2 space-y-8">
                    @include('profile.partials.setting-user')
                    @include('profile.partials.close-user-form')
                </div>

            </div>
        </div>
    </div>
</x-app-layout>