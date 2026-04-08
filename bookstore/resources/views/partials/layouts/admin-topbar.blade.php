<div class="admin-topbar p-3 p-lg-4 mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div class="admin-search-wrap flex-grow-1">
            <div class="admin-search-box">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control border-0 bg-transparent" value="Search your favourite books" readonly>
            </div>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2 justify-content-lg-end">
            <button class="btn btn-outline-dark btn-sm" type="button"><i class="bi bi-bell me-1"></i> Alerts</button>
            <div class="admin-user-chip">
                <span class="admin-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <div>
                    <div class="fw-bold lh-sm">{{ auth()->user()->name }}</div>
                    <div class="small text-secondary lh-sm">{{ auth()->user()->email }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
