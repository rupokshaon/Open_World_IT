{{-- resources/views/services/digital-market.blade.php --}}
@extends('layouts.app')

@section('title', 'Digital Marketing Services - Future Digital IT')
@section('meta_description', 'Future Digital IT offers professional digital marketing services including SEO, PPC ads, social media marketing, email campaigns, and branding strategies to grow your business online.')
@section('meta_keywords', 'Digital Marketing, SEO Services, PPC Advertising, Social Media Marketing, Email Campaigns, Content Marketing, Branding, Online Advertising, Marketing Agency, Business Growth')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/digital-market" />

<!-- Open Graph -->
<meta property="og:title" content="Digital Marketing Services - Future Digital IT" />
<meta property="og:description" content="Boost your online presence with Future Digital IT's digital marketing services — SEO, PPC, social media, and content strategies for maximum growth." />
<meta property="og:image" content="{{ asset('images/services/marketing.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/digital-market" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Digital Marketing Services - Future Digital IT" />
<meta name="twitter:description" content="Professional digital marketing agency offering SEO, PPC ads, social media marketing, and branding solutions for business success." />
<meta name="twitter:image" content="{{ asset('images/services/marketing.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Digital Marketing Services",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT provides digital marketing services including SEO optimization, PPC campaigns, social media management, email marketing, and branding.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/digital-market",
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





<!-- 🔹 Digital Marketing Hero Section -->
<section class="digital-marketing-hero py-5">
  <div class="container">
    <div class="row align-items-center gy-4">
      
      <!-- Left Content -->
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-gradient">Digital Marketing Services</h1>
        <p class="lead text-muted">
          At <b>Future Digital IT</b>, we craft <span class="highlight">result-oriented digital strategies</span>  
          to connect your brand with the right audience. From <b>SEO</b> to  
          <b>paid ads</b>, we ensure growth that is measurable, scalable, and impactful.
        </p>

        <ul class="list-unstyled mt-3">
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Social Media Marketing (Facebook, Instagram, LinkedIn, TikTok)</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> SEO & Content Marketing for long-term visibility</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> PPC Ads (Google Ads, Meta Ads, LinkedIn Ads)</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Email Marketing Automation & Lead Nurturing</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Branding & Online Reputation Management</li>
          <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Analytics & Conversion Rate Optimization (CRO)</li>
        </ul>

        <div class="mt-4">
          <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg me-2 btn-animate">Start Your Campaign</a>
          <a href="#expertise" class="btn btn-outline-secondary btn-lg">Our Expertise</a>
        </div>
      </div>

      <!-- Right Image -->
      <div class="col-lg-6 text-center position-relative">
        <img src="{{ asset('images/services/marketing.png') }}" 
             alt="Digital Marketing" 
             class="img-fluid rounded shadow-lg floating-img" 
             style="max-height:360px;">
      </div>
    </div>
  </div>
</section>

<!-- 🌟 CSS Styling -->
<style>
  /* Background */
  .digital-marketing-hero {
    background: linear-gradient(135deg, #f0f4ff, #ffffff);
    overflow: hidden;
    position: relative;
  }

  /* Title Gradient */
  .text-gradient {
    background: linear-gradient(45deg, #0072ff, #00c6ff, #00ffb0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  /* Highlighted Text */
  .highlight {
    color: #193370;
    font-weight: 600;
    text-decoration: underline;
  }

  /* Floating Image */
  .floating-img {
    animation: floatY 4s ease-in-out infinite;
  }
  @keyframes floatY {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
  }

  /* Button Animation */
  .btn-animate {
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease;
  }
  .btn-animate::after {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.6), transparent);
    transition: all 0.5s;
  }
  .btn-animate:hover {
    transform: scale(1.08);
  }
  .btn-animate:hover::after {
    left: 100%;
  }
</style>

<!-- 🌟 JS Animation -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const btn = document.querySelector(".btn-animate");
    btn.addEventListener("mouseenter", () => {
      btn.style.boxShadow = "0 0 18px rgba(0, 150, 255, 0.6)";
    });
    btn.addEventListener("mouseleave", () => {
      btn.style.boxShadow = "0 6px 15px rgba(0,0,0,0.2)";
    });
  });
</script>

<!-- Our Expertise -->
<section id="expertise" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold section-title">Our Digital Marketing Expertise</h2>
    <div class="row g-4">
      
      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="expertise-card shadow-sm border-0 text-center p-4 animate-card">
          <i class="bi bi-megaphone-fill display-5 text-primary mb-3 pulse-icon"></i>
          <h5 class="fw-bold">Social Media Marketing</h5>
          <p class="text-muted small">
            Engage with your audience and grow your brand presence on 
            <b>Facebook, Instagram, LinkedIn, TikTok</b> and more.
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="expertise-card shadow-sm border-0 text-center p-4 animate-card">
          <i class="bi bi-google display-5 text-danger mb-3 rotate-icon"></i>
          <h5 class="fw-bold">PPC Advertising</h5>
          <p class="text-muted small">
            Run effective <b>Google Ads</b> and <b>Meta Ads</b> campaigns to generate instant 
            traffic, conversions, and measurable ROI.
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="expertise-card shadow-sm border-0 text-center p-4 animate-card">
          <i class="bi bi-bar-chart-fill display-5 text-success mb-3 zoom-icon"></i>
          <h5 class="fw-bold">SEO & Content Marketing</h5>
          <p class="text-muted small">
            Boost your <b>website ranking</b> with on-page, off-page SEO and 
            content strategies that attract organic traffic.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🌟 CSS Styling -->
<style>
  .section-title {
    color: #193370;
    position: relative;
  }
  .section-title::after {
    content: "";
    display: block;
    width: 70px;
    height: 3px;
    background: #0072ff;
    margin: 10px auto 0;
    border-radius: 3px;
  }

  .expertise-card {
    border-radius: 12px;
    transition: all 0.4s ease;
    background: #fff;
  }
  .expertise-card:hover {
    transform: translateY(-12px) scale(1.03);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
  }

  /* Icon Animations */
  .pulse-icon {
    animation: pulse 1.8s infinite;
  }
  @keyframes pulse {
    0%,100% { transform: scale(1); }
    50% { transform: scale(1.2); color: #0056d6; }
  }

  .rotate-icon:hover {
    transform: rotate(20deg);
    transition: 0.4s ease;
  }
  .zoom-icon:hover {
    transform: scale(1.3);
    transition: 0.4s ease;
  }

  /* Entry Animation */
  .animate-card {
    opacity: 0;
    transform: translateY(30px);
  }
</style>

<!-- 🌟 JS Animation -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".animate-card");
    const revealOnScroll = () => {
      cards.forEach(card => {
        const rect = card.getBoundingClientRect();
        if (rect.top < window.innerHeight - 50) {
          card.style.opacity = "1";
          card.style.transform = "translateY(0)";
          card.style.transition = "all 0.8s ease-out";
        }
      });
    };
    window.addEventListener("scroll", revealOnScroll);
    revealOnScroll();
  });
</script>


<!-- Process Section -->
<section class="py-5 bg-gradient-light">
  <div class="container">
    <h2 class="mb-5 fw-bold text-center section-title">Our Digital Marketing Process</h2>
    <div class="row gy-4 process-row">

      <!-- Step 1 -->
      <div class="col-md-3 text-center">
        <div class="process-card shadow-sm">
          <div class="step-number">1</div>
          <h6>Research</h6>
          <p class="small text-muted">Market analysis, competitor study, and campaign strategy.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 text-center">
        <div class="process-card shadow-sm">
          <div class="step-number">2</div>
          <h6>Plan</h6>
          <p class="small text-muted">Create marketing roadmap, select right platforms, and set KPIs.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 text-center">
        <div class="process-card shadow-sm">
          <div class="step-number">3</div>
          <h6>Execute</h6>
          <p class="small text-muted">Launch campaigns, publish content, and engage with the audience.</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 text-center">
        <div class="process-card shadow-sm">
          <div class="step-number">4</div>
          <h6>Optimize</h6>
          <p class="small text-muted">Measure results, refine strategies, and maximize ROI.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 🌟 CSS Styling -->
<style>
  .bg-gradient-light {
    background: linear-gradient(135deg, #f8f9fa, #eef3f9);
  }

  .section-title {
    color: #193370;
    position: relative;
  }
  .section-title::after {
    content: "";
    display: block;
    width: 70px;
    height: 3px;
    background: #0072ff;
    margin: 10px auto 0;
    border-radius: 3px;
  }

  .process-card {
    background: #fff;
    border-radius: 12px;
    padding: 30px 20px;
    transition: all 0.4s ease;
    transform: translateX(120px);
    opacity: 0;
  }
  .process-card:hover {
    transform: translateY(-10px) scale(1.05);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  }

  .step-number {
    font-size: 2rem;
    font-weight: bold;
    color: #0072ff;
    margin-bottom: 10px;
  }
</style>

<!-- 🌟 JS Animation -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".process-card");

    const revealCards = () => {
      cards.forEach((card, index) => {
        const rect = card.getBoundingClientRect();
        if (rect.top < window.innerHeight - 50) {
          setTimeout(() => {
            card.style.transform = "translateX(0)";
            card.style.opacity = "1";
          }, index * 200); // delay per card
        }
      });
    };

    window.addEventListener("scroll", revealCards);
    revealCards();
  });
</script>


<!-- 🌟 Call To Action -->
<section class="cta-section py-5 text-center text-white">
  <div class="container">
    <h3 class="fw-bold mb-3 fade-in">Ready to grow your business online?</h3>
    <p class="mb-4 fade-in-delay">
      Let our digital marketing experts design a strategy that increases your reach, traffic, and sales.
    </p>
    <a href="{{ url('/contact') }}" class="btn btn-cta">Request a Free Marketing Consultation</a>
  </div>
</section>

<style>
  .cta-section {
    background: linear-gradient(135deg, #193370, #0072ff, #00c6ff);
    background-size: 300% 300%;
    animation: gradientMove 10s ease infinite;
    position: relative;
    overflow: hidden;
  }

  @keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }

  /* Heading + Paragraph Animation */
  .fade-in {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 1.2s ease forwards;
  }
  .fade-in-delay {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 1.5s ease forwards;
  }
  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .btn-cta {
    background: #fff;
    color: #193370;
    font-weight: 600;
    padding: 14px 32px;
    border-radius: 50px;
    border: none;
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
  }


  .btn-cta:hover {
    background: #00c6ff;
    color: #fff;
    transform: scale(1.07);
    box-shadow: 0 0 20px rgba(0,198,255,0.7);
  }

  .btn-cta::after {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.6), transparent);
    transition: all 0.6s;
  }
  .btn-cta:hover::after {
    left: 100%;
  }
</style>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const btn = document.querySelector(".btn-cta");
    btn.addEventListener("mouseenter", () => {
      btn.style.transform = "scale(1.1)";
    });
    btn.addEventListener("mouseleave", () => {
      btn.style.transform = "scale(1)";
    });
  });
</script>

@endsection
