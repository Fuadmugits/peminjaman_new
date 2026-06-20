@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
<div class="auth-logo">
    <div class="logo-icon">
        <i class="bi bi-person-plus-fill"></i>
    </div>
    <h2>Daftar Baru</h2>
    <p>Bergabunglah dengan platform LendSphere</p>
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

<form action="{{ url('/register') }}" method="POST">
    @csrf
    <div class="form-floating-custom">
        <input type="text" class="form-control" id="name" name="name" placeholder="Nama Lengkap" required value="{{ old('name') }}">
        <i class="bi bi-person form-icon"></i>
    </div>

    <div class="form-floating-custom">
        <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required value="{{ old('email') }}">
        <i class="bi bi-envelope form-icon"></i>
    </div>

    <div class="form-floating-custom">
        <input type="password" class="form-control" id="password" name="password" placeholder="Buat Password" required>
        <i class="bi bi-lock form-icon"></i>
    </div>

    <div class="form-floating-custom">
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi Password" required>
        <i class="bi bi-shield-check form-icon"></i>
    </div>

    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="terms" required>
        <label class="form-check-label" for="terms">
            Saya menyetujui syarat & ketentuan berlaku
        </label>
    </div>

    <button type="submit" class="btn-primary-gradient mb-3">
        Daftar Sekarang <i class="bi bi-check-circle ms-1"></i>
    </button>

    <div class="text-center mt-3">
        <span class="text-secondary" style="font-size: 13px;">Sudah punya akun?</span>
        <a href="{{ route('login') }}" class="text-primary-light fw-semibold ms-1" style="font-size: 13px;">Masuk</a>
    </div>
</form>
@endsection
