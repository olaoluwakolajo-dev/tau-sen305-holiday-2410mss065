@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="row justify-content-center py-5">
    <div class="col-md-6 col-lg-5">

        <div class="card shadow-sm">
            <div class="card-body p-4 p-md-5">

                <h2 class="fw-bold text-center mb-2">Welcome Back</h2>

                <p class="text-muted text-center mb-4">
                    Sign in to your TAU Blog account.
                </p>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            required
                            autofocus
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >
                    </div>

                    <div class="form-check mb-4">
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

                    <button type="submit" class="btn btn-primary w-100">
                        Login
                    </button>

                </form>

                <p class="text-center mt-4 mb-0">
                    Don't have an account?

                    <a href="{{ route('register') }}"
                       class="text-decoration-none fw-semibold">
                        Register here
                    </a>
                </p>

            </div>
        </div>

    </div>
</div>

@endsection