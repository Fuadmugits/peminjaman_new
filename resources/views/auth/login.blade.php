@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-logo">
    <div class="logo-icon">
        <i class="bi bi-box-seam-fill"></i>
    </div>
    <h2>LendSphere</h2>
    <p>Sistem Informasi Peminjaman Barang</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger border-0 text-white mb-4" style="background: rgba(239, 68, 68, 0.2); font-size: 13px;">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ url('/login') }}" method="POST">
    @csrf
    <div class="form-floating-custom">
        <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required value="{{ old('email', 'japar@example.com') }}">
        <i class="bi bi-envelope form-icon"></i>
    </div>

    <div class="form-floating-custom">
        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required value="password">
        <i class="bi bi-lock form-icon"></i>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="remember" name="remember" checked>
            <label class="form-check-label" for="remember">
                Ingat Saya
            </label>
        </div>
        <a href="#" class="text-primary-light" style="font-size: 13px;">Lupa Sandi?</a>
    </div>

    <button type="submit" class="btn-primary-gradient mb-3">
        Masuk <i class="bi bi-arrow-right ms-1"></i>
    </button>

    <div class="text-center mt-3">
        <span class="text-secondary" style="font-size: 13px;">Belum punya akun?</span>
        <a href="{{ route('register') }}" class="text-primary-light fw-semibold ms-1" style="font-size: 13px;">Daftar</a>
    </div>
</form>
@endsection
