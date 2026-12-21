@extends('layouts.admin')
@section('content')
<div class="container">
  <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary mb-3">New Blog</a>
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  <table class="table">
    <thead><tr><th>ID</th><th>Title</th><th>Image</th><th>Created</th><th>Action</th></tr></thead>
    <tbody>
      @foreach($blogs as $b)
      <tr>
        <td>{{ $b->id }}</td>
        <td>{{ $b->title }}</td>
        <td>@if($b->image)<img src="{{ asset('storage/'.$b->image) }}" style="height:40px">@endif</td>
        <td>{{ $b->created_at->format('d M Y') }}</td>
        <td>
          <a href="{{ route('admin.blogs.edit', $b) }}" class="btn btn-sm btn-secondary">Edit</a>
          <form action="{{ route('admin.blogs.destroy', $b) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  {{ $blogs->links() }}
</div>
@endsection
