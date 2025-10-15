<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INSAN MUSIC PACITAN</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #1a4e8e;
            --accent-color: #ff6b6b;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0d6efd 0%, #1a4e8e 100%);
            min-height: 100vh;
            color: #333;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
        }

        .nav-link {
            font-weight: 500;
            color: #444 !important;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
            transform: translateY(-2px);
        }

        .hero-section {
            background: url('https://res.cloudinary.com/drmepd16z/image/upload/v1760556845/foto_xx1ulh.jpg') center/cover no-repeat;
            padding: 200px 0;
            position: relative;
            margin-bottom: 40px;
            border-radius: 0 0 20px 20px;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right, rgba(13, 110, 253, 0.8), rgba(26, 78, 142, 0.8));
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .section-title {
            position: relative;
            margin-bottom: 40px;
            font-weight: 700;
            text-align: center;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--primary-color);
            margin: 10px auto;
            border-radius: 2px;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .card:hover .card-img-top {
            transform: scale(1.05);
        }

        .card-body {
            padding: 20px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
        }

        .main-content {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 40px;
        }

        .welcome-text {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 30px;
            text-align: center;
        }

        footer {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 30px 0;
            border-radius: 20px 20px 0 0;
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 10px;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: var(--secondary-color);
            transform: translateY(-5px);
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 1s ease forwards;
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="https://res.cloudinary.com/drmepd16z/image/upload/v1760556848/gitar_ufbvyy.png" alt="Logo" class="me-2" style="height: 40px;">
                INSAN MUSIC PACITAN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="/"><i class="fas fa-home me-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-images me-1"></i> Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-users me-1"></i> Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-envelope me-1"></i> Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-white text-center hero-content">
            <h1 class="display-4 fw-bold mb-4">Selamat Datang di INSAN MUSIC PACITAN</h1>
            <p class="lead mb-4">Tempatnya komunitas musik kreatif dan inspiratif di Pacitan</p>

            @guest
                <a href="{{ route('login') }}" class="btn btn-light btn-lg rounded-pill px-4 py-2">
                    <i class="fas fa-user me-2"></i> Login Member
                </a>
            @else
                @if (auth()->user()->hasRole('super-admin'))
                    <a href="/admin" class="btn btn-light btn-lg rounded-pill px-4 py-2">
                        <i class="fas fa-user me-2"></i> Super Admin Dashboard
                    </a>
                @elseif (auth()->user()->hasRole('admin'))
                    <a href="/admin/agenda" class="btn btn-light btn-lg rounded-pill px-4 py-2">
                        <i class="fas fa-user me-2"></i> Admin Dashboard
                    </a>
                @elseif (auth()->user()->hasRole('penulis'))
                    <a href="/admin/berita" class="btn btn-light btn-lg rounded-pill px-4 py-2">
                        <i class="fas fa-user me-2"></i> Penulis Dashboard
                    </a>
                @elseif (auth()->user()->hasRole('finance'))
                    <a href="/admin/keuangan" class="btn btn-light btn-lg rounded-pill px-4 py-2">
                        <i class="fas fa-user me-2"></i> Keuangan Dashboard
                    </a>

                @else
                    <a href="/info-profile" class="btn btn-light btn-lg rounded-pill px-4 py-2">
                        <i class="fas fa-user me-1"></i> Info Profile
                    </a>
                @endif
            @endguest

        </div>
    </section>

    <!-- Main Content -->
    <div class="container main-content animate-fadeIn">
        <h2 class="section-title">News</h2>
        <p class="welcome-text">
            Selamat datang di aplikasi <b>INSAN MUSIC PACITAN</b> 🎶. Kami adalah komunitas musik yang berdedikasi
            untuk mengembangkan bakat musisi di Pacitan dan sekitarnya. Mari bersama-sama kita eksplorasi dunia musik
            dengan kreativitas tanpa batas!
        </p>

        <!-- News Section -->
        <h3 class="section-title text-start mb-4"><i class="fas fa-bullhorn me-2"></i>Berita Terbaru</h3>
        <div class="row g-4">
            <!-- Berita 1 looping $ beritas -->
            @foreach ($beritas as $berita)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <img src="{{ asset($berita->gambar) }}" class="card-img-top" alt="Berita 1">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">{{ $berita->kategori }}</span>
                            <h5 class="card-title fw-bold">{{ $berita->judul }}</h5>
                            <p class="card-text text-muted">{{ $berita->deskripsi_singkat }}</p>
                        </div>
                        <div class="card-footer bg-transparent border-0">
                            <a href="{{ route('berita.show', $berita->slug) }}" class="btn btn-primary btn-sm">Baca
                                Selengkapnya <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <div class="social-icons mb-3">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-spotify"></i></a>
                <a href="#"><i class="fab fa-tiktok"></i></a>
            </div>
            <p class="mb-2">INSAN MUSIC PACITAN - Komunitas Musik Kreatif Pacitan</p>
            <p class="text-muted">© 2023 INSAN MUSIC PACITAN. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
