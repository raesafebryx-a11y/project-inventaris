<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Dashboard') | Sneat Admin</title>

    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />
    
    {{-- Core CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    
    {{-- Vendors CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            
            {{-- Sidebar --}}
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ url('/dashboard') }}" class="app-brand-link">
                        <span class="app-brand-text demo menu-text fw-bolder ms-2 text-uppercase">SNEAT</span>
                    </a>
                </div>

                <div class="menu-inner-shadow"></div>

                <ul class="menu-inner py-1">
                    {{-- Dashboard --}}
                    <li class="menu-item {{ Request::is('dashboard') ? 'active' : '' }}">
                        <a href="{{ url('/dashboard') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-circle"></i>
                            <div>Dashboard</div>
                        </a>
                    </li>

                    <li class="menu-header small text-uppercase"><span class="menu-header-text">Master Data</span></li>
                    
                    {{-- Barang --}}
                    <li class="menu-item {{ Request::is('barang*') ? 'active' : '' }}">
                        <a href="{{ url('/barang') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-box"></i>
                            <div>Data Barang</div>
                        </a>
                    </li>

                    <li class="menu-header small text-uppercase"><span class="menu-header-text">Transaksi Barang</span></li>

                    {{-- Barang Masuk --}}
                    <li class="menu-item {{ Request::is('barangmasuk*') ? 'active' : '' }}">
                        <a href="{{ url('/barangmasuk') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-log-in-circle"></i>
                            <div>Barang Masuk</div>
                        </a>
                    </li>

                    {{-- Barang Keluar --}}
                    <li class="menu-item {{ Request::is('barang-keluar*') ? 'active' : '' }}">
                        <a href="{{ url('/barang-keluar') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-log-out-circle"></i>
                            <div>Barang Keluar</div>
                        </a>
                    </li>

                    <li class="menu-header small text-uppercase"><span class="menu-header-text">Peminjaman</span></li>

                    <li class="menu-item {{ Request::is('peminjaman*') ? 'active' : '' }}">
                        <a href="{{ url('/peminjaman') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-transfer"></i>
                            <div>Peminjaman</div>
                        </a>
                    </li>

                    <li class="menu-item {{ Request::is('pengembalian*') ? 'active' : '' }}">
                        <a href="{{ url('/pengembalian') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-undo"></i>
                            <div>Pengembalian</div>
                        </a>
                    </li>

                    {{-- Logout --}}
                    <li class="menu-header small text-uppercase"><span class="menu-header-text">Akun</span></li>
                    <li class="menu-item">
                        <a class="menu-link text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="menu-icon tf-icons bx bx-power-off"></i>
                            <div>Logout</div>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </aside>
            {{-- End Sidebar --}}

            <div class="layout-page">
                {{-- Content --}}
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>