<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Peminjaman Alat</title>

    <!-- AdminLTE + Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* NAVBAR */
        .navbar {
            background: transparent;
            position: absolute;
            width: 100%;
            z-index: 10;
        }

        /* HERO */
        .hero {
            height: 100vh;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: white;
            display: flex;
            align-items: center;
            position: relative;
        }

        .hero h1 {
            font-size: 55px;
            font-weight: bold;
        }

        .hero p {
            font-size: 18px;
        }

        /* CARD FITUR */
        .feature-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .feature-icon {
            font-size: 45px;
            margin-bottom: 10px;
        }

        /* STATS */
        .stats {
            background: #f8f9fc;
        }

        .stats h3 {
            font-weight: bold;
            color: #4e73df;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand font-weight-bold">Peminjaman Alat</a>

        <div class="ml-auto">
            <a href="/login" class="btn btn-light">Login</a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6">
                <h1>Sistem Peminjaman Alat Modern</h1>
                <p>Kelola peminjaman alat dengan cepat, efisien, dan terintegrasi.</p>

                <a href="/login" class="btn btn-light btn-lg mt-3">
                    Mulai Sekarang
                </a>
            </div>

            <div class="col-md-6 text-center">
                <i class="fas fa-tools" style="font-size:150px; opacity:0.3;"></i>
            </div>

        </div>
    </div>
</section>

<!-- FITUR -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="mb-4">Fitur Unggulan</h2>

        <div class="row">

            <div class="col-md-4">
                <div class="card feature-card p-4">
                    <i class="fas fa-tools feature-icon text-primary"></i>
                    <h4>Manajemen Alat</h4>
                    <p>Data alat lengkap dan terorganisir</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card p-4">
                    <i class="fas fa-handshake feature-icon text-success"></i>
                    <h4>Peminjaman Mudah</h4>
                    <p>Proses cepat tanpa ribet</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card p-4">
                    <i class="fas fa-chart-line feature-icon text-warning"></i>
                    <h4>Laporan Real-time</h4>
                    <p>Monitoring data secara langsung</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats py-5 text-center">
    <div class="container">
        <div class="row">

            <div class="col-md-4">
                <h3>100+</h3>
                <p>Data Alat</p>
            </div>

            <div class="col-md-4">
                <h3>50+</h3>
                <p>Peminjaman</p>
            </div>

            <div class="col-md-4">
                <h3>24/7</h3>
                <p>Akses Sistem</p>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3">
    <p>© {{ date('Y') }} Peminjaman Alat | Developed by You</p>
</footer>

</body>
</html>