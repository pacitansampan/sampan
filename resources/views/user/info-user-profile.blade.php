<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INSAN MUSIC PACITAN</title>
    <!-- Bootstrap 5 CSS -->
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

    <style>
        .hover-overlay:hover {
            opacity: 1 !important;
            cursor: pointer;
            transition: opacity 0.3s ease;
        }
    </style>
</head>

<body>
    <div class="main-wrapper">

        <div class="container">
            <!-- Header -->
            <div class="header text-center pt-4 pb-5">
                <h1>Status Keanggotaan</h1>
            </div>

            <!-- Content Box -->
            <div class="content-box ">
                <div class="container">
                    <!-- Profile Header -->
                    <div class="profile-header d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h4 class="mb-1">Hi, {{ Auth::user()->name }} |
                                @if (Auth::user()->points < 100)
                                    <span class="badge-bronze">BRONZE</span>
                                @elseif (Auth::user()->points < 200)
                                    <span class="badge-silver">SILVER</span>
                                @elseif (Auth::user()->points < 300)
                                    <span class="badge-gold">GOLD</span>
                                @elseif (Auth::user()->points < 500)
                                    <span class="badge-platinum">PLATINUM</span>
                                @else
                                    <span class="badge-diamond">DIAMOND</span>
                                @endif
                            </h4>
                            <p class="mb-0">ID. {{ Auth::user()->uid }}</p>
                            <h5 class="mb-1">{{ Auth::user()->points }} Points </h5>
                        </div>
                        <div class="position-relative d-inline-block" style="width: 100px; height: 100px;">
                            <!-- Avatar -->
                            <img id="avatar-preview"
                                src="{{ asset(Auth::user()->avatar ? Auth::user()->avatar : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name)) }}"
                                alt="Avatar" class="rounded-circle border shadow"
                                style="width: 100px; height: 100px; object-fit: cover;">



                            <!-- Overlay upload -->
                            <label for="avatar-upload"
                                class="position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center bg-dark bg-opacity-50 rounded-circle opacity-0 hover-overlay">
                                <i class="bi bi-camera text-white fs-4"></i>
                            </label>

                            <!-- Hidden file input -->
                            <input type="file" id="avatar-upload" class="d-none" accept="image/*">
                        </div>
                    </div>

                    <div class="row g-3 mb-4 justify-content-center">
                        <div class="col-6 col-md-3">
                            <div class="stat-card text-white p-3 rounded shadow-sm" style="background-color: #28a745;">
                                <div class="stat-number">{{ $activeSessions }}</div>
                                <div class="stat-label">Online Members</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-card text-white p-3 rounded shadow-sm" style="background-color: #17a2b8;">
                                <div class="stat-number">
                                    {{-- ambil data count schedule yang sudah relasi dengan user sesuai user yang login  --}}
                                    {{ \App\Models\schedule::where('broadcast_date', '>=', now())->where('user_id', auth()->id())->count() }}
                                </div>
                                <div class="stat-label">Agenda {{ Auth::user()->name }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-card text-dark p-3 rounded shadow-sm" style="background-color: #ffc107;">
                                <div class="stat-number">{{ $userInactive }}</div>
                                <div class="stat-label">Inactive Members</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-card text-white p-3 rounded shadow-sm" style="background-color: #007bff;">
                                <div class="stat-number">{{ $userTotal }}</div>
                                <div class="stat-label">Total Members</div>
                            </div>
                        </div>

                        {{-- alert success kasih x untuk close --}}
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Menu Items -->
                        <div class="mb-4">
                            <h5 class="mb-3">Umum</h5>
                            <div class="menu-card d-flex align-items-center">
                                <div class="menu-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="flex-grow-1 menu-text">
                                    Profil Saya
                                </div>
                                <div class="menu-arrow">
                                    <a href="{{ route('profile.detail') }}">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>

                                </div>
                            </div>

                            <div class="menu-card d-flex align-items-center">
                                <div class="menu-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="flex-grow-1 menu-text">
                                    Halaman Kerja
                                </div>
                                <div class="menu-arrow">
                                    @if (auth()->user()->hasRole('super-admin'))
                                        <a href="/admin">
                                            <strong
                                                class="text-danger">{{ Auth::user()->roles->pluck('name')->first() }}</strong>
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @elseif (auth()->user()->hasRole('admin'))
                                        <a href="/admin/agenda">
                                            <strong
                                                class="text-danger">{{ Auth::user()->roles->pluck('name')->first() }}</strong>
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @elseif (auth()->user()->hasRole('penulis'))
                                        <a href="/admin/berita">
                                            <strong
                                                class="text-danger">{{ Auth::user()->roles->pluck('name')->first() }}</strong>
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @elseif (auth()->user()->hasRole('finance'))
                                        <a href="/admin/keuangan">
                                            <strong
                                                class="text-danger">{{ Auth::user()->roles->pluck('name')->first() }}</strong>
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @else
                                        <a href="/info-profile">
                                            <strong
                                                class="text-danger">{{ Auth::user()->roles->pluck('name')->first() }}</strong>
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="menu-card d-flex align-items-center">
                                <div class="menu-icon">
                                    <i class="fas fa-lock"></i>
                                </div>
                                <div class="flex-grow-1 menu-text">
                                    Ganti Password
                                </div>
                                <div class="menu-arrow">
                                    <a href="{{ route('profile.password') }}">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="menu-card d-flex align-items-center">
                                <div class="menu-icon">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <div class="flex-grow-1 menu-text">
                                    Lihat Kartu Tanda Anggota
                                </div>
                                <div class="menu-arrow">
                                    <a href="{{ route('profile.kta') }}">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </div>
                            </div>

                        </div>



                        <div class="mb-4">
                            <h5 class="mb-3">Activity</h5>
                            <div class="menu-card d-flex align-items-center">
                                <div class="menu-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="flex-grow-1 menu-text">
                                    Status Keanggotaan
                                </div>
                                <div class="menu-arrow">
                                    {{-- //badge pill --}}
                                    <span class="badge bg-primary">{{ Auth::user()->status }}</span>

                                </div>
                            </div>

                            <div class="menu-card d-flex align-items-center">
                                <div class="menu-icon">
                                    <i class="fa-solid fa-sack-dollar"></i>
                                </div>
                                <div class="flex-grow-1 menu-text">
                                    Halaman Iuran Bulanan <br>
                                    @if (Auth::user()->iurans()->where('jatuh_tempo', '<=', now())->where('status_pembayaran', 'belum bayar')->count() == 0)
                                        @if (Auth::user()->iurans()->where('jatuh_tempo', '>=', now())->where('status_pembayaran', 'belum bayar')->count() > 0)
                                            <span class="badge bg-danger">Belum Dibayar - bulan ini</span>
                                        @else
                                            <span class="badge bg-success">Iuran Telah Dibayarkan</span>
                                        @endif
                                    @else
                                        <span class="badge bg-danger">Belum Dibayar -
                                            {{ Auth::user()->iurans()->where('jatuh_tempo', '<=', now())->where('status_pembayaran', 'belum bayar')->count() }}x
                                            Iuran</span>
                                    @endif
                                </div>

                                {{-- ambil berapa banyak yang jatuh tempo table iuran tulisannya ada count iuran tidak terbayarkan --}}
                                <div class="menu-arrow">
                                    <a href="{{ route('profile.iuran-index') }}">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="menu-card d-flex align-items-center">
                                <div class="menu-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="flex-grow-1 menu-text">
                                    Absensi & Agenda Saya
                                </div>

                                {{-- ambil berapa banyak yang jatuh tempo table iuran tulisannya ada count iuran tidak terbayarkan --}}
                                <div class="menu-arrow">
                                    <a href="{{ route('profile.schedule') }}">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </div>
                            </div>

                            {{-- loan --}}
                            <div class="menu-card d-flex align-items-center">
                                <div class="menu-icon">
                                    <i class="fa-solid fa-sack-dollar"></i>
                                </div>
                                <div class="flex-grow-1 menu-text">
                                    Pengajuan Pinjaman
                                </div>

                                {{-- ambil berapa banyak yang jatuh tempo table iuran tulisannya ada count iuran tidak terbayarkan --}}
                                <div class="menu-arrow">
                                    <a href="{{ route('profile.loan-index') }}">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </div>
                            </div>


                            {{-- // menu logout --}}
                            <div class="menu-card d-flex align-items-center">
                                <div class="menu-icon">
                                    <i class="fas fa-sign-out-alt"></i>
                                </div>
                                <div class="flex-grow-1 menu-text">
                                    {{-- klik langsung user logout --}}
                                    <a href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Keluar
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        class="d-none">
                                        @csrf
                                    </form>
                                </div>
                                <div class="menu-arrow">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            @include('layouts.navbar')

        </div>


        <!-- Bootstrap 5 JS Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            const toggle = document.getElementById("toggleNotification");

            toggle.addEventListener("change", function() {
                if (this.checked) {
                    // User mengaktifkan notifikasi
                    if (Notification.permission === "granted") {
                        alert("Notifikasi diizinkan ✅");
                    } else if (Notification.permission !== "denied") {
                        Notification.requestPermission().then(permission => {
                            if (permission === "granted") {
                                alert("Notifikasi diaktifkan ✅");
                            } else {
                                alert("User menolak notifikasi ❌");
                                this.checked = false; // otomatis nonaktif kalau ditolak
                            }
                        });
                    }
                } else {
                    // User mematikan toggle
                    alert("Notifikasi dimatikan ❌");
                }
            });
        </script>

        <script>
            document.getElementById('avatar-upload').addEventListener('change', function() {
                let formData = new FormData();
                formData.append('avatar', this.files[0]);

                fetch("{{ route('profile.avatar') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // update preview tanpa reload
                            document.getElementById('avatar-preview').src = data.avatar;
                        } else {
                            alert("Upload gagal!");
                        }
                    })
                    .catch(err => console.error(err));
            });
        </script>

        <script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" async=""></script>
        <script>
            window.OneSignal = window.OneSignal || [];
            OneSignal.push(function() {
                OneSignal.init({
                    appId: "14a897b2-6b24-47ce-a4f1-e0075cae8cde",
                });

                // Tunggu sampai subscription siap
                OneSignal.on('subscriptionChange', function(isSubscribed) {
                    if (isSubscribed) {
                        OneSignal.getUserId().then(function(playerId) {
                            console.log("OneSignal Player ID:", playerId);

                            if (playerId) {
                                // kirim ke backend Laravel
                                fetch("{{ route('save-fcm-token') }}", {
                                        method: "POST",
                                        headers: {
                                            "Content-Type": "application/json",
                                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                        },
                                        body: JSON.stringify({
                                            fcm_token: playerId // simpan ke kolom fcm_token
                                        })
                                    })
                                    .then(res => res.json())
                                    .then(data => console.log("Token saved:", data))
                                    .catch(err => console.error("Error saving token:", err));
                            }
                        });
                    }
                });
            });
        </script>




</body>

</html>
