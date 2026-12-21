@extends('layouts.app')


@section('title', $blog->title . ' - Future Digital IT')
@section('meta_description', Str::limit(strip_tags($blog->content), 160))
@section('meta_keywords', $blog->tags ?? 'Blog, Future Digital IT, Technology, Development, SEO, Digital Marketing')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="{{ url('blogs/' . $blog->slug) }}" />

<!-- Open Graph -->
<meta property="og:title" content="{{ $blog->title }} - Future Digital IT" />
<meta property="og:description" content="{{ Str::limit(strip_tags($blog->content), 160) }}" />
<meta property="og:image" content="{{ asset('storage/' . $blog->thumbnail) }}" />
<meta property="og:url" content="{{ url('blogs/' . $blog->slug) }}" />
<meta property="og:type" content="article" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $blog->title }} - Future Digital IT" />
<meta name="twitter:description" content="{{ Str::limit(strip_tags($blog->content), 160) }}" />
<meta name="twitter:image" content="{{ asset('storage/' . $blog->thumbnail) }}" />

<!-- JSON-LD Schema for BlogPosting -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "{{ $blog->title }}",
  "image": "{{ asset('storage/' . $blog->thumbnail) }}",
  "author": {
    "@type": "Organization",
    "name": "Future Digital IT"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "logo": {
      "@type": "ImageObject",
      "url": "https://futuredigitalit.com/images/logo.png"
    }
  },
  "datePublished": "{{ $blog->created_at->toIso8601String() }}",
  "dateModified": "{{ $blog->updated_at->toIso8601String() }}",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ url('blogs/' . $blog->slug) }}"
  },
  "description": "{{ Str::limit(strip_tags($blog->content), 160) }}"
}
</script>
@endpush


@section('content')




<!-- 🔹 Hero Section -->
<section class="hero d-flex align-items-center text-white"
         style="min-height: 40vh; background: url('{{ $blog->image ? asset('storage/'.$blog->image) : asset('images/blogs/default.jpg') }}') center/cover no-repeat; position: relative;">
    <div class="overlay" style="background: rgba(0,0,0,0.65); position:absolute; inset:0;"></div>
    <div class="container position-relative text-center">
        <h1 class="fw-bold display-5">{{ $blog->title }}</h1>
        <p class="text-light mt-2">Published on {{ $blog->created_at->format('M d, Y') }}</p>
    </div>
</section>

<!-- 🔹 Blog Content -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <!-- Featured Image -->
        @if($blog->image)
        <img src="{{ asset('storage/'.$blog->image) }}" class="img-fluid rounded shadow mb-4" alt="{{ $blog->title }}">
        @endif

        <!-- Content -->
        <div class="blog-content bg-white p-4 p-md-5 shadow rounded">
          {!! $blog->content !!}
        </div>

        <!-- Back to Blogs -->
        <div class="mt-4">
          <a href="{{ route('blogs.index') }}" class="btn btn-outline-primary rounded-pill">← Back to Blogs</a>
        </div>

      </div>
    </div>
  </div>
</section>

@endsection

<!-- 🔹 CSS -->
<style>
.blog-content p {
  font-size: 1.05rem;
  line-height: 1.7;
  color: #333;
}
.blog-content h2, 
.blog-content h3, 
.blog-content h4 {
  margin-top: 1.5rem;
  margin-bottom: 1rem;
  font-weight: 600;
  color: #0d1b2a;
}
.blog-content ul {
  margin: 1rem 0;
  padding-left: 1.2rem;
}
.blog-content ul li {
  margin-bottom: 0.5rem;
}
</style>
