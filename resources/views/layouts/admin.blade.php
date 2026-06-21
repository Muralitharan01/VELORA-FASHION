<!DOCTYPE html>
<html lang="en" ng-app="veloraApp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Admin Dashboard | Velora ERP')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Premium CSS -->
    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet">
</head>
<body class="admin-body" ng-controller="AdminMainController" style="background-color: var(--color-secondary);">

    <!-- Loader Component -->
    @include('layouts.partials.loader')

    <div class="d-flex min-vh-100">
        <!-- Sidebar Navigation Component -->
        @include('layouts.partials.sidebar')

        <div class="flex-grow-1 d-flex flex-column" style="min-width: 0;">
            <!-- Top Navbar Header -->
            <header class="navbar navbar-expand-lg navbar-light px-4 py-3 sticky-top" style="background-color: var(--color-secondary) !important; border-bottom: 1px solid var(--color-border-light) !important;">
                <div class="container-fluid p-0">
                    <button class="btn btn-outline-dark d-md-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" style="border-radius: 8px; border-color: var(--color-border-light);">
                        <i class="bi bi-list" style="color: var(--color-primary);"></i>
                    </button>
                    
                    <span class="navbar-brand fw-bold font-heading" style="color: var(--color-primary); font-size: 1.25rem;">
                        Velora ERP <span class="badge uppercase fs-9 ms-2 px-2.5 py-1.5 rounded-pill" style="background-color: var(--color-gold) !important; color: #fff !important; font-weight: 700; letter-spacing: 0.1em;">Admin Panel</span>
                    </span>
                    
                    <div class="ms-auto d-flex align-items-center">
                        <div class="dropdown">
                            <button class="btn dropdown-toggle border-0 d-flex align-items-center gap-2" type="button" id="adminUserDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="outline: none;">
                                <div class="text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-weight: 600; background-color: var(--color-primary); border: 1.5px solid var(--color-gold);">
                                    {{ substr(Auth::guard('admin')->user()->name ?? 'A', 0, 1) }}
                                </div>
                                <span class="d-none d-md-inline text-dark fw-bold font-heading" style="color: var(--color-text-dark) !important; font-size: 0.85rem;">{{ Auth::guard('admin')->user()->name ?? 'Administrator' }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 py-2" aria-labelledby="adminUserDropdown" style="background-color: var(--color-secondary); border: 1px solid var(--color-border-light) !important;">
                                <li><a class="dropdown-item py-2 fs-8 font-heading" href="{{ route('admin.settings') }}"><i class="bi bi-gear me-2 text-gold"></i>Settings</a></li>
                                <li><hr class="dropdown-divider" style="border-color: var(--color-border-light);"></li>
                                <li>
                                    <button class="dropdown-item py-2 text-danger fs-8 font-heading fw-bold" ng-click="adminLogout()">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Admin Dashboard Content Area -->
            <main class="flex-grow-1 p-4" style="background-color: var(--color-secondary);">
                <div class="container-fluid p-0">
                    <!-- Breadcrumbs Partials -->
                    @include('layouts.partials.breadcrumb')
                    
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Alert / Toast Component -->
    @include('layouts.partials.alert')

    <!-- jQuery & Bootstrap 5 JS Bundle -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bundle.min.js"></script>
    
    <!-- AngularJS CDN -->
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.3/angular.min.js"></script>
    <!-- Chart.js for reports -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- AngularJS Custom App -->
    <script src="{{ asset('assets/js/app.js') }}"></script>
    
    @yield('scripts')
</body>
</html>
