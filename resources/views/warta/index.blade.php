@extends('layouts.main')

@section('content')
<style>
/* === Grid responsive ala Instagram === */
.warta-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding-bottom: 20px;
}

/* Card hover effect */
.card-hover {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background-color: #fff;
}
.card-hover:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}

/* Tombol detail */
.detail-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 3;
    background-color: rgba(255,255,255,0.9);
    border: none;
    padding: 5px 10px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s;
}
.detail-btn:hover {
    background-color: rgba(255,255,255,1);
}

/* Gambar ala Instagram */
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
    text-shadow: 0 0 5px rgba(0,0,0,0.7);
}

/* Card body */
.card-body {
    padding: 15px;
    padding-bottom: 35px;
    position: relative;
}

/* Text limit untuk deskripsi */
.card-text {
    line-height: 1.5;
    font-size: 0.95rem;
}

/* Small text */
small {
    color: #6c757d;
    display: block;
    margin-top: 10px;
    font-size: 0.85rem;
}

/* Animasi fade-in saat refresh */
@keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}
.card-hover {
    animation: fadeInUp 0.5s ease forwards;
}

/* Detail container yang hidden dengan animasi */
.detail-content {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    transition: max-height 0.5s ease, opacity 0.5s ease;
    margin-top: 10px;
}
.detail-content.show {
    max-height: 1000px; /* cukup tinggi untuk semua konten */
    opacity: 1;
}
.detail-content img {
    width: 100%;
    border-radius: 10px;
    margin-bottom: 10px;
}
</style>

<h2 class="mb-4 text-center">Warta Jemaat</h2>

@if($wartas->count() > 0)
<div class="warta-grid">
    @foreach($wartas as $item)
        <div class="card card-hover">
            <button class="detail-btn" onclick="toggleDetail(this)">Detail</button>

            @if($item->gambar)
                <img src="{{ asset('storage/'.$item->gambar) }}" class="card-img-top" alt="{{ $item->judul }}">
            @endif
            <div class="card-overlay"></div>
            <div class="card-title-overlay">{{ $item->judul }}</div>
            <div class="card-body">
                <p class="card-text">{{ \Illuminate\Support\Str::limit($item->deskripsi, 100) }}</p>
                <small>Diposting {{ $item->created_at->diffForHumans() }}</small>

                <!-- Detail yang muncul ketika tombol diklik -->
                <div class="detail-content">
                    @if($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}" alt="{{ $item->judul }}">
                    @endif
                    <p>{{ $item->deskripsi }}</p>
                    <small>Diposting {{ $item->created_at->format('d M Y H:i') }}</small>
                </div>
            </div>
        </div>
    @endforeach
</div>
@else
<p class="text-center">Belum ada warta jemaat.</p>
@endif

<script>
function toggleDetail(btn) {
    const card = btn.closest('.card');
    const detail = card.querySelector('.detail-content');
    detail.classList.toggle('show');
    if(detail.classList.contains('show')) {
        detail.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}
</script>
@endsection
