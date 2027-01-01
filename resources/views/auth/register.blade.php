@extends('layouts.app')

@section('title', 'Join TAU Blog')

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

    /* BRANDING PANEL */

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
        text-decoration: none;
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
        margin-top: 45px;
        margin-bottom: 35px;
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
        margin-top: 29px;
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

    /* REGISTRATION PANEL */

    .auth-form-panel {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 39px 43px;
        background: linear-gradient(145deg, #172239, #131d30);
    }

    .auth-form-content {
        width: 100%;
        max-width: 365px;
    }

    .auth-form-icon {
        width: 47px;
        height: 47px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(99, 139, 255, .22);
        background: rgba(99, 139, 255, .13);
        color: #a9beff;
        border-radius: 14px;
        font-size: 1.3rem;
        margin-bottom: 19px;
    }

    .auth-form-content h1 {
        font-size: 1.9rem;
        font-weight: 850;
        letter-spacing: -1px;
        margin-bottom: 8px;
    }

    .auth-form-subtitle {
        color: #99a9c3;
        font-size: .88rem;
        line-height: 1.7;
        margin-bottom: 23px;
    }

    .auth-field {
        margin-bottom: 16px;
    }

    .auth-field .form-label {
        font-size: .83rem;
        margin-bottom: 7px;
    }

    .auth-field .form-control {
        min-height: 46px;
        font-size: .88rem;
    }

    .auth-field .form-control:focus {
        border-color: #7395ff;
        box-shadow: 0 0 0 3px rgba(99, 139, 255, .13);
    }

    .auth-password-hint {
        color: #8394b0;
        font-size: .74rem;
        margin-top: 6px;
    }

    .auth-submit {
        width: 100%;
        min-height: 49px;
        font-size: .92rem;
        margin-top: 5px;
    }

    .auth-divider {
        display: flex;
        align-items: center;
        gap: 14px;
        color: #7788a3;
        font-size: .73rem;
        margin: 21px 0;
    }

    .auth-divider::before,
    .auth-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #2b3b57;
    }

    .auth-login-prompt {
        color: #aab8d0;
        font-size: .86rem;
        text-align: center;
    }

    .auth-login-prompt a {
        color: #91adff;
        font-weight: 750;
    }

    .auth-login-prompt a:hover {
        color: white;
    }

    .auth-security-note {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        margin-top: 23px;
        color: #7588a5;
        font-size: .73rem;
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
            margin: 30px 0 5px;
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
            padding: 31px 25px 35px;
        }
    }

    @media (max-width: 380px) {
        .auth-showcase {
            padding: 21px;
        }

        .auth-form-panel {
            padding: 27px 19px;
        }

        .auth-form-content h1 {
            font-size: 1.7rem;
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
               class="auth-logo">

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
                    Your voice.
                    Your ideas.
                    <span>Your community.</span>
                </h2>

                <p class="auth-showcase-description">
                    University life is full of stories worth sharing.
                    Connect with fellow students, discover new ideas
                    and make your voice part of the conversation.
                </p>

                <div class="auth-benefits">

                    <div class="auth-benefit">
                        <span class="auth-benefit-icon">✦</span>
                        <span>Explore ideas and campus experiences.</span>
                    </div>

                    <div class="auth-benefit">
                        <span class="auth-benefit-icon">✎</span>
                        <span>Publish your own articles and stories.</span>
                    </div>

                    <div class="auth-benefit">
                        <span class="auth-benefit-icon">◎</span>
                        <span>Join conversations with other students.</span>
                    </div>

                </div>

            </div>

            <div class="auth-showcase-footer">
                A space for campus stories, fresh ideas and conversations.
                <br>
                Built for the TAU-SEN 305 Holiday Practical.
            </div>

        </section>

        {{-- REGISTRATION FORM --}}

        <section class="auth-form-panel">

            <div class="auth-form-content">

                <div class="auth-form-icon">
                    ✦
                </div>

                <h1>Create your account</h1>

                <p class="auth-form-subtitle">
                    Join the TAU Blog community and start sharing
                    your perspective with other students.
                </p>

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf

                    <div class="auth-field">

                        <label for="name" class="form-label">
                            Full Name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            required
                        >

                    </div>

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
                            autocomplete="email"
                            required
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
                            placeholder="Create a password"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >

                        <div class="auth-password-hint">
                            Use at least 8 characters.
                        </div>

                    </div>

                    <div class="auth-field">

                        <label for="password_confirmation"
                               class="form-label">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Enter your password again"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >

                    </div>

                    <button type="submit"
                            class="btn btn-primary auth-submit">
                        Create Account &rarr;
                    </button>

                </form>

                <div class="auth-divider">
                    ALREADY A MEMBER?
                </div>

                <p class="auth-login-prompt mb-0">
                    Already have an account?

                    <a href="{{ route('login') }}"
                       class="text-decoration-none">
                        Sign in here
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
