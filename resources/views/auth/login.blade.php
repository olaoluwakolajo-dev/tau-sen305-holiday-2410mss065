@extends('layouts.app')

@section('title', 'Welcome Back')

@push('styles')
<style>
    .auth-page {
        min-height: 72vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px 0;
    }

    .auth-container {
        width: 100%;
        max-width: 1000px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        overflow: hidden;
        border: 1px solid #2b3d5d;
        border-radius: 23px;
        background: #141f34;
        box-shadow: 0 25px 65px rgba(0, 0, 0, .25);
    }

    /* LEFT BRANDING PANEL */

    .auth-showcase {
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 43px;
        background:
            radial-gradient(circle at 90% 10%, rgba(144, 106, 255, .27), transparent 35%),
            radial-gradient(circle at 10% 90%, rgba(68, 124, 255, .19), transparent 35%),
            linear-gradient(145deg, #1a2b4b, #111a32);
    }

    .auth-showcase::after {
        content: "TAU";
        position: absolute;
        right: -25px;
        bottom: -35px;
        font-size: 12rem;
        line-height: 1;
        font-weight: 950;
        letter-spacing: -13px;
        color: rgba(255, 255, 255, .035);
        pointer-events: none;
    }

    .auth-logo {
        display: flex;
        align-items: center;
        gap: 11px;
        color: white;
        font-weight: 900;
        font-size: 1.35rem;
        letter-spacing: -.8px;
    }

    .auth-logo-mark {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #5685ff, #9271f5);
        color: white;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(99, 139, 255, .3);
    }

    .auth-logo span:last-child {
        color: #87a5ff;
    }

    .auth-showcase-content {
        position: relative;
        z-index: 2;
        margin-top: 65px;
        margin-bottom: 45px;
    }

    .auth-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 8px 12px;
        background: rgba(99, 139, 255, .14);
        border: 1px solid rgba(99, 139, 255, .25);
        color: #a9beff;
        border-radius: 30px;
        font-size: .7rem;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: 1.3px;
    }

    .auth-eyebrow-dot {
        width: 7px;
        height: 7px;
        background: #6ee7b7;
        border-radius: 50%;
        box-shadow: 0 0 9px #6ee7b7;
    }

    .auth-showcase h2 {
        color: white;
        font-size: clamp(2rem, 3vw, 2.8rem);
        line-height: 1.2;
        letter-spacing: -1.6px;
        font-weight: 850;
        margin: 22px 0 16px;
    }

    .auth-showcase h2 span {
        background: linear-gradient(110deg, #79a1ff, #b49bff);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .auth-showcase-description {
        color: #adbad2;
        font-size: .93rem;
        line-height: 1.9;
        max-width: 330px;
    }

    .auth-benefits {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-top: 30px;
    }

    .auth-benefit {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #d0dcf0;
        font-size: .83rem;
    }

    .auth-benefit-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #a9beff;
        background: rgba(99, 139, 255, .16);
        border-radius: 9px;
    }

    .auth-showcase-footer {
        position: relative;
        z-index: 2;
        color: #8295b7;
        font-size: .76rem;
        line-height: 1.7;
    }

    /* RIGHT LOGIN PANEL */

    .auth-form-panel {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 43px;
        background: linear-gradient(145deg, #172239, #131d30);
    }

    .auth-form-content {
        width: 100%;
        max-width: 360px;
    }

    .auth-form-icon {
        width: 49px;
        height: 49px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(99, 139, 255, .22);
        background: rgba(99, 139, 255, .13);
        color: #a9beff;
        border-radius: 14px;
        font-size: 1.35rem;
        margin-bottom: 24px;
    }

    .auth-form-content h1 {
        font-size: 2rem;
        font-weight: 850;
        letter-spacing: -1px;
        margin-bottom: 9px;
    }

    .auth-form-subtitle {
        color: #99a9c3;
        font-size: .9rem;
        line-height: 1.7;
        margin-bottom: 30px;
    }

    .auth-field {
        margin-bottom: 20px;
    }

    .auth-field .form-label {
        font-size: .85rem;
        margin-bottom: 9px;
    }

    .auth-field .form-control {
        min-height: 50px;
        font-size: .9rem;
    }

    .auth-field .form-control:focus {
        border-color: #7395ff;
        box-shadow: 0 0 0 3px rgba(99, 139, 255, .13);
    }

    .auth-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin: 5px 0 25px;
    }

    .auth-options .form-check-label {
        font-size: .83rem;
        color: #aebbd2;
    }

    .auth-options .form-check-input {
        cursor: pointer;
    }

    .auth-submit {
        width: 100%;
        min-height: 50px;
        font-size: .93rem;
        letter-spacing: .2px;
    }

    .auth-divider {
        display: flex;
        align-items: center;
        gap: 14px;
        color: #7788a3;
        font-size: .76rem;
        margin: 25px 0;
    }

    .auth-divider::before,
    .auth-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #2b3b57;
    }

    .auth-register-prompt {
        color: #aab8d0;
        font-size: .87rem;
        text-align: center;
    }

    .auth-register-prompt a {
        color: #91adff;
        font-weight: 750;
    }

    .auth-register-prompt a:hover {
        color: white;
    }

    .auth-security-note {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        margin-top: 30px;
        color: #7588a5;
        font-size: .74rem;
    }

    /* RESPONSIVE */

    @media (max-width: 767px) {
        .auth-page {
            min-height: auto;
            padding: 15px 0 30px;
        }

        .auth-container {
            grid-template-columns: 1fr;
            max-width: 480px;
            border-radius: 19px;
        }

        .auth-showcase {
            padding: 25px;
        }

        .auth-showcase-content {
            margin: 35px 0 5px;
        }

        .auth-showcase h2 {
            font-size: 2rem;
        }

        .auth-showcase-description {
            max-width: 100%;
        }

        .auth-benefits {
            display: none;
        }

        .auth-showcase-footer {
            display: none;
        }

        .auth-form-panel {
            padding: 33px 25px 38px;
        }
    }

    @media (max-width: 380px) {
        .auth-showcase {
            padding: 21px;
        }

        .auth-form-panel {
            padding: 28px 19px;
        }

        .auth-form-content h1 {
            font-size: 1.75rem;
        }

        .auth-options {
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')

<div class="auth-page">

    <div class="auth-container">

        {{-- LEFT BRANDING PANEL --}}

        <section class="auth-showcase">

            <a href="{{ route('posts.index') }}"
               class="auth-logo text-decoration-none">

                <span class="auth-logo-mark">T</span>

                <span>
                    TAU <span>BLOG</span>
                </span>

            </a>

            <div class="auth-showcase-content">

                <div class="auth-eyebrow">
                    <span class="auth-eyebrow-dot"></span>
                    Your university community
                </div>

                <h2>
                    Welcome back to
                    <span>your campus space.</span>
                </h2>

                <p class="auth-showcase-description">
                    Catch up on campus stories, discover new perspectives
                    and connect with the conversations happening around you.
                </p>

                <div class="auth-benefits">

                    <div class="auth-benefit">
                        <span class="auth-benefit-icon">✦</span>
                        <span>Discover fresh campus stories.</span>
                    </div>

                    <div class="auth-benefit">
                        <span class="auth-benefit-icon">✎</span>
                        <span>Share your ideas and experiences.</span>
                    </div>

                    <div class="auth-benefit">
                        <span class="auth-benefit-icon">◎</span>
                        <span>Connect with your student community.</span>
                    </div>

                </div>

            </div>

            <div class="auth-showcase-footer">
                A space for campus stories, fresh ideas and conversations.
                <br>
                Built for the TAU-SEN 305 Holiday Practical.
            </div>

        </section>

        {{-- LOGIN FORM --}}

        <section class="auth-form-panel">

            <div class="auth-form-content">

                <div class="auth-form-icon">
                    ✦
                </div>

                <h1>Welcome back</h1>

                <p class="auth-form-subtitle">
                    Sign in to your TAU Blog account and continue
                    where you left off.
                </p>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf

                    <div class="auth-field">

                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            autocomplete="username"
                            required
                            autofocus
                        >

                    </div>

                    <div class="auth-field">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                    </div>

                    <div class="auth-options">

                        <div class="form-check">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="form-check-input"
                                id="remember"
                            >

                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>

                        </div>

                    </div>

                    <button type="submit"
                            class="btn btn-primary auth-submit">
                        Sign In &rarr;
                    </button>

                </form>

                <div class="auth-divider">
                    NEW TO TAU BLOG?
                </div>

                <p class="auth-register-prompt mb-0">
                    Don't have an account?

                    <a href="{{ route('register') }}"
                       class="text-decoration-none">
                        Create an account
                    </a>
                </p>

                <div class="auth-security-note">
                    <span>◆</span>
                    <span>Your account information is protected.</span>
                </div>

            </div>

        </section>

    </div>

</div>

@endsection
