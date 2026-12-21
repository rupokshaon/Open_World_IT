{{-- resources/views/services/full-stack-dev.blade.php --}}
@extends('layouts.app')

@section('title', 'Full-Stack Development Services - Future Digital IT')
@section('meta_description', 'Future Digital IT provides professional full-stack development services using Laravel, PHP, React, Vue, and MySQL. We deliver scalable, secure, and modern web applications tailored to your business needs.')
@section('meta_keywords', 'Full-Stack Development, Laravel, PHP, React, Vue.js, MySQL, API Integration, Web Application Development, Custom Software, Backend Development, Frontend Development, Future Digital IT')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/full-stack-dev" />

<!-- Open Graph -->
<meta property="og:title" content="Full-Stack Development Services - Future Digital IT" />
<meta property="og:description" content="Get end-to-end full-stack development services with Laravel, PHP, React, Vue, and MySQL. Build secure, scalable, and modern web applications with Future Digital IT." />
<meta property="og:image" content="{{ asset('images/services/fullstack.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/full-stack-dev" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Full-Stack Development Services - Future Digital IT" />
<meta name="twitter:description" content="Future Digital IT offers expert full-stack development with Laravel, PHP, React, Vue, and MySQL. Secure and scalable applications for your business growth." />
<meta name="twitter:image" content="{{ asset('images/services/fullstack.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Full-Stack Development Services",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT provides full-stack web development services with Laravel, PHP, React, Vue.js, and MySQL, ensuring secure and scalable web applications.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/full-stack-dev",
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




<!-- 🔹 Full-Stack Development Hero Section -->
<section id="fullstack-hero" class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center gy-4">

      <!-- Left Content -->
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold mb-3 text-primary">Full-Stack Development Services</h1>
        <p class="lead text-muted">
          End-to-end web & mobile app development services covering both frontend and backend.  
          From modern user interfaces to scalable server-side applications — our full-stack experts deliver **robust, secure & innovative solutions**.
        </p>

        <ul class="list-unstyled fs-6">
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Responsive Frontend (React, Vue, Angular)</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Scalable Backend (Laravel, Node.js, Java, .NET)</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Secure REST APIs & GraphQL Integrations</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Database Design & Performance Optimization</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> CI/CD Pipelines & Automated Testing</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Cloud Deployment (AWS, Azure, GCP)</li>
        </ul>

        <div class="mt-4">
          <a href="{{ url('/contact') }}" class="btn btn-lg btn-primary me-2">🚀 Get Started</a>
          <a href="#services" class="btn btn-lg btn-outline-secondary">📘 Learn More</a>
        </div>
      </div>

      <!-- Right Image -->
      <div class="col-lg-6 text-center">
        <div class="image-box">
          <img src="{{ asset('images/services/fullstack.png') }}" alt="Full Stack Development"
               class="img-fluid rounded shadow floating-img">
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🔹 CSS Styling -->
<style>
#fullstack-hero {
  background: linear-gradient(180deg, #f9faff 0%, #ffffff 100%);
}

#fullstack-hero h1 {
  animation: fadeInLeft 1s ease-in-out;
}

#fullstack-hero p, 
#fullstack-hero ul {
  animation: fadeInUp 1.2s ease-in-out;
}

#fullstack-hero ul li {
  transition: transform 0.3s ease, color 0.3s ease;
}
#fullstack-hero ul li:hover {
  transform: translateX(6px);
  color: #0072ff;
}

.image-box {
  position: relative;
  display: inline-block;
  animation: fadeInRight 1.3s ease-in-out;
}
.floating-img {
  max-height: 360px;
  animation: floatAnim 4s ease-in-out infinite;
  border: 3px solid #eaf2ff;
  border-radius: 15px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}

/* Floating Image Animation */
@keyframes floatAnim {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

/* Fade Animations */
@keyframes fadeInLeft {
  from { opacity: 0; transform: translateX(-40px); }
  to { opacity: 1; transform: translateX(0); }
}
@keyframes fadeInRight {
  from { opacity: 0; transform: translateX(40px); }
  to { opacity: 1; transform: translateX(0); }
}
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>

<!-- 🔹 JS: Scroll Animation -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  let section = document.getElementById("fullstack-hero");
  let observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if(entry.isIntersecting){
        section.classList.add("animate");
      }
    });
  }, { threshold: 0.2 });

  observer.observe(section);
});
</script>


<!-- 🔹 What We Offer -->
<section id="services" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold text-primary">Our Full-Stack Development Expertise</h2>
    <div class="row g-4">

      <!-- Frontend -->
      <div class="col-md-4 service-box">
        <div class="card h-100 shadow-lg border-0 rounded-4 service-card">
          <div class="card-body text-center p-4">
            <div class="icon-circle mb-3">
              <i class="bi bi-laptop text-primary fs-2"></i>
            </div>
            <h5 class="card-title fw-bold">Frontend Development</h5>
            <p class="card-text text-muted">
              Interactive, responsive, and engaging UIs with React, Vue, Angular, Tailwind & Bootstrap.
              Our focus is **user-centric design** with seamless experiences across all devices.
            </p>
          </div>
        </div>
      </div>

      <!-- Backend -->
      <div class="col-md-4 service-box">
        <div class="card h-100 shadow-lg border-0 rounded-4 service-card">
          <div class="card-body text-center p-4">
            <div class="icon-circle mb-3">
              <i class="bi bi-server text-success fs-2"></i>
            </div>
            <h5 class="card-title fw-bold">Backend Development</h5>
            <p class="card-text text-muted">
              Secure, scalable, and high-performance backends with Laravel, Node.js, .NET, or Java Spring Boot.
              We ensure **optimized APIs, authentication & business logic**.
            </p>
          </div>
        </div>
      </div>

      <!-- Database -->
      <div class="col-md-4 service-box">
        <div class="card h-100 shadow-lg border-0 rounded-4 service-card">
          <div class="card-body text-center p-4">
            <div class="icon-circle mb-3">
              <i class="bi bi-database text-warning fs-2"></i>
            </div>
            <h5 class="card-title fw-bold">Database Management</h5>
            <p class="card-text text-muted">
              Structured & unstructured data solutions with MySQL, PostgreSQL, MongoDB.
              We deliver **optimized queries, indexing, caching & high availability**.
            </p>
          </div>
        </div>
      </div>

      <!-- DevOps -->
      <div class="col-md-4 service-box">
        <div class="card h-100 shadow-lg border-0 rounded-4 service-card">
          <div class="card-body text-center p-4">
            <div class="icon-circle mb-3">
              <i class="bi bi-cloud-upload text-info fs-2"></i>
            </div>
            <h5 class="card-title fw-bold">DevOps & Cloud</h5>
            <p class="card-text text-muted">
              CI/CD pipelines, Docker, Kubernetes, AWS, Azure & GCP cloud deployments with **scalable infrastructure & cost optimization**.
            </p>
          </div>
        </div>
      </div>

      <!-- API Integration -->
      <div class="col-md-4 service-box">
        <div class="card h-100 shadow-lg border-0 rounded-4 service-card">
          <div class="card-body text-center p-4">
            <div class="icon-circle mb-3">
              <i class="bi bi-plug text-danger fs-2"></i>
            </div>
            <h5 class="card-title fw-bold">API Development</h5>
            <p class="card-text text-muted">
              REST & GraphQL API design, third-party integrations, and secure communication layers
              to ensure **seamless connectivity** between apps and systems.
            </p>
          </div>
        </div>
      </div>

      <!-- QA Testing -->
      <div class="col-md-4 service-box">
        <div class="card h-100 shadow-lg border-0 rounded-4 service-card">
          <div class="card-body text-center p-4">
            <div class="icon-circle mb-3">
              <i class="bi bi-shield-check text-secondary fs-2"></i>
            </div>
            <h5 class="card-title fw-bold">Testing & QA</h5>
            <p class="card-text text-muted">
              End-to-end quality assurance with automated testing, performance monitoring, and bug fixes —
              ensuring **secure & flawless product delivery**.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🔹 CSS Styling -->
<style>
#services .service-card {
  transition: all 0.4s ease;
  background: #fff;
}
#services .service-card:hover {
  transform: translateY(-12px);
  box-shadow: 0 18px 35px rgba(0, 114, 255, 0.2);
  background: linear-gradient(180deg, #ffffff 0%, #f9fbff 100%);
}
.icon-circle {
  width: 70px;
  height: 70px;
  margin: 0 auto;
  border-radius: 50%;
  background: #eef3ff;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.4s;
}
.service-card:hover .icon-circle {
  background: linear-gradient(135deg, #0072ff, #00c6ff);
  color: #fff !important;
}
</style>

<!-- 🔹 JS Scroll Animation -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  let boxes = document.querySelectorAll(".service-box");
  let observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("animate__animated", "animate__fadeInUp");
      }
    });
  }, { threshold: 0.2 });

  boxes.forEach(box => observer.observe(box));
});
</script>

<!-- Animate.css for animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>


<!-- 🔹 Process Section -->
<section class="py-5 bg-light" id="process">
  <div class="container">
    <h2 class="mb-5 fw-bold text-center text-primary">Our Development Process</h2>
    <div class="row gy-4">

      <!-- Step 1 -->
      <div class="col-md-3 col-sm-6">
        <div class="process-card p-4 text-center shadow-sm h-100">
          <div class="step-circle mb-3">1</div>
          <h6 class="fw-bold">Planning</h6>
          <p class="small text-muted">Requirement gathering, roadmap, and wireframes.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 col-sm-6">
        <div class="process-card p-4 text-center shadow-sm h-100">
          <div class="step-circle mb-3">2</div>
          <h6 class="fw-bold">Design</h6>
          <p class="small text-muted">UI/UX mockups, prototypes, and visual alignment.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 col-sm-6">
        <div class="process-card p-4 text-center shadow-sm h-100">
          <div class="step-circle mb-3">3</div>
          <h6 class="fw-bold">Development</h6>
          <p class="small text-muted">Agile sprints with frontend, backend & database coding.</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 col-sm-6">
        <div class="process-card p-4 text-center shadow-sm h-100">
          <div class="step-circle mb-3">4</div>
          <h6 class="fw-bold">Deployment</h6>
          <p class="small text-muted">Testing, hosting, CI/CD, and final delivery with support.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🔹 CSS -->
<style>
#process .process-card {
  background: #fff;
  border-radius: 12px;
  transition: all 0.3s ease;
  border: 1px solid #eaeaea;
}
#process .process-card:hover {
  transform: translateY(-10px);
  border: 1px solid #0072ff;
  box-shadow: 0 12px 25px rgba(0,114,255,0.15);
}

#process .step-circle {
  width: 60px;
  height: 60px;
  margin: 0 auto;
  border-radius: 50%;
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  color: #fff;
  font-size: 1.25rem;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 6px 12px rgba(0,114,255,0.3);
  transition: all 0.3s ease;
}
#process .process-card:hover .step-circle {
  background: linear-gradient(135deg,#0052cc,#00aaff);
  transform: scale(1.1);
  box-shadow: 0 8px 18px rgba(0,114,255,0.4);
}
</style>


<!-- 🔹 Call To Action -->
<section id="cta-section" class="py-5">
  <div class="container text-center">
    <h3 class="fw-bold mb-3 text-dark">Looking for a reliable Full-Stack development partner?</h3>
    <p class="text-muted mb-4">
      Let’s build scalable and feature-rich applications together.  
      Our team can deliver from MVPs to enterprise-grade solutions.
    </p>
    <a href="{{ url('/contact') }}" class="btn btn-lg cta-btn">🚀 Request a Free Quote</a>
  </div>
</section>

<!-- 🔹 CSS -->
<style>
#cta-section {
  background: linear-gradient(135deg, #f9fbff, #eef4ff);
  border-top: 2px solid #e3e9f9;
  border-bottom: 2px solid #e3e9f9;
}

#cta-section h3 {
  font-size: 1.8rem;
  color: #193370;
}

#cta-section p {
  max-width: 700px;
  margin: 0 auto 1.5rem auto;
  font-size: 1rem;
  line-height: 1.6;
}

.cta-btn {
  background: linear-gradient(135deg, #0072ff, #00c6ff);
  border: none;
  border-radius: 50px;
  padding: 14px 32px;
  font-weight: 600;
  color: #fff;
  text-decoration: none;
  box-shadow: 0 6px 18px rgba(0, 114, 255, 0.3);
  transition: all 0.3s ease-in-out;
}

.cta-btn:hover {
  background: linear-gradient(135deg, #0052cc, #0099cc);
  transform: translateY(-4px) scale(1.05);
  box-shadow: 0 10px 24px rgba(0, 114, 255, 0.5);
}

.cta-btn:active {
  transform: scale(0.98);
}
</style>

<!-- 🔹 JavaScript (Optional glow effect on hover) -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const ctaBtn = document.querySelector(".cta-btn");
  ctaBtn.addEventListener("mouseenter", () => {
    ctaBtn.classList.add("pulse");
  });
  ctaBtn.addEventListener("mouseleave", () => {
    ctaBtn.classList.remove("pulse");
  });
});
</script>

<style>
/* Pulse animation on hover */
.pulse {
  animation: pulseEffect 0.6s ease-in-out;
}
@keyframes pulseEffect {
  0% { transform: scale(1); }
  50% { transform: scale(1.08); }
  100% { transform: scale(1); }
}
</style>

@endsection
