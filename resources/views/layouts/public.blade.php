<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#fffdf8">
    <meta name="format-detection" content="telephone=no">
    <title>@yield('title')@yield('title-suffix')</title>
    <meta name="description" content="@yield('description')">
    @if ($private ?? false)
        <meta name="robots" content="noindex, follow">
        <meta name="referrer" content="strict-origin">
    @else
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="Spokane Towing">
        <meta property="og:title" content="@yield('title')@yield('title-suffix')">
        <meta property="og:description" content="@yield('description')">
        <meta property="og:image" content="{{ asset('images/spokane-towing-social.jpg') }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Spokane Towing, 24/7 towing and roadside help at (509) 797-7999">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="@yield('title')@yield('title-suffix')">
        <meta name="twitter:description" content="@yield('description')">
        <meta name="twitter:image" content="{{ asset('images/spokane-towing-social.jpg') }}">
        <meta name="twitter:image:alt" content="Spokane Towing, 24/7 towing and roadside help at (509) 797-7999">
    @endif
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    @if (($home ?? false) || request()->is('quote', 'faq', 'contact', 'service-areas'))
        <link rel="preload" href="/fonts/anton.woff2" as="font" type="font/woff2" crossorigin>
    @else
        <link rel="preload" href="/fonts/barlow-800.woff2" as="font" type="font/woff2" crossorigin>
    @endif
    <style>
        @font-face { font-family: Anton; src: url('/fonts/anton.woff2') format('woff2'); font-weight: 400; font-display: swap; }
        @font-face { font-family: Barlow; src: url('/fonts/barlow-800.woff2') format('woff2'); font-weight: 800; font-display: swap; }
        @font-face { font-family: Inter; src: url('/fonts/inter-400.woff2') format('woff2'); font-weight: 400; font-display: swap; }
        @font-face { font-family: Inter; src: url('/fonts/inter-600.woff2') format('woff2'); font-weight: 600 800; font-display: swap; }
    </style>
    @vite(['resources/css/website.css', 'resources/js/app.js'])
    @if ($livewire ?? false)
        @livewireStyles
    @endif
    @unless ($private ?? false)
        @include('partials.schema-organization')
        @stack('schema')
    @endunless
    @include('partials.google-maps')
    @include('partials.website-chat')
    @include('partials.analytics')
    @include('partials.clarity')
</head>
<body @if ($private ?? false) data-clarity-mask="true" @endif>
    <a class="skip-link" href="#main">Skip to content</a>
    @include('partials.site-header')
    <main id="main">
        @yield('main')
    </main>
    @include('partials.site-footer')
    @include('partials.mobile-call-bar')
    @include('partials.find-location')
    @if ($livewire ?? false)
        @livewireScripts
    @endif
    @stack('scripts')
</body>
</html>
