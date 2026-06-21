@if(!Route::is('admin.dashboard') && !Route::is('home'))
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb bg-white p-3 rounded shadow-sm fs-7 font-heading">
        <li class="breadcrumb-item">
            <a href="{{ Auth::guard('admin')->check() ? route('admin.dashboard') : route('home') }}" class="text-decoration-none text-muted">
                <i class="bi bi-house-door-fill me-1"></i>Home
            </a>
        </li>
        @if(Request::is('admin/*'))
            <li class="breadcrumb-item text-muted">Admin</li>
            @if(Request::is('admin/orders/*'))
                <li class="breadcrumb-item"><a href="{{ route('admin.orders') }}" class="text-decoration-none text-muted">Orders</a></li>
                <li class="breadcrumb-item active text-primary fw-medium" aria-current="page">Details</li>
            @else
                <li class="breadcrumb-item active text-primary fw-medium" aria-current="page">
                    {{ ucfirst(Request::segment(2)) }}
                </li>
            @endif
        @else
            @if(Request::is('products/*'))
                <li class="breadcrumb-item"><a href="{{ route('shop') }}" class="text-decoration-none text-muted">Shop</a></li>
                <li class="breadcrumb-item active text-gold fw-medium" aria-current="page">@yield('product_name', 'Details')</li>
            @elseif(Request::is('auth/*'))
                <li class="breadcrumb-item active text-gold fw-medium" aria-current="page">Authentication</li>
            @else
                <li class="breadcrumb-item active text-gold fw-medium" aria-current="page">
                    {{ ucfirst(Request::segment(1)) }}
                </li>
            @endif
        @endif
    </ol>
</nav>
@endif
