@extends('layouts.app')

@section('title', $post->title)

@push('styles')
<style>
    .article-page {
        max-width: 960px;
        margin: 0 auto;
    }

    /* BACK NAVIGATION */

    .article-back {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #9bb5ff;
        font-weight: 650;
        font-size: .9rem;
        margin: 10px 0 24px;
    }

    .article-back:hover {
        color: white;
        transform: translateX(-3px);
    }

    /* ARTICLE HEADER */

    .article-header {
        position: relative;
        overflow: hidden;
        padding: 40px;
        background:
            radial-gradient(circle at 95% 10%, rgba(125, 95, 255, .18), transparent 35%),
            linear-gradient(145deg, #192843, #121b30);
        border: 1px solid #293c5d;
        border-radius: 23px 23px 0 0;
    }

    .article-header::after {
        content: "TAU";
        position: absolute;
        right: 10px;
        bottom: -55px;
        font-size: 10rem;
        font-weight: 900;
        color: rgba(255, 255, 255, .025);
        letter-spacing: -9px;
        pointer-events: none;
    }

    .article-category-label {
        display: inline-flex;
        padding: 7px 12px;
        border: 1px solid rgba(99, 139, 255, .25);
        background: rgba(99, 139, 255, .13);
        color: #a9beff;
        border-radius: 8px;
        font-size: .75rem;
        font-weight: 750;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .article-title {
        position: relative;
        z-index: 1;
        font-size: clamp(2rem, 4vw, 3.25rem);
        font-weight: 850;
        line-height: 1.2;
        letter-spacing: -1.7px;
        margin: 23px 0 24px;
        max-width: 850px;
        overflow-wrap: anywhere;
    }

    .article-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        color: #a9b9d3;
        font-size: .86rem;
        position: relative;
        z-index: 1;
    }

    .article-meta-author {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .author-avatar {
        width: 39px;
        height: 39px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: linear-gradient(135deg, #5685ff, #9271f5);
        color: white;
        font-weight: 800;
        font-size: .95rem;
        flex-shrink: 0;
    }

    .article-meta strong {
        color: white;
    }

    .meta-divider {
        width: 4px;
        height: 4px;
        background: #7187aa;
        border-radius: 50%;
    }

    /* ARTICLE ACTIONS */

    .article-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 28px;
        position: relative;
        z-index: 2;
    }

    /* ARTICLE BODY */

    .article-reading-card {
        background: linear-gradient(145deg, #151f34, #111a2d);
        border: 1px solid #293a56;
        border-top: none;
        border-radius: 0 0 19px 19px;
        padding: 43px 48px;
        box-shadow: 0 14px 35px rgba(0, 0, 0, .13);
    }

    .article-body {
        color: #cbd6e8;
        font-size: 1.075rem;
        line-height: 2.05;
        overflow-wrap: anywhere;
        word-break: normal;
    }

    .article-body p {
        color: #cbd6e8;
        margin-bottom: 27px;
    }

    .article-body p:last-child {
        margin-bottom: 0;
    }

    .article-end {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 39px;
        padding-top: 25px;
        border-top: 1px solid #293a56;
        color: #8faaff;
        font-size: .82rem;
        font-weight: 750;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .article-end-mark {
        width: 27px;
        height: 27px;
        border-radius: 9px;
        background: rgba(99, 139, 255, .17);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* AUTHOR FOOTER */

    .article-author-panel {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 23px;
        border: 1px solid #293a56;
        border-radius: 15px;
        background: #151f34;
        margin-top: 22px;
    }

    .article-author-panel .author-avatar {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        font-size: 1.1rem;
    }

    .author-panel-label {
        font-size: .72rem;
        color: #8da8df;
        font-weight: 750;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        margin-bottom: 3px;
    }

    .author-panel-name {
        color: #f1f5ff;
        font-weight: 750;
        margin: 0;
    }

    /* COMMENTS SECTION */

    .comments-section {
        margin-top: 53px;
        padding-bottom: 30px;
    }

    .comments-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 24px;
    }

    .comments-title {
        font-size: 1.65rem;
        font-weight: 850;
        letter-spacing: -.7px;
        margin-bottom: 5px;
    }

    .comments-subtitle {
        color: #94a5c0;
        font-size: .88rem;
        margin: 0;
    }

    .comments-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 37px;
        height: 34px;
        padding: 0 10px;
        border-radius: 10px;
        background: rgba(99, 139, 255, .13);
        border: 1px solid rgba(99, 139, 255, .2);
        color: #a9beff;
        font-weight: 750;
    }

    /* INDIVIDUAL COMMENT */

    .comment-card {
        background: linear-gradient(145deg, #172239, #131e31);
        border: 1px solid #293a56;
        border-radius: 15px;
        margin-bottom: 14px;
        padding: 21px;
        transition: all .22s ease;
    }

    .comment-card:hover {
        border-color: rgba(99, 139, 255, .35);
        transform: translateY(-2px);
    }

    .comment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .comment-author {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .comment-avatar {
        width: 37px;
        height: 37px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #bbccff;
        background: rgba(99, 139, 255, .17);
        border: 1px solid rgba(99, 139, 255, .16);
        font-weight: 800;
        flex-shrink: 0;
    }

    .comment-name {
        color: #f1f5ff;
        font-weight: 750;
        font-size: .9rem;
    }

    .comment-time {
        color: #8495b0;
        font-size: .77rem;
    }

    .comment-body {
        color: #bac8dd;
        font-size: .94rem;
        line-height: 1.8;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        margin: 0;
    }

    .comment-actions {
        margin-top: 16px;
    }

    .comment-actions .btn {
        font-size: .76rem;
        padding: 6px 11px;
    }

    /* EMPTY COMMENTS */

    .empty-comments {
        text-align: center;
        padding: 36px 20px;
        border: 1px dashed #344665;
        border-radius: 16px;
        background: rgba(255, 255, 255, .02);
        margin-bottom: 22px;
    }

    .empty-comments-icon {
        width: 52px;
        height: 52px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: rgba(99, 139, 255, .13);
        color: #9db6ff;
        font-size: 1.5rem;
        margin-bottom: 14px;
    }

    .empty-comments h4 {
        font-size: 1.1rem;
        font-weight: 800;
    }

    /* COMMENT FORM */

    .comment-form-card {
        background: linear-gradient(145deg, #19253d, #131d31);
        border: 1px solid #30415f;
        border-radius: 18px;
        padding: 26px;
        margin-top: 27px;
    }

    .comment-form-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 19px;
    }

    .comment-form-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: rgba(99, 139, 255, .16);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #a9beff;
        font-size: 1.2rem;
    }

    .comment-form-heading h4 {
        font-size: 1.08rem;
        font-weight: 800;
        margin: 0;
    }

    .comment-form-heading p {
        font-size: .81rem;
        margin: 2px 0 0;
    }

    .comment-textarea {
        min-height: 125px;
        resize: vertical;
        line-height: 1.7;
    }

    .comment-submit {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 13px;
        margin-top: 15px;
    }

    .comment-hint {
        color: #8596b1;
        font-size: .77rem;
    }

    /* LOGIN PROMPT */

    .comment-login-prompt {
        background: rgba(99, 139, 255, .08);
        border: 1px solid rgba(99, 139, 255, .25);
        border-radius: 15px;
        padding: 22px;
        margin-top: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .comment-login-prompt p {
        margin: 0;
        font-size: .91rem;
    }

    /* MOBILE */

    @media (max-width: 767px) {
        .article-header {
            padding: 29px 23px;
        }

        .article-title {
            letter-spacing: -1px;
        }

        .article-reading-card {
            padding: 29px 23px;
        }

        .article-body {
            font-size: 1rem;
            line-height: 1.9;
        }

        .comments-title {
            font-size: 1.4rem;
        }

        .comment-form-card {
            padding: 21px 17px;
        }

        .article-header::after {
            font-size: 7rem;
            bottom: -30px;
        }
    }

    @media (max-width: 400px) {
        .article-meta {
            gap: 9px;
            font-size: .78rem;
        }

        .article-actions .btn {
            flex: 1;
        }
    }
</style>
@endpush

@section('content')

@php
    $articleDate = $post->published_at ?? $post->created_at;
@endphp

<div class="article-page">

    {{-- BACK LINK --}}

    <a href="{{ route('posts.index') }}" class="article-back">
        &larr; Back to articles
    </a>

    {{-- ARTICLE HEADER --}}

    <article>

        <header class="article-header">

            <div class="article-category-label">
                {{ $post->category->name }}
            </div>

            <h1 class="article-title">
                {{ $post->title }}
            </h1>

            <div class="article-meta">

                <div class="article-meta-author">

                    <div class="author-avatar">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>

                    <div>
                        <div class="small">Written by</div>
                        <strong>{{ $post->user->name }}</strong>
                    </div>

                </div>

                <span class="meta-divider"></span>

                <span>
                    {{ $articleDate->format('F d, Y') }}
                </span>

                <span class="meta-divider"></span>

                <span>
                    {{ $articleDate->diffForHumans() }}
                </span>

            </div>

            {{-- POST OWNER ACTIONS --}}

            @auth

                @if(auth()->id() === $post->user_id)

                    <div class="article-actions">

                        <a href="{{ route('posts.edit', $post) }}"
                           class="btn btn-outline-primary btn-sm">
                            Edit Article
                        </a>

                        <form action="{{ route('posts.destroy', $post) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this post?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger btn-sm">
                                Delete Article
                            </button>

                        </form>

                    </div>

                @endif

            @endauth

        </header>

        {{-- ARTICLE CONTENT --}}

        <div class="article-reading-card">

            <div class="article-body">
                {!! nl2br(e($post->body)) !!}
            </div>

            <div class="article-end">
                <span class="article-end-mark">✦</span>
                End of Article
            </div>

        </div>

    </article>

    {{-- AUTHOR INFORMATION --}}

    <div class="article-author-panel">

        <div class="author-avatar">
            {{ strtoupper(substr($post->user->name, 0, 1)) }}
        </div>

        <div>
            <div class="author-panel-label">
                Article Contributor
            </div>

            <p class="author-panel-name">
                {{ $post->user->name }}
            </p>

        </div>

    </div>

    {{-- COMMENTS SECTION --}}

    <section class="comments-section" id="comments">

        <div class="comments-heading">

            <div>
                <div class="section-kicker">Join the conversation</div>

                <h2 class="comments-title">
                    Campus Discussion
                </h2>

                <p class="comments-subtitle">
                    Share your thoughts and engage with other students.
                </p>
            </div>

            <span class="comments-count">
                {{ $post->comments->count() }}
            </span>

        </div>

        {{-- EXISTING COMMENTS --}}

        @forelse($post->comments as $comment)

            <div class="comment-card">

                <div class="comment-header">

                    <div class="comment-author">

                        <div class="comment-avatar">
                            {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                        </div>

                        <div>
                            <div class="comment-name">
                                {{ $comment->user->name }}
                            </div>

                            <div class="comment-time">
                                {{ $comment->created_at->diffForHumans() }}
                            </div>
                        </div>

                    </div>

                </div>

                <p class="comment-body">{{ $comment->body }}</p>

                {{-- COMMENT OWNER ACTION --}}

                @auth

                    @if(auth()->id() === $comment->user_id)

                        <div class="comment-actions">

                            <form action="{{ route('comments.destroy', $comment) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this comment?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm">
                                    Delete Comment
                                </button>

                            </form>

                        </div>

                    @endif

                @endauth

            </div>

        @empty

            <div class="empty-comments">

                <div class="empty-comments-icon">
                    ✦
                </div>

                <h4>Start the conversation</h4>

                <p class="mb-0">
                    No comments yet. Share your thoughts and be the first to join the discussion.
                </p>

            </div>

        @endforelse

        {{-- ADD COMMENT FORM --}}

        @auth

            <div class="comment-form-card">

                <div class="comment-form-heading">

                    <div class="comment-form-icon">
                        ✎
                    </div>

                    <div>
                        <h4>Leave a Comment</h4>

                        <p>
                            Your contribution makes the conversation better.
                        </p>
                    </div>

                </div>

                <form action="{{ route('comments.store', $post) }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">

                        <label for="comment-body" class="form-label">
                            Your message
                        </label>

                        <textarea
                            id="comment-body"
                            name="body"
                            class="form-control comment-textarea"
                            rows="4"
                            placeholder="What are your thoughts on this article?"
                            required
                        >{{ old('body') }}</textarea>

                    </div>

                    <div class="comment-submit">

                        <span class="comment-hint">
                            Keep it respectful. Share constructive thoughts.
                        </span>

                        <button type="submit" class="btn btn-primary">
                            Post Comment &rarr;
                        </button>

                    </div>

                </form>

            </div>

        @else

            <div class="comment-login-prompt">

                <p>
                    <strong class="text-white">Have something to say?</strong>
                    Sign in to join the discussion.
                </p>

                <a href="{{ route('login') }}"
                   class="btn btn-primary btn-sm">
                    Login to Comment &rarr;
                </a>

            </div>

        @endauth

    </section>

</div>

@endsection
