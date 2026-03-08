<x-guest-layout>
    <div class="flex flex-col lg:flex-row min-h-screen w-full bg-white relative">

        <a href="/" class="absolute top-5 right-5 z-50 flex items-center gap-2 px-4 py-2 bg-white/80 backdrop-blur-sm border border-gray-200 rounded-full text-sm font-medium text-gray-600 hover:text-[#008F5D] hover:border-[#008F5D] transition-all shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Beranda
        </a>

        <div class="hidden lg:flex lg:w-1/2 p-12 flex-col justify-center text-white relative overflow-hidden" style="background-color: #008F5D;">
            <div class="relative z-10">
                <h1 class="text-6xl font-black mb-4 tracking-tight">CleanSchool</h1>
                <p class="text-emerald-50 text-xl max-w-md leading-relaxed opacity-90">
                    Membangun budaya bersih dan sehat di lingkungan sekolah dengan manajemen digital yang cerdas.
                </p>
            </div>

            <div class="absolute -top-10 -right-10 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-20 -left-10 w-80 h-80 bg-black/10 rounded-full blur-2xl"></div>
        </div>

        <div class="flex-1 flex items-center justify-center p-6 sm:p-12 lg:p-20 bg-gray-50/50">
            <div class="w-full max-w-md bg-white p-8 lg:bg-transparent lg:p-0 rounded-2xl shadow-xl lg:shadow-none">

                <div class="lg:hidden flex flex-col items-center mb-8">
                    <h2 class="text-4xl font-bold text-[#008F5D] mt-2">CleanSchool</h2>
                </div>

                <div class="mb-8 text-center lg:text-left">
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Login Admin</h2>
                    <p class="mt-2 text-sm text-gray-500 font-medium">Silakan masuk untuk mengelola dashboard.</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" :value="old('email')" required autofocus
                               class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-[#008F5D] focus:ring-4 focus:ring-[#008F5D]/10 transition-all"
                               placeholder="admin@cleanschool.id">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label class="block text-sm font-bold text-gray-700">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#008F5D] hover:underline">Lupa password?</a>
                            @endif
                        </div>
                        <input type="password" name="password" required
                               class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-[#008F5D] focus:ring-4 focus:ring-[#008F5D]/10 transition-all"
                               placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#008F5D] focus:ring-[#008F5D]">
                        <label for="remember_me" class="ml-2 text-sm text-gray-600 font-medium cursor-pointer">Ingat saya untuk sesi berikutnya</label>
                    </div>

                    <button type="submit"
                            class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white transition-all transform hover:scale-[1.01] active:scale-[0.98]"
                            style="background-color: #008F5D;">
                        MASUK KE DASHBOARD
                    </button>
                </form>

                <p class="mt-8 text-center text-xs text-gray-400 lg:hidden">
                    &copy; {{ date('Y') }} CleanSchool - Diandra Fauzi Ramadhani
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
