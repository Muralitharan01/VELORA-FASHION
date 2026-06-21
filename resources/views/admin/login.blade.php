<!DOCTYPE html>
<html lang="en" ng-app="veloraApp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login | Velora ERP</title>
    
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
<body ng-controller="AdminMainController" style="background-color: var(--color-secondary); background-image: radial-gradient(circle at 10% 20%, rgba(92, 6, 18, 0.05) 0%, transparent 40%), radial-gradient(circle at 90% 80%, rgba(194, 159, 76, 0.08) 0%, transparent 40%); min-height: 100vh;">

    <!-- Loader Component -->
    @include('layouts.partials.loader')

    <section class="min-vh-100 d-flex align-items-center justify-content-center" ng-controller="AdminAuthController">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    
                    <div class="card border-0 shadow-lg p-4.5 rounded-3 bg-white" style="border: 1px solid var(--color-border-light) !important; border-radius: 16px !important; box-shadow: var(--shadow-medium) !important;">
                        <div class="text-center mb-4">
                            <span class="badge bg-gold-light text-gold uppercase tracking-widest font-heading mb-2 px-3 py-1.5 rounded-pill fs-9" style="background-color: var(--color-gold-light) !important; color: var(--color-gold) !important; font-weight: 700;">Security Portal</span>
                            <h2 class="font-heading fw-bold mt-2 mb-1 text-dark uppercase tracking-wider fs-4" style="color: var(--color-primary) !important;">Velora Admin</h2>
                            <p class="text-muted fs-8 mb-0">Sign in to access the Enterprise ERP dashboard.</p>
                        </div>

                        <form ng-submit="submitLogin()">
                            <div class="mb-3">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Admin Email</label>
                                <input type="email" class="form-control font-heading fs-7 form-control-premium" placeholder="admin@velora.in" ng-model="credentials.email" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fs-8 fw-semibold font-heading uppercase text-muted mb-1">Security Password</label>
                                <input type="password" class="form-control font-heading fs-7 form-control-premium" placeholder="••••••••" ng-model="credentials.password" required>
                            </div>
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill py-2.5 font-heading fw-bold uppercase letter-spacing-1 fs-7 shadow-sm">
                                Authenticate & Enter
                            </button>
                        </form>
                    </div>

                    <div class="text-center mt-4 text-muted font-heading fs-8">
                        &copy; {{ date('Y') }} Velora Fashion. Secure Session.
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Alert / Toast Component -->
    @include('layouts.partials.alert')

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bundle.min.js"></script>
    <!-- AngularJS CDN -->
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.3/angular.min.js"></script>
    <!-- AngularJS Custom App -->
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
