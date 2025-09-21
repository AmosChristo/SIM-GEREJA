<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jemaat;
use App\Models\AnggotaKeluarga;

class JemaatController extends Controller
{
    /**
     * Menampilkan daftar jemaat
     */
    public function index()
    {
        $jemaats = Jemaat::all();
        return view('jemaat.index', compact('jemaats'));
    }

    /**
     * Menampilkan form tambah jemaat
     */
    public function create()
    {
        return view('jemaat.create');
    }

    /**
     * Menyimpan data jemaat baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'alamat' => 'required|string',
            'anggota_keluarga' => 'required|array|min:1',
            'anggota_keluarga.*.nama_lengkap' => 'required|string',
            'anggota_keluarga.*.jenis_kelamin' => 'required|string',
            'anggota_keluarga.*.tanggal_lahir' => 'required|date',
        ]);

        Jemaat::create([
            'alamat' => $request->alamat,
            'anggota_keluarga' => $request->anggota_keluarga, // Laravel akan otomatis convert array -> JSON
        ]);

        return redirect()->route('jemaat.index')->with('success', 'Data jemaat berhasil disimpan!');
    }

    /**
     * Menampilkan detail jemaat
     */
    public function show(Jemaat $jemaat)
    {
        return view('jemaat.show', compact('jemaat'));
    }

    /**
     * Menampilkan form edit jemaat
     */
    public function edit(Jemaat $jemaat)
    {
        return view('jemaat.edit', compact('jemaat'));
    }

    /**
     * Update data jemaat
     */
    public function update(Request $request, Jemaat $jemaat)
    {
        $request->validate([
            'alamat' => 'required|string',
            'anggota_keluarga' => 'required|array|min:1',
            'anggota_keluarga.*.nama_lengkap' => 'required|string',
            'anggota_keluarga.*.jenis_kelamin' => 'required|string',
            'anggota_keluarga.*.tanggal_lahir' => 'required|date',
        ]);

        $jemaat->update([
            'alamat' => $request->alamat,
            'anggota_keluarga' => $request->anggota_keluarga,
        ]);

        return redirect()->route('jemaat.index')->with('success', 'Data jemaat berhasil diperbarui!');
    }

    /**
     * Hapus data jemaat
     */
    public function destroy(Jemaat $jemaat)
    {
        $jemaat->delete();
        return redirect()->route('jemaat.index')->with('success', 'Data jemaat berhasil dihapus!');
    }

    //supaya bisa mencari nama anggota keluarga
    public function search(Request $request)
{
    $search = $request->get('q', '');

    $results = AnggotaKeluarga::where('nama_lengkap', 'like', "%{$search}%")
        ->limit(10)
        ->get(['id', 'nama_lengkap']);

    $formatted = $results->map(function ($anggota) {
        return [
            'id' => $anggota->id,
            'text' => $anggota->nama_lengkap,
        ];
    });

    return response()->json($formatted);
}

}
