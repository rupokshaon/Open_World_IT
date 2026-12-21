@extends('layouts.app')

@section('title', 'IT Consulting Services - Future Digital IT')
@section('meta_description', 'Future Digital IT offers expert IT consulting services, including IT strategy, enterprise architecture, cloud & DevOps, cybersecurity, and process automation. We help businesses scale and innovate with technology.')
@section('meta_keywords', 'IT Consulting, Technology Roadmap, Enterprise Architecture, Cloud Consulting, DevOps, Cybersecurity, IT Strategy, Process Automation, IT Solutions, Digital Transformation, Future Digital IT')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/services/it-consult" />

<!-- Open Graph -->
<meta property="og:title" content="IT Consulting Services - Future Digital IT" />
<meta property="og:description" content="Future Digital IT provides IT consulting services including strategy, enterprise architecture, cloud, DevOps, cybersecurity, and process automation for scalable growth." />
<meta property="og:image" content="{{ asset('images/services/consult.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/services/it-consult" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="IT Consulting Services - Future Digital IT" />
<meta name="twitter:description" content="Get professional IT consulting services with Future Digital IT. From IT strategy to cloud, DevOps, and cybersecurity — we help businesses innovate and grow." />
<meta name="twitter:image" content="{{ asset('images/services/consult.png') }}" />

<!-- JSON-LD Schema for Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "IT Consulting Services",
  "provider": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png"
  },
  "description": "Future Digital IT provides IT consulting services including strategy, enterprise architecture, cloud, DevOps, cybersecurity, and process automation.",
  "areaServed": "Worldwide",
  "offers": {
    "@type": "Offer",
    "url": "https://futuredigitalit.com/services/it-consult",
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







<!-- 🔹 IT Consulting Services Section -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center gy-5">
      
      <!-- Left Content -->
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-gradient">IT Consulting Services</h1>
        <p class="lead text-muted mt-3">
          At <b>Future Digital IT</b>, our IT consulting services are designed to help businesses 
          adapt, grow, and succeed in today’s fast-changing digital world. Whether you are a 
          startup looking to build a strong technical foundation or an enterprise aiming for 
          large-scale digital transformation, we provide strategies tailored to your unique needs.
        </p>

        <ul class="list-unstyled mt-4">
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 
            <b>Technology Roadmaps:</b> Align IT strategy with long-term business objectives.
          </li>
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 
            <b>Enterprise Architecture:</b> Scalable, secure, and future-proof system design & integrations.
          </li>
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 
            <b>Cloud & DevOps:</b> Migration, automation, and infrastructure optimization for agility.
          </li>
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 
            <b>Cybersecurity & Compliance:</b> Risk assessment, data protection, and regulatory compliance.
          </li>
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 
            <b>Process Automation:</b> Streamline operations with AI-driven and workflow automation solutions.
          </li>
          <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> 
            <b>Performance Optimization:</b> Enhance IT efficiency and reduce long-term costs.
          </li>
        </ul>

        <div class="mt-4 d-flex gap-3 flex-wrap">
          <a href="{{ url('/contact') }}" class="btn btn-glow">Request a Free Consultation</a>
          <a href="#how-we-work" class="btn btn-outline-secondary hover-lift">How We Work</a>
        </div>
      </div>

      <!-- Right Image -->
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images/services/consult.png') }}" 
             alt="IT Consulting Services" 
             class="img-fluid rounded shadow-lg animate-float" 
             style="max-height:380px;">
      </div>
    </div>
  </div>
</section>

<!-- 🔹 CSS Styling -->
<style>
  /* Gradient Title */
  .text-gradient {
    background: linear-gradient(45deg, #0052cc, #00c6ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  /* Floating Animation for Image */
  .animate-float {
    animation: float 3s ease-in-out infinite;
  }
  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
  }

  /* Glow Button */
  .btn-glow {
    background: linear-gradient(135deg,#0072ff,#00c6ff);
    color: #fff;
    padding: 12px 28px;
    border-radius: 30px;
    font-weight: 600;
    border: none;
    box-shadow: 0 4px 15px rgba(0,114,255,0.4);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  .btn-glow:hover {
    box-shadow: 0 6px 25px rgba(0,114,255,0.7);
    transform: translateY(-3px);
  }

  /* Ripple Effect on Button */
  .btn-glow::after {
    content: "";
    position: absolute;
    width: 10px;
    height: 10px;
    background: rgba(255,255,255,0.6);
    border-radius: 50%;
    top: 50%; left: 50%;
    transform: scale(0) translate(-50%,-50%);
    opacity: 0;
    transition: all 0.6s ease;
  }
  .btn-glow:active::after {
    transform: scale(20) translate(-50%,-50%);
    opacity: 0;
  }

  /* Subtle Hover Lift */
  .hover-lift:hover {
    transform: translateY(-3px);
    transition: 0.3s ease;
  }
</style>

<!-- 🔹 JavaScript for Ripple Effect -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const btns = document.querySelectorAll(".btn-glow");
    btns.forEach(btn => {
      btn.addEventListener("click", function (e) {
        let ripple = document.createElement("span");
        ripple.classList.add("ripple");
        this.appendChild(ripple);

        let x = e.clientX - this.offsetLeft;
        let y = e.clientY - this.offsetTop;
        ripple.style.left = `${x}px`;
        ripple.style.top = `${y}px`;

        setTimeout(() => { ripple.remove(); }, 600);
      });
    });
  });
</script>


<!-- 🔹 Our Core IT Consulting Services -->
<section id="services" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-primary">Our Core IT Consulting Services</h2>
      <p class="text-muted lead">
        We partner with businesses to design <b>future-ready IT solutions</b> — combining strategy, 
        technology, and innovation to drive growth, efficiency, and resilience.
      </p>
    </div>

    <div class="row g-4">
      <!-- Service 1 -->
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm service-card">
          <div class="card-body">
            <h5 class="card-title fw-bold">🚀 Digital Transformation</h5>
            <p class="card-text text-muted">
              From assessing your current IT ecosystem to creating a <b>clear transformation roadmap</b>, 
              we deliver impactful MVPs that accelerate business value. 
              We help companies adopt <b>modern tools, agile processes, and AI-driven automation</b>.
            </p>
          </div>
        </div>
      </div>

      <!-- Service 2 -->
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm service-card">
          <div class="card-body">
            <h5 class="card-title fw-bold">🏗 Architecture & Integrations</h5>
            <p class="card-text text-muted">
              Build scalable architectures with <b>microservices, APIs, and secure integrations</b>. 
              Our experts ensure smooth connectivity between legacy platforms, cloud apps, 
              and third-party solutions — enabling <b>flexibility and long-term reliability</b>.
            </p>
          </div>
        </div>
      </div>

      <!-- Service 3 -->
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm service-card">
          <div class="card-body">
            <h5 class="card-title fw-bold">☁ Cloud & DevOps</h5>
            <p class="card-text text-muted">
              Optimize IT operations with <b>cloud adoption, CI/CD pipelines, and Infrastructure-as-Code</b>. 
              We help businesses achieve <b>faster releases, high availability, and cost efficiency</b> 
              while ensuring security and compliance in hybrid/multi-cloud environments.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 🔹 CSS Enhancement -->
<style>
  .service-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 12px;
  }
  .service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
  }
  .service-card h5 {
    color: #193370;
  }
</style>








<!-- 🔹 How We Work Section -->
<section id="how-we-work" class="py-5 bg-white">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-primary">How We Work</h2>
      <p class="text-muted lead">
        Our proven framework ensures <b>clarity, speed, and measurable outcomes</b> — 
        from discovery to delivery and beyond.  
      </p>
    </div>

    <div class="row gy-4">
      <!-- Step 1 -->
      <div class="col-md-3">
        <div class="work-step text-center p-4 shadow-sm rounded h-100">
          <div class="step-circle mb-3">1</div>
          <h6 class="fw-bold">Discover</h6>
          <p class="text-muted small">
            Deep-dive workshops, stakeholder interviews, and a full <b>current-state analysis</b> 
            to uncover challenges and opportunities. 
          </p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3">
        <div class="work-step text-center p-4 shadow-sm rounded h-100">
          <div class="step-circle mb-3">2</div>
          <h6 class="fw-bold">Plan</h6>
          <p class="text-muted small">
            Define <b>strategic roadmaps</b>, select the right architecture, and 
            identify <b>quick wins</b> for maximum business impact. 
          </p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3">
        <div class="work-step text-center p-4 shadow-sm rounded h-100">
          <div class="step-circle mb-3">3</div>
          <h6 class="fw-bold">Build</h6>
          <p class="text-muted small">
            Agile delivery with iterative releases, prototypes, and 
            <b>continuous feedback</b> to ensure alignment. 
          </p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3">
        <div class="work-step text-center p-4 shadow-sm rounded h-100">
          <div class="step-circle mb-3">4</div>
          <h6 class="fw-bold">Operate</h6>
          <p class="text-muted small">
            Proactive monitoring, optimization, and 
            <b>handover</b> to your in-house team or as managed services. 
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 🔹 CSS -->
<style>
  #how-we-work {
    background: #f9fbff;
  }
  .work-step {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background: #fff;
    border: 1px solid #eaeaea;
    border-radius: 14px;
  }
  .work-step:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.12);
  }
  .step-circle {
    width: 60px;
    height: 60px;
    margin: 0 auto;
    border-radius: 50%;
    background: linear-gradient(135deg, #0072ff, #00c6ff);
    color: #fff;
    font-size: 1.5rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 12px rgba(0,114,255,0.3);
    transition: all 0.4s ease;
  }
  .work-step:hover .step-circle {
    transform: rotate(360deg);
  }
</style>

<!-- 🔹 JS (Scroll Animation) -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const steps = document.querySelectorAll(".work-step");
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add("animate-step");
        }
      });
    }, { threshold: 0.2 });

    steps.forEach(step => observer.observe(step));
  });
</script>

<style>
  .animate-step {
    animation: fadeInUp 0.8s ease forwards;
  }
  @keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
  }
</style>





<!-- 🔹 CTA Section -->
<section id="cta" class="py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-8">
        <h4 class="fw-bold mb-2 text-white">
          Ready to transform your business with the right technology?
        </h4>
        <p class="mb-0 text-light">
          Book a free consultation — we’ll review your current systems and suggest 
          a <b>practical, scalable roadmap</b> for success.
        </p>
      </div>
      <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ url('/contact') }}" class="btn btn-lg btn-cta">🚀 Request Consultation</a>
      </div>
    </div>
  </div>
</section>

<!-- 🔹 CSS -->
<style>
#cta {
  background: linear-gradient(135deg, #0072ff, #00c6ff);
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0, 114, 255, 0.25);
  overflow: hidden;
  position: relative;
}

#cta::before {
  content: "";
  position: absolute;
  top: -40%;
  left: -40%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle at center, rgba(255,255,255,0.15) 0%, transparent 70%);
  animation: cta-glow 8s linear infinite;
}

@keyframes cta-glow {
  0% { transform: translate(-20%, -20%) rotate(0deg); }
  50% { transform: translate(20%, 20%) rotate(180deg); }
  100% { transform: translate(-20%, -20%) rotate(360deg); }
}

#cta h4 {
  font-size: 1.6rem;
  line-height: 1.4;
}

.btn-cta {
  background: #fff;
  color: #0072ff;
  font-weight: 600;
  border-radius: 30px;
  padding: 12px 28px;
  transition: all 0.3s ease;
  box-shadow: 0 4px 18px rgba(0, 114, 255, 0.3);
}
.btn-cta:hover {
  background: #193370;
  color: #fff;
  box-shadow: 0 6px 22px rgba(0, 114, 255, 0.5);
}
</style>


<!-- 🔹 FAQ Section -->
<section id="faq" class="py-5 bg-light">
  <div class="container">
    <h2 class="fw-bold text-center mb-5">❓ Frequently Asked Questions</h2>

    <div class="accordion custom-accordion" id="faqAccordion">

      <!-- Q1 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqOne">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
            <span class="icon">➕</span> What is included in your IT consulting service?
          </button>
        </h2>
        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            We cover strategy, architecture, cloud migration planning, security assessment, integration design, 
            and an execution roadmap with prioritized deliverables.
          </div>
        </div>
      </div>

      <!-- Q2 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqTwo">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
            <span class="icon">➕</span> How long does a typical engagement take?
          </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            A discovery + roadmap typically takes 2–4 weeks. Implementation depends on scope — 
            small MVPs can be delivered in 4–8 weeks.
          </div>
        </div>
      </div>

      <!-- Q3 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqThree">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
            <span class="icon">➕</span> Do you provide post-project support & maintenance?
          </button>
        </h2>
        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes ✅ we provide ongoing support, monitoring, updates, and managed services after project delivery. 
            Our goal is long-term partnership, not just one-time projects.
          </div>
        </div>
      </div>

      <!-- Q4 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqFour">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
            <span class="icon">➕</span> Which industries do you specialize in?
          </button>
        </h2>
        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            We work with clients across industries including fintech, e-commerce, healthcare, education, 
            SaaS platforms, and digital marketing agencies.
          </div>
        </div>
      </div>

      <!-- Q5 -->
      <div class="accordion-item">
        <h2 class="accordion-header" id="faqFive">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
            <span class="icon">➕</span> How do you ensure project success?
          </button>
        </h2>
        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            We follow an agile delivery model with continuous feedback loops, stakeholder collaboration, 
            and strict quality assurance at every stage.
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 🔹 CSS -->
<style>
.custom-accordion .accordion-item {
  border: none;
  margin-bottom: 12px;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.custom-accordion .accordion-button {
  background: #fff;
  font-weight: 600;
  color: #193370;
  padding: 14px 18px;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
}

.custom-accordion .accordion-button:hover {
  background: #f3f7ff;
}

.custom-accordion .accordion-button:not(.collapsed) {
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  color: #fff;
}

.custom-accordion .accordion-body {
  padding: 18px;
  background: #fafafa;
  color: #444;
  font-size: 0.95rem;
  line-height: 1.6;
}

.custom-accordion .icon {
  margin-right: 10px;
  font-size: 1.2rem;
  transition: transform 0.3s ease;
}
</style>

<!-- 🔹 JS: Icon toggle (➕ ➖) -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  document.querySelectorAll(".accordion-button").forEach(btn => {
    btn.addEventListener("click", function(){
      let icon = this.querySelector(".icon");
      if(this.classList.contains("collapsed")){
        icon.textContent = "➕";
      } else {
        icon.textContent = "➖";
      }
    });
  });
});
</script>

@endsection
