<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GBI RnB Kebumen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
    <!--style-->
    <style>
        
    html, body {
        height: 100%; /* agar flexbox bisa bekerja penuh */
        margin: 0;
        display: flex;
        flex-direction: column;
    }

    /* Supaya konten utama fleksibel dorong footer */
    .main-content {
        flex: 1;
    }

    footer {
        margin-top: auto; /* pastikan footer selalu di bawah */
    }

    /* Style untuk header partikel */
    #particles-js {
        position: relative;
        height: 100vh;
        background: #0f2027;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        overflow: hidden;
    }
    #particles-js .overlay {
        position: relative;
        z-index: 1;
    }
    #particles-js h1 {
        font-size: 3rem;
        margin: 0;
    }
    #particles-js p {
        font-size: 1.2rem;
        margin-top: 10px;
    }
    /* Perkecil tinggi navbar */
.navbar {
    padding-top: 0.25rem;   /* default 0.5rem - bisa diperkecil */
    padding-bottom: 0.25rem;
}

.navbar-brand {
    font-size: 1.1rem; /* perkecil ukuran font brand */
    padding-top: 0;
    padding-bottom: 0;
}

.navbar-nav .nav-link {
    padding-top: 0.25rem;
    padding-bottom: 0.25rem;
    font-size: 0.95rem; /* lebih kecil dari default */
}
</style>

</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-1">
        <!--<div id="particles-js">
            <div class="overlay">-->
                <div class="container my-4 main-content">
                    <a class="navbar-brand" href="{{ url('/') }}">GBI RnB Kebumen</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                            data-bs-target="#navbarNav" aria-controls="navbarNav" 
                            aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
             <!--</div>
            </div>-->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ url('/wartas') }}">Warta Jemaat</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ url('/events') }}">Event Jemaat</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ url('/pendaftaran-jemaat') }}">Pendaftaran</a></li>

    @auth
        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-link nav-link" type="submit">Logout</button>
            </form>
        </li>
    @else
        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
    @endauth
</ul>
            </div>
        </div>
    </nav>

    <!-- alert untuk selamat datang (nama) -->
     @if(session('success'))
    <div id="success-alert" class="alert alert-success">
        {{ session('success') }}
    </div>

    <script>
        // Hilangkan notifikasi setelah 5 detik (5000 ms)
        setTimeout(function() {
            var alert = document.getElementById('success-alert');
            if(alert){
                alert.style.display = 'none';
            }
        }, 5000);
    </script>
    @endif


    <!-- konten utama -->
    <div class="container my-4 main-content">
        @yield('content')
    </div>

    <footer class="bg-dark text-white text-center py-3">
        <small>&copy; {{ date('Y') }} GBI RnB Kebumen</small>
    </footer>

    <!-- JavaScript untuk efek partikel -->
     <!-- Script Particles.js -->
    <!--<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script>
        particlesJS("particles-js", {
            "particles": {
                "number": { "value": 120, "density": { "enable": true, "value_area": 800 } },
                "color": { "value": "#ffffff" },
                "shape": { "type": "circle" },
                "opacity": { "value": 0.5, "random": true },
                "size": { "value": 3, "random": true },
                "line_linked": { "enable": true, "distance": 150, "color": "#ffffff", "opacity": 0.4, "width": 1 },
                "move": { "enable": true, "speed": 4, "direction": "none", "out_mode": "out" }
            },
            "interactivity": {
                "events": {
                    "onhover": { "enable": true, "mode": "grab" },
                    "onclick": { "enable": true, "mode": "push" }
                },
                "modes": {
                    "grab": { "distance": 200, "line_linked": { "opacity": 0.6 } },
                    "push": { "particles_nb": 4 }
                }
            },
            "retina_detect": true
        });
    </script-->
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
