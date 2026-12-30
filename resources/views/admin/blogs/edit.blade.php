@extends('layouts.admin')

@section('title', 'Edit Blog - Open World IT')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">✏️ Edit Blog</h2>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="shadow-sm p-4 bg-white rounded">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div class="mb-3">
            <label class="form-label fw-bold">Title</label>
            <input type="text" name="title" value="{{ old('title', $blog->title) }}" class="form-control" maxlength="255" required>
        </div>

        <!-- Slug -->
        <div class="mb-3">
            <label class="form-label fw-bold">Slug (optional)</label>
            <input type="text" name="slug" value="{{ old('slug', $blog->slug) }}" class="form-control">
            <small class="text-muted">If left empty, slug will be auto-generated from the title.</small>
        </div>

        <!-- Image -->
        <div class="mb-3">
            <label class="form-label fw-bold">Image</label><br>
            @if($blog->image)
                <img src="{{ $blog->image_url }}" alt="Blog Image" class="img-thumbnail mb-2" style="max-height:150px;">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                    <label class="form-check-label" for="remove_image">Remove this image (the default image will be shown)</label>
                </div>
            @endif
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif">
            <small class="text-muted">Upload new image to replace the old one (JPG, PNG, WEBP or GIF, max 2 MB).</small>
        </div>

        <!-- Excerpt -->
        <div class="mb-3">
            <label class="form-label fw-bold">Excerpt</label>
            <textarea name="excerpt" id="blog-excerpt" class="form-control" rows="3" maxlength="255">{{ old('excerpt', $blog->excerpt) }}</textarea>
            <div class="d-flex justify-content-between">
                <small class="text-muted">Short summary shown on blog cards and in Google results. If empty, the start of the content is used.</small>
                <small class="text-muted" id="excerpt-counter"></small>
            </div>
        </div>

        <!-- Content -->
        <div class="mb-3">
            <label class="form-label fw-bold">Content</label>
            <textarea name="content" id="blog-content" class="form-control" rows="12">{{ old('content', $blog->content) }}</textarea>
        </div>

        <!-- Submit -->
        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">← Back</a>
            <button type="submit" class="btn btn-primary">Update Blog</button>
        </div>
    </form>
</div>

@include('admin.blogs._editor')
@endsection
