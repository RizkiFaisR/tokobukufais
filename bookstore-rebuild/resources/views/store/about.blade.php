@extends('layouts.app')

@section('content')
<div class="row g-4 align-items-stretch">
    <div class="col-lg-5">
        <div class="info-banner p-4 p-lg-5 h-100">
            <div class="pill bg-transparent border border-light-subtle text-white mb-3">About Us</div>
            <h1 class="section-title mb-3 text-white">BookStore hadir untuk membuat belanja buku terasa lebih dekat dan lebih manusiawi.</h1>
            <p class="text-secondary mb-0">Kami percaya toko buku digital tetap bisa terasa hangat. Karena itu katalog, detail buku, dan proses checkout kami rancang agar nyaman dibuka di desktop maupun mobile.</p>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="soft-card p-4 p-lg-5 h-100">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="icon-badge mb-3">M</div>
                    <h4>Misi Kami</h4>
                    <p class="text-secondary mb-0">Membantu pembaca menemukan buku yang relevan sambil memberi admin kontrol penuh terhadap katalog dan transaksi.</p>
                </div>
                <div class="col-md-6">
                    <div class="icon-badge mb-3">V</div>
                    <h4>Value Kami</h4>
                    <p class="text-secondary mb-0">Tampilan hangat, alur sederhana, dan informasi yang jelas supaya pengguna tidak kebingungan saat berbelanja.</p>
                </div>
                <div class="col-12">
                    <div class="catalog-toolbar p-4">
                    <h4 class="mb-3">Kenapa Memilih BookStore</h4>
                        <div class="row g-3">
                            <div class="col-md-6"><div class="feature-item"><span class="feature-badge">1</span><div><div class="fw-bold">Katalog rapi</div><div class="small text-secondary">Buku tertata per kategori dan mudah dicari.</div></div></div></div>
                            <div class="col-md-6"><div class="feature-item"><span class="feature-badge">2</span><div><div class="fw-bold">Checkout sederhana</div><div class="small text-secondary">User tidak perlu langkah yang membingungkan.</div></div></div></div>
                            <div class="col-md-6"><div class="feature-item"><span class="feature-badge">3</span><div><div class="fw-bold">Admin mudah memantau</div><div class="small text-secondary">Kategori, buku, pesan, dan pesanan ada di satu area.</div></div></div></div>
                            <div class="col-md-6"><div class="feature-item"><span class="feature-badge">4</span><div><div class="fw-bold">Siap presentasi</div><div class="small text-secondary">Desain konsisten dan cocok untuk demo tugas.</div></div></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
