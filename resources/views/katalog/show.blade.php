@extends('layouts.app')

@section('title', $produk->nama_produk . ' - Bloomies')

@section('content')
<div class="container py-4">
    <a href="{{ url('/katalog') }}" class="btn btn-sm btn-outline-secondary mb-3">← Kembali ke Katalog</a>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5">
                <img
                    src="{{ asset('images/' . ($produk->gambar ?: 'BungaMawar.jpg')) }}"
                    alt="{{ $produk->nama_produk }}"
                    class="w-100 h-100"
                    style="min-height: 320px; object-fit: cover;"
                >
            </div>
            <div class="col-md-7">
                <div class="card-body p-4 d-flex flex-column h-100">
                    <span class="badge text-bg-light border align-self-start mb-2">{{ $produk->jenis_buket }}</span>
                    <h1 class="h3 mb-2">{{ $produk->nama_produk }}</h1>
                    <p class="h4 fw-bold mb-3" style="color: #4a7c59;">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </p>

                    <p class="mb-4">
                        Stok:
                        <strong>{{ $produk->stok }}</strong>
                        @if ($produk->stok <= 0)
                            <span class="badge text-bg-danger ms-1">Habis</span>
                        @elseif ($produk->stok <= 5)
                            <span class="badge text-bg-warning ms-1">Stok menipis</span>
                        @else
                            <span class="badge text-bg-success ms-1">Tersedia</span>
                        @endif
                    </p>

                    <div class="mt-auto">
                        @if ($produk->stok > 0)
                            @if (session('user_id'))
                                <a
                                    href="{{ url('/pesan?produk=' . $produk->id_produk) }}"
                                    class="btn text-white px-4"
                                    style="background-color: #4a7c59;"
                                >
                                    Pesan Sekarang
                                </a>
                            @else
                                <a
                                    href="{{ url('/login') }}"
                                    class="btn text-white px-4"
                                    style="background-color: #4a7c59;"
                                >
                                    Login untuk Memesan
                                </a>
                            @endif
                        @else
                            <button class="btn btn-secondary px-4" disabled>Stok Habis</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection