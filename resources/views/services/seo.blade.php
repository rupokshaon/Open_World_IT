{{-- resources/views/services/seo.blade.php --}}
@extends('layouts.app')

@section('title', 'SEO Services - Future Digital IT')
@section('meta_description', 'Future Digital IT offers professional SEO services including on-page SEO, off-page SEO, technical SEO, and complete SEO audits to improve your Google rankings, boost traffic, and grow your business online.')
@section('meta_keywords', 'SEO Services, On-Page SEO, Off-Page SEO, Technical SEO, SEO Audit, Professional SEO Company, Search Engine Optimization, Digital Marketing SEO, Website Ranking, Future Digital IT')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/seo" />

<!-- Open Graph -->
<meta property="og:title" content="SEO Services - Future Digital IT" />
<meta property="og:description" content="Boost your search engine rankings with Future Digital IT. Our SEO services include on-page, off-page, and technical SEO to grow your online presence." />
<meta property="og:image" content="{{ asset('images/services/seo.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/seo" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="SEO Services - Future Digital IT" />
<meta name="twitter:description" content="Get professional SEO services from Future Digital IT. On-page, off-page & technical SEO to improve rankings, traffic, and leads." />
<meta name="twitter:image" content="{{ asset('images/services/seo.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "SEO Services",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT provides complete SEO services: on-page SEO, off-page SEO, technical SEO, and SEO audits to improve Google rankings and business growth.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/seo",
    "priceCurrency": "USD",
    "price": "Custom",
    "eligibleRegion": {
      "@type": "Place",
      "name": "Worldwide"
    }
  }
}
</script>
@endpush


@section('content')



<!-- SEO Optimization Hero Section -->
<section class="seo-hero py-5">
  <div class="container">
    <div class="row align-items-center gy-4">
      
      <!-- Left Content -->
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-gradient">SEO Optimization Services</h1>
        <p class="lead text-muted">
          At <b>Future Digital IT</b>, we help brands dominate search results by combining <b>data-driven SEO strategies</b> 
          with technical expertise. From increasing <b>organic traffic</b> to boosting <b>conversion rates</b>, 
          our tailored SEO services ensure long-term growth and measurable ROI.
        </p>

        <ul class="list-unstyled mt-3">
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Keyword Research & Competitor Insights</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> On-Page SEO (Meta, Schema, Content Optimization)</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Technical SEO (Core Web Vitals, Speed, Mobile UX)</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Off-Page SEO (High-quality Backlinks, PR)</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> SEO Analytics, Reporting & Growth Tracking</li>
        </ul>

        <div class="mt-4">
          <a href="{{ url('/contact') }}" class="btn btn-seo me-2">🚀 Get Free SEO Audit</a>
          <a href="#services" class="btn btn-outline-secondary">Explore Services</a>
        </div>
      </div>

      <!-- Right Image -->
      <div class="col-lg-6 text-center">
        <div class="seo-img-wrapper animate-fade-in">
          <img src="{{ asset('images/services/seo.png') }}" 
               alt="SEO Services" 
               class="img-fluid rounded shadow-lg">
          <div class="seo-badge">Top Ranking ↑</div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🌟 CSS Styling -->
<style>
  .seo-hero {
    background: linear-gradient(135deg, #f8faff, #eef5ff);
    border-radius: 12px;
    overflow: hidden;
    position: relative;
  }

  /* Gradient Heading */
  .text-gradient {
    background: linear-gradient(90deg, #0072ff, #00c6ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  /* Image Wrapper */
  .seo-img-wrapper {
    position: relative;
    display: inline-block;
  }
  .seo-img-wrapper img {
    max-height: 370px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    transition: transform 0.4s ease;
  }
  .seo-img-wrapper:hover img {
    transform: scale(1.05);
  }
  .seo-badge {
    position: absolute;
    bottom: 15px;
    right: 20px;
    background: linear-gradient(135deg,#0072ff,#00c6ff);
    color: #fff;
    font-size: 0.85rem;
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(0,114,255,0.4);
    animation: pulseBadge 2s infinite;
  }

  /* Button */
  .btn-seo {
    background: linear-gradient(135deg,#0072ff,#00c6ff);
    border: none;
    border-radius: 40px;
    padding: 12px 28px;
    font-weight: 600;
    color: #fff;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  .btn-seo:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 8px 24px rgba(0,198,255,0.5);
  }
  .btn-seo::after {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: rgba(255,255,255,0.3);
    transform: skewX(-20deg);
    transition: 0.6s;
  }
  .btn-seo:hover::after {
    left: 100%;
  }

  /* Animations */
  .animate-fade-in {
    animation: fadeInUp 1.2s ease-in-out;
  }
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @keyframes pulseBadge {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.8; }
  }
</style>

<!-- 🌟 JS Scroll Reveal -->
<script>
  document.addEventListener("DOMContentLoaded", function(){
    const seoSection = document.querySelector(".seo-hero");
    seoSection.style.opacity = "0";
    seoSection.style.transform = "translateY(40px)";
    
    const reveal = () => {
      const rect = seoSection.getBoundingClientRect();
      if(rect.top < window.innerHeight - 80){
        seoSection.style.transition = "all 1s ease";
        seoSection.style.opacity = "1";
        seoSection.style.transform = "translateY(0)";
      }
    };
    window.addEventListener("scroll", reveal);
    reveal();
  });
</script>


<!-- 🌐 Our SEO Services -->
<section id="services" class="seo-services py-5">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold section-title">Our SEO Expertise</h2>
    <div class="row g-4">

      <!-- On-Page SEO -->
      <div class="col-md-4">
        <div class="seo-card h-100 text-center p-4">
          <div class="seo-icon text-primary"><i class="bi bi-graph-up-arrow"></i></div>
          <h5 class="fw-bold mt-3">On-Page SEO</h5>
          <p class="text-muted small">
            Optimize content, meta tags, headings, and media to improve relevance and keyword targeting for higher rankings.
          </p>
        </div>
      </div>

      <!-- Off-Page SEO -->
      <div class="col-md-4">
        <div class="seo-card h-100 text-center p-4">
          <div class="seo-icon text-success"><i class="bi bi-link-45deg"></i></div>
          <h5 class="fw-bold mt-3">Off-Page SEO</h5>
          <p class="text-muted small">
            Build high-quality backlinks, local citations, and brand mentions to increase authority and trustworthiness.
          </p>
        </div>
      </div>

      <!-- Technical SEO -->
      <div class="col-md-4">
        <div class="seo-card h-100 text-center p-4">
          <div class="seo-icon text-danger"><i class="bi bi-speedometer2"></i></div>
          <h5 class="fw-bold mt-3">Technical SEO</h5>
          <p class="text-muted small">
            Enhance site speed, mobile UX, crawlability, and fix broken links to maximize search engine visibility.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🌟 CSS Styling -->
<style>
  .seo-services {
    background: linear-gradient(180deg, #f9fbff, #eef4ff);
    border-radius: 10px;
  }
  .section-title {
    color: #193370;
    position: relative;
    display: inline-block;
  }
  .section-title::after {
    content: "";
    display: block;
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg,#0072ff,#00c6ff);
    margin: 10px auto 0;
    border-radius: 2px;
  }

  .seo-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
  }
  .seo-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 30px rgba(0,114,255,0.25);
  }
  .seo-card::before {
    content: "";
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: conic-gradient(from 180deg, #0072ff, #00c6ff, #0072ff);
    z-index: -1;
    transition: opacity 0.4s ease;
    opacity: 0;
  }
  .seo-card:hover::before {
    opacity: 0.25;
    animation: spin 6s linear infinite;
  }
  @keyframes spin {
    100% { transform: rotate(360deg); }
  }

  .seo-icon {
    font-size: 2.8rem;
    background: #f0f6ff;
    border-radius: 50%;
    width: 80px; height: 80px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 10px;
    box-shadow: inset 0 3px 6px rgba(0,0,0,0.1);
    transition: transform 0.4s ease;
  }
  .seo-card:hover .seo-icon {
    transform: scale(1.1) rotate(-5deg);
  }
</style>

<!-- 🌟 Scroll Reveal JS -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".seo-card");
    const reveal = () => {
      cards.forEach(card => {
        const rect = card.getBoundingClientRect();
        if(rect.top < window.innerHeight - 80){
          card.style.opacity = "1";
          card.style.transform = "translateY(0)";
        }
      });
    };
    cards.forEach(c => {
      c.style.opacity = "0";
      c.style.transform = "translateY(40px)";
      c.style.transition = "all 0.8s ease";
    });
    window.addEventListener("scroll", reveal);
    reveal();
  });
</script>


<!-- 🚀 SEO Process -->
<section class="seo-process py-5">
  <div class="container">
    <h2 class="mb-5 fw-bold text-center section-title">Our SEO Process</h2>
    <div class="row gy-4">

      <!-- Step 1 -->
      <div class="col-md-3">
        <div class="process-card text-center p-4">
          <div class="step-number">1</div>
          <h6 class="fw-bold mt-3">Audit</h6>
          <p class="small text-muted">Analyze website performance, competitors, and growth opportunities.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3">
        <div class="process-card text-center p-4">
          <div class="step-number">2</div>
          <h6 class="fw-bold mt-3">Optimize</h6>
          <p class="small text-muted">Implement on-page, off-page, and technical improvements effectively.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3">
        <div class="process-card text-center p-4">
          <div class="step-number">3</div>
          <h6 class="fw-bold mt-3">Promote</h6>
          <p class="small text-muted">Build backlinks, boost local SEO, and expand brand presence.</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3">
        <div class="process-card text-center p-4">
          <div class="step-number">4</div>
          <h6 class="fw-bold mt-3">Monitor</h6>
          <p class="small text-muted">Track keyword rankings, traffic, and conversions with reports.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🌟 CSS Styling -->
<style>
  .seo-process {
    background: linear-gradient(180deg, #f9fbff, #eef4ff);
    border-radius: 12px;
  }
  .section-title {
    color: #193370;
    position: relative;
  }
  .section-title::after {
    content: "";
    display: block;
    width: 70px;
    height: 4px;
    background: linear-gradient(90deg,#0072ff,#00c6ff);
    margin: 10px auto 0;
    border-radius: 2px;
  }

  .process-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: all 0.6s ease;
    opacity: 0;
    transform: translateY(40px);
    position: relative;
    overflow: hidden;
  }
  .process-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 30px rgba(0,114,255,0.2);
  }

  .step-number {
    font-size: 2rem;
    font-weight: bold;
    color: #fff;
    background: linear-gradient(135deg,#0072ff,#00c6ff);
    border-radius: 50%;
    width: 70px; height: 70px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  }
</style>

<!-- 🌟 JS Scroll Animation -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".process-card");

    const revealOnScroll = () => {
      cards.forEach((card, index) => {
        const rect = card.getBoundingClientRect();
        if(rect.top < window.innerHeight - 80) {
          card.style.opacity = "1";
          card.style.transform = "translateY(0)";
          card.style.transitionDelay = `${index * 0.2}s`; // sequential delay
        }
      });
    };

    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
  });
</script>


<!-- SEO Call To Action -->
<section class="seo-cta py-5">
  <div class="container text-center">
    <h3 class="fw-bold mb-3 text-white">Want to rank higher on Google?</h3>
    <p class="text-light mb-4">
      Let our SEO experts help your business grow with more visibility, traffic, and leads.
    </p>
    <a href="{{ url('/contact') }}" class="btn btn-lg btn-cta">Request a Free SEO Consultation</a>
  </div>
</section>

<style>
  .seo-cta {
    background: linear-gradient(135deg, #0072ff, #00c6ff);
    color: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0, 114, 255, 0.3);
    position: relative;
    overflow: hidden;
  }

  /* subtle moving background */
  .seo-cta::before {
    content: "";
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: radial-gradient(circle at center, rgba(255,255,255,0.15), transparent 70%);
    animation: move-bg 8s linear infinite;
  }

  @keyframes move-bg {
    0% { transform: translate(0,0) rotate(0); }
    50% { transform: translate(20%,20%) rotate(45deg); }
    100% { transform: translate(0,0) rotate(0); }
  }

  .btn-cta {
    background: #fff;
    color: #0072ff;
    border: none;
    border-radius: 30px;
    padding: 14px 28px;
    font-weight: 600;
    box-shadow: 0 5px 20px rgba(255,255,255,0.4);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  .btn-cta:hover {
    color: #fff;
    background: #0052cc;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
  }

  /* glowing hover effect */
  .btn-cta::after {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.6), transparent);
    transition: all 0.5s;
  }
  .btn-cta:hover::after {
    left: 100%;
  }
</style>

<!-- 🌟 JS Hover Effect -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const btn = document.querySelector(".btn-cta");
    btn.addEventListener("mouseenter", () => {
      btn.style.transform = "scale(1.08)";
    });
    btn.addEventListener("mouseleave", () => {
      btn.style.transform = "scale(1)";
    });
  });
</script>

@endsection
