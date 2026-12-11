@extends('layouts.app')

@section('content')

<style>
    .bugfix-page { color: #26364b; overflow: hidden; }
    .bugfix-page .bugfix-hero {
        position: relative; overflow: hidden; color: #fff;
        background: linear-gradient(120deg, #102b55 0%, #145b91 58%, #087f91 100%);
        border-radius: 0 0 34px 34px;
    }
    .bugfix-page .bugfix-hero:before,
    .bugfix-page .bugfix-hero:after {
        content: ""; position: absolute; border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%; pointer-events: none;
    }
    .bugfix-page .bugfix-hero:before { width: 420px; height: 420px; right: -110px; top: -210px; }
    .bugfix-page .bugfix-hero:after { width: 300px; height: 300px; right: 20px; bottom: -210px; }
    .bugfix-page .bugfix-eyebrow {
        display: inline-flex; align-items: center; gap: 9px; padding: 8px 14px;
        border: 1px solid rgba(255,255,255,.25); border-radius: 50px;
        background: rgba(255,255,255,.09); font-size: 13px;
    }
    .bugfix-page .bugfix-hero h1 { color: #fff; font-weight: 800; line-height: 1.12; }
    .bugfix-page .bugfix-hero p { color: rgba(255,255,255,.82); max-width: 650px; line-height: 1.8; }
    .bugfix-page .bugfix-visual {
        min-height: 300px; border: 1px solid rgba(255,255,255,.2); border-radius: 26px;
        padding: 24px; background: rgba(255,255,255,.10); backdrop-filter: blur(8px);
        box-shadow: 0 24px 60px rgba(4,20,45,.18);
    }
    .bugfix-page .bugfix-status {
        display: flex; align-items: center; gap: 12px; padding: 15px; margin-bottom: 12px;
        border-radius: 15px; color: #fff; background: rgba(255,255,255,.10);
        border: 1px solid rgba(255,255,255,.13);
    }
    .bugfix-page .bugfix-status i { color: #83e5dc; font-size: 23px; }
    .bugfix-page .bugfix-kicker { color: #087f91; font-size: 13px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; }
    .bugfix-page .bugfix-title { color: #142d50; font-weight: 800; line-height: 1.2; }
    .bugfix-page .bugfix-card {
        height: 100%; padding: 26px; background: #fff; border: 1px solid #e8eef5;
        border-radius: 20px; box-shadow: 0 10px 35px rgba(19,54,91,.055);
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .bugfix-page .bugfix-card:hover { transform: translateY(-5px); box-shadow: 0 18px 40px rgba(19,54,91,.10); }
    .bugfix-page .bugfix-icon {
        width: 54px; height: 54px; display: inline-flex; align-items: center; justify-content: center;
        border-radius: 16px; color: #087f91; background: #e9f8f8; font-size: 25px; margin-bottom: 18px;
    }
    .bugfix-page .bugfix-card h3 { color: #17365d; font-size: 19px; font-weight: 750; margin-bottom: 10px; }
    .bugfix-page .bugfix-card p { color: #66758a; line-height: 1.75; margin: 0; }
    .bugfix-page .bugfix-soft { background: #f4f8fc; }
    .bugfix-page .bugfix-step { height: 100%; padding: 25px 22px; background: #fff; border: 1px solid #e5edf5; border-radius: 18px; }
    .bugfix-page .bugfix-step-no {
        display: inline-flex; width: 38px; height: 38px; align-items: center; justify-content: center;
        border-radius: 12px; color: #fff; font-weight: 800;
        background: linear-gradient(135deg,#155a91,#08a0a0); margin-bottom: 17px;
    }
    .bugfix-page .bugfix-benefits {
        border-radius: 26px; padding: 38px; color: #fff;
        background: linear-gradient(120deg,#102b55,#126b91 68%,#078c91);
    }
    .bugfix-page .bugfix-benefits h2 { color: #fff; font-weight: 800; }
    .bugfix-page .bugfix-benefit { display: flex; gap: 12px; align-items: flex-start; color: rgba(255,255,255,.9); line-height: 1.65; }
    .bugfix-page .bugfix-benefit i { color: #83e5dc; font-size: 20px; margin-top: 2px; }
    .bugfix-page .bugfix-cta {
        border: 1px solid #e2edf5; border-radius: 24px; padding: 34px;
        background: linear-gradient(110deg,#f1f8fc,#f4fbfb);
    }
    .bugfix-page .bugfix-btn {
        display: inline-flex; align-items: center; gap: 9px; padding: 13px 23px;
        border-radius: 50px; color: #fff; text-decoration: none; font-weight: 700;
        background: linear-gradient(100deg,#155a91,#078e96); transition: .25s ease;
    }
    .bugfix-page .bugfix-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 10px 22px rgba(8,126,145,.22); }
    @media (max-width: 767px) {
        .bugfix-page .bugfix-hero { border-radius: 0 0 22px 22px; }
        .bugfix-page .bugfix-benefits, .bugfix-page .bugfix-cta { padding: 25px; }
        .bugfix-page .bugfix-visual { min-height: auto; }
    }
</style>

<div class="bugfix-page">

    <!-- Hero Section -->
    <section class="bugfix-hero py-5 py-lg-5">
        <div class="container py-lg-4">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7 position-relative" style="z-index:1;">
                    <span class="bugfix-eyebrow mb-4">
                        <i class="ph ph-code"></i>
                        Software Care • Continuous Improvement
                    </span>
                    <h1 class="display-4 mb-4">Bug Fixing, Upgrades<br>& Monitoring</h1>
                    <p class="mb-4">
                        Keep your business applications stable, secure and up to date.
                        Softmech helps identify software issues, apply planned upgrades and
                        monitor application health so your teams can work with confidence.
                    </p>
                    <a href="{{ url('/contact') }}" class="bugfix-btn">
                        Discuss Your Application Needs <i class="ph ph-arrow-up-right"></i>
                    </a>
                </div>
                <div class="col-lg-5 position-relative" style="z-index:1;">
                    <div class="bugfix-visual">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <div class="small text-white-50">APPLICATION HEALTH</div>
                                <h4 class="text-white fw-bold mb-0">Maintenance Overview</h4>
                            </div>
                            <i class="ph ph-activity" style="font-size:38px;color:#83e5dc;"></i>
                        </div>
                        <div class="bugfix-status">
                            <i class="ph ph-bug"></i>
                            <div><strong class="d-block">Bug Fixing</strong><small class="text-white-50">Investigate and resolve reported defects</small></div>
                        </div>
                        <div class="bugfix-status">
                            <i class="ph ph-arrow-circle-up"></i>
                            <div><strong class="d-block">Software Upgrades</strong><small class="text-white-50">Planned updates and improvements</small></div>
                        </div>
                        <div class="bugfix-status">
                            <i class="ph ph-monitor"></i>
                            <div><strong class="d-block">System Monitoring</strong><small class="text-white-50">Review application health and performance</small></div>
                        </div>
                        <div class="d-flex align-items-center gap-2 mt-3 small text-white-50">
                            <i class="ph-fill ph-shield-check" style="color:#83e5dc;font-size:18px;"></i>
                            Maintenance performed within the agreed service scope
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Intro -->
    <section class="py-5 py-lg-5">
        <div class="container py-lg-3">
            <div class="row align-items-center gy-4">
                <div class="col-lg-5">
                    <span class="bugfix-kicker">Reliable application maintenance</span>
                    <h2 class="bugfix-title display-6 mt-3 mb-3">Improve stability, performance and application reliability</h2>
                </div>
                <div class="col-lg-7">
                    <p class="text-secondary mb-0" style="line-height:1.9;">
                        Software needs regular attention as business requirements, user expectations
                        and technology change. A planned maintenance approach helps address defects,
                        keep supported components updated and identify potential concerns before
                        they affect day-to-day operations.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="bugfix-soft py-5 py-lg-5">
        <div class="container py-lg-3">
            <div class="text-center mx-auto mb-5" style="max-width:720px;">
                <span class="bugfix-kicker">What We Maintain</span>
                <h2 class="bugfix-title display-6 mt-2 mb-3">Three essential pillars of application care</h2>
                <p class="text-secondary mb-0">A coordinated approach to fixing issues, keeping systems current and reviewing application health.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="bugfix-card">
                        <span class="bugfix-icon"><i class="ph ph-bug"></i></span>
                        <h3>Bug Identification & Fixing</h3>
                        <p>Investigate reported defects, reproduce errors, identify root causes and implement corrective fixes.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bugfix-card">
                        <span class="bugfix-icon"><i class="ph ph-arrow-circle-up"></i></span>
                        <h3>Application Upgrades</h3>
                        <p>Apply supported software, framework and dependency updates with appropriate compatibility checks.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bugfix-card">
                        <span class="bugfix-icon"><i class="ph ph-chart-line-up"></i></span>
                        <h3>System Monitoring</h3>
                        <p>Review application availability, performance indicators, error logs and operational alerts where configured.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bugfix-card">
                        <span class="bugfix-icon"><i class="ph ph-shield-check"></i></span>
                        <h3>Security Maintenance</h3>
                        <p>Review relevant security updates and address identified application-level risks within the agreed scope.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bugfix-card">
                        <span class="bugfix-icon"><i class="ph ph-gauge"></i></span>
                        <h3>Performance Optimisation</h3>
                        <p>Investigate slow pages, inefficient queries and resource bottlenecks, then recommend suitable improvements.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bugfix-card">
                        <span class="bugfix-icon"><i class="ph ph-clipboard-text"></i></span>
                        <h3>Testing & Change Records</h3>
                        <p>Validate fixes and upgrades and maintain clear records of completed maintenance activities.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process -->
    <section class="py-5 py-lg-5">
        <div class="container py-lg-3">
            <div class="text-center mx-auto mb-5" style="max-width:700px;">
                <span class="bugfix-kicker">Our Maintenance Process</span>
                <h2 class="bugfix-title display-6 mt-2 mb-3">A controlled approach to every change</h2>
                <p class="text-secondary mb-0">Issues and updates are handled through a clear workflow to support quality and continuity.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="bugfix-step">
                        <span class="bugfix-step-no">01</span>
                        <h3 class="h5 fw-bold text-dark">Detect</h3>
                        <p class="text-secondary mb-0">Receive issue reports or identify concerns through configured monitoring and reviews.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="bugfix-step">
                        <span class="bugfix-step-no">02</span>
                        <h3 class="h5 fw-bold text-dark">Analyse</h3>
                        <p class="text-secondary mb-0">Assess impact, investigate the cause and plan the appropriate corrective action.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="bugfix-step">
                        <span class="bugfix-step-no">03</span>
                        <h3 class="h5 fw-bold text-dark">Implement</h3>
                        <p class="text-secondary mb-0">Apply the fix or upgrade and carry out relevant validation before release.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="bugfix-step">
                        <span class="bugfix-step-no">04</span>
                        <h3 class="h5 fw-bold text-dark">Monitor</h3>
                        <p class="text-secondary mb-0">Review the result, watch for recurring issues and document the maintenance work.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="bugfix-soft py-5 py-lg-5">
        <div class="container py-lg-3">
            <div class="bugfix-benefits">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-5">
                        <span class="text-uppercase small fw-bold" style="letter-spacing:1.2px;color:#83e5dc;">Why planned maintenance</span>
                        <h2 class="display-6 mt-3 mb-3">Keep your applications ready for changing business needs</h2>
                        <p class="mb-0" style="color:rgba(255,255,255,.8);line-height:1.8;">
                            Consistent maintenance helps teams manage technical debt, reduce recurring
                            issues and make informed decisions about application improvements.
                        </p>
                    </div>
                    <div class="col-lg-7">
                        <div class="row g-4">
                            <div class="col-sm-6"><div class="bugfix-benefit"><i class="ph-fill ph-check-circle"></i><span>Timely handling of reported defects</span></div></div>
                            <div class="col-sm-6"><div class="bugfix-benefit"><i class="ph-fill ph-check-circle"></i><span>Better visibility into system health</span></div></div>
                            <div class="col-sm-6"><div class="bugfix-benefit"><i class="ph-fill ph-check-circle"></i><span>More controlled software updates</span></div></div>
                            <div class="col-sm-6"><div class="bugfix-benefit"><i class="ph-fill ph-check-circle"></i><span>Improved application performance</span></div></div>
                            <div class="col-sm-6"><div class="bugfix-benefit"><i class="ph-fill ph-check-circle"></i><span>Documented maintenance activities</span></div></div>
                            <div class="col-sm-6"><div class="bugfix-benefit"><i class="ph-fill ph-check-circle"></i><span>Support for long-term system reliability</span></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-5 py-lg-5">
        <div class="container">
            <div class="bugfix-cta">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-8">
                        <span class="bugfix-kicker">Keep your software up to date</span>
                        <h2 class="bugfix-title h2 mt-2 mb-2">Need help maintaining your business application?</h2>
                        <p class="text-secondary mb-0">Talk to Softmech about bug fixing, planned upgrades and application monitoring.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ url('/contact') }}" class="bugfix-btn">Contact Softmech <i class="ph ph-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection
