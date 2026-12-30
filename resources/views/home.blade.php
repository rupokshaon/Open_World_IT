@extends('layouts.app')

@section('title', 'Home - Open World IT | Full-Stack Development, SEO, Digital Marketing & AI Solutions')
@section('meta_description', 'Open World IT provides end-to-end digital solutions including Full-Stack Development, SEO, Digital Marketing, AI Software, Video Editing & Logo Design. We help businesses grow with technology.')
@section('meta_keywords', 'Open World IT, Full-Stack Development, SEO Services, Digital Marketing, AI Software, Web Design, WordPress, Video Editing, Logo Design, Branding, PHP, Laravel, React, Vue, Software Solutions')

@php
  // ---------------------------------------------------------------
  // Page content (edit text here, the markup below renders it)
  // ---------------------------------------------------------------
  $services = [
    ['url' => 'services/it-consult',      'icon' => 'fa-solid fa-lightbulb',             'title' => 'IT Consulting',           'text' => 'Expert IT consulting to guide your digital transformation journey.'],
    ['url' => 'services/full-stack-dev',  'icon' => 'fa-solid fa-layer-group',           'title' => 'Full-Stack Development',  'text' => 'Laravel, PHP, React, Vue — complete frontend & backend solutions.'],
    ['url' => 'services/backend-dev',     'icon' => 'fa-solid fa-server',                'title' => 'Backend Development',     'text' => 'Robust, scalable, and secure backend systems tailored for your apps.'],
    ['url' => 'services/web-dev',         'icon' => 'fa-solid fa-code',                  'title' => 'Web Development',         'text' => 'Modern websites built with PHP, Laravel, and JavaScript frameworks.'],
    ['url' => 'services/web-design',      'icon' => 'fa-solid fa-pen-ruler',             'title' => 'Web Design',              'text' => 'Creative, user-friendly UI/UX design with HTML, CSS, JS & Figma.'],
    ['url' => 'services/worepress',       'icon' => 'fa-brands fa-wordpress',            'title' => 'WordPress Websites',      'text' => 'Custom WordPress websites for blogs, business, and eCommerce.'],
    ['url' => 'services/seo',             'icon' => 'fa-solid fa-magnifying-glass-chart','title' => 'SEO',                     'text' => 'On-page, off-page & technical SEO to improve your search ranking.'],
    ['url' => 'services/digital-market',  'icon' => 'fa-solid fa-bullhorn',              'title' => 'Digital Marketing',       'text' => 'Boost your brand with campaigns, social media & paid ads.'],
    ['url' => 'services/video-edit',      'icon' => 'fa-solid fa-film',                  'title' => 'Video Editing',           'text' => 'Professional video ads, YouTube editing, intros & outros.'],
    ['url' => 'services/logo-design',     'icon' => 'fa-solid fa-palette',               'title' => 'Logo Design',             'text' => 'Unique, memorable logo & brand identity design for your business.'],
    ['url' => 'services/software-dev',    'icon' => 'fa-solid fa-laptop-code',           'title' => 'Software Development',    'text' => 'Custom enterprise-grade software tailored to your requirements.'],
    ['url' => 'services/ai-software-dev', 'icon' => 'fa-solid fa-robot',                 'title' => 'AI Software Development', 'text' => 'Cutting-edge AI solutions & chatbot systems for automation.'],
  ];

  // Technology logos for the scrolling strip (files in public/images/tools)
  $tools = [
    'html5.png' => 'HTML5', 'css3.png' => 'CSS3', 'js.png' => 'JavaScript', 'laravel.png' => 'Laravel',
    'react.png' => 'React', 'php.png' => 'PHP', 'Python.png' => 'Python', 'mysql.png' => 'MySQL',
    'wordpress.png' => 'WordPress',
  ];

  $reasons = [
    ['icon' => 'fa-solid fa-users',   'title' => 'Experienced Professionals', 'text' => 'Our developers & designers bring years of industry experience, delivering secure, scalable, and future-ready digital solutions.'],
    ['icon' => 'fa-solid fa-bolt',    'title' => 'On-Time Delivery',          'text' => 'With agile methods & smart workflows, projects are delivered faster without compromising on quality or performance.'],
    ['icon' => 'fa-solid fa-rocket',  'title' => 'Innovation First',          'text' => 'We use the latest technologies & creative thinking to build digital products that give your business a competitive edge.'],
    ['icon' => 'fa-solid fa-headset', 'title' => 'Dedicated Support',         'text' => 'Our support team stays available to help you even after your project has been delivered.'],
  ];

  $steps = [
    ['icon' => 'fa-solid fa-compass',        'title' => 'Discover & Plan',  'text' => 'We learn your goals, audience and requirements, then agree on scope, timeline and budget.'],
    ['icon' => 'fa-solid fa-pen-ruler',      'title' => 'Design',           'text' => 'Wireframes and visual designs you can review, so the result looks exactly how you want.'],
    ['icon' => 'fa-solid fa-code',           'title' => 'Develop & Test',   'text' => 'Clean, secure code with regular updates, tested on every device before launch.'],
    ['icon' => 'fa-solid fa-chart-line',     'title' => 'Launch & Grow',    'text' => 'We go live, then keep improving with SEO, marketing and ongoing support.'],
  ];

  $models = [
    ['icon' => 'fa-solid fa-people-group', 'title' => 'Dedicated Team',
     'text' => 'A flexible pay-as-you-go team, perfect for projects that need focused attention or ongoing development.',
     'points' => ['Full control of the team', 'Guaranteed security', 'Estimated budget', 'Immense flexibility', 'Scale the team anytime']],
    ['icon' => 'fa-solid fa-file-signature', 'title' => 'Fixed Price',
     'text' => 'Best when you want a specific product, tool or website with clear features — for a fixed, agreed amount.',
     'points' => ['Precise price and timeline', 'Accurate scope', 'Transparent process', 'Minimal management', 'No setup fees']],
    ['icon' => 'fa-solid fa-clock', 'title' => 'Hourly Model',
     'text' => 'Ideal for ongoing help across different tasks. Pay only for the hours we work, with full flexibility.',
     'points' => ['Budget-friendly', 'Assured quality', 'No hidden costs', 'Monthly billing', 'Periodic reporting']],
  ];

  $testimonials = [
    ['img' => 'client1.jpg', 'name' => 'Sunny Prasad',      'role' => 'Co-Founder & CEO, Adsrivera',               'stars' => 5, 'text' => 'The Full-Stack Development service by Open World IT was excellent. They built our project from backend to frontend smoothly and delivered on time.'],
    ['img' => 'client2.jpg', 'name' => 'Vijay Kumar Karai', 'role' => 'Founder & CEO, AyurUniverse',               'stars' => 5, 'text' => 'We hired them for backend development, and their optimization doubled our API speed. They’re highly professional and reliable.'],
    ['img' => 'client3.jpg', 'name' => 'Anjali Sinha',      'role' => 'Founder & CEO, Aerion Global Services',     'stars' => 5, 'text' => 'Their Web Development was truly top-notch. Our website now looks stunning, performs fast, and feels premium. Thank you team!'],
    ['img' => 'client4.jpg', 'name' => 'Viren Anand',       'role' => 'Founder, Chandigarh, India',                'stars' => 4, 'text' => 'They completely revamped our old website into a modern, clean, and mobile-friendly version. Highly impressed by the design team.'],
    ['img' => 'client5.jpg', 'name' => 'Arif Poonawala',    'role' => 'Founder, Unique Solutions',                 'stars' => 5, 'text' => 'Their Digital Marketing boosted our traffic by 300%. The strategy, reporting, and ROI tracking were flawless.'],
    ['img' => 'client6.jpg', 'name' => 'Gunjan Raina',      'role' => 'CEO & Co-Founder, WelNez360',               'stars' => 5, 'text' => 'We worked with them for Logo Design and Video Editing. The creativity and quality were amazing, and the branding looks fantastic now.'],
  ];
@endphp

@push('head')
<!-- Canonical URL -->
<link rel="canonical" href="https://openworldit.com/" />

<!-- Open Graph -->
<meta property="og:title" content="Open World IT - Full-Stack Development, SEO, Digital Marketing & AI Solutions" />
<meta property="og:description" content="We deliver Full-Stack Development, SEO, Digital Marketing, Video Editing, Logo Design & AI-powered software to grow your business online." />
<meta property="og:image" content="{{ asset('images/logo.png') }}" />
<meta property="og:url" content="https://openworldit.com/" />
<meta property="og:type" content="website" />

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Open World IT | Digital Solutions" />
<meta name="twitter:description" content="Professional Full-Stack Development, SEO, Video Editing, Logo Design & AI solutions to grow your business." />
<meta name="twitter:image" content="{{ asset('images/logo.png') }}" />

<!-- JSON-LD Structured Data -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Open World IT",
  "url": "https://openworldit.com",
  "logo": "https://openworldit.com/images/logo.png",
  "sameAs": [
    "https://facebook.com/futuredigitalit",
    "https://linkedin.com/company/futuredigitalit",
    "https://twitter.com/futuredigitalit"
  ],
  "description": "Open World IT offers professional Full-Stack Development, SEO, Digital Marketing, Video Editing, Logo Design & AI-powered software solutions.",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+91-9501637239",
    "contactType": "customer service",
    "areaServed": "Worldwide",
    "availableLanguage": "English"
  }
}
</script>

<!-- Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* =====================================================================
   Open World IT — Landing page
   All styles are scoped to .owi so they never affect other pages.
   ===================================================================== */
.owi {
  --owi-ink: #0b1220;
  --owi-navy: #0a1633;
  --owi-brand: #193370;
  --owi-blue: #2563eb;
  --owi-cyan: #06b6d4;
  --owi-muted: #5b6478;
  --owi-line: #e6eaf2;
  --owi-surface: #f5f7fc;
  --owi-white: #ffffff;
  --owi-grad: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
  --owi-radius: 18px;
  --owi-shadow: 0 10px 30px rgba(15, 30, 70, 0.08);
  --owi-shadow-lg: 0 24px 60px rgba(15, 30, 70, 0.16);

  font-family: 'Plus Jakarta Sans', system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
  color: var(--owi-ink);
  background: var(--owi-white);
  overflow-x: clip;
}
.owi *, .owi *::before, .owi *::after { box-sizing: border-box; }
.owi h1, .owi h2, .owi h3, .owi h4 { font-family: inherit; letter-spacing: -0.02em; }
.owi a { text-decoration: none; }
.owi img { max-width: 100%; }

.owi-section { padding: 96px 0; }
.owi-section--tint { background: var(--owi-surface); }

/* Section heading */
.owi-head { max-width: 720px; margin: 0 auto 56px; text-align: center; }
.owi-head--left { margin-left: 0; text-align: left; }
.owi-eyebrow {
  display: inline-flex; align-items: center; gap: 8px;
  font-size: 13px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase;
  color: var(--owi-blue);
  background: rgba(37, 99, 235, .08);
  padding: 7px 14px; border-radius: 999px; margin-bottom: 16px;
}
.owi-h2 { font-size: clamp(1.9rem, 3.4vw, 2.75rem); font-weight: 800; line-height: 1.15; margin: 0 0 16px; color: var(--owi-ink); }
.owi-lead { font-size: 1.075rem; line-height: 1.75; color: var(--owi-muted); margin: 0; }
.owi-grad-text {
  background: var(--owi-grad);
  -webkit-background-clip: text; background-clip: text;
  -webkit-text-fill-color: transparent; color: var(--owi-blue);
}

/* Buttons */
.owi-btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 10px;
  padding: 15px 28px; border-radius: 999px;
  font-weight: 700; font-size: 1rem; line-height: 1;
  border: 2px solid transparent; cursor: pointer;
  transition: transform .25s ease, box-shadow .25s ease, background .25s ease, color .25s ease, border-color .25s ease;
}
.owi-btn i { transition: transform .25s ease; }
.owi-btn:hover i.fa-arrow-right { transform: translateX(4px); }
.owi-btn--primary { background: var(--owi-grad); color: #fff; box-shadow: 0 10px 25px rgba(37, 99, 235, .35); }
.owi-btn--primary:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 16px 34px rgba(37, 99, 235, .45); }
.owi-btn--ghost { background: rgba(255,255,255,.06); color: #fff; border-color: rgba(255,255,255,.25); }
.owi-btn--ghost:hover { color: #fff; background: rgba(255,255,255,.14); border-color: rgba(255,255,255,.45); }
.owi-btn--light { background: #fff; color: var(--owi-brand); }
.owi-btn--light:hover { color: var(--owi-blue); transform: translateY(-2px); box-shadow: 0 14px 30px rgba(0,0,0,.18); }
.owi-btn--outline { background: transparent; color: var(--owi-brand); border-color: var(--owi-line); }
.owi-btn--outline:hover { color: var(--owi-blue); border-color: var(--owi-blue); }
.owi-btn:focus-visible { outline: 3px solid rgba(6, 182, 212, .6); outline-offset: 3px; }

/* ---------------- Hero ---------------- */
.owi-hero {
  position: relative; isolation: isolate;
  background: var(--owi-navy);
  color: #fff;
  padding: 96px 0 110px;
  overflow: hidden;
}
.owi-hero::before { /* soft glows */
  content: ""; position: absolute; inset: 0; z-index: -2;
  background:
    radial-gradient(600px 400px at 85% 20%, rgba(37, 99, 235, .45), transparent 60%),
    radial-gradient(500px 380px at 10% 90%, rgba(6, 182, 212, .28), transparent 60%),
    linear-gradient(180deg, #0a1633 0%, #0d1d45 100%);
}
.owi-hero::after { /* subtle grid */
  content: ""; position: absolute; inset: 0; z-index: -1;
  background-image:
    linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
  background-size: 56px 56px;
  -webkit-mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
          mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
}
.owi-pill {
  display: inline-flex; align-items: center; gap: 10px;
  padding: 8px 16px 8px 10px; border-radius: 999px;
  background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14);
  font-size: 14px; font-weight: 600; color: #dbe6ff;
  margin-bottom: 24px;
}
.owi-pill .dot {
  width: 22px; height: 22px; border-radius: 50%;
  display: inline-flex; align-items: center; justify-content: center;
  background: var(--owi-grad); color: #fff; font-size: 11px;
}
.owi-hero h1 {
  font-size: clamp(2.4rem, 5.2vw, 4rem);
  font-weight: 800; line-height: 1.08; margin: 0 0 22px; color: #fff;
}
.owi-hero h1 .owi-grad-text {
  background: linear-gradient(135deg, #60a5fa 0%, #22d3ee 100%);
  -webkit-background-clip: text; background-clip: text;
}
.owi-hero-text { font-size: 1.125rem; line-height: 1.75; color: #b9c6e4; max-width: 560px; margin: 0 0 34px; }
.owi-hero-text b { color: #fff; font-weight: 700; }
.owi-hero-actions { display: flex; flex-wrap: wrap; gap: 14px; margin-bottom: 40px; }

.owi-trust { display: flex; flex-wrap: wrap; align-items: center; gap: 18px 28px; }
.owi-avatars { display: flex; }
.owi-avatars img {
  width: 44px; height: 44px; border-radius: 50%; object-fit: cover;
  border: 3px solid var(--owi-navy); margin-left: -12px;
}
.owi-avatars img:first-child { margin-left: 0; }
.owi-trust-stars { color: #fbbf24; font-size: 14px; letter-spacing: 2px; }
.owi-trust-label { font-size: 14px; color: #b9c6e4; }
.owi-trust-label b { color: #fff; }
.owi-trust-divider { width: 1px; height: 40px; background: rgba(255,255,255,.15); }
.owi-award { display: flex; align-items: center; gap: 12px; font-size: 14px; color: #b9c6e4; }
.owi-award i { font-size: 26px; color: #fbbf24; }
.owi-award b { display: block; color: #fff; font-size: 15px; }

/* Hero visual (pure HTML/CSS, no heavy images) */
.owi-visual { position: relative; max-width: 560px; margin-left: auto; }
.owi-window {
  background: rgba(255,255,255,.96); color: var(--owi-ink);
  border-radius: 20px; box-shadow: 0 40px 80px rgba(0,0,0,.45);
  overflow: hidden; transform: perspective(1400px) rotateY(-8deg) rotateX(3deg);
  transition: transform .6s ease;
}
.owi-visual:hover .owi-window { transform: perspective(1400px) rotateY(0) rotateX(0); }
.owi-window-bar { display: flex; align-items: center; gap: 7px; padding: 14px 18px; background: #eef2f9; border-bottom: 1px solid var(--owi-line); }
.owi-window-bar span { width: 11px; height: 11px; border-radius: 50%; background: #f87171; }
.owi-window-bar span:nth-child(2) { background: #fbbf24; }
.owi-window-bar span:nth-child(3) { background: #34d399; }
.owi-window-url { margin-left: 12px; flex: 1; background: #fff; border-radius: 8px; padding: 6px 12px; font-size: 12px; color: var(--owi-muted); }
.owi-window-url i { color: #10b981; margin-right: 6px; }
.owi-window-body { padding: 22px; }
.owi-kpis { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 18px; }
.owi-kpi { border: 1px solid var(--owi-line); border-radius: 14px; padding: 12px; }
.owi-kpi i { width: 30px; height: 30px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: 13px; margin-bottom: 8px; }
.owi-kpi .k1 { background: #2563eb; } .owi-kpi .k2 { background: #06b6d4; } .owi-kpi .k3 { background: #8b5cf6; }
.owi-kpi small { display: block; font-size: 11px; color: var(--owi-muted); font-weight: 600; }
.owi-kpi strong { font-size: 14px; }
.owi-chart { border: 1px solid var(--owi-line); border-radius: 14px; padding: 14px 14px 6px; }
.owi-chart-head { display: flex; justify-content: space-between; font-size: 12px; font-weight: 700; margin-bottom: 4px; }
.owi-chart-head span:last-child { color: #10b981; }
.owi-chart svg { display: block; width: 100%; height: auto; }
.owi-chart .line { stroke-dasharray: 600; stroke-dashoffset: 600; animation: owiDraw 2.2s .4s ease forwards; }
@keyframes owiDraw { to { stroke-dashoffset: 0; } }

.owi-float {
  position: absolute; display: flex; align-items: center; gap: 12px;
  background: #fff; color: var(--owi-ink);
  padding: 12px 16px; border-radius: 16px; box-shadow: 0 18px 40px rgba(0,0,0,.28);
  font-size: 13px; animation: owiFloat 5s ease-in-out infinite;
}
.owi-float i { width: 38px; height: 38px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: 16px; }
.owi-float b { display: block; font-size: 15px; }
.owi-float small { color: var(--owi-muted); }
.owi-float--a { top: 62%; left: -48px; }
.owi-float--a i { background: linear-gradient(135deg, #10b981, #34d399); }
.owi-float--b { bottom: -26px; right: 24px; animation-delay: -2.5s; }
.owi-float--b i { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
@keyframes owiFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

/* ---------------- Tech marquee ---------------- */
.owi-tech { padding: 44px 0; background: #fff; border-bottom: 1px solid var(--owi-line); }
.owi-tech p { text-align: center; font-size: 13px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--owi-muted); margin: 0 0 26px; }
.owi-marquee { overflow: hidden; -webkit-mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent); mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent); }
.owi-marquee-track { display: flex; align-items: center; gap: 64px; width: max-content; animation: owiMarquee 45s linear infinite; }
.owi-marquee:hover .owi-marquee-track { animation-play-state: paused; }
.owi-marquee img { height: 44px; width: auto; filter: grayscale(100%); opacity: .65; transition: filter .3s ease, opacity .3s ease, transform .3s ease; }
.owi-marquee img:hover { filter: none; opacity: 1; transform: scale(1.08); }
@keyframes owiMarquee { to { transform: translateX(-50%); } }

/* ---------------- Services ---------------- */
.owi-services-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 22px; }
.owi-service {
  position: relative; display: flex; flex-direction: column;
  background: #fff; border: 1px solid var(--owi-line); border-radius: var(--owi-radius);
  padding: 28px 24px; color: var(--owi-ink); height: 100%;
  transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
}
.owi-service::before {
  content: ""; position: absolute; inset: 0; border-radius: inherit; padding: 1px;
  background: var(--owi-grad); opacity: 0; transition: opacity .3s ease;
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor; mask-composite: exclude;
}
.owi-service:hover { transform: translateY(-6px); box-shadow: var(--owi-shadow-lg); border-color: transparent; color: var(--owi-ink); }
.owi-service:hover::before { opacity: 1; }
.owi-service-icon {
  width: 54px; height: 54px; border-radius: 15px; margin-bottom: 20px;
  display: inline-flex; align-items: center; justify-content: center;
  font-size: 22px; color: var(--owi-blue); background: rgba(37, 99, 235, .09);
  transition: background .3s ease, color .3s ease, transform .3s ease;
}
.owi-service:hover .owi-service-icon { background: var(--owi-grad); color: #fff; transform: rotate(-6deg) scale(1.05); }
.owi-service h3 { font-size: 1.1rem; font-weight: 700; margin: 0 0 10px; }
.owi-service p { font-size: .94rem; line-height: 1.65; color: var(--owi-muted); margin: 0 0 18px; flex: 1; }
.owi-service-link { font-size: .9rem; font-weight: 700; color: var(--owi-blue); display: inline-flex; align-items: center; gap: 8px; }
.owi-service-link i { transition: transform .25s ease; }
.owi-service:hover .owi-service-link i { transform: translateX(4px); }

/* ---------------- About ---------------- */
.owi-about-media { position: relative; }
.owi-about-media img { width: 100%; aspect-ratio: 4 / 3.2; object-fit: cover; border-radius: 24px; box-shadow: var(--owi-shadow-lg); }
.owi-about-media::before {
  content: ""; position: absolute; inset: 24px -24px -24px 24px; z-index: -1;
  border-radius: 24px; background: var(--owi-grad); opacity: .14;
}
.owi-about-badge {
  position: absolute; left: -22px; bottom: 32px;
  background: #fff; border-radius: 18px; padding: 16px 20px; box-shadow: var(--owi-shadow-lg);
  display: flex; align-items: center; gap: 14px;
}
.owi-about-badge strong { font-size: 2rem; font-weight: 800; line-height: 1; }
.owi-about-badge span { font-size: 13px; color: var(--owi-muted); line-height: 1.35; }
.owi-features { display: grid; gap: 18px; margin: 30px 0 34px; }
.owi-feature { display: flex; gap: 16px; align-items: flex-start; }
.owi-feature i {
  flex: none; width: 44px; height: 44px; border-radius: 13px;
  display: inline-flex; align-items: center; justify-content: center;
  background: rgba(37, 99, 235, .09); color: var(--owi-blue); font-size: 18px;
}
.owi-feature h4 { font-size: 1.02rem; font-weight: 700; margin: 2px 0 4px; }
.owi-feature p { font-size: .94rem; color: var(--owi-muted); margin: 0; line-height: 1.6; }

/* ---------------- Why choose ---------------- */
.owi-why { background: var(--owi-navy); color: #fff; position: relative; overflow: hidden; isolation: isolate; }
.owi-why::before {
  content: ""; position: absolute; inset: 0; z-index: -1;
  background: radial-gradient(700px 400px at 100% 0%, rgba(37, 99, 235, .35), transparent 60%),
              radial-gradient(600px 400px at 0% 100%, rgba(6, 182, 212, .2), transparent 60%);
}
.owi-why .owi-h2 { color: #fff; }
.owi-why .owi-lead { color: #b9c6e4; }
.owi-why .owi-eyebrow { color: #7dd3fc; background: rgba(125, 211, 252, .1); }
.owi-why-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 22px; }
.owi-why-card {
  background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1);
  border-radius: var(--owi-radius); padding: 30px 26px; height: 100%;
  transition: background .3s ease, transform .3s ease, border-color .3s ease;
}
.owi-why-card:hover { background: rgba(255,255,255,.09); border-color: rgba(125, 211, 252, .35); transform: translateY(-6px); }
.owi-why-card i {
  width: 52px; height: 52px; border-radius: 15px; margin-bottom: 22px;
  display: inline-flex; align-items: center; justify-content: center;
  background: var(--owi-grad); font-size: 20px; box-shadow: 0 10px 25px rgba(37, 99, 235, .35);
}
.owi-why-card h3 { font-size: 1.12rem; font-weight: 700; margin: 0 0 10px; color: #fff; }
.owi-why-card p { font-size: .94rem; line-height: 1.7; color: #b9c6e4; margin: 0; }

/* ---------------- Process ---------------- */
.owi-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 22px; counter-reset: owiStep; position: relative; }
.owi-steps::before {
  content: ""; position: absolute; top: 38px; left: 12%; right: 12%; height: 2px;
  background: repeating-linear-gradient(90deg, #c7d4ee 0 8px, transparent 8px 16px);
}
.owi-step { position: relative; text-align: center; padding: 0 10px; }
.owi-step-icon {
  position: relative; width: 76px; height: 76px; margin: 0 auto 22px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  background: #fff; border: 1px solid var(--owi-line); box-shadow: var(--owi-shadow);
  color: var(--owi-blue); font-size: 24px;
  transition: background .3s ease, color .3s ease, transform .3s ease;
}
.owi-step:hover .owi-step-icon { background: var(--owi-grad); color: #fff; transform: translateY(-4px); }
.owi-step-icon::after {
  counter-increment: owiStep; content: "0" counter(owiStep);
  position: absolute; top: -6px; right: -8px;
  font-size: 12px; font-weight: 800; color: #fff; background: var(--owi-brand);
  padding: 4px 8px; border-radius: 999px;
}
.owi-step h3 { font-size: 1.08rem; font-weight: 700; margin: 0 0 8px; }
.owi-step p { font-size: .94rem; color: var(--owi-muted); line-height: 1.65; margin: 0; }

/* ---------------- Hiring models ---------------- */
.owi-models { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.owi-model {
  display: flex; flex-direction: column; height: 100%;
  background: #fff; border: 1px solid var(--owi-line); border-radius: 22px; padding: 34px 30px;
  transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
}
.owi-model:hover { transform: translateY(-6px); box-shadow: var(--owi-shadow-lg); border-color: rgba(37, 99, 235, .35); }
.owi-model-icon {
  width: 56px; height: 56px; border-radius: 16px; margin-bottom: 22px;
  display: inline-flex; align-items: center; justify-content: center;
  font-size: 22px; color: #fff; background: var(--owi-grad);
}
.owi-model h3 { font-size: 1.3rem; font-weight: 800; margin: 0 0 10px; }
.owi-model > p { font-size: .95rem; color: var(--owi-muted); line-height: 1.7; margin: 0 0 22px; }
.owi-model ul { list-style: none; padding: 0; margin: 0 0 30px; display: grid; gap: 12px; flex: 1; }
.owi-model li { display: flex; align-items: center; gap: 12px; font-size: .95rem; font-weight: 500; }
.owi-model li i {
  flex: none; width: 22px; height: 22px; border-radius: 50%; font-size: 11px;
  display: inline-flex; align-items: center; justify-content: center;
  background: rgba(16, 185, 129, .12); color: #059669;
}
.owi-model .owi-btn { width: 100%; }

/* ---------------- Testimonials ---------------- */
.owi-reviews-top { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; margin-bottom: 40px; }
.owi-reviews-top .owi-head { margin-bottom: 0; }
.owi-arrows { display: flex; gap: 10px; flex: none; }
.owi-arrow {
  width: 50px; height: 50px; border-radius: 50%;
  border: 1px solid var(--owi-line); background: #fff; color: var(--owi-ink);
  display: inline-flex; align-items: center; justify-content: center; font-size: 16px;
  transition: background .25s ease, color .25s ease, border-color .25s ease;
}
.owi-arrow:hover { background: var(--owi-grad); color: #fff; border-color: transparent; }
.owi-reviews {
  display: grid; grid-auto-flow: column; grid-auto-columns: calc((100% - 48px) / 3); gap: 24px;
  overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth;
  padding: 6px 2px 24px; scrollbar-width: none;
}
.owi-reviews::-webkit-scrollbar { display: none; }
.owi-review {
  scroll-snap-align: start; display: flex; flex-direction: column;
  background: #fff; border: 1px solid var(--owi-line); border-radius: 22px; padding: 30px;
  box-shadow: var(--owi-shadow);
}
.owi-review-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
.owi-review-stars { color: #fbbf24; font-size: 14px; letter-spacing: 2px; }
.owi-review-stars .off { color: #d7dce6; }
.owi-review-top > i { font-size: 30px; color: rgba(37, 99, 235, .15); }
.owi-review blockquote { font-size: 1rem; line-height: 1.75; color: #2a3347; margin: 0 0 24px; flex: 1; }
.owi-review-person { display: flex; align-items: center; gap: 14px; padding-top: 20px; border-top: 1px solid var(--owi-line); }
.owi-review-person img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
.owi-review-person b { display: block; font-size: .98rem; }
.owi-review-person small { color: var(--owi-muted); font-size: .85rem; }

/* ---------------- Blogs ---------------- */
.owi-blogs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.owi-blog {
  display: flex; flex-direction: column; height: 100%;
  background: #fff; border: 1px solid var(--owi-line); border-radius: 22px; overflow: hidden; color: var(--owi-ink);
  transition: transform .3s ease, box-shadow .3s ease;
}
.owi-blog:hover { transform: translateY(-6px); box-shadow: var(--owi-shadow-lg); color: var(--owi-ink); }
.owi-blog-img { aspect-ratio: 1200 / 630; overflow: hidden; background: var(--owi-surface); }
.owi-blog-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
.owi-blog:hover .owi-blog-img img { transform: scale(1.05); }
.owi-blog-body { padding: 24px; display: flex; flex-direction: column; flex: 1; }
.owi-blog-meta { font-size: .82rem; color: var(--owi-muted); display: flex; gap: 14px; margin-bottom: 10px; }
.owi-blog h3 { font-size: 1.12rem; font-weight: 700; line-height: 1.4; margin: 0 0 10px; }
.owi-blog p { font-size: .94rem; color: var(--owi-muted); line-height: 1.65; margin: 0 0 18px; flex: 1; }
.owi-empty { grid-column: 1 / -1; text-align: center; color: var(--owi-muted); padding: 40px; border: 1px dashed var(--owi-line); border-radius: 22px; background: #fff; }

/* ---------------- CTA ---------------- */
.owi-cta-wrap { padding: 0 0 96px; }
.owi-cta {
  position: relative; overflow: hidden; isolation: isolate;
  border-radius: 28px; padding: 64px 56px; color: #fff;
  background: linear-gradient(135deg, #193370 0%, #2563eb 55%, #06b6d4 100%);
  display: flex; align-items: center; justify-content: space-between; gap: 40px;
}
.owi-cta::before {
  content: ""; position: absolute; inset: 0; z-index: -1;
  background:
    radial-gradient(circle at 90% 10%, rgba(255,255,255,.22), transparent 40%),
    radial-gradient(circle at 0% 100%, rgba(10, 22, 51, .45), transparent 50%);
}
.owi-cta h2 { font-size: clamp(1.7rem, 3vw, 2.4rem); font-weight: 800; line-height: 1.2; margin: 0 0 12px; color: #fff; }
.owi-cta p { font-size: 1.05rem; color: rgba(255,255,255,.85); margin: 0; max-width: 560px; }
.owi-cta-actions { display: flex; flex-wrap: wrap; gap: 12px; flex: none; }
.owi-cta .owi-btn--ghost { border-color: rgba(255,255,255,.5); }

/* ---------------- Scroll reveal (only when JS runs) ---------------- */
.owi-js .owi-reveal { opacity: 0; transform: translateY(28px); transition: opacity .7s ease, transform .7s ease; }
.owi-js .owi-reveal.is-visible { opacity: 1; transform: none; }
.owi-reveal[data-delay="1"] { transition-delay: .08s; }
.owi-reveal[data-delay="2"] { transition-delay: .16s; }
.owi-reveal[data-delay="3"] { transition-delay: .24s; }

/* ---------------- Responsive ---------------- */
@media (max-width: 1199.98px) {
  .owi-services-grid, .owi-why-grid { grid-template-columns: repeat(3, 1fr); }
  .owi-float--a { left: -16px; }
}
@media (max-width: 991.98px) {
  .owi-section { padding: 72px 0; }
  .owi-hero { padding: 64px 0 90px; text-align: center; }
  .owi-hero-text { margin-left: auto; margin-right: auto; }
  .owi-hero-actions, .owi-trust { justify-content: center; }
  .owi-visual { margin: 64px auto 0; }
  .owi-window { transform: none; }
  .owi-services-grid, .owi-why-grid, .owi-steps { grid-template-columns: repeat(2, 1fr); }
  .owi-steps { row-gap: 44px; }
  .owi-steps::before { display: none; }
  .owi-models, .owi-blogs { grid-template-columns: 1fr 1fr; }
  .owi-reviews { grid-auto-columns: calc((100% - 24px) / 2); }
  .owi-about-media { margin-bottom: 56px; }
  .owi-cta { flex-direction: column; text-align: center; padding: 52px 32px; }
  .owi-cta p { margin: 0 auto; }
  .owi-cta-actions { justify-content: center; }
}
@media (max-width: 768px) {
  /* the layout reserves ~30px more space above <main> on mobile than the navbar uses */
  .owi { margin-top: -30px; }
}
@media (max-width: 767.98px) {
  .owi-models, .owi-blogs { grid-template-columns: 1fr; }
  .owi-reviews-top { flex-direction: column; align-items: flex-start; }
}
@media (max-width: 575.98px) {
  .owi-section { padding: 60px 0; }
  .owi-head { margin-bottom: 40px; }
  .owi-services-grid, .owi-why-grid, .owi-steps { grid-template-columns: 1fr; gap: 14px; }

  /* Compact cards on phones: icon left, text right (keeps the page short) */
  .owi-service { display: grid; grid-template-columns: 46px 1fr; column-gap: 16px; align-items: start; padding: 18px; }
  .owi-service-icon { grid-row: 1 / span 2; width: 46px; height: 46px; font-size: 18px; border-radius: 13px; margin: 0; }
  .owi-service h3 { font-size: 1rem; margin: 2px 0 4px; }
  .owi-service p { font-size: .88rem; margin: 0; }
  .owi-service-link { display: none; }

  .owi-why-card { display: grid; grid-template-columns: 46px 1fr; column-gap: 16px; padding: 20px; }
  .owi-why-card i { grid-row: 1 / span 2; width: 46px; height: 46px; font-size: 18px; margin: 0; }
  .owi-why-card h3 { font-size: 1rem; margin: 2px 0 6px; }
  .owi-why-card p { font-size: .9rem; }

  .owi-steps { row-gap: 22px; }
  .owi-step { display: grid; grid-template-columns: 60px 1fr; column-gap: 18px; text-align: left; padding: 0; }
  .owi-step-icon { grid-row: 1 / span 2; width: 60px; height: 60px; font-size: 20px; margin: 0; }
  .owi-step h3 { margin: 4px 0 6px; }
  .owi-hero-actions .owi-btn { width: 100%; }
  .owi-trust-divider { display: none; }
  .owi-float { display: none; }
  .owi-kpis { grid-template-columns: repeat(3, 1fr); gap: 8px; }
  .owi-kpi { padding: 10px 8px; }
  .owi-reviews { grid-auto-columns: 88%; }
  .owi-about-badge { left: 12px; bottom: 12px; }
  .owi-cta-wrap { padding-bottom: 60px; }
  .owi-cta { padding: 44px 22px; border-radius: 22px; }
  .owi-cta-actions .owi-btn { width: 100%; }
}
@media (prefers-reduced-motion: reduce) {
  .owi *, .owi *::before, .owi *::after { animation: none !important; transition: none !important; }
  .owi-js .owi-reveal { opacity: 1; transform: none; }
  .owi-chart .line { stroke-dashoffset: 0; }
}
</style>
@endpush

@section('content')
<div class="owi">
  <script>document.currentScript.parentElement.classList.add('owi-js');</script>

  {{-- ===================== HERO ===================== --}}
  <section class="owi-hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="owi-pill owi-reveal">
            <span class="dot"><i class="fa-solid fa-earth-asia"></i></span>
            Open World IT &middot; Digital solutions since 2018
          </div>

          <h1 class="owi-reveal" data-delay="1">
            We build websites, software &amp; AI that <span class="owi-grad-text">grow your brand</span>
          </h1>

          <p class="owi-hero-text owi-reveal" data-delay="2">
            Transforming ideas into <b>powerful digital solutions</b> with Consulting, Web &amp; Full-Stack Development,
            SEO, Digital Marketing, Creative Design, Video Editing &amp; AI Software Development.
          </p>

          <div class="owi-hero-actions owi-reveal" data-delay="3">
            <a href="{{ url('/contact') }}" class="owi-btn owi-btn--primary">
              Get a Free Quote <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="#services" class="owi-btn owi-btn--ghost">
              Explore Services
            </a>
          </div>

          <div class="owi-trust owi-reveal" data-delay="3">
            <div class="d-flex align-items-center gap-3">
              <div class="owi-avatars" aria-hidden="true">
                @foreach (array_slice($testimonials, 0, 4) as $t)
                  <img src="{{ asset('images/clients/' . $t['img']) }}" alt="" width="44" height="44">
                @endforeach
              </div>
              <div>
                <div class="owi-trust-stars" aria-label="5 star rating">★★★★★</div>
                <div class="owi-trust-label"><b>5-star</b> client reviews</div>
              </div>
            </div>
            <span class="owi-trust-divider" aria-hidden="true"></span>
            <div class="owi-award">
              <i class="fa-solid fa-award"></i>
              <div><b>Best Digital IT Agency</b>2026</div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="owi-visual owi-reveal" data-delay="2" aria-hidden="true">
            <div class="owi-window">
              <div class="owi-window-bar">
                <span></span><span></span><span></span>
                <div class="owi-window-url"><i class="fa-solid fa-lock"></i>yourbrand.com</div>
              </div>
              <div class="owi-window-body">
                <div class="owi-kpis">
                  <div class="owi-kpi"><i class="fa-solid fa-code k1"></i><small>Website</small><strong>Live</strong></div>
                  <div class="owi-kpi"><i class="fa-solid fa-magnifying-glass k2"></i><small>SEO</small><strong>Ranking</strong></div>
                  <div class="owi-kpi"><i class="fa-solid fa-robot k3"></i><small>AI</small><strong>Automated</strong></div>
                </div>
                <div class="owi-chart">
                  <div class="owi-chart-head"><span>Website traffic</span><span><i class="fa-solid fa-arrow-trend-up"></i> Growing</span></div>
                  <svg viewBox="0 0 400 150" preserveAspectRatio="none">
                    <defs>
                      <linearGradient id="owiArea" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#2563eb" stop-opacity=".28"/>
                        <stop offset="1" stop-color="#2563eb" stop-opacity="0"/>
                      </linearGradient>
                      <linearGradient id="owiLine" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#2563eb"/>
                        <stop offset="1" stop-color="#06b6d4"/>
                      </linearGradient>
                    </defs>
                    <g stroke="#eef2f9" stroke-width="1">
                      <line x1="0" y1="37" x2="400" y2="37"/><line x1="0" y1="75" x2="400" y2="75"/><line x1="0" y1="112" x2="400" y2="112"/>
                    </g>
                    <path d="M0,130 C40,125 60,110 100,112 C140,114 160,90 200,84 C240,78 260,60 300,50 C340,40 370,22 400,14 L400,150 L0,150 Z" fill="url(#owiArea)"/>
                    <path class="line" d="M0,130 C40,125 60,110 100,112 C140,114 160,90 200,84 C240,78 260,60 300,50 C340,40 370,22 400,14" fill="none" stroke="url(#owiLine)" stroke-width="4" stroke-linecap="round"/>
                    <circle cx="400" cy="14" r="6" fill="#06b6d4"/>
                  </svg>
                </div>
              </div>
            </div>

            <div class="owi-float owi-float--a">
              <i class="fa-solid fa-rocket"></i>
              <div><b>Project launched</b><small>Delivered on time</small></div>
            </div>
            <div class="owi-float owi-float--b">
              <i class="fa-solid fa-chart-line"></i>
              <div><b>+300% traffic</b><small>Digital marketing result</small></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== TECH MARQUEE ===================== --}}
  <section class="owi-tech" aria-label="Technologies we work with">
    <p>Technologies &amp; tools we work with</p>
    <div class="owi-marquee">
      <div class="owi-marquee-track">
        {{-- 4 copies: the track scrolls by half its width, so each half must be wider than the screen --}}
        @foreach ([0, 1, 2, 3] as $copy)
          @foreach ($tools as $file => $name)
            <img src="{{ asset('images/tools/' . $file) }}" alt="{{ $copy === 0 ? $name : '' }}" @if($copy > 0) aria-hidden="true" @endif loading="lazy" height="44">
          @endforeach
        @endforeach
      </div>
    </div>
  </section>

  {{-- ===================== SERVICES ===================== --}}
  <section class="owi-section owi-section--tint" id="services">
    <div class="container">
      <div class="owi-head owi-reveal">
        <span class="owi-eyebrow"><i class="fa-solid fa-wand-magic-sparkles"></i> What we do</span>
        <h2 class="owi-h2">Open World IT Services — everything digital, <span class="owi-grad-text">under one roof</span></h2>
        <p class="owi-lead">
          From Consulting, Full-Stack, Backend &amp; Web Development to SEO, Digital Marketing, Video Editing,
          Logo Design and AI — we turn your ideas into impactful digital success.
        </p>
      </div>

      <div class="owi-services-grid">
        @foreach ($services as $i => $s)
          <a href="{{ url($s['url']) }}" class="owi-service owi-reveal" data-delay="{{ $i % 4 }}">
            <span class="owi-service-icon"><i class="{{ $s['icon'] }}"></i></span>
            <h3>{{ $s['title'] }}</h3>
            <p>{{ $s['text'] }}</p>
            <span class="owi-service-link">Learn more <i class="fa-solid fa-arrow-right"></i></span>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ===================== ABOUT ===================== --}}
  <section class="owi-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="owi-about-media owi-reveal">
            <img src="{{ asset('images/about-info.jpg') }}" alt="The Open World IT team at work" loading="lazy" width="600" height="400">
            <div class="owi-about-badge">
              <strong class="owi-grad-text">2018</strong>
              <span>Building digital<br>solutions since</span>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="owi-reveal" data-delay="1">
            <span class="owi-eyebrow"><i class="fa-solid fa-circle-info"></i> About us</span>
            <h2 class="owi-h2">A smart move towards <span class="owi-grad-text">innovation</span></h2>
            <p class="owi-lead">
              <b>Open World IT</b> is a trusted IT solutions company founded in 2018. We craft innovative digital
              solutions — custom websites, software, AI systems and digital marketing — for startups, small businesses
              and enterprises, so your brand stands out online.
            </p>
          </div>

          <div class="owi-features">
            <div class="owi-feature owi-reveal" data-delay="1">
              <i class="fa-solid fa-briefcase"></i>
              <div>
                <h4>Industry-specific expertise</h4>
                <p>Tailored IT solutions for startups, businesses, and enterprises across industries.</p>
              </div>
            </div>
            <div class="owi-feature owi-reveal" data-delay="2">
              <i class="fa-solid fa-eye"></i>
              <div>
                <h4>Process transparency</h4>
                <p>Full transparency with every client, for smooth collaboration and trust.</p>
              </div>
            </div>
            <div class="owi-feature owi-reveal" data-delay="3">
              <i class="fa-solid fa-headset"></i>
              <div>
                <h4>Dedicated support</h4>
                <p>Our team stays available to help you even after project delivery.</p>
              </div>
            </div>
          </div>

          <a href="{{ url('/about') }}" class="owi-btn owi-btn--outline owi-reveal">
            More about us <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  {{-- ===================== WHY CHOOSE US ===================== --}}
  <section class="owi-section owi-why">
    <div class="container">
      <div class="owi-head owi-reveal">
        <span class="owi-eyebrow"><i class="fa-solid fa-circle-check"></i> Why us</span>
        <h2 class="owi-h2">Why choose Open World IT?</h2>
        <p class="owi-lead">Quality, reliability and measurable results — on every project, big or small.</p>
      </div>

      <div class="owi-why-grid">
        @foreach ($reasons as $i => $r)
          <div class="owi-why-card owi-reveal" data-delay="{{ $i }}">
            <i class="{{ $r['icon'] }}"></i>
            <h3>{{ $r['title'] }}</h3>
            <p>{{ $r['text'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ===================== PROCESS ===================== --}}
  <section class="owi-section">
    <div class="container">
      <div class="owi-head owi-reveal">
        <span class="owi-eyebrow"><i class="fa-solid fa-diagram-project"></i> How we work</span>
        <h2 class="owi-h2">From idea to launch in <span class="owi-grad-text">4 steps</span></h2>
        <p class="owi-lead">A clear, transparent process — you always know what is happening and what comes next.</p>
      </div>

      <div class="owi-steps">
        @foreach ($steps as $i => $st)
          <div class="owi-step owi-reveal" data-delay="{{ $i }}">
            <div class="owi-step-icon"><i class="{{ $st['icon'] }}"></i></div>
            <h3>{{ $st['title'] }}</h3>
            <p>{{ $st['text'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ===================== HIRING MODELS ===================== --}}
  <section class="owi-section owi-section--tint">
    <div class="container">
      <div class="owi-head owi-reveal">
        <span class="owi-eyebrow"><i class="fa-solid fa-handshake"></i> Hiring models</span>
        <h2 class="owi-h2">Flexible ways to work with us</h2>
        <p class="owi-lead">Different engagement models to fit every business requirement, whatever its nature or size.</p>
      </div>

      <div class="owi-models">
        @foreach ($models as $i => $m)
          <div class="owi-model owi-reveal" data-delay="{{ $i }}">
            <span class="owi-model-icon"><i class="{{ $m['icon'] }}"></i></span>
            <h3>{{ $m['title'] }}</h3>
            <p>{{ $m['text'] }}</p>
            <ul>
              @foreach ($m['points'] as $point)
                <li><i class="fa-solid fa-check"></i>{{ $point }}</li>
              @endforeach
            </ul>
            <a href="{{ url('/contact') }}" class="owi-btn owi-btn--outline">Discuss this model <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ===================== TESTIMONIALS ===================== --}}
  <section class="owi-section">
    <div class="container">
      <div class="owi-reviews-top">
        <div class="owi-head owi-head--left owi-reveal">
          <span class="owi-eyebrow"><i class="fa-solid fa-star"></i> Testimonials</span>
          <h2 class="owi-h2">What our clients say</h2>
          <p class="owi-lead">Founders and teams who trusted us with their digital growth.</p>
        </div>
        <div class="owi-arrows">
          <button type="button" class="owi-arrow" data-owi-scroll="-1" aria-label="Previous reviews"><i class="fa-solid fa-chevron-left"></i></button>
          <button type="button" class="owi-arrow" data-owi-scroll="1" aria-label="Next reviews"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
      </div>

      <div class="owi-reviews" id="owiReviews" tabindex="0" aria-label="Client reviews">
        @foreach ($testimonials as $t)
          <figure class="owi-review m-0">
            <div class="owi-review-top">
              <div class="owi-review-stars" aria-label="{{ $t['stars'] }} out of 5 stars">
                @for ($i = 1; $i <= 5; $i++)<span class="{{ $i <= $t['stars'] ? '' : 'off' }}">★</span>@endfor
              </div>
              <i class="fa-solid fa-quote-right" aria-hidden="true"></i>
            </div>
            <blockquote>{{ $t['text'] }}</blockquote>
            <figcaption class="owi-review-person">
              <img src="{{ asset('images/clients/' . $t['img']) }}" alt="{{ $t['name'] }}" loading="lazy" width="50" height="50">
              <div><b>{{ $t['name'] }}</b><small>{{ $t['role'] }}</small></div>
            </figcaption>
          </figure>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ===================== BLOGS ===================== --}}
  <section class="owi-section owi-section--tint">
    <div class="container">
      <div class="owi-reviews-top">
        <div class="owi-head owi-head--left owi-reveal">
          <span class="owi-eyebrow"><i class="fa-solid fa-newspaper"></i> Blog</span>
          <h2 class="owi-h2">Latest insights</h2>
          <p class="owi-lead">News, tips and ideas on web, SEO, marketing and AI.</p>
        </div>
        <a href="{{ route('blogs.index') }}" class="owi-btn owi-btn--outline flex-shrink-0">View all blogs <i class="fa-solid fa-arrow-right"></i></a>
      </div>

      <div class="owi-blogs">
        @forelse (($blogs ?? collect())->take(3) as $i => $blog)
          <a href="{{ route('blogs.show', $blog->slug) }}" class="owi-blog owi-reveal" data-delay="{{ $i }}">
            <div class="owi-blog-img">
              <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" loading="lazy">
            </div>
            <div class="owi-blog-body">
              <div class="owi-blog-meta">
                <span><i class="fa-regular fa-calendar me-1"></i>{{ $blog->created_at->format('M d, Y') }}</span>
                <span><i class="fa-regular fa-clock me-1"></i>{{ $blog->reading_time }} min read</span>
              </div>
              <h3>{{ $blog->title }}</h3>
              <p>{{ Str::limit($blog->summary, 110) }}</p>
              <span class="owi-service-link">Read article <i class="fa-solid fa-arrow-right"></i></span>
            </div>
          </a>
        @empty
          <div class="owi-empty">New articles are coming soon.</div>
        @endforelse
      </div>
    </div>
  </section>

  {{-- ===================== CTA ===================== --}}
  <section class="owi-section owi-section--tint owi-cta-wrap pt-0">
    <div class="container">
      <div class="owi-cta owi-reveal">
        <div>
          <h2>Looking for a partner to turn your ideas into digital reality?</h2>
          <p>Ready to grow your business with modern web, design &amp; AI solutions? Let’s talk about your project.</p>
        </div>
        <div class="owi-cta-actions">
          <a href="{{ url('/contact') }}" class="owi-btn owi-btn--light">Get in touch <i class="fa-solid fa-arrow-right"></i></a>
          <a href="#" class="owi-btn owi-btn--ghost" data-bs-toggle="modal" data-bs-target="#appointmentModal">
            <i class="fa-regular fa-calendar-check"></i> Book a call
          </a>
        </div>
      </div>
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script>
(function () {
  // Reveal sections as they scroll into view
  var items = document.querySelectorAll('.owi-reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('is-visible'); });
  }

  // Testimonial arrows (the list is also swipeable / scrollable)
  var track = document.getElementById('owiReviews');
  document.querySelectorAll('[data-owi-scroll]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!track) return;
      var card = track.querySelector('.owi-review');
      var step = card ? card.getBoundingClientRect().width + 24 : track.clientWidth;
      var dir = parseInt(btn.getAttribute('data-owi-scroll'), 10);
      var atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 5;
      var atStart = track.scrollLeft <= 5;
      if (dir > 0 && atEnd) { track.scrollTo({ left: 0 }); return; }
      if (dir < 0 && atStart) { track.scrollTo({ left: track.scrollWidth }); return; }
      track.scrollBy({ left: dir * step });
    });
  });
})();
</script>
@endpush
