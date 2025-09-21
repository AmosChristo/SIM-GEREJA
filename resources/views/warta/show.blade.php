@extends('layouts.main')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">{{ $warta->judul }}</h1>

    @if($warta->gambar)
    <div class="mb-4">
        <img src="{{ asset('storage/' . $warta->gambar) }}" class="img-fluid rounded" alt="{{ $warta->judul }}">
    </div>
    @endif

    <p>{{ $warta->deskripsi }}</p>

    <a href="{{ route('warta.index') }}" class="btn btn-secondary">Kembali ke Warta Jemaat</a>
</div>
@endsection
