{{-- resources/views/services/logo-design.blade.php --}}
@extends('layouts.app')

@section('title', 'Logo Design Services - Future Digital IT')
@section('meta_description', 'Future Digital IT provides professional logo design services to create unique, memorable, and brand-focused logos. From brand identity kits to vector files, we design logos that make your business stand out.')
@section('meta_keywords', 'Logo Design, Creative Logo, Brand Identity, Business Logo, Professional Logo Design, Custom Logo, Vector Logo, Graphic Design, Branding Services, Future Digital IT')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/logo-design" />

<!-- Open Graph -->
<meta property="og:title" content="Logo Design Services - Future Digital IT" />
<meta property="og:description" content="Future Digital IT delivers creative and professional logo design services. Unique, memorable, and brand-focused logos with complete brand identity kits." />
<meta property="og:image" content="{{ asset('images/services/logo.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/logo-design" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Logo Design Services - Future Digital IT" />
<meta name="twitter:description" content="Get professional logo design services with Future Digital IT. We craft unique and creative brand identities that stand out in the digital world." />
<meta name="twitter:image" content="{{ asset('images/services/logo.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Logo Design Services",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT provides professional logo design services to build brand identity with unique and memorable designs.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/logo-design",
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





<!-- 🎨 Logo Design Hero Section -->
<section class="logo-hero py-5 text-white">
  <div class="container">
    <div class="row align-items-center gy-4">
      
      <!-- Left Content -->
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold mb-3">Logo Design Services</h1>
        <p class="lead mb-4">
          A logo is the <b>face of your brand</b>.  
          Our creative designers craft <span class="highlight">unique</span>, <span class="highlight-alt">memorable</span>,  
          and <span class="highlight">versatile</span> logos that represent your identity across digital and print platforms.  
          We ensure every design resonates with your audience and strengthens your brand presence.
        </p>

        <ul class="list-unstyled text-light">
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Unique & Memorable Logo Concepts</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Brand Identity & Visual Guidelines</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Multiple Design Variations for Choice</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Vector, HD & Print-Ready Formats</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Unlimited Revisions until Perfection</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Timeless Designs Aligned with Trends</li>
        </ul>

        <div class="mt-4">
          <a href="{{ url('/contact') }}" class="btn btn-cta me-2">Start Your Logo Project</a>
          <a href="#expertise" class="btn btn-outline-light">See Our Work</a>
        </div>
      </div>

      <!-- Right Image -->
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images/services/logo.png') }}" 
             alt="Logo Design Services" 
             class="img-fluid rounded shadow-lg animate-fade-in"
             style="max-height:380px;">
      </div>
    </div>
  </div>
</section>

<!-- 🌟 CSS -->
<style>
  .logo-hero {
    background: linear-gradient(135deg, #1c1c2e, #2b3b66, #193370);
    position: relative;
    overflow: hidden;
  }
  .logo-hero::before {
    content: "";
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.08), transparent 70%);
    animation: bgFloat 18s linear infinite;
  }

  @keyframes bgFloat {
    0% { transform: translate(0,0) rotate(0deg); }
    50% { transform: translate(20%,20%) rotate(180deg); }
    100% { transform: translate(0,0) rotate(360deg); }
  }

  .logo-hero h1, .logo-hero p, .logo-hero ul {
    opacity: 0;
    transform: translateY(30px);
    transition: all 1s ease;
  }

  .highlight {
    color: #00eaff;
    font-weight: 600;
    text-shadow: 0 0 12px rgba(0,234,255,0.6);
  }
  .highlight-alt {
    color: #ff6ec7;
    font-weight: 600;
    text-shadow: 0 0 12px rgba(255,110,199,0.6);
  }

  .btn-cta {
    background: linear-gradient(135deg, #ff6ec7, #0072ff);
    color: #fff;
    padding: 14px 34px;
    border-radius: 50px;
    font-weight: 600;
    border: none;
    box-shadow: 0 8px 25px rgba(0,0,0,0.4);
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
  }
  .btn-cta::after {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.6), transparent);
    transition: all 0.6s;
  }
  .btn-cta:hover::after { left: 100%; }
  .btn-cta:hover { transform: scale(1.07); }

  .animate-fade-in {
    animation: fadeInUp 1.3s ease-in-out;
  }
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>

<!-- 🌟 JS Scroll Reveal -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector(".logo-hero");
    const elements = section.querySelectorAll("h1, p, ul");

    const revealOnScroll = () => {
      const rect = section.getBoundingClientRect();
      if (rect.top < window.innerHeight - 100) {
        elements.forEach(el => {
          el.style.opacity = "1";
          el.style.transform = "translateY(0)";
        });
      }
    };
    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
  });
</script>


<!-- 🎨 Our Logo Design Expertise -->
<section id="expertise" class="py-5 expertise-section">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold section-title">Our Logo Design Expertise</h2>
    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0">
          <div class="card-body">
            <i class="bi bi-palette-fill display-5 text-primary mb-3"></i>
            <h5 class="card-title">Creative Concepts</h5>
            <p class="card-text text-muted">
              We brainstorm and design logos that reflect your brand’s personality and values.
            </p>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0">
          <div class="card-body">
            <i class="bi bi-vector-pen display-5 text-success mb-3"></i>
            <h5 class="card-title">Professional Design</h5>
            <p class="card-text text-muted">
              Logos crafted with industry-standard tools like Adobe Illustrator & Photoshop.
            </p>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0">
          <div class="card-body">
            <i class="bi bi-layers-fill display-5 text-danger mb-3"></i>
            <h5 class="card-title">Brand Identity</h5>
            <p class="card-text text-muted">
              Complete brand kits including typography, color palette, and design guidelines.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🌟 CSS -->
<style>
  .expertise-section {
    background: #f8f9fb;
  }

  .section-title {
    font-size: 2.2rem;
    color: #193370;
    position: relative;
  }
  .section-title::after {
    content: "";
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg, #0072ff, #00c6ff);
    display: block;
    margin: 12px auto 0;
    border-radius: 2px;
  }

  .expertise-card {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
  }

  .expertise-card::before {
    content: "";
    position: absolute;
    top: -2px; left: -2px;
    width: calc(100% + 4px); height: calc(100% + 4px);
    background: linear-gradient(135deg, #0072ff, #ff6ec7, #00c6ff);
    border-radius: 14px;
    z-index: -1;
    opacity: 0;
    transition: opacity 0.5s ease;
  }

  .expertise-card:hover::before {
    opacity: 1;
    animation: glowBorder 6s linear infinite;
  }

  @keyframes glowBorder {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  .expertise-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
  }

  .expertise-card h5 {
    font-weight: 600;
    margin-bottom: 12px;
  }

  .expertise-card p {
    font-size: 0.92rem;
    color: #555;
  }
</style>

<!-- 🌟 JS (Scroll Reveal Animation) -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".expertise-card");

    const revealCards = () => {
      cards.forEach((card, index) => {
        const rect = card.getBoundingClientRect();
        if (rect.top < window.innerHeight - 80) {
          setTimeout(() => {
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
          }, index * 200);
        }
      });
    };

    // Initial state
    cards.forEach(card => {
      card.style.opacity = "0";
      card.style.transform = "translateY(40px)";
      card.style.transition = "all 0.6s ease";
    });

    window.addEventListener("scroll", revealCards);
    revealCards();
  });
</script>


<!-- 🚀 Logo Design Process -->
<section class="py-5 bg-light process-section">
  <div class="container">
    <h2 class="mb-5 fw-bold text-center section-title">Our Logo Design Process</h2>
    <div class="row gy-4 text-center">

      <!-- Step 1 -->
      <div class="col-md-3">
        <div class="process-card shadow-sm">
          <div class="step-circle">1</div>
          <h6 class="fw-bold">Discover</h6>
          <p class="small text-muted">
            Understand your brand story, vision, and target audience.
          </p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3">
        <div class="process-card shadow-sm">
          <div class="step-circle">2</div>
          <h6 class="fw-bold">Design</h6>
          <p class="small text-muted">
            Sketch creative ideas and develop multiple logo concepts.
          </p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3">
        <div class="process-card shadow-sm">
          <div class="step-circle">3</div>
          <h6 class="fw-bold">Refine</h6>
          <p class="small text-muted">
            Gather feedback, refine the best concept, and finalize the design.
          </p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3">
        <div class="process-card shadow-sm">
          <div class="step-circle">4</div>
          <h6 class="fw-bold">Deliver</h6>
          <p class="small text-muted">
            Provide source files (AI, PNG, SVG, PDF) with brand guidelines.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 🎨 CSS -->
<style>
  .process-section {
    background: #f9fafc;
  }

  .section-title {
    font-size: 2.2rem;
    color: #193370;
    position: relative;
  }
  .section-title::after {
    content: "";
    width: 80px;
    height: 4px;
    display: block;
    margin: 12px auto 0;
    background: linear-gradient(90deg, #0072ff, #00c6ff);
    border-radius: 2px;
  }

  .process-card {
    background: #fff;
    border-radius: 14px;
    padding: 25px 20px;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
  }

  .process-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 14px 28px rgba(0, 0, 0, 0.15);
  }

  .step-circle {
    width: 60px;
    height: 60px;
    margin: 0 auto 15px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0072ff, #00c6ff);
    color: #fff;
    font-weight: bold;
    font-size: 1.3rem;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 15px rgba(0, 114, 255, 0.4);
    transition: all 0.3s ease;
  }

  .process-card:hover .step-circle {
    transform: scale(1.1) rotate(10deg);
    box-shadow: 0 8px 20px rgba(0, 198, 255, 0.5);
  }

  .process-card h6 {
    font-weight: 600;
    margin-bottom: 8px;
  }

  .process-card p {
    font-size: 0.9rem;
    color: #555;
  }
</style>

<!-- ✨ JS (Scroll Reveal Animation) -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".process-card");

    const revealCards = () => {
      cards.forEach((card, index) => {
        const rect = card.getBoundingClientRect();
        if (rect.top < window.innerHeight - 60) {
          setTimeout(() => {
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
          }, index * 200);
        }
      });
    };

    // Initial state
    cards.forEach(card => {
      card.style.opacity = "0";
      card.style.transform = "translateY(40px)";
      card.style.transition = "all 0.6s ease";
    });

    window.addEventListener("scroll", revealCards);
    revealCards();
  });
</script>


<!-- 🌟 Logo Design CTA -->
<section class="logo-cta py-5 text-center text-white">
  <div class="container">
    <h3 class="fw-bold mb-3">
      Looking for a <span class="highlight">memorable logo</span> for your brand?
    </h3>
    <p class="lead mb-4">
      Our creative design team ensures your business stands out with a unique, timeless identity.
    </p>
    <a href="{{ url('/contact') }}" class="btn btn-lg btn-cta">Request a Free Logo Design Consultation</a>
  </div>
</section>

<!-- 🎨 CSS -->
<style>
  .logo-cta {
    background: linear-gradient(135deg, #193370, #0072ff, #00c6ff);
    background-size: 400% 400%;
    animation: gradientShift 10s ease infinite;
    position: relative;
    overflow: hidden;
  }

  @keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  .logo-cta .highlight {
    color: #ffd700; /* golden highlight */
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.7);
  }

  .logo-cta h3 {
    font-size: 2rem;
  }

  .logo-cta p {
    color: #f1f1f1;
    font-size: 1.1rem;
  }

  .btn-cta {
    background: #fff;
    color: #193370;
    padding: 14px 32px;
    border-radius: 50px;
    font-weight: 600;
    border: none;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
  }

  .btn-cta::before {
    content: "";
    position: absolute;
    width: 300%;
    height: 300%;
    top: 50%;
    left: 50%;
    background: rgba(255, 215, 0, 0.4);
    border-radius: 50%;
    transform: translate(-50%, -50%) scale(0);
    transition: transform 0.6s ease;
    z-index: 0;
  }

  .btn-cta:hover::before {
    transform: translate(-50%, -50%) scale(1);
  }

  .btn-cta:hover {
    color: #0072ff;
    transform: scale(1.05);
  }

  .btn-cta span {
    position: relative;
    z-index: 1;
  }
</style>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const btn = document.querySelector(".btn-cta");
    btn.addEventListener("mouseenter", () => {
      btn.style.boxShadow = "0 8px 25px rgba(0,114,255,0.6)";
    });
    btn.addEventListener("mouseleave", () => {
      btn.style.boxShadow = "0 6px 20px rgba(0,0,0,0.25)";
    });
  });
</script>

@endsection
