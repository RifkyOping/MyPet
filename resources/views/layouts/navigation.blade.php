<aside
    class="w-64 bg-white dark:bg-[#161615] border-r border-gray-100 dark:border-[#3E3E3A] flex flex-col shadow-sm z-20 hidden md:flex">
    <div class="h-16 flex items-center px-6 border-b border-gray-100 dark:border-[#3E3E3A]">
        <span class="text-orange-500 text-2xl mr-3">🐾</span>
        <span class="font-bold text-xl text-gray-900 dark:text-white tracking-wide">MyPet</span>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('dashboard') ? 'bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-orange-50 dark:hover:bg-[#2a2a28] hover:text-orange-600 dark:hover:text-orange-400 font-medium' }}">
            <span class="text-lg">🏠</span>
            Dashboard
        </a>

        <a href="{{ route('peliharaan') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('peliharaan') ? 'bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-orange-50 dark:hover:bg-[#2a2a28] hover:text-orange-600 dark:hover:text-orange-400 font-medium' }}">
            <span class="text-lg">🐶</span>
            Peliharaan
        </a>

        <a href="{{ route('peliharaan.show') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('peliharaan.show') ? 'bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 font-semibold' : 'text-gray-500 dark:text-gray-400 hover:bg-orange-50 dark:hover:bg-[#2a2a28] hover:text-orange-600 dark:hover:text-orange-400 font-medium' }}">
            <span class="text-lg">📖</span>
            Detail Peliharaan
        </a>
    </nav>

    {{-- <div class="p-4 border-t border-gray-100 dark:border-[#3E3E3A]">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2 mb-3 rounded-xl hover:bg-orange-50 dark:hover:bg-[#2a2a28] transition-colors cursor-pointer group">
            <div class="w-9 h-9 rounded-full bg-orange-200 dark:bg-orange-900/50 flex items-center justify-center text-orange-700 dark:text-orange-300 font-bold text-sm group-hover:scale-105 transition-transform">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="text-sm font-medium truncate group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors">
                {{ Auth::user()->name }}
            </div>

        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors font-medium">
                Keluar
            </button>
        </form>
    </div> --}}
    <div class="p-4 border-t border-gray-100 dark:border-[#3E3E3A]">

        <a href="{{ route('profile.edit') }}"
            class="flex items-center gap-3 px-3 py-2 mb-3 rounded-xl hover:bg-orange-50 dark:hover:bg-[#2a2a28] transition-colors cursor-pointer group">

            <div class="shrink-0 relative">
                @if (auth()->user()->photo_profile)
                    <img src="{{ asset('storage/' . auth()->user()->photo_profile) }}" alt="Foto Profil"
                        class="w-10 h-10 rounded-full object-cover border-2 border-transparent group-hover:border-orange-300 transition-colors">
                @else
                    <div
                        class="w-10 h-10 rounded-full bg-orange-200 dark:bg-orange-900/50 flex items-center justify-center text-orange-700 dark:text-orange-300 font-bold text-sm group-hover:scale-105 transition-transform">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                @endif
            </div>

            <div class="flex-1 min-w-0">
                <p
                    class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate group-hover:text-orange-600 dark:group-hover:text-orange-400 transition-colors">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                    {{ auth()->user()->email }}
                </p>
            </div>

        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors font-medium">
                Keluar
            </button>
        </form>

    </div>
</aside>
