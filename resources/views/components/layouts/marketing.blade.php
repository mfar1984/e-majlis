@props(['title' => __('meta.title'), 'index' => true, 'page' => 'home'])
@php($locales = config('site.locales'))
@php($current = $locales[app()->getLocale()])
<!DOCTYPE html>
<html lang="{{ $current['html'] }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | {{ config('site.name') }}</title>
    <meta name="description" content="{{ __('meta.description', ['price' => config('site.plans.basic.price')]) }}">
    @if ($index)
        <link rel="canonical" href="{{ lroute($page) }}">
        @foreach ($locales as $code => $locale)
            <link rel="alternate" hreflang="{{ $locale['html'] }}" href="{{ lroute($page, [], $code) }}">
        @endforeach
        <link rel="alternate" hreflang="x-default" href="{{ lroute($page, [], 'ms') }}">
    @else
        <meta name="robots" content="noindex">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ __('meta.description', ['price' => config('site.plans.basic.price')]) }}">
    <meta property="og:image" content="{{ asset('images/og-cover.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="{{ $current['og'] }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#FAF8F5">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js', ...(app()->getLocale() === 'zh' ? ['resources/css/zh.css'] : [])])
</head>
<body class="bg-cream font-sans text-ink antialiased">
    <a href="#kandungan" class="btn btn-primary fixed top-3 left-3 z-50 -translate-y-24 focus:translate-y-0">{{ __('nav.skip') }}</a>
    @if (config('site.menu') === 'dropdown')
        <x-marketing.navbar-dropdown :page="$page" />
    @else
        <x-marketing.navbar :page="$page" />
    @endif
    <main id="kandungan">{{ $slot }}</main>
    <x-marketing.footer />
</body>
</html>
