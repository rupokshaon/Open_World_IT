@extends('layouts.app')

@section('title', 'Home - Future Digital IT | Full-Stack Development, SEO, Digital Marketing & AI Solutions')
@section('meta_description', 'Future Digital IT provides end-to-end digital solutions including Full-Stack Development, SEO, Digital Marketing, AI Software, Video Editing & Logo Design. We help businesses grow with technology.')
@section('meta_keywords', 'Future Digital IT, Full-Stack Development, SEO Services, Digital Marketing, AI Software, Web Design, WordPress, Video Editing, Logo Design, Branding, PHP, Laravel, React, Vue, Software Solutions')

@push('head')
<!-- Canonical URL -->
<link rel="canonical" href="https://futuredigitalit.com/" />

<!-- Open Graph -->
<meta property="og:title" content="Future Digital IT - Full-Stack Development, SEO, Digital Marketing & AI Solutions" />
<meta property="og:description" content="We deliver Full-Stack Development, SEO, Digital Marketing, Video Editing, Logo Design & AI-powered software to grow your business online." />
<meta property="og:image" content="{{ asset('images/logo.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/" />
<meta property="og:type" content="website" />

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Future Digital IT | Digital Solutions" />
<meta name="twitter:description" content="Professional Full-Stack Development, SEO, Video Editing, Logo Design & AI solutions to grow your business." />
<meta name="twitter:image" content="{{ asset('images/logo.png') }}" />

<!-- JSON-LD Structured Data -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Future Digital IT",
  "url": "https://futuredigitalit.com",
  "logo": "https://futuredigitalit.com/images/logo.png",
  "sameAs": [
    "https://facebook.com/futuredigitalit",
    "https://linkedin.com/company/futuredigitalit",
    "https://twitter.com/futuredigitalit"
  ],
  "description": "Future Digital IT offers professional Full-Stack Development, SEO, Digital Marketing, Video Editing, Logo Design & AI-powered software solutions.",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+91-9501637239",
    "contactType": "customer service",
    "areaServed": "Worldwide",
    "availableLanguage": "English"
  }
}
</script>
@endpush

@section('main-class', 'p-1 m-1')

@section('content')




<!-- HERO SECTION -->
<section class="hero text-white">
  <div class="container-fluid h-100">
    <div class="row h-100 align-items-center">
      <div class="col-md-6 hero-left d-flex flex-column justify-content-center text-center text-md-start">
        <br><br>
        <h1 class="fw-bold display-5">FUTURE DIGITAL IT</h1>
        <h4 class="text">We Grow Brands Online</h4>        
        <p>Transforming ideas into <b>powerful digital solutions</b> with Consulting, 
        Web & Full-Stack Development, SEO, Digital Marketing, 
        Creative Design, Video Editing & AI Software Development.</p>
        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg mt-3">Request a Quote</a>
        <div class="mt-4 highlight-text">
          <span>⭐ 5 Star Reviews</span><br>
          <span><b>Best Digital IT Agency 2026</b></span>
        </div>
      </div>
      <div class="col-md-6 hero-right d-none d-md-flex">
        <div class="image-grid">
          <div class="column column-up">
            <img src="{{ asset('images/portfolio/portfolio1.jpg') }}" alt="">
            <img src="{{ asset('images/portfolio/portfolio2.jpg') }}" alt="">
            <img src="{{ asset('images/portfolio/portfolio3.jpg') }}" alt="">
          </div>
          <div class="column column-down">
            <img src="{{ asset('images/portfolio/portfolio4.jpg') }}" alt="">
            <img src="{{ asset('images/portfolio/portfolio5.jpg') }}" alt="">
            <img src="{{ asset('images/portfolio/portfolio6.jpg') }}" alt="">
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="mobile-overlay d-md-none">
    <div class="overlay"></div>
    <div class="gradient"></div>
    <div class="mobile-images">
      <img src="{{ asset('images/portfolio/portfolio1.jpg') }}" alt="">
      <img src="{{ asset('images/portfolio/portfolio2.jpg') }}" alt="">
      <img src="{{ asset('images/portfolio/portfolio3.jpg') }}" alt="">
      <img src="{{ asset('images/portfolio/portfolio4.jpg') }}" alt="">
      <img src="{{ asset('images/portfolio/portfolio5.jpg') }}" alt="">
    </div>
  </div>
</section>

<style>
.hero {
  position: relative;
  min-height: 70vh;
  overflow: hidden;
  display: flex;
  align-items: center;
  background: linear-gradient(135deg, #000000, #193370);
  color: #fff;
  z-index: 1;
}

.hero-left {
  padding: 40px;
  z-index: 2;
  position: relative;
}
.hero-left h1 {
  font-size: 2.5rem;
  line-height: 1.2;
}

.btn-quote, 
.btn.btn-light {
  background: linear-gradient(135deg, #00c6ff, #0072ff); 
  color: #fff !important;
  padding: 14px 36px;
  border-radius: 50px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  transition: all 0.4s ease-in-out;
  box-shadow: 0 4px 12px rgba(0, 114, 255, 0.4);
  border: none;
}

.btn-quote:hover, 
.btn.btn-light:hover {
  background: linear-gradient(135deg, #0072ff, #00c6ff); /* reverse gradient */
  box-shadow: 0 0 20px rgba(0, 200, 255, 0.8), 0 0 40px rgba(0, 114, 255, 0.6);
  transform: translateY(-3px) scale(1.08); /* lift + zoom */
}

.highlight-text {
  margin-top: 20px;
  font-size: 1.1rem;
  color: #ffd700;
  text-shadow: 0 0 12px rgba(255, 215, 0, 0.9),
               0 0 24px rgba(255, 215, 0, 0.6);
  animation: glowPulse 2s infinite alternate;
}
@keyframes glowPulse {
  from { text-shadow: 0 0 8px rgba(255, 215, 0, 0.6); }
  to   { text-shadow: 0 0 20px rgba(255, 215, 0, 1); }
}

.hero-right {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
}
.image-grid {
  display: flex;
  gap: 25px;
  transform: rotate(-10deg);
}
.column {
  display: flex;
  flex-direction: column;
  gap: 20px;
}
.column img {
  width: 160px;
  border-radius: 12px;
  box-shadow: 0 6px 15px rgba(0,0,0,0.3);
}
.column-up { animation: scrollUp 12s linear infinite; }
.column-down { animation: scrollDown 12s linear infinite; }

@keyframes scrollUp {
  0%   { transform: translateY(100%); }
  100% { transform: translateY(-100%); }
}
@keyframes scrollDown {
  0%   { transform: translateY(-100%); }
  100% { transform: translateY(100%); }
}

.mobile-overlay {
  position: absolute;
  inset: 0;
  z-index: 0;
  overflow: hidden;
}
.mobile-overlay .overlay {
  position: absolute;
  inset: 0;
  background: rgba(25, 51, 112, 0.7);
  z-index: 1;
}
.mobile-overlay .gradient {
  position: absolute;
  inset: 0;
  background: linear-gradient(to bottom, rgba(0,0,0,0.9), transparent 40%, transparent 70%, rgba(0,0,0,0.9));
  z-index: 2;
}
.mobile-images {
  position: absolute;
  width: 100%;
  height: 200%;
  display: flex;
  flex-direction: column;
  animation: bgScroll 20s linear infinite;
  z-index: 0;
}
.mobile-images img {
  width: 100%;
  opacity: 0.35; 
  border-radius: 4px;
  margin-bottom: 10px;
}

@keyframes bgScroll {
  0% { transform: translateY(0); }
  100% { transform: translateY(-50%); }
}
</style>


<!-- ABOUT / INFO SECTION-->
<section class="about-info-section py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 mb-4 mb-md-0 position-relative fade-in">
        <div class="image-wrapper">
          <img src="images/about-info.jpg" alt="Future Digital IT Team" 
               class="img-fluid rounded shadow-lg">

          <div class="overlay-pill">
            <span class="fw-bold">Future Digital IT</span>  
            <small class="d-block">Empowering Your Digital Growth</small>
          </div>
        </div>
      </div>

      <!-- RIGHT CONTENT -->
      <div class="col-md-6 fade-in">
        <h2 class="fw-bold text-primary">A Smart Move Towards Innovation</h2>
        <p class="text-muted">
          At <b>Future Digital IT</b>, we craft innovative digital solutions to help businesses thrive 
          in a fast-changing world. From custom websites, software solutions, and AI systems to 
          digital marketing – we ensure your brand stands out online.
        </p>
        <p class="text-muted">
          With years of expertise in web, mobile, and enterprise software development, our team 
          of designers, developers, and strategists deliver solutions that are not only 
          functional but also future-ready.
        </p>

        <div class="feature d-flex align-items-start mb-3 fade-in">
          <div class="icon-box me-3">
            <i class="fas fa-check-circle"></i>
          </div>
          <div>
            <h5 class="fw-bold text-dark">Industry Specific Expertise</h5>
            <p class="text-muted small mb-0">
              Tailored IT solutions crafted for startups, businesses, and enterprises across industries.
            </p>
          </div>
        </div>

        <div class="feature d-flex align-items-start mb-3 fade-in">
          <div class="icon-box me-3">
            <i class="fas fa-lightbulb"></i>
          </div>
          <div>
            <h5 class="fw-bold text-dark">Process Transparency</h5>
            <p class="text-muted small mb-0">
              We maintain full transparency with clients, ensuring smooth collaboration and trust.
            </p>
          </div>
        </div>

        <div class="feature d-flex align-items-start fade-in">
          <div class="icon-box me-3">
            <i class="fas fa-headset"></i>
          </div>
          <div>
            <h5 class="fw-bold text-dark">Dedicated Support</h5>
            <p class="text-muted small mb-0">
              Our support team is always available to assist clients even after project delivery.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<style>
.about-info-section {
  background: #f8f9fa;
}
.image-wrapper {
  position: relative;
  overflow: hidden;
  border-radius: 15px;
}
.image-wrapper img {
  width: 100%;
  display: block;
  border-radius: 15px;
}

.overlay-pill {
  position: absolute;
  top: 15px;
  left: 15px;
  background: linear-gradient(90deg, #0a0a1a, #193370);
  color: #fff;
  padding: 10px 22px;
  border-radius: 50px; 
  font-size: 0.95rem;
  font-weight: 600;
  white-space: nowrap;
  box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}
.overlay-pill small {
  font-weight: 400;
  font-size: 0.75rem;
  opacity: 0.9;
}
.icon-box {
  width: 50px;
  height: 50px;
  background: #eaf3ff;
  color: #007bff;
  font-size: 22px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 12px;
  transition: transform 0.4s ease;
}
.icon-box:hover {
  transform: scale(1.2) rotate(10deg);
}

.fade-in {
  opacity: 0;
  transform: translateY(30px);
  animation: fadeInUp 1s forwards;
}
.fade-in:nth-child(1) { animation-delay: 0.2s; }
.fade-in:nth-child(2) { animation-delay: 0.4s; }
.fade-in:nth-child(3) { animation-delay: 0.6s; }
.fade-in:nth-child(4) { animation-delay: 0.8s; }

@keyframes fadeInUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
<!-- FontAwesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">


<!-- ================= SERVICES SECTION ================= -->
<section class="services py-1">
  <div class="container text-center mb-2">

    <div class="section-title">
      <h2>
        Future Digital IT Services
      </h2>
    </div>
    <h6>
      Future Digital IT empowers businesses with end-to-end digital solutions — from Consulting, Full-Stack,
      Backend & Web Development, Web Design, and WordPress to SEO, Digital Marketing, Video Editing, Logo Design,
      Software Development, and AI-powered innovations. With a perfect mix of creativity and cutting-edge technology,
      we turn your ideas into impactful digital success.
    </h6>
    <div class="my-slider">

      <!-- Consulting -->
      <div class="service-box bg-gradient-1">
        <a href="{{ url('services/it-consult') }}">
          <img src="{{ asset('images/services/consult.png') }}" alt="Consulting">
          <h5>IT Consulting</h5>
        </a>
        <p>Expert IT consulting to guide your digital transformation journey.</p>
      </div>

      <div class="service-box bg-gradient-2">
        <a href="{{ url('services/full-stack-dev') }}">
          <img src="{{ asset('images/services/fullstack.png') }}" alt="Full-Stack Development">
          <h5>Full-Stack Development</h5>
        </a>
        <p>Laravel, PHP, React, Vue — complete frontend & backend solutions.</p>
      </div>

      <div class="service-box bg-gradient-3">
        <a href="{{ url('services/backend-dev') }}">
          <img src="{{ asset('images/services/backend.png') }}" alt="Backend Development">
          <h5>Backend Development</h5>
        </a>
        <p>Robust, scalable, and secure backend systems tailored for your apps.</p>
      </div>

      <div class="service-box bg-gradient-4">
        <a href="{{ url('services/web-dev') }}">
          <img src="{{ asset('images/services/webdev.png') }}" alt="Web Development">
          <h5>Web Development</h5>
        </a>
        <p>Modern websites built with PHP, Laravel, and JavaScript frameworks.</p>
      </div>

      <div class="service-box bg-gradient-5">
        <a href="{{ url('services/web-design') }}">
          <img src="{{ asset('images/services/webdesign.png') }}" alt="Web Design">
          <h5>Web Design</h5>
        </a>
        <p>Creative, user-friendly UI/UX design with HTML, CSS, JS & Figma.</p>
      </div>

      <div class="service-box bg-gradient-6">
        <a href="{{ url('services/worepress') }}">
          <img src="{{ asset('images/services/wordpress.png') }}" alt="WordPress Website">
          <h5>WordPress Website</h5>
        </a>
        <p>Custom WordPress websites for blogs, business, and eCommerce.</p>
      </div>

      <div class="service-box bg-gradient-7">
        <a href="{{ url('services/seo') }}">
          <img src="{{ asset('images/services/seo.png') }}" alt="SEO Services">
          <h5>SEO</h5>
        </a>
        <p>On-page, off-page & technical SEO to improve your search ranking.</p>
      </div>

      <div class="service-box bg-gradient-8">
        <a href="{{ url('services/digital-market') }}">
          <img src="{{ asset('images/services/marketing.png') }}" alt="Digital Marketing">
          <h5>Digital Marketing</h5>
        </a>
        <p>Boost your brand with campaigns, social media & paid ads.</p>
      </div>

      <div class="service-box bg-gradient-9">
        <a href="{{ url('services/video-edit') }}">
          <img src="{{ asset('images/services/video.png') }}" alt="Video Editing">
          <h5>Video Editing</h5>
        </a>
        <p>Professional video ads, YouTube editing, intros & outros.</p>
      </div>

      <div class="service-box bg-gradient-10">
        <a href="{{ url('services/logo-design') }}">
          <img src="{{ asset('images/services/logo.png') }}" alt="Logo Design">
          <h5>Logo Design</h5>
        </a>
        <p>Unique, memorable logo & brand identity design for your business.</p>
      </div>

      <div class="service-box bg-gradient-11">
        <a href="{{ url('services/software-dev') }}">
          <img src="{{ asset('images/services/software.png') }}" alt="Software Development">
          <h5>Software Development</h5>
        </a>
        <p>Custom enterprise-grade software tailored to your requirements.</p>
      </div>

      <div class="service-box bg-gradient-12">
        <a href="{{ url('services/ai-software-dev') }}">
          <img src="{{ asset('images/services/ai.png') }}" alt="AI Software Development">
          <h5>AI Software Development</h5>
        </a>
        <p>Cutting-edge AI solutions & chatbot systems for automation.</p>
      </div>

    </div>

    <div class="text-center mt-4">
      <button class="btn btn-outline-primary me-1" id="prevBtn">‹ Prev</button>
      <button class="btn btn-outline-primary" id="nextBtn">Next ›</button>
    </div>
  </div>
</section>

<style>
.my-slider .service-box {
  margin: 0;
}
.section-title {
  margin-bottom: 10px;
  margin-top: 10px;
  color: #193370;
}

.service-box {
  padding: 25px;
  border-radius: 15px;
  text-align: center;
  color: #fff;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
  transition: transform 0.3s ease;
  margin: 10px;
}

.service-box:hover {
  transform: translateY(-8px);
}
.service-box img {
  height: 60px;
  width: 70px;
  margin-bottom: 15px;
}

.bg-gradient-1 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
.bg-gradient-2 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
.bg-gradient-3 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
.bg-gradient-4 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
.bg-gradient-5 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
.bg-gradient-6 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
.bg-gradient-7 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
.bg-gradient-8 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
.bg-gradient-9 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
.bg-gradient-10 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
.bg-gradient-11 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
.bg-gradient-12 { background: linear-gradient(135deg, #27418f, #ab1b6a55, #27418f), #27418f; }
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/tiny-slider.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/min/tiny-slider.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const slider = tns({
    container: ".my-slider",
    items: 3,
    slideBy: 1,
    autoplay: true,
    autoplayButtonOutput: false,
    controls: false,
    nav: false,
    loop: true,
    speed: 1000,
    autoplayTimeout: 3000,
    gutter: 0,
    autoplayHoverPause: true, // ✅ hover e stop hobe
    responsive: {
      0: { items: 1, gutter: 0 },
      576: { items: 2, gutter: 10 },
      992: { items: 3, gutter: 15 }
    }
  });

  // ✅ Pause & Resume Function
  function pauseAndResume() {
    slider.pause(); // ekhon stop hobe
    setTimeout(() => {
      slider.play(); // 2s pore abar start hobe
    }, 2000);
  }

  // Prev & Next buttons
  document.getElementById("prevBtn").onclick = () => {
    slider.goTo("prev");
    pauseAndResume();
  };

  document.getElementById("nextBtn").onclick = () => {
    slider.goTo("next");
    pauseAndResume();
  };
});
</script>


<!-- ================= About Section ================= -->
<section class="py-3 bg-light">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="{{ asset('images/about1.jpg') }}" alt="About Future Digital IT" class="img-fluid rounded shadow">
            </div>

            <div class="col-md-6">
                <h2 class="fw-bold">About Us</h2>
                <p class="text-muted">
                    <b>Future Digital IT</b> is a trusted IT solutions company founded in 2018 with the vision of empowering 
                    businesses through modern technology and digital innovation. Over the years, we have successfully delivered 
                    high-quality solutions to startups, small businesses, and enterprises across different industries.
                </p>
                <p class="text-muted">
                    Our services cover the complete digital landscape — from <b>Consulting, Full-Stack, Backend & Web Development, 
                    Web Design, and WordPress</b> to <b>SEO, Digital Marketing, Video Editing, Logo Design, Software Development, 
                    and AI-powered innovations</b>. We combine creativity, technical expertise, and strategic thinking to help 
                    our clients grow and stay competitive in the digital age.
                </p>
                <p class="text-muted">
                    With a passionate team of professionals, we believe in building long-term partnerships and ensuring every 
                    project is delivered with <b>quality, reliability, and measurable results</b>. Our mission is simple — 
                    <i>“to craft smart digital solutions that fuel business growth, innovation, and success worldwide.”</i>
                </p>
                <a href="{{ url('/about') }}" class="btn btn-outline-primary mt-2">Learn More</a>
            </div>
        </div>
    </div>
</section>


<!-- ================= Why Choose Us Section ================= -->
<section class="py-5 why-choose-us text-center text-white">
  <div class="container">
    <h2 class="fw-bold mb-5 section-title">Why Choose Future Digital IT?</h2>
    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="choose-card shadow rounded h-100">
          <div class="icon-circle bg-primary text-white mb-3">
            <i class="fas fa-users"></i>
          </div>
          <h5>Experienced Professionals</h5>
          <p>
            Our certified developers & designers bring years of industry experience,  
            delivering secure, scalable, and future-ready digital solutions.
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="choose-card shadow rounded h-100">
          <div class="icon-circle bg-success text-white mb-3">
            <i class="fas fa-bolt"></i>
          </div>
          <h5>On-Time Delivery</h5>
          <p>
            With agile methodologies & smart workflows, we ensure projects are  
            delivered faster without compromising on quality or performance.
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="choose-card shadow rounded h-100">
          <div class="icon-circle bg-warning text-white mb-3">
            <i class="fas fa-lightbulb"></i>
          </div>
          <h5>Innovation First</h5>
          <p>
            We leverage the latest technologies & creative thinking to craft  
            innovative digital products that give your business a competitive edge.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ================= CSS ================= -->
<style>
.why-choose-us {
  position: relative;
  background: linear-gradient(135deg, #193370, #102d57, #302b75);
  background-size: 300% 300%;
  overflow: hidden;
}
.section-title {
  color: #ffffff; /* Pure white text */
  font-weight: 900;
  position: relative;
  display: inline-block;
  text-transform: uppercase;
  text-shadow: 0 0 10px rgba(255,255,255,0.9),
               0 0 20px rgba(0, 234, 255, 0.8),
               0 0 35px rgba(0, 200, 255, 0.7); /* Glow effect */
}
.section-title::after {
  content: "";
  width: 120px;
  height: 4px;
  background: linear-gradient(90deg, #ffce00, #00eaff);
  display: block;
  margin: 14px auto 0;
  border-radius: 3px;
  animation: glowLine 2s infinite alternate;
}
@keyframes glowLine {
  from { box-shadow: 0 0 12px #ffce00; }
  to { box-shadow: 0 0 25px #00eaff; }
}

/* Overlay for better readability */
.why-choose-us::before {
  content: "";
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(10, 10, 40, 0.55); /* darker overlay */
  z-index: 1;
}
.why-choose-us .container {
  position: relative;
  z-index: 2;
}

.choose-card {
  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(12px);
  padding: 30px 20px;
  border-radius: 15px;
  color: #fff;
  transition: all 0.4s ease;
  transform-style: preserve-3d;
  opacity: 0;
  transform: translateY(40px);
}
.choose-card.show {
  opacity: 1;
  transform: translateY(0);
  transition: all 0.8s ease;
}
.choose-card:hover {
  transform: perspective(1000px) rotateX(6deg) rotateY(6deg) scale(1.05);
  box-shadow: 0 15px 35px rgba(0,0,0,0.3);
}
.choose-card h5 {
  font-weight: 700;
  margin-bottom: 12px;
  color: #00ff44ff;
}
.choose-card p {
  font-size: 0.95rem;
  line-height: 1.6;
  color: #f1f1f1;
}
.icon-circle {
  width: 65px;
  height: 65px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 26px;
  margin: 0 auto 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Floating particles */
.particle {
  position: absolute;
  background: rgba(255,255,255,0.3);
  border-radius: 50%;
  animation: float 12s linear infinite;
}
@keyframes float {
  from { transform: translateY(0) rotate(0deg); opacity: 1; }
  to { transform: translateY(-800px) rotate(360deg); opacity: 0; }
}
</style>

<!-- ================= JS ================= -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  // Fade-in cards on scroll
  const cards = document.querySelectorAll(".choose-card");
  window.addEventListener("scroll", () => {
    cards.forEach(card => {
      const rect = card.getBoundingClientRect();
      if (rect.top < window.innerHeight - 50) {
        card.classList.add("show");
      }
    });
  });

  // Floating particle background
  const section = document.querySelector(".why-choose-us");
  for (let i = 0; i < 25; i++) {
    const particle = document.createElement("div");
    particle.classList.add("particle");
    const size = Math.random() * 12 + 6;
    particle.style.width = `${size}px`;
    particle.style.height = `${size}px`;
    particle.style.left = `${Math.random() * 100}%`;
    particle.style.bottom = `-${size}px`;
    particle.style.animationDuration = `${Math.random() * 10 + 8}s`;
    section.appendChild(particle);
  }
});
</script>

<!-- FontAwesome for Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">


<!-- ===================== Testimonials Section ===================== -->
<section class="testimonials-section py-5">
  <div class="container position-relative">
    <h2 class="fw-bold mb-5 section-title text-center">What Our Clients Say</h2>

    <!-- Slider -->
    <div class="testimonial-slider my-slider">

      <!-- Client 1 -->
      <div class="testimonial-card p-4">
        <div class="quote-icon">❝</div>
        <div class="client-photo mb-3">
          <img src="{{ asset('images/clients/client1.jpg') }}" alt="Client A">
        </div>
        <p class="review">The Full-Stack Development service by Future Digital IT was excellent. They built our project from backend to frontend smoothly and delivered on time.</p>
        <div class="stars mb-2">★★★★★</div>
        <h6 class="fw-bold mt-2">Sunny Prasad</h6>
        <small class="text-muted">Co-Founder & CEO @ Adsrivera</small>
      </div>

      <!-- Client 2 -->
      <div class="testimonial-card p-4">
        <div class="quote-icon">❝</div>
        <div class="client-photo mb-3">
          <img src="{{ asset('images/clients/client2.jpg') }}" alt="Client B">
        </div>
        <p class="review">We hired them for backend development, and their optimization doubled our API speed. They’re highly professional and reliable.</p>
        <div class="stars mb-2">★★★★★</div>
        <h6 class="fw-bold mt-2">Vijay Kumar Karai</h6>
        <small class="text-muted">COO ( Backward Integration Projects ) -  SLMG Beverage Pvt Ltd, Founder & CEO of AyurUniverse, Founder & CEO of AyurUniverse</small>
      </div>

      <!-- Client 3 -->
      <div class="testimonial-card p-4">
        <div class="quote-icon">❝</div>
        <div class="client-photo mb-3">
          <img src="{{ asset('images/clients/client3.jpg') }}" alt="Client C">
        </div>
        <p class="review">Their Web Development was truly top-notch. Our website now looks stunning, performs fast, and feels premium. Thank you team!</p>
        <div class="stars mb-2">★★★★★</div>
        <h6 class="fw-bold mt-2">Anjali Sinha </h6>
        <small class="text-muted">Founder & CEO of Aerion Global Services</small>
      </div>

      <!-- Client 4 -->
      <div class="testimonial-card p-4">
        <div class="quote-icon">❝</div>
        <div class="client-photo mb-3">
          <img src="{{ asset('images/clients/client4.jpg') }}" alt="Client D">
        </div>
        <p class="review">They completely revamped our old website into a modern, clean, and mobile-friendly version. Highly impressed by the design team.</p>
        <div class="stars mb-2">★★★★☆</div>
        <h6 class="fw-bold mt-2">Viren Anand</h6>
        <small class="text-muted">Founder,Chandigarh, India</small>
      </div>

      <!-- Client 5 -->
      <div class="testimonial-card p-4">
        <div class="quote-icon">❝</div>
        <div class="client-photo mb-3">
          <img src="{{ asset('images/clients/client5.jpg') }}" alt="Client F">
        </div>
        <p class="review">Their Digital Marketing boosted our traffic by 300%. The strategy, reporting, and ROI tracking were flawless.</p>
        <div class="stars mb-2">★★★★★</div>
        <h6 class="fw-bold mt-2">Arif Poonawala</h6>
        <small class="text-muted">Founder at Unique Solutions</small>
      </div>

      <!-- Client 6 -->
      <div class="testimonial-card p-4">
        <div class="quote-icon">❝</div>
        <div class="client-photo mb-3">
          <img src="{{ asset('images/clients/client6.jpg') }}" alt="Client F">
        </div>
        <p class="review">We worked with them for Logo Design and Video Editing. The creativity and quality were amazing, and the branding looks fantastic now.</p>
        <div class="stars mb-2">★★★★★</div>
        <h6 class="fw-bold mt-2">Gunjan Raina</h6>
        <small class="text-muted">CEO & Co-Founder at WelNez360</small>
      </div>
      
    </div>

    <!-- Custom controls -->
    <button id="prevBtn" class="btn-control left"><i class="bi bi-chevron-left"></i></button>
    <button id="nextBtn" class="btn-control right"><i class="bi bi-chevron-right"></i></button>
  </div>
</section>

<!-- ===================== Styles ===================== -->
<style>
.testimonials-section {
  background: radial-gradient(circle at top left, #e8f1ff, #ffffff 60%);
  position: relative;
  overflow: hidden;
}

.section-title {
  color: #112d60;
  font-size: 2.3rem;
  position: relative;
  text-transform: capitalize;
}
.section-title::after {
  content: "";
  display: block;
  width: 100px;
  height: 4px;
  margin: 12px auto 0;
  background: linear-gradient(135deg, #0072ff, #00c6ff);
  border-radius: 2px;
}

.testimonial-card {
  background: #fff;
  border-radius: 18px;
  border: 1px solid rgba(0, 0, 0, 0.05);
  text-align: center;
  margin: 15px;
  position: relative;
  overflow: hidden;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
  transition: all 0.4s ease;
}
.testimonial-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 12px 28px rgba(0, 115, 255, 0.25);
}
.testimonial-card::before {
  content: "";
  position: absolute;
  top: -30%;
  left: -30%;
  width: 160%;
  height: 160%;
  background: radial-gradient(circle at center, rgba(0, 123, 255, 0.06), transparent 70%);
  transform: rotate(45deg);
}

.quote-icon {
  font-size: 2.4rem;
  color: #007bff;
  opacity: 0.2;
  position: absolute;
  top: 15px;
  left: 20px;
}

.client-photo img {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  border: 3px solid transparent;
  background: linear-gradient(135deg, #007bff, #00c6ff) border-box;
  padding: 3px;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
  object-fit: cover;
}

.review {
  font-size: 0.95rem;
  color: #444;
  font-style: italic;
  margin: 15px 0;
  min-height: 90px;
}

.stars {
  color: #ffc107;
  font-size: 1.1rem;
  letter-spacing: 2px;
}

/* Control Buttons */
.btn-control {
  position: absolute;
  top: 45%;
  background: linear-gradient(135deg, #0072ff, #00c6ff);
  color: #fff;
  border: none;
  width: 46px;
  height: 46px;
  border-radius: 50%;
  font-size: 1.4rem;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
  transition: 0.3s;
  cursor: pointer;
  z-index: 10;
}
.btn-control:hover {
  box-shadow: 0 0 20px rgba(0, 150, 255, 0.5);
}
.btn-control.left { left: -10px; }
.btn-control.right { right: -10px; }

/* Animation */
.testimonial-card {
  opacity: 0;
  transform: translateY(30px);
  transition: all 0.6s ease;
}
.testimonial-card.visible {
  opacity: 1;
  transform: translateY(0);
}
</style>

<!-- ===================== JS (Tiny Slider + Animations) ===================== -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/tiny-slider.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/min/tiny-slider.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const slider = tns({
    container: ".testimonial-slider",
    items: 3,
    slideBy: 1,
    autoplay: true,
    autoplayButtonOutput: false,
    controls: false,
    nav: false,
    mouseDrag: true,
    loop: true,
    rewind: true,
    speed: 600,
    autoplayTimeout: 4000,
    responsive: {
      0: { items: 1, gutter: 0 },
      768: { items: 2, gutter: 20 },
      992: { items: 3, gutter: 25 }
    }
  });

  document.getElementById("prevBtn").addEventListener("click", () => slider.goTo("prev"));
  document.getElementById("nextBtn").addEventListener("click", () => slider.goTo("next"));

  // Fade-in animation on scroll
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add("visible");
    });
  }, { threshold: 0.1 });

  document.querySelectorAll(".testimonial-card").forEach(card => observer.observe(card));
});
</script>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">



<!-- ================= Blogs Section ================= -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 id="highlight-title" class="fw-bold text-primary">Latest Blogs</h2>
      <p class="text-muted">Stay updated with our latest news, tips, and insights</p>
    </div>

    <div class="row g-4">
      @foreach($blogs->take(3) as $blog)
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 blog-card">
          <img src="{{ $blog->image ? asset('storage/'.$blog->image) : asset('images/blogs/default.jpg') }}" 
               class="card-img-top" alt="{{ $blog->title }}">
          <div class="card-body">
            <h5 class="fw-bold">{{ $blog->title }}</h5>
            <p class="text-muted small">{{ Str::limit($blog->excerpt, 100) }}</p>
            <a href="{{ route('blogs.show', $blog->slug) }}" class="btn btn-outline-primary btn-sm">Read More</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="text-center mt-4">
      <a href="{{ route('blogs.index') }}" class="btn btn-primary px-4">View All Blogs</a>
    </div>
  </div>
</section>

<style>
.blog-card img {
  height: 200px;
  object-fit: cover;
  border-radius: 6px 6px 0 0;
}
.blog-card h5 {
  font-size: 1.1rem;
}

/* Highlight Effect */
.highlight-glow {
  color: #0d6efd;
  text-shadow: 0 0 10px rgba(13,110,253,0.7), 0 0 20px rgba(13,110,253,0.5);
  transition: all 0.8s ease-in-out;
}

.muted-look {
  color: #01080be6 !important;
  text-shadow: none;
  transition: all 0.8s ease-in-out;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const title = document.getElementById("highlight-title");

  function animateTitle() {
    title.classList.add("highlight-glow");
    title.classList.remove("muted-look");

    setTimeout(() => {
      title.classList.remove("highlight-glow");
      title.classList.add("muted-look");
    }, 2000); // 2 sec later goes muted
  }

  // Run every 4 seconds
  animateTitle();
  setInterval(animateTitle, 4000);
});
</script>




<!-- ================= HIRING MODELS SECTION ================= -->
<section class="hiring-models py-2">
  <div class="container">
    <div class="text-center mb-2">
      <h2 class="section-title">Hiring Models We Offer</h2>
      <p class="section-subtitle">
        We offer different types of business models to cater diverse business requirements regardless of their nature or size.
      </p>
    </div>

    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="model-box">
          <h4>Dedicated Team</h4>
          <p>
            Our dedicated team model offers a flexible pay-as-you-go service, perfect for projects that demand
            focused attention or for those seeking ongoing software development services.
          </p>
          <ul>
            <li><span class="icon"><i class="fas fa-user-shield"></i></span> Super Control</li>
            <li><span class="icon"><i class="fas fa-lock"></i></span> Guaranteed Security</li>
            <li><span class="icon"><i class="fas fa-coins"></i></span> Estimated Budget</li>
            <li><span class="icon"><i class="fas fa-expand"></i></span> Immense Flexibility</li>
            <li><span class="icon"><i class="fas fa-users"></i></span> Scaling The Teams</li>
          </ul>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="model-box">
          <h4>Fixed Price</h4>
          <p>
            Fixed price model is perfect when you want to build a specific software product, tool,
            or solution with specific needs or features. This contract is for a fixed, predetermined amount.
          </p>
          <ul>
            <li><span class="icon"><i class="fas fa-bullseye"></i></span> Precise Price And Time</li>
            <li><span class="icon"><i class="fas fa-check-circle"></i></span> Accuracy</li>
            <li><span class="icon"><i class="fas fa-eye"></i></span> Transparent Operations</li>
            <li><span class="icon"><i class="fas fa-tasks"></i></span> Minimal Management</li>
            <li><span class="icon"><i class="fas fa-ban"></i></span> No Setup Fees</li>
          </ul>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="model-box">
          <h4>Hourly Model</h4>
          <p>
            If your company is in need of ongoing assistance for various projects, our hourly pricing model
            is well-suited for your needs. Enjoy the flexibility of a contract that allows you to pay as you go.
          </p>
          <ul>
            <li><span class="icon"><i class="fas fa-hand-holding-usd"></i></span> Budget-Friendly</li>
            <li><span class="icon"><i class="fas fa-certificate"></i></span> Assured Quality Development</li>
            <li><span class="icon"><i class="fas fa-eye-slash"></i></span> No Hidden Costs</li>
            <li><span class="icon"><i class="fas fa-calendar-alt"></i></span> Monthly Billing</li>
            <li><span class="icon"><i class="fas fa-chart-line"></i></span> Periodic Reporting</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
.hiring-models {
  background: #f8fbff;
}
.section-title {
  color: #193370;
  font-weight: 700;
}
.section-subtitle {
  color: #555;
  font-size: 15px;
  max-width: 650px;
  margin: 0 auto;
}
.model-box {
  background: #fff;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  height: 100%;
}
.model-box h4,
.model-box p,
.model-box ul li {
  transition: color 0.3s ease;
}
.model-box:hover,
.model-box:active {
  background: linear-gradient(135deg,#0f2027,#203a43,#2c5364); 
  color: #fff;
  transform: translateY(-6px);
}
.model-box:hover h4,
.model-box:hover p,
.model-box:hover ul li,
.model-box:active h4,
.model-box:active p,
.model-box:active ul li {
  color: #fff;
}
.model-box h4 {
  color: #193370;
  font-weight: 600;
  margin-bottom: 15px;
}
.model-box p {
  font-size: 14px;
  color: #555;
  margin-bottom: 15px;
}
.model-box ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.model-box ul li {
  font-size: 14px;
  color: #333;
  margin-bottom: 12px;
  display: flex;
  align-items: center;
}
.model-box ul li .icon {
  background: #eaf2ff; 
  color: #007bff;
  width: 30px;
  height: 30px;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-right: 10px;
  font-size: 14px;
  transition: all 0.3s ease;
}
.model-box:hover .icon,
.model-box:active .icon {
  box-shadow: 0 0 18px rgba(255,255,255,0.5);
}
</style>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">




<!-- ================= ools & Technologies Section ================= -->
<section class="py-3 bg-light">
  <div class="container text-center mb-4">
    <h2 class="fw-bold text-primary">Tools & Technologies We Use</h2>
    <p class="text-muted">We work with the latest tools to deliver professional and reliable IT solutions</p>
  </div>

  <div class="logo-slider">
    <div class="logo-track">
      <img src="{{ asset('images/tools/html5.png') }}" alt="HTML5">
      <img src="{{ asset('images/tools/css3.png') }}" alt="CSS3">
      <img src="{{ asset('images/tools/js.png') }}" alt="JavaScript">
      <img src="{{ asset('images/tools/laravel.png') }}" alt="Laravel">
      <img src="{{ asset('images/tools/react.png') }}" alt="React">
      <img src="{{ asset('images/tools/php.png') }}" alt="PHP">
      <img src="{{ asset('images/tools/mysql.png') }}" alt="MySQL">
      <img src="{{ asset('images/tools/wordpress.png') }}" alt="WordPress">
      <img src="{{ asset('images/tools/seo.png') }}" alt="SEO">
      <img src="{{ asset('images/tools/digital-marketing.png') }}" alt="Digital Marketing">
      <img src="{{ asset('images/tools/video-editing.png') }}" alt="Video Editing">
      <img src="{{ asset('images/tools/logo-design.png') }}" alt="Logo Design">
      <img src="{{ asset('images/tools/software-dev.png') }}" alt="Software Development">
      <img src="{{ asset('images/tools/ai.png') }}" alt="AI Development">
      <img src="{{ asset('images/tools/Python.png') }}" alt="Python">
      <img src="{{ asset('images/tools/Vue.png') }}" alt="Vue">

      <!-- Duplicate for infinite loop -->
      <img src="{{ asset('images/tools/html5.png') }}" alt="HTML5">
      <img src="{{ asset('images/tools/css3.png') }}" alt="CSS3">
      <img src="{{ asset('images/tools/js.png') }}" alt="JavaScript">
      <img src="{{ asset('images/tools/laravel.png') }}" alt="Laravel">
      <img src="{{ asset('images/tools/react.png') }}" alt="React">
      <img src="{{ asset('images/tools/php.png') }}" alt="PHP">
      <img src="{{ asset('images/tools/mysql.png') }}" alt="MySQL">
      <img src="{{ asset('images/tools/wordpress.png') }}" alt="WordPress">
      <img src="{{ asset('images/tools/seo.png') }}" alt="SEO">
      <img src="{{ asset('images/tools/digital-marketing.png') }}" alt="Digital Marketing">
      <img src="{{ asset('images/tools/video-editing.png') }}" alt="Video Editing">
      <img src="{{ asset('images/tools/logo-design.png') }}" alt="Logo Design">
      <img src="{{ asset('images/tools/software-dev.png') }}" alt="Software Development">
      <img src="{{ asset('images/tools/ai.png') }}" alt="AI Development">
      <img src="{{ asset('images/tools/Python.png') }}" alt="Python">
      <img src="{{ asset('images/tools/Vue.png') }}" alt="Vue">
    </div>
  </div>
</section>

<style>
.logo-slider {
  overflow: hidden;
  position: relative;
  white-space: nowrap;
  width: 100%;
  background: #ffffff;
  padding: 20px 0;
  border-top: 1px solid #eee;
  border-bottom: 1px solid #eee;
}

.logo-track {
  display: flex;
  width: calc(250px * 28);
  animation: scroll 40s linear infinite;
}
.logo-slider:hover .logo-track {
  animation-play-state: paused; 
}
.logo-track img {
  height: 70px;
  margin: 0 30px;
  filter: grayscale(0%);
  transition: transform 0.3s ease, filter 0.3s ease;
}
.logo-track img:hover {
  transform: scale(1.1);
  filter: brightness(1.2);
}
@keyframes scroll {
  0%   { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}
</style>


<!-- 🔹 Call to Action -->
<section class="cta-section text-white text-center">
    <div class="overlay"></div>
    <div class="container position-relative">
        <h2 class="fw-bold mb-3">Looking For A Partner To Turn Your Ideas Into Digital Reality</h2>
        <p class="mb-4">Ready to elevate your business with modern web, design & AI solutions? 
           Let's collaborate to turn your vision into reality.</p>
        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg rounded-pill shadow">Get In Touch</a>
    </div>
</section>
<style>
.cta-section {
    position: relative;
    padding: 60px 10px;
    background: url('{{ asset("images/home-buttom.jpg") }}') center/cover no-repeat;
    border-radius: 2px;
    overflow: hidden;
    margin: 10px auto;
}
.cta-section .overlay {
    position: absolute;
    inset: 0;
    background: rgba(25, 51, 112, 0.85);
    border-radius: 12px;
}
.cta-section h2 {
    font-size: 2rem;
    font-weight: 700;
    line-height: 1.4;
}
.cta-section p {
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto 20px;
    color: #f1f1f1;
}
.cta-section .btn {
    font-weight: 600;
    padding: 12px 30px;
    transition: all 0.3s ease;
}
.cta-section .btn:hover {
    background: #193370;
    color: #fff;
    border-color: #193370;
}
</style>


@endsection


