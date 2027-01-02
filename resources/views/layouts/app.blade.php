<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bloomies')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="@yield('body-class', 'bg-light')">

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #4a7c59;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">Bloomies 🌸</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarBloomies">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarBloomies">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    @if (session('user_id'))
                        @if (session('user_role') == 'admin')
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->is('/') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                    href="/">Beranda</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->is('katalog*') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                    href="/katalog">Katalog</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->is('produk*') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                    href="/produk">Produk</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->is('pelanggan*') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                    href="/pelanggan">Pelanggan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->is('transaksi*') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                    href="/transaksi">Transaksi</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->is('riwayat*') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                    href="/riwayat">Riwayat</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->is('/') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                    href="/">Beranda</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->is('katalog*') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                    href="/katalog">Katalog</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->is('pesan') || request()->is('pesan/*') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                    href="/pesan">Pesan Buket</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->is('pesanan-saya*') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                    href="/pesanan-saya">Pesanan Saya</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-3 {{ request()->is('profil*') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                    href="/profil">Profil Saya</a>
                            </li>
                        @endif

                        <li class="nav-item ms-lg-2 d-flex align-items-center gap-2 mt-2 mt-lg-0">
                            <span class="badge rounded-pill text-dark" style="background-color: #ffeef4;">
                                {{ session('user_name') }} ({{ session('user_role') }})
                            </span>
                            <form action="/logout" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link px-3 {{ request()->is('/') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                href="/">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-3 {{ request()->is('katalog*') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                href="/katalog">Katalog</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-3 {{ request()->is('login') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                href="/login">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-3 {{ request()->is('register') ? 'active fw-semibold bg-white bg-opacity-25 rounded-3' : '' }}"
                                href="/register">Register</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>