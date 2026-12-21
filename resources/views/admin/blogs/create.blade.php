@extends('layouts.admin')
@section('content')
<div class="container">
  <h3>Create Blog</h3>
  @if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

  <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3"><label>Title</label><input name="title" class="form-control" value="{{ old('title') }}"></div>
    <div class="mb-3"><label>Slug (optional)</label><input name="slug" class="form-control" value="{{ old('slug') }}"></div>
    <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
    <div class="mb-3"><label>Excerpt</label><textarea name="excerpt" class="form-control">{{ old('excerpt') }}</textarea></div>
    <div class="mb-3"><label>Content</label><textarea name="content" class="form-control" rows="8">{{ old('content') }}</textarea></div>
    <button class="btn btn-primary">Save</button>
  </form>
</div>
@endsection
