<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EventPublicController extends Controller
{
    // Menampilkan daftar event
    public function index()
    {
        $events = \App\Models\Event::orderBy('id', 'desc')->get();
        // Debug dulu
        //dd($events->first());
        return view('frontend.event', compact('events'));
    }

    // Fungsi daftar event
    public function daftar(Event $event)
    {
        $user = Auth::user();

        // Cek apakah sudah mendaftar
        $sudahDaftar = EventRegistration::where('event_id', $event->id)
                                        ->where('jemaat_id', $user->id)
                                        ->exists();

        if ($sudahDaftar) {
            return redirect()->back()->with('error', 'Anda sudah mendaftar event ini.');
        }

        // Simpan data pendaftaran
        EventRegistration::create([
            'event_id' => $event->id,
            'jemaat_id' => $user->id,
            'kode_pendaftaran' => strtoupper(Str::random(6)),
        ]);

        return redirect()->back()->with('success', 'Berhasil mendaftar event.');
    }
}
