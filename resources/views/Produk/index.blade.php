@extends('layouts.app')

@section('title', 'Kelola Produk - Bloomies')

@section('content')
@php
    $produkCollection = method_exists($produks, 'getCollection')
        ? $produks->getCollection()
        : collect($produks);
    $totalUnitStok = $totalStok ?? $produkCollection->sum(fn ($p) => (int) ($p->stok ?? 0));
    $stokMenipis = $produkCollection->filter(fn ($p) => ($p->stok ?? 0) <= 5)->count();
    $stokAman = $produkCollection->filter(fn ($p) => ($p->stok ?? 0) > 5)->count();
@endphp

<div class="container my-5">
    {{-- Header / Hero selaras Katalog --}}
    <div class="p-4 p-md-5 rounded-4 shadow-sm mb-4" style="background-color: #ffeef4;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="display-6 fw-bold mb-1" style="color: #2f5a3c;">Kelola Produk 🌸</h1>
                <p class="text-dark mb-0">
                    Atur katalog buket, pantau stok menipis, dan perbarui harga atau deskripsi produk.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a
                    href="{{ route('katalog.index') }}"
                    class="btn bg-white px-3 py-2 rounded-3 fw-medium shadow-sm"
                    style="color: #2f5a3c; border: 1px solid #4a7c59;"
                >
                    Lihat Katalog
                </a>
                <a
                    href="{{ url('/produk/create') }}"
                    class="btn text-white px-3 py-2 rounded-3 fw-medium shadow-sm"
                    style="background-color: #4a7c59; border-color: #4a7c59;"
                >
                    + Tambah Produk
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 px-4 py-3"
            style="background-color: #eef6f0; color: #2f5a3c;" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 px-4 py-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Ringkasan cepat --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="text-muted small">Total Unit Stok</div>
                <div class="h4 fw-bold mb-0" style="color: #2f5a3c;">{{ $totalUnitStok }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="text-muted small">Jenis Stok Menipis (&le; 5)</div>
                <div class="h4 fw-bold mb-0 text-warning-emphasis">{{ $stokMenipis }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="text-muted small">Jenis Stok Aman (&gt; 5)</div>
                <div class="h4 fw-bold mb-0" style="color: #4a7c59;">{{ $stokAman }}</div>
            </div>
        </div>
    </div>

    {{-- Tabel Produk --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0"
                style="--bs-table-border-color: #dbe7df;">
                <thead style="--bs-table-bg: #eef6f0; --bs-table-color: #2f5a3c; border-bottom: 2px solid #c9d8cd;">
                    <tr>
                        <th class="py-3 ps-4" style="width: 105px;">
                            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                style="background-color: #ffffff; color: #2f5a3c; border: 1px solid #c9d8cd;">
                                ID
                            </span>
                        </th>
                        <th class="py-3" style="width: 120px;">
                            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                style="background-color: #ffeef4; color: #b84a6b;">
                                Gambar
                            </span>
                        </th>
                        <th class="py-3">
                            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                style="background-color: #ffffff; color: #2f5a3c; border: 1px solid #c9d8cd;">
                                Nama Produk
                            </span>
                        </th>
                        <th class="py-3" style="width: 140px;">Jenis</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3">Stok</th>
                        <th class="py-3">Keterangan</th>
                        <th class="py-3 pe-4 text-end" style="width: 165px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $produk)
                        <tr>
                            <td class="ps-4 fw-semibold text-muted">{{ $produk->id_produk }}</td>
                            <td>
                                @if($produk->gambar)
                                    <img
                                        src="{{ asset('images/' . $produk->gambar) }}"
                                        alt="{{ $produk->nama_produk }}"
                                        width="58"
                                        height="58"
                                        class="rounded-3 shadow-sm object-fit-cover"
                                    >
                                @else
                                    <div class="rounded-3 d-flex align-items-center justify-content-center small text-muted"
                                        style="width: 58px; height: 58px; background-color: #ffeef4;">
                                        -
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold" style="color: #2f5a3c;">{{ $produk->nama_produk }}</td>
                            <td>
                                <span
                                    class="badge rounded-pill px-3 py-2"
                                    style="background-color: #ffeef4; color: #2f5a3c;"
                                >
                                    {{ $produk->jenis_buket ?: 'Umum' }}
                                </span>
                            </td>
                            <td class="fw-bold text-nowrap" style="color: #b84a6b;">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </td>
                            <td class="text-nowrap">
                                @if(($produk->stok ?? 0) <= 5)
                                    <span class="badge rounded-pill bg-warning-subtle text-dark border border-warning-subtle px-3 py-2">
                                        Stok menipis: {{ $produk->stok }}
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2"
                                        style="background-color: #eef6f0; color: #2f5a3c;">
                                        Stok: {{ $produk->stok }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted small" style="max-width: 300px;">
                                @if($produk->keterangan)
                                    {{ \Illuminate\Support\Str::limit($produk->keterangan, 110) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="pe-4 text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a
                                        href="{{ url('/produk/' . $produk->id_produk . '/edit') }}"
                                        class="btn btn-sm rounded-3 px-3 fw-medium"
                                        style="background-color: #c88a1e; color: #231904; border-color: #b57b16;"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        action="{{ url('/produk/' . $produk->id_produk) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus produk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-sm rounded-3 px-3 text-white fw-medium"
                                            style="background-color: #b84a39; border-color: #a13f30;"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                Belum ada data produk. Klik <strong>+ Tambah Produk</strong> untuk mulai mengisi katalog.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(method_exists($produks, 'links'))
        <div class="mt-4">
            {{ $produks->links() }}
        </div>
    @endif
</div>
@endsection