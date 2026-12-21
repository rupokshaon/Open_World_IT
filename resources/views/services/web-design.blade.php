{{-- resources/views/services/web-design.blade.php --}}
@extends('layouts.app')

@section('title', 'Web Design Services - Future Digital IT')
@section('meta_description', 'Future Digital IT provides professional web design services including UI/UX design, responsive layouts, wireframes, prototypes, and creative brand-focused designs using Figma, Adobe XD, and Photoshop.')
@section('meta_keywords', 'Web Design Services, Professional Web Design, UI/UX Design, Responsive Website Design, Creative Web Design, Figma, Adobe XD, Photoshop, Illustrator, Future Digital IT')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/web-design" />

<!-- Open Graph -->
<meta property="og:title" content="Web Design Services - Future Digital IT" />
<meta property="og:description" content="Get professional web design services with Future Digital IT — modern UI/UX, responsive design, wireframes, prototypes, and creative brand-focused solutions." />
<meta property="og:image" content="{{ asset('images/services/webdesign.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/web-design" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Web Design Services - Future Digital IT" />
<meta name="twitter:description" content="Future Digital IT offers web design services — stunning UI/UX, responsive design, and creative brand-focused layouts." />
<meta name="twitter:image" content="{{ asset('images/services/webdesign.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Web Design Services",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT provides web design services including UI/UX design, responsive layouts, wireframes, prototypes, and creative branding solutions.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/web-design",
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





<!-- Hero Section: Web Design Services -->
<section id="web-design-hero" class="py-5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row align-items-center gy-4">
      
      <!-- Left Content -->
      <div class="col-lg-6 text-white">
        <h1 class="display-5 fw-bold mb-3 animate-fade-in">
          Web Design Services
        </h1>
        <p class="lead animate-fade-in delay-1">
          We craft <b>stunning, user-friendly</b>, and <b>conversion-focused</b> designs  
          that elevate your brand identity. From initial wireframes to  
          polished UI/UX, our design team ensures seamless experiences  
          across devices and platforms.
        </p>

        <ul class="list-unstyled mb-4 animate-fade-in delay-2">
          <li><i class="bi bi-check-circle-fill text-warning me-2"></i> Modern UI/UX Design with Human-Centered Approach</li>
          <li><i class="bi bi-check-circle-fill text-warning me-2"></i> Wireframes, Prototypes & Interactive Mockups</li>
          <li><i class="bi bi-check-circle-fill text-warning me-2"></i> Mobile-First & Responsive Design for All Devices</li>
          <li><i class="bi bi-check-circle-fill text-warning me-2"></i> Brand Identity, Color Psychology & Visual Guidelines</li>
          <li><i class="bi bi-check-circle-fill text-warning me-2"></i> Tools: Figma, Adobe XD, Photoshop, Illustrator</li>
          <li><i class="bi bi-check-circle-fill text-warning me-2"></i> A/B Testing & Conversion Rate Optimization</li>
        </ul>

        <div class="animate-fade-in delay-3">
          <a href="{{ url('/contact') }}" class="btn btn-cta me-2">Get a Free Design Quote</a>
          <a href="#expertise" class="btn btn-outline-light">Our Expertise</a>
        </div>
      </div>

      <!-- Right Side Image -->
      <div class="col-lg-6 text-center animate-fade-in delay-2">
        <img src="{{ asset('images/services/webdesign.png') }}" 
             alt="Web Design Services" 
             class="img-fluid rounded shadow-lg floating-img"
             style="max-height:380px;">
      </div>

    </div>
  </div>
</section>

<!-- 🌐 CSS -->
<style>
#web-design-hero {
  position: relative;
  background: url("{{ asset('images/services/webdesign-bg.jpg') }}") center/cover no-repeat;
  overflow: hidden;
}
#web-design-hero .overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg,rgba(25,51,112,0.85),rgba(0,198,255,0.6));
  z-index: 0;
}
#web-design-hero .container {
  position: relative;
  z-index: 1;
}

/* 🔹 Text animations */
.animate-fade-in {
  opacity: 0;
  transform: translateY(30px);
  transition: all 1s ease;
}
.animate-fade-in.show {
  opacity: 1;
  transform: translateY(0);
}
.delay-1 { transition-delay: 0.3s; }
.delay-2 { transition-delay: 0.6s; }
.delay-3 { transition-delay: 0.9s; }

/* 🔹 Button */
.btn-cta {
  padding: 12px 28px;
  border-radius: 30px;
  background: linear-gradient(135deg,#ff7b00,#ffb347);
  color: #fff;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}
.btn-cta:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 20px rgba(255,123,0,0.5);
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

/* 🔹 Floating Image Animation */
.floating-img {
  animation: float 4s ease-in-out infinite;
}
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-15px); }
}
</style>

<!-- 🌐 JS: Scroll Animations -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  const items = document.querySelectorAll(".animate-fade-in");
  const observer = new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting){
        entry.target.classList.add("show");
      }
    });
  }, { threshold: 0.2 });
  
  items.forEach(item=>observer.observe(item));
});
</script>




<!-- 🌐 Our Web Design Expertise -->
<section id="expertise" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold section-title">Our Web Design Expertise</h2>
    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <img src="{{ asset('images/icons/figma.png') }}" alt="Figma & Adobe XD" style="height:55px;" class="mb-3 zoom-icon">
          <h5 class="fw-bold">Figma & Adobe XD</h5>
          <p class="text-muted small">
            Interactive wireframes, prototypes, and collaborative UI/UX design using industry-standard tools.
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <img src="{{ asset('images/icons/photoshop.png') }}" alt="Photoshop & Illustrator" style="height:55px;" class="mb-3 zoom-icon">
          <h5 class="fw-bold">Photoshop & Illustrator</h5>
          <p class="text-muted small">
            High-quality graphics, creative illustrations, and brand-focused designs that elevate your identity.
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <img src="{{ asset('images/icons/responsive.png') }}" alt="Responsive Design" style="height:55px;" class="mb-3 zoom-icon">
          <h5 class="fw-bold">Responsive Design</h5>
          <p class="text-muted small">
            Mobile-first layouts with seamless experiences across devices and browsers — ensuring accessibility.
          </p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <img src="{{ asset('images/icons/uiux.png') }}" alt="UI/UX Creativity" style="height:55px;" class="mb-3 zoom-icon">
          <h5 class="fw-bold">UI/UX Creativity</h5>
          <p class="text-muted small">
            Modern, conversion-focused UI with UX principles that improve usability and customer engagement.
          </p>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <img src="{{ asset('images/icons/performance.png') }}" alt="Performance Optimized" style="height:55px;" class="mb-3 zoom-icon">
          <h5 class="fw-bold">Performance Optimized</h5>
          <p class="text-muted small">
            Lightweight, SEO-friendly, and optimized for fast load speeds without compromising design quality.
          </p>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <img src="{{ asset('images/icons/user-centric.png') }}" alt="User-Centric Approach" style="height:55px;" class="mb-3 zoom-icon">
          <h5 class="fw-bold">User-Centric Approach</h5>
          <p class="text-muted small">
            Designs built around user psychology, accessibility guidelines, and enhanced digital experiences.
          </p>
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
  height: 3px;
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  margin: 10px auto 0;
  border-radius: 2px;
}

.expertise-card {
  background: #fff;
  border-radius: 15px;
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}
.expertise-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}
.expertise-card::before {
  content: "";
  position: absolute;
  top: -50%; left: -50%;
  width: 200%; height: 200%;
  background: radial-gradient(circle, rgba(0,114,255,0.15) 0%, transparent 70%);
  transform: rotate(25deg);
  opacity: 0;
  transition: opacity 0.4s ease;
}
.expertise-card:hover::before {
  opacity: 1;
}

/* Icons Animations */
.zoom-icon {
  transition: transform 0.4s ease;
}
.expertise-card:hover .zoom-icon {
  transform: scale(1.15);
}

.pulse-icon {
  animation: pulse 2s infinite;
}
@keyframes pulse {
  0%,100% { transform: scale(1); opacity: 1; }
  50% { transform: scale(1.2); opacity: 0.7; }
}
</style>

<!-- 🌐 JS (Scroll Reveal) -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  const cards = document.querySelectorAll(".expertise-card");
  const observer = new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting){
        entry.target.classList.add("animate__animated","animate__fadeInUp");
      }
    });
  }, { threshold: 0.2 });
  
  cards.forEach(card=>observer.observe(card));
});
</script>

<!-- 🌐 Animate.css CDN for smooth animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>


<!-- 🎨 Web Design Process -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="mb-4 fw-bold text-center section-title">Our Web Design Process</h2>
    <div class="row gy-4">

      <!-- Step 1 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4 shadow-sm h-100">
          <div class="step-circle mb-3">1</div>
          <h6 class="fw-bold">Research</h6>
          <p class="small text-muted">Understanding your goals, target audience, and competitor landscape.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4 shadow-sm h-100">
          <div class="step-circle mb-3">2</div>
          <h6 class="fw-bold">Wireframe</h6>
          <p class="small text-muted">Sketching layouts & building low-fidelity prototypes for structure clarity.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4 shadow-sm h-100">
          <div class="step-circle mb-3">3</div>
          <h6 class="fw-bold">Design</h6>
          <p class="small text-muted">High-fidelity mockups with brand identity, UI guidelines & visuals.</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4 shadow-sm h-100">
          <div class="step-circle mb-3">4</div>
          <h6 class="fw-bold">Delivery</h6>
          <p class="small text-muted">Final design handoff with assets or direct implementation into code.</p>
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
  height: 3px;
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  margin: 10px auto 0;
  border-radius: 2px;
}

.process-card {
  background: #fff;
  border-radius: 15px;
  transition: all 0.4s ease;
  position: relative;
}
.process-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 24px rgba(0,0,0,0.15);
}

/* Step Circles */
.step-circle {
  width: 60px;
  height: 60px;
  margin: 0 auto;
  border-radius: 50%;
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  color: #fff;
  font-weight: bold;
  font-size: 1.25rem;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 6px 15px rgba(0,114,255,0.4);
  transition: all 0.4s ease;
}
.process-card:hover .step-circle {
  transform: scale(1.1);
  box-shadow: 0 8px 20px rgba(0,114,255,0.6);
}
</style>

<!-- 🌐 JS (Scroll Reveal Animation) -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  const cards = document.querySelectorAll(".process-card");
  const observer = new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting){
        entry.target.classList.add("animate__animated","animate__fadeInUp");
      }
    });
  }, { threshold: 0.2 });

  cards.forEach(card=>observer.observe(card));
});
</script>

<!-- Animate.css CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>


<!-- 🌟 Call To Action -->
<section class="cta-section py-5 text-white text-center">
  <div class="container">
    <h3 class="fw-bold mb-3 animate__animated animate__fadeInDown">
      Looking for eye-catching web designs?
    </h3>
    <p class="text-light mb-4 animate__animated animate__fadeInUp">
      Our creative team ensures your website not only looks stunning but also 
      engages and converts users effectively.
    </p>
    <a href="{{ url('/contact') }}" class="btn btn-lg cta-btn">
      Request a Free Design Consultation
    </a>
  </div>
</section>

<!-- 🎨 CSS -->
<style>
.cta-section {
  background: linear-gradient(135deg, #0072ff, #00c6ff);
  position: relative;
  overflow: hidden;
  border-radius: 12px;
}
.cta-section::before {
  content: "";
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle at center, rgba(255,255,255,0.15) 0%, transparent 70%);
  animation: move-bg 8s linear infinite;
}
@keyframes move-bg {
  0% { transform: translate(-30%, -30%) rotate(25deg); }
  50% { transform: translate(30%, 30%) rotate(25deg); }
  100% { transform: translate(-30%, -30%) rotate(25deg); }
}

/* CTA Button */
.cta-btn {
  background: #fff;
  color: #0072ff;
  font-weight: bold;
  padding: 14px 32px;
  border-radius: 50px;
  box-shadow: 0 6px 20px rgba(0,114,255,0.4);
  transition: all 0.4s ease;
  position: relative;
  z-index: 1;
}
.cta-btn:hover {
  background: linear-gradient(135deg, #0072ff, #00c6ff);
  color: #fff;
  box-shadow: 0 8px 25px rgba(0,114,255,0.6);
  transform: translateY(-3px);
}
</style>

<!-- 🚀 Animate.css for fade-in -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<!-- ✨ JS: Smooth entry animation -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  const section = document.querySelector(".cta-section");
  section.classList.add("animate__animated","animate__fadeInUp");
});
</script>

@endsection
