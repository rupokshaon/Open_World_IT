{{-- resources/views/services/video-edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Video Editing Services - Future Digital IT')
@section('meta_description', 'Future Digital IT provides professional video editing services including corporate videos, social media reels, YouTube editing, motion graphics, and event highlight films to make your content engaging and impactful.')
@section('meta_keywords', 'Video Editing Services, Professional Video Editing, Corporate Video Editing, Social Media Reels, YouTube Editing, Motion Graphics, Event Video Editing, Future Digital IT')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/video-edit" />

<!-- Open Graph -->
<meta property="og:title" content="Video Editing Services - Future Digital IT" />
<meta property="og:description" content="Get professional video editing services with Future Digital IT — corporate promos, YouTube content, social media reels, and motion graphics." />
<meta property="og:image" content="{{ asset('images/services/video.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/video-edit" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Video Editing Services - Future Digital IT" />
<meta name="twitter:description" content="Future Digital IT offers expert video editing services — from corporate videos to social media reels & YouTube editing." />
<meta name="twitter:image" content="{{ asset('images/services/video.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Video Editing Services",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT delivers professional video editing services — corporate promos, social media reels, YouTube editing, motion graphics, and event highlight films.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/video-edit",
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




<!--  Video Editing Hero Section -->
<section class="video-hero py-5 text-white">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold animate-title">Video Editing Services</h1>
        <p class="lead text-light animate-text">
          Professional video editing that brings your stories to life.  
          From corporate films to viral social media reels — we craft visuals that <b>engage, inspire, and convert.</b>
        </p>

        <ul class="list-unstyled animate-list">
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Promotional & Corporate Films with cinematic touch</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Social Media Reels, TikTok & Instagram Shorts</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Advanced Motion Graphics & Animations</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Professional YouTube Video Editing (Intros, Outros, Effects)</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Wedding, Event & Highlight Films with storytelling</li>
          <li><i class="bi bi-check-circle-fill text-success me-2"></i> Color Grading & Sound Mixing for cinematic quality</li>
        </ul>

        <div class="mt-4">
          <a href="{{ url('/contact') }}" class="btn btn-cta-primary me-2">Start Your Project</a>
          <a href="#services" class="btn btn-cta-outline">See Our Work</a>
        </div>
      </div>

      <div class="col-lg-6 text-center animate-img">
        <img src="{{ asset('images/services/video.png') }}" 
             alt="Video Editing" 
             class="img-fluid rounded shadow-lg glow-img" 
             style="max-height:380px;">
      </div>
    </div>
  </div>
</section>

<style>
  .video-hero {
    background: linear-gradient(135deg, #0d0d0d, #1a1a2e);
    position: relative;
    overflow: hidden;
  }
  .video-hero::before {
    content: "";
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.08), transparent 70%);
    animation: float-bg 12s linear infinite;
  }
  @keyframes float-bg {
    0% { transform: translate(0,0) rotate(0deg); }
    50% { transform: translate(20%,20%) rotate(180deg); }
    100% { transform: translate(0,0) rotate(360deg); }
  }

  .animate-title { animation: fadeInUp 1s ease forwards; }
  .animate-text { animation: fadeInUp 1.4s ease forwards; }
  .animate-list { animation: fadeInUp 1.8s ease forwards; }
  .animate-img { animation: fadeInRight 1.5s ease forwards; }
  @keyframes fadeInUp {
    from { opacity:0; transform:translateY(30px); }
    to { opacity:1; transform:translateY(0); }
  }
  @keyframes fadeInRight {
    from { opacity:0; transform:translateX(50px); }
    to { opacity:1; transform:translateX(0); }
  }
  .glow-img {
    border: 2px solid rgba(255,255,255,0.2);
    box-shadow: 0 0 25px rgba(0,198,255,0.4);
    transition: all 0.4s ease;
  }
  .glow-img:hover {
    transform: scale(1.05);
    box-shadow: 0 0 35px rgba(0,198,255,0.7);
  }
  .btn-cta-primary {
    background: linear-gradient(135deg,#00c6ff,#0072ff);
    color: #fff;
    padding: 12px 28px;
    border-radius: 50px;
    font-weight: 600;
    border: none;
    box-shadow: 0 6px 18px rgba(0,198,255,0.4);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
  }
  .btn-cta-primary:hover {
    transform: scale(1.08);
    background: linear-gradient(135deg,#0072ff,#00c6ff);
    box-shadow: 0 0 22px rgba(0,198,255,0.7);
  }

  .btn-cta-outline {
    background: transparent;
    color: #fff;
    padding: 12px 28px;
    border-radius: 50px;
    border: 2px solid #fff;
    font-weight: 600;
    transition: all 0.4s ease;
  }
  .btn-cta-outline:hover {
    background: #fff;
    color: #0d0d0d;
    transform: scale(1.05);
  }
</style>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const btns = document.querySelectorAll(".btn-cta-primary, .btn-cta-outline");
    btns.forEach(btn => {
      btn.addEventListener("mouseenter", () => btn.style.transform = "scale(1.1)");
      btn.addEventListener("mouseleave", () => btn.style.transform = "scale(1)");
    });
  });
</script>




<!--  Our Video Editing Expertise -->
<section id="services" class="video-services py-5">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold section-title">
      Our Video Editing Expertise
      <span class="underline"></span>
    </h2>
    <div class="row g-4">

      <!-- Service 1 -->
      <div class="col-md-4">
        <div class="card service-card text-center p-4">
          <i class="bi bi-camera-reels-fill display-5 text-primary mb-3 pulse-icon"></i>
          <h5 class="card-title">Corporate & Promo</h5>
          <p class="card-text">Engaging promotional and corporate videos designed to showcase your business professionally.</p>
        </div>
      </div>

      <!-- Service 2 -->
      <div class="col-md-4">
        <div class="card service-card text-center p-4">
          <i class="bi bi-instagram display-5 text-danger mb-3 pulse-icon"></i>
          <h5 class="card-title">Social Media Reels</h5>
          <p class="card-text">Eye-catching reels and shorts tailored for Instagram, Facebook, and TikTok to maximize reach.</p>
        </div>
      </div>

      <!-- Service 3 -->
      <div class="col-md-4">
        <div class="card service-card text-center p-4">
          <i class="bi bi-play-btn-fill display-5 text-success mb-3 pulse-icon"></i>
          <h5 class="card-title">YouTube Videos</h5>
          <p class="card-text">Professional YouTube video editing with intros, transitions, and engaging storytelling style.</p>
        </div>
      </div>

      <!-- Service 4 -->
      <div class="col-md-4">
        <div class="card service-card text-center p-4">
          <i class="bi bi-magic display-5 text-warning mb-3 pulse-icon"></i>
          <h5 class="card-title">Motion Graphics</h5>
          <p class="card-text">Dynamic animations, lower thirds, intros, and logo reveals that bring your videos to life.</p>
        </div>
      </div>

      <!-- Service 5 -->
      <div class="col-md-4">
        <div class="card service-card text-center p-4">
          <i class="bi bi-heart-fill display-5 text-pink mb-3 pulse-icon"></i>
          <h5 class="card-title">Wedding Highlights</h5>
          <p class="card-text">Cinematic wedding highlight films that capture the emotions and magic of your big day.</p>
        </div>
      </div>

      <!-- Service 6 -->
      <div class="col-md-4">
        <div class="card service-card text-center p-4">
          <i class="bi bi-film display-5 text-info mb-3 pulse-icon"></i>
          <h5 class="card-title">Event Coverage</h5>
          <p class="card-text">From conferences to concerts, we edit event footage into polished, engaging highlight reels.</p>
        </div>
      </div>

      <!-- Service 7 -->
      <div class="col-md-4">
        <div class="card service-card text-center p-4">
          <i class="bi bi-brightness-high-fill display-5 text-warning mb-3 pulse-icon"></i>
          <h5 class="card-title">Color Grading</h5>
          <p class="card-text">Advanced cinematic color grading and corrections for professional, eye-catching visuals.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<style>
  .video-services {
    background: linear-gradient(135deg, #0d0d0d, #1a1a2e);
  }
  .section-title {
    position: relative;
    color: #fff;
    display: inline-block;
  }
  .section-title .underline {
    display: block;
    height: 4px;
    width: 0;
    margin: 8px auto 0;
    background: linear-gradient(90deg, #ff007f, #00c6ff, #00ffcc);
    border-radius: 4px;
    animation: underlineGrow 2s ease forwards;
  }
  @keyframes underlineGrow {
    from { width: 0; }
    to { width: 120px; }
  }
  .service-card {
    background: #1e1e2f;
    border: 2px solid transparent;
    border-radius: 12px;
    color: #fff;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
    height: 100%;
  }
  .service-card:hover {
    transform: translateY(-10px) scale(1.03);
    border: 2px solid #00c6ff;
    box-shadow: 0 0 25px rgba(0,198,255,0.5);
  }
  .service-card h5 {
    font-weight: 600;
    margin-top: 10px;
  }
  .service-card .card-text {
    font-size: 0.95rem;
    color: rgba(255,255,255,0.85);
    line-height: 1.5;
  }
  .pulse-icon {
    animation: pulse 2s infinite;
  }
  @keyframes pulse {
    0% { transform: scale(1); opacity: 0.9; }
    50% { transform: scale(1.2); opacity: 1; }
    100% { transform: scale(1); opacity: 0.9; }
  }
</style>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".service-card");
    const revealOnScroll = () => {
      cards.forEach((card, i) => {
        const rect = card.getBoundingClientRect();
        if (rect.top < window.innerHeight - 100) {
          setTimeout(() => {
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
          }, i * 200);
        }
      });
    };
    cards.forEach(card => {
      card.style.opacity = "0";
      card.style.transform = "translateY(40px)";
      card.style.transition = "all 0.6s ease";
    });
    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
  });
</script>





<!-- 🎬 Our Video Editing Process -->
<section class="video-process py-5">
  <div class="container">
    <h2 class="mb-5 fw-bold text-center section-title">
      Our Video Editing Process
      <span class="underline"></span>
    </h2>
    <div class="row gy-4">
      
      <!-- Step 1 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4">
          <div class="step-number">1</div>
          <h6 class="fw-bold">Concept</h6>
          <p class="small">Understand client needs and plan the video style & flow.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4">
          <div class="step-number">2</div>
          <h6 class="fw-bold">Editing</h6>
          <p class="small">Cutting, trimming, color grading, audio mixing & adding transitions.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4">
          <div class="step-number">3</div>
          <h6 class="fw-bold">Effects</h6>
          <p class="small">Adding motion graphics, animations, and branding elements.</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 text-center">
        <div class="process-card p-4">
          <div class="step-number">4</div>
          <h6 class="fw-bold">Delivery</h6>
          <p class="small">Export in multiple formats optimized for web, social media, or broadcast.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🌟 CSS -->
<style>
  .video-process {
    background: linear-gradient(135deg, #0d0d0d, #1a1a2e);
    color: #fff;
  }
  .section-title {
    position: relative;
    display: inline-block;
    color: #fff;
  }
  .section-title .underline {
    display: block;
    height: 4px;
    width: 0;
    margin: 8px auto 0;
    background: linear-gradient(90deg, #ff007f, #00c6ff, #00ffcc);
    border-radius: 4px;
    animation: underlineGrow 2s ease forwards;
  }
  @keyframes underlineGrow {
    from { width: 0; }
    to { width: 150px; }
  }
  .process-card {
    background: #1e1e2f;
    border-radius: 12px;
    border: 2px solid transparent;
    transition: all 0.4s ease;
    box-shadow: 0 6px 18px rgba(0,0,0,0.4);
    opacity: 0;
    transform: translateY(40px);
  }
  .process-card:hover {
    transform: translateY(-10px) scale(1.05);
    border-color: #00c6ff;
    box-shadow: 0 0 25px rgba(0,198,255,0.6);
  }
  .step-number {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #ff007f, #00c6ff);
    color: #fff;
    font-weight: bold;
    font-size: 1.5rem;
    line-height: 60px;
    border-radius: 50%;
    margin: 0 auto 15px;
    box-shadow: 0 0 15px rgba(0,198,255,0.5);
  }
  .process-card h6 {
    margin-bottom: 10px;
    color: #fff;
  }
  .process-card p {
    color: rgba(255,255,255,0.85);
  }
</style>

<!-- 🌟 JS Scroll Animation -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".process-card");
    const revealOnScroll = () => {
      cards.forEach((card, i) => {
        const rect = card.getBoundingClientRect();
        if (rect.top < window.innerHeight - 100) {
          setTimeout(() => {
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
          }, i * 250);
        }
      });
    };
    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
  });
</script>


<!-- 🎬 Call To Action -->
<section class="cta-video py-5 text-center text-white">
  <div class="container">
    <h3 class="fw-bold mb-3">Need professional video editing?</h3>
    <p class="mb-4 lead">
      From raw footage to a polished final cut — our editors deliver videos that inspire, engage, and convert.
    </p>
    <a href="{{ url('/contact') }}" class="btn btn-cta">Request a Free Quote</a>
  </div>
</section>

<!-- 🌟 CSS -->
<style>
  .cta-video {
    background: linear-gradient(135deg, #0f0f0f, #1e1e2f, #2c3e50);
    position: relative;
    overflow: hidden;
  }
  .cta-video::before {
    content: "";
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1), transparent 70%);
    animation: bgFloat 15s linear infinite;
  }
  @keyframes bgFloat {
    0% { transform: translate(0,0) rotate(0deg); }
    50% { transform: translate(15%,15%) rotate(180deg); }
    100% { transform: translate(0,0) rotate(360deg); }
  }

  .cta-video h3 {
    font-size: 2rem;
    color: #fff;
    text-shadow: 0 0 12px rgba(0,198,255,0.6);
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.8s ease;
  }
  .cta-video p {
    color: #dcdcdc;
    opacity: 0;
    transform: translateY(20px);
    transition: all 1s ease;
  }

  .btn-cta {
    background: linear-gradient(135deg, #ff007f, #00c6ff);
    color: #fff;
    padding: 14px 34px;
    border-radius: 50px;
    font-weight: 600;
    border: none;
    box-shadow: 0 8px 20px rgba(0,0,0,0.4);
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
    z-index: 1;
  }
  .btn-cta::after {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.5), transparent);
    transition: all 0.5s;
  }
  .btn-cta:hover::after {
    left: 100%;
  }
</style>

<!-- 🌟 JS Scroll Animation -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector(".cta-video");
    const heading = section.querySelector("h3");
    const para = section.querySelector("p");

    const revealOnScroll = () => {
      const rect = section.getBoundingClientRect();
      if (rect.top < window.innerHeight - 100) {
        heading.style.opacity = "1";
        heading.style.transform = "translateY(0)";
        para.style.opacity = "1";
        para.style.transform = "translateY(0)";
      }
    };
    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
  });
</script>

@endsection


