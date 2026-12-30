@extends('layouts.app')

@section('title', $blog->title . ' - Open World IT')
@section('meta_description', Str::limit($blog->summary, 160))
@section('meta_keywords', 'Blog, Open World IT, ' . $blog->title . ', Technology, Web Development, SEO, Digital Marketing')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="{{ route('blogs.show', $blog->slug) }}" />

<!-- Open Graph -->
<meta property="og:title" content="{{ $blog->title }} - Open World IT" />
<meta property="og:description" content="{{ Str::limit($blog->summary, 160) }}" />
<meta property="og:image" content="{{ $blog->share_image_url }}" />
<meta property="og:url" content="{{ route('blogs.show', $blog->slug) }}" />
<meta property="og:type" content="article" />
<meta property="article:published_time" content="{{ $blog->created_at->toIso8601String() }}" />
<meta property="article:modified_time" content="{{ $blog->updated_at->toIso8601String() }}" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $blog->title }} - Open World IT" />
<meta name="twitter:description" content="{{ Str::limit($blog->summary, 160) }}" />
<meta name="twitter:image" content="{{ $blog->share_image_url }}" />

<!-- JSON-LD Schema for BlogPosting -->
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => Str::limit($blog->title, 110, ''),
    'image' => $blog->share_image_url,
    'author' => ['@type' => 'Organization', 'name' => 'Open World IT', 'url' => url('/')],
    'publisher' => [
        '@type' => 'Organization',
        'name' => 'Open World IT',
        'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo.png')],
    ],
    'datePublished' => $blog->created_at->toIso8601String(),
    'dateModified' => $blog->updated_at->toIso8601String(),
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => route('blogs.show', $blog->slug)],
    'description' => Str::limit($blog->summary, 160),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) !!}
</script>

<style>
.blog-hero {
  min-height: 40vh;
  position: relative;
  background-position: center;
  background-size: cover;
  background-repeat: no-repeat;
}
.blog-hero .overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.65);
}
.blog-meta {
  color: #e2e8f0;
  font-size: 0.95rem;
}
.blog-meta i { margin-right: 6px; }
.blog-content {
  overflow-wrap: break-word;
}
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
.blog-content ul,
.blog-content ol {
  margin: 1rem 0;
  padding-left: 1.2rem;
}
.blog-content li {
  margin-bottom: 0.5rem;
}
.blog-content img {
  max-width: 100%;
  height: auto;
  border-radius: 8px;
}
.blog-content blockquote {
  border-left: 4px solid #0d6efd;
  padding: 0.5rem 1rem;
  color: #555;
  background: #f5f8ff;
}
.blog-content pre {
  background: #0d1b2a;
  color: #e2e8f0;
  padding: 1rem;
  border-radius: 8px;
  overflow-x: auto;
}
.share-links a {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  margin-right: 6px;
  text-decoration: none;
  transition: transform 0.2s ease;
}
.share-links a:hover { transform: translateY(-3px); }
.share-links .fb { background: #1877F2; }
.share-links .li { background: #0A66C2; }
.share-links .x  { background: #000; }
.share-links .wa { background: #25D366; }
.recent-blog-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  border-radius: 12px;
  overflow: hidden;
}
.recent-blog-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
.recent-blog-card img {
  height: 180px;
  object-fit: cover;
}
</style>
@endpush


@section('content')

<!-- 🔹 Hero Section -->
<section class="blog-hero hero d-flex align-items-center text-white"
         style="{{ $blog->image ? "background-image: url('" . $blog->image_url . "');" : 'background-image: linear-gradient(135deg, #0a1633, #193370 55%, #0d6efd);' }}">
    <div class="overlay"></div>
    <div class="container position-relative text-center py-5">
        <h1 class="fw-bold display-5">{{ $blog->title }}</h1>
        <p class="blog-meta mt-3 mb-0">
            <span class="me-3"><i class="fa-regular fa-calendar"></i>{{ $blog->created_at->format('M d, Y') }}</span>
            <span><i class="fa-regular fa-clock"></i>{{ $blog->reading_time }} min read</span>
        </p>
    </div>
</section>

<!-- 🔹 Blog Content -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <!-- Featured Image -->
        @if($blog->image)
        <img src="{{ $blog->image_url }}" class="img-fluid rounded shadow mb-4" alt="{{ $blog->title }}">
        @endif

        <!-- Content -->
        <article class="blog-content bg-white p-4 p-md-5 shadow rounded">
          {!! $blog->content !!}
        </article>

        <!-- Share + Back -->
        @php
          $shareUrl = urlencode(route('blogs.show', $blog->slug));
          $shareTitle = urlencode($blog->title);
        @endphp
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
          <a href="{{ route('blogs.index') }}" class="btn btn-outline-primary rounded-pill">← Back to Blogs</a>
          <div class="share-links d-flex align-items-center">
            <span class="me-2 fw-semibold text-muted">Share:</span>
            <a class="fb" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
            <a class="li" href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a class="x" href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" aria-label="Share on X"><i class="fab fa-twitter"></i></a>
            <a class="wa" href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- 🔹 Recent Posts -->
@if($recentBlogs->isNotEmpty())
<section class="py-5">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Recent Posts</h2>
    <div class="row g-4">
      @foreach($recentBlogs as $recent)
      <div class="col-md-4 col-sm-6">
        <div class="card recent-blog-card shadow-sm h-100 border-0">
          <img src="{{ $recent->image_url }}" class="card-img-top" alt="{{ $recent->title }}" loading="lazy">
          <div class="card-body">
            <h5 class="card-title fw-bold">{{ $recent->title }}</h5>
            <p class="card-text text-muted small">{{ Str::limit($recent->summary, 100) }}</p>
            <a href="{{ route('blogs.show', $recent->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill">Read More →</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@endsection
