<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('konten')</title>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <!-- Navbar -->
<nav class="sb-topnav navbar navbar-expand navbar-dark shadow" style="background-color: #ff7f9b;">
    <div class="container-fluid">
        <!-- Branding -->
        <a class="navbar-brand d-flex align-items-center gap-2 fs-4 fw-semibold" href="#">
            <i class="fas fa-cash-register"></i>
            Kasir Yafi
        </a>

        <!-- Spacer -->
        <div class="flex-grow-1"></div        <!-- Navbar Search -->
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
                <input class="form-control" type="text" placeholder="Search..." />
                <button class="btn btn-outline-light" type="button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>

        <ul class="navbar-nav me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user fa-fw"></i>
                    <span class="ms-1">{{ Auth::user()->name ?? 'User' }}</span>
                </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li>
                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>
                </ul>
                
                <!-- form logout harus berada di luar menu dropdown -->
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                    </nav>

    <div id="layoutSidenav">
        <!-- Sidebar -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-light" style="background-color: #f8d7db;" id="sidenavAccordion"> <!-- Lighter Sidebar -->
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="{{ route('dashboard.index') }}"><i class="fas fa-tachometer-alt me-2"></i>Beranda</a>
                        <a class="nav-link" href="{{ route('produk.index') }}"><i class="fas fa-box me-2"></i>Produk</a>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseTransaksi" aria-expanded="false" aria-controls="collapseTransaksi">
                            <i class="fas fa-shopping-cart me-2"></i>Transaksi
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseTransaksi" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="{{ route('penjualan.index') }}">Transaksi Penjualan</a>
                                <a class="nav-link" href="{{ route('detailpenjualan.index') }}">Detail Transaksi</a>
                            </nav>
                        </div>
                        <a class="nav-link" href="{{ route('pelanggan.index') }}"><i class="fas fa-users me-2"></i>Pelanggan</a>
                        <a class="nav-link" href="{{ route('laporan.index') }}"><i class="fas fa-book me-2"></i>Laporan</a>
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <a class="nav-link" href="{{ route('register.index') }}">
                                <i class="fas fa-user-plus me-2"></i>Register
                            </a>
                        @endif

                    </div>
                </div>  
            </nav>
        </div>

        <!-- Content -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4 mt-4">
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="py-4 mt-auto" style="background-color: #f4a1b2; color: #fff;"> <!-- Softer Footer Color -->
                <div class="container-fluid px-4">
                    <div class="d-flex justify-content-between small">
                        <div class="text-muted">&copy; Kasir Yafi 2025</div>
                        <div>
                            <a href="#" class="text-white">Privacy</a>
                            &middot;
                            <a href="#" class="text-white">Terms</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    AOS.init();
    </script>
</body>
</html>
