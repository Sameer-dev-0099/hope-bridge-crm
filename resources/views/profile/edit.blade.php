@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<style>
    .hb-profile-wrap {
        max-width: 820px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .hb-profile-sub {
        font-size: 13px;
        color: var(--text-muted);
    }

    .hb-profile-section {
        max-width: 560px;
    }

    /* Style Laravel/Breeze profile partials with theme.css tokens */
    .hb-profile-section header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: var(--text-main);
    }

    .hb-profile-section header p {
        margin: 6px 0 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    .hb-profile-section form {
        margin-top: 16px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .hb-profile-section label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .hb-profile-section input[type="text"],
    .hb-profile-section input[type="email"],
    .hb-profile-section input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        background-color: var(--bg-subtle);
        color: var(--text-main);
        font-size: 14px;
    }

    .hb-profile-section input:focus {
        outline: 2px solid var(--accent-mint);
        outline-offset: 1px;
    }

    .hb-profile-section button[type="submit"],
    .hb-profile-section button[type="button"] {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 18px;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        background-color: var(--accent-mint);
        color: var(--accent-text-on-mint);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .hb-profile-section .text-red-600,
    .hb-profile-section .text-sm.text-red-600 {
        color: #ef4444;
        font-size: 12px;
        margin-top: 4px;
    }

    .hb-profile-danger {
        border-color: rgba(239, 68, 68, 0.35);
    }

    .hb-profile-danger button[type="submit"],
    .hb-profile-danger button[type="button"] {
        background-color: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }

    .hb-profile-danger button[type="submit"]:hover,
    .hb-profile-danger button[type="button"]:hover {
        background-color: #b91c1c;
    }
</style>

<div class="hb-profile-wrap">
    <div class="hb-profile-sub">
        Apni account information, password, aur account settings manage karein.
    </div>

    <div class="hb-card">
        <div class="hb-profile-section">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="hb-card">
        <div class="hb-profile-section">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="hb-card hb-profile-danger">
        <div class="hb-profile-section">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection