<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'BookStore' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="{{ asset('css/bookhaven.css') }}" rel="stylesheet">
</head>
@php($isAdminArea = request()->routeIs('admin.*'))
@php($isUserDashboard = request()->routeIs('dashboard'))
<body class="{{ $isAdminArea ? 'admin-page' : ($isUserDashboard ? 'user-dashboard-page' : 'store-page') }}">
    <div class="page-shell">
        @if($isAdminArea)
            <div class="admin-shell">
                <div class="row g-0">
                    @include('partials.layouts.admin-sidebar')
                    <main class="col-xl-10 col-lg-9 admin-main p-3 p-lg-4 p-xl-5">
                        @include('partials.layouts.admin-topbar')
                        @include('partials.flash')
                        @yield('content')
                    </main>
                </div>
            </div>
        @elseif($isUserDashboard)
            <main class="container-fluid px-3 px-lg-4 py-4 py-lg-5">
                @include('partials.flash')
                @yield('content')
            </main>
        @else
            @include('partials.layouts.store-nav')
            <main class="container py-4 py-lg-5">
                @include('partials.flash')
                @yield('content')
            </main>
            <footer class="container pb-5 footer-shell">
                <div class="footer-card">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-7">
                            <div class="pill mb-3">BookStore</div>
                            <h3 class="brand-display mb-2">Find the right story, build the right reading mood.</h3>
                            <p class="text-secondary mb-0">BookStore dibangun sebagai aplikasi bookstore modern untuk tugas Junior Web Developer, lengkap dengan role admin dan user, pengelolaan buku, cart, checkout, dan monitoring pesanan.</p>
                        </div>
                        <div class="col-lg-5 text-lg-end">
                            <div class="footer-links d-flex flex-wrap gap-2 justify-content-lg-end">
                                <a href="{{ route('books.index') }}" class="btn btn-soft">Books</a>
                                <a href="{{ route('about') }}" class="btn btn-soft">About</a>
                                <a href="{{ route('contact') }}" class="btn btn-soft">Contact</a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
