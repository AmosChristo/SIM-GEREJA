<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jemaat;
use App\Models\AnggotaKeluarga;
use Illuminate\Support\Facades\Auth;

class PendaftaranJemaatController extends Controller
{
    /**
     * Tampilkan form pendaftaran jemaat
     */
    public function create()
    {
        $user = Auth::user(); // Ambil data user jika sudah login
        return view('frontend.pendaftaran', compact('user'));
    }

    /**
     * Simpan data pendaftaran jemaat
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'anggota.*.nama_lengkap' => 'required|string|max:255',
            'anggota.*.jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'anggota.*.tempat_lahir' => 'required|string|max:255',
            'anggota.*.tanggal_lahir' => 'required|date',
            'anggota.*.status_menikah' => 'required|in:Belum Menikah,Menikah,Cerai',
            'anggota.*.status_baptis' => 'required|in:Sudah,Belum',
            'anggota.*.no_hp' => 'required|string|max:20',
        ]);

        $jumlahAnggota = count($request->anggota);

        // 1️⃣ Simpan data ke tabel jemaats
        $jemaat = Jemaat::create([
            'user_id' => Auth::id(), // Hubungkan dengan user login
            'nama_lengkap' => $request->nama_lengkap,
            'alamat' => $request->alamat,
            'anggota_keluarga' => $jumlahAnggota,
        ]);

        // 2️⃣ Simpan data anggota keluarga
        foreach ($request->anggota as $anggotaData) {
            AnggotaKeluarga::create([
                'jemaat_id' => $jemaat->id,
                'nama_lengkap' => $anggotaData['nama_lengkap'],
                'jenis_kelamin' => $anggotaData['jenis_kelamin'],
                'tempat_lahir' => $anggotaData['tempat_lahir'],
                'tanggal_lahir' => $anggotaData['tanggal_lahir'],
                'golongan_darah' => $anggotaData['golongan_darah'] ?? null,
                'status_menikah' => $anggotaData['status_menikah'],
                'status_baptis' => $anggotaData['status_baptis'],
                'no_hp' => $anggotaData['no_hp'],
            ]);
        }

        return redirect()->route('frontend.pendaftaran')
                         ->with('success', 'Pendaftaran jemaat berhasil!');
    }
}
