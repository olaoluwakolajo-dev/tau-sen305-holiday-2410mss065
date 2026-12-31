<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'TAU Blog') | Multi-User Blog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -1px;
        }

        .navbar {
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        }

        main {
            min-height: 75vh;
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        footer {
            background-color: #fff;
            border-top: 1px solid #e2e8f0;
        }
    </style>

    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container">

            <a class="navbar-brand text-primary" href="{{ route('posts.index') }}">
                TAU BLOG
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu">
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
                            Categories
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">

                    @auth
                        <span class="text-muted small">
                            Hello, {{ auth()->user()->name }}
                        </span>

                        <a href="{{ route('posts.create') }}"
                           class="btn btn-primary btn-sm">
                            Write Post
                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm">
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
                            Register
                        </a>
                    @endauth

                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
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

    <footer class="py-4 mt-5">
        <div class="container text-center">
            <p class="text-muted mb-0">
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