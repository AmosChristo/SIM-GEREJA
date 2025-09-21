<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jemaat;
use App\Models\AnggotaKeluarga;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Support\Str;

class PublicRegistrationController extends Controller
{
    //
    public function jemaatForm()
    {
        return view('public.jemaat-form');
    }

    public function storeJemaat(Request $request)
    {
        $jemaat = Jemaat::create(['alamat' => $request->alamat]);
        foreach ($request->anggota as $anggota) {
            $anggota['jemaat_id'] = $jemaat->id;
            AnggotaKeluarga::create($anggota);
        }
        return redirect()->back()->with('success', 'Pendaftaran jemaat berhasil!');
    }

    public function eventForm(Event $event)
    {
        return view('public.event-form', compact('event'));
    }

    public function storeEvent(Request $request, Event $event)
    {
        $kode = strtoupper(Str::random(8));
        EventRegistration::create([
            'event_id' => $event->id,
            'jemaat_id' => $request->jemaat_id,
            'kode_pendaftaran' => $kode
        ]);
        return redirect()->back()->with('success', "Pendaftaran berhasil! Kode: $kode");
    }
}
