@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="form-group mb-4">
        <label for="name" class="form-label fw-bold">
            <i class="fas fa-user me-2"></i>{{ __('Nama Lengkap') }}
        </label>
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Masukkan nama lengkap Anda">

        @error('name')
            <div class="invalid-feedback">
                <i class="fas fa-exclamation-circle me-1"></i>
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="form-group mb-4">
        <label for="email" class="form-label fw-bold">
            <i class="fas fa-envelope me-2"></i>{{ __('Email Address') }}
        </label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="email@example.com">

        @error('email')
            <div class="invalid-feedback">
                <i class="fas fa-exclamation-circle me-1"></i>
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="form-group mb-4">
        <label for="password" class="form-label fw-bold">
            <i class="fas fa-lock me-2"></i>{{ __('Password') }}
        </label>
        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">

        @error('password')
            <div class="invalid-feedback">
                <i class="fas fa-exclamation-circle me-1"></i>
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="form-group mb-4">
        <label for="password-confirm" class="form-label fw-bold">
            <i class="fas fa-lock me-2"></i>{{ __('Konfirmasi Password') }}
        </label>
        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password Anda">
    </div>

    <div class="d-grid gap-3">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fas fa-user-plus me-2"></i>
            {{ __('Daftar Sekarang') }}
        </button>

        <div class="text-center">
            <small class="text-muted">Sudah punya akun?</small>
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="btn btn-link text-success p-0 ms-1 text-decoration-none fw-bold">
                    Masuk Disini
                </a>
            @endif
        </div>
    </div>
</form>

<style>
.form-group {
    position: relative;
}

.form-control {
    padding: 12px 15px 12px 45px;
    border: 2px solid #e3e3e3;
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #27ae60;
    box-shadow: 0 0 0 4px rgba(39, 174, 96, 0.1);
    transform: translateY(-2px);
}

.form-label {
    color: #2c3e50;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
}

.form-label i {
    position: absolute;
    left: 15px;
    top: 43px;
    color: #7f8c8d;
    font-size: 16px;
    z-index: 10;
}

.form-label i.fa-user {
    top: 43px;
}

.form-label i.fa-envelope {
    top: 43px;
}

.form-label i.fa-lock:first-of-type {
    top: 43px;
}

.form-label i.fa-lock:last-of-type {
    top: 43px;
}

.invalid-feedback {
    margin-top: 8px;
    padding: 8px 12px;
    background: linear-gradient(135deg, #ffebee, #ffcdd2);
    border-radius: 8px;
    color: #c62828;
    font-size: 14px;
}

.btn-success {
    background: linear-gradient(135deg, #27ae60, #229954);
    border: none;
    padding: 15px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-success:hover {
    background: linear-gradient(135deg, #229954, #1e8449);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(39, 174, 96, 0.3);
}

.btn-link.text-success:hover {
    color: #229954 !important;
    text-decoration: underline !important;
}

.login-container .logo {
    background: linear-gradient(45deg, #27ae60, #2ecc71);
}
</style>
@endsection
