@extends('layouts.app')
@section('content')

<section class="hero d-flex align-items-center text-white" 
         style="position: relative; min-height: 65vh; overflow: hidden; margin-top:0;">

    <div class="bg-overlay" 
         style="background: url('{{ asset('images/privacy-policy.jpg') }}') center/cover no-repeat; 
                position: absolute; top: 0; right: 0; bottom: 0; left: 0; z-index: -3;">
    </div>

    <div class="container-fluid text-center position-relative hero-content px-0" style="z-index: 2;">
        <h1 class="display-4 fw-bold">Privacy Policy</h1>
        <p class="lead">Your privacy matters at Future Digital IT</p>
    </div>
</section>

<style>
.hero::after {
    content: "";
    position: absolute;
    inset: 0;
    box-shadow: 0 0 300px 150px rgba(255, 255, 255, 0.2) inset;
    z-index: 0;
    pointer-events: none;
}
.hero h1, .hero p {
    text-shadow: 0 2px 6px rgba(0,0,0,0.6);
}
.hero-content { transition: transform 0.2s ease-out; }
.bg-overlay { transition: transform 0.3s ease-out; }
.privacy-section {
    max-width: 950px;
    margin: 50px auto;
    padding: 20px;
}
.privacy-section h2 {
    margin-top: 30px;
    color: #193370;
    font-weight: 700;
}
.privacy-section p {
    color: #555;
    line-height: 1.7;
    margin-top: 10px;
}
</style>

<div class="container privacy-section">
    <h2>Privacy Policy for Future Digital IT</h2>
    <p>At <b>Future Digital IT</b>, accessible from <b>futuredigitalit.com</b>, one of our main priorities is the privacy of our visitors. 
    This Privacy Policy document describes the types of information that are collected and recorded by Future Digital IT and how we use it. 
    If you have additional questions or require more information about our Privacy Policy, feel free to contact us.</p>

    <h2>Log Files</h2>
    <p>Future Digital IT follows a standard procedure of using log files. These files log visitors when they visit websites. 
    All hosting companies do this as part of hosting services’ analytics. The information collected by log files include Internet Protocol (IP) addresses, browser type, 
    Internet Service Provider (ISP), date and time stamp, referring/exit pages, and possibly the number of clicks. 
    These are not linked to any information that is personally identifiable and are used for analyzing trends, administering the site, and tracking user movement.</p>

    <h2>Cookies and Web Beacons</h2>
    <p>Like most websites, Future Digital IT uses cookies to store information including visitors’ preferences and the pages on the website visited. 
    This information is used to optimize the user experience by customizing our web page content based on visitors’ browser type and/or other information.</p>

    <h2>Third Party Privacy Policies</h2>
    <p>Future Digital IT’s Privacy Policy does not apply to other advertisers or websites. 
    We recommend you review the respective Privacy Policies of third-party ad servers for more detailed information. 
    You can choose to disable cookies through your browser settings. To learn more about managing cookies, 
    visit your browser’s official website.</p>

    <h2>Children’s Information</h2>
    <p>Protecting children while using the internet is part of our priority. 
    Future Digital IT does not knowingly collect any Personal Identifiable Information from children under the age of 13. 
    If you believe your child has provided this information, we strongly encourage you to contact us immediately, and we will promptly remove such data from our records.</p>

    <h2>Online Privacy Policy Only</h2>
    <p>This Privacy Policy applies only to our online activities and is valid for visitors to our website regarding information shared and/or collected on Future Digital IT. 
    This policy is not applicable to information collected offline or through channels other than this website.</p>

    <h2>Consent</h2>
    <p>By using our website, you hereby consent to our Privacy Policy and agree to its Terms and Conditions.</p>
</div>

@endsection
