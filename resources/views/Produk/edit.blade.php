@extends('layouts.app')

@section('title', 'Edit Produk - Bloomies')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Edit Produk</h1>
                <a href="{{ url('/produk') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ url('/produk/' . $produk->id_produk) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <input
                                type="text"
                                id="nama_produk"
                                name="nama_produk"
                                value="{{ old('nama_produk', $produk->nama_produk) }}"
                                class="form-control @error('nama_produk') is-invalid @enderror"
                                required
                            >
                            @error('nama_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input
                                type="number"
                                id="harga"
                                name="harga"
                                value="{{ old('harga', $produk->harga) }}"
                                min="0"
                                step="1"
                                class="form-control @error('harga') is-invalid @enderror"
                                required
                            >
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input
                                type="number"
                                id="stok"
                                name="stok"
                                value="{{ old('stok', $produk->stok) }}"
                                min="0"
                                step="1"
                                class="form-control @error('stok') is-invalid @enderror"
                                required
                            >
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="gambar" class="form-label">Nama File Gambar</label>
                            <input
                                type="text"
                                id="gambar"
                                name="gambar"
                                value="{{ old('gambar', $produk->gambar) }}"
                                placeholder="Contoh: BungaMawar.jpg"
                                class="form-control @error('gambar') is-invalid @enderror"
                            >
                            <div class="form-text">
                                Isi sesuai nama file di folder <code>public/images</code>, atau kosongkan jika tidak ingin mengubah.
                            </div>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($produk->gambar)
                                <div class="mt-2 d-flex align-items-center gap-2">
                                    <img
                                        src="{{ asset('images/' . $produk->gambar) }}"
                                        alt="{{ $produk->nama_produk }}"
                                        width="64"
                                        height="64"
                                        class="rounded object-fit-cover border"
                                    >
                                    <small class="text-muted">Gambar saat ini: <code>{{ $produk->gambar }}</code></small>
                                </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ url('/produk') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn text-white" style="background-color: #4a7c59;">
                                Update Produk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection