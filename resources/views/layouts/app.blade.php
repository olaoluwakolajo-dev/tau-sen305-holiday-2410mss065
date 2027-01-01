<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'TAU Blog') | TAU Blog</title>

    <meta name="theme-color" content="#0b1020">
    <meta name="description" content="TAU Blog - A university community for ideas, stories and conversations.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        :root {
            --bg: #0b1020;
            --bg-secondary: #10182b;
            --surface: #151f35;
            --surface-hover: #1b2942;
            --border: #263650;

            --primary: #638bff;
            --primary-hover: #7b9cff;
            --violet: #a78bfa;
            --accent-gradient: linear-gradient(135deg, #5685ff, #9271f5);

            --text: #f1f5ff;
            --muted: #a1aec5;
            --success: #34d399;
            --danger: #fb7185;

            --radius: 16px;
            --transition: all 0.25s ease;
        }

        /* Global styles */

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background:
                radial-gradient(ellipse at top left, rgba(86, 133, 255, 0.09), transparent 35%),
                radial-gradient(ellipse at top right, rgba(167, 139, 250, 0.06), transparent 30%),
                var(--bg);

            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: Inter, -apple-system, BlinkMacSystemFont,
                         "Segoe UI", sans-serif;
            line-height: 1.65;
        }

        main {
            min-height: 75vh;
            flex: 1;
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--text);
            font-weight: 750;
            letter-spacing: -0.5px;
        }

        p {
            color: var(--muted);
        }

        a {
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
        }

        a:hover {
            color: var(--primary-hover);
        }

        hr {
            border-color: var(--border);
            opacity: 1;
        }

        ::selection {
            background: rgba(99, 139, 255, 0.35);
            color: white;
        }

        /* Navigation */

        .site-navbar {
            background: rgba(12, 19, 37, 0.92);
            border-bottom: 1px solid rgba(99, 139, 255, 0.14);
            padding: 15px 0;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .navbar-brand {
            color: #ffffff !important;
            font-size: 1.55rem;
            font-weight: 900;
            letter-spacing: -1.2px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--accent-gradient);
            color: white;
            font-size: 15px;
            font-weight: 900;
            box-shadow: 0 4px 18px rgba(86, 133, 255, 0.3);
        }

        .brand-blog {
            color: var(--primary);
        }

        .navbar-nav .nav-link {
            color: var(--muted) !important;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 9px 14px !important;
            border-radius: 9px;
            transition: var(--transition);
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: white !important;
            background: rgba(99, 139, 255, 0.12);
        }

        .user-greeting {
            color: var(--muted);
            font-size: 0.9rem;
            padding: 7px 12px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.04);
        }

        .navbar-toggler {
            border: 1px solid var(--border);
            padding: 7px 10px;
            border-radius: 10px;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(99, 139, 255, 0.2);
        }

        /* Buttons */

        .btn {
            border-radius: 10px;
            padding: 9px 17px;
            font-weight: 650;
            transition: var(--transition);
        }

        .btn-sm {
            padding: 7px 13px;
            border-radius: 9px;
        }

        .btn-primary {
            background: var(--accent-gradient);
            border: none;
            color: white !important;
            box-shadow: 0 5px 16px rgba(86, 133, 255, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 23px rgba(86, 133, 255, 0.35);
            filter: brightness(1.1);
        }

        .btn-outline-primary {
            color: var(--primary);
            border: 1px solid rgba(99, 139, 255, 0.55);
            background: rgba(99, 139, 255, 0.04);
        }

        .btn-outline-primary:hover {
            color: white;
            background: rgba(99, 139, 255, 0.18);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .btn-outline-danger {
            color: var(--danger);
            border-color: rgba(251, 113, 133, 0.5);
        }

        .btn-outline-danger:hover {
            color: white;
            background: rgba(251, 113, 133, 0.16);
            border-color: var(--danger);
        }

        .btn-outline-secondary {
            color: var(--muted);
            border-color: var(--border);
        }

        .btn-outline-secondary:hover {
            color: white;
            background: var(--surface-hover);
            border-color: var(--primary);
        }

        /* Cards */

        .card {
            background: linear-gradient(145deg, #172239, #121b2e);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            transition: var(--transition);
        }

        .card:hover {
            border-color: rgba(99, 139, 255, 0.42);
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.22);
            transform: translateY(-4px);
        }

        .card-body {
            color: var(--text);
        }

        .card-title {
            color: var(--text);
        }

        .card-text {
            color: var(--muted);
        }

        /* Badges */

        .badge {
            border-radius: 7px;
            padding: 6px 10px;
            font-weight: 650;
        }

        .bg-primary {
            background: rgba(99, 139, 255, 0.18) !important;
            color: #9db6ff !important;
        }

        .bg-success {
            background: rgba(52, 211, 153, 0.15) !important;
            color: #6ee7b7 !important;
        }

        .bg-info {
            background: rgba(56, 189, 248, 0.15) !important;
            color: #7dd3fc !important;
        }

        /* Forms and inputs */

        .form-label {
            color: #e2eaff;
            font-weight: 650;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            background-color: #10192c;
            color: var(--text);
            border: 1px solid #30415f;
            border-radius: 10px;
            padding: 11px 14px;
        }

        .form-control::placeholder {
            color: #71819c;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #111d33;
            color: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 139, 255, 0.15);
        }

        .form-select option {
            background: var(--surface);
            color: white;
        }

        .form-text {
            color: var(--muted);
        }

        .form-check-input {
            background-color: var(--bg-secondary);
            border-color: #465775;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-label {
            color: var(--muted);
        }

        /* Alerts */

        .alert {
            border-radius: 12px;
            border: 1px solid;
            padding: 15px 18px;
        }

        .alert-success {
            background: rgba(52, 211, 153, 0.1);
            color: #6ee7b7;
            border-color: rgba(52, 211, 153, 0.25);
        }

        .alert-danger {
            background: rgba(251, 113, 133, 0.1);
            color: #fda4af;
            border-color: rgba(251, 113, 133, 0.25);
        }

        .alert-info {
            background: rgba(56, 189, 248, 0.1);
            color: #7dd3fc;
            border-color: rgba(56, 189, 248, 0.25);
        }

        .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        /* Text utilities */

        .text-muted,
        .text-secondary {
            color: var(--muted) !important;
        }

        .text-dark {
            color: var(--text) !important;
        }

        .text-primary {
            color: var(--primary) !important;
        }

        .small {
            color: var(--muted);
        }

        /* Tables */

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text);
            --bs-table-border-color: var(--border);
            --bs-table-striped-bg: rgba(255, 255, 255, 0.025);
            --bs-table-hover-bg: rgba(99, 139, 255, 0.07);
        }

        .table thead th {
            color: #c5d3ed;
            font-weight: 700;
            border-bottom-width: 1px;
        }

        /* Pagination */

        .page-link {
            background: var(--surface);
            color: var(--muted);
            border-color: var(--border);
        }

        .page-link:hover {
            background: var(--surface-hover);
            color: white;
            border-color: var(--primary);
        }

        .page-item.active .page-link {
            background: var(--accent-gradient);
            border-color: var(--primary);
            color: white;
        }

        .page-item.disabled .page-link {
            background: var(--bg-secondary);
            color: #65738c;
            border-color: var(--border);
        }

        /* Other Bootstrap components */

        .dropdown-menu {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.3);
        }

        .dropdown-item {
            color: var(--muted);
        }

        .dropdown-item:hover {
            background: var(--surface-hover);
            color: white;
        }

        .list-group-item {
            background: var(--surface);
            color: var(--text);
            border-color: var(--border);
        }

        .modal-content {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: var(--radius);
        }

        .modal-header,
        .modal-footer {
            border-color: var(--border);
        }

        /* Footer */

        footer {
            background: #080d19;
            border-top: 1px solid var(--border);
            margin-top: 60px;
        }

        .footer-brand {
            color: white;
            font-weight: 800;
        }

        .footer-caption {
            color: #8291aa;
            font-size: 0.88rem;
        }

        /* Existing white backgrounds */

        .bg-white {
            background-color: var(--surface) !important;
        }

        /* Responsive improvements */

        @media (max-width: 991px) {
            .navbar-collapse {
                padding-top: 16px;
            }

            .navbar-nav .nav-link {
                padding: 11px 12px !important;
            }

            .navbar .d-flex.align-items-center.gap-2 {
                align-items: flex-start !important;
                flex-wrap: wrap;
                padding-top: 15px;
                border-top: 1px solid var(--border);
                margin-top: 12px;
            }

            .user-greeting {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1.35rem;
            }

            main.container {
                padding-top: 20px !important;
            }

            .card {
                border-radius: 13px;
            }

            .btn {
                padding: 8px 13px;
            }

            footer {
                margin-top: 35px;
            }
        }

        /* Respect reduced-motion preferences */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark site-navbar">
        <div class="container">

            <a class="navbar-brand" href="{{ route('posts.index') }}">
                <span class="brand-mark">T</span>
                <span>TAU <span class="brand-blog">BLOG</span></span>
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav me-auto ms-lg-4">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('posts.index') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.index') }}">
                            Explore Categories
                        </a>
                    </li>

                </ul>

                <div class="d-flex align-items-center gap-2">

                    @auth
                        <span class="user-greeting">
                            Welcome, <strong class="text-white">{{ auth()->user()->name }}</strong>
                        </span>

                        <a href="{{ route('posts.create') }}"
                           class="btn btn-primary btn-sm">
                            + Write Post
                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm">
                                Logout
                            </button>
                        </form>

                    @else

                        <a href="{{ route('login') }}"
                           class="btn btn-outline-primary btn-sm">
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                           class="btn btn-primary btn-sm">
                            Join Community
                        </a>

                    @endauth

                </div>

            </div>
        </div>
    </nav>

    <main class="container py-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show"
                 role="alert">

                {{ session('success') }}

                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" role="alert">

                <strong>Please correct the following errors:</strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        @yield('content')

    </main>

    <footer class="py-4">
        <div class="container text-center">

            <p class="footer-brand mb-1">
                TAU <span class="brand-blog">BLOG</span>
            </p>

            <p class="footer-caption mb-0">
                A space for campus stories, fresh ideas and conversations.
            </p>

            <p class="footer-caption mt-2 mb-0">
                &copy; {{ date('Y') }} TAU Blog.
                Built for the TAU-SEN 305 Holiday Practical.
            </p>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')

</body>
</html>
