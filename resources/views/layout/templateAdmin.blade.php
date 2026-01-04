<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SB Admin 2</title>

    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body id="page-top">

<div id="wrapper">

    <!-- SIDEBAR -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion">

        <a class="sidebar-brand d-flex align-items-center justify-content-center"
           href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('tugas.index') : route('shop.index') }}">
            <div class="sidebar-brand-icon">
                <i class="fas fa-store"></i>
            </div>
            <div class="sidebar-brand-text mx-3">RWKD BYDITZ</div>
        </a>

        <hr class="sidebar-divider my-0">

        @auth
            @if(auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('tugas.index') }}">
                        <i class="fas fa-fw fa-box"></i>
                        <span>Produk</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('orders.index') }}">
                        <i class="fas fa-fw fa-shopping-cart"></i>
                        <span>Orders</span>
                    </a>
                </li>
            @endif
        @endauth

        <li class="nav-item">
            <a class="nav-link" href="{{ route('shop.index') }}">
                <i class="fas fa-fw fa-store"></i>
                <span>Shop</span>
            </a>
        </li>

        <hr class="sidebar-divider">
    </ul>
    <!-- END SIDEBAR -->

    <!-- CONTENT -->
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <!-- TOPBAR -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">

                <ul class="navbar-nav ml-auto">

                    <!-- USER DROPDOWN -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown"
                           role="button" data-toggle="dropdown">
                            <span class="mr-2 text-gray-600 small">
                                {{ auth()->check() ? auth()->user()->name : 'Guest' }}
                            </span>
                            <img class="img-profile rounded-circle"
                                 src="{{ asset('assets/img/undraw_profile.svg') }}">
                        </a>

                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">

                            @auth
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>

                                <div class="dropdown-divider"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i>
                                        Logout
                                    </button>
                                </form>
                            @else
                                <a class="dropdown-item" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt fa-sm fa-fw mr-2"></i>
                                    Login
                                </a>

                                <a class="dropdown-item" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus fa-sm fa-fw mr-2"></i>
                                    Register
                                </a>
                            @endauth

                        </div>
                    </li>
                </ul>
            </nav>
            <!-- END TOPBAR -->

            <!-- PAGE CONTENT -->
            <div class="container-fluid">
                @yield('content')
            </div>

        </div>

        <!-- FOOTER -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto text-center">
                <span>&copy; ReworkedByDitz</span>
            </div>
        </footer>
    </div>
</div>

<script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

</body>
</html>
