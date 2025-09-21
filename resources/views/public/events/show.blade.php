@extends('layouts.app')

@section('content')
    <h1>{{ $event->nama_event }}</h1>
    <p>{{ $event->deskripsi }}</p>
    <p><strong>Tanggal:</strong> {{ $event->tanggal_mulai }} - {{ $event->tanggal_selesai }}</p>
    <p><strong>Waktu:</strong> {{ $event->jam_mulai }} - {{ $event->jam_selesai }}</p>

    <h3>Form Pendaftaran</h3>
    @if(session('success'))
        <div style="color: green">{{ session('success') }}</div>
    @endif

    <form action="{{ route('public.events.register', $event->id) }}" method="POST">
        @csrf
        <label for="jemaat_id">Pilih Jemaat:</label>
        <select name="jemaat_id" required>
            @foreach(\App\Models\Jemaat::all() as $jemaat)
                <option value="{{ $jemaat->id }}">
                    {{ $jemaat->anggotaKeluarga->first()?->nama_lengkap ?? 'Tanpa Nama' }}
                </option>
            @endforeach
        </select>
        <br><br>
        <button type="submit">Daftar</button>
    </form>
@endsection
@section('scripts')
    <script>
        // Optional: Add any JavaScript needed for this page
    </script>
@endsection