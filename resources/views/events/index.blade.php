@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Event Jemaat</h1>

    @if($events->isEmpty())
        <p>Belum ada event.</p>
    @else
        <div class="row">
            @foreach($events as $event)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if($event->gambar)
                            <img src="{{ asset('storage/' . $event->gambar) }}" class="card-img-top" alt="{{ $event->nama_event }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $event->nama_event }}</h5>
                            <p class="card-text">
                                <strong>Tanggal:</strong> {{ $event->tanggal_mulai }} s/d {{ $event->tanggal_selesai }} <br>
                                <strong>Jam:</strong> {{ $event->jam_mulai }} - {{ $event->jam_selesai }} <br>
                                <strong>Kuota:</strong> {{ $event->kuota }}
                            </p>
                            <p>{{ $event->deskripsi }}</p>

                            @auth
                                <form action="{{ route('event.jemaat.daftar', $event->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">Daftar</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-warning">Login untuk mendaftar</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
