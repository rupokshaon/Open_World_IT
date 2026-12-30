<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- 🔹 Title & Description -->
  @php
    // Page-specific head tags (canonical, Open Graph, Twitter, JSON-LD) pushed by each view.
    // Layout defaults below are only printed when the page did not supply its own,
    // so a page never ends up with two canonicals or the homepage's share preview.
    $pageHead = $__env->yieldPushContent('head');
  @endphp
  <title>@yield('title', 'Open World IT - Full-Stack Development, SEO, Video Editing & Logo Design')</title>
  @unless(str_contains($pageHead, 'name="description"'))
  <meta name="description" content="@yield('meta_description', 'Open World IT provides professional Full-Stack Web Development, SEO, Video Editing, Logo Design, and AI-powered solutions to help your business grow online.')" />
  @endunless
  @unless(str_contains($pageHead, 'name="keywords"'))
  <meta name="keywords" content="@yield('meta_keywords', 'Open World IT, Web Development, Full-Stack, SEO, Digital Marketing, Video Editing, Logo Design, Software Development, AI Solutions, Laravel, PHP, React, Branding')" />
  @endunless
  <meta name="author" content="Open World IT" />

  <!-- 🔹 Canonical URL -->
  @unless(str_contains($pageHead, 'rel="canonical"'))
  <link rel="canonical" href="{{ url()->current() }}" />
  @endunless

  <!-- 🔹 Language Targeting -->
  <meta http-equiv="Content-Language" content="en" />
  <meta name="language" content="English" />

  <!-- 🔹 Robots Control -->
  <meta name="robots" content="index, follow" />
  <meta name="googlebot" content="index, follow" />

  <!-- 🔹 Mobile SEO -->
  <meta name="theme-color" content="#193370" />
  <meta name="format-detection" content="telephone=no" />

  <meta property="og:site_name" content="Open World IT" />
  @unless(str_contains($pageHead, 'og:title'))
  <!-- 🔹 Open Graph (Facebook, LinkedIn) -->
  <meta property="og:title" content="Open World IT - Full-Stack Development, SEO, Video Editing & Logo Design" />
  <meta property="og:description" content="We provide Full-Stack Development, SEO, Video Editing, Logo Design & AI-powered solutions to grow your business online." />
  <meta property="og:image" content="{{ asset('images/logo.png') }}" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:type" content="website" />
  @endunless

  @unless(str_contains($pageHead, 'twitter:title'))
  <!-- 🔹 Twitter Cards -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Open World IT" />
  <meta name="twitter:description" content="Full-Stack Development • SEO • Video Editing • Logo Design • AI Solutions" />
  <meta name="twitter:image" content="{{ asset('images/logo.png') }}" />
  @endunless

  <!-- 🔹 Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}" />
  <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}" />

  <!-- 🔹 Preload / Preconnect for Speed -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />
  <link rel="dns-prefetch" href="https://cdn.jsdelivr.net" />
  <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com" />

  <!-- 🔹 Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- 🔹 FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

  <!-- 🔹 Custom CSS -->
  <link href="{{ asset('css/app.css') }}" rel="stylesheet" />

  <!-- 🔹 Organization Schema.org JSON-LD -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Open World IT",
    "url": "https://openworldit.com",
    "logo": "https://openworldit.com/images/logo.png",
    "sameAs": [
      "https://facebook.com/futuresdigitalit",
      "https://linkedin.com/in/futuredigitalit",
      "https://twitter.com/futuredigitalit"
    ],
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+91-9501637239",
      "contactType": "customer service",
      "areaServed": "Worldwide",
      "availableLanguage": ["English"]
    }
  }
  </script>

  <!-- 🔹 Website Schema for Search -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "Open World IT",
    "url": "https://openworldit.com/"
  }
  </script>
  {!! $pageHead !!}


<style>
    body {
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        background: #f3f4f5ff;
        color: rgba(18, 18, 19, 1);
        margin: 0; 
        padding: 0;
    }
</style>



<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-D71H3WB37F"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-D71H3WB37F');
</script>



<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '697703423374628');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=697703423374628&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->




</head>
<body>


<!-- 🔹 Page Content -->
<main class="@yield('main-class')">
    @yield('content')
</main>
<style>
    main {
        margin-top: calc(65px + 28px); 
    }
    @media (max-width: 768px) {
        main {
            margin-top: calc(65px + 40px); 
        }
    }
</style>



<!-- 🔹 Top Bar -->
<div class="top-bar text-white py-1 fixed-top">
    <div class="container-fluid d-flex justify-content-between">
        <div class="top-left">
            <i class="fa-solid fa-phone"></i> +91 9501637239 &nbsp; | &nbsp; 
            <i class="fa-solid fa-envelope"></i> info@openworldit.com
        </div>
        <div>
            <a href="https://www.facebook.com/futuresdigitalit" class="text-white me-2" target="_blank">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://www.instagram.com/future_digital_it" class="text-white me-2" target="_blank">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://www.linkedin.com/in/futuredigitalit" class="text-white me-2" target="_blank">
                <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="https://www.youtube.com/@lifestyle_6947" class="text-white me-2" target="_blank">
                <i class="fab fa-youtube"></i>
            </a>            
        </div>
    </div>
</div>
<style>
.top-bar {
    font-size: 13px;
    line-height: 1.4;
    z-index: 1031;
    background-color:#193370;
}
.top-bar a {
    text-decoration: none;
    color: #fff;
    transition: all 0.3s ease;
    font-size: 16px;
    margin-right:10px;
}
.top-bar a:hover .fa-facebook-f { color: #1877F2; }
.top-bar a:hover .fa-instagram {
    background: radial-gradient(circle at 30% 30%, #feda75, #fa7e1e, #d62976, #962fbf, #4f5bd5);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
}
.top-bar a:hover .fa-linkedin-in { color: #0A66C2; }
.top-bar a:hover .fa-youtube { color: #e00909ff; }

.top-bar .top-left { padding-left: 10px; }
.top-bar .top-right { padding-right: 10px; }

@media (max-width: 768px) {
    .top-bar {
        font-size: 11px;
        padding: 2px 8px;
    }
    .top-bar i { font-size: 12px; }
    .top-bar a { font-size: 13px; }
}
</style>



<!-- 🔹 Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top" style="top:28px;">
  <div class="container-fluid">

    <!-- Logo (temporary text logo — swap for an <img> when the logo image is ready) -->
    <a class="navbar-brand brand-text-logo d-flex align-items-center" href="{{ url('/') }}" aria-label="Open World IT - Home">
      <i class="fa-solid fa-earth-asia brand-globe" aria-hidden="true"></i>
      <span class="brand-name"><span class="brand-accent">OPEN</span> WORLD IT</span>
    </a>

    <!-- Custom Toggler -->
    <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="toggler-icon"></span>
      <span class="toggler-icon"></span>
      <span class="toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">HOME</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">ABOUT US</a></li>

        <!-- Services Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown">
            SERVICES
          </a>
          <ul class="dropdown-menu services-menu shadow border-0 p-3" aria-labelledby="servicesDropdown" style="min-width:320px;">
            <b class="services-heading">Affordable & Reliable IT Support Services</b>
            <li><a class="dropdown-item" href="{{ url('/services/it-consult') }}">IT Consulting Services</a></li>
            <li><a class="dropdown-item" href="{{ url('/services/full-stack-dev') }}">Full-Stack Development Services</a></li>
            <li><a class="dropdown-item" href="{{ url('/services/backend-dev') }}">Backend Development Services</a></li>
            <li><a class="dropdown-item" href="{{ url('/services/web-dev') }}">Web Development Services</a></li>
            <li><a class="dropdown-item" href="{{ url('/services/web-design') }}">Web Design Services</a></li>
            <li><a class="dropdown-item" href="{{ url('/services/worepress') }}">WordPress Development</a></li>
            <li><a class="dropdown-item" href="{{ url('/services/seo') }}">SEO Optimization Services</a></li>
            <li><a class="dropdown-item" href="{{ url('/services/digital-market') }}">Digital Marketing Services</a></li>
            <li><a class="dropdown-item" href="{{ url('/services/video-edit') }}">Video Editing Services</a></li>
            <li><a class="dropdown-item" href="{{ url('/services/logo-design') }}">Logo Design Services</a></li>
            <li><a class="dropdown-item" href="{{ url('/services/software-dev') }}">Software Development Services</a></li>
            <li><a class="dropdown-item" href="{{ url('/services/ai-software-dev') }}">AI Software Development</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/pricing') }}">PRICING</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/blogs') }}">BLOGS</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/technology') }}">TECHNOLOGY</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/events') }}">EVENTS</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">CONTACT US</a></li>
      </ul>
    </div>
  </div>
</nav>

<style>
.navbar {
  z-index: 1030;
  padding: 4px 0;
  height: 65px;
  top: 28px;
  position: fixed;
  width: 100%;
}
.navbar-brand img { max-height: 45px; transition: all 0.3s ease-in-out; }

/* ===== Text Logo ===== */
.brand-text-logo {
  gap: 10px;
  text-decoration: none;
  padding-left: 6px;
}
.brand-text-logo .brand-globe {
  font-size: 32px;
  background: linear-gradient(135deg, #0d6efd, #00c6ff);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  color: #0d6efd;
  transition: transform 0.6s ease;
}
.brand-text-logo:hover .brand-globe { transform: rotate(360deg); }
.brand-text-logo .brand-name {
  font-family: 'Montserrat', system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
  font-weight: 900;
  font-size: 24px;
  letter-spacing: 1.5px;
  color: #193370;
  line-height: 1;
  white-space: nowrap;
}
.brand-text-logo .brand-accent { color: #0d6efd; }
.navbar-nav .nav-link {
  font-weight: 500;
  color: #333;
  padding: 6px 12px;
  font-size: 15px;
  transition: color 0.3s;
}
.navbar-nav .nav-link:hover,
.navbar-nav .nav-link.active { color: #0d6efd; }

/* ===== Custom Hamburger ===== */
.custom-toggler {
  border: none;
  background: #193370;
  padding: 8px;
  border-radius: 10px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 5px;
  transition: all 0.3s ease;
}
.custom-toggler .toggler-icon {
  width: 24px;
  height: 3px;
  background: #fff;
  border-radius: 2px;
  transition: all 0.3s ease;
}
.custom-toggler:hover {
  background: #0d6efd;
  box-shadow: 0 0 10px rgba(13,110,253,0.6);
  transform: scale(1.08);
}
.custom-toggler[aria-expanded="true"] .toggler-icon:nth-child(1) {
  transform: rotate(45deg) translate(5px, 5px);
}
.custom-toggler[aria-expanded="true"] .toggler-icon:nth-child(2) {
  opacity: 0;
}
.custom-toggler[aria-expanded="true"] .toggler-icon:nth-child(3) {
  transform: rotate(-45deg) translate(6px, -6px);
}

/* ===== Dropdown Services Menu ===== */
.services-menu {
  display: none;
  opacity: 0;
  transition: opacity 0.3s ease;
  z-index: 2000;
  border-radius: 10px;
  background: #fff;
  backdrop-filter: blur(8px) saturate(150%);
  -webkit-backdrop-filter: blur(8px) saturate(150%);
}
.navbar .dropdown:hover .services-menu {
  display: block;
  opacity: 1;
}
.services-heading {
  display: block;
  margin-bottom: 10px;
  color: #01090dff;
  font-size: 25px;
  font-weight: bold;
}
.services-menu .dropdown-item {
  color: #1d4190ff;
  position: relative;
  padding-left: 25px;
  font-weight: 500;
  transition: all 0.3s ease;
}
.services-menu .dropdown-item::before {
  content: "↘";
  position: absolute;
  left: 5px;
  color: #00d4ff;
  transition: transform 0.3s ease, content 0.3s ease;
}
.services-menu .dropdown-item:hover {
  color: #1100ff9a;
  padding-left: 28px;
}
.services-menu .dropdown-item:hover::before {
  content: "→";
  transform: translateX(3px);
}

@media (max-width: 768px) {
  .navbar { height: auto; padding: 6px 0; top: 40px; }
  .navbar-brand img { max-height: 30px; }
  .brand-text-logo .brand-globe { font-size: 24px; }
  .brand-text-logo .brand-name { font-size: 18px; letter-spacing: 1px; }
  .services-menu { backdrop-filter: none; background:#fff; }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const navLinks = document.querySelectorAll(".navbar-nav .nav-link, .navbar-nav .dropdown-item");
  const navCollapse = document.getElementById("navMenu");
  const bsCollapse = new bootstrap.Collapse(navCollapse, { toggle: false });

  navLinks.forEach(function (l) {
    l.addEventListener("click", function () {
      if (navCollapse.classList.contains("show")) {
        bsCollapse.hide(); // close menu
      }
    });
  });
});
</script>


<!-- 🔹 Side Button with Water Glow -->
<a href="#" class="side-btn" data-bs-toggle="modal" data-bs-target="#appointmentModal">
    Book an Appointment
</a>

<style>
.side-btn {
    position: fixed;
    top: 50%; 
    right: 0;
    transform: translateY(-50%);
    background: #0d6efd;
    color: #fff;
    padding: 12px 10px;
    font-size: 15px;
    font-weight: 600;
    border-radius: 8px 0 0 8px;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    transition: background 0.3s ease;
    z-index: 1050;
    overflow: hidden; 
}
.side-btn:hover {
    background: #193370;
}
.side-btn::before {
    content: "";
    position: absolute;
    top: -100%;
    left: -100%;
    width: 300%;
    height: 300%;
    background: radial-gradient(circle, rgba(255,255,255,0.2) 15%, transparent 70%);
    animation: water-glow 6s infinite linear;
    transform: rotate(25deg);
    pointer-events: none; 
}

/* 🔹 Glow animation */
@keyframes water-glow {
    0%   { transform: translate(-50%, -50%) rotate(25deg); }
    50%  { transform: translate(0%, 0%) rotate(25deg); }
    100% { transform: translate(-50%, -50%) rotate(25deg); }
}

/* 🔹 Mobile Responsive */
@media (max-width: 768px) {
    .side-btn {
        top: auto; 
        bottom: 20px; 
        right: 20px; 
        transform: none;
        border-radius: 50px; 
        padding: 12px 18px;
        font-size: 14px;
    }
}
</style>




<!-- Appointment Modal -->
@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show m-3" role="alert" id="globalSuccessMsg">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif

<div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content glassy-modal">
      <div class="modal-header border-0">
        <h5 class="modal-title">Book an Appointment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        <!-- Appointment Form -->
        <form action="{{ route('appointment.store') }}" method="POST" id="appointmentForm">
          @csrf
<div class="mb-3">
  <label for="appointment_time" class="form-label">Select a Date & Time</label>
  <input type="datetime-local" 
         name="appointment_time" 
         class="form-control" 
         id="appointment_time" 
         required>
</div>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Please share anything...</label>
            <textarea name="notes" class="form-control" rows="3"></textarea>
          </div>

          <button type="submit" class="btn btn-glossy w-100">Schedule Event</button>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
.glassy-modal {
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(12px) saturate(180%);
  -webkit-backdrop-filter: blur(12px) saturate(180%);
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  box-shadow: 0 8px 40px rgba(0,0,0,0.4);
  overflow: hidden;
  position: relative;
}
.glassy-modal::before {
  content: "";
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle at center, rgba(255,255,255,0.25) 0%, transparent 70%);
  transform: rotate(25deg);
  animation: glossy-move 8s linear infinite;
  pointer-events: none;
}
@keyframes glossy-move {
  0% { transform: translate(-30%, -30%) rotate(25deg); }
  50% { transform: translate(30%, 30%) rotate(25deg); }
  100% { transform: translate(-30%, -30%) rotate(25deg); }
}
.glassy-modal .modal-title {
  font-weight: 700;
  color: #fff;
  text-shadow: 0 2px 8px rgba(0,0,0,0.5);
}
.glassy-modal .btn-close {
  filter: invert(1);
  opacity: 0.7;
}
.glassy-modal .btn-close:hover {
  opacity: 1;
}
.glassy-modal .form-control {
  background: rgba(255,255,255,0.2);
  border: 1px solid rgba(255,255,255,0.4);
  color: #fff;
  border-radius: 10px;
}
.glassy-modal .form-control:focus {
  background: rgba(255,255,255,0.3);
  border-color: #4b6cff;
  box-shadow: 0 0 12px rgba(75,108,255,0.6);
  color: #fff;
}
.glassy-modal .form-label {
  color: #fff;
  font-weight: 500;
}
.btn-glossy {
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  border: none;
  border-radius: 30px;
  padding: 12px;
  font-weight: 600;
  color: #fff;
  box-shadow: 0 4px 20px rgba(0,114,255,0.5);
  transition: all 0.3s ease;
}
.btn-glossy:hover {
  background: linear-gradient(135deg,#0052cc,#0099cc);
  box-shadow: 0 6px 24px rgba(0,114,255,0.7);
}
.glassy-modal .form-control::placeholder {
  color: rgba(255,255,255,0.8);
}
</style>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    let now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset()); 
    let minDateTime = now.toISOString().slice(0,16);
    let max = new Date();
    max.setDate(max.getDate() + 30);
    max.setMinutes(max.getMinutes() - max.getTimezoneOffset());
    let maxDateTime = max.toISOString().slice(0,16);
    let input = document.getElementById("appointment_time");
    if(input){
      input.min = minDateTime;
      input.max = maxDateTime;
    }
  });
</script>

<!-- Auto-close Modal Script -->
@if(session('success'))
<script>
  document.addEventListener("DOMContentLoaded", function() {
    var modalEl = document.getElementById('appointmentModal');
    if (modalEl) {
      var modalInstance = bootstrap.Modal.getInstance(modalEl);

      if (!modalInstance) {
        modalInstance = new bootstrap.Modal(modalEl);
      }
      modalInstance.hide();
    }
setTimeout(function(){
  let successMsg = document.getElementById('globalSuccessMsg');
  if(successMsg){
    successMsg.classList.remove('show');
    successMsg.addEventListener('transitionend', () => successMsg.remove());
  }
}, 3000);
  });
</script>
@endif



<!-- WhatsApp Floating Button -->
<section id="whatsapp-float">
  <a href="https://wa.me/message/GSBCLOZGWHQII1" 
     class="whatsapp-float-btn" 
     target="_blank" 
     aria-label="Chat on WhatsApp">
      <i class="bi bi-whatsapp"></i>
  </a>
</section>

<style>
#whatsapp-float {
  position: fixed;
  right: 25px;
  bottom: 25px;
  z-index: 1050;
}

.whatsapp-float-btn {
  background: linear-gradient(135deg, #25d366, #128c7e);
  color: #fff;
  font-size: 28px;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  box-shadow: 0 6px 20px rgba(18, 140, 126, 0.4);
  transition: all 0.3s ease;
  animation: pulse 2s infinite;
}

.whatsapp-float-btn:hover {
  transform: scale(1.1);
  box-shadow: 0 8px 24px rgba(18, 140, 126, 0.6);
}

@keyframes pulse {
  0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.6); }
  70% { box-shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
  100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
}

@media (max-width: 768px) {
  #whatsapp-float {
    right: 10px;
    bottom: 50%;
    transform: translateY(50%);
  }
}
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">




<!--  Footer-->
<footer class="footer bg-black text-light pt-5 pb-4 mt-5">
  <div class="container">
    <div class="row">

      <!-- Column 1: Company Info -->
      
      <div class="col-md-4 mb-4">
       <div class="text-logo">
       <span>OPEN</span> WORLD IT
       </div>
       <br>
        <p class="footer-desc">
          <b>Open World IT</b> has been delivering complete IT solutions since 2018. 
          We specialize in Consulting, Full-Stack Development, Backend & Web Development, 
          Web Design, WordPress, SEO, Digital Marketing, Video Editing, Logo Design, 
          Software Development, and AI-powered solutions.
        </p>
      </div>

      <!-- Column 2: Quick Links -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold text-primary">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="{{ url('/') }}">Home</a></li>
          <li><a href="{{ url('/about') }}">About Us</a></li>
          <li><a href="{{ url('/blogs') }}">Blogs</a></li>
          <li><a href="{{ url('/contact') }}">Contact</a></li>
        </ul>
      </div>

      <!-- Column 3: Digital Footprints -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold text-primary">Contact Us</h5>
        <ul class="list-unstyled">
          <li><p><b>Address:</b> Office No-22, 2nd Floor, Near Grain Market, Machhiwara, Punjab, 141115</p></li>
          <li><b>Call:</b> +91 9501637239</li>
          <li><b>Mail:</b> info@openworldit.com</li>
        </ul>
      </div>

    </div>

    <!-- Bottom Bar -->
    <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-3">
      <small>© {{ date('Y') }} Open World IT. All rights reserved.</small>
      <a href="{{ url('/privacy') }}">Privacy Policy</a>
    </div>
  </div>
</footer>

<style>
.footer {
  font-size: 14px;
}

.footer h5 {
  margin-bottom: 15px;
}

.footer a {
  color: #ccc; /* default light gray */
  text-decoration: none;
  transition: color 0.3s ease;
}

.footer a:hover {
  color: #0d6efd !important; /* highlight on hover */
}

.footer-desc {
  font-size: 13px;
  line-height: 1.6;
  color: #ddd; /* brighter than muted */
}

.text-logo {
  font-family: 'Montserrat', sans-serif;
  font-weight: 900;
  font-size: 2rem;
  text-transform: uppercase;
  letter-spacing: 2px;
  color: #fff;
  margin: 0;
  padding: 0;
}
.text-logo span {
  color: #4b6cff;
}
</style>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>

