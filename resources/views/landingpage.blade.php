<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rekomendasi Sepeda Listrik</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fff;
            color: #111;
        }
        .hero-text {
            font-size: 2.5rem;
            font-weight: 700;
        }
        .hero-subtext {
            font-size: 1.1rem;
            color: #555;
        }
   


        .bike-card {
            border: none;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            border-radius: 16px;
        }
        .bike-card img {
            border-radius: 16px 16px 0 0;
            object-fit: cover;
            height: 250px;
        }
        .section-title {
            font-size: 1.8rem;
            font-weight: 600;
            margin-top: 60px;
            color: #222;
        }
        .text-pink {
    color: #ff5e9c !important;
}

.logo-icon {
    background-color: #ff5e9c;
    color: #fff;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    font-size: 18px;
    box-shadow: 0 2px 6px rgba(255, 94, 156, 0.5);
}
.text-pink {
    color: #ff5e9c;
}

.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: default;
}

.hover-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
}


.logo-icon {
    background-color: #ff5e9c;
    color: white;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    font-size: 18px;
    transition: box-shadow 0.4s ease, transform 0.3s ease;
    box-shadow: 0 0 0 transparent;
}

.logo-icon:hover {
    box-shadow:
        0 0 8px rgba(255, 94, 156, 0.6),
        0 0 20px rgba(255, 94, 156, 0.8),
        0 0 40px rgba(255, 94, 156, 1);
    transform: scale(1.1);
}

.btn-neon-pink {
    background-color: #ff5e9c;
    color: white;
    font-weight: bold;
    border-radius: 8px;
    padding: 10px 24px;
    transition: all 0.4s ease-in-out;
    text-decoration: none;
    box-shadow: 0 0 0 rgba(255, 94, 156, 0); /* initial no glow */
}

.btn-neon-pink:hover {
    color:ff5e9c;
    box-shadow:
        0 0 10px rgb(251, 243, 246),
        0 0 10px rgb(251, 243, 246),
        0 0 30px #ff5e9c,
        0 0 40px #ff5e9c;
    text-shadow: 0 0 8px #fff;
}


    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-light shadow-sm">
    <div class="container">
       <a class="navbar-brand fw-bold text-pink d-flex align-items-center gap-2" href="{{ route('home') }}">
    <span class="logo-icon d-inline-flex align-items-center justify-content-center">
        <i class="bi bi-lightning-fill"></i>
    </span>
    <span>SepedaListrik</span>
</a>


        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

    </div>
</nav>

<!-- Hero Section -->
<section class="container py-5 d-flex flex-column flex-md-row align-items-center justify-content-between">
    <div class="col-md-6">
        <div class="hero-text mb-3">Rekomendasi Sepeda Listrik Terbaik untuk Anda</div>
        <div class="hero-subtext mb-4">
            Sistem kami membantu Anda memilih sepeda listrik terbaik berdasarkan kebutuhan.
        </div>
<a href="{{ route('rekomendasi') }}" class="btn btn-neon-pink d-inline-flex align-items-center gap-2">
    <i class="bi bi-lightning-fill"></i>
    <span>Mulai Sekarang</span>
</a>


    </div>
    <div class="col-md-6 text-center">
        <div class="bg-white p-3 rounded-4 ">
            <img src="/storage/photo/hero3.png" style="width: 100%; max-width: 600px;" class="img-fluid rounded-4" alt="Sepeda Listrik">
        </div>
    </div>
</section>
<!-- Tentang Sistem -->
<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="section-title"><i class="bi bi-cpu-fill text-pink me-2"></i>Sistem Rekomendasi Cerdas</h2>
        <p class="text-muted">
            Kami menggunakan sistem berbasis <strong>algoritma perhitungan multi-kriteria</strong> untuk membantu Anda memilih sepeda listrik terbaik.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 hover-card">
                <div class="card-body text-center">
                    <i class="bi bi-sliders2-vertical display-5 text-pink mb-3"></i>
                    <h5 class="card-title">Tentukan Preferensi</h5>
                    <p class="card-text">Pilih kebutuhan Anda seperti jarak tempuh, kecepatan, harga, daya angkut, dan fitur lainnya.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 hover-card">
                <div class="card-body text-center">
                    <i class="bi bi-bar-chart-fill display-5 text-pink mb-3"></i>
                    <h5 class="card-title">Analisis Kriteria</h5>
                    <p class="card-text">Sistem akan membandingkan seluruh data sepeda berdasarkan bobot dan kriteria Anda secara otomatis.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 hover-card">
                <div class="card-body text-center">
                    <i class="bi bi-lightbulb-fill display-5 text-pink mb-3"></i>
                    <h5 class="card-title">Rekomendasi Tepat</h5>
                    <p class="card-text">Hasil akhir menampilkan sepeda listrik paling cocok yang efisien dan sesuai dengan kebutuhan Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<footer class="text-center mt-5 py-4 bg-light border-top">
    <small>
        &copy; {{ date('Y') }} SepedaListrik <i class="bi bi-battery-charging text-pink"></i>
    </small>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
