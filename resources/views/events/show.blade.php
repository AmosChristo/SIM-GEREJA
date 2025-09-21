@extends('layouts.main')

@section('content')
<div class="container py-5">
    <a href="{{ route('public.events.index') }}" class="btn btn-secondary mb-4">Kembali ke Daftar Event</a>

    @php
        $image = $event->gambar ? asset('storage/'.$event->gambar) : 'https://via.placeholder.com/800x400?text=No+Image';
    @endphp

    <div class="card mb-4">
        <img src="{{ $image }}" class="card-img-top" alt="{{ $event->nama_event }}">
        <div class="card-body">
            <h2 class="card-title">{{ $event->nama_event }}</h2>
            <p class="card-text">{{ $event->deskripsi }}</p>
            <p><strong>Tanggal:</strong> {{ $event->tanggal_mulai }} @if($event->tanggal_selesai != $event->tanggal_mulai) s/d {{ $event->tanggal_selesai }} @endif</p>
            <p><strong>Jam:</strong> {{ $event->jam_mulai }} - {{ $event->jam_selesai }}</p>
            <p><strong>Kuota:</strong> {{ $event->kuota }}</p>

            <button id="registerBtn" class="btn btn-success">Daftar</button>
        </div>
    </div>
</div>

<script>
document.getElementById('registerBtn').addEventListener('click', function() {
    fetch("{{ route('public.events.register', $event->id) }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        // Toast middle-center
        const toast = document.createElement('div');
        toast.className = 'toast align-items-center text-bg-primary border-0 position-fixed top-50 start-50 translate-middle show';
        toast.role = 'alert';
        toast.innerHTML = `<div class="d-flex">
            <div class="toast-body">${data.message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    });
});
</script>
@endsection
