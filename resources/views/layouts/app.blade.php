<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'MatchMind') }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">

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
    <body class="font-sans antialiased" style="min-height: 100vh; display: flex; flex-direction: column;">
        @include('layouts.partials.header')

        <!-- Page Content -->
        <main style="flex: 1; display: flex; flex-direction: column;">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        @include('layouts.partials.footer')

        @stack('scripts')
    </body>
</html>
