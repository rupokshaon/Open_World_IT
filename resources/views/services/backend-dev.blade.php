{{-- resources/views/services/backend-dev.blade.php --}}
@extends('layouts.app')

@section('title', 'Backend Development Services - Future Digital IT')
@section('meta_description', 'Future Digital IT offers secure and scalable backend development services including API integration, database management, and custom server-side solutions for your business applications.')
@section('meta_keywords', 'Backend Development, API Integration, Database Management, Laravel Backend, PHP Backend, Node.js Backend, Secure Web Applications, Server-Side Development, Scalable Backend Systems')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/backend-dev" />

<!-- Open Graph -->
<meta property="og:title" content="Backend Development Services - Future Digital IT" />
<meta property="og:description" content="Build secure, scalable, and high-performance backend systems with Future Digital IT. Expert in APIs, databases, Laravel, PHP, and Node.js." />
<meta property="og:image" content="{{ asset('images/services/backend.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/backend-dev" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Backend Development Services - Future Digital IT" />
<meta name="twitter:description" content="Professional backend development services including API integration, database solutions, and scalable server-side architecture." />
<meta name="twitter:image" content="{{ asset('images/services/backend.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Backend Development",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT provides backend development services including API integration, secure server-side coding, and scalable database-driven applications.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/backend-dev",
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






<!-- 🔹 Backend Development Hero Section -->
<section id="backend-hero" class="py-5">
  <div class="container">
    <div class="row align-items-center gy-4">
      
      <!-- Left Content -->
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-dark mb-3">Backend Development Services</h1>
        <p class="lead text-muted">
          We build <b>powerful, secure, and scalable backend systems</b> that form the backbone of modern applications.  
          From designing robust APIs to ensuring optimized database performance, our backend services keep your business 
          running smoothly and ready to grow.
        </p>

        <ul class="list-unstyled mt-3">
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> RESTful & GraphQL API Development</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Authentication & Authorization (OAuth, JWT)</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Database Architecture & Query Optimization</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Microservices & Scalable Cloud Architecture</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Real-time Applications (WebSockets, Firebase)</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Cloud Deployment, CI/CD & DevOps Support</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Security First: Data Encryption & Compliance (GDPR, HIPAA)</li>
        </ul>

        <div class="mt-4">
          <a href="{{ url('/contact') }}" class="btn btn-lg btn-backend me-2">🚀 Start Your Project</a>
          <a href="#backend-services" class="btn btn-outline-secondary btn-lg">Explore Services</a>
        </div>
      </div>

      <!-- Right Image -->
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images/services/backend.png') }}" 
             alt="Backend Development" 
             class="img-fluid rounded shadow backend-img">
      </div>
    </div>
  </div>
</section>

<!-- 🔹 CSS -->
<style>
#backend-hero {
  background: linear-gradient(135deg,#f9fbff,#eef4ff);
  border-bottom: 2px solid #e3e9f9;
}

#backend-hero h1 {
  color: #193370;
  font-weight: 700;
}

#backend-hero p.lead {
  font-size: 1.1rem;
  line-height: 1.7;
}

#backend-hero ul li {
  font-size: 0.95rem;
  transition: all 0.3s ease;
}
#backend-hero ul li:hover {
  transform: translateX(6px);
  color: #0072ff;
}

.btn-backend {
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  border: none;
  border-radius: 40px;
  padding: 14px 32px;
  font-weight: 600;
  color: #fff;
  box-shadow: 0 6px 18px rgba(0, 114, 255, 0.3);
  transition: all 0.3s ease-in-out;
}
.btn-backend:hover {
  background: linear-gradient(135deg,#0052cc,#0099cc);
  transform: translateY(-4px) scale(1.05);
  box-shadow: 0 10px 24px rgba(0, 114, 255, 0.5);
}

.backend-img {
  max-height: 380px;
  animation: floatImg 4s ease-in-out infinite;
}

@keyframes floatImg {
  0%,100% { transform: translateY(0); }
  50% { transform: translateY(-12px); }
}
</style>

<!-- 🔹 JavaScript (Optional: smooth fade-in effect) -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const hero = document.querySelector("#backend-hero");
  hero.style.opacity = 0;
  hero.style.transform = "translateY(40px)";
  
  setTimeout(() => {
    hero.style.transition = "all 1s ease";
    hero.style.opacity = 1;
    hero.style.transform = "translateY(0)";
  }, 200);
});
</script>




<!-- 🔹 Our Backend Expertise -->
<section id="backend-expertise" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">Our Backend Development Expertise</h2>
    <div class="row g-4">
      
      <!-- API Development -->
      <div class="col-md-4">
        <div class="expertise-card h-100 shadow-sm border-0 p-4">
          <h5 class="fw-bold text-primary"><i class="bi bi-link-45deg me-2"></i>API Development</h5>
          <p class="text-muted small">
            Build secure, scalable APIs for mobile, web, and third-party integrations using Laravel, Node.js, or Spring Boot.
          </p>
        </div>
      </div>

      <!-- Database Design -->
      <div class="col-md-4">
        <div class="expertise-card h-100 shadow-sm border-0 p-4">
          <h5 class="fw-bold text-success"><i class="bi bi-database-fill me-2"></i>Database Design</h5>
          <p class="text-muted small">
            Optimize relational (MySQL, PostgreSQL) and NoSQL (MongoDB) databases with indexing, normalization & strong security.
          </p>
        </div>
      </div>

      <!-- Performance & Security -->
      <div class="col-md-4">
        <div class="expertise-card h-100 shadow-sm border-0 p-4">
          <h5 class="fw-bold text-danger"><i class="bi bi-shield-lock-fill me-2"></i>Performance & Security</h5>
          <p class="text-muted small">
            Implement caching, load balancing, encryption, and advanced authentication for peak performance & safety.
          </p>
        </div>
      </div>

      <!-- Scalability -->
      <div class="col-md-4">
        <div class="expertise-card h-100 shadow-sm border-0 p-4">
          <h5 class="fw-bold text-warning"><i class="bi bi-bar-chart-line-fill me-2"></i>Scalability</h5>
          <p class="text-muted small">
            Design architectures that can scale seamlessly with your growing business demands & user base.
          </p>
        </div>
      </div>

      <!-- Cloud & DevOps -->
      <div class="col-md-4">
        <div class="expertise-card h-100 shadow-sm border-0 p-4">
          <h5 class="fw-bold text-info"><i class="bi bi-cloud-fill me-2"></i>Cloud & DevOps</h5>
          <p class="text-muted small">
            Deploy to AWS, Azure, or GCP with CI/CD pipelines, containerization (Docker, Kubernetes) & cost optimization.
          </p>
        </div>
      </div>

      <!-- Real-Time Systems -->
      <div class="col-md-4">
        <div class="expertise-card h-100 shadow-sm border-0 p-4">
          <h5 class="fw-bold text-secondary"><i class="bi bi-lightning-fill me-2"></i>Real-Time Systems</h5>
          <p class="text-muted small">
            Develop chat apps, live notifications & streaming solutions using WebSockets, Firebase, or SignalR.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🔹 CSS -->
<style>
#backend-expertise {
  background: linear-gradient(180deg,#f8fbff 0%,#ffffff 100%);
}
.expertise-card {
  background: #fff;
  border-radius: 12px;
  transition: all 0.4s ease;
  cursor: pointer;
  position: relative;
  overflow: hidden;
}
.expertise-card::before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg,rgba(0,114,255,0.1),rgba(0,198,255,0.05));
  opacity: 0;
  transition: opacity 0.4s ease;
}
.expertise-card:hover::before {
  opacity: 1;
}
.expertise-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 12px 30px rgba(0,114,255,0.2);
}
.expertise-card h5 {
  font-size: 1.1rem;
}
.expertise-card p {
  font-size: 0.92rem;
  line-height: 1.5;
}
</style>

<!-- 🔹 JS (fade-in animation when visible) -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const cards = document.querySelectorAll(".expertise-card");
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = 1;
        entry.target.style.transform = "translateY(0)";
      }
    });
  }, { threshold: 0.2 });

  cards.forEach(card => {
    card.style.opacity = 0;
    card.style.transform = "translateY(30px)";
    card.style.transition = "all 0.8s ease";
    observer.observe(card);
  });
});
</script>


<!-- 🔹 Development Process -->
<section id="backend-process" class="py-5 bg-light">
  <div class="container">
    <h2 class="mb-5 fw-bold text-center text-dark">How We Deliver Backend Solutions</h2>
    <div class="row gy-4">
      
      <!-- Step 1 -->
      <div class="col-md-3">
        <div class="process-step text-center shadow-sm p-4">
          <div class="step-number">1</div>
          <h6 class="fw-bold mt-3">Analysis</h6>
          <p class="small text-muted">
            Understand business goals, user flows & technical requirements.
          </p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3">
        <div class="process-step text-center shadow-sm p-4">
          <div class="step-number">2</div>
          <h6 class="fw-bold mt-3">Architecture</h6>
          <p class="small text-muted">
            Design scalable system architecture, APIs & database models.
          </p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3">
        <div class="process-step text-center shadow-sm p-4">
          <div class="step-number">3</div>
          <h6 class="fw-bold mt-3">Development</h6>
          <p class="small text-muted">
            Agile sprints with backend coding, integrations & testing.
          </p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3">
        <div class="process-step text-center shadow-sm p-4">
          <div class="step-number">4</div>
          <h6 class="fw-bold mt-3">Deployment</h6>
          <p class="small text-muted">
            Secure hosting, monitoring, scaling & full DevOps support.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🔹 CSS -->
<style>
#backend-process {
  background: linear-gradient(180deg,#f9fbff 0%,#ffffff 100%);
}
.process-step {
  background: #fff;
  border-radius: 14px;
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}
.process-step::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 14px;
  padding: 2px;
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  -webkit-mask: 
    linear-gradient(#fff 0 0) content-box, 
    linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
          mask-composite: exclude;
  opacity: 0;
  transition: opacity 0.4s ease;
}
.process-step:hover::before {
  opacity: 1;
}
.process-step:hover {
  transform: translateY(-10px);
  box-shadow: 0 12px 28px rgba(0,114,255,0.15);
}
.step-number {
  width: 60px;
  height: 60px;
  margin: 0 auto;
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  color: #fff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 1.4rem;
  box-shadow: 0 6px 18px rgba(0,114,255,0.3);
}
</style>

<!-- 🔹 JS (Fade-in animation on scroll) -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const steps = document.querySelectorAll(".process-step");
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("animate");
      }
    });
  }, { threshold: 0.2 });

  steps.forEach(step => {
    step.style.opacity = 0;
    step.style.transform = "translateY(40px)";
    step.style.transition = "all 0.8s ease";
    observer.observe(step);
  });
});
</script>

<style>
.process-step.animate {
  opacity: 1 !important;
  transform: translateY(0) !important;
}
</style>


<!-- 🔹 Call To Action -->
<section id="backend-cta" class="py-5 text-center text-white">
  <div class="container">
    <h3 class="fw-bold mb-3">Need a strong backend for your next big idea?</h3>
    <p class="lead mb-4">
      We design <b>secure APIs</b>, <b>optimized databases</b>, and <b>enterprise-grade backend systems</b>  
      that scale with your business. Whether it's a startup MVP or enterprise SaaS, we’ve got you covered.
    </p>
    <ul class="list-inline text-light small mb-4">
      <li class="list-inline-item me-3"><i class="bi bi-check-circle-fill text-warning"></i> 99.9% Uptime</li>
      <li class="list-inline-item me-3"><i class="bi bi-check-circle-fill text-warning"></i> Secure by Design</li>
      <li class="list-inline-item me-3"><i class="bi bi-check-circle-fill text-warning"></i> Scalable Architecture</li>
    </ul>
    <a href="{{ url('/contact') }}" class="btn btn-lg btn-glossy">🚀 Request a Free Consultation</a>
  </div>
</section>

<!-- 🔹 CSS -->
<style>
#backend-cta {
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  background-size: 200% 200%;
  animation: gradientMove 12s ease infinite;
  border-radius: 0;
}
@keyframes gradientMove {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
.btn-glossy {
  background: linear-gradient(135deg,#ff512f,#dd2476);
  border: none;
  border-radius: 40px;
  padding: 14px 36px;
  font-weight: 600;
  color: #fff;
  box-shadow: 0 6px 20px rgba(221,36,118,0.4);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}
.btn-glossy:hover {
  background: linear-gradient(135deg,#dd2476,#ff512f);
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 8px 28px rgba(221,36,118,0.6);
}
.btn-glossy::after {
  content: "";
  position: absolute;
  top: 0; left: -100%;
  width: 100%; height: 100%;
  background: rgba(255,255,255,0.25);
  transform: skewX(-20deg);
  transition: 0.6s;
}
.btn-glossy:hover::after {
  left: 100%;
}

/* Pulse effect */
.btn-glossy {
  animation: pulse 2.5s infinite;
}
@keyframes pulse {
  0% { box-shadow: 0 0 0 0 rgba(221,36,118,0.6); }
  70% { box-shadow: 0 0 0 20px rgba(221,36,118,0); }
  100% { box-shadow: 0 0 0 0 rgba(221,36,118,0); }
}
</style>

<!-- 🔹 JavaScript (Smooth scroll for button if section exists) -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  const ctaBtn = document.querySelector(".btn-glossy");
  if(ctaBtn){
    ctaBtn.addEventListener("click", function(e){
      if(this.getAttribute("href").startsWith("#")){
        e.preventDefault();
        document.querySelector(this.getAttribute("href")).scrollIntoView({behavior:"smooth"});
      }
    });
  }
});
</script>

@endsection
