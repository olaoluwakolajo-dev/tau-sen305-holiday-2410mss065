@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="row justify-content-center py-5">
    <div class="col-md-6 col-lg-5">

        <div class="card shadow-sm">
            <div class="card-body p-4 p-md-5">

                <h2 class="fw-bold text-center mb-2">Create Account</h2>

                <p class="text-muted text-center mb-4">
                    Join TAU Blog and start sharing your ideas.
                </p>

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Enter your full name"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Create a password"
                            required
                        >

                        <small class="text-muted">
                            Password must contain at least 8 characters.
                        </small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Enter your password again"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Create Account
                    </button>

                </form>

                <p class="text-center mt-4 mb-0">
                    Already have an account?

                    <a href="{{ route('login') }}"
                       class="text-decoration-none fw-semibold">
                        Login here
                    </a>
                </p>

            </div>
        </div>

    </div>
</div>

@endsection