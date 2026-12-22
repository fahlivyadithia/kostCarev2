<nav class="navbar navbar-expand-lg sticky-top kc-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ auth()->check() ? route('dashboard') : url('/') }}">
            <span class="kc-brand-mark d-inline-flex align-items-center justify-content-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 3L4 9.5V20C4 20.55 4.45 21 5 21H10V15H14V21H19C19.55 21 20 20.55 20 20V9.5L12 3Z" fill="#FFFFFF" fill-opacity="0.92"/>
                    <path d="M18.5 2.5L19.3 4.7L21.5 5.5L19.3 6.3L18.5 8.5L17.7 6.3L15.5 5.5L17.7 4.7L18.5 2.5Z" fill="#38D39F"/>
                </svg>
            </span>
            <span class="kc-brand-text">
                KOST<span>CARE</span>
            </span>
        </a>

        @auth
            <button class="navbar-toggler border-0 text-white shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#kcMainNavbar" aria-controls="kcMainNavbar" aria-expanded="false" aria-label="Toggle navigasi">
                <i class="bi bi-list fs-3"></i>
            </button>

            <div class="collapse navbar-collapse" id="kcMainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-lg-1">
                    @if(auth()->user()->role === 'mahasiswa')
                        <li class="nav-item">
                            <a class="nav-link kc-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-house-door me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link kc-nav-link {{ request()->routeIs('mahasiswa.services.*') ? 'active' : '' }}" href="{{ route('mahasiswa.services.index') }}">
                                <i class="bi bi-grid me-1"></i> Katalog Layanan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link kc-nav-link {{ request()->routeIs('mahasiswa.orders.*') ? 'active' : '' }}" href="{{ route('mahasiswa.orders.index') }}">
                                <i class="bi bi-receipt me-1"></i> Pesanan Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link kc-nav-link {{ request()->routeIs('mahasiswa.favorites.*') ? 'active' : '' }}" href="{{ route('mahasiswa.favorites.index') }}">
                                <i class="bi bi-heart me-1"></i> Favorit
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link kc-nav-link {{ request()->routeIs('mahasiswa.addresses.*') ? 'active' : '' }}" href="{{ route('mahasiswa.addresses.index') }}">
                                <i class="bi bi-geo-alt me-1"></i> Alamat
                            </a>
                        </li>
                    @elseif(auth()->user()->role === 'cleaner')
                        <li class="nav-item">
                            <a class="nav-link kc-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-house-door me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link kc-nav-link {{ request()->routeIs('cleaner.jobs.*') ? 'active' : '' }}" href="{{ route('cleaner.jobs.index') }}">
                                <i class="bi bi-briefcase me-1"></i> Pekerjaan
                            </a>
                        </li>
                    @elseif(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link kc-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Admin Panel
                            </a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 gap-lg-3 pt-2 pt-lg-0 border-top border-white border-opacity-10 border-lg-0">
                    <div class="d-flex align-items-center gap-2 text-white">
                        @php
                            $initials = collect(explode(' ', auth()->user()->name))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                        @endphp
                        <span class="kc-avatar">{{ $initials ?: 'KC' }}</span>
                        <div class="lh-sm">
                            <div class="fw-semibold small text-white">{{ auth()->user()->name }}</div>
                            <div class="text-white-50" style="font-size: .72rem;">
                                {{ ucfirst(auth()->user()->role) }} · {{ auth()->user()->email }}
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm kc-btn-logout w-100 w-lg-auto">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>
