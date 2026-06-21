<aside class="collapse d-md-block sidebar-wrapper border-end flex-shrink-0" id="sidebarMenu" style="width: 260px; background-color: var(--color-primary); border-color: rgba(194, 159, 76, 0.15) !important;">
    <div class="sidebar-sticky py-4">
        <!-- Logo Branding -->
        <div class="px-4 py-2 mb-4.5 d-flex align-items-center justify-content-between">
            <span class="fs-5 fw-bold font-heading tracking-widest text-white" style="font-weight: 800; letter-spacing: 0.15em; color: var(--color-gold-light) !important;">VELORA <span style="color: var(--color-gold) !important;">ERP</span></span>
            <button class="btn d-md-none p-0 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" style="color: #fff;">
                <i class="bi bi-x-lg fs-5"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <ul class="nav flex-column px-3 gap-1">
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded d-flex align-items-center gap-3 {{ Route::is('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2" style="color: var(--color-gold);"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded d-flex align-items-center gap-3 {{ Route::is('admin.categories') ? 'active' : '' }}" href="{{ route('admin.categories') }}">
                    <i class="bi bi-tags" style="color: var(--color-gold);"></i>
                    <span>Category CRUD</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded d-flex align-items-center gap-3 {{ Route::is('admin.products') ? 'active' : '' }}" href="{{ route('admin.products') }}">
                    <i class="bi bi-box-seam" style="color: var(--color-gold);"></i>
                    <span>Product Catalog</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded d-flex align-items-center gap-3 {{ Route::is('admin.orders') || Route::is('admin.orders.detail') ? 'active' : '' }}" href="{{ route('admin.orders') }}">
                    <i class="bi bi-cart3" style="color: var(--color-gold);"></i>
                    <span>Orders Log</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded d-flex align-items-center gap-3 {{ Route::is('admin.customers') ? 'active' : '' }}" href="{{ route('admin.customers') }}">
                    <i class="bi bi-people" style="color: var(--color-gold);"></i>
                    <span>Customers list</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded d-flex align-items-center gap-3 {{ Route::is('admin.coupons') ? 'active' : '' }}" href="{{ route('admin.coupons') }}">
                    <i class="bi bi-ticket-perforated" style="color: var(--color-gold);"></i>
                    <span>Coupons Log</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded d-flex align-items-center gap-3 {{ Route::is('admin.reviews') ? 'active' : '' }}" href="{{ route('admin.reviews') }}">
                    <i class="bi bi-star" style="color: var(--color-gold);"></i>
                    <span>Review Approval</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded d-flex align-items-center gap-3 {{ Route::is('admin.returns') ? 'active' : '' }}" href="{{ route('admin.returns') }}">
                    <i class="bi bi-arrow-counterclockwise" style="color: var(--color-gold);"></i>
                    <span>Return Actions</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded d-flex align-items-center gap-3 {{ Route::is('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
                    <i class="bi bi-graph-up-arrow" style="color: var(--color-gold);"></i>
                    <span>Reports & Sales</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded d-flex align-items-center gap-3 {{ Route::is('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}">
                    <i class="bi bi-gear" style="color: var(--color-gold);"></i>
                    <span>ERP Settings</span>
                </a>
            </li>
        </ul>

        <!-- Footnote Info -->
        <div class="px-4 mt-5 text-center text-muted" style="font-size: 0.65rem; color: var(--color-gold-light) !important; opacity: 0.6;">
            <span>Velora ERP System v1.3.0</span>
        </div>
    </div>
</aside>
