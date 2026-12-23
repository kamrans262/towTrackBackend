@extends('front.layouts.auth')
@section('title', 'Forgot Password')

@section('styles')
<style>
    :root {
        --tw-primary: #0AD1DB;
        --tw-ink: #102C3E;
        --tw-muted: #667085;
        --tw-border: #E4ECEB;
    }

    html,
    body {
        min-height: 100%;
        margin: 0;
        background: #ffffff;
    }

    body {
        color: var(--tw-ink);
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    .auth-shell {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 34px 20px 56px;
        position: relative;
        overflow: hidden;
        background: #ffffff;
    }

    .auth-shell::before {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        top: -118px;
        right: -72px;
        border: 30px solid rgba(10, 209, 219, 0.72);
        border-radius: 50%;
        pointer-events: none;
    }

    .auth-card {
        width: min(100%, 460px);
        margin-top: 12px;
        padding: 28px 28px 25px;
        position: relative;
        z-index: 1;
        background: rgba(255, 255, 255, 0.98);
        border: 1px solid var(--tw-border);
        border-radius: 24px;
        box-shadow: 0 18px 45px rgba(16, 44, 62, 0.10);
        animation: card-arrive 520ms ease-out both;
    }

    .close-btn {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--tw-border);
        border-radius: 50%;
        color: var(--tw-ink);
        background: #ffffff;
        font-size: 23px;
        line-height: 1;
        text-decoration: none;
        transition: 180ms ease;
    }

    .close-btn:hover {
        color: var(--tw-primary);
        border-color: var(--tw-primary);
        transform: rotate(90deg);
    }

    .brand-mark {
        display: flex;
        justify-content: center;
        padding: 4px 42px 0;
    }

    .brand-mark img {
        width: 174px;
        max-width: 100%;
        height: auto;
        object-fit: contain;
    }

    .auth-heading {
        display: grid;
        grid-template-columns: 4px 1fr;
        gap: 14px;
        align-items: stretch;
        margin-top: 27px;
    }

    .auth-heading::before {
        content: "";
        display: block;
        min-height: 78px;
        border-radius: 4px;
        background: var(--tw-primary);
        transform-origin: bottom;
        animation: line-arrive 720ms 120ms ease-out both;
    }

    .auth-heading h1 {
        margin: 0;
        color: var(--tw-ink);
        font-size: clamp(28px, 7vw, 34px);
        line-height: 1.08;
        letter-spacing: -0.8px;
        font-weight: 800;
        animation: content-arrive 560ms 180ms ease-out both;
    }

    .auth-heading h1 span {
        color: var(--tw-primary);
    }

    .auth-heading p {
        margin: 10px 0 0;
        color: var(--tw-muted);
        font-size: 15px;
        line-height: 1.45;
        animation: content-arrive 560ms 300ms ease-out both;
    }

    .signal-line {
        width: 118px;
        height: 16px;
        display: flex;
        align-items: center;
        margin: 16px 0 25px;
        position: relative;
    }

    .signal-line::before {
        content: "";
        position: absolute;
        left: 3px;
        right: 3px;
        top: 50%;
        height: 2px;
        border-radius: 999px;
        background: rgba(10, 209, 219, 0.22);
        transform: translateY(-50%);
    }

    .signal-line::after {
        content: "";
        position: absolute;
        left: 3px;
        top: 50%;
        width: 48px;
        height: 2px;
        border-radius: 999px;
        background: var(--tw-primary);
        transform: translateY(-50%) scaleX(0);
        transform-origin: left;
        animation: signal-arrive 800ms 420ms ease-out forwards;
    }

    .signal-dot {
        position: absolute;
        left: 3px;
        top: 50%;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--tw-primary);
        transform: translate(-50%, -50%);
        animation: dot-arrive 900ms 420ms ease-out forwards;
    }

    .signal-dot-end {
        position: absolute;
        right: 2px;
        top: 50%;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--tw-primary);
        opacity: 0.68;
        transform: translateY(-50%);
    }

    .form-label {
        margin-bottom: 8px;
        color: var(--tw-ink);
        font-size: 14px;
        font-weight: 700;
    }

    .input-with-icon {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 17px;
        top: 50%;
        z-index: 2;
        color: var(--tw-primary);
        font-size: 17px;
        transform: translateY(-50%);
    }

    .input-with-icon .form-control {
        padding-left: 47px;
    }

    .form-control {
        height: 52px;
        border: 1px solid var(--tw-border);
        border-radius: 14px;
        background: #ffffff;
        color: var(--tw-ink);
        font-size: 15px;
        box-shadow: 0 5px 14px rgba(16, 44, 62, 0.05);
        transition: 180ms ease;
    }

    .form-control::placeholder {
        color: #8A9AA8;
    }

    .form-control:focus {
        border-color: var(--tw-primary);
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(10, 209, 219, 0.14);
    }

    .btn-custom_lg {
        min-height: 52px;
        border: 0;
        border-radius: 14px;
        background: var(--tw-primary);
        color: var(--tw-ink);
        font-size: 16px;
        font-weight: 800;
        box-shadow: 0 9px 18px rgba(10, 209, 219, 0.24);
        transition: 180ms ease;
    }

    .btn-custom_lg:hover,
    .btn-custom_lg:focus {
        background: #08bcc5;
        color: var(--tw-ink);
        transform: translateY(-1px);
        box-shadow: 0 11px 22px rgba(10, 209, 219, 0.30);
    }

    .back-link {
        color: var(--tw-ink);
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
    }

    .back-link i {
        color: var(--tw-primary);
        margin-right: 5px;
    }

    .back-link:hover {
        color: var(--tw-primary);
    }

    .alert {
        border-radius: 12px;
        margin-bottom: 20px;
    }

    @keyframes card-arrive {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes line-arrive {
        from { transform: scaleY(0); }
        to { transform: scaleY(1); }
    }

    @keyframes content-arrive {
        from { opacity: 0; transform: translateY(9px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes signal-arrive {
        to { transform: translateY(-50%) scaleX(1); }
    }

    @keyframes dot-arrive {
        from { left: 3px; opacity: 0; }
        to { left: 51px; opacity: 1; }
    }

    @media (max-width: 576px) {
        .auth-shell {
            padding: 26px 14px 40px;
        }

        .auth-card {
            padding: 24px 20px 22px;
            border-radius: 20px;
        }

        .brand-mark img {
            width: 158px;
        }
    }
</style>
@endsection

@section('content')
<div class="auth-shell">
    <div class="auth-card">
        <a href="{{ url('/') }}" class="close-btn" aria-label="Close">&times;</a>

        <div class="brand-mark">
            <img src="{{ asset('frontend/images/logo.png') }}" alt="TowTrackWhiz">
        </div>

        <div class="auth-heading">
            <div>
                <h1>Forgot <span>Password?</span></h1>
                <p>No worries, we will send you reset instructions.</p>
            </div>
        </div>

        <div class="signal-line" aria-hidden="true">
            <span class="signal-dot"></span>
            <span class="signal-dot-end"></span>
        </div>

        @if (session('status'))
            <div class="alert alert-success text-center">
                <i class="fas fa-check-circle me-1"></i>{{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-with-icon">
                    <i class="fas fa-envelope input-icon"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="example@domain.com"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>
            </div>

            <button type="submit" class="btn btn-custom_lg w-100 mt-2">
                Send Reset Link
            </button>
        </form>

        <p class="text-center mt-4 mb-0">
            <a href="{{ route('login') }}" class="back-link">
                <i class="fas fa-arrow-left"></i>Back to Login
            </a>
        </p>
    </div>
</div>
@endsection
