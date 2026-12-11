@extends('layouts.app')

@section('title', 'Enhanced OBHS Application | Softmech Solutions')

@section('content')
<style>
    .obhs-app-page{--obhs-primary:#174b8c;--obhs-secondary:#0b8f87;--obhs-ink:#172b4d;--obhs-muted:#66758a;color:var(--obhs-ink)}
    .obhs-app-hero{position:relative;overflow:hidden;padding:105px 0 90px;background:linear-gradient(120deg,#092d59 0%,#174b8c 58%,#087f83 100%);color:#fff}
    .obhs-app-hero:before,.obhs-app-hero:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.13);border-radius:50%;pointer-events:none}
    .obhs-app-hero:before{width:520px;height:520px;right:-110px;top:-260px}
    .obhs-app-hero:after{width:360px;height:360px;right:80px;bottom:-260px}
    .obhs-app-hero .eyebrow{display:inline-flex;gap:9px;align-items:center;padding:8px 15px;border:1px solid rgba(255,255,255,.28);border-radius:30px;background:rgba(255,255,255,.09);font-size:13px;font-weight:700;letter-spacing:.5px}
    .obhs-app-hero h1{max-width:760px;margin:22px 0 18px;color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800}
    .obhs-app-hero p{max-width:680px;color:rgba(255,255,255,.82);font-size:17px;line-height:1.8}
    .obhs-app-hero .hero-visual{min-height:330px;display:flex;align-items:center;justify-content:center}
    .obhs-app-hero .app-preview{width:min(100%,390px);padding:22px;border:1px solid rgba(255,255,255,.28);border-radius:26px;background:rgba(255,255,255,.12);box-shadow:0 25px 70px rgba(0,0,0,.22);backdrop-filter:blur(10px)}
    .app-preview-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;color:#fff;font-weight:700}
    .app-preview-card{padding:16px;margin:10px 0;border-radius:15px;background:#fff;color:#17365f}
    .app-preview-card small{display:block;color:#708198;margin-bottom:6px}
    .app-preview-stats{display:grid;grid-template-columns:1fr 1fr;gap:10px}
    .app-preview-stats strong{display:block;font-size:23px;color:#087f83}
    .obhs-app-section{padding:85px 0}
    .obhs-app-section.bg-soft{background:#f4f8fc}
    .obhs-app-section .section-kicker{color:var(--obhs-secondary);font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}
    .obhs-app-section .section-heading{max-width:760px;margin:10px auto 14px;color:var(--obhs-ink);font-size:clamp(28px,3.5vw,42px);font-weight:800;line-height:1.2}
    .obhs-app-section .section-desc{max-width:760px;margin:0 auto;color:var(--obhs-muted);line-height:1.8}
    .obhs-feature-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:18px;background:#fff;transition:all .25s ease}
    .obhs-feature-card:hover{transform:translateY(-6px);border-color:#b8d8e7;box-shadow:0 18px 42px rgba(20,58,94,.09)}
    .obhs-feature-icon{width:54px;height:54px;display:flex;align-items:center;justify-content:center;margin-bottom:20px;border-radius:15px;background:#eaf5f7;color:var(--obhs-secondary);font-size:25px}
    .obhs-feature-card h3{margin-bottom:10px;font-size:19px;font-weight:750;color:var(--obhs-ink)}
    .obhs-feature-card p{margin:0;color:var(--obhs-muted);font-size:14px;line-height:1.75}
    .obhs-app-module{display:flex;gap:18px;padding:22px 0;border-bottom:1px solid #e8eef4}
    .obhs-app-module:last-child{border:0}
    .obhs-app-module .number{flex:0 0 42px;width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:#eaf5f7;color:var(--obhs-secondary);font-weight:800}
    .obhs-app-module h3{font-size:18px;font-weight:750;margin:0 0 6px}
    .obhs-app-module p{margin:0;color:var(--obhs-muted);font-size:14px;line-height:1.7}
    .obhs-app-highlight{padding:34px;border-radius:22px;background:linear-gradient(135deg,#103d70,#087f83);color:#fff}
    .obhs-app-highlight h2{color:#fff;font-weight:800}
    .obhs-app-highlight p{color:rgba(255,255,255,.82);line-height:1.8}
    .obhs-app-check{display:flex;gap:10px;align-items:flex-start;margin:13px 0;color:inherit}
    .obhs-app-check i{color:#24b7a6;margin-top:3px}
    .obhs-app-cta{padding:65px 25px;border-radius:24px;background:#edf5fa;text-align:center}
    .obhs-app-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--obhs-ink)}
    .obhs-app-cta p{max-width:680px;margin:12px auto 25px;color:var(--obhs-muted);line-height:1.8}
    @media(max-width:767px){.obhs-app-hero{padding:75px 0 60px}.obhs-app-hero .hero-visual{margin-top:35px;min-height:auto}.obhs-app-section{padding:60px 0}.obhs-app-highlight{padding:25px}}
</style>

<div class="obhs-app-page">
    <section class="obhs-app-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="eyebrow"><i class="ph ph-train"></i> SMART RAILWAY OPERATIONS</span>
                    <h1>Enhanced OBHS Application</h1>
                    <p>Digitise On Board Housekeeping Services with a connected application for coach cleaning, workforce attendance, linen distribution, inspections and passenger feedback.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg">Request a Demo <i class="ph ph-arrow-up-right ms-2"></i></a>
                        <a href="#obhs-app-features" class="btn btn-outline-light btn-lg">Explore Features</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-visual">
                        <div class="app-preview">
                            <div class="app-preview-top"><span><i class="ph ph-train me-2"></i>OBHS Dashboard</span><i class="ph ph-bell"></i></div>
                            <div class="app-preview-card">
                                <small>Today's Service Overview</small>
                                <div class="app-preview-stats">
                                    <div><strong>128</strong><small>Coach Tasks</small></div>
                                    <div><strong>96%</strong><small>Attendance</small></div>
                                </div>
                            </div>
                            <div class="app-preview-card d-flex justify-content-between align-items-center"><span><i class="ph ph-check-circle text-success me-2"></i>Cleaning Status</span><strong class="text-success">On Track</strong></div>
                            <div class="app-preview-card d-flex justify-content-between align-items-center"><span><i class="ph ph-map-pin me-2"></i>Geo-tagged Activity</span><strong>Live</strong></div>
                            <div class="app-preview-card d-flex justify-content-between align-items-center"><span><i class="ph ph-chat-circle-text me-2"></i>Feedback</span><strong>Updated</strong></div>
                            <small class="text-white-50">Illustrative dashboard preview</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="obhs-app-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-kicker">One connected platform</span>
                <h2 class="section-heading">Manage On Board Housekeeping with greater visibility</h2>
                <p class="section-desc">The enhanced OBHS application brings field activities and operational information together, helping teams record work, monitor service delivery and review performance.</p>
            </div>
            <div class="row g-4" id="obhs-app-features">
                @php
                    $obhsFeatures = [
                        ['ph-clipboard-text','Digital Cleaning Reports','Record coach-wise cleaning activities and maintain service reports digitally.'],
                        ['ph-fingerprint','Smart Staff Attendance','Capture workforce attendance using biometric and face-detection options.'],
                        ['ph-map-pin-line','Geo-tagged Verification','Associate field activity with location information for better monitoring.'],
                        ['ph-package','Linen Distribution','Maintain digital records of linen distribution and related service activities.'],
                        ['ph-warning-circle','Penalty Management','Record service deficiencies and penalty-related observations for review.'],
                        ['ph-chat-circle-dots','Passenger Feedback','Collect and review passenger feedback to support service improvement.'],
                        ['ph-user-focus','TTE Feedback','Capture feedback from TTEs and bring service observations into the workflow.'],
                        ['ph-chart-line-up','Reports & Monitoring','Review operational entries and service performance through reports.'],
                    ];
                @endphp
                @foreach($obhsFeatures as $feature)
                    <div class="col-md-6 col-lg-3">
                        <div class="obhs-feature-card">
                            <div class="obhs-feature-icon"><i class="ph {{ $feature[0] }}"></i></div>
                            <h3>{{ $feature[1] }}</h3>
                            <p>{{ $feature[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="obhs-app-section bg-soft">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="section-kicker">Application modules</span>
                    <h2 class="section-heading" style="margin-left:0">A practical workflow for every stakeholder</h2>
                    <p class="section-desc" style="margin-left:0">Designed to support housekeeping teams, supervisors, contractors and administrators through a structured digital process.</p>
                    <div class="obhs-app-module"><span class="number">01</span><div><h3>Field Staff</h3><p>Mark attendance and submit assigned cleaning and service activity records.</p></div></div>
                    <div class="obhs-app-module"><span class="number">02</span><div><h3>Supervisors</h3><p>Monitor coach activities, verify reports and review service observations.</p></div></div>
                    <div class="obhs-app-module"><span class="number">03</span><div><h3>Contractors</h3><p>Access operational records and track workforce and service delivery.</p></div></div>
                    <div class="obhs-app-module"><span class="number">04</span><div><h3>Administrators</h3><p>Review consolidated information, reports and performance indicators.</p></div></div>
                </div>
                <div class="col-lg-7">
                    <div class="obhs-app-highlight">
                        <span class="text-uppercase fw-bold small" style="letter-spacing:1.5px">Why enhanced OBHS?</span>
                        <h2 class="mt-3 mb-3">More control. Better coordination. Clearer records.</h2>
                        <p>Move routine housekeeping records into a structured digital workflow and make operational information easier to access.</p>
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="obhs-app-check"><i class="ph-fill ph-check-circle"></i><span>Centralised service records</span></div>
                                <div class="obhs-app-check"><i class="ph-fill ph-check-circle"></i><span>Digital attendance tracking</span></div>
                                <div class="obhs-app-check"><i class="ph-fill ph-check-circle"></i><span>Coach-wise activity visibility</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="obhs-app-check"><i class="ph-fill ph-check-circle"></i><span>Feedback management</span></div>
                                <div class="obhs-app-check"><i class="ph-fill ph-check-circle"></i><span>Inspection and penalty records</span></div>
                                <div class="obhs-app-check"><i class="ph-fill ph-check-circle"></i><span>Operational reporting</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="obhs-app-section">
        <div class="container">
            <div class="obhs-app-cta">
                <span class="section-kicker">Connect with Softmech</span>
                <h2>Take your OBHS operations towards digital management</h2>
                <p>Talk to our team to understand how the OBHS application can support your railway housekeeping operations and reporting requirements.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">Contact Our Team <i class="ph ph-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
