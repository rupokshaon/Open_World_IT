@extends('layouts.app')

@section('title', 'Pricing Packages - Future Digital IT')

@push('head')
<meta name="description" content="Explore affordable and professional IT service packages at Future Digital IT. We offer fixed pricing for Web Development, SEO, AI Solutions, and Digital Marketing tailored for your business growth." />
<meta name="keywords" content="Future Digital IT Pricing, Web Development Cost, SEO Packages, E-commerce Website Price, AI Software Cost, Digital Marketing Plans, Affordable IT Services" />
<link rel="canonical" href="{{ url('/pricing') }}" />

<meta property="og:type" content="website" />
<meta property="og:url" content="{{ url('/pricing') }}" />
<meta property="og:title" content="Affordable IT Service Packages - Future Digital IT" />
<meta property="og:description" content="Get the best deals on Web Development, AI Solutions, and Digital Marketing. Choose a plan that fits your vision and budget." />
<meta property="og:image" content="{{ asset('images/logo.png') }}" />

<meta property="twitter:card" content="summary_large_image" />
<meta property="twitter:url" content="{{ url('/pricing') }}" />
<meta property="twitter:title" content="Affordable IT Service Packages - Future Digital IT" />
<meta property="twitter:description" content="Professional IT solutions starting from budget-friendly prices. Explore our 12+ service packages today." />
<meta property="twitter:image" content="{{ asset('images/logo.png') }}" />

<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "IT & Digital Marketing Services",
  "description": "Professional web development, SEO, and AI services by Future Digital IT.",
  "brand": {
    "@type": "Brand",
    "name": "Future Digital IT"
  },
  "offers": {
    "@type": "AggregateOffer",
    "url": "{{ url('/pricing') }}",
    "priceCurrency": "USD",
    "lowPrice": "129",
    "highPrice": "1499",
    "offerCount": "12"
  }
}
</script>
@endpush

@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%);
        --standard-gradient: linear-gradient(135deg, #9d50bb 0%, #6e48aa 100%);
        --premium-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .pricing-page {
        background: #f4f7fa;
        padding: 100px 0;
        font-family: 'Poppins', sans-serif;
    }

    .section-header h2 {
        font-weight: 800;
        color: #333;
        font-size: 2.5rem;
        margin-bottom: 50px;
    }

    /* Pricing Card Wrapper */
    .pricing-card {
        background: #fff;
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        transition: all 0.4s ease;
        border: none;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .pricing-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.1);
    }

    /* Top Gradient Header */
    .card-header-gradient {
        padding: 40px 20px;
        text-align: center;
        color: #fff;
        clip-path: ellipse(120% 100% at 50% 0%);
    }

    .card-header-gradient.blue { background: var(--primary-gradient); }
    .card-header-gradient.purple { background: var(--standard-gradient); }
    .card-header-gradient.pink { background: var(--premium-gradient); }

    .card-header-gradient h4 {
        text-transform: uppercase;
        font-size: 1.1rem;
        letter-spacing: 2px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .price-box h2 {
        font-size: 2.8rem;
        font-weight: 800;
        margin: 0;
    }

    .price-box span {
        font-size: 1rem;
        display: block;
        opacity: 0.9;
        margin-top: 5px;
    }

    /* Card Body & Features */
    .card-body-content {
        padding: 40px 30px;
        flex-grow: 1;
    }

    .feature-list {
        list-style: none;
        padding: 0;
        margin-bottom: 30px;
    }

    .feature-list li {
        padding: 12px 0;
        color: #555;
        font-size: 0.95rem;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
    }

    .feature-list li i {
        margin-right: 12px;
        font-size: 1.1rem;
    }

    .feature-list li.check i { color: #2ecc71; }
    .feature-list li.cross i { color: #e74c3c; opacity: 0.5; }
    .feature-list li.cross { opacity: 0.6; }

    /* Buy Now Button */
    .btn-pricing {
        padding: 14px 30px;
        border-radius: 50px;
        font-weight: 700;
        text-transform: uppercase;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
        width: 100%;
        margin-top: auto;
    }

    .blue .btn-pricing { background: var(--primary-gradient); color: #fff; }
    .purple .btn-pricing { background: var(--standard-gradient); color: #fff; }
    .pink .btn-pricing { background: var(--premium-gradient); color: #fff; }

    .btn-pricing:hover {
        filter: brightness(1.1);
        transform: scale(1.02);
        color: #fff;
    }

    /* Responsive Mobile Fix */
    @media (max-width: 768px) {
        .pricing-page { padding: 60px 0; }
        .pricing-card { margin-bottom: 30px; }
    }
</style>

<div class="pricing-page">
    <div class="container">
        <div class="section-header text-center">
            <h5 class="text-primary fw-bold text-uppercase">Pricing Plans</h5>
            <h2>Choose Your Best Service Package</h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6 blue">
                <div class="pricing-card">
                    <div class="card-header-gradient blue">
                        <h4>Business PHP Website</h4>
                        <div class="price-box">
                            <h2>$599</h2>
                            <span>Approx. ₹49,500</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> Custom PHP/Laravel Development</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Fully Responsive Design</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Dynamic Admin Panel</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Basic SEO Optimization</li>
                            <li class="cross"><i class="fas fa-times-circle"></i> Payment Gateway Integration</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 purple">
                <div class="pricing-card">
                    <div class="card-header-gradient purple">
                        <h4>E-Commerce Solution</h4>
                        <div class="price-box">
                            <h2>$899</h2>
                            <span>Approx. ₹74,500</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> Advanced Store Inventory</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Secure Payment Gateway</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Customer Dashboard</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Product & Order Tracking</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Invoice Generation</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 pink">
                <div class="pricing-card">
                    <div class="card-header-gradient pink">
                        <h4>AI & Custom Software</h4>
                        <div class="price-box">
                            <h2>$1,499</h2>
                            <span>Approx. ₹1,24,000</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> AI Model Integration</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Custom Workflow Automation</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Advanced Scalable Architecture</li>
                            <li class="check"><i class="fas fa-check-circle"></i> API & Microservices</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Premium 24/7 Support</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 blue">
                <div class="pricing-card">
                    <div class="card-header-gradient blue">
                        <h4>WordPress Development</h4>
                        <div class="price-box">
                            <h2>$299</h2>
                            <span>Approx. ₹24,900</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> Premium Theme Setup</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Custom Plugin Integration</li>
                            <li class="check"><i class="fas fa-check-circle"></i> SEO & Speed Optimization</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Contact Forms & Maps</li>
                            <li class="cross"><i class="fas fa-times-circle"></i> Custom PHP Hard Coding</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 purple">
                <div class="pricing-card">
                    <div class="card-header-gradient purple">
                        <h4>Ads & Social Growth</h4>
                        <div class="price-box">
                            <h2>$399</h2>
                            <span>Approx. ₹32,900</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> Meta (FB/IG) Ads Setup</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Google Ads Management</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Target Audience Research</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Monthly Performance Reports</li>
                            <li class="check"><i class="fas fa-check-circle"></i> ROI Focused Strategy</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>

             <div class="col-lg-4 col-md-6 pink">
                <div class="pricing-card">
                    <div class="card-header-gradient pink">
                        <h4>Branding & Design</h4>
                        <div class="price-box">
                            <h2>$199</h2>
                            <span>Approx. ₹16,500</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> Professional Logo Design</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Brand Identity Guidelines</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Social Media Kit</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Stationery Design</li>
                            <li class="check"><i class="fas fa-check-circle"></i> High-Res Source Files</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 blue">
                <div class="pricing-card">
                    <div class="card-header-gradient blue">
                        <h4>IT Consulting</h4>
                        <div class="price-box">
                            <h2>$149</h2>
                            <span>Approx. ₹12,500</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> Business Digital Strategy</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Technology Stack Audit</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Security & Scalability Advice</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Infrastructure Planning</li>
                            <li class="check"><i class="fas fa-check-circle"></i> 1-on-1 Expert Session</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 purple">
                <div class="pricing-card">
                    <div class="card-header-gradient purple">
                        <h4>Backend Development</h4>
                        <div class="price-box">
                            <h2>$499</h2>
                            <span>Approx. ₹41,500</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> Secure API Development</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Database Architecture</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Server-side Logic (Node/PHP)</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Third-party Integrations</li>
                            <li class="check"><i class="fas fa-check-circle"></i> High-Level Security</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 pink">
                <div class="pricing-card">
                    <div class="card-header-gradient pink">
                        <h4>SEO Optimization</h4>
                        <div class="price-box">
                            <h2>$249</h2>
                            <span>Approx. ₹20,500</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> On-Page & Technical SEO</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Keyword Research & Strategy</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Quality Backlink Building</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Competitor Analysis</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Monthly Ranking Reports</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 blue">
                <div class="pricing-card">
                    <div class="card-header-gradient blue">
                        <h4>Video Editing</h4>
                        <div class="price-box">
                            <h2>$129</h2>
                            <span>Approx. ₹10,500</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> Cinematic Color Grading</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Professional Sound Design</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Motion Graphics & Titles</li>
                            <li class="check"><i class="fas fa-check-circle"></i> High-Quality Rendering</li>
                            <li class="check"><i class="fas fa-check-circle"></i> YouTube/Social Media Format</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 purple">
                <div class="pricing-card">
                    <div class="card-header-gradient purple">
                        <h4>Custom Software</h4>
                        <div class="price-box">
                            <h2>$999</h2>
                            <span>Approx. ₹82,500</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> Enterprise Grade Solutions</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Cross-platform Compatibility</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Desktop & Cloud Apps</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Maintenance & Updates</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Full Source Code Ownership</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 pink">
                <div class="pricing-card">
                    <div class="card-header-gradient pink">
                        <h4>Web & App Design</h4>
                        <div class="price-box">
                            <h2>$349</h2>
                            <span>Approx. ₹28,900</span>
                        </div>
                    </div>
                    <div class="card-body-content text-center">
                        <ul class="feature-list">
                            <li class="check"><i class="fas fa-check-circle"></i> User-Centric Interface</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Interactive Prototypes</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Wireframing & Site Maps</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Design Consistency Audit</li>
                            <li class="check"><i class="fas fa-check-circle"></i> Figma/Adobe XD Files</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn-pricing">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<section class="py-5 bg-dark text-white text-center">
    <div class="container">
        <h3 class="fw-bold">Need a Custom Quote?</h3>
        <p>If none of these packages fit your needs, let's talk and build a custom plan for you.</p>
        <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg rounded-pill px-5">Contact Us Now</a>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
@endsection