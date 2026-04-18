<?php

namespace App\Http\Controllers;

use App\Models\Peliharaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PeliharaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil data peliharaan HANYA milik user yang sedang login
        $peliharaans = Peliharaan::where('user_id', Auth::id())->latest()->get();

        return view('peliharaan.peliharaan', compact('peliharaans'));
        // Catatan: Pastikan nama file view-nya sesuai (misal: peliharaan.blade.php)
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peliharaan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        {
        $validatedData = $request->validate([
            'nama'    => 'required|string|max:255',
            'jenis'   => 'required|string',
            'ras'     => 'nullable|string|max:255',
            'umur'    => 'nullable|string|max:50',
            'berat'   => 'nullable|numeric|min:0', // Pastikan angka dan tidak minus
            'catatan' => 'nullable|string',
            'panjang' => 'nullable|numeric|min:0',
            'tinggi'  => 'nullable|numeric|min:0',
            'foto'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Simpan foto ke folder public/storage/foto-peliharaan
            $validatedData['foto'] = $request->file('foto')->store('foto-peliharaan', 'public');
        }

        $validatedData['user_id'] = Auth::id();
        Peliharaan::create($validatedData);

        return redirect()->route('peliharaan')
                         ->with('success', 'Hore! Anabul baru berhasil ditambahkan ke dalam daftar 🐾');
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(Peliharaan $peliharaan)
    {
        $peliharaans = Peliharaan::where('user_id', Auth::id())->latest()->get();

        return view('peliharaan.detail', compact('peliharaans'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peliharaan $peliharaan)
    {
        if ($peliharaan->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        return view('peliharaan.edit', compact('peliharaan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Peliharaan $peliharaan)
    {
        if ($peliharaan->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        $validatedData = $request->validate([
            'nama'    => 'required|string|max:255',
            'jenis'   => 'required|string',
            'ras'     => 'nullable|string|max:255',
            'umur'    => 'nullable|string|max:50',
            'berat'   => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string',
            'panjang' => 'nullable|numeric|min:0',
            'tinggi'  => 'nullable|numeric|min:0',
            'foto'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($peliharaan->foto) {
                Storage::disk('public')->delete($peliharaan->foto);
            }
            // Simpan foto baru
            $validatedData['foto'] = $request->file('foto')->store('foto-peliharaan', 'public');
        }

        $peliharaan->update($validatedData);

        return redirect()->route('peliharaan')
                         ->with('success', 'Data anabul ' . $peliharaan->nama . ' berhasil diperbarui! 🐾');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peliharaan $peliharaan)
    {
        // Keamanan: Pastikan user hanya bisa menghapus peliharaannya sendiri
        if ($peliharaan->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Ini bukan anabulmu!');
        }

        // Simpan nama hewan sebelum dihapus untuk ditampilkan di pesan sukses
        $namaAnabul = $peliharaan->nama;

        // Hapus data dari database
        $peliharaan->delete();

        // Kembalikan ke halaman daftar peliharaan dengan pesan sukses
        return redirect()->route('peliharaan')
                         ->with('success', 'Selamat tinggal ' . $namaAnabul . '! Data berhasil dihapus. 👋');
    }
}
