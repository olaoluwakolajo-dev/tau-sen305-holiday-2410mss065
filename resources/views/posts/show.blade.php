@extends('layouts.app')

@section('title', $post->title)

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">

        <a href="{{ route('posts.index') }}"
           class="text-decoration-none text-primary">
            &larr; Back to articles
        </a>

        <article class="card shadow-sm mt-3">
            <div class="card-body p-4 p-md-5">

                <span class="badge bg-primary mb-3">
                    {{ $post->category->name }}
                </span>

                <h1 class="fw-bold mb-3">
                    {{ $post->title }}
                </h1>

                <div class="text-muted mb-4">
                    Written by <strong>{{ $post->user->name }}</strong>
                    &bull;
                    {{ $post->published_at?->format('F d, Y') }}
                </div>

                @auth
                    @if(auth()->id() === $post->user_id)
                        <div class="d-flex gap-2 mb-4">

                            <a href="{{ route('posts.edit', $post) }}"
                               class="btn btn-outline-primary btn-sm">
                                Edit Post
                            </a>

                            <form action="{{ route('posts.destroy', $post) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this post?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-outline-danger btn-sm">
                                    Delete Post
                                </button>
                            </form>

                        </div>
                    @endif
                @endauth

                <hr>

                <div class="fs-5 lh-lg">
                    {!! nl2br(e($post->body)) !!}
                </div>

            </div>
        </article>

        {{-- Comments section --}}
        <section class="mt-5">

            <h3 class="fw-bold mb-4">
                Comments ({{ $post->comments->count() }})
            </h3>

            @forelse($post->comments as $comment)

                <div class="card shadow-sm mb-3">
                    <div class="card-body">

                        <div class="d-flex justify-content-between">
                            <strong>{{ $comment->user->name }}</strong>

                            <small class="text-muted">
                                {{ $comment->created_at->diffForHumans() }}
                            </small>
                        </div>

                        <p class="mt-3 mb-2">
                            {{ $comment->body }}
                        </p>

                        @auth
                            @if(auth()->id() === $comment->user_id)

                                <form action="{{ route('comments.destroy', $comment) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this comment?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger">
                                        Delete Comment
                                    </button>
                                </form>

                            @endif
                        @endauth

                    </div>
                </div>

            @empty

                <div class="alert alert-light border">
                    No comments yet. Be the first to comment!
                </div>

            @endforelse

            {{-- Add comment form --}}
            @auth

                <div class="card shadow-sm mt-4">
                    <div class="card-body">

                        <h5 class="fw-bold mb-3">Leave a Comment</h5>

                        <form action="{{ route('comments.store', $post) }}"
                              method="POST">
                            @csrf

                            <div class="mb-3">
                                <textarea
                                    name="body"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Write your comment..."
                                    required
                                >{{ old('body') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Submit Comment
                            </button>
                        </form>

                    </div>
                </div>

            @else

                <div class="alert alert-info mt-4">
                    <a href="{{ route('login') }}">Login</a>
                    to leave a comment.
                </div>

            @endauth

        </section>

    </div>
</div>

@endsection