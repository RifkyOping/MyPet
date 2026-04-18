<x-app-layout>
    <x-slot name="header">
        <h1 class="font-bold text-xl text-gray-800 dark:text-white">Daftar Peliharaan</h1>
        <div class="text-sm text-gray-500 dark:text-gray-400">
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </x-slot>

    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="mb-6 p-4 bg-emerald-100 dark:bg-emerald-900/30 text-red-700 dark:text-red-400 rounded-xl font-medium border border-emerald-200 dark:border-emerald-800/50 flex items-center justify-between">
    <span>🎉 {{ session('success') }}</span>
</div>
    @endif

    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Anabul Kesayanganmu</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola data peliharaan anda disini.</p>
        </div>

        <a href="{{ route('peliharaan.create') }}" class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl font-bold transition-colors shadow-sm focus:ring-4 focus:ring-orange-500/20">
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
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($peliharaans as $hewan)

                @php
                    $emoji = '🐾';
                    if($hewan->jenis == 'Kucing') $emoji = '🐈';
                    elseif($hewan->jenis == 'Anjing') $emoji = '🐕';
                    elseif($hewan->jenis == 'Burung') $emoji = '🦜';
                    elseif($hewan->jenis == 'Kelinci') $emoji = '🐇';
                @endphp

                <div class="bg-white dark:bg-[#161615] rounded-[2rem] border border-gray-100 dark:border-[#3E3E3A] shadow-sm hover:shadow-lg transition-shadow overflow-hidden flex flex-col">
                    <div class="p-6 pb-0 flex items-start justify-between">
                        <div class="flex items-center gap-4">

                            @if($hewan->foto)
                                <img src="{{ asset('storage/' . $hewan->foto) }}" alt="Foto {{ $hewan->nama }}" class="w-16 h-16 object-cover rounded-2xl shadow-sm border border-gray-100 dark:border-[#3E3E3A]">
                            @else
                                <div class="w-16 h-16 bg-orange-100 dark:bg-orange-900/30 text-orange-500 rounded-2xl flex items-center justify-center text-3xl shadow-inner">
                                    {{ $emoji }}
                                </div>
                            @endif

                            <div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $hewan->nama }}</h3>
                                <span class="inline-block px-2.5 py-0.5 mt-1 bg-gray-100 dark:bg-[#2a2a28] text-gray-600 dark:text-gray-300 text-xs font-semibold rounded-full">
                                    {{ $hewan->ras ?? $hewan->jenis }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 py-4 flex-1">
                        <div class="flex gap-4 text-sm text-gray-600 dark:text-gray-400">
                            <div><strong class="text-gray-900 dark:text-gray-200">Umur:</strong> {{ $hewan->umur ? $hewan->umur : '-' }}</div>
                            <div><strong class="text-gray-900 dark:text-gray-200">Berat:</strong> {{ $hewan->berat ? $hewan->berat . ' kg' : '-' }}</div>
                        </div>

                        @if($hewan->catatan)
                            <div class="mt-3 text-xs bg-orange-50 dark:bg-orange-900/10 text-orange-700 dark:text-orange-300 p-3 rounded-xl border border-orange-100 dark:border-orange-900/20">
                                <strong>Catatan:</strong> {{ Str::limit($hewan->catatan, 50) }}
                            </div>
                        @endif
                    </div>

                    <div class="p-4 border-t border-gray-100 dark:border-[#3E3E3A] bg-gray-50/50 dark:bg-[#111111]/50 flex gap-2 justify-between">
                        <a href="{{ route('peliharaan.edit', $hewan->id) }}" class="flex-1 text-center px-4 py-2 bg-amber-100 dark:bg-amber-900/20 text-amber-700 dark:text-amber-400 hover:bg-amber-200 dark:hover:bg-amber-900/40 rounded-lg text-sm font-semibold transition-colors">
                            Edit
                        </a>

                        <form action="{{ route('peliharaan.destroy', $hewan->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Apakah kamu yakin ingin menghapus {{ $hewan->nama }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-4 py-2 bg-red-100 dark:bg-red-900/20 text-red-700 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-900/40 rounded-lg text-sm font-semibold transition-colors">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
