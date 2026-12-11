@extends('layouts.app')

@section('content')

<style>
    .amc-page { color: #26364b; overflow: hidden; }
    .amc-page .amc-hero {
        position: relative; overflow: hidden; color: #fff;
        background: linear-gradient(120deg, #102b55 0%, #145b91 58%, #087f91 100%);
        border-radius: 0 0 34px 34px;
    }
    .amc-page .amc-hero:before,
    .amc-page .amc-hero:after {
        content: ""; position: absolute; border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%; pointer-events: none;
    }
    .amc-page .amc-hero:before { width: 420px; height: 420px; right: -110px; top: -210px; }
    .amc-page .amc-hero:after { width: 300px; height: 300px; right: 20px; bottom: -210px; }
    .amc-page .amc-eyebrow {
        display: inline-flex; align-items: center; gap: 9px; padding: 8px 14px;
        border: 1px solid rgba(255,255,255,.25); border-radius: 50px;
        background: rgba(255,255,255,.09); font-size: 13px; letter-spacing: .3px;
    }
    .amc-page .amc-hero h1 { color: #fff; font-weight: 800; line-height: 1.12; }
    .amc-page .amc-hero p { color: rgba(255,255,255,.82); max-width: 650px; line-height: 1.8; }
    .amc-page .amc-hero-visual {
        min-height: 300px; border: 1px solid rgba(255,255,255,.2);
        border-radius: 26px; padding: 24px; background: rgba(255,255,255,.10);
        backdrop-filter: blur(8px); box-shadow: 0 24px 60px rgba(4,20,45,.18);
    }
    .amc-page .amc-service-tile {
        display: flex; align-items: center; gap: 13px; padding: 15px;
        background: rgba(255,255,255,.10); border: 1px solid rgba(255,255,255,.13);
        border-radius: 15px; color: #fff; margin-bottom: 12px;
    }
    .amc-page .amc-service-tile i { font-size: 23px; color: #7de3e0; }
    .amc-page .amc-section-kicker { color: #087f91; font-size: 13px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; }
    .amc-page .amc-section-title { color: #142d50; font-weight: 800; line-height: 1.2; }
    .amc-page .amc-card {
        height: 100%; padding: 26px; background: #fff; border: 1px solid #e8eef5;
        border-radius: 20px; box-shadow: 0 10px 35px rgba(19,54,91,.055);
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .amc-page .amc-card:hover { transform: translateY(-5px); box-shadow: 0 18px 40px rgba(19,54,91,.10); }
    .amc-page .amc-icon {
        width: 54px; height: 54px; display: inline-flex; align-items: center; justify-content: center;
        border-radius: 16px; color: #087f91; background: #e9f8f8; font-size: 25px; margin-bottom: 18px;
    }
    .amc-page .amc-card h3 { color: #17365d; font-size: 19px; font-weight: 750; margin-bottom: 10px; }
    .amc-page .amc-card p { color: #66758a; line-height: 1.75; margin: 0; }
    .amc-page .amc-soft-section { background: #f4f8fc; }
    .amc-page .amc-step {
        position: relative; padding: 25px 22px; height: 100%; background: #fff;
        border: 1px solid #e5edf5; border-radius: 18px;
    }
    .amc-page .amc-step-no {
        display: inline-flex; width: 38px; height: 38px; align-items: center; justify-content: center;
        border-radius: 12px; color: #fff; font-weight: 800;
        background: linear-gradient(135deg,#155a91,#08a0a0); margin-bottom: 17px;
    }
    .amc-page .amc-benefits {
        border-radius: 26px; padding: 38px; color: #fff;
        background: linear-gradient(120deg,#102b55,#126b91 68%,#078c91);
    }
    .amc-page .amc-benefits h2 { color: #fff; font-weight: 800; }
    .amc-page .amc-benefit { display: flex; gap: 12px; align-items: flex-start; color: rgba(255,255,255,.9); line-height: 1.65; }
    .amc-page .amc-benefit i { color: #83e5dc; font-size: 20px; margin-top: 2px; }
    .amc-page .amc-cta {
        border: 1px solid #e2edf5; border-radius: 24px; padding: 34px;
        background: linear-gradient(110deg,#f1f8fc,#f4fbfb);
    }
    .amc-page .amc-btn {
        display: inline-flex; align-items: center; gap: 9px; padding: 13px 23px;
        border-radius: 50px; color: #fff; text-decoration: none; font-weight: 700;
        background: linear-gradient(100deg,#155a91,#078e96); transition: .25s ease;
    }
    .amc-page .amc-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 10px 22px rgba(8,126,145,.22); }
    @media (max-width: 767px) {
        .amc-page .amc-hero { border-radius: 0 0 22px 22px; }
        .amc-page .amc-benefits, .amc-page .amc-cta { padding: 25px; }
        .amc-page .amc-hero-visual { min-height: auto; }
    }
</style>

<div class="amc-page">

    <!-- Hero Section -->
    <section class="amc-hero py-5 py-lg-5">
        <div class="container py-lg-4">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7 position-relative" style="z-index:1;">
                    <span class="amc-eyebrow mb-4">
                        <i class="ph ph-wrench"></i>
                        Reliable Support • Planned Maintenance
                    </span>
                    <h1 class="display-4 mb-4">Annual Maintenance<br>Contracts (AMC)</h1>
                    <p class="mb-4">
                        Keep your software applications and digital systems reliable with structured
                        maintenance, technical support and timely issue resolution. Softmech helps
                        organisations maintain business continuity and get more value from their technology.
                    </p>
                    <a href="{{ url('/contact') }}" class="amc-btn">
                        Discuss Your AMC Requirements <i class="ph ph-arrow-up-right"></i>
                    </a>
                </div>
                <div class="col-lg-5 position-relative" style="z-index:1;">
                    <div class="amc-hero-visual">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <div class="small text-white-50">MAINTENANCE OVERVIEW</div>
                                <h4 class="text-white fw-bold mb-0">System Care Plan</h4>
                            </div>
                            <i class="ph ph-shield-check" style="font-size:38px;color:#83e5dc;"></i>
                        </div>
                        <div class="amc-service-tile">
                            <i class="ph ph-monitor"></i>
                            <div><strong class="d-block">Application Monitoring</strong><small class="text-white-50">Track system health and issues</small></div>
                        </div>
                        <div class="amc-service-tile">
                            <i class="ph ph-bug"></i>
                            <div><strong class="d-block">Issue Resolution</strong><small class="text-white-50">Troubleshooting and corrective support</small></div>
                        </div>
                        <div class="amc-service-tile">
                            <i class="ph ph-arrows-clockwise"></i>
                            <div><strong class="d-block">Updates & Maintenance</strong><small class="text-white-50">Planned updates and system upkeep</small></div>
                        </div>
                        <div class="d-flex align-items-center gap-2 mt-3 small text-white-50">
                            <i class="ph-fill ph-check-circle" style="color:#83e5dc;font-size:18px;"></i>
                            Support aligned with your agreed service scope
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Introduction -->
    <section class="py-5 py-lg-5">
        <div class="container py-lg-3">
            <div class="row align-items-center gy-4">
                <div class="col-lg-5">
                    <span class="amc-section-kicker">Technology that stays dependable</span>
                    <h2 class="amc-section-title display-6 mt-3 mb-3">Ongoing care for your business-critical applications</h2>
                </div>
                <div class="col-lg-7">
                    <p class="text-secondary mb-0" style="line-height:1.9;">
                        An Annual Maintenance Contract provides a planned approach to maintaining
                        applications after deployment. Instead of waiting for problems to disrupt
                        operations, your organisation can work with a support team for maintenance,
                        technical assistance, performance checks and agreed enhancements.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="amc-soft-section py-5 py-lg-5">
        <div class="container py-lg-3">
            <div class="text-center mx-auto mb-5" style="max-width:720px;">
                <span class="amc-section-kicker">AMC Services</span>
                <h2 class="amc-section-title display-6 mt-2 mb-3">Complete application maintenance and support</h2>
                <p class="text-secondary mb-0">Support activities can be defined around your application, infrastructure and operational requirements.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="amc-card">
                        <span class="amc-icon"><i class="ph ph-headset"></i></span>
                        <h3>Technical Support</h3>
                        <p>Assistance for application-related queries, troubleshooting and technical issues through agreed support channels.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="amc-card">
                        <span class="amc-icon"><i class="ph ph-bug-beetle"></i></span>
                        <h3>Bug Fixes & Issue Resolution</h3>
                        <p>Identification, diagnosis and correction of software defects to help keep application functions working reliably.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="amc-card">
                        <span class="amc-icon"><i class="ph ph-gauge"></i></span>
                        <h3>Performance Monitoring</h3>
                        <p>Periodic checks to identify performance concerns and recommend improvements for a smoother user experience.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="amc-card">
                        <span class="amc-icon"><i class="ph ph-shield-check"></i></span>
                        <h3>Security & Updates</h3>
                        <p>Planned maintenance updates and security-related checks within the agreed application and infrastructure scope.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="amc-card">
                        <span class="amc-icon"><i class="ph ph-database"></i></span>
                        <h3>Database & Backup Support</h3>
                        <p>Database health checks and backup coordination to support data reliability and recovery readiness.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="amc-card">
                        <span class="amc-icon"><i class="ph ph-arrows-clockwise"></i></span>
                        <h3>Enhancements & Updates</h3>
                        <p>Minor improvements and application updates based on the scope, priorities and terms agreed in the AMC.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process -->
    <section class="py-5 py-lg-5">
        <div class="container py-lg-3">
            <div class="text-center mx-auto mb-5" style="max-width:700px;">
                <span class="amc-section-kicker">Our Support Process</span>
                <h2 class="amc-section-title display-6 mt-2 mb-3">A clear and organised maintenance workflow</h2>
                <p class="text-secondary mb-0">A structured process helps teams report, prioritise and resolve maintenance requirements.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="amc-step">
                        <span class="amc-step-no">01</span>
                        <h3 class="h5 fw-bold text-dark">Understand</h3>
                        <p class="text-secondary mb-0">Review the application, current setup, support needs and maintenance scope.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="amc-step">
                        <span class="amc-step-no">02</span>
                        <h3 class="h5 fw-bold text-dark">Plan</h3>
                        <p class="text-secondary mb-0">Define service coverage, communication channels, priorities and response terms.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="amc-step">
                        <span class="amc-step-no">03</span>
                        <h3 class="h5 fw-bold text-dark">Maintain</h3>
                        <p class="text-secondary mb-0">Handle support requests, maintenance activities, fixes and agreed updates.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="amc-step">
                        <span class="amc-step-no">04</span>
                        <h3 class="h5 fw-bold text-dark">Review</h3>
                        <p class="text-secondary mb-0">Review recurring issues, completed work and upcoming maintenance priorities.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="py-5 py-lg-5 amc-soft-section">
        <div class="container py-lg-3">
            <div class="amc-benefits">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-5">
                        <span class="text-uppercase small fw-bold" style="letter-spacing:1.2px;color:#83e5dc;">Why choose AMC</span>
                        <h2 class="display-6 mt-3 mb-3">Keep operations moving with dependable support</h2>
                        <p class="mb-0" style="color:rgba(255,255,255,.8);line-height:1.8;">
                            A defined maintenance arrangement gives your team a clear path for handling
                            application issues and planned upkeep.
                        </p>
                    </div>
                    <div class="col-lg-7">
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="amc-benefit"><i class="ph-fill ph-check-circle"></i><span>More predictable maintenance planning</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="amc-benefit"><i class="ph-fill ph-check-circle"></i><span>Access to technical assistance</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="amc-benefit"><i class="ph-fill ph-check-circle"></i><span>Better visibility into recurring issues</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="amc-benefit"><i class="ph-fill ph-check-circle"></i><span>Planned updates and upkeep</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="amc-benefit"><i class="ph-fill ph-check-circle"></i><span>Reduced internal support burden</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="amc-benefit"><i class="ph-fill ph-check-circle"></i><span>Support aligned with business needs</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-5 py-lg-5">
        <div class="container">
            <div class="amc-cta">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-8">
                        <span class="amc-section-kicker">Let's keep your systems reliable</span>
                        <h2 class="amc-section-title h2 mt-2 mb-2">Looking for an AMC partner for your application?</h2>
                        <p class="text-secondary mb-0">Talk to Softmech about your application, support expectations and maintenance requirements.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ url('/contact') }}" class="amc-btn">Contact Softmech <i class="ph ph-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection
