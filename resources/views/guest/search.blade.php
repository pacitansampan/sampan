<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INSAN MUSIC PACITAN - Scan QR Code</title>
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
            background: linear-gradient(to right, rgba(13, 110, 253, 0.8), rgba(26, 78, 142, 0.8)), url('https://images.unsplash.com/photo-1511379938547-c1f69419868d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
            padding: 120px 0 60px;
            position: relative;
            margin-bottom: 40px;
            border-radius: 0 0 20px 20px;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .card-kta {
            background: #0d1b2a;
            color: white;
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .card-kta:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.5);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
        }

        .scanner-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
        }

        #reader {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            background: #000;
        }

        .result-container {
            display: none;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 25px;
            margin-top: 30px;
        }

        .member-info-card {
            background: rgba(13, 27, 42, 0.9);
            border-radius: 12px;
            padding: 20px;
            color: white;
        }

        footer {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 30px 0;
            border-radius: 20px 20px 0 0;
            margin-top: 40px;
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

        /* Scanner styling */
        .scan-region-highlight {
            stroke: #0d6efd !important;
        }

        .scan-region-highlight-svg {
            stroke: #0d6efd !important;
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-music me-2"></i>
                INSAN MUSIC PACITAN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/"><i class="fas fa-home me-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-images me-1"></i> Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-users me-1"></i> Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#"><i class="fas fa-qrcode me-1"></i> Scan QR</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero-content">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8 text-center">
                    <h1 class="text-white mb-4">Scan QR Code Anggota</h1>
                    <p class="text-white mb-4">Arahkan kamera ke QR code untuk membaca data anggota secara otomatis</p>
                    
                    <div class="scanner-container">
                        <div id="reader"></div>
                    </div>

                    <div class="result-container" id="resultContainer">
                        <h3 class="text-white text-center mb-4">Informasi Anggota</h3>
                        <div class="member-info-card" id="memberInfo">
                            <!-- Data anggota akan ditampilkan di sini -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
    <!-- QR Code Scanner -->
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script>
    // Inisialisasi scanner QR code
    const html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", 
        { 
            fps: 10, 
            qrbox: { width: 250, height: 250 },
            supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
        },
        false
    );

    // Fungsi ketika QR code berhasil dipindai
    function onScanSuccess(decodedText, decodedResult) {
        // Panggil API Laravel dengan UID hasil scan
        fetch(`/search-member?q=${decodedText}`)
            .then(res => res.json())
            .then(data => {
                if (data.length > 0) {
                    displayMemberInfo(data[0]); // Ambil anggota pertama
                } else {
                    document.getElementById('memberInfo').innerHTML = `
                        <div class="text-center">
                            <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                            <h4 class="text-white">Anggota Tidak Ditemukan</h4>
                            <p class="mb-0">QR code tidak terdaftar dalam sistem</p>
                        </div>
                    `;
                }
                document.getElementById('resultContainer').style.display = 'block';
            })
            .catch(err => {
                console.error(err);
            });

        // Stop scanner setelah berhasil
        html5QrcodeScanner.clear();
    }

    // Fungsi untuk menampilkan informasi anggota
    function displayMemberInfo(member) {
        const initials = member.name 
            ? member.name.split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase() 
            : "?";

        document.getElementById('memberInfo').innerHTML = `
            <div class="row align-items-center">
                <div class="col-md-3 text-center mb-3 mb-md-0">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto text-white fw-bold" style="width:100px; height:100px; font-size: 2rem;">
                        ${initials}
                    </div>
                </div>
                <div class="col-md-6 text-center text-md-start">
                    <h4 class="fw-bold mb-1">${member.name}</h4>
                    <p class="mb-1"><i class="fa fa-id-card me-2"></i>${member.uid}</p>
                    <p class="mb-1"><i class="fa fa-user me-2"></i>${member.username ?? '-'}</p>
                    <p class="mb-1"><i class="fa fa-envelope me-2"></i>${member.email}</p>
                    <p class="mb-0"><span class="badge bg-success">${member.status ?? 'Aktif'}</span></p>
                </div>
                <div class="col-md-3 text-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=${member.uid}" 
                         class="border border-light rounded-3 img-fluid" alt="QR Code">
                    <p class="small mt-2">ID Anggota</p>
                </div>
            </div>
        `;
    }

    // Fungsi untuk memulai ulang scanner
    function restartScanner() {
        document.getElementById('resultContainer').style.display = 'none';
        html5QrcodeScanner.render(onScanSuccess);
    }

    // Jalankan scanner saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        html5QrcodeScanner.render(onScanSuccess);

        // Tambahkan tombol "Scan Lagi"
        const resultContainer = document.getElementById('resultContainer');
        const rescanButton = document.createElement('button');
        rescanButton.className = 'btn btn-primary mt-3';
        rescanButton.innerHTML = '<i class="fas fa-sync me-2"></i> Scan Lagi';
        rescanButton.onclick = restartScanner;
        resultContainer.appendChild(rescanButton);
    });
</script>

</body>
</html>