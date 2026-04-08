<aside class="col-xl-2 col-lg-3 admin-app-sidebar p-3 p-lg-4">
    <div class="admin-app-brand p-4 mb-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="admin-brand-icon"><i class="bi bi-book-half"></i></span>
        <span class="fw-bold fs-4">BookStore</span>
        </div>
        <div class="small text-white-50">Dashboard buku yang lebih visual, rapi, dan nyaman dipakai setelah login.</div>
    </div>

    <div class="admin-nav-group mb-4">
        <div class="admin-nav-label">Main Menu</div>
        <nav class="d-grid gap-2">
            <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-compass"></i><span>Discover</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><i class="bi bi-grid"></i><span>Category</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}" href="{{ route('admin.books.index') }}"><i class="bi bi-journal-bookmark"></i><span>My Library</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><i class="bi bi-bag-check"></i><span>Orders</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}"><i class="bi bi-chat-left-text"></i><span>Messages</span></a>
        </nav>
    </div>

    <div class="admin-nav-group mb-4">
        <div class="admin-nav-label">Workspace</div>
        <nav class="d-grid gap-2">
            <a class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i><span>Users</span></a>
            <a class="admin-nav-link" href="{{ route('home') }}"><i class="bi bi-house"></i><span>Website</span></a>
        </nav>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-light w-100" type="submit">Logout</button>
    </form>
</aside>
