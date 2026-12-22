<nav class="navbar navbar-expand-lg navbar-light sticky-top" style="background-color: transparent;">
    <div class="container">
        <div class="navbar-wrapper bg-white shadow-sm px-4 py-3 w-100 d-flex align-items-center">
            <!-- Logo -->
            <a class="navbar-brand m-0 p-0" href="{{ route('index') }}">
                <img src="{{ asset('frontend') }}/images/logo.png" alt="Logo" class="logo-img" />
            </a>

            <!-- Desktop Menu -->
            <div class="collapse navbar-collapse d-none d-lg-flex justify-content-center flex-grow-1" id="navbarNavDesktop">
                <ul class="navbar-nav menu-links mx-auto mb-0">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}" href="{{ route('index') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about_us') ? 'active' : '' }}" href="{{ route('about_us') }}">About Us</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact_us') ? 'active' : '' }}" href="{{ route('contact_us') }}">Contact Us</a></li>
                    <li class="nav-item"><a class="nav-link openLookupModal" href="javascript:void(0);">Lookup</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">Vehicle</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('alerts.*') ? 'active' : '' }}" href="#" id="alertsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Alerts
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="alertsDropdown">
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('alerts.community') ? 'active' : '' }}" href="javascript:void(0)" id="community-alerts-link">
                                        Community Alerts
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('alerts.index') ? 'active' : '' }}" href="{{ route('alerts.index') }}">
                                        My Alerts
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('alerts.verified') ? 'active' : '' }}" href="{{ route('alerts.verified') }}">
                                        My Verified Alerts
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>

            @auth
                <!-- Logged-in User Section -->
                <div class="d-none d-lg-flex align-items-center ms-auto gap-3">
                    <!-- Wallet -->
                    <div class="d-flex align-items-center border border-info rounded-pill px-3 py-2">
                        <img src="{{ asset('frontend/images/home/wallet-icon.svg') }}" alt="Wallet" class="me-2" style="width: 20px; height: 20px;" />
                        <span class="text-dark fw-bold">${{ number_format($totalWallet ?? 0, 2) }}</span>
                    </div>

                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ Auth::user()->avatar ?? asset('frontend/images/home/avatar.svg') }}" alt="User Avatar" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                            <span class="fw-bold text-dark">{{ Auth::user()->name }}</span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('profile.index') }}">
                                    <i class="fas fa-user me-2 text-info"></i> My Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('setting') }}">
                                    <i class="fas fa-cog me-2 text-info"></i> Settings
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('payouts.index') }}">
                                    <i class="fas fa-money-bill-transfer me-2 text-info"></i> Payouts
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center text-danger" href="{{ route('logout') }}">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            @endauth

            @guest
                <!-- Logged-out User Section -->
                <div class="d-none d-lg-flex align-items-center ms-auto gap-3">
                    <a href="{{ route('login') }}" class="btn btn-dark px-4 py-2 fw-semibold rounded-pill" style="font-size: 15px;">
                        Sign Up
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-dark px-4 py-2 fw-semibold rounded-pill" style="font-size: 15px;">
                        Login
                    </a>
                </div>
            @endguest

            <!-- Mobile Toggler Button -->
            <button class="navbar-toggler d-lg-none border-0 ms-auto" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </div>
</nav>

<!-- Offcanvas Menu for Mobile -->
<div class="offcanvas offcanvas-end d-lg-none" tabindex="-1" id="offcanvasMenu">
    <div class="offcanvas-header border-bottom">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('index') }}">
            <img src="{{ asset('frontend/images/logo.png') }}" alt="Logo" class="me-2" style="height: 40px;">
        </a>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <ul class="navbar-nav mobile-menu">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}" href="{{ route('index') }}">
                    <i class="fas fa-home me-2 text-info"></i> Home
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">
                    <i class="fas fa-tools me-2 text-info"></i> Services
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('about_us') ? 'active' : '' }}" href="{{ route('about_us') }}">
                    <i class="fas fa-info-circle me-2 text-info"></i> About Us
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('contact_us') ? 'active' : '' }}" href="{{ route('contact_us') }}">
                    <i class="fas fa-envelope me-2 text-info"></i> Contact Us
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link cursor-pointer" data-bs-toggle="modal" data-bs-target="#lookupModal">
                    <i class="fas fa-map-marker-alt me-2 text-info"></i> Lookup
                </a>
            </li>

            @auth
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">
                        <i class="fas fa-car me-2 text-info"></i> My Vehicles
                    </a>
                </li>

                <li class="nav-item">
                    <button class="btn w-100 text-start nav-link collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mobileAlertsMenu" aria-expanded="false">
                        <i class="fas fa-bell me-2 text-info"></i> Alerts
                        <i class="fas fa-chevron-down float-end small"></i>
                    </button>
                    <div class="collapse ps-4" id="mobileAlertsMenu">
                        <a class="nav-link {{ request()->routeIs('alerts.community') ? 'active' : '' }}" href="javascript:void(0)" id="community-alerts-link-mobile">
                            Community Alerts
                        </a>
                        <a class="nav-link {{ request()->routeIs('alerts.index') ? 'active' : '' }}" href="{{ route('alerts.index') }}">
                            My Alerts
                        </a>
                        <a class="nav-link {{ request()->routeIs('alerts.verified') ? 'active' : '' }}" href="{{ route('alerts.verified') }}">
                            My Verified Alerts
                        </a>
                    </div>
                </li>

                <li class="nav-item mt-3 border-top pt-3">
                    <div class="d-flex align-items-center border border-info rounded px-3 py-2 mb-2">
                        <img src="{{ asset('frontend/images/home/wallet-icon.svg') }}" alt="Wallet" class="me-2" style="width: 22px; height: 22px;">
                        <span class="fw-bold text-dark">Wallet: ${{ number_format($totalWallet ?? 0, 2) }}</span>
                    </div>

                    <a class="nav-link d-flex align-items-center mb-2" href="{{ route('profile.index') }}">
                        <i class="fas fa-user me-2 text-info"></i> Profile
                    </a>
                    <a class="nav-link d-flex align-items-center mb-2" href="{{ route('setting') }}">
                        <i class="fas fa-cog me-2 text-info"></i> Settings
                    </a>
                    <a class="nav-link d-flex align-items-center mb-2" href="{{ route('payouts.index') }}">
                        <i class="fas fa-money-bill-transfer me-2 text-info"></i> Payouts
                    </a>

                    <a class="nav-link d-flex align-items-center text-danger" href="{{ route('logout') }}">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
            @endauth

            @guest
                <li class="nav-item mt-3">
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt me-2 text-info"></i> Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">
                        <i class="fas fa-user-plus me-2 text-info"></i> Sign Up
                    </a>
                </li>
            @endguest
        </ul>
    </div>
</div>