@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="soft-card p-4 p-lg-5">
            <div class="pill mb-3">Login User/Admin</div>
            <h1 class="brand-display mb-2">Masuk ke akun Anda</h1>
            <p class="text-secondary mb-4">Gunakan akun admin untuk mengelola data, atau akun user untuk berbelanja buku.</p>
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
                    <button class="btn btn-success">Login</button>
                </div>
            </form>
            <div class="catalog-toolbar p-3 mt-4 small text-secondary">
                Demo admin: <strong>admin@bookhaven.test</strong> / <strong>password123</strong><br>
                Demo user: <strong>user@bookhaven.test</strong> / <strong>password123</strong>
            </div>
        </div>
    </div>
</div>
@endsection
