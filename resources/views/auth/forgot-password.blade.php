@extends('layouts.guest')

@section('title', 'Forgot Password')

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

    .hb-auth-copy {
        margin: 0 0 16px;
        font-size: 14px;
        line-height: 1.55;
        color: var(--text-muted);
    }

    .hb-auth-field {
        margin-bottom: 16px;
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

    .hb-auth-status {
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid rgba(74, 222, 128, 0.45);
        background-color: var(--bg-subtle);
        color: var(--text-main);
        font-size: 13px;
        margin-bottom: 14px;
    }

    .hb-auth-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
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

    .hb-auth-back {
        text-align: center;
        font-size: 13px;
        color: var(--text-muted);
        text-decoration: none;
        font-weight: 600;
    }

    .hb-auth-back:hover {
        color: var(--text-main);
        text-decoration: underline;
    }
</style>

<div class="hb-auth-wrap">
    <div class="hb-auth-brand">
        <img src="{{ asset('images/hope-bridge-logo.webp') }}" alt="Hope Bridge Logo" class="hb-auth-logo">
        <div>
            <h1 class="hb-auth-title">Hope Bridge</h1>
            <p class="hb-auth-sub">Donor & Family CRM</p>
        </div>
    </div>

    <div class="hb-auth-card">
        <p class="hb-auth-copy">
            Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
        </p>

        @if (session('status'))
            <div class="hb-auth-status">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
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
                    class="hb-input"
                >
                @error('email')
                    <p class="hb-auth-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="hb-auth-actions">
                <button type="submit" class="hb-auth-submit">
                    Email Password Reset Link
                </button>
                <a href="{{ route('login') }}" class="hb-auth-back">
                    ← Back to Log in
                </a>
            </div>
        </form>
    </div>
</div>
@endsection