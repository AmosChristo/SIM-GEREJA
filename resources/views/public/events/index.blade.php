@extends('layouts.app')

@section('content')
    <h1>Daftar Event</h1>

    @foreach($events as $event)
        <div style="border: 1px solid #ddd; padding: 10px; margin-bottom: 10px;">
            <h2>{{ $event->nama_event }}</h2>
            <p>{{ $event->deskripsi }}</p>
            <p><strong>Tanggal:</strong> {{ $event->tanggal_mulai }} - {{ $event->tanggal_selesai }}</p>
            <a href="{{ route('public.events.show', $event->id) }}">Lihat Detail</a>
        </div>
    @endforeach
@endsection
