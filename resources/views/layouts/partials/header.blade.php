<header class="sticky-top">
    <!-- Announcement / Promo Ticker -->
    <div class="promo-bar text-center py-2 bg-dark-gray text-white shadow-sm border-bottom border-secondary">
        <div class="container d-flex justify-content-center align-items-center position-relative">
            <span class="fs-8 fw-semibold font-heading uppercase tracking-widest text-gold-light">
                <i class="bi bi-gift me-2 text-gold"></i>FREE SHIPPING ON ORDERS OVER ₹999 | USE CODE: <strong>VELORA20</strong> FOR 20% OFF
            </span>
        </div>
    </div>

    <!-- Main Luxury Navigation Bar -->
    <nav class="navbar navbar-expand-lg py-3 bg-transparent">
        <div class="container">
            
            <!-- Brand Logo (Luxury Typography) -->
            <a class="navbar-brand d-flex flex-column align-items-start py-0" href="{{ route('home') }}">
                <span class="fs-3 fw-bold text-dark font-heading uppercase tracking-widest mb-0 lh-1">Velora</span>
                <span class="text-gold uppercase fw-semibold tracking-wider lh-1 mt-1" style="font-size: 0.62rem; letter-spacing: 0.25em;">Premium Leggings</span>
            </a>

            <!-- Mobile Action Items -->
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
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <!-- Collapsible Menu -->
            <div class="collapse navbar-collapse" id="veloraNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1 gap-lg-4 font-heading fw-bold py-3 py-lg-0 uppercase fs-8 tracking-wider">
                    <li class="nav-item">
                        <a class="nav-link text-dark {{ Route::is('home') ? 'active text-gold border-bottom border-2 border-gold' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    
                    <!-- Mega Menu Dropdown -->
                    <li class="nav-item has-mega-menu">
                        <a class="nav-link text-dark dropdown-toggle {{ Route::is('shop') ? 'active text-gold' : '' }}" href="{{ route('shop') }}">
                            Shop Leggings
                        </a>
                        <div class="mega-menu-dropdown">
                            <div class="container">
                                <div class="row g-4">
                                    <div class="col-lg-3 col-md-6">
                                        <h6 class="mega-menu-title">Daily Comfort</h6>
                                        <div class="mega-menu-links">
                                            <a href="{{ route('shop', ['category_id' => 5]) }}"><i class="bi bi-chevron-right me-1"></i>Organic Cotton Leggings</a>
                                            <a href="{{ route('shop', ['category_id' => 7]) }}"><i class="bi bi-chevron-right me-1"></i>High Waist Leggings</a>
                                            <a href="{{ route('shop', ['category_id' => 10]) }}"><i class="bi bi-chevron-right me-1"></i>Maternity Support Leggings</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6">
                                        <h6 class="mega-menu-title">Performance & Fitness</h6>
                                        <div class="mega-menu-links">
                                            <a href="{{ route('shop', ['category_id' => 8]) }}"><i class="bi bi-chevron-right me-1"></i>Sports Activewear</a>
                                            <a href="{{ route('shop', ['category_id' => 9]) }}"><i class="bi bi-chevron-right me-1"></i>Gym Pro Squat-Proof</a>
                                            <a href="{{ route('shop', ['category_id' => 16]) }}"><i class="bi bi-chevron-right me-1"></i>Performance Sportswear</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6">
                                        <h6 class="mega-menu-title">Ethnic & Styling</h6>
                                        <div class="mega-menu-links">
                                            <a href="{{ route('shop', ['category_id' => 11]) }}"><i class="bi bi-chevron-right me-1"></i>Churidar Leggings</a>
                                            <a href="{{ route('shop', ['category_id' => 12]) }}"><i class="bi bi-chevron-right me-1"></i>Ankle-Length Leggings</a>
                                            <a href="{{ route('shop', ['category_id' => 4]) }}"><i class="bi bi-chevron-right me-1"></i>Classic Jeggings</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 d-none d-lg-block">
                                        <div class="card bg-gold-light border-0 p-3 h-100 d-flex flex-column justify-content-between">
                                            <div>
                                                <h6 class="font-heading fw-bold mb-1">Velora Fabric Tech</h6>
                                                <p class="text-muted fs-8 mb-3">Our signature double-combed organic cotton and elastane blend offers 4-way stretch, squat-proof coverage, and premium shape retention.</p>
                                            </div>
                                            <a href="{{ route('shop') }}" class="btn btn-gold btn-sm w-100 py-2 fs-8 font-heading">Explore Tech</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-dark {{ Route::is('faq') ? 'active text-gold' : '' }}" href="{{ route('faq') }}">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark {{ Route::is('shipping') ? 'active text-gold' : '' }}" href="{{ route('shipping') }}">Shipping Policy</a>
                    </li>
                </ul>

                <!-- Desktop Search, Wishlist, Cart & Profile -->
                <div class="d-none d-lg-flex align-items-center gap-4">
                    
                    <!-- Premium Search Bar -->
                    <form action="{{ route('shop') }}" method="GET" class="position-relative d-flex align-items-center">
                        <input type="text" name="search" class="form-search-input py-1.5 px-3 pe-5 border rounded-pill fs-8 font-heading text-dark" placeholder="Search premium leggings...">
                        <button type="submit" class="position-absolute end-0 border-0 bg-transparent pe-3 py-2 text-muted hover-gold">
                            <i class="bi bi-search fs-7"></i>
                        </button>
                    </form>

                    <!-- Order Tracking Link -->
                    <a href="{{ Auth::check() ? route('account') . '#orders' : route('login') }}" class="text-dark hover-gold" title="Track Order">
                        <i class="bi bi-truck fs-4"></i>
                    </a>

                    <!-- Wishlist Icon -->
                    <a href="{{ route('wishlist') }}" class="text-dark position-relative hover-gold" title="Wishlist">
                        <i class="bi bi-heart fs-4"></i>
                    </a>

                    <!-- Cart Icon -->
                    <a href="{{ route('cart') }}" class="text-dark position-relative hover-gold" title="Cart">
                        <i class="bi bi-bag fs-4"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-gold text-dark fs-9 px-1" ng-bind="cartCount" ng-show="cartCount > 0" ng-cloak></span>
                    </a>

                    <!-- Auth Dropdown / Login -->
                    <div class="dropdown">
                        @auth
                            <button class="btn dropdown-toggle border-0 p-0 d-flex align-items-center gap-2" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle fs-4 text-dark hover-gold"></i>
                                <span class="d-none d-xl-inline text-muted fs-8 font-heading fw-bold">Hello, {{ explode(' ', Auth::user()->name)[0] }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 py-2" aria-labelledby="profileDropdown">
                                <li><a class="dropdown-item py-2 fs-8 font-heading" href="{{ route('account') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
                                <li><a class="dropdown-item py-2 fs-8 font-heading" href="{{ route('account') }}#orders"><i class="bi bi-box me-2"></i>My Orders</a></li>
                                <li><a class="dropdown-item py-2 fs-8 font-heading" href="{{ route('wishlist') }}"><i class="bi bi-heart me-2"></i>My Wishlist</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button class="dropdown-item py-2 text-danger fs-8 font-heading fw-bold" ng-click="logout()">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </li>
                            </ul>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-dark rounded-pill px-4 py-2 font-heading fs-8 fw-bold uppercase letter-spacing-1 hover-lift">
                                Login
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
