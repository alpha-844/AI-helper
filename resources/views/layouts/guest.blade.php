<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MatchMind') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

        <!-- MatchMind Theme -->
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div style="min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: var(--sp-lg);">
            <div style="margin-bottom: var(--sp-lg);">
                <a href="{{ url('/') }}" style="text-decoration: none;">
                    <span style="font-family: var(--font-display); font-size: 42px; letter-spacing: 0.06em; color: var(--text-white);">
                        {{ substr(config('app.name'), 0, ceil(strlen(config('app.name'))/2)) }}<span style="color: var(--green-bright);">{{ substr(config('app.name'), ceil(strlen(config('app.name'))/2)) }}</span>
                    </span>
                </a>
            </div>

            <div style="width: 100%; max-width: 420px; background: var(--card-bg); border: 1px solid var(--card-border); border-radius: var(--r-lg); padding: var(--sp-xl); box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
