<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#701C2C">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') | @endif{{ config('municipality.display_name') }}</title>

    <meta name="description" content="@yield('meta_description', 'Official website of the Municipality of San Pascual, Batangas. Access municipal information, public services, announcements, news, events, and emergency contacts.')">
    <meta name="author" content="{{ config('municipality.official_name') }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('municipality.official_name') }}">
    <meta property="og:title" content="@hasSection('title')@yield('title') | @endif{{ config('municipality.display_name') }}">
    <meta property="og:description" content="@yield('meta_description', 'Official website of the Municipality of San Pascual, Batangas.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">

    <link rel="icon" type="image/png" href="{{ asset('images/logo/favicon.png') }}">

    <link rel="preload" href="{{ asset('fonts/source-sans-3-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/source-sans-3-latin-italic.woff2') }}" as="font" type="font/woff2" crossorigin>

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout/navigation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout/footer.css') }}">

    @stack('styles')
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#main-content">Skip to main content</a>

    @include('partials.navbar')
    @include('partials.header')

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.footer')

    <button type="button" class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <noscript>
        <div class="noscript-notice">
            <div class="container">
                <p class="mb-0"><i class="bi bi-info-circle" aria-hidden="true"></i> Some interactive features on this website, including the navigation menu and weather widget, require JavaScript.</p>
            </div>
        </div>
    </noscript>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('js/script.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
