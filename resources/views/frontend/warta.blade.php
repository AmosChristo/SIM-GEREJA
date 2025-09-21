@extends('layouts.main')

@section('content')
<style>
/* Grid responsive ala Instagram */
.warta-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

/* Card hover effect */
.card-hover {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card-hover:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}

/* Gambar seperti IG */
.card-img-top {
    width: 100%;
    height: 250px;
    object-fit: cover;
    display: block;
}

/* Blur overlay di bawah gambar */
.card-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 60px;
    background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
    pointer-events: none;
}

/* Judul di atas blur */
.card-title-overlay {
    position: absolute;
    bottom: 10px;
    left: 15px;
    color: white;
    font-weight: bold;
    z-index: 2;
}

/* Card body */
.card-body {
    padding: 15px;
}

/* Text limit untuk deskripsi */
.card-text {
    line-height: 1.5;
    font-size: 0.95rem;
}

/* Small text */
small {
    color: #6c757d;
}
</style>

<h2 class="mb-4">Warta Jemaat</h2>

@if($wartas->count() > 0)
<div class="warta-grid">
    @foreach($wartas as $item)
        <div class="card card-hover">
            @if($item->gambar)
                <img src="{{ asset('storage/'.$item->gambar) }}" class="card-img-top" alt="{{ $item->judul }}">
            @endif
            <div class="card-overlay"></div>
            <div class="card-title-overlay">{{ $item->judul }}</div>
            <div class="card-body">
                <p class="card-text">{{ Str::limit($item->deskripsi, 100) }}</p>
                <small>Diposting {{ $item->created_at->diffForHumans() }}</small>
            </div>
        </div>
    @endforeach
</div>
@else
<p>Belum ada warta jemaat.</p>
@endif
@endsection
