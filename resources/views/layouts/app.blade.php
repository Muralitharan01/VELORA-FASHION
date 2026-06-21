<!DOCTYPE html>
<html lang="en" ng-app="veloraApp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', "Velora | Premium Women's Leggings Brand")</title>
    <meta name="description" content="@yield('meta_description', 'Discover Velora, the premium women\'s leggings brand. Shop ultra-soft combed organic cotton, high-waist, gym pro, and maternity support leggings.')">
    <meta name="keywords" content="leggings, womens leggings, premium leggings, cotton leggings, activewear, gym leggings, high waist leggings, Velora">
    
    <!-- SEO Open Graph -->
    <meta property="og:title" content="@yield('title', 'Velora | Premium Women\'s Leggings')">
    <meta property="og:description" content="@yield('meta_description', 'Discover Velora, the premium women\'s leggings brand.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('assets/images/og-image.jpg') }}">
    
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
<body ng-controller="MainController">

    <!-- Loader Component -->
    @include('layouts.partials.loader')

    <!-- Header Component -->
    @include('layouts.partials.header')

    <!-- Main Content Area -->
    <main class="min-vh-100">
        @yield('content')
    </main>

    <!-- Footer Component -->
    @include('layouts.partials.footer')

    <!-- Alert / Toast Component -->
    @include('layouts.partials.alert')

    <!-- jQuery & Bootstrap 5 JS Bundle -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bundle.min.js"></script>
    
    <!-- AngularJS CDN -->
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.3/angular.min.js"></script>
    <!-- AngularJS Custom App -->
    <script src="{{ asset('assets/js/app.js') }}"></script>
    
    @yield('scripts')
</body>
</html>
