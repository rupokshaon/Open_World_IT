@extends('layouts.admin')

@section('title', 'Blogs - Open World IT')

@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">📰 Blogs</h2>
    <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">+ New Blog</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr><th>ID</th><th>Image</th><th>Title</th><th>Created</th><th class="text-end">Action</th></tr>
      </thead>
      <tbody>
        @forelse($blogs as $b)
        <tr>
          <td>{{ $b->id }}</td>
          <td><img src="{{ $b->image_url }}" alt="" style="height:40px; width:70px; object-fit:cover; border-radius:4px;"></td>
          <td>
            <div class="fw-semibold">{{ $b->title }}</div>
            <small class="text-muted">/blogs/{{ $b->slug }}</small>
          </td>
          <td>{{ $b->created_at->format('d M Y') }}</td>
          <td class="text-end text-nowrap">
            <a href="{{ route('blogs.show', $b->slug) }}" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
            <a href="{{ route('admin.blogs.edit', $b) }}" class="btn btn-sm btn-secondary">Edit</a>
            <form action="{{ route('admin.blogs.destroy', $b) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this blog post?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="text-center text-muted py-4">No blog posts yet. Click “New Blog” to write the first one.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-3">
    {{ $blogs->links('pagination::bootstrap-5') }}
  </div>
</div>
@endsection
