@extends('layouts.app')

@section('title', 'Kelola Produk - Bloomies')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Kelola Produk</h3>
        <a
            href="{{ url('/produk/create') }}"
            class="btn text-white"
            style="background-color: #4a7c59; border-color: #4a7c59;"
        >
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;">ID</th>
                        <th style="width: 90px;">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Keterangan</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $produk)
                        <tr>
                            <td>{{ $produk->id_produk }}</td>
                            <td>
                                @if($produk->gambar)
                                    <img
                                        src="{{ asset('images/' . $produk->gambar) }}"
                                        alt="{{ $produk->nama_produk }}"
                                        width="64"
                                        height="64"
                                        class="rounded object-fit-cover"
                                    >
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $produk->nama_produk }}</td>
                            <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                            <td>
                                {{ $produk->stok }}
                                @if($produk->stok <= 5)
                                    <span
                                        class="badge ms-1 fw-semibold"
                                        style="background-color: #d99b26; color: #2b1e05;"
                                    >
                                        Stok menipis
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($produk->keterangan)
                                    {{ $produk->keterangan }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a
                                        href="{{ url('/produk/' . $produk->id_produk . '/edit') }}"
                                        class="btn btn-sm fw-medium"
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
                                            class="btn btn-sm text-white fw-medium"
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
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection