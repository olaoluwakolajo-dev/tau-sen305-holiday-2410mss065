@extends('layouts.app')

@section('title', 'Latest Blog Posts')

@section('content')

<div class="py-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="text-primary fw-semibold text-uppercase small">
                Welcome to TAU Blog
            </span>

            <h1 class="display-5 fw-bold mt-2">
                Ideas, Stories & Conversations
            </h1>

            <p class="text-muted mb-0">
                Discover articles, share your ideas and join the conversation.
            </p>
        </div>

        @auth
            <a href="{{ route('posts.create') }}" class="btn btn-primary">
                + Write a Post
            </a>
        @endauth
    </div>
</div>

{{-- Search and category filter --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('posts.index') }}" method="GET">
            <div class="row g-3">

                <div class="col-md-6">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search blog posts..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->slug }}"
                                {{ request('category') === $category->slug ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Search
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- Published posts --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold mb-0">Latest Articles</h2>

    <span class="text-muted small">
        {{ $posts->total() }} posts found
    </span>
</div>

<div class="row g-4">

    @forelse($posts as $post)

        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">

                <div class="card-body d-flex flex-column">

                    <div class="mb-3">
                        <span class="badge bg-primary">
                            {{ $post->category->name }}
                        </span>
                    </div>

                    <h3 class="h5 fw-bold">
                        <a
                            href="{{ route('posts.show', $post) }}"
                            class="text-dark text-decoration-none"
                        >
                            {{ $post->title }}
                        </a>
                    </h3>

                    <p class="text-muted">
                        {{ \Illuminate\Support\Str::limit(strip_tags($post->body), 150) }}
                    </p>

                    <div class="mt-auto pt-3 border-top">
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">
                                By {{ $post->user->name }}
                            </small>

                            <small class="text-muted">
                                {{ $post->published_at?->format('M d, Y') ?? $post->created_at->format('M d, Y') }}
                            </small>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    @empty

        <div class="col-12">
            <div class="card text-center py-5">
                <div class="card-body">
                    <h4>No posts found</h4>

                    <p class="text-muted">
                        Try another search term or select a different category.
                    </p>

                    <a href="{{ route('posts.index') }}"
                       class="btn btn-outline-primary">
                        View All Posts
                    </a>
                </div>
            </div>
        </div>

    @endforelse

</div>

{{-- Pagination --}}
<div class="mt-4">
    {{ $posts->links('pagination::bootstrap-5') }}
</div>

@endsection