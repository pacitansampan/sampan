<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'AgendaApp') }} - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome (icon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2575fc 0%, #2aebcb 100%);
            min-height: 100vh;
            padding-bottom: 80px;
            /* Memberi ruang untuk navbar bawah */
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0px 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        /* Gaya untuk tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background-color: #2575fc;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f5f9ff;
        }

        /* Gaya untuk heading */
        h1 {
            font-size: 2.5rem;
        }

        h2 {
            font-size: 2rem;
        }

        h3 {
            font-size: 1.75rem;
        }

        h4 {
            font-size: 1.5rem;
        }

        h5 {
            font-size: 1.25rem;
        }

        h6 {
            font-size: 1.1rem;
        }

        h7 {
            font-size: 1rem;
            font-weight: bold;
            display: block;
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
            max-width: 700px;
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
            font-size: 14px;
            /* Ukuran default untuk desktop */
        }

        .nav-link.active,
        .nav-link:hover {
            color: #2575fc;
            border-bottom: 3px solid #2575fc;
            background: #f8f9ff;
        }

        /* Media query untuk perangkat mobile */
        @media (max-width: 768px) {

            /* Penyesuaian untuk navbar */
            .nav-link {
                font-size: 11px;
                /* Ukuran lebih kecil untuk mobile */
                padding: 6px 0;
            }

            .nav-link i {
                font-size: 18px;
                /* Ukuran ikon untuk mobile */
                margin-bottom: 3px;
            }

            /* Penyesuaian untuk tabel */
            table {
                font-size: 14px;
            }

            th,
            td {
                padding: 10px 8px;
            }

            /* Penyesuaian untuk heading */
            h1 {
                font-size: 1.8rem;
            }

            h2 {
                font-size: 1.6rem;
            }

            h3 {
                font-size: 1.5rem;
            }

            h4 {
                font-size: 1.4rem;
            }

            h5 {
                font-size: 1.3rem;
            }

            h6 {
                font-size: 1.2rem;
            }

            h7 {
                font-size: 1.1rem;
            }

            /* Penyesuaian tambahan untuk teks dropdown */
            .dropdown-menu {
                font-size: 14px;
            }

            /* Memastikan konten utama juga responsive */
            .container {
                padding-bottom: 70px;
                /* Memberi ruang untuk navbar bawah */
            }
        }

        /* Untuk perangkat sangat kecil (contoh: iPhone SE) */
        @media (max-width: 320px) {
            .nav-link {
                font-size: 10px;
                padding: 4px 0;
            }

            .nav-link i {
                font-size: 16px;
            }

            /* Penyesuaian untuk tabel */
            table {
                font-size: 12px;
            }

            th,
            td {
                padding: 8px 6px;
            }

            /* Penyesuaian untuk heading */
            h1 {
                font-size: 1.6rem;
            }

            h2 {
                font-size: 1.5rem;
            }

            h3 {
                font-size: 1.4rem;
            }

            h4 {
                font-size: 1.3rem;
            }

            h5 {
                font-size: 1.2rem;
            }

            h6 {
                font-size: 1.1rem;
            }

            h7 {
                font-size: 1rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Content -->
    <div class="container py-4">
        @yield('content')
    </div>
    <a href="{{ route('admin.approval.index') }}" id="notificationButton"
        style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;" class="btn btn-danger rounded-circle">
        <i class="fa fa-bell"></i>
        <span id="notificationBadge" class="badge bg-warning text-dark"
            style="position: absolute; top: -5px; right: -5px; display: none;">0</span>
    </a>

    @include('layouts.navbar-admin')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('scripts')

    <script>
        $.get("{{ route('admin.loan.pendingCount') }}", function(data) {
            const badge = $('#notificationBadge');
            if (data.count > 0) {
                badge.text(data.count).show();
            } else {
                badge.hide();
            }
        });
    </script>
</body>

</html>
