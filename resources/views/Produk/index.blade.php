@extends('layouts.app')

@section('title', 'Kelola Produk - Bloomies')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Daftar Produk</h1>
        @if (session('user_role') == 'admin')
            <a href="{{ url('/produk/create') }}" class="btn btn-sm text-white" style="background-color: #4a7c59;">
                + Tambah Produk
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ url('/produk') }}" class="row g-2 align-items-center mb-3">
        <div class="col-auto">
            <select name="jenis" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Jenis Buket</option>
                @foreach ($jenisList ?? [] as $jenis)
                    @if (!empty($jenis))
                        <option value="{{ $jenis }}" {{ request('jenis') == $jenis ? 'selected' : '' }}>
                            {{ $jenis }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>
        @if (request()->filled('jenis'))
            <div class="col-auto">
                <a href="{{ url('/produk') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        @endif
    </form>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Jenis Buket</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        @if (session('user_role') == 'admin')
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produks ?? [] as $produk)
                        <tr>
                            <td>{{ $produk->id_produk }}</td>
                            <td>
                                <img
                                    src="{{ asset('images/' . ($produk->gambar ?: 'buket-mawar.jpg')) }}"
                                    alt="{{ $produk->nama_produk }}"
                                    class="rounded"
                                    style="width: 48px; height: 48px; object-fit: cover;"
                                >
                            </td>
                            <td>{{ $produk->nama_produk }}</td>
                            <td>{{ $produk->jenis_buket }}</td>
                            <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                            <td>
                                {{ $produk->stok }}
                                @if ($produk->stok <= 0)
                                    <span class="badge text-bg-danger ms-1">Habis</span>
                                @elseif ($produk->stok <= 5)
                                    <span class="badge text-bg-warning ms-1">Stok menipis</span>
                                @endif
                            </td>
                            @if (session('user_role') == 'admin')
                                <td class="text-end">
                                    <a href="{{ url('/produk/' . $produk->id_produk . '/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ url('/produk/' . $produk->id_produk) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ session('user_role') == 'admin' ? 7 : 6 }}" class="text-center py-4 text-muted">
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