@extends('layouts.app')

@section('title', 'Katalog Buket - Bloomies')

@section('content')
    <div class="container my-5">
        {{-- Header / Hero selaras Beranda --}}
        <div class="p-4 p-md-5 rounded-4 shadow-sm mb-4" style="background-color: #ffeef4;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h1 class="display-6 fw-bold mb-1" style="color: #2f5a3c;">Katalog Buket 🌸</h1>
                    <p class="text-dark mb-0">
                        Pilih buket favoritmu dan cek detail serta ketersediaan stoknya.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @if (session('user_role') === 'admin')
                        <a href="{{ route('produk.index') }}" class="btn text-white px-3 rounded-3"
                            style="background-color: #4a7c59;">Kelola Produk</a>
                    @else
                        {{-- TODO Dwi Sekar Andini: sesuaikan URL/route pesanan-saya jika sudah pakai named route --}}
                        <a href="{{ url('/pesanan-saya') }}"
                            class="btn bg-white px-3 rounded-3 fw-medium shadow-sm"
                            style="color: #2f5a3c; border: 1px solid #4a7c59;">
                            Pesanan Saya
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Filter & Pencarian --}}
        <form method="GET" action="{{ route('katalog.index') }}" class="row g-2 mb-4">
            <div class="col-md-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-3"
                    placeholder="Cari nama buket, jenis, atau keterangan..."
                    style="border-color: #c9d8cd;">
            </div>
            <div class="col-md-4">
                <select name="jenis" class="form-select rounded-3" style="border-color: #c9d8cd;">
                    <option value="">Semua Jenis Buket</option>
                    @foreach ($jenisList as $jenis)
                        <option value="{{ $jenis }}" @selected(request('jenis') === $jenis)>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn text-white rounded-3" style="background-color: #4a7c59;">Filter</button>
            </div>
        </form>

        {{-- Daftar Kartu Produk --}}
        <div class="row g-4">
            @forelse ($produks as $produk)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        @if (!empty($produk->gambar))
                            <img src="{{ asset('images/' . $produk->gambar) }}" class="card-img-top"
                                alt="{{ $produk->nama_produk }}" style="height: 220px; object-fit: cover;">
                        @endif
                        <div class="card-body d-flex flex-column p-4">
                            <span class="badge rounded-pill align-self-start mb-2 px-3 py-2"
                                style="background-color: #ffeef4; color: #2f5a3c;">
                                {{ $produk->jenis_buket ?: 'Mix' }}
                            </span>
                            <h2 class="h5 fw-bold card-title mb-1" style="color: #2f5a3c;">{{ $produk->nama_produk }}</h2>
                            <p class="fw-bold mb-2" style="color: #b84a6b;">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </p>
                            @if (!empty($produk->keterangan))
                                <p class="text-muted small mb-3">
                                    {{ \Illuminate\Support\Str::limit($produk->keterangan, 90) }}
                                </p>
                            @endif
                            <div class="mt-auto d-flex justify-content-between align-items-center pt-2 gap-2">
                                @if (($produk->stok ?? 0) <= 5)
                                    <span class="badge rounded-pill bg-warning-subtle text-dark border border-warning-subtle px-3 py-2">
                                        Stok menipis: {{ $produk->stok ?? 0 }}
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2"
                                        style="background-color: #eef6f0; color: #2f5a3c;">
                                        Stok: {{ $produk->stok ?? 0 }}
                                    </span>
                                @endif
                                <div class="d-flex gap-1">
                                    <a href="{{ route('katalog.show', $produk->id_produk) }}"
                                        class="btn btn-sm bg-white rounded-3 px-3"
                                        style="color: #2f5a3c; border: 1px solid #4a7c59;">Detail</a>
                                    @if (session('user_role') !== 'admin')
                                        @if (($produk->stok ?? 0) > 0)
                                            {{-- TODO Dwi Sekar Andini: sambungkan ke route/controller pesanan (terima id_produk) --}}
                                            <a href="{{ url('/pesan-buket') . '?' . http_build_query(['id_produk' => $produk->id_produk, 'nama_produk' => $produk->nama_produk, 'harga' => $produk->harga]) }}"
                                                class="btn btn-sm text-white rounded-3 px-3"
                                                style="background-color: #4a7c59;">Pesan</a>
                                        @else
                                            <button type="button" class="btn btn-sm btn-secondary rounded-3 px-3" disabled>
                                                Habis
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="rounded-4 p-4 text-center" style="background-color: #eef6f0; color: #2f5a3c;">
                        Belum ada produk yang cocok dengan filter atau pencarian.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $produks->links() }}
        </div>

        {{-- Banner Request Buket Custom --}}
        @if (session('user_role') !== 'admin')
            @php
                $customUrl = url('/pesan-buket') . '?' . http_build_query([
                    'mode' => 'custom',
                ]);
            @endphp

            <div class="card border-0 shadow-sm rounded-4 mt-4 overflow-hidden" style="background-color: #eef6f0;">
                <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="badge rounded-pill mb-2 px-3 py-2"
                            style="background-color: #ffeef4; color: #b84a6b;">
                            Custom Request
                        </span>
                        <h2 class="h5 fw-bold mb-1" style="color: #2f5a3c;">
                            Mau mix bunga sendiri?
                        </h2>
                        <p class="text-muted small mb-0">
                            Request jenis bunga, warna wrapping, jumlah tangkai, atau kartu ucapan sesuai kebutuhanmu.
                        </p>
                    </div>

                    {{-- TODO Dwi Sekar Andini: sambungkan ke route/form pesanan custom (terima query mode=custom) --}}
                    <a href="{{ $customUrl }}"
                        class="btn text-white rounded-3 px-4 py-2 fw-semibold shadow-sm"
                        style="background-color: #4a7c59;">
                        Request Buket
                    </a>
                </div>
            </div>
        @endif

        {{-- Bar Info Promo selaras Beranda --}}
        <div class="bg-warning-subtle border border-warning-subtle rounded-4 shadow-sm p-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4">
            <div class="text-dark">
                🌸 <strong>Info Promo Bloomies:</strong> Diskon 10% otomatis untuk pembelian minimal 5 buket.
            </div>
            <span class="badge rounded-pill text-white px-3 py-2" style="background-color: #4a7c59;">Min. 5 Buket</span>
        </div>
    </div>
@endsection