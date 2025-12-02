<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PWPB - Kasir Online</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Font Awesome (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Custom Bento CSS -->
    <link href="{{ asset('css/bento.css') }}" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/js/app.js', 'resources/sass/app.scss'])
</head>
<body>
    <div id="app">
        @auth
        <nav class="navbar navbar-expand-md navbar-light navbar-glass sticky-top mb-4">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                    <i class="fas fa-store me-2"></i>
                    NexusPOS
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle fw-semibold d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                <div class="me-2">
                                    <i class="fas fa-user-circle fa-lg"></i>
                                </div>
                                {{ Auth::user()->name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-end glass-panel border-0 shadow-lg" style="min-width: 250px;" aria-labelledby="navbarDropdown">
                                <div class="dropdown-header bg-light bg-opacity-50 rounded-top">
                                    <small class="text-muted d-block mb-1">Signed in as</small>
                                    <strong class="text-dark">{{ Auth::user()->name }}</strong>
                                    <small class="text-muted d-block mt-1">{{ Auth::user()->email }}</small>
                                </div>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item d-flex align-items-center py-2" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt me-2 text-danger"></i>
                                    <span>{{ __('Logout') }}</span>
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            <div class="container">
                <div class="row mb-4">
                    <div class="col-12 d-flex flex-wrap gap-2 justify-content-center justify-content-md-start">
                        <a href="{{ route('home')}}" wire:navigate class="btn-glass {{ request()->routeIs('home') ? 'active' : '' }}">
                            <i class="fas fa-home me-2"></i> Beranda
                        </a>
                        <a href="{{ route('user')}}" wire:navigate class="btn-glass {{ request()->routeIs('user') ? 'active' : '' }}">
                            <i class="fas fa-users me-2"></i> Pengguna
                        </a>
                        <a href="{{ route('produk')}}" wire:navigate class="btn-glass {{ request()->routeIs('produk') ? 'active' : '' }}">
                            <i class="fas fa-box me-2"></i> Produk
                        </a>
                        <a href="{{ route('transaksi')}}" wire:navigate class="btn-glass {{ request()->routeIs('transaksi') ? 'active' : '' }}">
                            <i class="fas fa-cash-register me-2"></i> Transaksi
                        </a>
                        <a href="{{ route('laporan')}}" wire:navigate class="btn-glass {{ request()->routeIs('laporan') ? 'active' : '' }}">
                            <i class="fas fa-file-lines me-2"></i> Laporan
                        </a>
                    </div>
                </div>

                <!-- Content -->
                <div class="row">
                    <div class="col-12">
                        @yield('content')
                    </div>
                </div>
            </div>
        </main>
        @endauth

        @guest
        <main class="d-flex align-items-center min-vh-100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-7 col-xl-6">
                        <div class="login-container shadow-lg">
                            <div class="logo-section">
                                <div class="logo">
                                    <i class="fas fa-cash-register"></i>
                                </div>
                                <h3 class="mb-2">NEXUS POS</h3>
                                <p class="text-muted">Aplikasi Kasir Modern & Profesional</p>
                            </div>
                            @yield('content')
                        </div>
                    </div>
                </div>
            </div>
        </main>
        @endguest
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        document.addEventListener('livewire:navigated', () => {
            // Re-initialize Bootstrap Dropdowns
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl)
            });
        });
    </script>
</body>
</html>
