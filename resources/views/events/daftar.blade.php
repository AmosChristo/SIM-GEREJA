@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h2>Pendaftaran Event: {{ $event->nama_event }}</h2>

    {{-- Tampilkan kode pendaftaran jika ada di session --}}
    @if (session('kode_pendaftaran'))
        <div class="alert alert-success">
            <strong>Kode Pendaftaran : {{ session('kode_pendaftaran') }}</strong>
        </div>
    @endif

    <form action="{{ route('event.jemaat.store', $event->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="anggota_keluarga_id" class="form-label">Cari Nama Jemaat</label>
            <select name="anggota_keluarga_id" id="anggota_keluarga_id" class="form-control" required></select>
        </div>

        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>
</div>
@endsection

@push('scripts')
<!-- jQuery & Select2 -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('#anggota_keluarga_id').select2({
        placeholder: 'Ketik nama jemaat...',
        ajax: {
            url: '{{ route("jemaat.search") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return { q: params.term };
            },
            processResults: function(data) {
                return { results: data };
            },
            cache: true
        }
    });
});
</script>
@endpush
