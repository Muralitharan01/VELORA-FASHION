<header class="sticky-top bg-white border-bottom">
    <!-- Promo bar -->
    <div class="bg-dark text-white text-center py-2 font-heading fs-7 fw-medium letter-spacing-1 shadow-sm">
        <span>FREE SHIPPING ON ORDERS OVER ₹999 | USE CODE: <strong>VELORA20</strong> FOR 20% OFF</span>
    </div>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light py-3">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <span class="fs-3 fw-bold text-dark font-heading tracking-widest uppercase">Velora</span>
                <span class="badge bg-gold text-dark font-heading fs-8 ms-2 px-2 py-1">Premium</span>
            </a>

            <!-- Search, Cart, Account, Wishlist icons (Mobile View) -->
            <div class="d-flex align-items-center gap-3 d-lg-none ms-auto me-2">
                <a href="{{ route('wishlist') }}" class="text-dark position-relative hover-gold" title="Wishlist">
                    <i class="bi bi-heart fs-5"></i>
                </a>
                <a href="{{ route('cart') }}" class="text-dark position-relative hover-gold" title="Cart">
                    <i class="bi bi-bag fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-gold text-dark fs-9 px-1" ng-bind="cartCount" ng-show="cartCount > 0" ng-cloak></span>
                </a>
            </div>

            <!-- Hamburger Button -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#veloraNavbar" aria-controls="veloraNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Collapsible Menu -->
            <div class="collapse navbar-collapse" id="veloraNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1 gap-lg-4 font-heading fw-medium py-3 py-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-uppercase text-dark {{ Route::is('home') ? 'active fw-bold text-gold' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-uppercase text-dark {{ Route::is('shop') ? 'active fw-bold text-gold' : '' }}" href="{{ route('shop') }}">Shop Leggings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-uppercase text-dark {{ Route::is('faq') ? 'active fw-bold text-gold' : '' }}" href="{{ route('faq') }}">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-uppercase text-dark {{ Route::is('shipping') ? 'active fw-bold text-gold' : '' }}" href="{{ route('shipping') }}">Shipping Policy</a>
                    </li>
                </ul>

                <!-- Desktop Search, Wishlist, Cart & Profile -->
                <div class="d-none d-lg-flex align-items-center gap-4">
                    <!-- Live Search Input -->
                    <form action="{{ route('shop') }}" method="GET" class="position-relative d-flex align-items-center">
                        <input type="text" name="search" class="form-search-input py-1 px-3 pe-5 border rounded-pill" placeholder="Search leggings...">
                        <button type="submit" class="position-absolute end-0 border-0 bg-transparent pe-3 py-2 text-muted hover-gold">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>

                    <!-- Wishlist Icon -->
                    <a href="{{ route('wishlist') }}" class="text-dark position-relative hover-gold" title="Wishlist">
                        <i class="bi bi-heart fs-4"></i>
                    </a>

                    <!-- Cart Icon -->
                    <a href="{{ route('cart') }}" class="text-dark position-relative hover-gold" title="Cart">
                        <i class="bi bi-bag fs-4"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-gold text-dark fs-9 px-1" ng-bind="cartCount" ng-show="cartCount > 0" ng-cloak></span>
                    </a>

                    <!-- Auth Dropdown -->
                    <div class="dropdown">
                        @auth
                            <button class="btn dropdown-toggle border-0 p-0 d-flex align-items-center gap-2" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle fs-4 text-dark hover-gold"></i>
                                <span class="d-none d-xl-inline text-muted fs-7">Hello, {{ explode(' ', Auth::user()->name)[0] }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2" aria-labelledby="profileDropdown">
                                <li><a class="dropdown-item py-2" href="{{ route('account') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('account') }}#orders"><i class="bi bi-box me-2"></i>My Orders</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('wishlist') }}"><i class="bi bi-heart me-2"></i>My Wishlist</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button class="dropdown-item py-2 text-danger" ng-click="logout()">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </li>
                            </ul>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-dark rounded-pill px-4 py-2 font-heading fs-7 fw-medium" title="Login">
                                Login
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
