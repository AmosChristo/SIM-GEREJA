<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jemaat; 
use App\Models\AnggotaKeluarga;
use Illuminate\Support\Facades\Auth;
use App\Models\Home;

class FrontendController extends Controller
{
    public function home()
    {
        $home = Home::first(); // ambil data dari tabel homes
        return view('frontend.home'); // compact('home'); 
    }

    public function warta()
    {
        // misal ambil dari DB: $warta = Warta::latest()->get();
        $warta = []; // sementara dummy kosong
        return view('frontend.warta', compact('warta'));
    }

    public function event()
    {
        // misal ambil dari DB: $events = Event::all();
        $events = [];
        return view('frontend.event', compact('events'));
    }

    public function pendaftaranJemaat()
    {
        return view('frontend.pendaftaran');
    }

    public function pendaftaranJemaatStore(Request $request)
    {
        $request->validate([
            'jumlah_keluarga' => 'required|integer|min:1',
            'anggota.*.nama_lengkap' => 'required|string|max:255',
            'anggota.*.jenis_kelamin' => 'required|string',
            'anggota.*.tempat_lahir' => 'required|string|max:255',
            'anggota.*.tanggal_lahir' => 'required|date',
            'alamat' => 'required|string|max:255',
            'anggota.*.golongan_darah' => 'nullable|string|max:3',
            'anggota.*.status_menikah' => 'required|string',
            'anggota.*.status_baptis' => 'required|string',
            'anggota.*.nomor_hp' => 'required|string|max:20',
        ]);

        $user = Auth::user();

        foreach ($request->anggota as $data) {
            AnggotaKeluarga::create([
                'jemaat_id' => $user->id,
                'nama_lengkap' => $data['nama_lengkap'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'tempat_lahir' => $data['tempat_lahir'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'alamat' => $request->alamat,
                'golongan_darah' => $data['golongan_darah'] ?? null,
                'status_menikah' => $data['status_menikah'],
                'status_baptis' => $data['status_baptis'],
                'nomor_hp' => $data['nomor_hp'],
            ]);
        }

        return redirect()->route('frontend.home')->with('success', 'Pendaftaran anggota keluarga berhasil!');
    }
}
