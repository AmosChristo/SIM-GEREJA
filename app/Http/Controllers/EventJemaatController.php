<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\AnggotaKeluarga;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;


class EventJemaatController extends Controller
{
    // Halaman form pendaftaran berdasarkan event
    public function daftar(Event $event)
{
    $jemaat = Auth::user()->jemaat ?? null;
    $anggotaKeluarga = $jemaat ? $jemaat->anggotaKeluarga : collect();

    // ambil data pendaftaran anggota keluarga user di event ini
    $registrations = $event->registrations()
        ->whereIn('anggota_keluarga_id', $anggotaKeluarga->pluck('id'))
        ->get();

    return view('events.daftar', compact('event', 'jemaat', 'anggotaKeluarga', 'registrations'));
}

    // Proses simpan pendaftaran
    public function store(Request $request, $eventId)
    {
        $request->validate([
            'anggota_keluarga_id' => 'required|exists:anggota_keluargas,id',
        ]);

        $event = Event::findOrFail($eventId);

        // generate kode pendaftaran unik
        $kode = strtoupper(Str::random(8));

        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'anggota_keluarga_id' => $request->anggota_keluarga_id,
            'kode_pendaftaran' => $kode,
        ]);

        return redirect()->route('event.jemaat.daftar', $event->id)
                         ->with('success', 'Pendaftaran berhasil. Kode Anda: ' . $kode);
    }


    //untuk melakukan hapus pendaftaran
    public function destroy($eventId, $id)
{
    $registration = EventRegistration::where('event_id', $eventId)
        ->where('id', $id)
        ->firstOrFail();

    $registration->delete();

    return back()->with('success', 'Peserta berhasil dihapus.');
}

public function storeDaftar(Request $request, $eventId)
{
    $request->validate([
        'anggota_keluarga_id' => 'required|exists:anggota_keluargas,id',
    ]);

    $event = Event::findOrFail($eventId);
    $jemaat = Auth::user()->jemaat;

    // Cek apakah sudah terdaftar
    $sudahAda = EventRegistration::where('event_id', $event->id)
        ->where('anggota_keluarga_id', $request->anggota_keluarga_id)
        ->exists();

    if ($sudahAda) {
        return redirect()->route('event.jemaat.daftar', $event->id)
            ->with('success', 'Anggota keluarga ini sudah terdaftar di event ini.');
    }

    // Generate kode pendaftaran unik
    $kode = strtoupper(Str::random(8));

    $registration = EventRegistration::create([
        'event_id' => $event->id,
        'jemaat_id' => $jemaat->id ?? null,
        'anggota_keluarga_id' => $request->anggota_keluarga_id,
        'kode_pendaftaran' => $kode,
        'status_kehadiran' => 'belum',
    ]);

    return redirect()->route('event.jemaat.daftar', $event->id)
        ->with('kode_pendaftaran', $kode)
        ->with('success', 'Pendaftaran berhasil. Kode Anda: ' . $kode);
}


}
