@extends('layouts.app')

@section('title', 'Login - Bloomies')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4" style="background-color: #ffeef4;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-center mb-1" style="color: #2f5a3c;">Login Bloomies</h4>
                        <p class="text-center text-muted small mb-4">Masuk sebagai Admin atau User</p>

                        @if (session('success'))
                            <div class="alert alert-success py-2 small">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger py-2 small">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="/login" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold" style="color: #2f5a3c;">Email</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold" style="color: #2f5a3c;">Password</label>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn text-white w-100 fw-semibold" style="background-color: #4a7c59;">
                                Login
                            </button>
                        </form>

                        <p class="text-center small mt-3 mb-0">
                            Belum punya akun?
                            <a href="/register" class="fw-semibold text-decoration-none"
                                style="color: #4a7c59;">Daftar di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection