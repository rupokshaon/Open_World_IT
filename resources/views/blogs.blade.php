@extends('layouts.app')
@section('title', 'Blogs - Future Digital IT | Web Development, SEO & AI Insights')
@section('meta_description', 'Read expert blogs from Future Digital IT covering web development, SEO, AI, digital marketing, video editing, and branding strategies to grow your business online.')
@section('meta_keywords', 'Future Digital IT Blogs, Web Development Blogs, SEO Tips, AI Articles, Digital Marketing Strategies, Video Editing Guides, Branding & Logo Design, Laravel, PHP, React')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/blogs" />

<!-- Open Graph -->
<meta property="og:title" content="Future Digital IT Blogs | Web Development, SEO & AI Insights" />
<meta property="og:description" content="Stay updated with Future Digital IT blogs on Full-Stack Development, SEO, AI, and Digital Marketing strategies." />
<meta property="og:image" content="{{ asset('images/logo.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/blogs" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Future Digital IT Blogs" />
<meta name="twitter:description" content="Expert blogs on SEO, Web Development, Digital Marketing & AI innovations." />
<meta name="twitter:image" content="{{ asset('images/logo.png') }}" />

<!-- JSON-LD Blog Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Blog",
  "url": "https://futuredigitalit.com/blogs",
  "name": "Future Digital IT Blogs",
  "description": "Explore blogs on Full-Stack Development, SEO, AI, Digital Marketing, and more from Future Digital IT experts.",
  "publisher": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "logo": {
      "@type": "ImageObject",
      "url": "https://futuredigitalit.com/images/logo.png"
    }
  }
}
</script>
@endpush

@section('content')



<!-- 🔹 Logo Header -->
<div class="contact-header d-flex align-items-center justify-content-center text-center">
  <div class="text-logo">
    <span> Innovative Solutions for Tomorrow’s </span> Challenges
  </div>
</div>

<style>
.contact-header {
  background: linear-gradient(135deg, #0a0a0a, #0d1b2a);
  border-bottom: 2px solid #0072ff;
  padding: 14px 0;
  width: 100%;
  margin-top: calc(65px + 28px); 
  position: relative;
  z-index: 900;
}
.contact-header .text-logo {
  font-size: 22px;
  font-weight: 600;
  color: #fff;
  letter-spacing: 0.5px;
}
@media (max-width: 768px) {
  .contact-header {
    margin-top: calc(40px + 65px);
    padding: 10px 0;
  }
  .contact-header .text-logo {
    font-size: 16px; /* smaller on mobile */
  }
}
</style>


<!-- 🔹 Blog Section -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-4">
      @forelse($blogs as $blog)
      <div class="col-md-4 col-sm-6">
        <div class="card blog-card shadow-lg h-100 border-0">
          <div class="position-relative">
            <img src="{{ $blog->image ? asset('storage/'.$blog->image) : asset('images/blogs/default.jpg') }}"
                 class="card-img-top"
                 alt="{{ $blog->title }}"
                 style="height:220px; object-fit:cover;">
            <div class="badge bg-primary position-absolute top-0 start-0 m-2 px-3 py-2 shadow-sm">Blog</div>
          </div>
          <div class="card-body">
            <h5 class="card-title fw-bold mb-2">{{ $blog->title }}</h5>
            <p class="card-text text-muted">{{ Str::limit($blog->excerpt, 100) }}</p>
            <a href="{{ route('blogs.show', $blog->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill">
              Read More →
            </a>
          </div>
          <div class="card-footer bg-white border-0 text-muted small">
            Published: {{ $blog->created_at->format('M d, Y') }}
          </div>
        </div>
      </div>
      @empty
      <div class="col-12 text-center">
        <p class="text-muted">No blog posts available right now.</p>
      </div>
      @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
      {{ $blogs->links('pagination::bootstrap-5') }}
    </div>
  </div>
</section>

@endsection

<!-- 🔹 Blog Card CSS -->
<style>
.blog-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  border-radius: 12px;
  overflow: hidden;
}
.blog-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
.blog-card .card-body h5 {
  color: #0d1b2a;
}
</style>
