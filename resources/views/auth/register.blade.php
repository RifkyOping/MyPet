<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-orange-50/50 dark:bg-[#0a0a0a] p-4 relative overflow-hidden py-10">

        <div class="absolute -top-24 -right-24 w-72 h-72 bg-orange-200/40 dark:bg-orange-900/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-amber-200/40 dark:bg-amber-900/20 rounded-full blur-3xl"></div>

        <div class="w-full max-w-md bg-white dark:bg-[#161615] rounded-[2rem] shadow-xl border border-gray-100 dark:border-[#3E3E3A] p-8 lg:p-10 relative z-10">

            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-orange-100 dark:bg-orange-900/30 rounded-2xl mb-4">
                    <span class="text-3xl">🐾</span> </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Buat Akun Baru</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Mulai catat perjalanan anabul kesayanganmu hari ini.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data"> class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="name" value="Nama Lengkap" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="name" class="block mt-1 w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] focus:border-orange-500 focus:ring-orange-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Masukkan nama kamu" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" value="Alamat Email" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="email" class="block mt-1 w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] focus:border-orange-500 focus:ring-orange-500" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="contoh@email.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Kata Sandi" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="password" class="block mt-1 w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] focus:border-orange-500 focus:ring-orange-500"
                                    type="password"
                                    name="password"
                                    required autocomplete="new-password" placeholder="Minimal 8 karakter" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] focus:border-orange-500 focus:ring-orange-500"
                                    type="password"
                                    name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="photo_profile" :value="__('Foto Profil (Opsional)')" />
                    <x-text-input id="photo_profile" class="block mt-1 w-full" type="file" name="photo_profile" />
                    <x-input-error :messages="$errors->get('photo_profile')" class="mt-2" />
                </div>


                <div class="pt-4">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center text-sm text-gray-600 dark:text-gray-400">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-orange-600 dark:text-orange-400 hover:text-orange-500 hover:underline transition-colors">
                    Masuk di sini
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>
