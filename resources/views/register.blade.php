@extends('layouts.app')

@section('title', 'Register - Bloomies')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm rounded-4" style="background-color: #ffeef4;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-center mb-1" style="color: #2f5a3c;">Daftar Akun</h4>
                        <p class="text-center text-muted small mb-4">Buat akun pelanggan baru di Bloomies</p>

                        <form action="/register" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold" style="color: #2f5a3c;">Nama
                                    Lengkap</label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                    required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold" style="color: #2f5a3c;">Email</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                    required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="no_hp" class="form-label fw-semibold" style="color: #2f5a3c;">No. HP</label>
                                <input type="text" name="no_hp" id="no_hp"
                                    class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}"
                                    required>
                                @error('no_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label fw-semibold" style="color: #2f5a3c;">Alamat</label>
                                <textarea name="alamat" id="alamat" rows="2"
                                    class="form-control @error('alamat') is-invalid @enderror"
                                    required>{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold"
                                    style="color: #2f5a3c;">Password</label>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror" required>
                                <div class="form-text">Minimal 6 karakter.</div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold"
                                    style="color: #2f5a3c;">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control @error('password_confirmation') is-invalid @enderror" required>
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn text-white w-100 fw-semibold"
                                style="background-color: #4a7c59;">
                                Register
                            </button>
                        </form>

                        <p class="text-center small mt-3 mb-0">
                            Sudah punya akun?
                            <a href="/login" class="fw-semibold text-decoration-none" style="color: #4a7c59;">Login di
                                sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection