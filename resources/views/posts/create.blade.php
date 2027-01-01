@extends('layouts.app')

@section('title', 'Create a Story')

@push('styles')
<style>
    .editor-page {
        max-width: 1050px;
        margin: 0 auto;
        padding-bottom: 25px;
    }

    /* EDITOR HERO */

    .editor-hero {
        position: relative;
        overflow: hidden;
        padding: 33px;
        border: 1px solid rgba(99, 139, 255, .2);
        border-radius: 20px;
        background:
            radial-gradient(circle at 90% 10%, rgba(151, 113, 255, .19), transparent 35%),
            linear-gradient(135deg, #182945, #111b30);
        margin: 15px 0 28px;
    }

    .editor-eyebrow {
        color: #9db6ff;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: 1.6px;
        text-transform: uppercase;
        margin-bottom: 11px;
    }

    .editor-hero h1 {
        font-size: clamp(1.8rem, 4vw, 2.5rem);
        font-weight: 850;
        letter-spacing: -1.2px;
        margin-bottom: 10px;
    }

    .editor-hero p {
        color: #aabbd4;
        font-size: .92rem;
        margin: 0;
        line-height: 1.8;
    }

    .editor-hero-mark {
        position: absolute;
        right: 35px;
        top: 50%;
        transform: translateY(-50%);
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 23px;
        background: rgba(99, 139, 255, .13);
        border: 1px solid rgba(99, 139, 255, .22);
        color: #a9beff;
        font-size: 2.1rem;
        font-weight: 800;
    }

    /* EDITOR GRID */

    .editor-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 265px;
        gap: 22px;
        align-items: start;
    }

    .editor-card {
        background: linear-gradient(145deg, #19253d, #131e32);
        border: 1px solid #293a56;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .13);
    }

    .editor-card-header {
        padding: 22px 26px;
        border-bottom: 1px solid #293a56;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .editor-card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .editor-heading-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(99, 139, 255, .15);
        border: 1px solid rgba(99, 139, 255, .2);
        border-radius: 11px;
        color: #a9beff;
        font-size: 1.15rem;
    }

    .editor-card-heading h2 {
        font-size: 1.04rem;
        font-weight: 800;
        margin: 0;
    }

    .editor-card-heading p {
        font-size: .76rem;
        color: #8fa0bc;
        margin: 2px 0 0;
    }

    .editor-draft-badge {
        color: #a9beff;
        background: rgba(99, 139, 255, .13);
        border: 1px solid rgba(99, 139, 255, .2);
        padding: 6px 10px;
        border-radius: 20px;
        font-size: .71rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .editor-card-body {
        padding: 28px 26px;
    }

    /* FORM FIELDS */

    .editor-field {
        margin-bottom: 25px;
    }

    .editor-label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 9px;
    }

    .editor-label {
        color: #e4ebfa;
        font-size: .88rem;
        font-weight: 750;
        margin: 0;
    }

    .editor-label-hint {
        color: #7f91ae;
        font-size: .73rem;
    }

    .editor-input {
        min-height: 49px;
        font-size: .9rem;
        background: #10192c !important;
    }

    .editor-title-input {
        min-height: 57px;
        font-size: 1rem;
        font-weight: 600;
    }

    .editor-content-input {
        min-height: 300px;
        line-height: 1.9;
        font-size: .95rem;
        resize: vertical;
        padding: 17px;
    }

    .editor-input:focus {
        border-color: #7395ff;
        box-shadow: 0 0 0 3px rgba(99, 139, 255, .13);
    }

    .editor-helper {
        color: #8192ad;
        font-size: .77rem;
        margin-top: 8px;
        line-height: 1.6;
    }

    /* PUBLISHING STATUS */

    .status-field {
        padding: 19px;
        border: 1px solid #30415f;
        background: rgba(99, 139, 255, .045);
        border-radius: 13px;
    }

    .status-description {
        color: #9aabc5;
        font-size: .8rem;
        line-height: 1.65;
        margin-top: 10px;
        margin-bottom: 0;
    }

    /* ACTIONS */

    .editor-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 23px;
        border-top: 1px solid #293a56;
        margin-top: 28px;
    }

    .editor-actions-right {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .editor-actions .btn {
        min-height: 42px;
    }

    /* SIDEBAR */

    .editor-sidebar {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .editor-side-card {
        background: linear-gradient(145deg, #19253d, #131e32);
        border: 1px solid #293a56;
        border-radius: 16px;
        padding: 21px;
    }

    .editor-side-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #f0f4ff;
        font-size: .92rem;
        font-weight: 800;
        margin-bottom: 19px;
    }

    .editor-side-icon {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(99, 139, 255, .15);
        color: #a9beff;
    }

    .writing-tip {
        display: flex;
        gap: 11px;
        margin-bottom: 17px;
    }

    .writing-tip:last-child {
        margin-bottom: 0;
    }

    .writing-tip-mark {
        width: 7px;
        height: 7px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #88a7ff;
        margin-top: 7px;
    }

    .writing-tip strong {
        color: #e2eaff;
        display: block;
        font-size: .81rem;
        margin-bottom: 3px;
    }

    .writing-tip p {
        color: #91a2bd;
        font-size: .75rem;
        line-height: 1.65;
        margin: 0;
    }

    .editor-side-note {
        padding: 16px;
        border-radius: 12px;
        background: rgba(52, 211, 153, .07);
        border: 1px solid rgba(52, 211, 153, .16);
        color: #8fe0bd;
        font-size: .77rem;
        line-height: 1.7;
    }

    .editor-side-note strong {
        display: block;
        margin-bottom: 5px;
        color: #a7f3d0;
    }

    /* RESPONSIVE */

    @media (max-width: 850px) {
        .editor-layout {
            grid-template-columns: 1fr;
        }

        .editor-sidebar {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 575px) {
        .editor-hero {
            padding: 27px 21px;
        }

        .editor-hero-mark {
            display: none;
        }

        .editor-card-header {
            padding: 19px;
        }

        .editor-card-body {
            padding: 22px 19px;
        }

        .editor-sidebar {
            grid-template-columns: 1fr;
        }

        .editor-actions {
            align-items: stretch;
        }

        .editor-actions-right {
            width: 100%;
        }

        .editor-actions-right .btn {
            flex: 1;
        }

        .editor-actions > .btn {
            width: 100%;
        }

        .editor-content-input {
            min-height: 250px;
        }
    }
</style>
@endpush

@section('content')

<div class="editor-page">

    {{-- PAGE HEADER --}}

    <section class="editor-hero">

        <div class="editor-eyebrow">
            ✦ &nbsp; CREATE SOMETHING WORTH SHARING
        </div>

        <h1>Your story starts here.</h1>

        <p>
            Turn your ideas, experiences and perspectives into
            something the university community can enjoy.
        </p>

        <div class="editor-hero-mark" aria-hidden="true">
            ✎
        </div>

    </section>

    {{-- BACK LINK --}}

    <div class="mb-4">
        <a href="{{ route('posts.index') }}"
           class="text-decoration-none fw-semibold small">
            &larr; Back to Blog
        </a>
    </div>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div class="editor-layout">

            {{-- MAIN WRITING WORKSPACE --}}

            <section class="editor-card">

                <div class="editor-card-header">

                    <div class="editor-card-heading">

                        <div class="editor-heading-icon">
                            ✎
                        </div>

                        <div>
                            <h2>Article Editor</h2>
                            <p>Give your story a voice.</p>
                        </div>

                    </div>

                    <span class="editor-draft-badge">
                        NEW ARTICLE
                    </span>

                </div>

                <div class="editor-card-body">

                    {{-- TITLE --}}

                    <div class="editor-field">

                        <div class="editor-label-row">

                            <label for="title" class="editor-label">
                                Post Title
                            </label>

                            <span class="editor-label-hint">
                                Give your article a clear title
                            </span>

                        </div>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            class="form-control editor-input editor-title-input"
                            value="{{ old('title') }}"
                            placeholder="Give your story a memorable title..."
                            required
                        >

                        <div class="editor-helper">
                            Choose a title that clearly tells readers what your article is about.
                        </div>

                    </div>

                    {{-- CATEGORY --}}

                    <div class="editor-field">

                        <div class="editor-label-row">

                            <label for="category_id" class="editor-label">
                                Article Category
                            </label>

                        </div>

                        <select
                            id="category_id"
                            name="category_id"
                            class="form-select editor-input"
                            required
                        >

                            <option value="">
                                Choose where your article belongs
                            </option>

                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                        <div class="editor-helper">
                            Selecting the right category helps other students discover your story.
                        </div>

                    </div>

                    {{-- CONTENT --}}

                    <div class="editor-field">

                        <div class="editor-label-row">

                            <label for="body" class="editor-label">
                                Your Article
                            </label>

                            <span class="editor-label-hint">
                                Write naturally and clearly
                            </span>

                        </div>

                        <textarea
                            id="body"
                            name="body"
                            class="form-control editor-input editor-content-input"
                            rows="12"
                            placeholder="Start writing your article here...

Share your ideas, experiences, discoveries or campus news with the TAU community."
                            required
                        >{{ old('body') }}</textarea>

                        <div class="editor-helper">
                            Use paragraphs to organise your thoughts and make your article comfortable to read.
                        </div>

                    </div>

                    {{-- PUBLICATION STATUS --}}

                    <div class="editor-field mb-0">

                        <div class="editor-label-row">

                            <label for="status" class="editor-label">
                                Publication Status
                            </label>

                        </div>

                        <div class="status-field">

                            <select
                                id="status"
                                name="status"
                                class="form-select editor-input"
                                required
                            >

                                <option
                                    value="draft"
                                    {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}
                                >
                                    Save as Draft
                                </option>

                                <option
                                    value="published"
                                    {{ old('status') === 'published' ? 'selected' : '' }}
                                >
                                    Publish Now
                                </option>

                            </select>

                            <p class="status-description">
                                Draft posts are private to their authors.
                                Published articles become available to the blog community.
                            </p>

                        </div>

                    </div>

                    {{-- FORM ACTIONS --}}

                    <div class="editor-actions">

                        <a href="{{ route('posts.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>

                        <div class="editor-actions-right">

                            <button type="submit"
                                    class="btn btn-primary">
                                Create Article &rarr;
                            </button>

                        </div>

                    </div>

                </div>

            </section>

            {{-- WRITING SIDEBAR --}}

            <aside class="editor-sidebar">

                <div class="editor-side-card">

                    <h3 class="editor-side-title">
                        <span class="editor-side-icon">✦</span>
                        Writing Tips
                    </h3>

                    <div class="writing-tip">
                        <span class="writing-tip-mark"></span>
                        <div>
                            <strong>Start with a strong title</strong>
                            <p>Make readers curious about what your article offers.</p>
                        </div>
                    </div>

                    <div class="writing-tip">
                        <span class="writing-tip-mark"></span>
                        <div>
                            <strong>Keep it organised</strong>
                            <p>Use separate paragraphs so your ideas are easy to follow.</p>
                        </div>
                    </div>

                    <div class="writing-tip">
                        <span class="writing-tip-mark"></span>
                        <div>
                            <strong>Choose the right topic</strong>
                            <p>Place your article in the category that best describes it.</p>
                        </div>
                    </div>

                    <div class="writing-tip">
                        <span class="writing-tip-mark"></span>
                        <div>
                            <strong>Review before publishing</strong>
                            <p>Check spelling, clarity and accuracy before sharing.</p>
                        </div>
                    </div>

                </div>

                <div class="editor-side-note">
                    <strong>✦ Your voice matters</strong>
                    Your experiences and perspectives can help other students
                    learn, discover opportunities and feel connected.
                </div>

            </aside>

        </div>

    </form>

</div>

@endsection
