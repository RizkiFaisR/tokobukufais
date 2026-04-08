<nav class="navbar navbar-expand-lg storefront-nav sticky-top">
    <div class="container py-2 py-lg-3">
        <a class="navbar-brand storefront-brand" href="{{ route('home') }}">
            <span class="storefront-brand-mark"><i class="bi bi-book-half"></i></span>
            <span>BookStore</span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 storefront-nav-links">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">Books</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
            </ul>
            <div class="storefront-actions d-flex align-items-center gap-2 flex-wrap">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary-pill">Admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-primary-pill">Dashboard</a>
                    @endif
                    <a href="{{ route('orders.index') }}" class="btn btn-soft">Pesanan</a>
                    <a href="{{ route('cart.index') }}" class="btn btn-soft">Cart <span class="cart-count">{{ $navCartCount }}</span></a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-pill" type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-soft">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary-pill">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
