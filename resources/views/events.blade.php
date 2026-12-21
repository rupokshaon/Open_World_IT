@extends('layouts.app')

@section('title', 'Events - Future Digital IT | Tech Talks, Workshops & Digital Summits')
@section('meta_description', 'Join Future Digital IT events including tech talks, workshops, and summits on web development, AI, SEO, digital marketing, and innovation. Stay updated with our latest events.')
@section('meta_keywords', 'Future Digital IT Events, Tech Talks, Workshops, Digital Summits, Web Development, SEO, AI, Digital Marketing, IT Training, Future Digital IT Workshops')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/events" />

<!-- Open Graph -->
<meta property="og:title" content="Events - Future Digital IT | Tech Talks & Workshops" />
<meta property="og:description" content="Discover Future Digital IT events: tech talks, summits & training sessions on web development, AI, SEO, and digital marketing." />
<meta property="og:image" content="{{ asset('images/events/thailand event.jpg') }}" />
<meta property="og:url" content="https://futuredigitalit.com/events" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Future Digital IT Events" />
<meta name="twitter:description" content="Explore workshops, webinars & digital summits hosted by Future Digital IT." />
<meta name="twitter:image" content="{{ asset('images/events/thailand event.jpg') }}" />

<!-- JSON-LD Event Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Event",
  "name": "Future Digital IT - Tech Events & Workshops",
  "startDate": "2025-11-15T09:00",
  "endDate": "2025-11-15T17:00",
  "eventAttendanceMode": "https://schema.org/MixedEventAttendanceMode",
  "eventStatus": "https://schema.org/EventScheduled",
  "location": {
    "@type": "Place",
    "name": "Future Digital IT Virtual & In-Person Events",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Chandigarh University",
      "addressLocality": "Chandigarh",
      "addressCountry": "India"
    }
  },
  "image": [
    "https://futuredigitalit.com/images/events-cover.jpg"
  ],
  "description": "Future Digital IT organizes tech talks, workshops, and summits on Full-Stack Development, SEO, Digital Marketing, and AI innovations.",
  "organizer": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com"
  }
}
</script>
@endpush


@section('content')





<!-- 🔹 Event Hero Section -->
<section class="event-hero d-flex align-items-center text-white"
         style="position: relative; min-height: 80vh; overflow: hidden;">
    
    <div class="bg-overlay"
         style="background: url('{{ asset('images/events/thailand event.jpg') }}') center/cover no-repeat;
                position: absolute; inset: 0; z-index: -1;">
    </div>

    <div class="overlay" style="
        background: linear-gradient(135deg,rgba(0, 51, 153, 0.8),rgba(205, 185, 72, 0.4),rgba(88, 16, 232, 0.7));
        position: absolute; inset: 0; z-index: 0;">
    </div>
    <div class="container text-center position-relative" style="z-index: 2;">
        <h1 class="display-5 fw-bold mb-3">🌍 Future Digital IT – Global Tech Event</h1>
        <h2 class="fw-bold mb-4 text-warning">"Innovating Tomorrow, Today"</h2>
        <p class="lead mb-5">Join us as we explore the future of technology, AI, and digital transformation.</p>
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 mb-4">
            <span class="badge rounded-pill bg-danger px-4 py-2">25TH SEPTEMBER</span>
            <span class="badge rounded-pill bg-primary px-4 py-2">2024</span>
            <span class="badge rounded-pill bg-dark px-4 py-2"><i class="fas fa-map-marker-alt"></i> THAILAND</span>
        </div>

        <a href="{{ url('/contact') }}" class="btn btn-lg btn-warning fw-bold shadow">Book a Meeting</a>
    </div>
</section>

<style>
.event-hero {
  font-family: 'Poppins', sans-serif;
}
.event-hero h1, .event-hero h2 {
  text-shadow: 0 3px 15px rgba(0,0,0,0.6);
}
.event-hero .btn {
  border-radius: 30px;
  padding: 12px 30px;
  transition: all 0.3s ease-in-out;
}
.event-hero .btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 25px rgba(255,193,7,0.7);
}
</style>



<!-- 🔹 Event Details Section -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center g-4">
      
      <!-- Left Content -->
      <div class="col-md-7">
        <h2 class="fw-bold mb-4 text-primary">Meet Us At Techsauce Global Summit 2024</h2>
        <p>
          Techsauce Global Summit stands as one of the most influential tech events in Asia, 
          bringing together visionaries, startups, global tech giants, and industry leaders under one roof. 
          Hosted in <b>Thailand</b>, this year’s event will feature 
          <b>600+ speakers</b>, <b>3,000 exhibitors</b>, and over <b>12,000 participants</b>, 
          offering endless opportunities for networking and collaboration.
        </p>
        <p>
          <b>Future Digital IT</b> is proud to be part of Techsauce Global Summit 2025, 
          showcasing our expertise in <b>AI-powered solutions</b>, <b>web & software development</b>, 
          and <b>digital transformation strategies</b>. We’re here to help you unlock 
          new possibilities for growth and success.
        </p>
        <p>
          Join us on <b>25th September 2024</b>, Thailand, and let’s shape the future of technology together!
        </p>
      </div>

      <div class="col-md-5 text-center">
        <img src="{{ asset('images/events/techsauce.jpg') }}" 
             alt="Techsauce Global Summit" 
             class="img-fluid rounded shadow">
      </div>
    </div>
  </div>
</section>

<!-- 🔹 Events Section -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="fw-bold text-center mb-5">Our Latest Events & Conferences</h2>

    <div class="text-center mb-4">
      <button class="btn btn-outline-primary mx-1 filter-btn active" data-filter="all">All</button>
      <button class="btn btn-outline-primary mx-1 filter-btn" data-filter="upcoming">Upcoming</button>
      <button class="btn btn-outline-primary mx-1 filter-btn" data-filter="past">Past</button>
    </div>

    <div class="row g-4" id="event-list">

      <!-- Event 1 -->
      <div class="col-md-4 event-card upcoming">
        <div class="card h-100 shadow border-0">
          <img src="{{ asset('images/events/event1.jpg') }}" class="card-img-top" alt="Event 1">
          <div class="card-body">
            <h5 class="fw-bold">Tech Innovation Summit 2026</h5>
            <p class="small text-muted mb-2">📅 May 15, 2026</p>
            <p class="text-muted">An international forum highlighting the future of AI, Cloud, and Web technologies with global industry leaders.</p>
          </div>
        </div>
      </div>

      <!-- Event 2 -->
      <div class="col-md-4 event-card past">
        <div class="card h-100 shadow border-0">
          <img src="{{ asset('images/events/event2.jpg') }}" class="card-img-top" alt="Event 2">
          <div class="card-body">
            <h5 class="fw-bold">Techsauce Global Summit 2024</h5>
            <p class="small text-muted mb-2">📅 September 25, 2024</p>
            <p class="text-muted">Asia’s leading tech gathering with 600+ speakers, 3,000 exhibitors, and 12,000+ participants from across the globe.</p>
          </div>
        </div>
      </div>

      <!-- Event 3 -->
      <div class="col-md-4 event-card upcoming">
        <div class="card h-100 shadow border-0">
          <img src="{{ asset('images/events/event3.jpg') }}" class="card-img-top" alt="Event 3">
          <div class="card-body">
            <h5 class="fw-bold">Digital Marketing Bootcamp 2026</h5>
            <p class="small text-muted mb-2">📅 February 28, 2026</p>
            <p class="text-muted">A hands-on workshop to master SEO, PPC, and Social Media campaigns with practical strategies for growth.</p>
          </div>
        </div>
      </div>

      <!-- Event 4 -->
      <div class="col-md-4 event-card past">
        <div class="card h-100 shadow border-0">
          <img src="{{ asset('images/events/event4.jpg') }}" class="card-img-top" alt="Event 4">
          <div class="card-body">
            <h5 class="fw-bold">AI Hackathon 2025</h5>
            <p class="small text-muted mb-2">📅 January 5, 2025</p>
            <p class="text-muted">A 48-hour global challenge where developers and innovators create real-world AI-powered applications.</p>
          </div>
        </div>
      </div>

      <!-- Event 5 -->
      <div class="col-md-4 event-card past">
        <div class="card h-100 shadow border-0">
          <img src="{{ asset('images/events/event5.jpg') }}" class="card-img-top" alt="Event 5">
          <div class="card-body">
            <h5 class="fw-bold">Hack Season Conference Bangkok</h5>
            <p class="small text-muted mb-2">📅 November 5, 2024</p>
            <p class="text-muted">A dynamic international conference uniting Web3, blockchain, and fintech communities for collaboration and growth.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const filterBtns = document.querySelectorAll(".filter-btn");
  const eventCards = document.querySelectorAll(".event-card");
  const eventList = document.getElementById("event-list");

  filterBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      filterBtns.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      const filter = btn.getAttribute("data-filter");
      eventCards.forEach((card) => {
        card.classList.add("fade-out");
      });
      setTimeout(() => {
        eventCards.forEach((card) => {
          card.style.display = "none";
          if (filter === "all" || card.classList.contains(filter)) {
            card.style.display = "block";
            card.classList.remove("fade-out");
            card.classList.add("fade-in");
          }
        });
      }, 300);
    });
  });
});
</script>
<style>
.filter-btn.active {
  background-color: #0d6efd;
  color: #fff;
}

.event-card {
  transition: all 0.4s ease;
}
.fade-out {
  opacity: 0;
  transform: scale(0.9);
}
.fade-in {
  opacity: 1;
  transform: scale(1);
  animation: fadeInAnim 0.5s ease;
}
@keyframes fadeInAnim {
  from {
    opacity: 0;
    transform: translateY(20px) scale(0.9);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}
</style>



<!-- 🔹 Call to Action -->
<section class="py-5 text-center text-white cta-section">
    <div class="container">
        <h2 class="fw-bold">Want to Join Our Next Event?</h2>
        <p class="mb-4">Stay tuned for exciting tech talks, workshops, and summits.</p>
        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg rounded-pill shadow btn-cta">Contact Us</a>
    </div>
</section>

<style>
/* CTA Background */
.cta-section {
  background: linear-gradient(135deg, #193370, #dd931b2b, #a41cd5ff);
  background-size: 300% 300%;
  animation: gradientMove 12s ease infinite;
  position: relative;
  overflow: hidden;
}
@keyframes gradientMove {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

/* CTA Button */
.btn-cta {
  background: #fff;
  color: #193370;
  font-weight: 600;
  padding: 14px 32px;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}
.btn-cta::after {
  content: "";
  position: absolute;
  top: 0; left: -100%;
  width: 100%; height: 100%;
  background: linear-gradient(120deg, transparent, rgba(255,255,255,0.4), transparent);
  transition: all 0.5s;
}
.btn-cta:hover::after {
  left: 100%;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const btn = document.querySelector(".btn-cta");

  // Button hover effect JS
  btn.addEventListener("mouseenter", () => {
    btn.style.transform = "scale(1.1)";
    btn.style.boxShadow = "0 8px 25px rgba(255,255,255,0.6)";
  });
  btn.addEventListener("mouseleave", () => {
    btn.style.transform = "scale(1)";
    btn.style.boxShadow = "0 6px 20px rgba(0,0,0,0.25)";
  });

  // Background floating effect JS
  const cta = document.querySelector(".cta-section");
  let x = 0;
  setInterval(() => {
    x += 1;
    cta.style.backgroundPosition = `${x % 200}% 50%`;
  }, 100);
});
</script>

