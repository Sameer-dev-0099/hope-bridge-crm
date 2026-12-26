@extends('layouts.guest')

@section('title', 'Sign In')

@section('content')
<style>
    .hb-auth-wrap {
        width: 100%;
        max-width: 430px;
    }

    .hb-auth-brand {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 20px;
        text-align: left;
    }

    .hb-auth-logo {
        width: 48px;
        height: 48px;
        object-fit: contain;
        border-radius: 12px;
        background-color: var(--bg-card);
        border: 1px solid var(--border-color);
        padding: 4px;
    }

    .hb-auth-title {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: var(--text-main);
    }

    .hb-auth-sub {
        margin: 2px 0 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    .hb-auth-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 18px;
        padding: 26px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .hb-auth-field {
        margin-bottom: 14px;
    }

    .hb-auth-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .hb-auth-error {
        margin-top: 6px;
        font-size: 12px;
        color: #ef4444;
    }

    .hb-auth-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 14px 0 18px;
        font-size: 13px;
    }

    .hb-auth-remember {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--text-muted);
        cursor: pointer;
    }

    .hb-auth-link {
        color: var(--text-main);
        font-weight: 600;
        text-decoration: none;
    }

    .hb-auth-link:hover {
        text-decoration: underline;
    }

    .hb-auth-submit {
        width: 100%;
        background-color: var(--accent-mint);
        color: var(--accent-text-on-mint);
        border: none;
        padding: 11px 16px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .hb-auth-alert {
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid rgba(74, 222, 128, 0.45);
        background-color: var(--bg-subtle);
        color: var(--text-main);
        font-size: 13px;
        margin-bottom: 14px;
    }
</style>

<div class="hb-auth-wrap">
    <div class="hb-auth-brand">
        <img src="{{ asset('images/hope-bridge-logo.png') }}" alt="Hope Bridge Logo" class="hb-auth-logo">
        <div>
            <h1 class="hb-auth-title">Hope Bridge</h1>
            <p class="hb-auth-sub">Donor &amp; Family CRM</p>
        </div>
    </div>

    <div class="hb-auth-card">
        @if (session('status'))
            <div class="hb-auth-alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="hb-auth-field">
                <label for="email" class="hb-auth-label">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="hb-input"
                >
                @error('email')
                    <p class="hb-auth-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="hb-auth-field">
                <label for="password" class="hb-auth-label">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="hb-input"
                >
                @error('password')
                    <p class="hb-auth-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="hb-auth-row">
                <label for="remember_me" class="hb-auth-remember">
                    <input id="remember_me" type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="hb-auth-link">
                        Forgot your password?
                    </a>
                @endif
            </div>

            <button type="submit" class="hb-auth-submit">Log in</button>
        </form>
    </div>
</div>
@endsection