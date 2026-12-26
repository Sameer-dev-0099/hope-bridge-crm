<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Hope Bridge CRM') }}</title>

    <script>
        (function () {
            var saved = localStorage.getItem('theme');
            var dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && dark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
</head>
<body class="hb-guest-body">
    <button type="button" class="hb-btn hb-guest-toggle" onclick="toggleTheme()">Light / Dark</button>

    <a href="/" class="hb-brand" style="margin-bottom:20px;">
        <div class="hb-logo">HB</div>
        <div>
            <div style="font-weight:700;font-size:18px;">Hope Bridge</div>
            <div style="font-size:12px;color:var(--text-muted);">Donor & Family CRM</div>
        </div>
    </a>

    <div class="hb-guest-card">
        {{ $slot ?? '' }}
        @yield('content')
    </div>

    <script>
        function toggleTheme() {
            var isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }
    </script>
</body>
</html>