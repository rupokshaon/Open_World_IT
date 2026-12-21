{{-- resources/views/services/worepress.blade.php --}}
@extends('layouts.app')

@section('title', 'WordPress Development Services - Future Digital IT')
@section('meta_description', 'Future Digital IT offers expert WordPress development services including custom themes, plugin development, WooCommerce stores, SEO optimization, and website maintenance.')
@section('meta_keywords', 'WordPress Development Services, Custom WordPress Themes, WordPress Plugin Development, WooCommerce Development, WordPress Website Maintenance, SEO-Friendly WordPress Websites, Future Digital IT')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/wordpress" />

<!-- Open Graph -->
<meta property="og:title" content="WordPress Development Services - Future Digital IT" />
<meta property="og:description" content="Get professional WordPress development services — custom themes, plugins, WooCommerce, SEO-friendly websites, and ongoing support." />
<meta property="og:image" content="{{ asset('images/services/wordpress.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/wordpress" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="WordPress Development Services - Future Digital IT" />
<meta name="twitter:description" content="Future Digital IT delivers WordPress development services — custom themes, plugins, WooCommerce, SEO-optimized websites, and more." />
<meta name="twitter:image" content="{{ asset('images/services/wordpress.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "WordPress Development Services",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT provides WordPress development services including custom theme design, plugin development, WooCommerce setup, SEO, and maintenance.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/wordpress",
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





<!-- WordPress Development Services -->
<section class="py-5 bg-light position-relative overflow-hidden">
  <div class="container">
    <div class="row align-items-center gy-5">

      <!-- Left Content -->
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-gradient">WordPress Development Services</h1>
        <p class="lead text-muted mt-3">
          At <b>Future Digital IT</b>, we specialize in creating <span class="highlight">custom WordPress solutions</span>  
          that empower businesses with flexibility, scalability, and performance.  
          Whether you need a blog, a corporate website, or a full-fledged e-commerce platform — we’ve got you covered.
        </p>

        <ul class="list-unstyled mt-4">
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2 pulse-icon"></i> Custom WordPress Theme Development</li>
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2 pulse-icon"></i> Plugin Development & Integration</li>
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2 pulse-icon"></i> WooCommerce Online Stores & Payment Gateways</li>
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2 pulse-icon"></i> SEO, Security & Speed Optimization</li>
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2 pulse-icon"></i> Website Migration, Maintenance & Support</li>
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2 pulse-icon"></i> Multilingual & Multi-site WordPress Setup</li>
        </ul>

        <div class="mt-4 d-flex gap-3 flex-wrap">
          <a href="{{ url('/contact') }}" class="btn btn-glow">Get a Free Quote</a>
          <a href="#expertise" class="btn btn-outline-secondary hover-lift">Our Expertise</a>
        </div>
      </div>

      <!-- Right Image -->
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images/services/wordpress.png') }}" 
             alt="WordPress Development" 
             class="img-fluid rounded shadow-lg animate-float" 
             style="max-height:380px;">
      </div>
    </div>
  </div>
</section>

<!-- 🌟 CSS Styling -->
<style>
  /* Gradient Heading */
  .text-gradient {
    background: linear-gradient(45deg, #21759b, #00c6ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .highlight {
    color: #21759b;
    font-weight: 600;
  }

  /* Floating Image */
  .animate-float {
    animation: float 3s ease-in-out infinite;
  }
  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
  }

  /* Glow Button */
  .btn-glow {
    background: linear-gradient(135deg,#21759b,#00c6ff);
    color: #fff;
    padding: 12px 28px;
    border-radius: 30px;
    font-weight: 600;
    border: none;
    box-shadow: 0 4px 15px rgba(0,114,255,0.4);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  .btn-glow:hover {
    box-shadow: 0 6px 25px rgba(0,114,255,0.7);
    transform: translateY(-3px);
  }

  /* Ripple Effect */
  .btn-glow::after {
    content: "";
    position: absolute;
    width: 10px; height: 10px;
    background: rgba(255,255,255,0.6);
    border-radius: 50%;
    top: 50%; left: 50%;
    transform: scale(0) translate(-50%,-50%);
    opacity: 0;
    transition: all 0.6s ease;
  }
  .btn-glow:active::after {
    transform: scale(20) translate(-50%,-50%);
    opacity: 0;
  }

  /* Hover Lift for Secondary Button */
  .hover-lift {
    transition: 0.3s ease;
  }
  .hover-lift:hover {
    transform: translateY(-3px);
  }

  /* Pulse Icon Animation */
  .pulse-icon {
    animation: pulse 1.8s infinite;
  }
  @keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.2); opacity: 0.8; }
  }
</style>

<!-- 🌟 JavaScript (Ripple Effect) -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const btns = document.querySelectorAll(".btn-glow");
    btns.forEach(btn => {
      btn.addEventListener("click", function (e) {
        let ripple = document.createElement("span");
        ripple.classList.add("ripple");
        this.appendChild(ripple);

        let x = e.clientX - this.offsetLeft;
        let y = e.clientY - this.offsetTop;
        ripple.style.left = `${x}px`;
        ripple.style.top = `${y}px`;

        setTimeout(() => { ripple.remove(); }, 600);
      });
    });
  });
</script>


<!-- 🌟 Our WordPress Expertise -->
<section id="expertise" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold section-title">Our WordPress Expertise</h2>
    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-palette-fill display-5 text-primary mb-3 expertise-icon"></i>
          <h5 class="fw-bold">Custom Themes</h5>
          <p class="text-muted small">
            We design and code unique WordPress themes aligned with your brand identity and business goals.
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-plug-fill display-5 text-success mb-3 expertise-icon"></i>
          <h5 class="fw-bold">Plugin Development</h5>
          <p class="text-muted small">
            Custom plugin solutions to extend WordPress functionality — from booking systems to payment gateways.
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-cart-check-fill display-5 text-danger mb-3 expertise-icon"></i>
          <h5 class="fw-bold">WooCommerce Stores</h5>
          <p class="text-muted small">
            End-to-end eCommerce solutions with WooCommerce — product catalogs, carts, and secure payment systems.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🌟 CSS -->
<style>
  .section-title {
    color: #21759b;
    position: relative;
  }
  .section-title::after {
    content: "";
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #21759b, #00c6ff);
    display: block;
    margin: 10px auto 0;
    border-radius: 2px;
  }

  /* Card Styling */
  .expertise-card {
    background: #fff;
    border-radius: 15px;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
  }
  .expertise-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 25px rgba(0, 114, 255, 0.2);
  }
  .expertise-card h5 {
    margin-top: 10px;
  }

  /* Icon Animations */
  .expertise-icon {
    transition: transform 0.4s ease, color 0.4s ease;
  }
  .expertise-card:hover .expertise-icon {
    transform: rotate(15deg) scale(1.2);
    color: #00c6ff !important;
  }

  /* Fade-in effect */
  .fade-in-up {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
  }
  .fade-in-up.visible {
    opacity: 1;
    transform: translateY(0);
  }
</style>

<!-- 🌟 JS (Scroll Animation) -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const elements = document.querySelectorAll(".expertise-card");
    const revealOnScroll = () => {
      elements.forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight - 100) {
          el.classList.add("visible");
        }
      });
    };
    elements.forEach(el => el.classList.add("fade-in-up"));
    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
  });
</script>

<!-- 🌟 WordPress Development Process -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="mb-5 fw-bold text-center section-title">Our WordPress Development Process</h2>
    <div class="row gy-4">

      <!-- Step 1 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4 shadow-sm">
          <div class="step-number">1</div>
          <h6 class="fw-bold">Consultation</h6>
          <p class="small text-muted">We analyze your needs and propose the best WordPress solution.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4 shadow-sm">
          <div class="step-number">2</div>
          <h6 class="fw-bold">Design</h6>
          <p class="small text-muted">Custom theme design or adaptation from premium templates.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4 shadow-sm">
          <div class="step-number">3</div>
          <h6 class="fw-bold">Development</h6>
          <p class="small text-muted">Plugin integration, WooCommerce setup, and custom coding.</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4 shadow-sm">
          <div class="step-number">4</div>
          <h6 class="fw-bold">Launch</h6>
          <p class="small text-muted">Testing, SEO setup, hosting, and final deployment.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🌟 CSS -->
<style>
  .section-title {
    color: #21759b;
    position: relative;
  }
  .section-title::after {
    content: "";
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #21759b, #00c6ff);
    display: block;
    margin: 12px auto 0;
    border-radius: 2px;
  }

  .process-card {
    background: #fff;
    border-radius: 16px;
    transition: all 0.4s ease;
    animation: floatUpDown 3s ease-in-out infinite;
    position: relative;
    overflow: hidden;
  }
  .process-card:hover {
    transform: translateY(-12px) scale(1.05);
    box-shadow: 0 12px 30px rgba(33,117,155,0.25);
    border: 2px solid #21759b;
  }

  .step-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(135deg, #21759b, #00c6ff);
    width: 65px;
    height: 65px;
    border-radius: 50%;
    margin: 0 auto 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    transition: transform 0.4s ease;
  }
  .process-card:hover .step-number {
    transform: rotate(15deg) scale(1.1);
  }

  /* Floating animation */
  @keyframes floatUpDown {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
  }

  /* Fade-in effect */
  .fade-in-up {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
  }
  .fade-in-up.visible {
    opacity: 1;
    transform: translateY(0);
  }
</style>

<!-- 🌟 JS -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const elements = document.querySelectorAll(".process-card");
    const revealOnScroll = () => {
      elements.forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight - 80) {
          el.classList.add("visible");
        }
      });
    };
    elements.forEach(el => el.classList.add("fade-in-up"));
    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
  });
</script>


<!-- 🌟 WordPress CTA Section -->
<section class="py-5 cta-section">
  <div class="container text-center">
    <h3 class="fw-bold mb-3 text-white">Need a custom WordPress website?</h3>
    <p class="text-light mb-4">
      From blogs to enterprise websites, we make WordPress powerful and tailored to your needs.
    </p>
    <a href="{{ url('/contact') }}" class="btn btn-lg btn-cta">Request a Free Consultation</a>
  </div>
</section>

<!-- 🌟 CSS -->
<style>
  /* Section Styling */
  .cta-section {
    background: linear-gradient(135deg, #21759b, #00c6ff);
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
    animation: fadeInUp 1s ease forwards;
  }
  .cta-section::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
    animation: moveShine 10s linear infinite;
  }

  /* Button Styling */
  .btn-cta {
    background: linear-gradient(135deg, #00c6ff, #21759b);
    border: none;
    border-radius: 40px;
    padding: 14px 32px;
    font-weight: 600;
    color: #fff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,198,255,0.4);
    transition: all 0.3s ease;
  }
  .btn-cta:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 8px 30px rgba(0,198,255,0.6);
  }
  .btn-cta::after {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: rgba(255,255,255,0.3);
    transform: skewX(-20deg);
    transition: 0.5s;
  }
  .btn-cta:hover::after {
    left: 100%;
  }

  /* Animations */
  @keyframes moveShine {
    0% { transform: translate(0,0); }
    100% { transform: translate(50%,50%); }
  }
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>

<!-- 🌟 JS (Scroll Reveal) -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const cta = document.querySelector(".cta-section");
    const reveal = () => {
      const rect = cta.getBoundingClientRect();
      if (rect.top < window.innerHeight - 50) {
        cta.style.opacity = "1";
        cta.style.transform = "translateY(0)";
      }
    };
    window.addEventListener("scroll", reveal);
    reveal();
  });
</script>

@endsection
