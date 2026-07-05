<!DOCTYPE html>
<html>
    <head>
        <title>{{ $veloraSettings['branding']['company_name'] ?? config('app.name', 'Pterodactyl') }}</title>

        @section('meta')
            <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <meta name="robots" content="noindex">
            <link rel="apple-touch-icon" sizes="180x180" href="{{ $veloraSettings['branding']['favicon_url'] ?? '/favicons/apple-touch-icon.png' }}">
            <link rel="icon" type="image/png" href="{{ $veloraSettings['branding']['favicon_url'] ?? '/favicons/favicon-32x32.png' }}" sizes="32x32">
            <link rel="icon" type="image/png" href="{{ $veloraSettings['branding']['favicon_url'] ?? '/favicons/favicon-16x16.png' }}" sizes="16x16">
            <link rel="manifest" href="/favicons/manifest.json">
            <link rel="mask-icon" href="/favicons/safari-pinned-tab.svg" color="#bc6e3c">
            <link rel="shortcut icon" href="{{ $veloraSettings['branding']['favicon_url'] ?? '/favicons/favicon.ico' }}">
            <meta name="msapplication-config" content="/favicons/browserconfig.xml">
            <meta name="theme-color" content="{{ $veloraSettings['theme']['accent_color'] ?? '#6366f1' }}">
        @show

        @section('user-data')
            @if(!is_null(Auth::user()))
                <script>
                    window.PterodactylUser = {!! json_encode(Auth::user()->toVueObject()) !!};
                </script>
            @endif
            @if(!empty($siteConfiguration))
                <script>
                    window.SiteConfiguration = {!! json_encode($siteConfiguration) !!};
                    window.VeloraSettings = {!! json_encode($veloraSettings ?? []) !!};
                </script>
            @endif
        @show

        @if(!empty($veloraSettings['theme']['font']) && $veloraSettings['theme']['font'] !== 'system-ui')
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family={{ urlencode($veloraSettings['theme']['font']) }}:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        @endif

        <style>
            :root {
                --velora-accent: {{ $veloraSettings['theme']['accent_color'] ?? '#6366f1' }};
                --velora-sidebar: {{ $veloraSettings['theme']['sidebar_color'] ?? '#0c0d12' }};
                --velora-navbar: {{ $veloraSettings['theme']['navbar_color'] ?? 'rgba(12, 13, 18, 0.7)' }};
                --velora-card: {{ $veloraSettings['theme']['card_color'] ?? 'rgba(20, 21, 28, 0.65)' }};
                --velora-button: {{ $veloraSettings['theme']['button_color'] ?? '#6366f1' }};
                --velora-border: {{ $veloraSettings['theme']['border_color'] ?? 'rgba(255, 255, 255, 0.08)' }};
                --velora-text: {{ $veloraSettings['theme']['text_color'] ?? '#f3f4f6' }};
                --velora-radius: {{ $veloraSettings['theme']['border_radius'] ?? '18px' }};
                --velora-blur: {{ $veloraSettings['theme']['blur_intensity'] ?? '16px' }};
                --velora-font: '{{ $veloraSettings['theme']['font'] ?? 'Inter' }}', sans-serif;
            }
            body {
                font-family: var(--velora-font) !important;
            }
            {!! $veloraSettings['developer']['custom_css'] ?? '' !!}
        </style>

        @yield('assets')

        @include('layouts.scripts')
    </head>
    <body class="{{ $css['body'] ?? 'bg-neutral-800' }} font-sans selection:bg-[var(--velora-accent)] selection:text-white">
        @section('content')
            @yield('above-container')
            @yield('container')
            @yield('below-container')
        @show
        @section('scripts')
            {!! $asset->js('main.js') !!}
            @if(!empty($veloraSettings['developer']['custom_js']))
                <script>
                    {!! $veloraSettings['developer']['custom_js'] !!}
                </script>
            @endif
        @show
    </body>
</html>
