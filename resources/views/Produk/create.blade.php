@extends('layouts.app')

@section('title', 'Tambah Produk - Bloomies')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Tambah Produk</h3>
        <a href="{{ url('/produk') }}" class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ url('/produk') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama_produk" class="form-label">Nama Produk</label>
                    <input
                        type="text"
                        id="nama_produk"
                        name="nama_produk"
                        value="{{ old('nama_produk') }}"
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
                        min="0"
                        step="1"
                        value="{{ old('harga') }}"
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
                        min="0"
                        step="1"
                        value="{{ old('stok', 0) }}"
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
                        value="{{ old('gambar') }}"
                        placeholder="Contoh: BungaMawar.jpg"
                        class="form-control @error('gambar') is-invalid @enderror"
                    >
                    <div class="form-text">
                        Isi sesuai nama file yang ada di folder <code>public/images</code> (boleh dikosongkan).
                    </div>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ url('/produk') }}" class="btn btn-outline-secondary">
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="btn text-white"
                        style="background-color: #4a7c59; border-color: #4a7c59;"
                    >
                        Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection