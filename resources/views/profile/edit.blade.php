<x-app-layout>
    <x-slot name="header">
        <h1 class="font-bold text-xl text-gray-800 dark:text-white">Profil Pengguna</h1>
        <div class="text-sm text-gray-500 dark:text-gray-400">
            Kelola informasi dan keamanan akunmu
        </div>
    </x-slot>

    <div class="space-y-6">

        <div class="p-8 bg-white dark:bg-[#161615] shadow-sm rounded-3xl border border-gray-100 dark:border-[#3E3E3A]">
            <div class="max-w-xl">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100 flex items-center gap-2">
                            <span>📷</span> {{ __('Foto Profil') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            {{ __("Perbarui Foto Profilmu.") }}
                        </p>
                    </header>

                    <form method="post" action="{{ route('profile.update.photo') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
                        @csrf
                        @method('patch')

                        {{-- Tampilkan foto saat ini --}}
                        <div class="flex items-center gap-4">
                            @if (auth()->user()->photo_profile)
                                <img src="{{ asset('storage/' . auth()->user()->photo_profile) }}" alt="Foto Profil"
                                    class="w-20 h-20 rounded-full object-cover border-2 border-orange-100 dark:border-orange-900/30">
                            @else
                                {{-- Tampilkan avatar default jika tidak ada foto --}}
                                <div class="w-20 h-20 rounded-full bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center text-orange-500">
                                    <span class="text-2xl font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- Upload Foto Baru --}}
                        <div>
                            <x-input-label for="photo_profile" :value="__('New Photo')" class="font-medium" />
                            <x-text-input id="photo_profile" name="photo_profile" type="file"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 dark:file:bg-[#2a2a28] dark:file:text-orange-400" />
                            <x-input-error class="mt-2" :messages="$errors->get('photo_profile')" />
                        </div>

                        <div class="flex items-center gap-4 pt-2">
                            <button type="submit" class="px-5 py-2.5 bg-gray-900 dark:bg-gray-100 text-white dark:text-gray-900 rounded-xl font-semibold hover:bg-gray-800 dark:hover:bg-gray-200 transition-colors">
                                {{ __('Simpan Perubahan') }}
                            </button>

                            @if (session('status') === 'photo-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                                    class="text-sm text-emerald-600 dark:text-emerald-400 font-medium bg-emerald-50 dark:bg-emerald-900/30 px-3 py-1 rounded-lg">{{ __('Saved.') }}</p>
                            @endif
                        </div>
                    </form>
                </section>
            </div>
        </div>

        <div class="p-8 bg-white dark:bg-[#161615] shadow-sm rounded-3xl border border-gray-100 dark:border-[#3E3E3A]">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-8 bg-white dark:bg-[#161615] shadow-sm rounded-3xl border border-gray-100 dark:border-[#3E3E3A]">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-8 bg-red-50/50 dark:bg-red-900/10 shadow-sm rounded-3xl border border-red-100 dark:border-red-900/30">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</x-app-layout>
