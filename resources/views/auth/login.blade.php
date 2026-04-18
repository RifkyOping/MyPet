<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-orange-50/50 dark:bg-[#0a0a0a] p-4 relative overflow-hidden">

        <div class="absolute -top-24 -left-24 w-64 h-64 bg-orange-200/40 dark:bg-orange-900/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-amber-200/40 dark:bg-amber-900/20 rounded-full blur-3xl"></div>

        <div class="w-full max-w-md bg-white dark:bg-[#161615] rounded-[2rem] shadow-xl border border-gray-100 dark:border-[#3E3E3A] p-8 lg:p-10 relative z-10">

            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-orange-100 dark:bg-orange-900/30 rounded-2xl mb-4">
                    <span class="text-3xl">🐾</span>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Selamat Datang!</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Masuk ke MyPet untuk melihat catatan anabul kesayanganmu.</p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="email" value="Alamat Email" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="email" class="block mt-1 w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] focus:border-orange-500 focus:ring-orange-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="contoh@email.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Kata Sandi" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="password" class="block mt-1 w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] focus:border-orange-500 focus:ring-orange-500"
                                    type="password"
                                    name="password"
                                    required autocomplete="current-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between mt-4">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-500 shadow-sm focus:ring-orange-500 dark:focus:ring-orange-600 dark:focus:ring-offset-gray-800 dark:bg-[#0a0a0a] dark:border-[#3E3E3A]" name="remember">
                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Ingat Saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-medium text-orange-600 dark:text-orange-400 hover:text-orange-500 hover:underline focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                            Lupa Kata Sandi?
                        </a>
                    @endif
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
                        Masuk ke MyPet
                    </button>
                </div>
            </form>

            @if (Route::has('register'))
                <div class="mt-8 text-center text-sm text-gray-600 dark:text-gray-400">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-orange-600 dark:text-orange-400 hover:text-orange-500 hover:underline">
                        Daftar sekarang
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-guest-layout>
