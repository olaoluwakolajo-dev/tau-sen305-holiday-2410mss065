@extends('layouts.app')

@section('title', 'Explore Categories')

@push('styles')
<style>
    .categories-hero {
        position: relative;
        overflow: hidden;
        padding: 43px;
        border: 1px solid rgba(99, 139, 255, .2);
        border-radius: 23px;
        background:
            radial-gradient(circle at 90% 15%, rgba(151, 113, 255, .2), transparent 35%),
            linear-gradient(135deg, #182945, #111b30);
        margin: 15px 0 38px;
    }

    .categories-eyebrow {
        color: #9db6ff;
        font-size: .73rem;
        font-weight: 800;
        letter-spacing: 1.6px;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .categories-title {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 850;
        letter-spacing: -1.5px;
        margin-bottom: 13px;
    }

    .categories-description {
        max-width: 580px;
        color: #aabbd4;
        font-size: .98rem;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .category-summary {
        display: flex;
        gap: 24px;
        margin-top: 26px;
        flex-wrap: wrap;
    }

    .category-summary-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .summary-value {
        color: white;
        font-size: 1.25rem;
        font-weight: 850;
    }

    .summary-label {
        color: #91a3c0;
        font-size: .77rem;
    }

    .summary-divider {
        width: 1px;
        background: rgba(157, 182, 255, .2);
    }

    .category-section-title {
        font-size: 1.45rem;
        font-weight: 850;
        letter-spacing: -.6px;
    }

    .category-section-subtitle {
        color: #96a7c0;
        font-size: .87rem;
        margin-top: 5px;
    }

    /* CATEGORY CARDS */

    .category-card {
        height: 100%;
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #19253d, #131e32);
        border: 1px solid #293a56;
        border-radius: 17px;
        padding: 25px;
        display: flex;
        flex-direction: column;
        transition: all .25s ease;
    }

    .category-card:hover {
        transform: translateY(-6px);
        border-color: rgba(99, 139, 255, .5);
        box-shadow: 0 17px 38px rgba(0, 0, 0, .2);
    }

    .category-card::after {
        content: "";
        position: absolute;
        width: 145px;
        height: 145px;
        border-radius: 50%;
        right: -55px;
        top: -65px;
        background: var(--category-glow);
        filter: blur(5px);
        opacity: .13;
        pointer-events: none;
    }

    .category-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
        position: relative;
        z-index: 1;
    }

    .category-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: var(--category-bg);
        border: 1px solid var(--category-border);
        color: var(--category-color);
        font-size: 1.55rem;
        font-weight: 800;
        transition: transform .25s ease;
    }

    .category-card:hover .category-icon {
        transform: scale(1.08) rotate(-5deg);
    }

    .category-index {
        color: #7286a7;
        font-size: .75rem;
        font-weight: 750;
        letter-spacing: 1px;
    }

    .category-card h3 {
        font-size: 1.24rem;
        font-weight: 850;
        margin-bottom: 10px;
        letter-spacing: -.4px;
    }

    .category-card-description {
        color: #9fadc4;
        font-size: .86rem;
        line-height: 1.75;
        margin-bottom: 23px;
        flex: 1;
    }

    .category-card-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 17px;
        border-top: 1px solid rgba(145, 165, 200, .14);
    }

    .category-post-count {
        color: #a8b8d0;
        font-size: .78rem;
        font-weight: 650;
    }

    .category-explore {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #99b3ff;
        font-size: .83rem;
        font-weight: 750;
    }

    .category-card:hover .category-explore {
        color: white;
        gap: 11px;
    }

    /* COLOUR VARIATIONS */

    .accent-blue {
        --category-color: #9db7ff;
        --category-bg: rgba(99, 139, 255, .15);
        --category-border: rgba(99, 139, 255, .2);
        --category-glow: #5685ff;
    }

    .accent-violet {
        --category-color: #c0a8ff;
        --category-bg: rgba(167, 139, 250, .15);
        --category-border: rgba(167, 139, 250, .2);
        --category-glow: #9271f5;
    }

    .accent-cyan {
        --category-color: #86dcf7;
        --category-bg: rgba(56, 189, 248, .13);
        --category-border: rgba(56, 189, 248, .2);
        --category-glow: #38bdf8;
    }

    .accent-green {
        --category-color: #80e3b9;
        --category-bg: rgba(52, 211, 153, .13);
        --category-border: rgba(52, 211, 153, .2);
        --category-glow: #34d399;
    }

    .accent-orange {
        --category-color: #ffc18a;
        --category-bg: rgba(251, 146, 60, .13);
        --category-border: rgba(251, 146, 60, .2);
        --category-glow: #fb923c;
    }

    /* EMPTY STATE */

    .categories-empty {
        text-align: center;
        padding: 60px 20px;
        border: 1px dashed #344665;
        border-radius: 18px;
        background: rgba(255, 255, 255, .02);
    }

    .categories-empty-icon {
        width: 62px;
        height: 62px;
        margin: 0 auto 19px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 17px;
        background: rgba(99, 139, 255, .13);
        color: #a9beff;
        font-size: 1.7rem;
    }

    /* BOTTOM CALLOUT */

    .categories-callout {
        position: relative;
        overflow: hidden;
        padding: 31px;
        text-align: center;
        border-radius: 18px;
        border: 1px solid rgba(99, 139, 255, .24);
        background:
            radial-gradient(circle at 50% 100%, rgba(113, 100, 255, .17), transparent 60%),
            #14213a;
    }

    .categories-callout h3 {
        font-size: 1.35rem;
        font-weight: 850;
    }

    .categories-callout p {
        color: #a2b1ca;
        font-size: .9rem;
        margin-bottom: 19px;
    }

    @media (max-width: 575px) {
        .categories-hero {
            padding: 29px 22px;
            border-radius: 18px;
        }

        .categories-title {
            letter-spacing: -1px;
        }

        .category-summary {
            gap: 15px;
        }

        .category-card {
            padding: 21px;
        }

        .categories-callout {
            padding: 26px 19px;
        }
    }
</style>
@endpush

@section('content')

@php
    $categoryStyles = [
        'academics' => [
            'icon' => '✧',
            'accent' => 'accent-blue',
            'description' => 'Academic discoveries, learning resources, research and opportunities to grow intellectually.',
        ],
        'campus-news' => [
            'icon' => '◈',
            'accent' => 'accent-violet',
            'description' => 'Stay informed about university announcements, campus developments and student affairs.',
        ],
        'student-life' => [
            'icon' => '☼',
            'accent' => 'accent-green',
            'description' => 'Explore student experiences, friendships, wellness, creativity and everyday university life.',
        ],
        'campus-sports' => [
            'icon' => '◎',
            'accent' => 'accent-orange',
            'description' => 'Follow campus competitions, sporting events, teams and memorable sporting moments.',
        ],
        'events-opportunities' => [
            'icon' => '✦',
            'accent' => 'accent-cyan',
            'description' => 'Discover workshops, career events, internships and opportunities to develop new skills.',
        ],
    ];

    $totalPublishedPosts = $categories->sum('posts_count');
@endphp

{{-- PAGE HERO --}}

<section class="categories-hero">

    <div class="categories-eyebrow">
        ✦ &nbsp; Explore your interests
    </div>

    <h1 class="categories-title">
        Find your next <span class="text-primary">interesting read.</span>
    </h1>

    <p class="categories-description">
        From academic discoveries to campus experiences,
        explore the topics that matter to you and discover
        stories from across the TAU community.
    </p>

    <div class="category-summary">

        <div class="category-summary-item">
            <div>
                <div class="summary-value">
                    {{ $categories->count() }}
                </div>
                <div class="summary-label">Topics to explore</div>
            </div>
        </div>

        <div class="summary-divider"></div>

        <div class="category-summary-item">
            <div>
                <div class="summary-value">
                    {{ $totalPublishedPosts }}
                </div>
                <div class="summary-label">Published articles</div>
            </div>
        </div>

    </div>

</section>

{{-- CATEGORY GRID --}}

<section class="mb-5">

    <div class="mb-4">

        <div class="section-kicker">
            Find what interests you
        </div>

        <h2 class="category-section-title">
            Explore Categories
        </h2>

        <p class="category-section-subtitle">
            Choose a topic and discover something worth reading.
        </p>

    </div>

    <div class="row g-4">

        @forelse($categories as $index => $category)

            @php
                $design = $categoryStyles[$category->slug] ?? [
                    'icon' => '✦',
                    'accent' => 'accent-blue',
                    'description' => 'Explore interesting articles and conversations from this topic.',
                ];
            @endphp

            <div class="col-sm-6 col-lg-4">

                <article class="category-card {{ $design['accent'] }}">

                    <div class="category-card-top">

                        <div class="category-icon" aria-hidden="true">
                            {{ $design['icon'] }}
                        </div>

                        <span class="category-index">
                            TOPIC {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                    </div>

                    <h3>
                        {{ $category->name }}
                    </h3>

                    <p class="category-card-description">
                        {{ $design['description'] }}
                    </p>

                    <div class="category-card-bottom">

                        <span class="category-post-count">
                            {{ $category->posts_count }}
                            {{ \Illuminate\Support\Str::plural('article', $category->posts_count) }}
                        </span>

                        <a
                            href="{{ route('posts.index', ['category' => $category->slug]) }}"
                            class="category-explore"
                        >
                            Explore Articles <span>&rarr;</span>
                        </a>

                    </div>

                </article>

            </div>

        @empty

            <div class="col-12">

                <div class="categories-empty">

                    <div class="categories-empty-icon">
                        ✦
                    </div>

                    <h3 class="fw-bold">
                        No categories available yet
                    </h3>

                    <p class="mt-2 mb-0">
                        Check back soon for interesting campus topics and articles.
                    </p>

                </div>

            </div>

        @endforelse

    </div>

</section>

{{-- COMMUNITY CALLOUT --}}

<section class="categories-callout mb-4">

    <div class="section-kicker">
        YOUR COMMUNITY, YOUR STORIES
    </div>

    <h3>
        Have something interesting to share?
    </h3>

    <p>
        Your ideas and experiences could inspire another student.
        Become part of the conversation.
    </p>

    @auth

        <a href="{{ route('posts.create') }}"
           class="btn btn-primary">
            Write Your Story &rarr;
        </a>

    @else

        <a href="{{ route('register') }}"
           class="btn btn-primary">
            Join the Community &rarr;
        </a>

    @endauth

</section>

@endsection
