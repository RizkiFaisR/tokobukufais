@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="auth-showcase">
        <div class="pill mb-3">Welcome Back</div>
        <h1 class="brand-display mb-3">Masuk ke BookStore dan lanjutkan pengalaman membaca.</h1>
        <p class="text-secondary mb-4">Gunakan akun admin untuk mengelola seluruh data bookstore, atau akun user untuk belanja buku dan melihat dashboard pribadi.</p>
        <div class="auth-demo-card">
            <div class="auth-demo-title">Akun Demo</div>
            <div>Admin: <strong>admin@bookhaven.test</strong> / <strong>password123</strong></div>
            <div>User: <strong>user@bookhaven.test</strong> / <strong>password123</strong></div>
        </div>
    </div>

    <div class="auth-form-card">
        <div class="pill mb-3">Login</div>
        <h2 class="mb-2">Masuk ke akun Anda</h2>
        <p class="text-secondary mb-4">Satu langkah lagi untuk masuk ke dashboard dan koleksi buku.</p>
        <form method="POST" action="{{ route('login.attempt') }}" class="row g-3">
            @csrf
            <div class="col-12">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="col-12 form-check ms-1">
                <input type="checkbox" class="form-check-input" name="remember" value="1" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <div class="col-12 d-grid">
                <button class="btn btn-primary-pill">Login</button>
            </div>
            <div class="col-12 text-secondary small">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></div>
        </form>
    </div>
</div>
@endsection
