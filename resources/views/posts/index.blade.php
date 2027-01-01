@extends('layouts.app')

@section('title', 'Discover Campus Stories')

@push('styles')
<style>
    /* HOMEPAGE HERO */

    .home-hero {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(99, 139, 255, .18);
        border-radius: 26px;
        padding: 55px 42px;
        background:
            radial-gradient(circle at 85% 20%, rgba(123, 97, 255, .22), transparent 35%),
            radial-gradient(circle at 10% 100%, rgba(61, 125, 255, .16), transparent 38%),
            linear-gradient(135deg, #14213c, #10182d 65%, #171b39);
        margin-bottom: 38px;
    }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: rgba(99, 139, 255, .13);
        border: 1px solid rgba(99, 139, 255, .24);
        color: #9db6ff;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: .76rem;
        font-weight: 750;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .hero-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #6ee7b7;
        box-shadow: 0 0 10px #6ee7b7;
    }

    .hero-title {
        font-size: clamp(2.5rem, 5vw, 4.2rem);
        font-weight: 850;
        letter-spacing: -2.7px;
        line-height: 1.12;
        margin: 23px 0 17px;
        max-width: 720px;
    }

    .hero-title span {
        background: linear-gradient(110deg, #76a0ff, #b5a2ff);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .hero-description {
        font-size: 1.08rem;
        line-height: 1.8;
        max-width: 520px;
        color: #aebbd2;
    }

    .hero-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 27px;
    }

    .hero-visual {
        min-height: 270px;
        height: 100%;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-orb {
        position: absolute;
        width: 245px;
        height: 245px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(91, 132, 255, .34), rgba(151, 113, 255, .12));
        border: 1px solid rgba(157, 182, 255, .2);
        box-shadow: 0 0 80px rgba(99, 139, 255, .18);
    }

    .hero-orb::before,
    .hero-orb::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(157, 182, 255, .18);
        border-radius: 50%;
    }

    .hero-orb::before {
        inset: 20px;
    }

    .hero-orb::after {
        inset: 43px;
    }

    .hero-visual-card {
        position: relative;
        z-index: 2;
        width: min(100%, 300px);
        background: rgba(19, 30, 53, .87);
        border: 1px solid rgba(157, 182, 255, .23);
        border-radius: 19px;
        padding: 22px;
        transform: rotate(-4deg);
        box-shadow: 0 24px 55px rgba(0, 0, 0, .3);
        backdrop-filter: blur(12px);
    }

    .visual-label {
        color: #8daaff;
        font-size: .69rem;
        font-weight: 750;
        letter-spacing: 1.6px;
    }

    .visual-title {
        font-size: 1.35rem;
        font-weight: 800;
        line-height: 1.3;
        color: white;
        margin: 16px 0;
    }

    .visual-line {
        height: 6px;
        border-radius: 10px;
        background: rgba(174, 187, 210, .17);
        margin-top: 10px;
    }

    .visual-line.short {
        width: 65%;
    }

    .visual-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 23px;
        padding-top: 15px;
        border-top: 1px solid rgba(157, 182, 255, .15);
    }

    .visual-tag {
        background: rgba(99, 139, 255, .15);
        color: #a9bdff;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: .7rem;
        font-weight: 700;
    }

    .visual-stars {
        color: #fbbf24;
        letter-spacing: 3px;
    }

    /* SEARCH */

    .home-search {
        padding: 13px;
        border-radius: 17px;
        background: linear-gradient(145deg, #17243c, #121c30);
        border: 1px solid var(--border);
        box-shadow: 0 10px 30px rgba(0, 0, 0, .12);
        margin-bottom: 37px;
    }

    .home-search .form-control,
    .home-search .form-select {
        min-height: 49px;
    }

    .search-icon-label {
        color: #aebbd2;
        font-weight: 650;
        font-size: .84rem;
        margin-bottom: 10px;
    }

    /* SECTION HEADINGS */

    .section-kicker {
        color: #89a9ff;
        font-size: .73rem;
        letter-spacing: 1.8px;
        font-weight: 750;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .section-heading {
        font-size: 1.55rem;
        font-weight: 800;
        letter-spacing: -.7px;
        margin-bottom: 0;
    }

    .section-description {
        font-size: .9rem;
        margin-top: 6px;
    }

    /* CATEGORY PILLS */

    .category-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 36px;
    }

    .category-pill {
        display: inline-flex;
        align-items: center;
        padding: 9px 15px;
        border: 1px solid var(--border);
        border-radius: 30px;
        background: rgba(255, 255, 255, .025);
        color: #aebbd2;
        font-size: .84rem;
        font-weight: 650;
        transition: all .22s ease;
    }

    .category-pill:hover,
    .category-pill.active {
        background: rgba(99, 139, 255, .15);
        color: #b4c6ff;
        border-color: rgba(99, 139, 255, .5);
        transform: translateY(-2px);
    }

    /* FEATURED STORY */

    .featured-story {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        background: linear-gradient(120deg, #192946, #17213a);
        border: 1px solid rgba(99, 139, 255, .28);
        padding: 30px;
        margin-bottom: 43px;
        transition: all .25s ease;
    }

    .featured-story:hover {
        border-color: rgba(99, 139, 255, .55);
        box-shadow: 0 16px 38px rgba(0, 0, 0, .2);
    }

    .featured-story::after {
        content: "TAU";
        position: absolute;
        right: 18px;
        bottom: -72px;
        color: rgba(255, 255, 255, .025);
        font-size: 12rem;
        font-weight: 900;
        letter-spacing: -10px;
        pointer-events: none;
    }

    .featured-label {
        color: #9db6ff;
        font-size: .73rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.7px;
    }

    .featured-title {
        font-size: clamp(1.55rem, 3vw, 2.15rem);
        line-height: 1.25;
        font-weight: 800;
        letter-spacing: -1px;
        margin: 16px 0;
        max-width: 730px;
    }

    .featured-title a {
        color: white;
        text-decoration: none;
    }

    .featured-title a:hover {
        color: #a8beff;
    }

    .featured-excerpt {
        font-size: .97rem;
        line-height: 1.85;
        max-width: 760px;
        color: #b0bed6;
    }

    .featured-meta {
        display: flex;
        align-items: center;
        gap: 13px;
        flex-wrap: wrap;
        color: #aab9d1;
        font-size: .83rem;
        margin-top: 19px;
    }

    .featured-separator {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #718ab7;
    }

    .featured-action {
        margin-top: 23px;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-weight: 700;
    }

    /* ARTICLE CARDS */

    .article-card {
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 1px solid var(--border);
        border-radius: 17px;
        background: linear-gradient(150deg, #19253c, #131e32);
        overflow: hidden;
        transition: all .26s ease;
    }

    .article-card:hover {
        transform: translateY(-6px);
        border-color: rgba(99, 139, 255, .52);
        box-shadow: 0 18px 38px rgba(0, 0, 0, .22);
    }

    .article-card-accent {
        height: 3px;
        width: 100%;
        background: linear-gradient(90deg, #5685ff, #9b83ff);
        transform: scaleX(.25);
        transform-origin: left;
        transition: transform .3s ease;
    }

    .article-card:hover .article-card-accent {
        transform: scaleX(1);
    }

    .article-card-content {
        padding: 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .article-category {
        display: inline-flex;
        align-self: flex-start;
        padding: 6px 10px;
        background: rgba(99, 139, 255, .14);
        border: 1px solid rgba(99, 139, 255, .16);
        color: #a8bdff;
        border-radius: 7px;
        font-size: .7rem;
        font-weight: 750;
        letter-spacing: .25px;
        margin-bottom: 16px;
    }

    .article-title {
        font-size: 1.11rem;
        font-weight: 800;
        line-height: 1.45;
        letter-spacing: -.3px;
        margin-bottom: 11px;
    }

    .article-title a {
        color: #f0f4ff;
        text-decoration: none;
        transition: color .2s ease;
    }

    .article-title a:hover {
        color: #91afff;
    }

    .article-excerpt {
        color: #9eacc5;
        font-size: .88rem;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .article-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        border-top: 1px solid rgba(145, 165, 200, .14);
        padding-top: 15px;
        margin-top: auto;
    }

    .article-author {
        color: #c1cee2;
        font-size: .79rem;
        font-weight: 650;
    }

    .article-date {
        color: #8394b0;
        font-size: .76rem;
    }

    /* EMPTY STATE */

    .empty-state {
        text-align: center;
        padding: 55px 20px;
        border-radius: 19px;
        border: 1px dashed #344665;
        background: rgba(255, 255, 255, .02);
    }

    .empty-symbol {
        width: 65px;
        height: 65px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        background: rgba(99, 139, 255, .13);
        color: #a9beff;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    /* PAGINATION */

    .home-pagination nav {
        display: flex;
        justify-content: center;
    }

    .home-pagination .pagination {
        gap: 5px;
    }

    /* RESPONSIVE */

    @media (max-width: 991px) {
        .home-hero {
            padding: 43px 30px;
        }

        .hero-visual {
            margin-top: 30px;
        }
    }

    @media (max-width: 575px) {
        .home-hero {
            padding: 32px 21px;
            border-radius: 20px;
        }

        .hero-title {
            letter-spacing: -1.7px;
        }

        .hero-visual {
            min-height: 245px;
        }

        .featured-story {
            padding: 23px;
        }

        .article-card-content {
            padding: 19px;
        }

        .home-search {
            padding: 11px;
        }

        .section-heading {
            font-size: 1.35rem;
        }
    }
</style>
@endpush

@section('content')

@php
    $featuredPost = $posts->first();
    $remainingPosts = $posts->getCollection()->skip(1);
@endphp

{{-- HERO SECTION --}}

<section class="home-hero">

    <div class="row align-items-center position-relative">

        <div class="col-lg-7">

            <span class="hero-eyebrow">
                <span class="hero-dot"></span>
                Your university community
            </span>

            <h1 class="hero-title">
                Your campus.
                Your stories.
                <span>Your space.</span>
            </h1>

            <p class="hero-description">
                Discover fresh perspectives, explore campus happenings,
                share your ideas and connect with the voices that make
                university life interesting.
            </p>

            <div class="hero-actions">

                <a href="#latest-articles" class="btn btn-primary">
                    Explore Stories &nbsp; &rarr;
                </a>

                @auth
                    <a href="{{ route('posts.create') }}"
                       class="btn btn-outline-primary">
                        + Share Your Story
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="btn btn-outline-primary">
                        Join the Community
                    </a>
                @endauth

            </div>

        </div>

        <div class="col-lg-5">

            <div class="hero-visual">

                <div class="hero-orb"></div>

                <div class="hero-visual-card">

                    <div class="visual-label">
                        THE CAMPUS EDITION
                    </div>

                    <div class="visual-title">
                        Ideas worth sharing.
                        Stories worth reading.
                    </div>

                    <div class="visual-line"></div>
                    <div class="visual-line"></div>
                    <div class="visual-line short"></div>

                    <div class="visual-bottom">
                        <span class="visual-tag">TAU COMMUNITY</span>
                        <span class="visual-stars">✦ ✦ ✦</span>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- SEARCH AND FILTER --}}

<section class="home-search">

    <div class="search-icon-label">
        Discover something interesting
    </div>

    <form action="{{ route('posts.index') }}" method="GET">

        <div class="row g-3 align-items-center">

            <div class="col-lg-6">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search stories, topics and campus news..."
                    value="{{ request('search') }}"
                    aria-label="Search blog posts"
                >

            </div>

            <div class="col-lg-4">

                <select name="category"
                        class="form-select"
                        aria-label="Filter by category">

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

            <div class="col-lg-2">

                <button type="submit" class="btn btn-primary w-100">
                    Search &rarr;
                </button>

            </div>

        </div>

    </form>

</section>

{{-- CATEGORY QUICK LINKS --}}

<section class="mb-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <div class="section-kicker">Find your interests</div>
            <h2 class="section-heading">Explore Topics</h2>
        </div>

        <a href="{{ route('categories.index') }}"
           class="small fw-semibold">
            All categories &rarr;
        </a>

    </div>

    <div class="category-pills">

        <a href="{{ route('posts.index') }}"
           class="category-pill {{ !request('category') ? 'active' : '' }}">
            ✦ All Stories
        </a>

        @foreach($categories as $category)

            <a
                href="{{ route('posts.index', ['category' => $category->slug]) }}"
                class="category-pill {{ request('category') === $category->slug ? 'active' : '' }}"
            >
                {{ $category->name }}
            </a>

        @endforeach

    </div>

</section>

{{-- FEATURED STORY --}}

@if($featuredPost)

    <section class="mb-5">

        <div class="section-kicker">
            Fresh from the campus
        </div>

        <div class="featured-story">

            <div class="featured-label">
                ✦ &nbsp; EDITOR'S SPOTLIGHT
            </div>

            <span class="article-category mt-3 mb-0">
                {{ $featuredPost->category->name }}
            </span>

            <h2 class="featured-title">
                <a href="{{ route('posts.show', $featuredPost) }}">
                    {{ $featuredPost->title }}
                </a>
            </h2>

            <p class="featured-excerpt">
                {{ \Illuminate\Support\Str::limit(strip_tags($featuredPost->body), 280) }}
            </p>

            <div class="featured-meta">

                <span>
                    By <strong class="text-white">{{ $featuredPost->user->name }}</strong>
                </span>

                <span class="featured-separator"></span>

                <span>
                    {{ $featuredPost->published_at?->format('M d, Y') ?? $featuredPost->created_at->format('M d, Y') }}
                </span>

            </div>

            <a href="{{ route('posts.show', $featuredPost) }}"
               class="featured-action">
                Read Full Story &nbsp; &rarr;
            </a>

        </div>

    </section>

@endif

{{-- LATEST ARTICLES --}}

<section id="latest-articles" class="mb-4">

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4">

        <div>

            <div class="section-kicker">Stay in the loop</div>

            <h2 class="section-heading">
                Latest Articles
            </h2>

            <p class="section-description mb-0">
                The latest ideas, updates and conversations from our campus community.
            </p>

        </div>

        <span class="text-muted small">
            {{ $posts->total() }} {{ Str::plural('story', $posts->total()) }} found
        </span>

    </div>

    <div class="row g-4">

        @forelse($remainingPosts as $post)

            <div class="col-sm-6 col-xl-4">

                <article class="article-card">

                    <div class="article-card-accent"></div>

                    <div class="article-card-content">

                        <span class="article-category">
                            {{ $post->category->name }}
                        </span>

                        <h3 class="article-title">

                            <a href="{{ route('posts.show', $post) }}">
                                {{ $post->title }}
                            </a>

                        </h3>

                        <p class="article-excerpt">
                            {{ \Illuminate\Support\Str::limit(strip_tags($post->body), 155) }}
                        </p>

                        <div class="article-footer">

                            <span class="article-author">
                                By {{ $post->user->name }}
                            </span>

                            <span class="article-date">
                                {{ $post->published_at?->format('M d, Y') ?? $post->created_at->format('M d, Y') }}
                            </span>

                        </div>

                    </div>

                </article>

            </div>

        @empty

            @if(!$featuredPost)

                <div class="col-12">

                    <div class="empty-state">

                        <div class="empty-symbol">
                            ✦
                        </div>

                        <h3 class="fw-bold">
                            No stories found
                        </h3>

                        <p class="mb-4">
                            We couldn't find any articles matching your search.
                            Try another topic or explore all campus stories.
                        </p>

                        <a href="{{ route('posts.index') }}"
                           class="btn btn-primary">
                            Explore All Stories &rarr;
                        </a>

                    </div>

                </div>

            @else

                <div class="col-12">

                    <div class="empty-state">

                        <div class="empty-symbol">✦</div>

                        <h4 class="fw-bold">You've caught up!</h4>

                        <p class="mb-0">
                            That's everything currently available on this page.
                        </p>

                    </div>

                </div>

            @endif

        @endforelse

    </div>

</section>

{{-- PAGINATION --}}

@if($posts->hasPages())

    <div class="home-pagination mt-5 mb-4">
        {{ $posts->links('pagination::bootstrap-5') }}
    </div>

@endif

{{-- COMMUNITY FOOTER CALLOUT --}}

<section class="featured-story mt-5 text-center">

    <div class="featured-label">
        YOUR VOICE MATTERS
    </div>

    <h2 class="featured-title mx-auto">
        Every student has a story worth sharing.
    </h2>

    <p class="featured-excerpt mx-auto">
        From academic discoveries to campus experiences,
        your perspective can inspire someone else.
    </p>

    @auth

        <a href="{{ route('posts.create') }}"
           class="btn btn-primary mt-2">
            Write Your Story &rarr;
        </a>

    @else

        <a href="{{ route('register') }}"
           class="btn btn-primary mt-2">
            Become Part of the Community &rarr;
        </a>

    @endauth

</section>

@endsection
