<!-- Bottom Navigation -->
<nav class="navbar bottom-nav ">
    <div class="container-fluid p-0">
        <ul class="navbar-nav w-100 d-flex flex-row">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('berita.index') ? 'active' : '' }}" href="{{ route('berita.index') }}"><i class="fas fa-home d-block mb-1"></i> Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('info') ? 'active' : '' }}" href="{{ route('info') }}"><i class="fas fa-info-circle d-block mb-1"></i> Info</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('all-users') ? 'active' : '' }}" href="{{ route('all.users') }}"><i class="fas fa-users d-block mb-1"></i>All User</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('info-profile') ? 'active' : '' }}" href="{{ route('info.profile') }}"><i class="fas fa-user d-block mb-1"></i> Account</a>
                </li>
        </ul>
    </div>
</nav>
