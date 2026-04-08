@extends('layouts.app')

@section('content')
<div class="auth-shell auth-shell-register">
    <div class="auth-showcase">
        <div class="pill mb-3">Create Account</div>
        <h1 class="brand-display mb-3">Mulai perjalanan membaca dengan akun baru.</h1>
        <p class="text-secondary mb-4">Setelah daftar, user bisa menambahkan buku ke cart, checkout, dan melihat dashboard dengan tampilan modern.</p>
        <div class="auth-demo-card">
            <div class="auth-demo-title">Keuntungan User</div>
            <div>Pencarian buku lebih cepat</div>
            <div>Add to cart dan checkout langsung</div>
            <div>Dashboard user dan histori pesanan</div>
        </div>
    </div>

    <div class="auth-form-card">
        <div class="pill mb-3">Register</div>
        <h2 class="mb-2">Buat akun baru</h2>
        <p class="text-secondary mb-4">Isi data berikut untuk mulai menggunakan aplikasi BookStore.</p>
        <form method="POST" action="{{ route('register.store') }}" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor HP</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Alamat</label>
                <input type="text" name="address" value="{{ old('address') }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
            <div class="col-12 d-grid">
                <button class="btn btn-primary-pill">Daftar Sekarang</button>
            </div>
            <div class="col-12 text-secondary small">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
        </form>
    </div>
</div>
@endsection
