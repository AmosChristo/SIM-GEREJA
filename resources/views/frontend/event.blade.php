@extends('layouts.main')

@section('content')
<style>
/* Container utama grid */
.event-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

/* Card event */
.event-card {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Hover: membesar + blur di semua sisi */
.event-card:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 40px rgba(0,0,0,0.3); /* blur menyebar ke segala sisi */
}

/* Gambar kotak */
.event-card img {
    width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    display: block;
    transition: transform 0.3s ease;
}
.event-card:hover img {
    transform: scale(1.05); /* gambar juga ikut membesar */
}

/* Konten card */
.event-card .p-4 {
    position: relative;
    z-index: 2;
}

/* Judul & teks */
.event-card h3 {
    font-weight: 600;
    margin-bottom: 8px;
}
.event-card p {
    margin-bottom: 8px;
    line-height: 1.4;
}

/* Tombol */
.btn {
    display: inline-block;
    text-align: center;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    transition: background-color 0.3s, transform 0.3s;
}
.btn-primary {
    background-color: #0d6efd;
    color: white;
}
.btn-primary:hover {
    background-color: #0b5ed7;
    transform: scale(1.05);
}
.btn-danger {
    background-color: #dc3545;
    color: white;
}
.btn-danger:hover {
    background-color: #bb2d3b;
    transform: scale(1.05);
}
</style>

<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6 text-center">Daftar Event Jemaat</h1>

    <div class="event-container">
        @foreach ($events as $event)
            <div class="event-card">
                <!-- Gambar kotak -->
                <div class="aspect-square w-full overflow-hidden">
                    <img src="{{ asset('storage/' . $event->gambar) }}" 
                         alt="{{ $event->nama_event }}" 
                         class="event-thumbnail">
                </div>

                <!-- Isi Card -->
                <div class="p-4">
                    <h3 class="text-lg font-semibold mb-2">{{ $event->nama_event }}</h3>
                    <p class="text-gray-600 mb-3">{{ Str::limit($event->deskripsi, 100) }}</p>

                    <p class="text-sm text-gray-500 mb-1">
                        📅 {{ $event->tanggal_mulai }} - {{ $event->tanggal_selesai }}
                    </p>
                    <p class="text-sm text-gray-500 mb-3">
                        ⏰ {{ $event->jam_mulai }} - {{ $event->jam_selesai }}
                    </p>
                    <p class="text-sm text-gray-700 mb-4">
                        Kuota: {{ $event->kuota }}
                    </p>
                    <p class="text-sm text-gray-700 mb-4">
                        Sisa Kuota: {{ $event->kuota - $event->registrations->count() }}
                    </p>

                    <!-- Tombol Daftar -->
                    @auth
                        @php
                            $sisaKuota = $event->kuota - $event->registrations->count();
                        @endphp

                        @if ($sisaKuota > 0)
                            <a href="{{ route('event.jemaat.daftar', $event->id) }}" 
                            class="btn btn-primary w-100">
                            Daftar Sekarang
                            </a>
                        @else
                            <button class="btn btn-danger w-100" disabled>
                                Kuota Habis
                            </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" 
                        class="btn btn-danger w-100">
                        Login untuk Daftar
                        </a>
                    @endauth
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
