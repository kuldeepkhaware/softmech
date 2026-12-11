@extends('layouts.app')

@section('content')

<style>
    .support247-page { color: #26364b; overflow: hidden; }
    .support247-page .support247-hero {
        position: relative; overflow: hidden; color: #fff;
        background: linear-gradient(120deg, #102b55 0%, #145b91 58%, #087f91 100%);
        border-radius: 0 0 34px 34px;
    }
    .support247-page .support247-hero:before,
    .support247-page .support247-hero:after {
        content: ""; position: absolute; border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%; pointer-events: none;
    }
    .support247-page .support247-hero:before { width: 420px; height: 420px; right: -110px; top: -210px; }
    .support247-page .support247-hero:after { width: 300px; height: 300px; right: 20px; bottom: -210px; }
    .support247-page .support247-eyebrow {
        display: inline-flex; align-items: center; gap: 9px; padding: 8px 14px;
        border: 1px solid rgba(255,255,255,.25); border-radius: 50px;
        background: rgba(255,255,255,.09); font-size: 13px;
    }
    .support247-page .support247-hero h1 { color: #fff; font-weight: 800; line-height: 1.12; }
    .support247-page .support247-hero p { color: rgba(255,255,255,.82); max-width: 650px; line-height: 1.8; }
    .support247-page .support247-visual {
        min-height: 300px; border: 1px solid rgba(255,255,255,.2); border-radius: 26px;
        padding: 24px; background: rgba(255,255,255,.10); backdrop-filter: blur(8px);
        box-shadow: 0 24px 60px rgba(4,20,45,.18);
    }
    .support247-page .support247-status {
        display: flex; align-items: center; gap: 12px; padding: 15px;
        margin-bottom: 12px; border-radius: 15px; color: #fff;
        background: rgba(255,255,255,.10); border: 1px solid rgba(255,255,255,.13);
    }
    .support247-page .support247-status i { color: #83e5dc; font-size: 23px; }
    .support247-page .support247-pulse {
        width: 9px; height: 9px; border-radius: 50%; background: #83e5dc;
        box-shadow: 0 0 0 5px rgba(131,229,220,.13);
    }
    .support247-page .support247-kicker { color: #087f91; font-size: 13px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; }
    .support247-page .support247-title { color: #142d50; font-weight: 800; line-height: 1.2; }
    .support247-page .support247-card {
        height: 100%; padding: 26px; background: #fff; border: 1px solid #e8eef5;
        border-radius: 20px; box-shadow: 0 10px 35px rgba(19,54,91,.055);
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .support247-page .support247-card:hover { transform: translateY(-5px); box-shadow: 0 18px 40px rgba(19,54,91,.10); }
    .support247-page .support247-icon {
        width: 54px; height: 54px; display: inline-flex; align-items: center; justify-content: center;
        border-radius: 16px; color: #087f91; background: #e9f8f8; font-size: 25px; margin-bottom: 18px;
    }
    .support247-page .support247-card h3 { color: #17365d; font-size: 19px; font-weight: 750; margin-bottom: 10px; }
    .support247-page .support247-card p { color: #66758a; line-height: 1.75; margin: 0; }
    .support247-page .support247-soft { background: #f4f8fc; }
    .support247-page .support247-step {
        height: 100%; padding: 25px 22px; background: #fff;
        border: 1px solid #e5edf5; border-radius: 18px;
    }
    .support247-page .support247-step-no {
        display: inline-flex; width: 38px; height: 38px; align-items: center; justify-content: center;
        border-radius: 12px; color: #fff; font-weight: 800;
        background: linear-gradient(135deg,#155a91,#08a0a0); margin-bottom: 17px;
    }
    .support247-page .support247-benefits {
        border-radius: 26px; padding: 38px; color: #fff;
        background: linear-gradient(120deg,#102b55,#126b91 68%,#078c91);
    }
    .support247-page .support247-benefits h2 { color: #fff; font-weight: 800; }
    .support247-page .support247-benefit { display: flex; gap: 12px; align-items: flex-start; color: rgba(255,255,255,.9); line-height: 1.65; }
    .support247-page .support247-benefit i { color: #83e5dc; font-size: 20px; margin-top: 2px; }
    .support247-page .support247-cta {
        border: 1px solid #e2edf5; border-radius: 24px; padding: 34px;
        background: linear-gradient(110deg,#f1f8fc,#f4fbfb);
    }
    .support247-page .support247-btn {
        display: inline-flex; align-items: center; gap: 9px; padding: 13px 23px;
        border-radius: 50px; color: #fff; text-decoration: none; font-weight: 700;
        background: linear-gradient(100deg,#155a91,#078e96); transition: .25s ease;
    }
    .support247-page .support247-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 10px 22px rgba(8,126,145,.22); }
    @media (max-width: 767px) {
        .support247-page .support247-hero { border-radius: 0 0 22px 22px; }
        .support247-page .support247-benefits, .support247-page .support247-cta { padding: 25px; }
        .support247-page .support247-visual { min-height: auto; }
    }
</style>

<div class="support247-page">

    <!-- Hero Section -->
    <section class="support247-hero py-5 py-lg-5">
        <div class="container py-lg-4">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7 position-relative" style="z-index:1;">
                    <span class="support247-eyebrow mb-4">
                        <i class="ph ph-headset"></i>
                        Always-On Technical Support
                    </span>
                    <h1 class="display-4 mb-4">24/7 Technical<br>Assistance</h1>
                    <p class="mb-4">
                        Get dependable technical assistance whenever your business applications need attention.
                        Softmech provides a structured support approach to help teams report issues,
                        troubleshoot problems and keep essential operations moving.
                    </p>
                    <a href="{{ url('/contact') }}" class="support247-btn">
                        Connect with Our Support Team <i class="ph ph-arrow-up-right"></i>
                    </a>
                </div>
                <div class="col-lg-5 position-relative" style="z-index:1;">
                    <div class="support247-visual">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <div class="small text-white-50">SUPPORT DESK</div>
                                <h4 class="text-white fw-bold mb-0">Assistance Centre</h4>
                            </div>
                            <i class="ph ph-headset" style="font-size:38px;color:#83e5dc;"></i>
                        </div>
                        <div class="support247-status">
                            <span class="support247-pulse"></span>
                            <div><strong class="d-block">Support Requests</strong><small class="text-white-50">Report and track technical issues</small></div>
                        </div>
                        <div class="support247-status">
                            <i class="ph ph-chat-circle-dots"></i>
                            <div><strong class="d-block">Technical Guidance</strong><small class="text-white-50">Get help with application concerns</small></div>
                        </div>
                        <div class="support247-status">
                            <i class="ph ph-wrench"></i>
                            <div><strong class="d-block">Troubleshooting</strong><small class="text-white-50">Diagnosis and issue resolution</small></div>
                        </div>
                        <div class="d-flex align-items-center gap-2 mt-3 small text-white-50">
                            <i class="ph-fill ph-clock" style="color:#83e5dc;font-size:18px;"></i>
                            Availability and response targets as per agreed support terms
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
                    <span class="support247-kicker">Support when it matters</span>
                    <h2 class="support247-title display-6 mt-3 mb-3">Technical help for uninterrupted business operations</h2>
                </div>
                <div class="col-lg-7">
                    <p class="text-secondary mb-0" style="line-height:1.9;">
                        Application issues can affect users, workflows and service delivery.
                        A dedicated technical assistance process helps your team raise concerns,
                        share relevant details and get guided support. Support coverage, escalation
                        procedures and response commitments are defined according to the service agreement.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Assistance Areas -->
    <section class="support247-soft py-5 py-lg-5">
        <div class="container py-lg-3">
            <div class="text-center mx-auto mb-5" style="max-width:720px;">
                <span class="support247-kicker">How We Assist</span>
                <h2 class="support247-title display-6 mt-2 mb-3">Technical assistance across key support needs</h2>
                <p class="text-secondary mb-0">A practical support process for application users, administrators and operational teams.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="support247-card">
                        <span class="support247-icon"><i class="ph ph-lifebuoy"></i></span>
                        <h3>Application Support</h3>
                        <p>Guidance for application usage, access concerns, workflow questions and common operational issues.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="support247-card">
                        <span class="support247-icon"><i class="ph ph-bug"></i></span>
                        <h3>Error Diagnosis</h3>
                        <p>Initial investigation of reported errors, unexpected behaviour and application-related problems.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="support247-card">
                        <span class="support247-icon"><i class="ph ph-desktop-tower"></i></span>
                        <h3>Remote Troubleshooting</h3>
                        <p>Remote assistance, where authorised, to help examine issues and guide users through resolution steps.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="support247-card">
                        <span class="support247-icon"><i class="ph ph-user-gear"></i></span>
                        <h3>User & Access Assistance</h3>
                        <p>Help with user access, account-related queries, role configuration guidance and login issues.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="support247-card">
                        <span class="support247-icon"><i class="ph ph-database"></i></span>
                        <h3>Data & Sync Support</h3>
                        <p>Assistance with data-entry concerns, synchronisation issues and application data workflows.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="support247-card">
                        <span class="support247-icon"><i class="ph ph-arrow-up-right"></i></span>
                        <h3>Issue Escalation</h3>
                        <p>Escalation of complex or priority issues to the appropriate technical team under agreed procedures.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process -->
    <section class="py-5 py-lg-5">
        <div class="container py-lg-3">
            <div class="text-center mx-auto mb-5" style="max-width:700px;">
                <span class="support247-kicker">Support Workflow</span>
                <h2 class="support247-title display-6 mt-2 mb-3">From issue reporting to resolution</h2>
                <p class="text-secondary mb-0">A clear process helps every support request reach the right team with the right information.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="support247-step">
                        <span class="support247-step-no">01</span>
                        <h3 class="h5 fw-bold text-dark">Raise a Request</h3>
                        <p class="text-secondary mb-0">Share the issue, affected application, relevant details and its operational impact.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="support247-step">
                        <span class="support247-step-no">02</span>
                        <h3 class="h5 fw-bold text-dark">Review & Prioritise</h3>
                        <p class="text-secondary mb-0">The support team reviews the request and determines the appropriate priority.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="support247-step">
                        <span class="support247-step-no">03</span>
                        <h3 class="h5 fw-bold text-dark">Troubleshoot</h3>
                        <p class="text-secondary mb-0">Investigate the cause and provide guidance, corrective action or escalation.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="support247-step">
                        <span class="support247-step-no">04</span>
                        <h3 class="h5 fw-bold text-dark">Confirm & Close</h3>
                        <p class="text-secondary mb-0">Confirm the outcome with the requester and record the resolution details.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="support247-soft py-5 py-lg-5">
        <div class="container py-lg-3">
            <div class="support247-benefits">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-5">
                        <span class="text-uppercase small fw-bold" style="letter-spacing:1.2px;color:#83e5dc;">Why technical assistance</span>
                        <h2 class="display-6 mt-3 mb-3">Give your team confidence to keep working</h2>
                        <p class="mb-0" style="color:rgba(255,255,255,.8);line-height:1.8;">
                            Accessible support and a defined escalation path help teams respond
                            to technical challenges with greater clarity.
                        </p>
                    </div>
                    <div class="col-lg-7">
                        <div class="row g-4">
                            <div class="col-sm-6"><div class="support247-benefit"><i class="ph-fill ph-check-circle"></i><span>Clear channel for raising issues</span></div></div>
                            <div class="col-sm-6"><div class="support247-benefit"><i class="ph-fill ph-check-circle"></i><span>Guided technical troubleshooting</span></div></div>
                            <div class="col-sm-6"><div class="support247-benefit"><i class="ph-fill ph-check-circle"></i><span>Structured issue prioritisation</span></div></div>
                            <div class="col-sm-6"><div class="support247-benefit"><i class="ph-fill ph-check-circle"></i><span>Escalation for complex concerns</span></div></div>
                            <div class="col-sm-6"><div class="support247-benefit"><i class="ph-fill ph-check-circle"></i><span>Better visibility of support requests</span></div></div>
                            <div class="col-sm-6"><div class="support247-benefit"><i class="ph-fill ph-check-circle"></i><span>Support aligned with agreed coverage</span></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-5 py-lg-5">
        <div class="container">
            <div class="support247-cta">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-8">
                        <span class="support247-kicker">We're here to help</span>
                        <h2 class="support247-title h2 mt-2 mb-2">Need dependable technical assistance for your organisation?</h2>
                        <p class="text-secondary mb-0">Connect with Softmech to discuss support coverage, escalation needs and service expectations.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ url('/contact') }}" class="support247-btn">Contact Softmech <i class="ph ph-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection
