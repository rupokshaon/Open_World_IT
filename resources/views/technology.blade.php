@extends('layouts.app')

@section('title', 'Technology - Future Digital IT | Latest Tools & Innovations')

@push('head')
<meta name="description" content="Explore the latest technology stack used by Future Digital IT including Laravel, React, AI, SEO tools, and cloud infrastructure to deliver innovative digital solutions." />
<meta name="keywords" content="Technology, Future Digital IT, Laravel, React, AI Development, Cloud, SEO Tools, Web Development Stack, Digital Innovation" />
<link rel="canonical" href="https://futuredigitalit.com/technology" />
@endpush
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Technology - Future Digital IT",
  "description": "Explore the latest technology stack used by Future Digital IT including Laravel, React, AI, SEO tools, and cloud infrastructure.",
  "url": "https://futuredigitalit.com/technology"
}
</script>
@section('content')


<!-- 🔹 Hero Section -->
<section class="hero d-flex align-items-center text-white" 
         style="position: relative; min-height: 50vh; overflow: hidden; margin-top:0;">
    <!-- Background Image -->
    <div class="bg-overlay" 
         style="background: url('{{ asset('images/technology-bg.jpg') }}') center/cover no-repeat; 
                position: absolute; inset: 0; z-index: -1;">
    </div>
    <div class="container text-center position-relative">
        <h1 class="display-4 fw-bold">Our Technology Stack</h1>
        <p class="lead">We use modern tools & frameworks to deliver robust and innovative digital solutions</p>
    </div>
</section>

<!-- 🔹 Intro Section -->
<section class="py-5 position-relative bg-light overflow-hidden">
  <div class="container text-center">
    <!-- Title -->
    <h2 class="fw-bold mb-3 section-title">
      Future Digital IT <span class="highlight">– Powered by Innovation</span>
    </h2>

    <!-- Divider -->
    <div class="divider mx-auto mb-4"></div>

    <!-- Description -->
    <p class="lead text-muted mx-auto" style="max-width: 850px;">
      At <b>Future Digital IT</b>, we harness <span class="text-primary">cutting-edge technologies</span> 
      to craft <b>scalable</b>, <b>efficient</b>, and <b>secure</b> solutions. 
      From <span class="text-dark">IT Consulting</span> and 
      <span class="text-dark">Full-Stack Development</span> to 
      <span class="text-dark">AI-powered Software</span>, 
      our expert team blends <span class="fw-bold">innovation</span> with technology 
      to bring your <span class="text-primary">vision to life</span>.
    </p>
  </div>
</section>

<style>
.section-title {
  font-size: 2rem;
  position: relative;
  display: inline-block;
}
.section-title .highlight {
  background: linear-gradient(90deg,#0072ff,#00c6ff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}
.divider {
  width: 80px;
  height: 4px;
  background: linear-gradient(90deg,#0072ff,#00c6ff);
  border-radius: 2px;
}
p.lead {
  font-size: 1.05rem;
  line-height: 1.8;
}
</style>

<!-- 🔹 Technology Section -->
<section class="py-5 bg-dark text-white">
  <div class="container">
    <div class="row align-items-center g-5">
      
      <!-- Left Content -->
      <div class="col-lg-7">
        <h2 class="fw-bold mb-4">
          From Vision To Reality: <span class="text-info">Our Technology Stack</span> Powers Your Growth
        </h2>
        <p class="mb-3">
          At <b>Future Digital IT</b>, technology is the backbone of our solutions. 
          We leverage cutting-edge frameworks and tools to craft scalable, secure, and high-performing applications 
          that bring your vision to life.
        </p>
        <p class="mb-4">
          By blending <b>technical expertise</b> with <b>business insights</b>, we deliver 
          solutions that are future-ready and value-driven. Each project is carefully designed to align with 
          your goals and ensure long-term digital success.
        </p>

        <!-- Features -->
        <div class="row g-3">
          <div class="col-md-6">
            <p>➡️ Custom Software Development</p>
            <p>➡️ Full-Stack Web Solutions</p>
            <p>➡️ AI & Data-Driven Innovations</p>
          </div>
          <div class="col-md-6">
            <p>➡️ SEO</p>
            <p>➡️ Digital Marketing</p>
            <p>➡️ Designe & Advertising</p>
          </div>
        </div>
      </div>

      <!-- Right Image -->
      <div class="col-lg-5 text-center">
        <img src="{{ asset('images/technologymiddle.png') }}" 
             alt="Future Digital IT Technology" 
             class="img-fluid rounded shadow-lg">
      </div>

    </div>
  </div>
</section>

<style>
.bg-dark {
  background: #0b0c10 !important;
}
h2 span {
  background: linear-gradient(90deg,#00c6ff,#0072ff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}
</style>


<!-- 🔹 Tools & Technologies Section -->
<section class="py-4 bg-light">
  <div class="container text-center mb-4">
    <h2 class="fw-bold text-primary">Tools & Technologies We Use</h2>
    <p class="text-muted">We work with the latest tools to deliver professional and reliable IT solutions</p>
  </div>

  <!-- Logo Slider -->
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

      <!-- Duplicate for infinite scroll -->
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
    </div>
  </div>
</section>


<!-- 🔹 Architectures Section -->
<section class="py-5 bg-black text-white position-relative overflow-hidden">
  <div class="container text-center">
    <h2 class="fw-bold mb-3">Architectures: Building A Strong Foundation</h2>
    <p>
      At <b>Future Digital IT</b>, we design scalable and modern architectures tailored to your needs.
      From <b>Microservices</b> to <b>Event-Driven Systems</b>, our expertise ensures performance,
      flexibility, and long-term digital success.
    </p>

    <!-- 🔹 Row 1 -->
    <div class="scroll-wrapper mb-4">
      <div class="scroll-content scroll-left d-flex">
        <div class="scroll-item"><i class="fas fa-project-diagram text-info"></i> MVC</div>
        <div class="scroll-item"><i class="fas fa-network-wired text-warning"></i> Microservices</div>
        <div class="scroll-item"><i class="fas fa-cube text-primary"></i> Monolithic</div>
        <div class="scroll-item"><i class="fas fa-server text-danger"></i> Serverless</div>
        <div class="scroll-item"><i class="fas fa-random text-success"></i> Event-Driven</div>
        <div class="scroll-item"><i class="fas fa-share-alt text-info"></i> SOA</div>
        <div class="scroll-item"><i class="fas fa-sitemap text-warning"></i> Domain Driven</div>
        <div class="scroll-item"><i class="fas fa-database text-primary"></i> Data Driven</div>
        <div class="scroll-item"><i class="fas fa-layer-group text-light"></i> N-Tier</div>
        <div class="scroll-item"><i class="fas fa-cogs text-success"></i> CQRS</div>
        <!-- Duplicate for infinite loop -->
        <div class="scroll-item"><i class="fas fa-project-diagram text-info"></i> MVC</div>
        <div class="scroll-item"><i class="fas fa-network-wired text-warning"></i> Microservices</div>
      </div>
    </div>

    <!-- 🔹 Row 2 -->
    <div class="scroll-wrapper">
      <div class="scroll-content scroll-right d-flex">
        <div class="scroll-item"><i class="fas fa-brain text-pink"></i> AI Models</div>
        <div class="scroll-item"><i class="fas fa-cloud text-info"></i> Cloud-Native</div>
        <div class="scroll-item"><i class="fas fa-cogs text-warning"></i> Agile</div>
        <div class="scroll-item"><i class="fas fa-database text-success"></i> Big Data</div>
        <div class="scroll-item"><i class="fas fa-robot text-primary"></i> Automation</div>
        <div class="scroll-item"><i class="fas fa-code-branch text-danger"></i> GitOps</div>
        <div class="scroll-item"><i class="fas fa-cubes text-info"></i> Blockchain</div>
        <div class="scroll-item"><i class="fas fa-vr-cardboard text-light"></i> AR/VR</div>
        <div class="scroll-item"><i class="fas fa-shield-alt text-success"></i> Cyber Security</div>
        <!-- Duplicate for infinite loop -->
        <div class="scroll-item"><i class="fas fa-brain text-pink"></i> AI Models</div>
        <div class="scroll-item"><i class="fas fa-cloud text-info"></i> Cloud-Native</div>
      </div>
    </div>
  </div>
</section>

<style>
.scroll-wrapper {
  overflow: hidden;
  position: relative;
  width: 100%;
}
.scroll-content {
  display: flex;
  gap: 25px;
  white-space: nowrap;
}
.scroll-item {
  flex: 0 0 auto;
  padding: 12px 28px;
  background: rgba(214, 196, 196, 0);
  border-radius: 40px;
  font-weight: 600;
  color: #fff;
  box-shadow: 0 4px 10px rgba(0,0,0,0.3);
  transition: transform 0.3s ease;
}
.scroll-item:hover {
  transform: scale(1.1);
  background: rgba(0, 114, 255, 0.25);
}
.scroll-left {
  animation: scrollLeft 25s linear infinite;
}
.scroll-right {
  animation: scrollRight 30s linear infinite;
}
@keyframes scrollLeft {
  from { transform: translateX(0); }
  to { transform: translateX(-50%); }
}
@keyframes scrollRight {
  from { transform: translateX(-50%); }
  to { transform: translateX(0); }
}
</style>



<!-- 🔹 Call to Action -->
<section class="py-5 text-center text-white" 
         style="background: url('{{ asset('images/techonology-buttom-bg.jpg') }}') center/cover no-repeat; position: relative;">
    <div class="overlay" style="background: rgba(0, 0, 0, 0.6); position: absolute; inset: 0;"></div>
    <div class="container position-relative">
        <h2 class="fw-bold">Let’s Build Something Amazing Together</h2>
        <p class="mb-4">Ready to take your business to the next level with modern technologies?</p>
        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg rounded-pill shadow">Get In Touch</a>
    </div>
</section>

@endsection

<!-- 🔹 CSS -->
<style>
.hero h1, .hero p {
  text-shadow: 0 2px 6px rgba(0,0,0,0.6);
}

.logo-slider {
  overflow: hidden;
  position: relative;
  white-space: nowrap;
  width: 100%;
  background: #fff;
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


html, body {
    overflow-x: hidden;
    width: 100%;
    margin: 0;
    padding: 0;
}

@media (max-width: 768px) {
    .hero {
        min-height: 40vh !important;
        padding: 60px 0;
        margin-top: 0 !important;
    }
    .hero h1 {
        font-size: 1.8rem !important;
    }
    .hero p {
        font-size: 0.9rem !important;
    }
    .section-title {
        font-size: 1.5rem !important;
    }
    .py-5 {
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
    }

    .logo-track img {
        height: 45px;
        margin: 0 15px;
    }
    .scroll-item {
        padding: 8px 18px !important;
        font-size: 0.85rem;
    }
    .container {
        padding-left: 20px;
        padding-right: 20px;
        overflow-x: hidden;
    }
    .img-fluid {
        max-width: 90% !important;
        margin-bottom: 20px;
    }
    .col-md-6 p {
        text-align: left;
        font-size: 0.9rem;
        margin-bottom: 8px;
    }
}
.logo-track {
    display: flex;
    align-items: center;
}
</style>
