@extends('layouts.main')

@section('content')
    <!-- Hero Section -->
    <section class="hero position-relative d-flex align-items-center justify-content-center text-center text-white"
        style="min-height: 100vh; background: url('{{ asset('images/hero.png') }}') center/cover no-repeat; transition: transform 0.4s ease;">
        <div class="container position-relative z-1" data-aos="fade-up" data-aos-duration="1200">
            <h1 class="display-3 fw-bold">Welcome Home</h1>
            <p class="lead">GBI RnB Kebumen</p>
        </div>
        <div class="overlay position-absolute top-0 start-0 w-100 h-100 bg-dark" style="opacity: 0.5;"></div>
    </section>

    <!-- Kata Sambutan -->
    <section class="py-5" data-aos="fade-up" data-aos-duration="1200">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Kata Sambutan</h2>
            <p style="text-align: justify;">{{ $home->kata_sambutan ?? 'Belum ada kata sambutan.' }}</p>
        </div>
    </section>

    <!-- Informasi Ibadah -->
    <section class="py-5 bg-light" data-aos="fade-up" data-aos-duration="1200">
        <div class="container text-center">
            <h3 class="fw-bold mb-4">Informasi Ibadah Kita</h3>
            <div class="row">
                <div class="col-md-4 mb-3" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card shadow-sm h-100 hover-zoom-card">
                        <div class="card-body">
                            <h5 class="card-title">Ibadah Raya Minggu</h5>
                            <p class="card-text">Setiap Minggu pukul 08:00 & 18:00 WIB</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3" data-aos="zoom-in" data-aos-delay="200">
                    <div class="card shadow-sm h-100 hover-zoom-card">
                        <div class="card-body">
                            <h5 class="card-title">Ibadah COOL</h5>
                            <p class="card-text">Setiap Rabu dan Kamis pukul 18:30 WIB</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3" data-aos="zoom-in" data-aos-delay="300">
                    <div class="card shadow-sm h-100 hover-zoom-card">
                        <div class="card-body">
                            <h5 class="card-title">Wanita Bethel Indonesia</h5>
                            <p class="card-text">Setiap Minggu ke-2 pukul 16:00 WIB</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3" data-aos="zoom-in" data-aos-delay="400">
                    <div class="card shadow-sm h-100 hover-zoom-card">
                        <div class="card-body">
                            <h5 class="card-title">Ibadah Doa</h5>
                            <p class="card-text">Setiap Jumat pukul 18:30 WIB</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3" data-aos="zoom-in" data-aos-delay="500">
                    <div class="card shadow-sm h-100 hover-zoom-card">
                        <div class="card-body">
                            <h5 class="card-title">Next Generation</h5>
                            <p class="card-text">Setiap Sabtu pukul 18:00 WIB</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3" data-aos="zoom-in" data-aos-delay="600">
                    <div class="card shadow-sm h-100 hover-zoom-card">
                        <div class="card-body">
                            <h5 class="card-title">Sekolah Minggu</h5>
                            <p class="card-text">Setiap Minggu pukul 08:30 & 18:30 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pengertian GBI -->
    <section class="py-5" data-aos="fade-up" data-aos-duration="1200">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Apa itu GBI?</h2>
            <div class="card shadow-sm p-4" data-aos="fade-up">
                <p class="lead mb-0">
                    Gereja Bethel Indonesia (GBI) adalah gereja yang berlandaskan pada iman kepada Yesus Kristus
                    sebagai Tuhan dan Juruselamat, dengan panggilan untuk memberitakan Injil serta melayani jemaat.
                </p>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="py-5 bg-light" data-aos="fade-up" data-aos-duration="1200">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Visi & Misi</h2>
            <div class="row">
                <div class="col-md-6" data-aos="fade-right" data-aos-delay="200">
                    <div class="card shadow-sm p-4 hover-zoom">
                        <h4 class="fw-bold">Visi</h4>
                        <p style="text-align: justify;">{{ $home->visi ?? 'Belum ada visi.' }}</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="card shadow-sm p-4 hover-zoom">
                        <h4 class="fw-bold">Misi</h4>
                        <p style="text-align: justify;">{{ $home->misi ?? 'Belum ada misi.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        /* Hover zoom untuk semua card */
        .hover-zoom {
            transition: transform 0.3s ease;
        }
        .hover-zoom:hover {
            transform: scale(1.03);
        }

        /* Hover zoom khusus untuk card informasi ibadah */
        .hover-zoom-card {
            transition: transform 0.3s ease;
        }
        .hover-zoom-card:hover {
            transform: scale(1.07);
        }

        /* Sticky footer */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
    </style>
@endpush

@push('scripts')
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true, // animasi hanya jalan sekali
            offset: 100 // jarak trigger animasi
        });
    </script>
@endpush
