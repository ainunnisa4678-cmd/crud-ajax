<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('mahasiswa.index') }}">
            <i class="bi bi-mortarboard-fill text-warning me-2"></i>Data Mahasiswa
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mahasiswa.index') ? 'active fw-semibold' : '' }}" href="{{ route('mahasiswa.index') }}">
                        <i class="bi bi-table me-1"></i> CRUD Mahasiswa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('security.lab') ? 'active fw-semibold' : '' }}" href="{{ route('security.lab') }}">
                        <i class="bi bi-shield-check me-1"></i> Pusat Keamanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sql-injection.demo') ? 'active fw-semibold' : '' }}" href="{{ route('sql-injection.demo') }}">
                        <i class="bi bi-bug me-1"></i> Demo SQL Injection
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link text-warning {{ request()->routeIs('admin.panel') ? 'active fw-semibold' : '' }}" href="{{ route('admin.panel') }}">
                                <i class="bi bi-person-lock me-1"></i> Panel Admin
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="badge {{ auth()->user()->isAdmin() ? 'bg-warning text-dark' : 'bg-info text-dark' }}">
                        {{ auth()->user()->name }} ({{ auth()->user()->role->label() }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-warning text-dark fw-semibold">
                        <i class="bi bi-person-plus me-1"></i> Register
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
