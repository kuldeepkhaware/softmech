@extends('layouts.app')

@section('title', 'API Integration with Third-Party Systems | Softmech Solutions')

@section('content')
<style>
    .api-page{--api-blue:#174b8c;--api-teal:#078b83;--api-ink:#172b4d;--api-muted:#66758a;color:var(--api-ink)}
    .api-hero{position:relative;overflow:hidden;padding:100px 0 85px;background:linear-gradient(120deg,#092d59 0%,#174b8c 58%,#087f83 100%);color:#fff}
    .api-hero:before,.api-hero:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.14);border-radius:50%;pointer-events:none}
    .api-hero:before{width:520px;height:520px;right:-120px;top:-270px}.api-hero:after{width:350px;height:350px;right:70px;bottom:-260px}
    .api-hero .eyebrow{display:inline-flex;align-items:center;gap:9px;padding:8px 15px;border:1px solid rgba(255,255,255,.28);border-radius:30px;background:rgba(255,255,255,.09);font-size:13px;font-weight:700;letter-spacing:.5px}
    .api-hero h1{max-width:760px;margin:22px 0 18px;color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800}
    .api-hero p{max-width:680px;color:rgba(255,255,255,.83);font-size:17px;line-height:1.8}
    .api-visual{width:min(100%,410px);margin:auto;padding:23px;border:1px solid rgba(255,255,255,.28);border-radius:24px;background:rgba(255,255,255,.12);box-shadow:0 25px 70px rgba(0,0,0,.22);backdrop-filter:blur(10px)}
    .api-visual-head{display:flex;justify-content:space-between;align-items:center;color:#fff;font-weight:700;margin-bottom:18px}
    .api-node{padding:14px 16px;margin:10px 0;border-radius:13px;background:#fff;color:#17365f;display:flex;align-items:center;justify-content:space-between;gap:12px}
    .api-node small{display:block;color:#718198}.api-node strong{font-size:15px}
    .api-connector{text-align:center;color:#fff;font-size:22px;line-height:1}
    .api-section{padding:82px 0}.api-section.soft{background:#f4f8fc}
    .api-kicker{color:var(--api-teal);font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}
    .api-heading{max-width:760px;margin:10px auto 14px;color:var(--api-ink);font-size:clamp(28px,3.5vw,42px);font-weight:800;line-height:1.2}
    .api-desc{max-width:760px;margin:0 auto;color:var(--api-muted);line-height:1.8}
    .api-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:18px;background:#fff;transition:.25s ease}
    .api-card:hover{transform:translateY(-6px);border-color:#b8d8e7;box-shadow:0 18px 42px rgba(20,58,94,.09)}
    .api-icon{width:54px;height:54px;display:grid;place-items:center;margin-bottom:19px;border-radius:15px;background:#eaf5f7;color:var(--api-teal);font-size:25px}
    .api-card h3{margin-bottom:10px;font-size:19px;font-weight:750}.api-card p{margin:0;color:var(--api-muted);font-size:14px;line-height:1.75}
    .api-step{display:flex;gap:16px;padding:21px 0;border-bottom:1px solid #e8eef4}.api-step:last-child{border:0}
    .api-step-no{flex:0 0 42px;width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:#eaf5f7;color:var(--api-teal);font-weight:800}
    .api-step h3{font-size:18px;font-weight:750;margin:0 0 6px}.api-step p{margin:0;color:var(--api-muted);font-size:14px;line-height:1.7}
    .api-highlight{padding:34px;border-radius:22px;background:linear-gradient(135deg,#103d70,#087f83);color:#fff}
    .api-highlight h2{color:#fff;font-weight:800}.api-highlight p{color:rgba(255,255,255,.82);line-height:1.8}
    .api-check{display:flex;gap:10px;margin:13px 0;color:inherit}.api-check i{color:#39d1b7;margin-top:3px}
    .api-cta{padding:62px 25px;border-radius:24px;background:#edf5fa;text-align:center}.api-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--api-ink)}.api-cta p{max-width:680px;margin:12px auto 25px;color:var(--api-muted);line-height:1.8}
    @media(max-width:767px){.api-hero{padding:70px 0 55px}.api-section{padding:58px 0}.api-highlight{padding:25px}}
</style>

<div class="api-page">
    <!-- Hero -->
    <section class="api-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="eyebrow"><i class="ph ph-plugs-connected"></i> CONNECTED BUSINESS SYSTEMS</span>
                    <h1>API Integration with Third-Party Systems</h1>
                    <p>Connect your business applications and external platforms through secure, structured API integrations. Enable systems to exchange information and support smoother workflows across your organisation.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg">Discuss Integration <i class="ph ph-arrow-up-right ms-2"></i></a>
                        <a href="#api-capabilities" class="btn btn-outline-light btn-lg">Explore Capabilities</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="api-visual">
                        <div class="api-visual-head"><span><i class="ph ph-share-network me-2"></i>Integration Flow</span><i class="ph ph-arrows-left-right"></i></div>
                        <div class="api-node"><span><small>Business application</small><strong><i class="ph ph-desktop text-primary me-2"></i>Your System</strong></span><i class="ph ph-check-circle text-success fs-4"></i></div>
                        <div class="api-connector"><i class="ph ph-arrows-down-up"></i></div>
                        <div class="api-node"><span><small>Integration layer</small><strong><i class="ph ph-code text-primary me-2"></i>API Connection</strong></span><i class="ph ph-plugs-connected text-success fs-4"></i></div>
                        <div class="api-connector"><i class="ph ph-arrows-down-up"></i></div>
                        <div class="api-node"><span><small>External platform</small><strong><i class="ph ph-cloud text-primary me-2"></i>Third-Party Service</strong></span><i class="ph ph-check-circle text-success fs-4"></i></div>
                        <small class="text-white-50">Illustrative integration flow</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Intro -->
    <section class="api-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="api-kicker">Seamless system connectivity</span>
                <h2 class="api-heading">Make Your Applications Work Together</h2>
                <p class="api-desc">API integration helps connect independent applications, exchange approved data and coordinate business processes without relying on disconnected manual steps.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="api-card"><div class="api-icon"><i class="ph ph-arrows-left-right"></i></div><h3>Data Exchange</h3><p>Transfer relevant information between connected systems using agreed API structures and formats.</p></div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="api-card"><div class="api-icon"><i class="ph ph-flow-arrow"></i></div><h3>Workflow Connectivity</h3><p>Coordinate actions across applications to support connected business processes.</p></div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="api-card"><div class="api-icon"><i class="ph ph-shield-check"></i></div><h3>Controlled Access</h3><p>Use authentication and permission checks appropriate to the systems being integrated.</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Capabilities -->
    <section class="api-section soft" id="api-capabilities">
        <div class="container">
            <div class="text-center mb-5">
                <span class="api-kicker">Integration capabilities</span>
                <h2 class="api-heading">Connect the Tools Your Business Relies On</h2>
                <p class="api-desc">Integration scope can be tailored to the available APIs, technical requirements and data permissions of each platform.</p>
            </div>
            <div class="row g-4">
                @php
                    $apiFeatures = [
                        ['ph-cloud-arrow-down','Cloud & SaaS Platforms','Connect external cloud applications and business services through their supported APIs.'],
                        ['ph-credit-card','Payment Gateway Integration','Connect payment services to support payment status updates and transaction workflows.'],
                        ['ph-envelope-simple','Email & SMS Services','Integrate communication providers for system notifications and message workflows.'],
                        ['ph-users-three','CRM & ERP Connectivity','Exchange relevant customer, order and operational data between business platforms.'],
                        ['ph-database','Database & Application Sync','Coordinate approved data exchange between applications and data services.'],
                        ['ph-webhooks-logo','Webhook-Based Updates','Receive event notifications from supported platforms when defined activities occur.'],
                        ['ph-fingerprint','Authentication Services','Connect supported identity services and implement suitable access verification flows.'],
                        ['ph-chart-line-up','Reporting & Analytics Tools','Send selected information to reporting platforms for consolidated business insights.'],
                    ];
                @endphp
                @foreach($apiFeatures as $feature)
                    <div class="col-md-6 col-lg-3">
                        <div class="api-card">
                            <div class="api-icon"><i class="ph {{ $feature[0] }}"></i></div>
                            <h3>{{ $feature[1] }}</h3>
                            <p>{{ $feature[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Process and benefits -->
    <section class="api-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="api-kicker">Our integration process</span>
                    <h2 class="api-heading" style="margin-left:0">A Structured Approach to Every Integration</h2>
                    <p class="api-desc" style="margin-left:0">We begin by understanding the systems involved, the data to be exchanged and the expected business outcome.</p>
                    <div class="api-step"><span class="api-step-no">01</span><div><h3>Requirement Analysis</h3><p>Identify platforms, API availability, data fields and integration goals.</p></div></div>
                    <div class="api-step"><span class="api-step-no">02</span><div><h3>Integration Planning</h3><p>Define data flow, authentication, validation and error-handling requirements.</p></div></div>
                    <div class="api-step"><span class="api-step-no">03</span><div><h3>Development & Testing</h3><p>Build the connection and test expected responses, edge cases and failures.</p></div></div>
                    <div class="api-step"><span class="api-step-no">04</span><div><h3>Deployment & Support</h3><p>Deploy the integration and review its operation based on agreed support needs.</p></div></div>
                </div>
                <div class="col-lg-7">
                    <div class="api-highlight">
                        <span class="text-uppercase fw-bold small" style="letter-spacing:1.5px">Business advantages</span>
                        <h2 class="mt-3 mb-3">Create a More Connected Digital Ecosystem</h2>
                        <p>Well-planned integrations help reduce disconnected workflows and make relevant information available across authorised systems.</p>
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="api-check"><i class="ph-fill ph-check-circle"></i><span>Reduced manual data entry</span></div>
                                <div class="api-check"><i class="ph-fill ph-check-circle"></i><span>Consistent data exchange</span></div>
                                <div class="api-check"><i class="ph-fill ph-check-circle"></i><span>Connected workflows</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="api-check"><i class="ph-fill ph-check-circle"></i><span>Centralised information flow</span></div>
                                <div class="api-check"><i class="ph-fill ph-check-circle"></i><span>Scalable integrations</span></div>
                                <div class="api-check"><i class="ph-fill ph-check-circle"></i><span>Improved process visibility</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="api-section soft">
        <div class="container">
            <div class="api-cta">
                <span class="api-kicker">Softmech Solutions</span>
                <h2>Need to Connect Your Business Systems?</h2>
                <p>Tell us which applications you use and what information needs to flow between them. Our team can help define an integration approach.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">Talk to Our Team <i class="ph ph-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
