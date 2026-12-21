@extends('layouts.app')
@section('title', 'Contact Us - Future Digital IT')
@section('meta_description', 'Get in touch with Future Digital IT for full-stack development, SEO, digital marketing, video editing, and logo design services. Call us or drop a message today!')
@section('meta_keywords', 'Contact Future Digital IT, Get in Touch, IT Services Support, Web Development Contact, SEO Agency Contact, Digital Marketing Help, Video Editing Service Contact, Logo Design Inquiry')

@push('head')
<!-- Canonical -->
<link rel="canonical" href="https://futuredigitalit.com/contact" />

<!-- Open Graph -->
<meta property="og:title" content="Contact Future Digital IT" />
<meta property="og:description" content="Reach out to Future Digital IT for IT consulting, web development, SEO, and creative services. We're here to help your business grow." />
<meta property="og:image" content="{{ asset('images/logo.png') }}" />
<meta property="og:url" content="https://futuredigitalit.com/contact" />
<meta property="og:type" content="website" />

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Contact Future Digital IT" />
<meta name="twitter:description" content="Let’s talk about your project. Get in touch with our experts today." />
<meta name="twitter:image" content="{{ asset('images/logo.png') }}" />

<!-- JSON-LD Contact Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ContactPage",
  "url": "https://futuredigitalit.com/contact",
  "mainEntity": {
    "@type": "Organization",
    "name": "Future Digital IT",
    "url": "https://futuredigitalit.com",
    "logo": "https://futuredigitalit.com/images/logo.png",
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+91-9501637239",
      "contactType": "customer service",
      "areaServed": "Worldwide",
      "availableLanguage": ["English", "Hindi", "Bengali"]
    }
  }
}
</script>
@endpush

@section('content')





<!-- 🔹 Contact Logo Header-->
<div class="contact-header d-flex align-items-center justify-content-center">
  <div class="text-logo">
    <span> FUTURE</span> DIGITAL IT
  </div>
</div>

<section class="py-5 contact-section">
  <div class="container">
    <div class="row g-5 align-items-start">

      <!-- 🔹 Contact Form -->
      <div class="col-lg-7">
        <div class="shadow-lg rounded bg-white p-4 p-md-5">
          <h2 class="fw-bold mb-4 text-primary">Send Us A Message</h2>

          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif

          <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Name*" required>
              </div>
              <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="Email*" required>
              </div>

              <div class="col-md-4">
                <select id="country" name="country" class="form-select" required>
                  <option value="">Select Country</option>
                </select>
              </div>
              <div class="col-md-4">
                <input type="text" name="state" class="form-control" placeholder="State">
              </div>
              <div class="col-md-4">
                <input type="text" name="city" class="form-control" placeholder="City">
              </div>

              <div class="col-md-6 d-flex">
                <span id="country-code" class="input-group-text">+</span>
                <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
              </div>

              <div class="col-md-6">
                <select name="find_us" class="form-select">
                  <option value="">How did you hear about us?</option>
                  <option value="Website">Website</option>
                  <option value="Facebook">Facebook</option>
                  <option value="Instagram">Instagram</option>
                  <option value="Reference">Reference</option>
                  <option value="Others">Others</option>
                </select>
              </div>

              <div class="col-12">
                <textarea name="message" rows="4" class="form-control" placeholder="Your message*" required></textarea>
              </div>

              <div class="col-12 text-center">
                <button type="submit" class="btn btn-gradient px-5 py-2 mt-2">Submit</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- 🔹 Contact Info -->
      <div class="col-lg-5">
        <div class="info-card-box shadow-lg rounded p-4 p-md-5 text-white">
          <h2 class="fw-bold mb-4">Contact Information</h2>

          <div class="d-flex align-items-start mb-4">
            <div class="icon-circle me-3"><i class="fas fa-envelope"></i></div>
            <div>
              <h6 class="mb-1">Email</h6>
              <p class="mb-0">info@futuredigitalit.com</p>
            </div>
          </div>

          <div class="d-flex align-items-start mb-4">
            <div class="icon-circle me-3"><i class="fas fa-phone-alt"></i></div>
            <div>
              <h6 class="mb-1">Phone</h6>
              <p class="mb-0">+91 9501637239 </p>
            </div>
          </div>

          <div class="d-flex align-items-start">
            <div class="icon-circle me-3"><i class="fas fa-map-marker-alt"></i></div>
            <div>
              <h6 class="mb-1">Address</h6>
              <p class="mb-0">Office No-22, 2nd Floor, Near Grain Market, Machhiwara, Punjab, 141115</p>
            </div>
          </div>
        </div>

        <!-- 🔹 Map -->
        <div class="map-container shadow rounded overflow-hidden mt-4">
<iframe 
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3433.7486950481464!2d76.19664347501305!3d30.914742574512624!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39101f9cf5d7d9f1%3A0x2d6a9e51a9dbb3e2!2sGrain%20Market%2C%20Machhiwara%2C%20Punjab%20141115!5e0!3m2!1sen!2sin!4v1730810000000!5m2!1sen!2sin" 
  width="100%" 
  height="250" 
  style="border:0;" 
  allowfullscreen="" 
  loading="lazy" 
  referrerpolicy="no-referrer-when-downgrade">
</iframe>

        </div>
      </div>
    </div>
  </div>
</section>

@endsection

<!-- 🔹 Page Specific CSS -->
<style>
/* Contact Header below navbar */
.contact-header {
  background: linear-gradient(135deg, #0a0a0a, #0d1b2a);
  border-bottom: 2px solid #0072ff;
  padding: 14px 0;
  width: 100%;
  margin-top: calc(65px + 28px); /* Top bar (28px) + Navbar (65px) */
  position: relative; /* Sticky bad diye relative rakhlam */
  z-index: 900;
}


/* Horizontal Overflow Fix */
    html, body {
    overflow-x: hidden;
    width: 100%;
    margin: 0;
    padding: 0;
}


    @media (max-width: 768px) {
    .contact-header {
        margin-top: 0 !important;
        padding: 20px 0;
    }
    .contact-section {
        padding-left: 0;
        padding-right: 0;
        overflow-x: hidden;
    }
    .text-logo {
        font-size: 1.5rem;
    }
    .container {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: hidden;
    }
    .col-md-6.d-flex {
        flex-wrap: nowrap;
    }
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

/* Contact Section Gradient */
.contact-section {
  position: relative;
  background: linear-gradient(to bottom, #1a0a3d, #5b2ca4);
  background-size: 200% 200%;
  animation: gradientFlow 12s ease infinite;
}
@keyframes gradientFlow {
  0% { background-position: 50% 0%; }
  50% { background-position: 50% 100%; }
  100% { background-position: 50% 0%; }
}

/* Form Controls */
.form-control, .form-select {
  background: #f8f9fa;
  border-radius: 6px;
  border: 1px solid #ddd;
}
.form-control:focus, .form-select:focus {
  border-color: #8962dcba;
  box-shadow: 0 0 6px rgba(236, 202, 236, 0.76);
}
#country-code {
  background: #4605eaff;
  color: #fff;
  font-weight: 600;
  border-radius: 6px 0 0 6px;
}

/* Submit Button */
.btn-gradient {
  position: relative;
  overflow: hidden;
  background: linear-gradient(135deg,#0072ff,#00c6ff);
  color: #fff;
  font-weight: 600;
  border: none;
  border-radius: 30px;
  transition: 0.3s;
  z-index: 1;
}
.btn-gradient:hover {
  background: linear-gradient(135deg,#0052cc,#0099cc);
  box-shadow: 0 0 15px rgba(0,114,255,0.6);
}

/* Info Card */
.info-card-box {
  background: rgba(30, 30, 30, 0.1);
  backdrop-filter: blur(6px);
  border: 1px solid rgba(255,255,255,0.2);
}
.icon-circle {
  width: 50px; height: 50px;
  border-radius: 50%;
  background: rgba(255,255,255,0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.3rem;
  color: #fff;
}
.map-container iframe {
  border-radius: 8px;
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>


<!-- For Header -->
<script>
document.addEventListener("scroll", function() {
  const header = document.querySelector(".contact-header");
  if (window.scrollY > 50) {
    header.classList.add("scrolled");
  } else {
    header.classList.remove("scrolled");
  }
});
</script>

<!-- Countries & Codes Validation) -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const countries = {
"Afghanistan": "+93", "Albania": "+355", "Algeria": "+213", "Andorra": "+376", 
"Angola": "+244", "Argentina": "+54", "Armenia": "+374", "Australia": "+61", "Austria": 
"+43", "Azerbaijan": "+994", "Bahamas": "+1-242", "Bahrain": "+973", "Bangladesh": "+880", 
"Barbados": "+1-246", "Belarus": "+375", "Belgium": "+32", "Belize": "+501", "Benin": "+229", 
"Bhutan": "+975", "Bolivia": "+591", "Bosnia and Herzegovina": "+387", "Botswana": "+267", 
"Brazil": "+55", "Brunei": "+673", "Bulgaria": "+359", "Burkina Faso": "+226", "Burundi": "+257", 
"Cambodia": "+855", "Cameroon": "+237", "Canada": "+1", "Chile": "+56", "China": "+86", "Colombia": 
"+57", "Costa Rica": "+506", "Croatia": "+385", "Cuba": "+53", "Cyprus": "+357", "Czech Republic": 
"+420", "Denmark": "+45", "Djibouti": "+253", "Dominican Republic": "+1-809", "Ecuador": "+593", 
"Egypt": "+20", "El Salvador": "+503", "Estonia": "+372", "Ethiopia": "+251", "Fiji": "+679", 
"Finland": "+358", "France": "+33", "Germany": "+49", "Ghana": "+233", "Greece": "+30", "Greenland": 
"+299", "Guatemala": "+502", "Haiti": "+509", "Honduras": "+504", "Hong Kong": "+852", "Hungary": 
"+36", "Iceland": "+354", "India": "+91", "Indonesia": "+62", "Iran": "+98", "Iraq": "+964", "Ireland": 
"+353", "Israel": "+972", "Italy": "+39", "Jamaica": "+1-876", "Japan": "+81", "Jordan": "+962", 
"Kazakhstan": "+7", "Kenya": "+254", "Kuwait": "+965", "Kyrgyzstan": "+996", "Laos": "+856", 
"Latvia": "+371", "Lebanon": "+961", "Lithuania": "+370", "Luxembourg": "+352", "Malaysia": "+60", 
"Maldives": "+960", "Mali": "+223", "Malta": "+356", "Mexico": "+52", "Moldova": "+373", "Monaco": 
"+377", "Mongolia": "+976", "Morocco": "+212", "Myanmar": "+95", "Namibia": "+264", "Nepal": "+977", 
"Netherlands": "+31", "New Zealand": "+64", "Nigeria": "+234", "North Korea": "+850", "Norway": "+47", 
"Oman": "+968", "Pakistan": "+92", "Panama": "+507", "Paraguay": "+595", "Peru": "+51", "Philippines": 
"+63", "Poland": "+48", "Portugal": "+351", "Qatar": "+974", "Romania": "+40", "Russia": "+7", "Rwanda": 
"+250", "Saudi Arabia": "+966", "Senegal": "+221", "Serbia": "+381", "Singapore": "+65", "Slovakia": 
"+421", "Slovenia": "+386", "South Africa": "+27", "South Korea": "+82", "Spain": "+34", "Sri Lanka": 
"+94", "Sudan": "+249", "Sweden": "+46", "Switzerland": "+41", "Syria": "+963", "Taiwan": "+886", 
"Tajikistan": "+992", "Tanzania": "+255", "Thailand": "+66", "Turkey": "+90", "Turkmenistan": "+993", 
"Uganda": "+256", "Ukraine": "+380", "United Arab Emirates": "+971", "United Kingdom": "+44", 
"United States": "+1", "Uruguay": "+598", "Uzbekistan": "+998", "Vatican City": "+379", "Venezuela": 
"+58", "Vietnam": "+84", "Yemen": "+967", "Zambia": "+260", "Zimbabwe": "+263"
  };

  const countrySelect = document.getElementById("country");
  const codeSpan = document.getElementById("country-code");


  for (let c in countries) {
    let option = document.createElement("option");
    option.value = c;
    option.textContent = c;
    countrySelect.appendChild(option);
  }


  countrySelect.addEventListener("change", function () {
    codeSpan.textContent = countries[this.value] || "+";
  });


  const form = document.querySelector("form");
  form.addEventListener("submit", function (e) {
    let name = form.querySelector("input[name='name']").value.trim();
    let email = form.querySelector("input[name='email']").value.trim();
    let phone = form.querySelector("input[name='phone']").value.trim();
    let message = form.querySelector("textarea[name='message']").value.trim();

 
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (name.length < 2) {
      alert("Name must be at least 2 characters long.");
      e.preventDefault();
      return;
    }
    if (!emailRegex.test(email)) {
      alert("Please enter a valid email address.");
      e.preventDefault();
      return;
    }
    if (!/^[0-9]+$/.test(phone) || phone.length < 8) {
      alert("Phone number must be at least 8 digits and contain only numbers.");
      e.preventDefault();
      return;
    }
    if (message.length < 10) {
      alert("Message must be at least 10 characters long.");
      e.preventDefault();
      return;
    }
  });
});
</script>

