@extends('layouts.app')

@section('title', 'About Us - Future Digital IT | Who We Are & What We Do')

@push('head')
<!-- Meta Description -->
<meta name="description" content="Learn more about Future Digital IT — a team of experts in Full-Stack Development, SEO, Digital Marketing, AI, and Software Solutions. Discover our mission, values, and why businesses trust us." />

<!-- Meta Keywords -->
<meta name="keywords" content="About Future Digital IT, Who We Are, Web Development Company, SEO Experts, AI Solutions, Digital Marketing Agency, Software Development, Our Mission" />

<!-- Canonical URL -->
<link rel="canonical" href="https://futuredigitalit.com/about" />

<!-- Open Graph (Facebook/LinkedIn) -->
<meta property="og:title" content="About Us - Future Digital IT" />
<meta property="og:description" content="We are Future Digital IT — delivering Full-Stack Development, SEO, Digital Marketing, and AI-powered solutions for global businesses." />
<meta property="og:image" content="{{ asset('images/logo.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/about" />
<meta property="og:type" content="website" />

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="About Us - Future Digital IT" />
<meta name="twitter:description" content="Discover Future Digital IT’s journey, mission, and expertise in Web Development, SEO, AI & Digital Marketing." />
<meta name="twitter:image" content="{{ asset('images/logo.png') }}" />

<!-- JSON-LD Schema (About Page) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "AboutPage",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://futuredigitalit.com/about"
  },
  "headline": "About Us - Future Digital IT",
  "description": "Future Digital IT specializes in Full-Stack Development, SEO, AI, and Digital Marketing. Learn more about our mission, vision, and expert team.",
  "url": "https://futuredigitalit.com/about",
  "publisher": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "logo": {
      "@type": "ImageObject",
      "url": "https://futuredigitalit.com/images/logo.png"
    }
  }
}
</script>
@endpush


@section('main-class', 'p-0 m-0')

@section('content')



<!-- 🔹 Hero Banner -->
<section class="hero-banner d-flex align-items-center text-white">
  <div class="hero-overlay"></div>
  
  <div class="hero-blob blob-1"></div>
  <div class="hero-blob blob-2"></div>

  <div class="container position-relative" style="z-index: 3;">
    <div class="hero-glass-card mx-auto">
      <h1 class="display-3 fw-bold mb-3">
        We Are <br>
        <span class="brand-gradient">Future Digital IT Innovations</span>
      </h1>
      <div class="hero-divider mx-auto mb-4"></div>
      <p class="lead mb-0 text-light opacity-90">
        Empowering businesses with modern web solutions & digital creativity
      </p>
    </div>
  </div>
</section>

<style>
.hero-banner {
  min-height: 85vh;
  background: url('{{ asset('images/hero-about.jpg') }}') center center/cover no-repeat;
  position: relative;
  overflow: hidden;
  background-attachment: fixed;
}

.hero-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(10, 20, 60, 0.7) 0%, rgba(0, 0, 0, 0.5) 100%);
  z-index: 1;
}

.hero-glass-card {
  max-width: 900px;
  background: rgba(255, 255, 255, 0.03);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 30px;
  padding: 4rem 2rem;
  box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
  text-align: center;
  animation: fadeInDown 1s ease-out;
}

.brand-gradient {
  background: linear-gradient(90deg, #2563eb, #06b6d4, #2563eb);
  background-size: 200% auto;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: shineText 4s linear infinite;
  display: inline-block;
}

@keyframes shineText {
  to { background-position: 200% center; }
}

.hero-divider {
  width: 100px;
  height: 4px;
  background: linear-gradient(90deg, #2563eb, #06b6d4);
  border-radius: 2px;
}

/* 🔹 Background Blobs */
.hero-blob {
  position: absolute;
  width: 500px;
  height: 500px;
  background: radial-gradient(circle, rgba(37,99,235,0.15) 0%, transparent 70%);
  border-radius: 50%;
  z-index: 2;
  filter: blur(60px);
}
.blob-1 { top: -10%; left: -10%; }
.blob-2 { bottom: -10%; right: -10%; }

@keyframes fadeInDown {
  0% { opacity: 0; transform: translateY(-30px); }
  100% { opacity: 1; transform: translateY(0); }
}


@media (max-width: 768px) {
  .hero-banner {
    min-height: 70vh;
    background-attachment: scroll;
    display: flex;
    align-items: center;
    padding: 20px 0;
  }

  .hero-glass-card {
    padding: 2rem 1rem;
    border-radius: 20px;
    width: 90%;
    margin: 0 auto;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
  }

  .hero-banner h1 {
    font-size: 1.8rem !important;
    line-height: 1.2;
  }

  .brand-gradient {
    font-size: 1.9rem !important;
    display: block;
    margin-top: 5px;
  }

  .hero-divider {
    width: 60px;
    margin-bottom: 15px !important;
  }

  .hero-banner p {
    font-size: 0.9rem !important;
    line-height: 1.5;
    padding: 0 10px;
  }

  .hero-blob {
    width: 250px;
    height: 250px;
    filter: blur(40px);
  }
}
</style>




<!-- 🔹 About Company -->
<section class="py-5 about-section">
  <div class="about-blob blob-1"></div>
  <div class="about-blob blob-2"></div>

  <div class="container position-relative" style="z-index: 2;">
    <div class="row align-items-center g-5">

      <div class="col-md-6 order-2 order-md-1">
        <div class="row g-3">
          <div class="col-6">
            <div class="stat-box-modern p-4 text-center h-100">
              <h2 class="fw-bold text-primary"><span class="counter" data-target="7">0</span>+</h2>
              <p class="text-muted small fw-bold text-uppercase">Years of Experience</p>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-box-modern p-4 text-center h-100">
              <h2 class="fw-bold text-success"><span class="counter" data-target="100">0</span>%</h2>
              <p class="text-muted small fw-bold text-uppercase">Client Satisfaction</p>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-box-modern p-4 text-center h-100">
              <h2 class="fw-bold text-warning"><span class="counter" data-target="97">0</span>%</h2>
              <p class="text-muted small fw-bold text-uppercase">Customer Retention</p>
            </div>
          </div>
          <div class="col-6">
            <div class="stat-box-modern p-4 text-center h-100">
              <h2 class="fw-bold text-danger"><span class="counter" data-target="80">0</span>+</h2>
              <p class="text-muted small fw-bold text-uppercase">Projects Delivered</p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 order-1 order-md-2">
        <h2 class="fw-bold-who mb-4">Who We Are?</h2>
        <p class="text-muted lh-lg">
          <b>Future Digital IT</b> is a professional IT solutions company that has been empowering businesses 
          since 2018. We specialize in delivering end-to-end digital services, ranging from Consulting, 
          Full-Stack, Backend & Web Development to AI-powered innovations.
        </p>
        <p class="text-muted lh-lg mb-4">
          Our team is driven by passionate professionals who combine <b>creativity with technical expertise</b> 
          to craft solutions that make a real difference.
        </p>
        
        <div class="mission-text mb-4">
          <h6 class="mb-0 fw-bold">
            "To build smart digital solutions that help businesses grow, innovate, and succeed in a competitive world."
          </h6>
        </div>
        
        <a href="{{ url('/contact') }}" class="btn btn-primary rounded-pill px-5 py-2 shadow-sm">
           Get In Touch <i class="fas fa-arrow-right ms-2"></i>
        </a>
      </div>

    </div>
  </div>
</section>


<style>
.fw-bold-who {
    color: #193370;
    font-weight: 700;
}    
.stat-box {
  background: #ffffff;
  border: 1px solid #eee;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.stat-box:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.stat-box h2 {
  font-size: 2rem;
  margin-bottom: 8px;
}

/* 🔹 Modern About Section Styling */
.about-section {
    background: #f8fafc;
    position: relative;
    overflow: hidden;
}

/* Background Animated Blobs */
.about-blob {
    position: absolute;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(37,99,235,0.1) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 0;
    filter: blur(40px);
}
.blob-1 { top: -10%; left: -5%; }
.blob-2 { bottom: -10%; right: -5%; }

/* Stat Box Modern Upgrade */
.stat-box-modern {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.6);
    border-radius: 20px;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 4px 15px rgba(0,0,0,0.02);
}

.stat-box-modern:hover {
    transform: translateY(-10px);
    background: #ffffff;
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    border-color: rgba(37,99,235,0.2);
}

.fw-bold-who {
    background: linear-gradient(90deg, #193370, #2563eb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
    font-size: 2.2rem;
}

.mission-text {
    border-left: 4px solid #2563eb;
    padding-left: 20px;
    font-style: italic;
    color: #1e3a8a;
    background: rgba(37,99,235,0.03);
    padding: 15px 20px;
    border-radius: 0 15px 15px 0;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const counters = document.querySelectorAll(".counter");
  const speed = 200;
  counters.forEach(counter => {
    const updateCount = () => {
      const target = +counter.getAttribute("data-target");
      const count = +counter.innerText;

      const inc = target / speed;

      if (count < target) {
        counter.innerText = Math.ceil(count + inc);
        setTimeout(updateCount, 30);
      } else {
        counter.innerText = target; 
      }
    };

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          updateCount();
          observer.unobserve(counter);
        }
      });
    }, { threshold: 0.6 });

    observer.observe(counter);
  });
});
</script>





<!-- 🔹 Meet Our Team -->
<section class="py-5 team-section">
  <div class="container">
    <h2 class="fw-bold text-center mb-2">Meet Our Team</h2>
    <p class="text-muted text-center mb-5">
      Future Digital IT is powered by a passionate and skilled team, 
      dedicated to delivering innovation, creativity, and digital success.
    </p>

    <div class="row align-items-center mb-5 team-row">
      <div class="col-md-4 text-center">
        <div class="team-img-wrapper">
          <img src="{{ asset('images/clients/shaon.jpg') }}" class="img-fluid" alt="Md Shaon Sheikh" width="280">
        </div>
      </div>
      <div class="col-md-8 mt-4 mt-md-0">
        <span class="role-badge">Founder & Full-Stack Developer</span>
        <h3 class="team-title">Md Shaon Sheikh</h3>
        <p class="text-secondary">
          Md Shaon Sheikh is the Founder of <b>Future Digital IT</b>, a highly motivated 
          full-stack developer with expertise in <b>Laravel, PHP, MySQL, JavaScript, and modern web frameworks</b>. 
          His vision is to empower businesses through scalable and innovative IT solutions. 
          With years of coding experience and a passion for technology, Shaon ensures every 
          project is delivered with precision and creativity.
        </p>
        <p class="text-secondary">
          Driven by innovation, he has led Future Digital IT to become a trusted partner 
          for businesses seeking web solutions, IT consulting, and digital transformation. 
          His leadership focuses on building a strong team and helping clients achieve sustainable digital success.
        </p>
        <div class="d-flex gap-2">
          <a href="https://www.linkedin.com/in/futuredigitalit" target="_blank" class="btn btn-primary btn-sm rounded-pill px-4">
            <i class="fab fa-linkedin me-2"></i> LinkedIn
          </a>
          <a href="https://github.com/rupokshaon1" target="_blank" class="btn btn-dark btn-sm rounded-pill px-4">
            <i class="fab fa-github me-2"></i> GitHub
          </a>
        </div>
      </div>
    </div>

    <div class="row align-items-center mb-5 team-row flex-md-row-reverse">
      <div class="col-md-4 text-center">
        <div class="team-img-wrapper">
          <img src="{{ asset('images/clients/badal.jpg') }}" class="img-fluid" alt="Badal Kumar Gain" width="280">
        </div>
      </div>
      <div class="col-md-8 mt-4 mt-md-0">
        <span class="role-badge">SEO, Canva & Digital Marketing Specialist</span>
        <h3 class="team-title">Badal Kumar Gain</h3>
        <p class="text-secondary">
          Badal Kumar Gain is a skilled <b>SEO and Digital Marketing Specialist</b> who drives 
          online growth strategies for Future Digital IT. With expertise in <b>SEO, content 
          creation, and Canva-based design</b>, he ensures businesses achieve visibility 
          and strong brand identity in competitive markets.
        </p>
        <p class="text-secondary">
          His creative yet data-driven approach helps in optimizing campaigns, 
          generating leads, and enhancing online presence for our clients.
        </p>
        <div class="d-flex gap-2">
          <a href="https://www.linkedin.com/in/badal-gain-81aa5b2aa" target="_blank" class="btn btn-primary btn-sm rounded-pill px-4">
            <i class="fab fa-linkedin me-2"></i> LinkedIn
          </a>
        </div>
      </div>
    </div>



<div class="row align-items-center mb-5 team-row">
    <div class="col-md-4 text-center">
        <div class="team-img-wrapper">
            <img src="{{ asset('images/clients/shuvo.jpg') }}" class="img-fluid" alt="Shuvojit Sarker" width="280">
        </div>
    </div>

    <div class="col-md-8 mt-4 mt-md-0">
        <span class="role-badge">Local SEO Specialist</span>

        <h3 class="team-title">Shuvojit Sarker</h3>

        <p class="text-secondary">
            Shuvojit Sarker is a <b>results-driven Local SEO Specialist</b> with over <b>4 years of experience</b> helping businesses strengthen their online presence, improve local search visibility, and generate qualified leads. He specializes in <b>Google Business Profile optimization, local search strategies, citation management, and on-page SEO</b>.
        </p>

        <p class="text-secondary">
            With expertise in <b>reputation management, performance tracking, and data-driven SEO solutions</b>, Shuvojit has a proven track record of increasing local search rankings, driving targeted traffic, and supporting sustainable business growth through effective local SEO strategies.
        </p>

        <div class="d-flex gap-2">
            <a href="https://www.linkedin.com/in/shuvojit-sarker-225473226" target="_blank" class="btn btn-primary btn-sm rounded-pill px-4">
                <i class="fab fa-linkedin me-2"></i> LinkedIn
            </a>
        </div>
    </div>
</div>

    <div class="row align-items-center mb-5 team-row flex-md-row-reverse">
      <div class="col-md-4 text-center">
        <div class="team-img-wrapper">
          <img src="{{ asset('images/clients/pema.jpg') }}" class="img-fluid" alt="Pema Dorji" width="280">
        </div>
      </div>
      <div class="col-md-8 mt-4 mt-md-0">
        <span class="role-badge">Full-Stack Software Developer & Content Creator</span>
        <h3 class="team-title">Pema Dorji</h3>
        <p class="text-secondary">
          Pema Dorji is a versatile <b>Full-Stack Software Developer</b> at Future Digital IT, known for his ability to bridge the gap between complex backend logic and engaging user interfaces. With a strong foundation in modern development practices, he specializes in building dynamic web applications.
        </p>
        <p class="text-secondary">
          Beyond coding, Pema is also a <b>Content Creator</b>, which allows him to approach digital solutions with a unique perspective on user engagement. His dual expertise ensures that our projects not only perform technically but also resonate with the target audience.
        </p>
        <div class="d-flex gap-2">
          <a href="https://www.linkedin.com/in/pema-dorji-a0a190252" target="_blank" class="btn btn-primary btn-sm rounded-pill px-4">
            <i class="fab fa-linkedin me-2"></i> LinkedIn
          </a>
          <a href="https://github.com/Payjri" target="_blank" class="btn btn-dark btn-sm rounded-pill px-4">
            <i class="fab fa-github me-2"></i> GitHub
          </a>
        </div>
      </div>
    </div>

    <div class="row align-items-center mb-5 team-row">
      <div class="col-md-4 text-center">
        <div class="team-img-wrapper">
          <img src="{{ asset('images/clients/vishal.jpg') }}" class="img-fluid" alt="Vishal Kumar" width="280">
        </div>
      </div>
      <div class="col-md-8 mt-4 mt-md-0">
        <span class="role-badge">Full-Stack Engineer & AI Solutions Architect</span>
        <h3 class="team-title">Vishal Kumar</h3>
        <p class="text-secondary">
          Vishal Kumar is a highly skilled <b>Full-Stack Engineer and AI Solutions Architect</b> specializing in building scalable digital systems and intelligent applications. With deep expertise in <b>Python, REST API architecture, and AI agents</b>, he delivers robust solutions tailored for real-world impact.
        </p>
        <p class="text-secondary">
          Known for combining <b>clean architecture</b> with innovative thinking, Vishal focuses on creating seamless user experiences while maintaining strong backend efficiency. His commitment to cutting-edge technology positions him as a key driver of digital transformation.
        </p>
        <div class="d-flex gap-2">
          <a href="https://www.linkedin.com/in/mrmehta550" target="_blank" class="btn btn-primary btn-sm rounded-pill px-4">
            <i class="fab fa-linkedin me-2"></i> LinkedIn
          </a>
        </div>
      </div>
    </div>

    <div class="row align-items-center mb-5 team-row flex-md-row-reverse">
      <div class="col-md-4 text-center">
        <div class="team-img-wrapper">
          <img src="{{ asset('images/clients/ava.jpg') }}" class="img-fluid" alt="Ava Moon" width="280">
        </div>
      </div>
      <div class="col-md-8 mt-4 mt-md-0">
        <span class="role-badge">Photo & Video Editor</span>
        <h3 class="team-title">Ava Moon</h3>
        <p class="text-secondary">
          Ava Moon is a talented <b>Photo & Video Editor</b> who brings creativity and storytelling to Future Digital IT’s media projects. With expertise in <b>visual editing, video production, and content creation</b>, she ensures every project delivers professional-grade impact.
        </p>
        <p class="text-secondary">
          Her editing skills help brands connect with their audience through engaging visual content that inspires and communicates effectively. She focuses on precision and emotional resonance in every frame.
        </p>
        <div class="d-flex gap-2">
          <a href="https://www.linkedin.com/in/muskan-nayyer-5b176b237" target="_blank" class="btn btn-primary btn-sm rounded-pill px-4">
            <i class="fab fa-linkedin me-2"></i> LinkedIn
          </a>
        </div>
      </div>
    </div>

  </div>
</section>

<style>

.team-section {
    background: #f8fafc;
    position: relative;
    overflow: hidden;
}

.team-section::before {
    content: "";
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    height: 400px;
    background: radial-gradient(circle at center, rgba(37,99,235,0.05), transparent 70%);
    z-index: 0;
}

.team-row {
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.5);
    border-radius: 24px;
    padding: 30px;
    transition: all 0.4s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    position: relative;
    z-index: 1;
}

.team-row:hover {
    transform: translateY(-5px);
    background: #ffffff;
    box-shadow: 0 20px 40px rgba(0,0,0,0.06);
    border-color: rgba(37,99,235,0.2);
}

.team-img-wrapper {
    position: relative;
    display: inline-block;
    padding: 8px;
    background: linear-gradient(135deg, #2563eb, #06b6d4);
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(37,99,235,0.2);
}

.team-img-wrapper img {
    border-radius: 16px;
    background: #fff;
    display: block;
}

.team-title {
    background: linear-gradient(90deg, #1e40af, #2563eb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 700;
}

.role-badge {
    display: inline-block;
    padding: 4px 12px;
    background: #eff6ff;
    color: #2563eb;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 15px;
}
</style>





<!-- 🔹 Why Choose Us (Modern UI Upgrade) -->
<section class="py-5 position-relative" style="background:#f8fafc; overflow:hidden;">
  
  <!-- subtle gradient background -->
  <div style="
    position:absolute;
    inset:0;
    z-index:0;
    background: radial-gradient(circle at top, rgba(59,130,246,0.08), transparent 60%);
  "></div>

  <div class="container position-relative" style="z-index:2;">
    
    <!-- Header -->
    <div class="text-center mb-5">
      <h2 class="fw-semibold">
        Why Choose 
        <span style="
          background: linear-gradient(90deg,#2563eb,#06b6d4);
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
        ">
          Future Digital IT?
        </span>
      </h2>
    </div>

    <!-- Cards -->
    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="choose-card-modern h-100 text-center p-4">
          <div class="icon-modern mb-4">
            <i class="fas fa-user-tie"></i>
          </div>
          <h5 class="fw-semibold mb-2">Professional Expertise</h5>
          <p class="text-muted small">
            Skilled team in Laravel, React, PHP, SEO & branding design delivering top-class solutions.
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="choose-card-modern h-100 text-center p-4">
          <div class="icon-modern mb-4">
            <i class="fas fa-bolt"></i>
          </div>
          <h5 class="fw-semibold mb-2">Fast & Reliable</h5>
          <p class="text-muted small">
            Performance-driven results with on-time project delivery and assured quality standards.
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="choose-card-modern h-100 text-center p-4">
          <div class="icon-modern mb-4">
            <i class="fas fa-lightbulb"></i>
          </div>
          <h5 class="fw-semibold mb-2">Creative Approach</h5>
          <p class="text-muted small">
            Blending creativity with technology to make your brand shine in competitive markets.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<style>
/* Modern Card */
.choose-card-modern {
  background: #ffffff;
  border-radius: 16px;
  border: 1px solid rgba(0,0,0,0.06);
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.choose-card-modern:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 30px rgba(0,0,0,0.08);
  border-color: rgba(37,99,235,0.3);
}

/* Icon Style */
.icon-modern {
  width: 55px;
  height: 55px;
  border-radius: 12px;
  background: linear-gradient(135deg,#eff6ff,#ecfeff);
  border: 1px solid rgba(37,99,235,0.15);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: auto;
  font-size: 22px;
  color: #2563eb;
  transition: 0.3s;
}

.choose-card-modern:hover .icon-modern {
  transform: scale(1.08);
}
</style>


<!-- 🔹 Mission & Vision -->
<section class="py-3 position-relative bg-light">
  <div class="container">
    <h2 class="fw-bold text-center mb-5">
      Our <span class="text-primary">Mission</span> & <span class="text-primary">Vision</span>
    </h2>
    <div class="row g-4">
      
      <div class="col-md-6">
        <div class="mv-card h-100 text-center p-5 rounded-4 shadow-sm">
          <div class="icon-circle mb-3">
            <i class="fas fa-globe"></i>
          </div>
          <h5 class="fw-bold mb-3">Our Mission</h5>
          <p class="small text-muted">
            To deliver modern, scalable, and creative IT solutions that help 
            businesses grow online and achieve long-term success.
          </p>
        </div>
      </div>

      <div class="col-md-6">
        <div class="mv-card h-100 text-center p-5 rounded-4 shadow-sm">
          <div class="icon-circle mb-3">
            <i class="fas fa-rocket"></i>
          </div>
          <h5 class="fw-bold mb-3">Our Vision</h5>
          <p class="small text-muted">
            To be a trusted global digital partner known for innovation, 
            customer satisfaction, and building a smarter digital future.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<style>
.mv-card {
  background: #fff;
  border: 1px solid rgba(0,0,0,0.05);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}
.mv-card::before {
  content: "";
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: linear-gradient(135deg,rgba(0,114,255,0.1),rgba(0,198,255,0.1));
  transform: rotate(25deg);
  transition: all 0.5s ease;
}
.mv-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 30px rgba(0,0,0,0.12);
  border-color: #0072ff;
}
.icon-circle {
  width: 70px;
  height: 70px;
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  color: #fff;
  font-size: 28px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 6px 18px rgba(0,114,255,0.4);
  margin: 0 auto;
}
</style>


<!--  Call To Action -->
<section class="cta-about py-5 text-center text-white">
  <div class="container">
    <h2 class="fw-bold mb-3">
      Let’s Build Your Digital Future Together
    </h2>
    <p class="mb-4 lead">
      Partner with <b>Future Digital IT</b> for <span class="text-glow">innovative</span>,  
      <span class="text-glow">reliable</span>, and <span class="text-glow">growth-driven</span> solutions.  
      From startups to enterprises — we craft technology that fuels success.
    </p>
    <a href="{{ url('/contact') }}" class="btn btn-cta">Get Free Consultation Today!</a>
  </div>
</section>

<style>
  .cta-about {
    background: linear-gradient(135deg, #193370, #0072ff, #00c6ff);
    position: relative;
    overflow: hidden;
  }
  .cta-about::before {
    content: "";
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1), transparent 70%);
    animation: float-bg 12s linear infinite;
  }
  @keyframes float-bg {
    0% { transform: translate(0,0) rotate(0deg); }
    50% { transform: translate(20%,20%) rotate(180deg); }
    100% { transform: translate(0,0) rotate(360deg); }
  }
  .cta-about h2 {
    font-size: 2.4rem;
    line-height: 1.3;
    color: #fff; /* ✅ all white heading */
    text-shadow: 0 0 12px rgba(255,255,255,0.4);
  }
  .text-glow {
    color: #fff;
    font-weight: 600;
    text-shadow: 0 0 12px rgba(255,255,255,0.6);
  }
  .btn-cta {
    background: #fff;
    color: #193370;
    padding: 14px 32px;
    border-radius: 50px;
    font-weight: 600;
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
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.5), transparent);
    transition: all 0.5s;
  }
  .btn-cta:hover::after {
    left: 100%;
  }
</style>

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
