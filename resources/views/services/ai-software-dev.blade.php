{{-- resources/views/services/ai-software-dev.blade.php --}}
@extends('layouts.app')

@section('title', 'AI Software Development Services - Future Digital IT')
@section('meta_description', 'Future Digital IT provides AI software development services including chatbots, machine learning, NLP, computer vision, and automation solutions to accelerate your business growth.')
@section('meta_keywords', 'AI Software Development, Artificial Intelligence Solutions, Machine Learning, Predictive Analytics, NLP, Computer Vision, Business Process Automation, Chatbot Development, AI Consulting')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/ai-software-dev" />

<!-- Open Graph -->
<meta property="og:title" content="AI Software Development Services - Future Digital IT" />
<meta property="og:description" content="Leverage Artificial Intelligence for automation, chatbots, NLP, and predictive analytics. Build smarter business solutions with Future Digital IT." />
<meta property="og:image" content="{{ asset('images/services/ai.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/ai-software-dev" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="AI Software Development Services - Future Digital IT" />
<meta name="twitter:description" content="Custom AI solutions, chatbots, NLP, machine learning, and automation services to transform your business." />
<meta name="twitter:image" content="{{ asset('images/services/ai.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "AI Software Development",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT provides AI-driven solutions including chatbots, machine learning, NLP, computer vision, and automation.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/ai-software-dev",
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





<!-- Hero Section: AI Software Development -->
<section class="ai-hero py-5 text-white">
  <div class="container">
    <div class="row align-items-center gy-4">

      <!-- Left Content -->
      <div class="col-lg-6">
        <h1 class="display-4 fw-bold gradient-text">AI Software Development Services</h1>
        <p class="lead mt-3">
          Unlock the power of <span class="highlight">Artificial Intelligence</span> to transform  
          the way your business operates. From intelligent chatbots 🤖 to  
          predictive analytics 📊 — we craft AI solutions that  
          <b>automate, optimize & innovate</b>.
        </p>

        <ul class="list-unstyled mt-4">
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> AI-Powered Chatbots & Virtual Assistants</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Machine Learning & Predictive Analytics</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Natural Language Processing (NLP)</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Computer Vision & Image Recognition</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Business Process Automation with AI</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> AI-Powered Recommendation Engines</li>
        </ul>

        <div class="mt-4">
          <a href="{{ url('/contact') }}" class="btn btn-ai me-2">Start Your AI Project</a>
          <a href="#expertise" class="btn btn-outline-light btn-ai-alt">Explore Expertise</a>
        </div>
      </div>

      <!-- Right Image -->
      <div class="col-lg-6 text-center position-relative">
        <img src="{{ asset('images/services/ai.png') }}" 
             alt="AI Software Development" 
             class="img-fluid rounded shadow-lg animate-fade-up"
             style="max-height:380px;">

        <!-- Floating Particles Animation -->
        <div class="ai-particles"></div>
      </div>
    </div>
  </div>
</section>

<!-- 🎨 CSS -->
<style>
  /* Section Background */
  .ai-hero {
    background: linear-gradient(135deg, #0d0d2b, #193370, #0072ff);
    position: relative;
    overflow: hidden;
  }

  /* Futuristic Gradient Title */
  .gradient-text {
    background: linear-gradient(90deg, #00c6ff, #0072ff, #00ffcc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: gradient-flow 6s infinite linear;
    background-size: 300% 300%;
  }

  @keyframes gradient-flow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  /* Highlight text */
  .highlight {
    color: #00ffcc;
    font-weight: 600;
    text-shadow: 0 0 12px rgba(0, 255, 204, 0.6);
  }

  /* AI Buttons */
  .btn-ai {
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    color: #fff;
    border-radius: 50px;
    padding: 12px 30px;
    font-weight: 600;
    box-shadow: 0 6px 18px rgba(0,0,0,0.3);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  .btn-ai::after {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.5), transparent);
    transition: all 0.5s;
  }
  .btn-ai:hover::after {
    left: 100%;
  }
  .btn-ai:hover {
    transform: scale(1.08);
  }

  .btn-ai-alt {
    border-radius: 50px;
    padding: 12px 30px;
    font-weight: 600;
    transition: all 0.3s;
  }
  .btn-ai-alt:hover {
    background: rgba(255,255,255,0.2);
    transform: scale(1.05);
  }

  /* Floating Image Animation */
  .animate-fade-up {
    animation: fadeUp 1.5s ease-in-out;
  }
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* Floating particles */
  .ai-particles::before, .ai-particles::after {
    content: "";
    position: absolute;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(0,255,204,0.15), transparent 70%);
    animation: float-particles 12s infinite ease-in-out alternate;
  }
  .ai-particles::after {
    top: 60%; left: 70%;
    animation-duration: 16s;
  }
  .ai-particles::before {
    top: 20%; left: 20%;
  }

  @keyframes float-particles {
    from { transform: scale(1) translateY(0); }
    to { transform: scale(1.3) translateY(-20px); }
  }
</style>

<!-- ✨ JS Hover Scale -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const buttons = document.querySelectorAll(".btn-ai, .btn-ai-alt");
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




<!-- 🌟 Our AI Expertise -->
<section id="expertise" class="py-5 ai-expertise">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold section-title">Our AI Development Expertise</h2>
    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-robot display-5 text-primary mb-3 pulse-icon"></i>
          <h5 class="fw-bold">Chatbots & NLP</h5>
          <p class="text-muted small">
            AI-powered chatbots and natural language processing (NLP) that  
            transform customer support and automate interactions.
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-graph-up display-5 text-success mb-3 pulse-icon"></i>
          <h5 class="fw-bold">Machine Learning</h5>
          <p class="text-muted small">
            Predictive analytics, recommendation engines, and custom ML models  
            designed to leverage your data for smarter decisions.
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="expertise-card text-center shadow-sm border-0 p-4">
          <i class="bi bi-camera-video-fill display-5 text-danger mb-3 pulse-icon"></i>
          <h5 class="fw-bold">Computer Vision</h5>
          <p class="text-muted small">
            Advanced image recognition, object detection, and real-time video  
            analytics to power intelligent automation systems.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🎨 CSS -->
<style>
  /* Section Background */
  .ai-expertise {
    background: linear-gradient(135deg, #f8f9fc, #eef2ff);
    position: relative;
    overflow: hidden;
  }

  /* Title */
  .section-title {
    color: #193370;
    text-transform: uppercase;
    letter-spacing: 1px;
    position: relative;
    display: inline-block;
  }
  .section-title::after {
    content: "";
    display: block;
    width: 60px; height: 3px;
    background: linear-gradient(90deg, #00c6ff, #0072ff);
    margin: 8px auto 0;
    border-radius: 2px;
  }

  /* Cards */
  .expertise-card {
    background: #fff;
    border-radius: 15px;
    transition: all 0.4s ease;
    height: 100%;
  }
  .expertise-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 12px 30px rgba(0, 114, 255, 0.25);
  }

  /* Icons */
  .pulse-icon {
    animation: pulse 2s infinite;
  }
  @keyframes pulse {
    0% { transform: scale(1); opacity: 0.9; }
    50% { transform: scale(1.15); opacity: 1; }
    100% { transform: scale(1); opacity: 0.9; }
  }

  /* Card text */
  .expertise-card h5 {
    margin-bottom: 12px;
    font-weight: 600;
    color: #193370;
  }
  .expertise-card p {
    color: #555;
    font-size: 0.95rem;
    line-height: 1.5;
  }
</style>

<!-- ⚡ JS (optional smooth hover glow) -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".expertise-card");
    cards.forEach(card => {
      card.addEventListener("mouseenter", () => {
        card.style.boxShadow = "0 15px 35px rgba(0,114,255,0.35)";
      });
      card.addEventListener("mouseleave", () => {
        card.style.boxShadow = "0 8px 20px rgba(0,0,0,0.15)";
      });
    });
  });
</script>


<!-- 🚀 AI Development Process -->
<section class="py-5 ai-process">
  <div class="container">
    <h2 class="mb-5 fw-bold text-center text-light">Our AI Development Process</h2>
    <div class="row gy-4 text-center">

      <!-- Step 1 -->
      <div class="col-md-3">
        <div class="process-card">
          <div class="step-num">1</div>
          <h6>Research</h6>
          <p>Identify business challenges and AI opportunities through data analysis.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3">
        <div class="process-card">
          <div class="step-num">2</div>
          <h6>Modeling</h6>
          <p>Build and train ML/AI models with the right datasets and algorithms.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3">
        <div class="process-card">
          <div class="step-num">3</div>
          <h6>Integration</h6>
          <p>Deploy AI into existing apps, workflows, and business systems.</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3">
        <div class="process-card">
          <div class="step-num">4</div>
          <h6>Optimization</h6>
          <p>Monitor, refine, and scale AI systems for continuous improvement.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🎨 CSS -->
<style>
  .ai-process {
    background: linear-gradient(135deg, #0d1b2a, #193370, #1e3c72);
    color: #fff;
    position: relative;
    overflow: hidden;
  }

  .ai-process h2 {
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  .process-card {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 15px;
    padding: 25px;
    transition: all 0.4s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
  }
  .process-card:hover {
    transform: translateY(-12px) scale(1.05);
    box-shadow: 0 15px 40px rgba(0, 200, 255, 0.4);
  }

  .step-num {
    width: 60px; height: 60px;
    border-radius: 50%;
    margin: 0 auto 15px;
    display: flex; align-items: center; justify-content: center;
    font-weight: bold;
    font-size: 1.3rem;
    color: #fff;
    background: linear-gradient(135deg,#00c6ff,#0072ff);
    box-shadow: 0 0 15px rgba(0,200,255,0.6);
    animation: glowPulse 3s infinite;
  }

  @keyframes glowPulse {
    0%, 100% { box-shadow: 0 0 15px rgba(0,200,255,0.7); }
    50% { box-shadow: 0 0 30px rgba(0,200,255,1); }
  }

  .process-card h6 {
    font-weight: 600;
    margin-bottom: 8px;
    color: #00d9ff;
  }

  .process-card p {
    font-size: 0.9rem;
    color: #ddd;
    line-height: 1.5;
  }
</style>

<!-- ⚡ JS Animation -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".process-card");
    cards.forEach((card, index) => {
      card.style.opacity = "0";
      card.style.transform = "translateY(40px)";
      setTimeout(() => {
        card.style.transition = "all 0.8s ease";
        card.style.opacity = "1";
        card.style.transform = "translateY(0)";
      }, index * 300); // step by step animation
    });
  });
</script>


<!-- 🤖 AI Call To Action -->
<section class="ai-cta py-5 text-center text-white">
  <div class="container">
    <h3 class="fw-bold mb-3">Ready to innovate with <span class="highlight">AI?</span></h3>
    <p class="mb-4 lead">Leverage our AI development expertise to build intelligent solutions that drive business growth.</p>
    <a href="{{ url('/contact') }}" class="btn-ai">Request a Free AI Consultation</a>
  </div>
</section>

<!-- 🎨 CSS -->
<style>
  .ai-cta {
    background: linear-gradient(135deg, #0d1b2a, #193370, #1e3c72);
    position: relative;
    overflow: hidden;
  }
  .ai-cta::before {
    content: "";
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: radial-gradient(circle, rgba(0,255,255,0.1), transparent 70%);
    animation: move-bg 12s linear infinite;
  }
  @keyframes move-bg {
    0% { transform: translate(0,0) rotate(0deg); }
    50% { transform: translate(20%,20%) rotate(180deg); }
    100% { transform: translate(0,0) rotate(360deg); }
  }

  .ai-cta h3 {
    font-size: 2.2rem;
    color: #fff;
    text-shadow: 0 0 12px rgba(0,255,255,0.6);
  }
  .ai-cta .highlight {
    color: #00eaff;
    text-shadow: 0 0 20px rgba(0,234,255,0.8);
  }
  .ai-cta p {
    color: #ddd;
    font-size: 1.1rem;
  }

  .btn-ai {
    background: #00c6ff;
    color: #fff;
    padding: 14px 36px;
    border-radius: 50px;
    font-weight: 600;
    border: none;
    box-shadow: 0 6px 20px rgba(0,200,255,0.5);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
    display: inline-block;
  }
  .btn-ai::after {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.5), transparent);
    transition: all 0.6s;
  }
  .btn-ai:hover::after {
    left: 100%;
  }
  .btn-ai:hover {
    transform: scale(1.07);
    box-shadow: 0 10px 30px rgba(0,200,255,0.7);
  }
</style>

<!-- ⚡ JS -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const btn = document.querySelector(".btn-ai");
    btn.addEventListener("click", (e) => {
      let ripple = document.createElement("span");
      ripple.classList.add("ripple");
      ripple.style.left = e.clientX - btn.offsetLeft + "px";
      ripple.style.top = e.clientY - btn.offsetTop + "px";
      btn.appendChild(ripple);
      setTimeout(() => ripple.remove(), 600);
    });
  });
</script>

<style>
  .btn-ai .ripple {
    position: absolute;
    width: 120px;
    height: 120px;
    background: rgba(255,255,255,0.5);
    border-radius: 50%;
    transform: scale(0);
    animation: rippleAnim 0.6s linear;
    pointer-events: none;
  }
  @keyframes rippleAnim {
    to {
      transform: scale(4);
      opacity: 0;
    }
  }
</style>

@endsection

