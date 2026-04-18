<x-app-layout>
    <x-slot name="header">
        <h1 class="font-bold text-xl text-gray-800 dark:text-white">Detail Peliharaan</h1>
        <div class="text-sm text-gray-500 dark:text-gray-400">
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </x-slot>

    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="mb-6 p-4 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 rounded-xl font-medium border border-emerald-200 dark:border-emerald-800/50 flex items-center justify-between shadow-sm">
            <span>🎉 {{ session('success') }}</span>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Daftar Lengkap Anabul</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Lihat dan kelola semua data peliharaanmu lebih detail.</p>
        </div>

        <a href="{{ route('peliharaan.create') }}" class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl font-bold transition-colors shadow-sm focus:ring-4 focus:ring-orange-500/20 shrink-0">
            <span>➕</span> Tambah Anabul
        </a>
    </div>

    @if($peliharaans->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 px-4 bg-white dark:bg-[#161615] rounded-[2rem] border border-gray-100 dark:border-[#3E3E3A] border-dashed text-center">
            <div class="text-6xl mb-4 grayscale opacity-70">😿</div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Belum ada Anabul</h3>
            <p class="text-gray-500 dark:text-gray-400 max-w-sm mb-6">Kamu belum menambahkan data hewan peliharaan. Ayo catat anabul kesayanganmu sekarang!</p>
        </div>
    @else
        <div class="bg-white dark:bg-[#161615] rounded-[2rem] border border-gray-100 dark:border-[#3E3E3A] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-50/50 dark:bg-[#0a0a0a] text-gray-500 dark:text-gray-400 text-sm uppercase tracking-wider border-b border-gray-100 dark:border-[#3E3E3A]">
                            <th class="px-6 py-5 font-semibold">Nama</th>
                            <th class="px-6 py-5 font-semibold whitespace-nowrap">Umur</th>
                            <th class="px-6 py-5 font-semibold whitespace-nowrap">Berat</th>
                            <th class="px-6 py-5 font-semibold whitespace-nowrap">Panjang</th>
                            <th class="px-6 py-5 font-semibold whitespace-nowrap">Tinggi</th>
                            <th class="px-6 py-5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-[#3E3E3A]">
                        @foreach($peliharaans as $hewan)
                            @php
                                $emoji = '🐾';
                                if($hewan->jenis == 'Kucing') $emoji = '🐈';
                                elseif($hewan->jenis == 'Anjing') $emoji = '🐕';
                                elseif($hewan->jenis == 'Burung') $emoji = '🦜';
                                elseif($hewan->jenis == 'Kelinci') $emoji = '🐇';
                            @endphp

                            <tr class="hover:bg-orange-50/30 dark:hover:bg-[#111111] transition-colors group">

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">

                                        @if($hewan->foto)
                                            <img src="{{ asset('storage/' . $hewan->foto) }}" alt="Foto {{ $hewan->nama }}" class="w-12 h-12 object-cover rounded-xl shadow-inner border border-gray-100 dark:border-[#3E3E3A] shrink-0">
                                        @else
                                            <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/30 text-orange-500 rounded-xl flex items-center justify-center text-2xl shadow-inner shrink-0">
                                                {{ $emoji }}
                                            </div>
                                        @endif

                                        <div>
                                            <div class="font-bold text-gray-900 dark:text-white text-base">{{ $hewan->nama }}</div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ $hewan->ras ?? $hewan->jenis }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300 font-medium">
                                    {{ $hewan->umur ?: '-' }}
                                </td>

                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300 font-medium">
                                    {{ $hewan->berat ? $hewan->berat . ' kg' : '-' }}
                                </td>

                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300 font-medium">
                                    {{ $hewan->panjang ? $hewan->panjang . ' cm' : '-' }}
                                </td>

                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300 font-medium">
                                    {{ $hewan->tinggi ? $hewan->tinggi . ' cm' : '-' }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-100 lg:opacity-30 group-hover:opacity-100 transition-opacity duration-200">

                                        <a href="{{ route('peliharaan.edit', $hewan->id) }}" class="p-2 text-amber-600 bg-amber-50 hover:bg-amber-100 dark:text-amber-400 dark:bg-amber-900/20 dark:hover:bg-amber-900/40 rounded-lg transition-colors" title="Edit Data">
                                            ✏️
                                        </a>

                                        <form action="{{ route('peliharaan.destroy', $hewan->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah kamu yakin ingin menghapus {{ $hewan->nama }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 dark:text-red-400 dark:bg-red-900/20 dark:hover:bg-red-900/40 rounded-lg transition-colors" title="Hapus Permanen">
                                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-app-layout>
