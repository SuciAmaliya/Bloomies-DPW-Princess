@extends('layouts.app')

@section('title', 'Tambah Produk - Bloomies')

@section('content')
<style>
    .bloomies-dropdown-btn {
        background-color: #f4f8f5;
        color: #1f3a28;
        border: 1px solid #4a7c59;
    }

    .bloomies-dropdown-btn:hover,
    .bloomies-dropdown-btn:focus,
    .bloomies-dropdown-btn.show {
        background-color: #ffffff;
        color: #1f3a28;
        border-color: #4a7c59;
        box-shadow: 0 0 0 0.25rem rgba(74, 124, 89, 0.25);
    }

    .bloomies-dropdown-menu {
        --bs-dropdown-link-hover-bg: #4a7c59;
        --bs-dropdown-link-hover-color: #ffffff;
        --bs-dropdown-link-active-bg: #3b6548;
        --bs-dropdown-link-active-color: #ffffff;
        border-color: rgba(74, 124, 89, 0.35);
        width: 100%;
        left: 0;
        right: 0;
        max-height: 220px;
        overflow-y: auto;
        margin-top: 0.25rem;
    }
</style>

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

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="2"
                        maxlength="255"
                        placeholder="Contoh: Buket mawar segar dengan wrapping kraft"
                        class="form-control @error('keterangan') is-invalid @enderror"
                    >{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="gambar" class="form-label">Pilih Gambar Bunga</label>
                    <input type="hidden" id="gambar" name="gambar" value="{{ old('gambar') }}">

                    <div class="dropdown position-relative w-100">
                        <button
                            type="button"
                            id="gambarDropdownBtn"
                            class="btn w-100 d-flex justify-content-between align-items-center text-start bloomies-dropdown-btn @error('gambar') is-invalid @enderror"
                            data-bs-toggle="dropdown"
                            data-bs-display="static"
                            aria-expanded="false"
                        >
                            <span id="gambarDropdownLabel">{{ old('gambar') ?: '-- Tanpa Gambar --' }}</span>
                            <span class="dropdown-toggle"></span>
                        </button>

                        <ul class="dropdown-menu shadow-sm bloomies-dropdown-menu">
                            <li>
                                <button
                                    type="button"
                                    class="dropdown-item gambar-option {{ old('gambar') ? '' : 'active' }}"
                                    data-value=""
                                >
                                    -- Tanpa Gambar --
                                </button>
                            </li>
                            @foreach($daftarGambar ?? [] as $fileGambar)
                                <li>
                                    <button
                                        type="button"
                                        class="dropdown-item gambar-option {{ old('gambar') === $fileGambar ? 'active' : '' }}"
                                        data-value="{{ $fileGambar }}"
                                    >
                                        {{ $fileGambar }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="form-text">
                        Daftar otomatis diambil dari folder <code>public/images</code>.
                    </div>
                    @error('gambar')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <div id="preview-wrap" class="mt-2 d-none align-items-center gap-2">
                        <img
                            id="preview-gambar"
                            src=""
                            alt="Preview Gambar"
                            width="64"
                            height="64"
                            class="rounded object-fit-cover border"
                        >
                        <small id="preview-nama" class="text-muted"></small>
                    </div>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputGambar = document.getElementById('gambar');
    const labelBtn = document.getElementById('gambarDropdownLabel');
    const options = document.querySelectorAll('.gambar-option');
    const wrap = document.getElementById('preview-wrap');
    const img = document.getElementById('preview-gambar');
    const labelPreview = document.getElementById('preview-nama');
    const baseUrl = "{{ asset('images') }}";

    function updatePreview() {
        const val = inputGambar.value;
        if (!val) {
            wrap.classList.add('d-none');
            wrap.classList.remove('d-flex');
            img.src = '';
            labelPreview.textContent = '';
            return;
        }
        img.src = `${baseUrl}/${encodeURIComponent(val)}`;
        labelPreview.textContent = val;
        wrap.classList.remove('d-none');
        wrap.classList.add('d-flex');
    }

    options.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const val = btn.dataset.value || '';
            inputGambar.value = val;
            labelBtn.textContent = val || '-- Tanpa Gambar --';

            options.forEach(item => item.classList.remove('active'));
            btn.classList.add('active');
            updatePreview();
        });
    });

    updatePreview();
});
</script>
@endsection