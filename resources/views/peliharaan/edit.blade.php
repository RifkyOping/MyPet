<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('peliharaan') }}" class="text-gray-400 hover:text-orange-500 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="font-bold text-xl text-gray-800 dark:text-white">Edit Peliharaan</h1>
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    Perbarui informasi tentang si <span class="font-bold text-orange-500">{{ $peliharaan->nama }}</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto py-4">
        <div class="bg-white dark:bg-[#161615] rounded-[2rem] border border-gray-100 dark:border-[#3E3E3A] shadow-sm overflow-hidden">

            <div class="p-8 border-b border-gray-100 dark:border-[#3E3E3A] bg-orange-50/50 dark:bg-orange-900/10 flex items-center gap-4">
                <div class="w-14 h-14 bg-amber-100 dark:bg-amber-900/30 text-amber-500 rounded-2xl flex items-center justify-center text-3xl">
                    ✏️
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Form Edit Anabul</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Ubah data yang perlu diperbarui di bawah ini.</p>
                </div>
            </div>

            <form action="{{ route('peliharaan.update', $peliharaan->id) }}" method="POST" class="p-8 space-y-6" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div>
                    <label for="nama" class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Peliharaan <span class="text-red-500">*</span></label>
                    <input type="text" id="nama" name="nama" required placeholder="Contoh: Mochi"
                        value="{{ old('nama', $peliharaan->nama) }}"
                        class="w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] text-gray-900 dark:text-gray-100 focus:border-orange-500 focus:ring-orange-500">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="jenis" class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis Hewan <span class="text-red-500">*</span></label>
                        <select id="jenis" name="jenis" required
                            class="w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] text-gray-900 dark:text-gray-100 focus:border-orange-500 focus:ring-orange-500">
                            <option value="" disabled>Pilih jenis...</option>
                            <option value="Kucing" {{ old('jenis', $peliharaan->jenis) == 'Kucing' ? 'selected' : '' }}>Kucing 🐈</option>
                            <option value="Anjing" {{ old('jenis', $peliharaan->jenis) == 'Anjing' ? 'selected' : '' }}>Anjing 🐕</option>
                            <option value="Burung" {{ old('jenis', $peliharaan->jenis) == 'Burung' ? 'selected' : '' }}>Burung 🦜</option>
                            <option value="Kelinci" {{ old('jenis', $peliharaan->jenis) == 'Kelinci' ? 'selected' : '' }}>Kelinci 🐇</option>
                            <option value="Lainnya" {{ old('jenis', $peliharaan->jenis) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label for="ras" class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Ras / Spesies</label>
                        <input type="text" id="ras" name="ras" placeholder="Contoh: Domestik, Golden"
                            value="{{ old('ras', $peliharaan->ras) }}"
                            class="w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] text-gray-900 dark:text-gray-100 focus:border-orange-500 focus:ring-orange-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="umur" class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Umur (Bulan/Tahun)</label>
                        <input type="text" id="umur" name="umur" placeholder="Contoh: 8 Bulan"
                            value="{{ old('umur', $peliharaan->umur) }}"
                            class="w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] text-gray-900 dark:text-gray-100 focus:border-orange-500 focus:ring-orange-500">
                    </div>

                    <div>
                        <label for="berat" class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Berat Badan (Kg)</label>
                        <input type="number" step="0.1" id="berat" name="berat" placeholder="Contoh: 4.5"
                            value="{{ old('berat', $peliharaan->berat) }}"
                            class="w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] text-gray-900 dark:text-gray-100 focus:border-orange-500 focus:ring-orange-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="panjang" class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Panjang (cm)</label>
                        <input type="number" step="0.1" id="panjang" name="panjang" placeholder="Contoh: 50"
                            value="{{ old('berat', $peliharaan->panjang) }}"
                            class="w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] text-gray-900 dark:text-gray-100 focus:border-orange-500 focus:ring-orange-500">
                    </div>

                    <div>
                        <label for="tinggi" class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Tinggi (cm)</label>
                        <input type="number" step="0.1" id="tinggi" name="tinggi" placeholder="Contoh: 30"
                            value="{{ old('berat', $peliharaan->tinggi) }}"
                            class="w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] text-gray-900 dark:text-gray-100 focus:border-orange-500 focus:ring-orange-500">
                    </div>
                </div>

                <div>
                    <label for="foto" class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Foto Anabul (Opsional)</label>
                    <input type="file" id="foto" name="foto" accept="image/*"
                        class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 dark:file:bg-[#2a2a28] dark:file:text-orange-400 cursor-pointer">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                </div>
                
                <div>
                    <label for="catatan" class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Catatan Khusus (Alergi/Karakter)</label>
                    <textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: Alergi ayam, sangat aktif di malam hari..."
                        class="w-full rounded-xl border-gray-300 dark:border-[#3E3E3A] dark:bg-[#0a0a0a] text-gray-900 dark:text-gray-100 focus:border-orange-500 focus:ring-orange-500 resize-none">{{ old('catatan', $peliharaan->catatan) }}</textarea>
                </div>


                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-[#3E3E3A]">
                    <a href="{{ route('peliharaan') }}" class="px-5 py-2.5 text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-[#2a2a28] hover:bg-gray-200 dark:hover:bg-gray-700 rounded-xl font-semibold transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-bold transition-colors shadow-sm focus:ring-4 focus:ring-amber-500/20">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
