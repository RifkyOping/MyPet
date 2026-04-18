<section class="space-y-6">
    <header>
        <div class="flex items-center gap-3 mb-2">
            <span class="text-2xl">⚠️</span>
            <h2 class="text-xl font-bold text-red-600 dark:text-red-500">
                Hapus Akun
            </h2>
        </div>
        <p class="mt-1 text-sm text-red-600/80 dark:text-red-400/80">
            Setelah akun dihapus, semua data dan sumber daya akan dihapus secara permanen. Harap unduh data yang ingin kamu simpan sebelum melanjutkan.
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="px-5 py-2.5 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700 transition-colors"
    >
        Hapus Akun Permanen
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-white dark:bg-[#161615]">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                Apakah kamu yakin ingin menghapus akun?
            </h2>

            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Tindakan ini tidak bisa dibatalkan. Masukkan kata sandimu untuk mengonfirmasi penghapusan akun.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Kata Sandi" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4 rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] focus:border-red-500 focus:ring-red-500"
                    placeholder="Masukkan kata sandi..."
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="px-5 py-2.5 bg-gray-100 dark:bg-[#2a2a28] text-gray-700 dark:text-gray-300 rounded-xl font-semibold hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                    Batal
                </button>

                <button type="submit" class="px-5 py-2.5 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700 transition-colors">
                    Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
