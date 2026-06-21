<aside class="collapse d-md-block bg-dark text-white sidebar-wrapper border-end border-secondary flex-shrink-0" id="sidebarMenu" style="width: 250px;">
    <div class="sidebar-sticky py-3">
        <!-- Logo Branding -->
        <div class="px-4 py-2 mb-4 d-flex align-items-center justify-content-between">
            <span class="fs-4 fw-bold font-heading tracking-widest text-white">VELORA ERP</span>
            <button class="btn btn-dark d-md-none p-0 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                <i class="bi bi-x-lg fs-5"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <ul class="nav flex-column px-3 gap-1">
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded text-light d-flex align-items-center gap-3 {{ Route::is('admin.dashboard') ? 'bg-primary text-white fw-medium' : 'hover-bg-secondary' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded text-light d-flex align-items-center gap-3 {{ Route::is('admin.categories') ? 'bg-primary text-white fw-medium' : 'hover-bg-secondary' }}" href="{{ route('admin.categories') }}">
                    <i class="bi bi-tags"></i>
                    <span>Category Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded text-light d-flex align-items-center gap-3 {{ Route::is('admin.products') ? 'bg-primary text-white fw-medium' : 'hover-bg-secondary' }}" href="{{ route('admin.products') }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Product Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded text-light d-flex align-items-center gap-3 {{ Route::is('admin.orders') || Route::is('admin.orders.detail') ? 'bg-primary text-white fw-medium' : 'hover-bg-secondary' }}" href="{{ route('admin.orders') }}">
                    <i class="bi bi-cart3"></i>
                    <span>Order Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded text-light d-flex align-items-center gap-3 {{ Route::is('admin.customers') ? 'bg-primary text-white fw-medium' : 'hover-bg-secondary' }}" href="{{ route('admin.customers') }}">
                    <i class="bi bi-people"></i>
                    <span>Customer Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded text-light d-flex align-items-center gap-3 {{ Route::is('admin.coupons') ? 'bg-primary text-white fw-medium' : 'hover-bg-secondary' }}" href="{{ route('admin.coupons') }}">
                    <i class="bi bi-ticket-perforated"></i>
                    <span>Coupon Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded text-light d-flex align-items-center gap-3 {{ Route::is('admin.reviews') ? 'bg-primary text-white fw-medium' : 'hover-bg-secondary' }}" href="{{ route('admin.reviews') }}">
                    <i class="bi bi-star"></i>
                    <span>Reviews & Approval</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded text-light d-flex align-items-center gap-3 {{ Route::is('admin.returns') ? 'bg-primary text-white fw-medium' : 'hover-bg-secondary' }}" href="{{ route('admin.returns') }}">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <span>Return Requests</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded text-light d-flex align-items-center gap-3 {{ Route::is('admin.reports') ? 'bg-primary text-white fw-medium' : 'hover-bg-secondary' }}" href="{{ route('admin.reports') }}">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Reports & Analytics</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link py-2.5 px-3 rounded text-light d-flex align-items-center gap-3 {{ Route::is('admin.settings') ? 'bg-primary text-white fw-medium' : 'hover-bg-secondary' }}" href="{{ route('admin.settings') }}">
                    <i class="bi bi-gear"></i>
                    <span>ERP Settings</span>
                </a>
            </li>
        </ul>

        <!-- Footnote Info -->
        <div class="px-4 mt-5 text-muted fs-8 text-center">
            <span>Velora ERP System v1.2.0</span>
        </div>
    </div>
</aside>
