@extends('layouts.admin')

@section('title', 'Create Blog - Open World IT')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">📝 Create Blog</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="shadow-sm p-4 bg-white rounded">
        @csrf

        <!-- Title -->
        <div class="mb-3">
            <label class="form-label fw-bold">Title</label>
            <input type="text" name="title" value="{{ old('title') }}" class="form-control" maxlength="255" required>
        </div>

        <!-- Slug -->
        <div class="mb-3">
            <label class="form-label fw-bold">Slug (optional)</label>
            <input type="text" name="slug" value="{{ old('slug') }}" class="form-control" maxlength="255">
            <small class="text-muted">If left empty, slug will be auto-generated from the title.</small>
        </div>

        <!-- Image -->
        <div class="mb-3">
            <label class="form-label fw-bold">Image</label>
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif">
            <small class="text-muted">JPG, PNG, WEBP or GIF, max 2 MB. Recommended size: 1200 × 630.</small>
        </div>

        <!-- Excerpt -->
        <div class="mb-3">
            <label class="form-label fw-bold">Excerpt</label>
            <textarea name="excerpt" id="blog-excerpt" class="form-control" rows="3" maxlength="255">{{ old('excerpt') }}</textarea>
            <div class="d-flex justify-content-between">
                <small class="text-muted">Short summary shown on blog cards and in Google results. If empty, the start of the content is used.</small>
                <small class="text-muted" id="excerpt-counter"></small>
            </div>
        </div>

        <!-- Content -->
        <div class="mb-3">
            <label class="form-label fw-bold">Content</label>
            <textarea name="content" id="blog-content" class="form-control" rows="12">{{ old('content') }}</textarea>
        </div>

        <!-- Submit -->
        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">← Back</a>
            <button type="submit" class="btn btn-primary">Publish Blog</button>
        </div>
    </form>
</div>

@include('admin.blogs._editor')
@endsection
