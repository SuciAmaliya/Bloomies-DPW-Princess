@extends('layouts.app')

@section('title', 'Beranda - Bloomies')

@section('content')
    <div class="container my-5">

        @if (session('user_id') && session('user_role') == 'admin')
            {{-- Hero Card Pink Pastel (Admin) --}}
            <div class="p-4 p-md-5 rounded-4 shadow-sm text-center mb-4" style="background-color: #ffeef4;">
                <h1 class="display-6 fw-bold mb-2" style="color: #2f5a3c;">Bloomies🌸</h1>
                <p class="lead text-dark mb-4">
                    Dashboard ringkasan penjualan buket bunga (masih data dummy sementara).
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="/transaksi" class="btn text-white px-4 rounded-3" style="background-color: #4a7c59;">+ Input
                        Transaksi</a>
                    <a href="/riwayat" class="btn bg-white px-4 rounded-3"
                        style="color: #2f5a3c; border: 1px solid #4a7c59;">Lihat Riwayat</a>
                </div>
            </div>

            {{-- 3 Kartu Statistik (Khusus Admin) --}}
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background-color: #eef6f0;">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-dark small fw-semibold mb-2">Total Transaksi</p>
                                <h2 class="fw-bold mb-0" style="color: #2f5a3c;">2</h2>
                            </div>
                            <span class="rounded-3 px-2 py-1 fs-4" style="background-color: #dcebe0;">🧾</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background-color: #ffeef4;">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-dark small fw-semibold mb-2">Total Buket Terjual</p>
                                <h2 class="fw-bold mb-0" style="color: #b84a6b;">8</h2>
                            </div>
                            <span class="rounded-3 px-2 py-1 fs-4" style="background-color: #f9d8e5;">🌸</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 bg-success-subtle shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-dark small fw-semibold mb-2">Total Pendapatan</p>
                                <h2 class="fw-bold text-success mb-0">Rp 810.000</h2>
                            </div>
                            <span class="bg-success bg-opacity-25 rounded-3 px-2 py-1 fs-4">👛</span>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- Hero Card Pink Pastel (Tamu & User) --}}
            <div class="p-4 p-md-5 rounded-4 shadow-sm text-center mb-4" style="background-color: #ffeef4;">
                <h1 class="display-6 fw-bold mb-2" style="color: #2f5a3c;">
                    @if (session('user_id'))
                        Halo, {{ session('user_name') }}! 🌸
                    @else
                        Bloomies🌸
                    @endif
                </h1>
                <p class="lead text-dark mb-4">
                    Temukan buket bunga pilihanmu untuk setiap momen spesial.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    @if (session('user_id'))
                        <a href="/katalog" class="btn text-white px-4 rounded-3" style="background-color: #4a7c59;">Lihat
                            Katalog</a>
                        <a href="/pesan" class="btn bg-white px-4 rounded-3"
                            style="color: #2f5a3c; border: 1px solid #4a7c59;">Pesan Buket</a>
                    @else
                        <a href="/katalog" class="btn text-white px-4 rounded-3" style="background-color: #4a7c59;">Lihat
                            Katalog</a>
                        <a href="/login" class="btn bg-white px-4 rounded-3"
                            style="color: #2f5a3c; border: 1px solid #4a7c59;">Login</a>
                        <a href="/register" class="btn bg-white px-4 rounded-3"
                            style="color: #2f5a3c; border: 1px solid #4a7c59;">Register</a>
                    @endif
                </div>
            </div>
        @endif

        {{-- Bar Info Promo (Tampil untuk Semua) --}}
        <div
            class="bg-warning-subtle border border-warning-subtle rounded-4 shadow-sm p-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="text-dark">
                🌸 <strong>Info Promo Bloomies:</strong> Diskon 10% otomatis untuk pembelian minimal 5 buket.
            </div>
            <span class="badge rounded-pill text-white px-3 py-2" style="background-color: #4a7c59;">Min. 5 Buket</span>
        </div>

    </div>
@endsection