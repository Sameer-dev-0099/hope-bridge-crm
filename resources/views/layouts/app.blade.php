<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Hope Bridge CRM') }}</title>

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
<body>
    <div id="hbBackdrop" class="hb-backdrop" onclick="toggleSidebar()"></div>

    <div class="hb-shell">
        <aside id="hbSidebar" class="hb-sidebar">
            <div>
                <a href="{{ route('dashboard') }}" class="hb-brand">
                    <div class="hb-logo">
                        <img src="{{ asset('images/Hope-Bridge-Logo.webp') }}" alt="Hope Bridge" style="width:100%;height:100%;object-fit:contain;border-radius:10px;">
                    </div>
                    <div>
                        <div style="font-weight:700;">Hope Bridge</div>
                        <div style="font-size:12px;color:var(--text-muted);">Donor & Family CRM</div>
                    </div>
                </a>

                <nav class="hb-nav">
                    <a href="{{ route('dashboard') }}" class="hb-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('board.index') }}" class="hb-nav-link {{ request()->routeIs('board.*') ? 'active' : '' }}">Pipeline Board</a>
                    <a href="{{ route('contacts.index') }}" class="hb-nav-link {{ request()->routeIs('contacts.*') ? 'active' : '' }}">Contacts</a>
                    <a href="{{ route('profile.edit') }}" class="hb-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">Profile</a>
                </nav>
            </div>

            <div class="hb-user-box">
                <div style="font-weight:700;font-size:14px;">{{ auth()->user()->name }}</div>
                <div class="hb-user-role">Role: {{ auth()->user()->role ?? 'Member' }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="hb-btn-mint">Logout</button>
                </form>
            </div>
        </aside>

        <div class="hb-main-wrap">
            <header class="hb-topbar">
                <div class="hb-topbar-left">
                    <button type="button" class="hb-btn hb-burger" onclick="toggleSidebar()">Menu</button>
                    <h1 class="hb-page-title">
                        @isset($header)
                            {{ $header }}
                        @else
                            @yield('title', 'Dashboard')
                        @endisset
                    </h1>
                </div>

                <div class="hb-topbar-right">
                    <button type="button" class="hb-btn" onclick="toggleTheme()">Light / Dark</button>
                    <a href="{{ route('profile.edit') }}" class="hb-btn" style="text-decoration:none;">
                        {{ auth()->user()->name }}
                    </a>
                </div>
            </header>

            <main class="hb-content">
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleTheme() {
            var isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }
        function toggleSidebar() {
            document.getElementById('hbSidebar').classList.toggle('open');
            document.getElementById('hbBackdrop').classList.toggle('open');
        }
    </script>
</body>
</html>