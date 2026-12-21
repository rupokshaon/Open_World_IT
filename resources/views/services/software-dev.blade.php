{{-- resources/views/services/software-dev.blade.php --}}
@extends('layouts.app')

@section('title', 'Software Development Services - Future Digital IT')
@section('meta_description', 'Future Digital IT delivers reliable, scalable, and custom software development services including enterprise solutions, SaaS platforms, API integrations, and ongoing software support to empower your business.')
@section('meta_keywords', 'Software Development Services, Custom Software, Enterprise Software, SaaS Development, API Integration, Software Maintenance, Business Software Solutions, Future Digital IT')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/software-dev" />

<!-- Open Graph -->
<meta property="og:title" content="Software Development Services - Future Digital IT" />
<meta property="og:description" content="Get custom and enterprise-grade software solutions with Future Digital IT. We specialize in SaaS, API integration, and long-term software maintenance." />
<meta property="og:image" content="{{ asset('images/services/software.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/software-dev" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Software Development Services - Future Digital IT" />
<meta name="twitter:description" content="Future Digital IT provides scalable software development services — custom apps, enterprise solutions, SaaS, and API integrations." />
<meta name="twitter:image" content="{{ asset('images/services/software.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Software Development Services",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT offers custom software development, enterprise solutions, SaaS application development, API integrations, and long-term software support.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/software-dev",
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


<!-- Software Development Hero -->
<section class="software-hero py-5 text-dark">
  <div class="container">
    <div class="row align-items-center gy-4">
      
      <!-- Left Content -->
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold mb-3 text-gradient">
          Software Development Services
        </h1>
        <p class="lead text-muted mb-4">
          At <b>Future Digital IT</b>, we craft <span class="highlight">scalable, secure, and future-ready</span> 
          software solutions tailored to your business. From startups to enterprises, 
          our experts transform your vision into powerful digital products.
        </p>

        <ul class="list-unstyled feature-list">
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Custom Business Applications</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Enterprise Resource Planning (ERP) Solutions</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> SaaS Platforms & Cloud-Based Software</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> API Development & Seamless Integrations</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Legacy System Modernization</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Ongoing Maintenance, Support & Security</li>
        </ul>

        <div class="mt-4">
          <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg me-2 cta-btn">Start Your Project</a>
          <a href="#expertise" class="btn btn-outline-secondary btn-lg">Our Expertise</a>
        </div>
      </div>

      <!-- Right Content -->
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images/services/software.png') }}" 
             alt="Software Development Services" 
             class="img-fluid rounded shadow-lg float-animate"
             style="max-height:380px;">
      </div>
    </div>
  </div>
</section>

<!-- 🎨 CSS -->
<style>
  /* Background with subtle gradient */
  .software-hero {
    background: linear-gradient(135deg, #f8faff, #e9f3ff);
    position: relative;
    overflow: hidden;
  }

  /* Gradient Title */
  .text-gradient {
    background: linear-gradient(90deg, #193370, #0072ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  /* Highlight text */
  .highlight {
    color: #0072ff;
    font-weight: 600;
  }

  /* Features list */
  .feature-list li {
    margin-bottom: 10px;
    font-size: 1.05rem;
  }

  /* Floating Image Animation */
  .float-animate {
    animation: float 3s ease-in-out infinite;
  }
  @keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-12px); }
    100% { transform: translateY(0px); }
  }

  /* CTA Button with hover */
  .cta-btn {
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
  }
  .cta-btn::after {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.5), transparent);
    transition: all 0.6s;
  }
  .cta-btn:hover::after {
    left: 100%;
  }
  .cta-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0,114,255,0.3);
  }
</style>

<!-- ✨ JS (Button Hover Ripple Effect) -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const buttons = document.querySelectorAll(".cta-btn");
    buttons.forEach(btn => {
      btn.addEventListener("mouseenter", () => {
        btn.style.transform = "scale(1.08)";
      });
      btn.addEventListener("mouseleave", () => {
        btn.style.transform = "scale(1)";
      });
    });
  });
</script>






<!-- 💻 Our Software Development Expertise -->
<section id="expertise" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold section-title">Our Software Development Expertise</h2>
    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-laptop-fill display-5 text-primary mb-3"></i>
          <h5 class="fw-bold">Custom Applications</h5>
          <p class="text-muted">
            Tailored solutions to automate workflows, improve efficiency, and match your unique business needs.
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-building-fill-gear display-5 text-success mb-3"></i>
          <h5 class="fw-bold">Enterprise Software</h5>
          <p class="text-muted">
            Scalable enterprise-grade systems with top-notch security, designed for large organizations.
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-cloud-check-fill display-5 text-danger mb-3"></i>
          <h5 class="fw-bold">SaaS Solutions</h5>
          <p class="text-muted">
            Build Software-as-a-Service apps with subscriptions, multi-tenancy, and cloud scalability.
          </p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-diagram-3-fill display-5 text-warning mb-3"></i>
          <h5 class="fw-bold">API & Integrations</h5>
          <p class="text-muted">
            Seamless third-party integrations and custom API development for smooth data exchange.
          </p>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-arrow-repeat display-5 text-info mb-3"></i>
          <h5 class="fw-bold">Legacy Modernization</h5>
          <p class="text-muted">
            Upgrade outdated systems into modern, scalable solutions with minimal disruption.
          </p>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-shield-lock-fill display-5 text-secondary mb-3"></i>
          <h5 class="fw-bold">Maintenance & Support</h5>
          <p class="text-muted">
            Ongoing monitoring, bug fixes, performance tuning, and security updates for long-term stability.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🎨 CSS -->
<style>
  #expertise {
    position: relative;
    overflow: hidden;
  }
  .section-title {
    color: #193370;
    position: relative;
  }
  .section-title::after {
    content: "";
    display: block;
    width: 60px;
    height: 4px;
    background: #0072ff;
    margin: 10px auto 0;
    border-radius: 2px;
  }
  .expertise-card {
    background: #fff;
    border-radius: 12px;
    transition: all 0.4s ease;
    cursor: pointer;
    min-height: 250px;
  }
  .expertise-card:hover {
    transform: translateY(-12px) scale(1.03);
    box-shadow: 0 12px 30px rgba(0, 114, 255, 0.2);
  }
  .expertise-card i {
    transition: transform 0.4s ease, color 0.4s ease;
  }
  .expertise-card:hover i {
    transform: scale(1.2) rotate(8deg);
    color: #0072ff !important;
  }
</style>

<!-- ✨ JS (Card Hover Glow Effect) -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".expertise-card");
    cards.forEach(card => {
      card.addEventListener("mouseenter", () => {
        card.style.boxShadow = "0 15px 40px rgba(0,114,255,0.3)";
      });
      card.addEventListener("mouseleave", () => {
        card.style.boxShadow = "0 5px 15px rgba(0,0,0,0.1)";
      });
    });
  });
</script>


<!-- 🚀 Development Process -->
<section class="py-5 process-section">
  <div class="container">
    <h2 class="mb-5 fw-bold text-center text-white">Our Software Development Process</h2>
    <div class="row gy-4">
      
      <!-- Step 1 -->
      <div class="col-md-3 text-center">
        <div class="process-card">
          <div class="step-number">1</div>
          <h6 class="fw-bold">Discovery</h6>
          <p class="small">
            Requirement gathering, feasibility analysis, and defining the roadmap.
          </p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 text-center">
        <div class="process-card">
          <div class="step-number">2</div>
          <h6 class="fw-bold">Design</h6>
          <p class="small">
            Wireframes, UI/UX mockups, and system architecture planning.
          </p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 text-center">
        <div class="process-card">
          <div class="step-number">3</div>
          <h6 class="fw-bold">Development</h6>
          <p class="small">
            Agile sprints with frontend, backend, and API integration coding.
          </p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 text-center">
        <div class="process-card">
          <div class="step-number">4</div>
          <h6 class="fw-bold">Deployment</h6>
          <p class="small">
            Testing, hosting, monitoring, and post-launch support.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🎨 CSS -->
<style>
  .process-section {
    background: linear-gradient(135deg, #193370, #0072ff);
    color: #fff;
    border-radius: 12px;
  }

  .process-card {
    background: #fff;
    color: #333;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    transition: all 0.4s ease;
    min-height: 220px;
    opacity: 0;
    transform: translateY(40px);
  }

  .process-card:hover {
    transform: translateY(-12px) scale(1.05);
    box-shadow: 0 12px 35px rgba(0, 114, 255, 0.35);
  }

  .step-number {
    font-size: 2rem;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(135deg, #ff416c, #ff4b2b);
    width: 60px;
    height: 60px;
    line-height: 60px;
    border-radius: 50%;
    margin: 0 auto 15px;
    box-shadow: 0 6px 20px rgba(255, 65, 108, 0.4);
  }

  .process-card h6 {
    color: #193370;
    font-weight: 700;
    margin-bottom: 10px;
  }

  .process-card p {
    font-size: 0.9rem;
    color: #555;
  }
</style>

<!-- ✨ JS Scroll Animation -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".process-card");

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = "1";
          entry.target.style.transform = "translateY(0)";
          entry.target.style.transition = "all 0.8s ease-out";
        }
      });
    }, { threshold: 0.2 });

    cards.forEach(card => {
      observer.observe(card);
    });
  });
</script>


<!-- 🚀 Call To Action -->
<section class="cta-software py-5 text-center text-white">
  <div class="container">
    <h3 class="fw-bold mb-3">Looking for reliable software development?</h3>
    <p class="lead mb-4">
      Our team delivers high-quality software tailored to your business needs,  
      ensuring scalability, performance, and long-term success.
    </p>
    <a href="{{ url('/contact') }}" class="btn btn-lg btn-cta">Request a Free Consultation</a>
  </div>
</section>

<!-- 🎨 CSS -->
<style>
  .cta-software {
    background: linear-gradient(135deg, #193370, #0072ff, #00c6ff);
    position: relative;
    overflow: hidden;
  }

  .cta-software::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.12), transparent 70%);
    animation: float-bg 12s linear infinite;
  }

  @keyframes float-bg {
    0% { transform: translate(0,0) rotate(0deg); }
    50% { transform: translate(20%,20%) rotate(180deg); }
    100% { transform: translate(0,0) rotate(360deg); }
  }

  .cta-software h3 {
    font-size: 2rem;
    text-shadow: 0 0 12px rgba(0,0,0,0.4);
  }

  .cta-software p {
    font-size: 1.1rem;
    color: #e6e6e6;
  }

  /* 🔘 Stylish Button */
  .btn-cta {
    background: #fff;
    color: #193370;
    font-weight: 600;
    padding: 14px 36px;
    border-radius: 50px;
    border: none;
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
  }

  .btn-cta::after {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.7), transparent);
    transition: all 0.5s;
  }

  .btn-cta:hover::after {
    left: 100%;
  }
</style>

<!-- ✨ JS Button Hover Scale -->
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
