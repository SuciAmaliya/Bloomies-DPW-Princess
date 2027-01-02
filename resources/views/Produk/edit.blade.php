@extends('layouts.app')

@section('title', 'Edit Produk - Bloomies')

@section('content')
@php
    $gambarAwal = old('gambar', $produk->gambar);
    $daftarGambar = $daftarGambar ?? [];
    if ($gambarAwal && !in_array($gambarAwal, $daftarGambar, true)) {
        $daftarGambar[] = $gambarAwal;
    }

    $jenisAwal = old('jenis_buket', $produk->jenis_buket);
    $jenisCollection = collect($jenisList ?? [])
        ->filter(fn ($item) => filled($item))
        ->values();
    $presetJenis = ['Mawar', 'Tulip', 'Lily', 'Matahari', 'Lavender', 'Mix', 'Anggrek'];
@endphp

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
                            <label for="jenis_buket" class="form-label">Jenis Buket</label>
                            <input
                                type="text"
                                id="jenis_buket"
                                name="jenis_buket"
                                maxlength="50"
                                value="{{ $jenisAwal }}"
                                placeholder="Pilih cepat di bawah atau ketik manual (mis. Anggrek)"
                                class="form-control @error('jenis_buket') is-invalid @enderror"
                            >

                            <div class="dropdown position-relative w-100 mt-2">
                                <button
                                    type="button"
                                    id="jenisDropdownBtn"
                                    class="btn btn-sm w-100 d-flex justify-content-between align-items-center text-start bloomies-dropdown-btn"
                                    data-bs-toggle="dropdown"
                                    data-bs-display="static"
                                    aria-expanded="false"
                                >
                                    <span id="jenisDropdownLabel">{{ $jenisAwal ?: 'Pilih jenis cepat...' }}</span>
                                    <span class="dropdown-toggle"></span>
                                </button>

                                <ul class="dropdown-menu shadow-sm bloomies-dropdown-menu">
                                    @foreach ($jenisCollection as $jenis)
                                        <li>
                                            <button
                                                type="button"
                                                class="dropdown-item jenis-option {{ $jenisAwal === $jenis ? 'active' : '' }}"
                                                data-value="{{ $jenis }}"
                                            >
                                                {{ $jenis }}
                                            </button>
                                        </li>
                                    @endforeach

                                    @foreach ($presetJenis as $preset)
                                        @unless ($jenisCollection->contains(fn ($item) => strcasecmp($item, $preset) === 0))
                                            <li>
                                                <button
                                                    type="button"
                                                    class="dropdown-item jenis-option {{ $jenisAwal === $preset ? 'active' : '' }}"
                                                    data-value="{{ $preset }}"
                                                >
                                                    {{ $preset }}
                                                </button>
                                            </li>
                                        @endunless
                                    @endforeach

                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <button
                                            type="button"
                                            class="dropdown-item jenis-option fw-semibold"
                                            data-manual="1"
                                        >
                                            + Ketik manual...
                                        </button>
                                    </li>
                                </ul>
                            </div>

                            <div class="form-text">
                                Bisa pakai jenis yang sudah ada atau ketik nama baru (mis. <code>Anggrek</code>) tanpa diubah otomatis.
                            </div>
                            @error('jenis_buket')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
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

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea
                                id="keterangan"
                                name="keterangan"
                                rows="2"
                                maxlength="255"
                                placeholder="Contoh: Buket mawar segar dengan wrapping kraft"
                                class="form-control @error('keterangan') is-invalid @enderror"
                            >{{ old('keterangan', $produk->keterangan) }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="gambar" class="form-label">Pilih Gambar Bunga</label>
                            <input type="hidden" id="gambar" name="gambar" value="{{ $gambarAwal }}">

                            <div class="dropdown position-relative w-100">
                                <button
                                    type="button"
                                    id="gambarDropdownBtn"
                                    class="btn w-100 d-flex justify-content-between align-items-center text-start bloomies-dropdown-btn @error('gambar') is-invalid @enderror"
                                    data-bs-toggle="dropdown"
                                    data-bs-display="static"
                                    aria-expanded="false"
                                >
                                    <span id="gambarDropdownLabel">{{ $gambarAwal ?: '-- Tanpa Gambar --' }}</span>
                                    <span class="dropdown-toggle"></span>
                                </button>

                                <ul class="dropdown-menu shadow-sm bloomies-dropdown-menu">
                                    <li>
                                        <button
                                            type="button"
                                            class="dropdown-item gambar-option {{ $gambarAwal ? '' : 'active' }}"
                                            data-value=""
                                        >
                                            -- Tanpa Gambar --
                                        </button>
                                    </li>
                                    @foreach ($daftarGambar as $fileGambar)
                                        <li>
                                            <button
                                                type="button"
                                                class="dropdown-item gambar-option {{ $gambarAwal === $fileGambar ? 'active' : '' }}"
                                                data-value="{{ $fileGambar }}"
                                            >
                                                {{ $fileGambar }}
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="form-text">
                                Daftar otomatis diambil dari folder <code>public/images</code>. Pilih <code>-- Tanpa Gambar --</code> jika ingin mengosongkan.
                            </div>
                            @error('gambar')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            <div
                                id="preview-wrap"
                                class="mt-2 {{ $gambarAwal ? 'd-flex' : 'd-none' }} align-items-center gap-2"
                            >
                                <img
                                    id="preview-gambar"
                                    src="{{ $gambarAwal ? asset('images/' . $gambarAwal) : '' }}"
                                    alt="{{ $produk->nama_produk }}"
                                    width="64"
                                    height="64"
                                    class="rounded object-fit-cover border"
                                >
                                <small id="preview-nama" class="text-muted">
                                    @if ($gambarAwal)
                                        Gambar saat ini: <code>{{ $gambarAwal }}</code>
                                    @endif
                                </small>
                            </div>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Dropdown & input bebas jenis_buket
    const inputJenis = document.getElementById('jenis_buket');
    const labelJenisBtn = document.getElementById('jenisDropdownLabel');
    const jenisOptions = document.querySelectorAll('.jenis-option');

    function syncJenisActive() {
        const current = (inputJenis.value || '').trim().toLowerCase();
        jenisOptions.forEach(function (item) {
            if (item.dataset.manual === '1') return;
            const val = (item.dataset.value || '').trim().toLowerCase();
            item.classList.toggle('active', current !== '' && current === val);
        });
    }

    jenisOptions.forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (btn.dataset.manual === '1') {
                labelJenisBtn.textContent = 'Mode ketik manual';
                inputJenis.focus();
                return;
            }

            const val = btn.dataset.value || '';
            inputJenis.value = val;
            labelJenisBtn.textContent = val || 'Pilih jenis cepat...';
            syncJenisActive();
        });
    });

    inputJenis.addEventListener('input', function () {
        const val = inputJenis.value.trim();
        labelJenisBtn.textContent = val || 'Pilih jenis cepat...';
        syncJenisActive();
    });

    syncJenisActive();

    // Dropdown & preview gambar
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
        labelPreview.innerHTML = `Gambar saat ini: <code>${val}</code>`;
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