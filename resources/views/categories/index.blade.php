@extends('layouts.app')

@section('title', 'Blog Categories')

@section('content')

<div class="py-4 mb-4">
    <h1 class="fw-bold">Explore Categories</h1>

    <p class="text-muted">
        Browse articles by topic and discover something interesting.
    </p>
</div>

<div class="row g-4">

    @forelse($categories as $category)

        <div class="col-md-6 col-lg-4">

            <div class="card shadow-sm h-100">

                <div class="card-body p-4">

                    <h4 class="fw-bold">
                        {{ $category->name }}
                    </h4>

                    <p class="text-muted">
                        {{ $category->posts_count }}
                        published
                        {{ $category->posts_count === 1 ? 'post' : 'posts' }}
                    </p>

                    <a href="{{ route('posts.index', ['category' => $category->slug]) }}"
                       class="btn btn-outline-primary btn-sm">
                        Explore Articles
                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">
            <div class="alert alert-info">
                No categories are available yet.
            </div>
        </div>

    @endforelse

</div>

@endsection