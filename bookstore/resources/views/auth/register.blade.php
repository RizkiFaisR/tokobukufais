@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="soft-card p-4 p-lg-5">
            <div class="pill mb-3">Registrasi User</div>
            <h1 class="brand-display mb-2">Buat akun baru</h1>
            <p class="text-secondary mb-4">Daftar sebagai pembeli untuk mulai menambahkan buku ke keranjang dan melakukan checkout.</p>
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
                <div class="col-12 d-grid d-sm-flex justify-content-sm-end">
                    <button class="btn btn-success">Daftar Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
