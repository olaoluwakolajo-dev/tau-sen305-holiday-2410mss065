@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="mb-4">
            <a href="{{ route('posts.show', $post) }}"
               class="text-decoration-none">
                &larr; Back to Post
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h2 class="fw-bold mb-2">Edit Your Post</h2>

                <p class="text-muted mb-4">
                    Update your article and save your changes.
                </p>

                <form action="{{ route('posts.update', $post) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Post Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ old('title', $post->title) }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Category
                        </label>

                        <select name="category_id"
                                class="form-select"
                                required>

                            <option value="">Select a category</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}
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
                            required
                        >{{ old('body', $post->body) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Publication Status
                        </label>

                        <select name="status" class="form-select" required>

                            <option value="draft"
                                {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>
                                Save as Draft
                            </option>

                            <option value="published"
                                {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>
                                Published
                            </option>

                        </select>
                    </div>

                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            Save Changes
                        </button>

                        <a href="{{ route('posts.show', $post) }}"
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