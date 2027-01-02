@extends('layouts.app')

@section('title', $produk->nama_produk . ' - Bloomies')

@section('content')
    <div class="container my-5">
        {{-- Tombol kembali selaras tema --}}
        <div class="mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="{{ route('katalog.index') }}"
                class="btn bg-white rounded-3 px-3 py-2 fw-medium shadow-sm"
                style="color: #2f5a3c; border: 1px solid #4a7c59;">
                &larr; Kembali ke Katalog
            </a>

            @if (session('user_role') === 'admin')
                <a href="{{ url('/produk/' . $produk->id_produk . '/edit') }}"
                    class="btn text-white rounded-3 px-3 py-2 shadow-sm"
                    style="background-color: #4a7c59;">
                    Edit Produk
                </a>
            @endif
        </div>

        {{-- Card Utama Detail Produk --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="row g-0">
                {{-- Kolom Foto --}}
                <div class="col-lg-6 p-3 p-md-4" style="background-color: #ffeef4;">
                    @if (!empty($produk->gambar))
                        <img src="{{ asset('images/' . $produk->gambar) }}"
                            alt="{{ $produk->nama_produk }}"
                            class="img-fluid rounded-4 w-100 shadow-sm"
                            style="max-height: 460px; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center rounded-4 bg-white text-muted"
                            style="height: 360px;">
                            Tidak ada gambar produk
                        </div>
                    @endif
                </div>

                {{-- Kolom Informasi --}}
                <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center bg-white">
                    <span class="badge rounded-pill align-self-start mb-3 px-3 py-2"
                        style="background-color: #ffeef4; color: #2f5a3c;">
                        {{ $produk->jenis_buket ?: 'Mix' }}
                    </span>

                    <h1 class="h2 fw-bold mb-2" style="color: #2f5a3c;">
                        {{ $produk->nama_produk }}
                    </h1>

                    <p class="fs-4 fw-bold mb-3" style="color: #b84a6b;">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </p>

                    <div class="mb-4">
                        @if (($produk->stok ?? 0) <= 5)
                            <span class="badge rounded-pill bg-warning-subtle text-dark border border-warning-subtle px-3 py-2">
                                Stok: {{ $produk->stok ?? 0 }} &bull; Stok menipis
                            </span>
                        @else
                            <span class="badge rounded-pill px-3 py-2"
                                style="background-color: #eef6f0; color: #2f5a3c;">
                                Stok tersedia: {{ $produk->stok ?? 0 }}
                            </span>
                        @endif
                    </div>

                    <div class="p-3 p-md-4 rounded-4 mb-4" style="background-color: #f8fbf9; border: 1px solid #e1ece4;">
                        <h2 class="h6 fw-bold mb-2" style="color: #2f5a3c;">Keterangan</h2>
                        @if (!empty($produk->keterangan))
                            <p class="text-dark mb-0" style="line-height: 1.7;">
                                {{ $produk->keterangan }}
                            </p>
                        @else
                            <p class="text-muted mb-0">Belum ada keterangan tambahan untuk buket ini.</p>
                        @endif
                    </div>

                    <div class="bg-warning-subtle border border-warning-subtle rounded-4 p-3 small text-dark mb-4">
                        🌸 <strong>Info Promo Bloomies:</strong> Diskon 10% otomatis untuk pembelian minimal 5 buket.
                    </div>

                    {{-- TODO Dwi Sekar Andini: sambungkan ke route/controller pesanan (terima id_produk) --}}
                    @php
                        $stokTersedia = ($produk->stok ?? 0) > 0;
                        $pesanUrl = url('/pesan-buket') . '?' . http_build_query([
                            'id_produk' => $produk->id_produk,
                            'nama_produk' => $produk->nama_produk,
                            'harga' => $produk->harga,
                        ]);
                    @endphp

                    <div class="d-flex flex-wrap gap-2">
                        @if ($stokTersedia)
                            <a href="{{ $pesanUrl }}"
                                class="btn text-white rounded-3 px-4 py-2 fw-semibold shadow-sm"
                                style="background-color: #4a7c59;">
                                Pesan Buket Ini
                            </a>
                        @else
                            <button type="button"
                                class="btn btn-secondary rounded-3 px-4 py-2 fw-semibold"
                                disabled>
                                Stok Habis
                            </button>
                        @endif

                        <a href="{{ url('/pesanan-saya') }}"
                            class="btn bg-white rounded-3 px-3 py-2 fw-medium"
                            style="color: #2f5a3c; border: 1px solid #4a7c59;">
                            Pesanan Saya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection