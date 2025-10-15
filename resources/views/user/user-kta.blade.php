<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KTA Member</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2575fc 0%, #2aebcb 100%);
            min-height: 100vh;
        }

        /* wrapper utama */
        .main-wrapper {
            min-height: 100vh;
            padding-bottom: 80px;
        }

        .content-box {
            background: white;
            border-radius: 30px 30px 30px 30px;
            margin-top: 20px;
            margin-bottom: 120px;
            padding: 40px 20px 100px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
        }

        /* header tulisan */
        .header h1 {
            color: white;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .stat-card {
            background: linear-gradient(135deg, #2575fc 0%, #2aebcb 100%);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            height: 100%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .stat-label {
            font-size: 0.9rem;
            color: #ffffff;
            font-weight: 500;
        }

        .form-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .form-section h2 {
            color: #2575fc;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
            font-weight: 600;
        }

        .form-label {
            font-weight: 600;
            color: #444;
            margin-bottom: 8px;
        }

        .form-control {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #2575fc;
            box-shadow: 0 0 0 0.25rem rgba(37, 117, 252, 0.2);
        }

        .btn-primary {
            background: linear-gradient(to right, #2575fc, #2aebcb);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(37, 117, 252, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #1c64e0, #20d4b6);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 117, 252, 0.4);
        }

        .btn-outline-primary {
            border-color: #2575fc;
            color: #2575fc;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
            border-radius: 8px;
        }

        .btn-outline-primary:hover {
            background: #2575fc;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 117, 252, 0.3);
        }

        .bottom-nav {
            background: white;
            border-radius: 30px 30px 0px 0px;
            box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: fixed;
            bottom: 0px;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            z-index: 1000;
            max-width: 576px;
        }

        .nav-item {
            flex: 1;
            text-align: center;
        }

        .nav-link {
            padding: 8px 0;
            color: #444;
            font-weight: 600;
            transition: all 0.3s;
            border-bottom: 3px solid transparent;
            line-height: 1.2;
        }

        .nav-link.active,
        .nav-link:hover {
            color: #2575fc;
            border-bottom: 3px solid #2575fc;
            background: #f8f9ff;
        }

        /* Custom styles for membership status page */
        .profile-header {
            background: linear-gradient(to right, #2575fc, #2aebcb);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .badge-bronze {
            background: linear-gradient(to right, #cd7f32, #b87333);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .menu-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            border-left: 4px solid #2575fc;
        }

        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .menu-icon {
            width: 40px;
            height: 40px;
            background: #f0f7ff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2575fc;
            font-size: 1.2rem;
            margin-right: 15px;
            box-shadow: 0 4px 8px rgba(37, 117, 252, 0.15);
        }

        .menu-text {
            font-weight: 600;
            color: #444;
        }

        .menu-arrow {
            color: #adb5bd;
            font-size: 1.2rem;
        }

        @media (max-width: 576px) {
            .header h1 {
                font-size: 1.8rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .form-section {
                padding: 20px;
            }

            .bottom-nav {
                width: 100%;
            }

            .nav-link {
                font-size: 0.9rem;
                padding: 14px 0;
            }

            .btn-primary,
            .btn-outline-primary {
                width: 100%;
                margin-bottom: 10px;
            }
        }

        .kta-card {
            max-width: 950px;
            background: linear-gradient(135deg, #1b1c2c, #25263a);
            color: white;
            border-radius: 20px;
            overflow: hidden;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: auto;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            flex-wrap: wrap;
            position: relative;
        }

        /* Efek cahaya pada kartu */
        .kta-card::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            z-index: -1;
            background: linear-gradient(135deg, #2575fc, #2aebcb);
            border-radius: 30px;
            opacity: 0.3;
            filter: blur(20px);
        }

        .kta-left {
            flex: 0 0 auto;
        }

        .kta-middle {
            flex: 1;
            padding: 0 30px;
        }

        .kta-right {
            flex: 0 0 auto;
        }

        #avatar-preview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .kta-middle h3 {
            font-weight: 700;
            margin-bottom: 5px;
            font-size: 1.8rem;
        }

        .kta-middle small {
            opacity: 0.8;
            font-style: italic;
        }

        .kta-middle hr {
            border-color: rgba(255, 255, 255, 0.2);
            margin: 15px 0;
        }

        .kta-middle p {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .kta-middle i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            color: #2aebcb;
        }

        /* QR Code biar center */
        #qrcode {
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Responsif untuk layar kecil */
        @media (max-width: 768px) {
            .kta-card {
                flex-direction: column;
                text-align: center;
                padding: 25px;
            }

            .kta-left {
                margin-bottom: 20px;
            }

            .kta-middle {
                padding: 0;
                margin-bottom: 20px;
            }

            .kta-right {
                margin-top: 15px;
            }

            #qrcode canvas {
                width: 120px !important;
                height: 120px !important;
            }

            .kta-middle p {
                justify-content: center;
            }
        }

        /* Animasi untuk halaman */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .container {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>

<body>
    <div class="main-wrapper">
        <div class="container py-5">
            <h2 class="text-center text-white mb-4">Status Keanggotaan</h2>

            <div class="kta-card">
                <!-- Foto Member -->
                <div class="kta-left">
                    <img id="avatar-preview"
                        src="{{ asset(Auth::user()->avatar ? Auth::user()->avatar : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name)) }}"
                        alt="Avatar" class="rounded-circle">
                </div>

                <!-- Info -->
                <div class="kta-middle">
                    <h3>{{ Auth::user()->name }}</h3>
                    <small>{{ Auth::user()->skill }}</small>
                    <hr>
                    <p><i class="fa fa-id-card"></i> <strong>ID:</strong> {{ Auth::user()->uid }}</p>
                    <p><i class="fab fa-whatsapp"></i> {{ Auth::user()->phone }}</p>
                    <p><i class="fa fa-home"></i> {{ Auth::user()->address }}</p>
                    <p><i class="fab fa-instagram"></i> {{ Auth::user()->instagram }}</p>
                </div>

                <div class="kta-right">
                    <div id="qrcode"></div>
                </div>
            </div>
        </div>
        @include('layouts.navbar')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs/qrcode.min.js"></script>
    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: "{{ Auth::user()->uid }}",
            width: 150,
            height: 150,
            colorDark: "#1b1c2c",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>
</body>

</html>