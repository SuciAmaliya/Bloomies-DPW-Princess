@extends('layouts.app')

@section('title', 'Katalog Buket - Bloomies')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Katalog Buket</h1>
            <p class="text-muted mb-0">Pilih buket favoritmu dari koleksi Bloomies.</p>
        </div>
    </div>

    <form method="GET" action="{{ url('/katalog') }}" class="row g-2 align-items-center mb-4">
        <div class="col-12 col-md-4">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control"
                placeholder="Cari nama buket..."
            >
        </div>
        <div class="col-6 col-md-3">
            <select name="jenis" class="form-select">
                <option value="">Semua Jenis</option>
                @foreach ($jenisList ?? [] as $jenis)
                    @if (!empty($jenis))
                        <option value="{{ $jenis }}" {{ request('jenis') == $jenis ? 'selected' : '' }}>
                            {{ $jenis }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-auto">
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="tersedia"
                    value="1"
                    id="cekTersedia"
                    {{ request()->boolean('tersedia') ? 'checked' : '' }}
                >
                <label class="form-check-label" for="cekTersedia">
                    Stok tersedia saja
                </label>
            </div>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn text-white" style="background-color: #4a7c59;">Cari</button>
            @if (request()->hasAny(['q', 'jenis', 'tersedia']))
                <a href="{{ url('/katalog') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="row g-4">
        @forelse ($produks as $produk)
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <img
                        src="{{ asset('images/' . ($produk->gambar ?: 'BungaMawar.jpg')) }}"
                        class="card-img-top"
                        alt="{{ $produk->nama_produk }}"
                        style="height: 220px; object-fit: cover;"
                    >
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="badge text-bg-light border">{{ $produk->jenis_buket }}</span>
                            @if ($produk->stok <= 0)
                                <span class="badge text-bg-danger">Habis</span>
                            @elseif ($produk->stok <= 5)
                                <span class="badge text-bg-warning">Stok menipis</span>
                            @else
                                <span class="badge text-bg-success">Tersedia</span>
                            @endif
                        </div>

                        <h2 class="h6 card-title mt-2 mb-1">{{ $produk->nama_produk }}</h2>
                        <p class="fw-bold mb-3" style="color: #4a7c59;">
                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </p>

                        <a
                            href="{{ url('/katalog/' . $produk->id_produk) }}"
                            class="btn btn-sm btn-outline-success mt-auto"
                        >
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">
                Buket yang kamu cari belum ditemukan.
            </div>
        @endforelse
    </div>
</div>
@endsection