<style>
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
</style>

<nav class="navbar bottom-nav">
    <div class="container-fluid p-0">
        <ul class="navbar-nav w-100 d-flex flex-row">

            {{-- Agenda --}}
            @hasanyrole('admin|super-admin')
            <li class="nav-item dropup">
                <a class="nav-link dropdown-toggle" href="#" id="agendaDropdown" role="button"
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-calendar-days"></i><br>
                    Agenda
                </a>
                <ul class="dropdown-menu" aria-labelledby="agendaDropdown">
                    <li><a class="dropdown-item" href="{{ route('admin.agenda.index') }}">Dashboard Agenda</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.agendas.rekap') }}">Rekap Absensi</a></li>
                </ul>
            </li>
            @endhasanyrole

            {{-- Berita --}}
            @hasanyrole('penulis|super-admin')
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/berita*') ? 'active' : '' }}" href="/admin/berita">
                    <i class="fas fa-newspaper"></i><br>
                    Berita
                </a>
            </li>
            @endhasanyrole

            {{-- User Management --}}
            @hasanyrole('super-admin')
            <li class="nav-item dropup">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-users"></i><br>
                    Users
                </a>
                <ul class="dropdown-menu" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard User Management</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.role.management') }}">Role Management</a></li>
                </ul>
            </li>
            @endhasanyrole

            {{-- Keuangan --}}
            @hasanyrole('super-admin|finance')
            <li class="nav-item dropup">
                <a class="nav-link dropdown-toggle" href="#" id="financeDropdown" role="button"
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-money-bill"></i><br>
                    Keuangan
                </a>
                
                <ul class="dropdown-menu" aria-labelledby="financeDropdown">
                    <li><a class="dropdown-item" href="{{ route('admin.keuangan.index') }}">Laporan Keuangan</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.keuangan.iuran') }}">Iuran Anggota</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.loan.dashboard.index') }}">Dashboard Koperasi</a></li>
                </ul>
            </li>
            @endhasanyrole

            {{-- Profile --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('info.profile') }}">
                    <i class="fa-solid fa-user"></i><br>
                    Profile
                </a>
            </li>
        </ul>
    </div>
</nav>
