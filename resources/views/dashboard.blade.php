<x-app-layout>
    <x-slot name="header">
        <h1 class="font-bold text-xl text-gray-800 dark:text-white">Dashboard</h1>
        <div class="text-sm text-gray-500 dark:text-gray-400">
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </x-slot>

    <div
        class="bg-gradient-to-r from-orange-400 to-amber-500 rounded-[2rem] p-8 text-white shadow-lg mb-8 relative overflow-hidden">
        <div class="absolute -top-20 -right-20 w-64 h-64 bg-white/10 rounded-full blur-2xl"></div>
        <div class="absolute -bottom-20 right-10 w-40 h-40 bg-white/10 rounded-full blur-xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-extrabold mb-2">Halo, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-orange-50 text-lg max-w-lg">
                    Selamat datang di MyPet. Sudahkah kamu memberi makan dan memeluk anabulmu hari ini?
                </p>
            </div>
            <div
                class="hidden md:block text-7xl drop-shadow-lg transform hover:scale-110 transition-transform cursor-default">
                🐕🐈
            </div>
        </div>
    </div>

    <div class="flex justify-center mb-10">
        <div
            class="w-full max-w-sm bg-white dark:bg-[#161615] p-8 rounded-[2rem] border border-gray-100 dark:border-[#3E3E3A] shadow-sm flex flex-col items-center text-center gap-5 hover:shadow-lg transition-shadow group">

            <div
                class="w-20 h-20 bg-orange-100 dark:bg-orange-900/30 text-orange-500 rounded-2xl flex items-center justify-center text-4xl shadow-inner group-hover:scale-110 transition-transform duration-300">
                🐾
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mb-1 uppercase tracking-wider">Total
                    Peliharaan</p>
                <p class="text-5xl font-extrabold text-gray-900 dark:text-white">
                    {{ $totalPeliharaan }} <span
                        class="text-xl font-medium text-gray-500 dark:text-gray-400">Anabul</span>
                </p>
            </div>

        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div
            class="bg-gradient-to-br from-amber-50 to-orange-100 dark:from-[#1e1a16] dark:to-[#2a2218] p-8 rounded-[2rem] border border-orange-200/50 dark:border-orange-900/30 shadow-sm relative overflow-hidden flex flex-col justify-center min-h-[250px]">
            <div
                class="absolute -right-4 -top-8 text-[10rem] opacity-10 dark:opacity-20 text-orange-500 font-serif leading-none select-none">
                "</div>

            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-4">
                    <span
                        class="px-3 py-1 bg-white/60 dark:bg-black/20 text-orange-700 dark:text-orange-400 text-xs font-bold uppercase tracking-wider rounded-full backdrop-blur-sm">
                        Motivasi Hari Ini
                    </span>
                </div>
                <blockquote
                    class="text-xl md:text-2xl font-medium text-gray-800 dark:text-gray-200 leading-relaxed mb-4">
                    "Waktu yang dihabiskan bersama kucing atau anjing tidak akan pernah menjadi waktu yang sia-sia."
                </blockquote>
                <p class="text-orange-600 dark:text-orange-500 font-bold">— Sigmund Freud</p>
            </div>
        </div>

        <div
            class="bg-white dark:bg-[#161615] p-8 rounded-[2rem] border border-gray-100 dark:border-[#3E3E3A] shadow-sm">
            <div class="flex items-center gap-3 mb-6">
                <div
                    class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-xl shadow-inner">
                    💡
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Tips Perawatan Cepat</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Rahasia anabul sehat & bahagia</p>
                </div>
            </div>

            <ul class="space-y-4">
                <li class="flex items-start gap-3">
                    <span class="text-orange-500 mt-0.5 text-lg shrink-0">💧</span>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                        <strong class="text-gray-900 dark:text-gray-200">Hidrasi adalah kunci.</strong> Pastikan mangkuk
                        air minum mereka selalu terisi penuh, bersih, dan diganti setiap hari.
                    </p>
                </li>
                <li class="flex items-start gap-3">
                    <span class="text-orange-500 mt-0.5 text-lg shrink-0">🦴</span>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                        <strong class="text-gray-900 dark:text-gray-200">Grooming rutin.</strong> Sikat bulu mereka
                        secara teratur untuk mengurangi kerontokan berlebih.
                    </p>
                </li>
                <li class="flex items-start gap-3">
                    <span class="text-orange-500 mt-0.5 text-lg shrink-0">💖</span>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                        <strong class="text-gray-900 dark:text-gray-200">Beri pujian.</strong> Jangan pelit memberikan
                        *treats* atau pujian saat mereka berperilaku baik.
                    </p>
                </li>
            </ul>
        </div>

    </div>
</x-app-layout>
