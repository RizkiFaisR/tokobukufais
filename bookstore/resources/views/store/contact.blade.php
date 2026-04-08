@extends('layouts.app')

@section('content')
<div class="row g-4 align-items-stretch">
    <div class="col-lg-5">
        <div class="info-banner p-4 p-lg-5 h-100">
            <div class="pill bg-transparent border border-light-subtle text-white mb-3">Contact to Admin</div>
            <h1 class="section-title text-white mb-3">Ada pertanyaan soal buku, pesanan, atau pengiriman?</h1>
            <p class="text-secondary mb-4">Kirim pesan langsung ke admin dan simpan pertanyaanmu ke sistem supaya bisa dipantau dari dashboard.</p>
            <div class="feature-list">
                <div class="feature-item"><span class="feature-badge bg-white text-dark">A</span><div><div class="fw-bold text-white">Respons cepat</div><div class="small text-secondary">Pertanyaan masuk langsung ke panel admin.</div></div></div>
                <div class="feature-item"><span class="feature-badge bg-white text-dark">B</span><div><div class="fw-bold text-white">Cocok untuk demo fitur</div><div class="small text-secondary">Menunjukkan alur komunikasi user ke admin.</div></div></div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="soft-card p-4 p-lg-5 h-100">
            <h3 class="mb-4">Form Pesan</h3>
            <form method="POST" action="{{ route('contact.send') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Subjek</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Pesan</label>
                    <textarea name="message" rows="6" class="form-control">{{ old('message') }}</textarea>
                </div>
                <div class="col-12 d-grid d-sm-flex justify-content-sm-end">
                    <button class="btn btn-success">Kirim Pesan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
