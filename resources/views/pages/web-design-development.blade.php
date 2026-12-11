@extends('layouts.app')

@section('title', 'Web Design & Development | Softmech Solutions')

@section('content')
<style>
    .webdev-page{--wd-blue:#174b8c;--wd-teal:#078b83;--wd-ink:#172b4d;--wd-muted:#66758a;color:var(--wd-ink)}
    .webdev-hero{position:relative;overflow:hidden;padding:100px 0 85px;background:linear-gradient(120deg,#092d59 0%,#174b8c 58%,#087f83 100%);color:#fff}
    .webdev-hero:before,.webdev-hero:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.14);border-radius:50%;pointer-events:none}
    .webdev-hero:before{width:520px;height:520px;right:-120px;top:-270px}.webdev-hero:after{width:350px;height:350px;right:70px;bottom:-260px}
    .webdev-hero .eyebrow{display:inline-flex;align-items:center;gap:9px;padding:8px 15px;border:1px solid rgba(255,255,255,.28);border-radius:30px;background:rgba(255,255,255,.09);font-size:13px;font-weight:700;letter-spacing:.5px}
    .webdev-hero h1{max-width:760px;margin:22px 0 18px;color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800}
    .webdev-hero p{max-width:680px;color:rgba(255,255,255,.83);font-size:17px;line-height:1.8}
    .webdev-preview{width:min(100%,410px);margin:auto;padding:22px;border:1px solid rgba(255,255,255,.28);border-radius:24px;background:rgba(255,255,255,.12);box-shadow:0 25px 70px rgba(0,0,0,.22);backdrop-filter:blur(10px)}
    .webdev-preview-head{display:flex;justify-content:space-between;align-items:center;color:#fff;font-weight:700;margin-bottom:17px}
    .webdev-browser{overflow:hidden;border-radius:14px;background:#fff;color:#17365f}
    .webdev-browser-top{display:flex;align-items:center;gap:5px;padding:11px 13px;background:#edf3f8}
    .webdev-browser-top span{width:7px;height:7px;border-radius:50%;background:#9aabba}
    .webdev-browser-body{padding:20px}
    .webdev-browser-nav{height:9px;width:65%;border-radius:10px;background:#dce7ef;margin-bottom:18px}
    .webdev-browser-banner{padding:20px 15px;border-radius:10px;background:linear-gradient(120deg,#174b8c,#078b83);color:#fff}
    .webdev-browser-banner strong{display:block;font-size:18px;line-height:1.3}
    .webdev-browser-banner small{display:block;margin-top:7px;color:rgba(255,255,255,.8)}
    .webdev-browser-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:12px}
    .webdev-browser-cards span{height:43px;border-radius:7px;background:#edf3f8}
    .webdev-section{padding:82px 0}.webdev-section.soft{background:#f4f8fc}
    .webdev-kicker{color:var(--wd-teal);font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}
    .webdev-heading{max-width:760px;margin:10px auto 14px;color:var(--wd-ink);font-size:clamp(28px,3.5vw,42px);font-weight:800;line-height:1.2}
    .webdev-desc{max-width:760px;margin:0 auto;color:var(--wd-muted);line-height:1.8}
    .webdev-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:18px;background:#fff;transition:.25s ease}
    .webdev-card:hover{transform:translateY(-6px);border-color:#b8d8e7;box-shadow:0 18px 42px rgba(20,58,94,.09)}
    .webdev-icon{width:54px;height:54px;display:grid;place-items:center;margin-bottom:19px;border-radius:15px;background:#eaf5f7;color:var(--wd-teal);font-size:25px}
    .webdev-card h3{margin-bottom:10px;font-size:19px;font-weight:750}.webdev-card p{margin:0;color:var(--wd-muted);font-size:14px;line-height:1.75}
    .webdev-step{display:flex;gap:16px;padding:21px 0;border-bottom:1px solid #e8eef4}.webdev-step:last-child{border:0}
    .webdev-step-no{flex:0 0 42px;width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:#eaf5f7;color:var(--wd-teal);font-weight:800}
    .webdev-step h3{font-size:18px;font-weight:750;margin:0 0 6px}.webdev-step p{margin:0;color:var(--wd-muted);font-size:14px;line-height:1.7}
    .webdev-highlight{padding:34px;border-radius:22px;background:linear-gradient(135deg,#103d70,#087f83);color:#fff}
    .webdev-highlight h2{color:#fff;font-weight:800}.webdev-highlight p{color:rgba(255,255,255,.82);line-height:1.8}
    .webdev-check{display:flex;gap:10px;margin:13px 0;color:inherit}.webdev-check i{color:#39d1b7;margin-top:3px}
    .webdev-cta{padding:62px 25px;border-radius:24px;background:#edf5fa;text-align:center}.webdev-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--wd-ink)}.webdev-cta p{max-width:680px;margin:12px auto 25px;color:var(--wd-muted);line-height:1.8}
    @media(max-width:767px){.webdev-hero{padding:70px 0 55px}.webdev-section{padding:58px 0}.webdev-highlight{padding:25px}}
</style>

<div class="webdev-page">
    <!-- Hero -->
    <section class="webdev-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="eyebrow"><i class="ph ph-browser"></i> DIGITAL EXPERIENCES & WEB SOLUTIONS</span>
                    <h1>Web Design & Development</h1>
                    <p>Create a strong digital presence with modern, responsive and user-friendly websites. Softmech delivers web design and development solutions focused on your brand, business goals and customer experience.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg">Start Your Project <i class="ph ph-arrow-up-right ms-2"></i></a>
                        <a href="#web-services" class="btn btn-outline-light btn-lg">Explore Services</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="webdev-preview">
                        <div class="webdev-preview-head"><span><i class="ph ph-monitor me-2"></i>Website Preview</span><i class="ph ph-dots-three-outline-vertical"></i></div>
                        <div class="webdev-browser">
                            <div class="webdev-browser-top"><span></span><span></span><span></span></div>
                            <div class="webdev-browser-body">
                                <div class="webdev-browser-nav"></div>
                                <div class="webdev-browser-banner"><strong>Build Your Digital Presence</strong><small>Responsive design. Clear experience.</small></div>
                                <div class="webdev-browser-cards"><span></span><span></span><span></span></div>
                            </div>
                        </div>
                        <small class="text-white-50 d-block mt-3">Illustrative website preview</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Intro -->
    <section class="webdev-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="webdev-kicker">Web solutions for your business</span>
                <h2 class="webdev-heading">Websites Designed to Make a Lasting Impression</h2>
                <p class="webdev-desc">From business websites to custom web applications, we combine thoughtful design and reliable development to create digital experiences that work across devices.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="webdev-card"><div class="webdev-icon"><i class="ph ph-paint-brush"></i></div><h3>Custom Website Design</h3><p>Design a professional website that reflects your brand identity, communicates your value and guides visitors clearly.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="webdev-card"><div class="webdev-icon"><i class="ph ph-code"></i></div><h3>Website Development</h3><p>Build responsive, maintainable websites with structured code and functionality aligned with your requirements.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="webdev-card"><div class="webdev-icon"><i class="ph ph-device-mobile"></i></div><h3>Responsive Web Design</h3><p>Deliver a consistent browsing experience across desktops, tablets and mobile devices.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="webdev-section soft" id="web-services">
        <div class="container">
            <div class="text-center mb-5">
                <span class="webdev-kicker">Our web development services</span>
                <h2 class="webdev-heading">Complete Services for Your Online Presence</h2>
                <p class="webdev-desc">Choose the website and application capabilities that suit your business objectives and future plans.</p>
            </div>
            <div class="row g-4">
                @php
                    $webServices = [
                        ['ph-buildings','Corporate & Business Websites','Professional websites to present your company, services, capabilities and contact information.'],
                        ['ph-shopping-cart','E-commerce Websites','Online storefronts with product catalogues, shopping journeys and business-focused features.'],
                        ['ph-layout','Landing Pages','Focused campaign and service pages designed to communicate a clear message and call to action.'],
                        ['ph-app-window','Custom Web Applications','Browser-based applications built around your specific business processes and users.'],
                        ['ph-magnifying-glass','SEO-Friendly Structure','Organised page structure, metadata support and clean URLs to help search engines understand your content.'],
                        ['ph-wrench','Website Maintenance','Ongoing updates, content changes and technical improvements based on your support requirements.'],
                        ['ph-database','CMS Integration','Manage website content through a suitable content management system.'],
                        ['ph-plugs-connected','Third-Party Integration','Connect websites with supported payment, communication and business services.'],
                    ];
                @endphp
                @foreach($webServices as $service)
                    <div class="col-md-6 col-lg-3">
                        <div class="webdev-card">
                            <div class="webdev-icon"><i class="ph {{ $service[0] }}"></i></div>
                            <h3>{{ $service[1] }}</h3>
                            <p>{{ $service[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Process and benefits -->
    <section class="webdev-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="webdev-kicker">Our development process</span>
                    <h2 class="webdev-heading" style="margin-left:0">From Your Idea to a Live Website</h2>
                    <p class="webdev-desc" style="margin-left:0">A clear process helps keep the design, development and delivery aligned with your requirements.</p>
                    <div class="webdev-step"><span class="webdev-step-no">01</span><div><h3>Discovery & Planning</h3><p>Understand your business, audience, goals and required website features.</p></div></div>
                    <div class="webdev-step"><span class="webdev-step-no">02</span><div><h3>Design & Structure</h3><p>Plan page layouts, navigation and visual direction for the website.</p></div></div>
                    <div class="webdev-step"><span class="webdev-step-no">03</span><div><h3>Development & Testing</h3><p>Build responsive pages and test functionality across supported devices and browsers.</p></div></div>
                    <div class="webdev-step"><span class="webdev-step-no">04</span><div><h3>Launch & Support</h3><p>Prepare the website for launch and provide agreed post-launch support.</p></div></div>
                </div>
                <div class="col-lg-7">
                    <div class="webdev-highlight">
                        <span class="text-uppercase fw-bold small" style="letter-spacing:1.5px">Why choose Softmech</span>
                        <h2 class="mt-3 mb-3">A Website Built Around Your Business Goals</h2>
                        <p>We focus on creating websites that are easy to navigate, consistent with your brand and prepared for your next stage of digital growth.</p>
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="webdev-check"><i class="ph-fill ph-check-circle"></i><span>Business-focused design</span></div>
                                <div class="webdev-check"><i class="ph-fill ph-check-circle"></i><span>Responsive user experience</span></div>
                                <div class="webdev-check"><i class="ph-fill ph-check-circle"></i><span>Maintainable development</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="webdev-check"><i class="ph-fill ph-check-circle"></i><span>Clear website navigation</span></div>
                                <div class="webdev-check"><i class="ph-fill ph-check-circle"></i><span>Scalable functionality</span></div>
                                <div class="webdev-check"><i class="ph-fill ph-check-circle"></i><span>Integration-ready approach</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="webdev-section soft">
        <div class="container">
            <div class="webdev-cta">
                <span class="webdev-kicker">Softmech Solutions</span>
                <h2>Ready to Build Your Website?</h2>
                <p>Share your website goals and requirements with our team. Let's plan a digital experience that supports your business.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">Contact Our Team <i class="ph ph-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
