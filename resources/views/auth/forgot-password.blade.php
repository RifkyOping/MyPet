<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-orange-50/50 dark:bg-[#0a0a0a] p-4 relative overflow-hidden py-10">

        <div class="absolute -top-24 -left-24 w-64 h-64 bg-orange-200/40 dark:bg-orange-900/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-amber-200/40 dark:bg-amber-900/20 rounded-full blur-3xl"></div>

        <div class="w-full max-w-md bg-white dark:bg-[#161615] rounded-[2rem] shadow-xl border border-gray-100 dark:border-[#3E3E3A] p-8 lg:p-10 relative z-10">

            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-orange-100 dark:bg-orange-900/30 rounded-2xl mb-4 shadow-inner">
                    <span class="text-3xl">💌</span>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Lupa Kata Sandi?</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">
                    Tenang saja. Masukkan alamat emailmu di bawah ini dan kami akan mengirimkan tautan untuk mengatur ulang kata sandimu.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-6 p-4 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 rounded-xl font-medium border border-emerald-200 dark:border-emerald-800/50 text-sm text-center">
                    ✅ {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="email" value="Alamat Email" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        placeholder="contoh@email.com"
                        class="block mt-1 w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] focus:border-orange-500 focus:ring-orange-500 transition-colors" />

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
                        Kirim Tautan Reset
                    </button>
                </div>

                <div class="text-center mt-6">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-orange-500 dark:hover:text-orange-400 transition-colors">
                        &larr; Kembali ke halaman Login
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-guest-layout>
