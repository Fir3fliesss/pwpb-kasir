@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="form-group mb-4">
        <label for="email" class="form-label fw-bold">
            <i class="fas fa-envelope me-2"></i>{{ __('Email Address') }}
        </label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="email@example.com">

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
        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Masukkan password Anda">

        @error('password')
            <div class="invalid-feedback">
                <i class="fas fa-exclamation-circle me-1"></i>
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="form-group mb-4 d-flex justify-content-between align-items-center">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">
                {{ __('Ingat Saya') }}
            </label>
        </div>
    </div>

    <div class="d-grid gap-3">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-sign-in-alt me-2"></i>
            {{ __('Masuk') }}
        </button>

        <div class="text-center">
            <small class="text-muted">Belum punya akun?</small>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-link text-primary p-0 ms-1 text-decoration-none fw-bold">
                    Daftar Sekarang
                </a>
            @endif
        </div>

        @if (Route::has('password.request'))
            <div class="text-center">
                <a href="{{ route('password.request') }}" class="text-decoration-none text-muted">
                    <small><i class="fas fa-key me-1"></i>{{ __('Lupa Password?') }}</small>
                </a>
            </div>
        @endif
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
    border-color: #3498db;
    box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.1);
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

.invalid-feedback {
    margin-top: 8px;
    padding: 8px 12px;
    background: linear-gradient(135deg, #ffebee, #ffcdd2);
    border-radius: 8px;
    color: #c62828;
    font-size: 14px;
}

.form-check-input:checked {
    background-color: #3498db;
    border-color: #3498db;
}

.btn-primary {
    background: linear-gradient(135deg, #3498db, #2980b9);
    border: none;
    padding: 15px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2980b9, #21618c);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
}
</style>
@endsection
