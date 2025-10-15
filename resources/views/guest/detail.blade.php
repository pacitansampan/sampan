<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }}</title>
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

        .section-title {
            position: relative;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--primary-color);
            margin: 10px 0;
            border-radius: 2px;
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

        .news-image {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }

        .news-meta {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .meta-item i {
            margin-right: 5px;
            color: var(--primary-color);
        }

        .news-content {
            line-height: 1.8;
            font-size: 1.05rem;
        }

        .news-content p {
            margin-bottom: 1.5rem;
        }

        .news-content blockquote {
            border-left: 4px solid var(--primary-color);
            padding-left: 20px;
            margin-left: 0;
            font-style: italic;
            color: #555;
        }

        .related-news {
            margin-top: 50px;
        }

        .related-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            height: 100%;
        }

        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .related-card img {
            height: 180px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .related-card:hover img {
            transform: scale(1.05);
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

        .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin-bottom: 25px;
        }

        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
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

        .tag {
            display: inline-block;
            background: #f0f5ff;
            color: var(--primary-color);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.85rem;
            margin-right: 8px;
            margin-bottom: 8px;
        }

        .author-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-top: 30px;
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <i class="fas fa-music me-2"></i>INSAN MUSIC PACITAN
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
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i> Login Member
                            </a>
                        </li>
                    @else
                        @if (auth()->user()->hasRole('admin'))
                            <li class="nav-item">
                                <a class="nav-link" href="/admin">
                                    <i class="fas fa-user-shield me-1"></i> Admin Dashboard
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="/info-profile">
                                    <i class="fas fa-user me-1"></i> Info Profile
                                </a>
                            </li>
                        @endif
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-4">
        <div class="main-content animate-fadeIn">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html"><i class="fas fa-home me-1"></i>Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Berita</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail Berita</li>
                </ol>
            </nav>

            <!-- News Detail -->
            <article>
                <header class="mb-4">
                    <h1 class="fw-bold mb-3">{{ $berita->judul }}</h1>

                    <div class="news-meta">
                        <div class="meta-item">
                            <i class="far fa-calendar"></i> {{ $berita->created_at->format('d F Y') }}
                        </div>
                        <div class="meta-item">
                            <i class="far fa-user"></i> Oleh: {{ $berita->author }}
                        </div>
                        <div class="meta-item">
                            <i class="far fa-eye"></i> {{ $berita->views }} Dilihat
                        </div>
                        <div class="meta-item">
                            <i class="far fa-clock"></i> {{ $berita->estimated_reading_time }} min read
                        </div>
                    </div>
                </header>

                <div class="news-image">
                    <img src="{{ asset($berita->gambar) }}" class="img-fluid w-100" alt="Konser Amal">
                </div>

                <div class="news-content">
                    {!! $berita->isi_berita !!}
                </div>

                <div class="author-info mt-5">
                    <h5 class="mb-3">Tentang Penulis</h5>
                    <div class="d-flex align-items-center">
                        <img src="https://picsum.photos/100/100" class="rounded-circle me-3" alt="Penulis">
                        <div>
                            <h6 class="mb-1">{{ $berita->author }}</h6>
                            <p class="text-muted mb-0">Penulis Berita</p>
                        </div>
                    </div>
                </div>

            </article>

            <!-- Related News -->
            <section class="related-news">
                <h3 class="section-title">Berita Terkait</h3>
                @foreach ($berita_terkait as $item)
                    <div class="col-md-4">
                        <div class="related-card card">
                            <img src="{{ asset($item->gambar) }}" class="card-img-top" alt="{{ $item->judul }}">
                            <div class="card-body">
                                <span class="badge bg-success mb-2">{{ $item->kategori }}</span>
                                <h5 class="card-title">{{ $item->judul }}</h5>
                                <p class="card-text text-muted">{{ $item->deskripsi_singkat }}</p>
                                <a href="{{ route('berita.show', $item->slug) }}" class="btn btn-primary btn-sm">Baca
                                    Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </section>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between mt-5 pt-4 border-top">
                <a href="#" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Berita
                </a>
                <div>
                    <button class="btn btn-outline-secondary me-2">
                        <i class="far fa-share-square me-1"></i>Bagikan
                    </button>
                    <button class="btn btn-outline-danger">
                        <i class="far fa-bookmark me-1"></i>Simpan
                    </button>
                </div>
            </div>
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
