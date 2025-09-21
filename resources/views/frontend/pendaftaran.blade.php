@extends('layouts.main')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Form Pendaftaran Jemaat</h2>

    <form action="{{ route('frontend.pendaftaran.store') }}" method="POST">
        @csrf

        <!-- Input jumlah keluarga -->
        <div class="mb-3">
            <label for="jumlah_keluarga" class="form-label">Jumlah Anggota Keluarga <span class="text-danger">*</span></label>
            <input type="number" name="jumlah_keluarga" id="jumlah_keluarga" class="form-control" min="1" 
                value="{{ old('jumlah_keluarga', 1) }}" required>
        </div>

        {{-- Nama Akun --}}
        <div class="mb-3">
            <label for="nama_lengkap" class="form-label">Nama Akun <span class="text-danger">*</span></label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" readonly class="form-control"
                placeholder="Nama Tidak Menggunakan Gelar" required
                value="{{ old('nama_lengkap', $user->name ?? '') }}">
        </div>

        {{-- Alamat --}}
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
            <textarea name="alamat" id="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
        </div>

        {{-- Container anggota keluarga --}}
        <div id="anggota-container"></div>

        <button type="submit" class="btn btn-success mt-3">Daftar</button>
    </form>
</div>

<script>
const jumlahInput = document.getElementById('jumlah_keluarga');
const container = document.getElementById('anggota-container');

// Ambil old input dari Laravel
const oldAnggota = @json(old('anggota', []));
const oldJumlah = parseInt(@json(old('jumlah_keluarga', 1)));

function generateAnggotaForms(jumlah) {
    container.innerHTML = '';

    for (let i = 0; i < jumlah; i++) {
        const old = oldAnggota[i] || {};

        const div = document.createElement('div');
        div.classList.add('border', 'p-3', 'mb-3', 'rounded');
        div.innerHTML = `
            <h5>Anggota Keluarga ${i + 1}</h5>
            <div class="mb-3">
                <label>Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="anggota[${i}][nama_lengkap]" class="form-control" required value="${old.nama_lengkap || ''}">
            </div>
            <div class="mb-3">
                <label>Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="anggota[${i}][jenis_kelamin]" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" ${old.jenis_kelamin == 'Laki-laki' ? 'selected' : ''}>Laki-laki</option>
                    <option value="Perempuan" ${old.jenis_kelamin == 'Perempuan' ? 'selected' : ''}>Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Tempat Lahir <span class="text-danger">*</span></label>
                <input type="text" name="anggota[${i}][tempat_lahir]" class="form-control" required value="${old.tempat_lahir || ''}">
            </div>
            <div class="mb-3">
                <label>Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" name="anggota[${i}][tanggal_lahir]" class="form-control" required value="${old.tanggal_lahir || ''}">
            </div>
            <div class="mb-3">
                <label>Golongan Darah</label>
                <input type="text" name="anggota[${i}][golongan_darah]" class="form-control" value="${old.golongan_darah || ''}">
            </div>
            <div class="mb-3">
                <label>Status Menikah <span class="text-danger">*</span></label>
                <select name="anggota[${i}][status_menikah]" class="form-control" required>
                    <option value="Belum Menikah" ${old.status_menikah == 'Belum Menikah' ? 'selected' : ''}>Belum Menikah</option>
                    <option value="Menikah" ${old.status_menikah == 'Menikah' ? 'selected' : ''}>Menikah</option>
                    <option value="Cerai" ${old.status_menikah == 'Cerai' ? 'selected' : ''}>Cerai</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Status Baptis <span class="text-danger">*</span></label>
                <select name="anggota[${i}][status_baptis]" class="form-control" required>
                    <option value="Sudah" ${old.status_baptis == 'Sudah' ? 'selected' : ''}>Sudah</option>
                    <option value="Belum" ${old.status_baptis == 'Belum' ? 'selected' : ''}>Belum</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Nomor HP <span class="text-danger">*</span></label>
                <input type="tel" name="anggota[${i}][no_hp]" class="form-control" required value="${old.no_hp || ''}">
            </div>
        `;
        container.appendChild(div);
    }
}

// Saat pertama load (ketika ada old input)
generateAnggotaForms(oldJumlah);

// Saat jumlah keluarga diubah
jumlahInput.addEventListener('input', () => {
    const jumlahBaru = parseInt(jumlahInput.value) || 1;
    generateAnggotaForms(jumlahBaru);
});
</script>
@endsection
