{{-- resources/views/services/web-dev.blade.php --}}
@extends('layouts.app')

@section('title', 'Web Development Services - Future Digital IT')
@section('meta_description', 'Future Digital IT provides professional web development services including custom websites, e-commerce, CMS, API integration, and SEO-friendly solutions using Laravel, PHP, and React.')
@section('meta_keywords', 'Web Development Services, Custom Website Development, Laravel Web Development, PHP Development, React Development, E-commerce Websites, CMS Development, SEO-Friendly Websites, Future Digital IT')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/web-development" />

<!-- Open Graph -->
<meta property="og:title" content="Web Development Services - Future Digital IT" />
<meta property="og:description" content="Build modern, scalable, and SEO-friendly websites with Future Digital IT — custom development, CMS, e-commerce, and API integrations." />
<meta property="og:image" content="{{ asset('images/services/webdev.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/web-development" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Web Development Services - Future Digital IT" />
<meta name="twitter:description" content="Future Digital IT offers professional web development services — Laravel, PHP, React, e-commerce, CMS, and SEO-friendly websites." />
<meta name="twitter:image" content="{{ asset('images/services/webdev.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Web Development Services",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT provides web development services including custom websites, e-commerce, CMS solutions, API integration, and SEO-friendly web apps using Laravel, PHP, and React.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/web-development",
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




<!-- Web Development Hero Section -->
<section id="webdev-hero" class="py-5 text-white">
  <div class="container">
    <div class="row align-items-center gy-4">
      <!-- Text Content -->
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold mb-3 animate-fadein">Web Development Services</h1>
        <p class="lead mb-4 animate-slideup">
          We deliver <b>high-quality, scalable, and user-friendly websites</b> tailored to your business needs.  
          From responsive design to powerful backend systems — our web development services cover it all.
        </p>

        <ul class="list-unstyled mb-4 animate-slideup">
          <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Custom Website Development</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> CMS Solutions (WordPress, Laravel CMS)</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> E-commerce Stores with Secure Payments</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> API Integration & Cloud Hosting</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> SEO-Friendly & Performance Optimized</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i> Ongoing Maintenance & Support</li>
        </ul>

        <div class="d-flex gap-3 animate-fadein">
          <a href="{{ url('/contact') }}" class="btn btn-lg btn-webdev">🚀 Start Your Project</a>
          <a href="#expertise" class="btn btn-lg btn-outline-light">Explore More</a>
        </div>
      </div>

      <!-- Image Content -->
      <div class="col-lg-6 text-center animate-zoom">
        <img src="{{ asset('images/services/webdev.png') }}" 
             alt="Web Development Services" 
             class="img-fluid rounded shadow-lg floating-img" 
             style="max-height:380px;">
      </div>
    </div>
  </div>
</section>

<!-- 🌐 CSS Styling -->
<style>
#webdev-hero {
  background: linear-gradient(135deg,#0d47a1,#1976d2,#42a5f5);
  background-size: 300% 300%;
  animation: gradientBG 12s ease infinite;
  position: relative;
  overflow: hidden;
}
@keyframes gradientBG {
  0% { background-position: 0% 50% }
  50% { background-position: 100% 50% }
  100% { background-position: 0% 50% }
}

/* Floating animation for image */
.floating-img {
  animation: floatImg 4s ease-in-out infinite;
}
@keyframes floatImg {
  0% { transform: translateY(0px); }
  50% { transform: translateY(-12px); }
  100% { transform: translateY(0px); }
}

/* Stylish Button */
.btn-webdev {
  background: linear-gradient(135deg,#ff512f,#dd2476);
  border: none;
  border-radius: 40px;
  padding: 14px 32px;
  font-weight: 600;
  color: #fff;
  box-shadow: 0 6px 20px rgba(221,36,118,0.4);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}
.btn-webdev:hover {
  background: linear-gradient(135deg,#dd2476,#ff512f);
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 8px 28px rgba(221,36,118,0.6);
}
.btn-webdev::after {
  content: "";
  position: absolute;
  top: 0; left: -100%;
  width: 100%; height: 100%;
  background: rgba(255,255,255,0.25);
  transform: skewX(-20deg);
  transition: 0.6s;
}
.btn-webdev:hover::after { left: 100%; }

/* Animations */
.animate-fadein {
  animation: fadeIn 1.5s ease forwards;
  opacity: 0;
}
.animate-slideup {
  animation: slideUp 1.5s ease forwards;
  opacity: 0;
}
.animate-zoom {
  animation: zoomIn 1.2s ease forwards;
  opacity: 0;
}
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}
@keyframes slideUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes zoomIn {
  from { opacity: 0; transform: scale(0.9); }
  to { opacity: 1; transform: scale(1); }
}
</style>

<!-- 🌐 Optional JS for smooth button scroll -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  const exploreBtn = document.querySelector("a[href='#expertise']");
  if(exploreBtn){
    exploreBtn.addEventListener("click", function(e){
      e.preventDefault();
      document.querySelector("#expertise").scrollIntoView({behavior:"smooth"});
    });
  }
});
</script>


<!-- 🌐 Our Web Development Expertise -->
<section id="expertise" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold section-title">Our Web Development Expertise</h2>
    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="expertise-card shadow-sm border-0 h-100 animate-fadein">
          <div class="card-body text-center">
            <div class="icon-box mb-3"><i class="bi bi-window fs-1 text-primary"></i></div>
            <h5 class="card-title">Custom Websites</h5>
            <p class="card-text text-muted">
              From simple landing pages to complex web portals, we create fully customized 
              solutions tailored to your business goals with clean code and modern UI.
            </p>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="expertise-card shadow-sm border-0 h-100 animate-fadein">
          <div class="card-body text-center">
            <div class="icon-box mb-3"><i class="bi bi-kanban fs-1 text-success"></i></div>
            <h5 class="card-title">CMS Solutions</h5>
            <p class="card-text text-muted">
              WordPress, Laravel CMS, Drupal, or custom-built dashboards — we make content 
              management simple, secure, and efficient with scalability in mind.
            </p>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="expertise-card shadow-sm border-0 h-100 animate-fadein">
          <div class="card-body text-center">
            <div class="icon-box mb-3"><i class="bi bi-cart-check fs-1 text-danger"></i></div>
            <h5 class="card-title">E-Commerce Development</h5>
            <p class="card-text text-muted">
              Secure online stores with shopping carts, payment integration, inventory tracking 
              and analytics to maximize your sales & customer experience.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🌐 CSS Styling -->
<style>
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

.expertise-card {
  border-radius: 16px;
  background: #fff;
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}
.expertise-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
.expertise-card::before {
  content: "";
  position: absolute;
  top: -50%; left: -50%;
  width: 200%; height: 200%;
  background: radial-gradient(circle at center,rgba(0,114,255,0.1),transparent 70%);
  transform: rotate(25deg);
  transition: 0.8s;
  z-index: 0;
}
.expertise-card:hover::before {
  top: -30%; left: -30%;
}
.expertise-card .card-body {
  position: relative;
  z-index: 1;
}

.icon-box {
  width: 70px; height: 70px;
  margin: 0 auto;
  display: flex; align-items: center; justify-content: center;
  border-radius: 50%;
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  color: #fff;
  box-shadow: 0 6px 20px rgba(0,114,255,0.3);
  transition: transform 0.4s ease;
}
.expertise-card:hover .icon-box {
  transform: rotate(15deg) scale(1.1);
}
</style>

<!-- 🌐 JS Animation on Scroll -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  const cards = document.querySelectorAll(".animate-fadein");
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if(entry.isIntersecting){
        entry.target.classList.add("fadein-show");
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });

  cards.forEach(card => observer.observe(card));
});
</script>

<style>
.animate-fadein { opacity: 0; transform: translateY(20px); transition: all 0.8s ease; }
.fadein-show { opacity: 1 !important; transform: translateY(0) !important; }
</style>


<!-- 🌐 Development Process -->
<section class="py-5 bg-light" id="web-process">
  <div class="container">
    <h2 class="mb-5 fw-bold text-center section-title">How We Build Websites</h2>
    <div class="row gy-4">

      <!-- Step 1 -->
      <div class="col-md-3 text-center">
        <div class="process-card shadow-sm">
          <div class="step-number">1</div>
          <h6>Planning</h6>
          <p class="small text-muted">Gather requirements, analyze competitors, and define project scope.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 text-center">
        <div class="process-card shadow-sm">
          <div class="step-number">2</div>
          <h6>Design</h6>
          <p class="small text-muted">UI/UX mockups, wireframes, and responsive layouts prepared for client approval.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 text-center">
        <div class="process-card shadow-sm">
          <div class="step-number">3</div>
          <h6>Development</h6>
          <p class="small text-muted">Frontend + backend coding with CMS or custom frameworks, integrated APIs, and databases.</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 text-center">
        <div class="process-card shadow-sm">
          <div class="step-number">4</div>
          <h6>Launch</h6>
          <p class="small text-muted">Testing, performance tuning, hosting setup, and final deployment.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🌐 CSS -->
<style>
.section-title {
  color: #193370;
  position: relative;
}
.section-title::after {
  content: "";
  display: block;
  width: 80px;
  height: 4px;
  margin: 10px auto 0;
  background: linear-gradient(90deg,#0072ff,#00c6ff);
  border-radius: 2px;
}

.process-card {
  background: #fff;
  border-radius: 14px;
  padding: 25px 15px;
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}
.process-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.process-card::before {
  content: "";
  position: absolute;
  top: -60%; left: -60%;
  width: 200%; height: 200%;
  background: radial-gradient(circle at center, rgba(0,114,255,0.08), transparent 70%);
  transition: all 0.6s ease;
}
.process-card:hover::before {
  top: -40%; left: -40%;
}
.step-number {
  font-size: 2rem;
  font-weight: bold;
  color: #0072ff;
  margin-bottom: 12px;
}
</style>

<!-- 🌐 JS Animation -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  const cards = document.querySelectorAll(".process-card");
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if(entry.isIntersecting){
        entry.target.classList.add("fade-in");
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });

  cards.forEach(card => observer.observe(card));
});
</script>

<style>
.process-card { opacity: 0; transform: translateY(20px); }
.process-card.fade-in { opacity: 1; transform: translateY(0); transition: all 0.8s ease; }
</style>


<!-- 🌐 Call To Action -->
<section id="cta-web" class="py-5 text-white">
  <div class="overlay"></div>
  <div class="container text-center position-relative">
    <h3 class="fw-bold mb-3">Want to build a modern, scalable website?</h3>
    <p class="mb-4">From startups to enterprises, we deliver websites that drive business growth and customer engagement.</p>
    <a href="{{ url('/contact') }}" class="btn-cta">Request a Free Quote</a>
  </div>
</section>

<!-- 🌐 CSS -->
<style>
#cta-web {
  position: relative;
  background: url("{{ asset('images/services/webdev-bg.jpg') }}") center/cover no-repeat;
  overflow: hidden;
}
#cta-web .overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg,rgba(0,114,255,0.8),rgba(0,198,255,0.6));
  z-index: 0;
}
#cta-web .container {
  z-index: 1;
  position: relative;
}
#cta-web h3 {
  font-size: 2rem;
  text-shadow: 0 3px 10px rgba(0,0,0,0.4);
}
#cta-web p {
  font-size: 1.1rem;
  color: #f1f1f1;
}

/* 🔹 Button Styling */
.btn-cta {
  display: inline-block;
  padding: 14px 32px;
  border-radius: 30px;
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  color: #fff;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}
.btn-cta:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(0,114,255,0.5);
}
.btn-cta::before {
  content: "";
  position: absolute;
  top: 0; left: -100%;
  width: 100%; height: 100%;
  background: linear-gradient(120deg,rgba(255,255,255,0.4),transparent);
  transition: all 0.6s ease;
}
.btn-cta:hover::before {
  left: 100%;
}

/* 🔹 Scroll Fade-in Effect */
#cta-web { opacity: 0; transform: translateY(30px); transition: all 1s ease; }
#cta-web.show { opacity: 1; transform: translateY(0); }
</style>

<!-- 🌐 JS -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  const cta = document.getElementById("cta-web");
  const observer = new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting){
        cta.classList.add("show");
      }
    });
  }, { threshold: 0.2 });
  observer.observe(cta);
});
</script>

@endsection
