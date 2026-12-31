@extends('layouts.app')

@section('title', 'Create New Post')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="mb-4">
            <a href="{{ route('posts.index') }}" class="text-decoration-none">
                &larr; Back to Blog
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h2 class="fw-bold mb-2">Create a New Post</h2>

                <p class="text-muted mb-4">
                    Share your ideas and start a conversation.
                </p>

                <form action="{{ route('posts.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Post Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ old('title') }}"
                            placeholder="Enter your post title"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Category
                        </label>

                        <select name="category_id" class="form-select" required>
                            <option value="">Select a category</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Post Content
                        </label>

                        <textarea
                            name="body"
                            class="form-control"
                            rows="10"
                            placeholder="Write your article here..."
                            required
                        >{{ old('body') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Publication Status
                        </label>

                        <select name="status" class="form-select" required>
                            <option value="draft"
                                {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>
                                Save as Draft
                            </option>

                            <option value="published"
                                {{ old('status') === 'published' ? 'selected' : '' }}>
                                Publish Now
                            </option>
                        </select>

                        <small class="text-muted">
                            Draft posts are private to their authors.
                        </small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Create Post
                        </button>

                        <a href="{{ route('posts.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection