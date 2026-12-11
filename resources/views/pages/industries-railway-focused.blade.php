@extends('layouts.app')

@section('content')
<style>
    .railway-industries { --railway-navy:#092b55; --railway-blue:#145da0; --railway-cyan:#18a6b7; --railway-ink:#17324f; --railway-muted:#64748b; color:var(--railway-ink); overflow:hidden; }
    .railway-industries .ri-hero { position:relative; padding:105px 0 95px; color:#fff; background:linear-gradient(115deg,rgba(5,29,61,.97),rgba(12,75,130,.91) 58%,rgba(13,139,157,.83)),url('{{ asset("assets/images/railway/railway-hero.jpg") }}') center/cover no-repeat; }
    .railway-industries .ri-hero:after { content:""; position:absolute; inset:auto -8% -115px 42%; height:210px; border:1px solid rgba(255,255,255,.16); border-radius:50%; transform:rotate(-8deg); }
    .railway-industries .ri-hero-content { position:relative; z-index:1; max-width:850px; }
    .railway-industries .ri-eyebrow { display:inline-flex; align-items:center; gap:9px; padding:8px 14px; border:1px solid rgba(255,255,255,.3); border-radius:50px; background:rgba(255,255,255,.09); font-size:13px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; }
    .railway-industries .ri-hero h1 { color:#fff; font-size:clamp(38px,5vw,66px); line-height:1.08; font-weight:800; margin:22px 0 18px; }
    .railway-industries .ri-hero p { max-width:720px; color:rgba(255,255,255,.83); font-size:18px; line-height:1.8; }
    .railway-industries .ri-btn { display:inline-flex; align-items:center; gap:10px; padding:14px 23px; border-radius:9px; background:#fff; color:var(--railway-navy); font-weight:700; text-decoration:none; transition:.25s ease; }
    .railway-industries .ri-btn:hover { transform:translateY(-3px); background:#dff8fa; color:var(--railway-navy); }
    .railway-industries .ri-btn-outline { background:transparent; color:#fff; border:1px solid rgba(255,255,255,.55); margin-left:10px; }
    .railway-industries .ri-btn-outline:hover { background:#fff; color:var(--railway-navy); }
    .railway-industries .ri-section { padding:82px 0; }
    .railway-industries .ri-soft { background:#f3f7fb; }
    .railway-industries .ri-kicker { color:var(--railway-cyan); font-size:13px; letter-spacing:.13em; font-weight:800; text-transform:uppercase; }
    .railway-industries .ri-heading { color:var(--railway-navy); font-size:clamp(29px,3vw,43px); line-height:1.18; font-weight:800; margin:12px 0 15px; }
    .railway-industries .ri-lead { max-width:790px; color:var(--railway-muted); font-size:16px; line-height:1.8; }
    .railway-industries .ri-feature { height:100%; padding:30px; background:#fff; border:1px solid #e5edf5; border-radius:18px; box-shadow:0 12px 35px rgba(10,48,86,.06); transition:.25s ease; }
    .railway-industries .ri-feature:hover { transform:translateY(-6px); box-shadow:0 18px 42px rgba(10,48,86,.12); }
    .railway-industries .ri-icon { width:58px; height:58px; display:grid; place-items:center; border-radius:15px; color:#087d9b; background:linear-gradient(135deg,#e5f8fb,#e8f0ff); font-size:28px; margin-bottom:20px; }
    .railway-industries .ri-feature h3 { color:var(--railway-navy); font-size:21px; font-weight:800; margin-bottom:11px; }
    .railway-industries .ri-feature p { color:var(--railway-muted); line-height:1.75; margin:0; }
    .railway-industries .ri-rail-card { height:100%; overflow:hidden; border-radius:18px; background:#fff; border:1px solid #e1eaf3; box-shadow:0 12px 35px rgba(10,48,86,.07); }
    .railway-industries .ri-rail-card-top { padding:27px 28px 22px; color:#fff; background:linear-gradient(120deg,#0a315f,#126e9c); }
    .railway-industries .ri-rail-card-top .ri-code { display:inline-block; margin-bottom:13px; padding:5px 10px; border-radius:30px; color:#dffaff; background:rgba(255,255,255,.14); font-size:12px; font-weight:800; letter-spacing:.08em; }
    .railway-industries .ri-rail-card-top h3 { color:#fff; font-size:25px; font-weight:800; margin:0 0 8px; }
    .railway-industries .ri-rail-card-top p { color:rgba(255,255,255,.8); margin:0; line-height:1.6; }
    .railway-industries .ri-rail-card-body { padding:25px 28px 28px; }
    .railway-industries .ri-check-list { list-style:none; padding:0; margin:0 0 22px; }
    .railway-industries .ri-check-list li { display:flex; gap:10px; padding:8px 0; color:#52657a; line-height:1.55; }
    .railway-industries .ri-check-list i { color:#0b9a9b; font-size:19px; flex:0 0 auto; margin-top:1px; }
    .railway-industries .ri-text-link { color:#087d9b; font-weight:800; text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
    .railway-industries .ri-text-link:hover { color:var(--railway-navy); }
    .railway-industries .ri-capability { display:flex; gap:17px; align-items:flex-start; padding:20px 0; border-bottom:1px solid #e5edf4; }
    .railway-industries .ri-capability:last-child { border-bottom:0; }
    .railway-industries .ri-capability .ri-icon { flex:0 0 52px; width:52px; height:52px; margin:0; font-size:24px; }
    .railway-industries .ri-capability h3 { margin:0 0 5px; color:var(--railway-navy); font-size:18px; font-weight:800; }
    .railway-industries .ri-capability p { margin:0; color:var(--railway-muted); line-height:1.65; }
    .railway-industries .ri-process { position:relative; padding:27px 22px; height:100%; border-radius:15px; background:#fff; border:1px solid #e4edf5; }
    .railway-industries .ri-step { width:38px; height:38px; display:grid; place-items:center; border-radius:50%; color:#fff; background:linear-gradient(135deg,#145da0,#18a6b7); font-weight:800; margin-bottom:17px; }
    .railway-industries .ri-process h3 { font-size:18px; color:var(--railway-navy); font-weight:800; }
    .railway-industries .ri-process p { color:var(--railway-muted); line-height:1.65; margin:0; }
    .railway-industries .ri-cta { padding:58px 35px; border-radius:22px; color:#fff; background:linear-gradient(115deg,#082b55,#116e9b 72%,#13a0a6); }
    .railway-industries .ri-cta h2 { color:#fff; font-size:clamp(27px,3vw,40px); font-weight:800; }
    .railway-industries .ri-cta p { color:rgba(255,255,255,.82); max-width:700px; line-height:1.75; }
    @media(max-width:767px){ .railway-industries .ri-hero{padding:76px 0 70px}.railway-industries .ri-section{padding:58px 0}.railway-industries .ri-btn-outline{margin:12px 0 0}.railway-industries .ri-cta{padding:38px 23px} }
</style>

<div class="railway-industries">
    <section class="ri-hero">
        <div class="container">
            <div class="ri-hero-content">
                <span class="ri-eyebrow"><i class="ph ph-train"></i> Railway Technology Solutions</span>
                <h1>Technology That Keeps Railway Operations Moving</h1>
                <p>Softmech develops digital solutions for Indian Railway service operations — helping teams manage housekeeping, coach cleaning, station cleanliness, workforce attendance and operational reporting through connected applications.</p>
                <div class="mt-4">
                    <a href="{{ url('/contact') }}" class="ri-btn">Discuss Your Railway Project <i class="ph ph-arrow-up-right"></i></a>
                    <a href="#railway-solutions" class="ri-btn ri-btn-outline">Explore Solutions <i class="ph ph-arrow-down"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="ri-section">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-7">
                    <span class="ri-kicker">Our primary industry</span>
                    <h2 class="ri-heading">Focused on Indian Railway Operations</h2>
                    <p class="ri-lead">Railway housekeeping and cleaning operations involve multiple teams, locations and daily activities. Softmech's railway-focused applications bring operational information into a structured digital workflow — from field-level activity capture to supervision and reporting.</p>
                </div>
                <div class="col-lg-5">
                    <div class="ri-feature">
                        <div class="ri-icon"><i class="ph ph-train-regional"></i></div>
                        <h3>Designed around field operations</h3>
                        <p>Support for contractors, supervisors and operational teams with attendance, activity tracking, feedback and reports in one connected process.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ri-section ri-soft" id="railway-solutions">
        <div class="container">
            <div class="text-center mb-5">
                <span class="ri-kicker">Railway solutions</span>
                <h2 class="ri-heading">Our Core Railway Applications</h2>
                <p class="ri-lead mx-auto">Three key solution areas supporting coach housekeeping, mechanized coach cleaning and station area cleaning operations.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <article class="ri-rail-card">
                        <div class="ri-rail-card-top">
                            <span class="ri-code">01 · OBHS</span>
                            <h3>On Board Housekeeping Service</h3>
                            <p>Digital monitoring of onboard coach housekeeping activities and service delivery.</p>
                        </div>
                        <div class="ri-rail-card-body">
                            <ul class="ri-check-list">
                                <li><i class="ph-fill ph-check-circle"></i> Coach cleaning activity reporting</li>
                                <li><i class="ph-fill ph-check-circle"></i> Staff attendance with biometric, face detection and geo-tagging</li>
                                <li><i class="ph-fill ph-check-circle"></i> Linen distribution and service records</li>
                                <li><i class="ph-fill ph-check-circle"></i> Passenger and TTE feedback capture</li>
                                <li><i class="ph-fill ph-check-circle"></i> Penalty and operational reporting workflow</li>
                            </ul>
                            <a class="ri-text-link" href="{{ url('/obhs') }}">Explore OBHS <i class="ph ph-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
                <div class="col-lg-4">
                    <article class="ri-rail-card">
                        <div class="ri-rail-card-top">
                            <span class="ri-code">02 · MCC</span>
                            <h3>Mechanized Coach Cleaning</h3>
                            <p>Structured digital supervision for mechanized coach cleaning activities.</p>
                        </div>
                        <div class="ri-rail-card-body">
                            <ul class="ri-check-list">
                                <li><i class="ph-fill ph-check-circle"></i> Cleaning task and activity records</li>
                                <li><i class="ph-fill ph-check-circle"></i> Workforce attendance and coordination</li>
                                <li><i class="ph-fill ph-check-circle"></i> Location-wise operational monitoring</li>
                                <li><i class="ph-fill ph-check-circle"></i> Progress updates for supervisors</li>
                                <li><i class="ph-fill ph-check-circle"></i> Reports for service review</li>
                            </ul>
                            <a class="ri-text-link" href="{{ url('/mcc') }}">Explore MCC <i class="ph ph-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
                <div class="col-lg-4">
                    <article class="ri-rail-card">
                        <div class="ri-rail-card-top">
                            <span class="ri-code">03 · SAC</span>
                            <h3>Station Area Cleaning</h3>
                            <p>Monitoring and reporting support for station and platform cleaning operations.</p>
                        </div>
                        <div class="ri-rail-card-body">
                            <ul class="ri-check-list">
                                <li><i class="ph-fill ph-check-circle"></i> Station and area-wise cleaning records</li>
                                <li><i class="ph-fill ph-check-circle"></i> Staff attendance and task monitoring</li>
                                <li><i class="ph-fill ph-check-circle"></i> Geo-tagged activity updates</li>
                                <li><i class="ph-fill ph-check-circle"></i> Inspection and feedback records</li>
                                <li><i class="ph-fill ph-check-circle"></i> Operational summaries and reports</li>
                            </ul>
                            <a class="ri-text-link" href="{{ url('/sac') }}">Explore SAC <i class="ph ph-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="ri-section">
        <div class="container">
            <div class="row gy-5 align-items-center">
                <div class="col-lg-5">
                    <span class="ri-kicker">Connected capabilities</span>
                    <h2 class="ri-heading">One Digital Workflow for Field Teams and Supervisors</h2>
                    <p class="ri-lead">Along with OBHS, MCC and SAC, supporting capabilities help capture field information, coordinate teams and make operational data easier to review.</p>
                </div>
                <div class="col-lg-7">
                    <div class="ri-capability">
                        <div class="ri-icon"><i class="ph ph-fingerprint"></i></div>
                        <div><h3>Face & Biometric Attendance</h3><p>Record workforce attendance through supported biometric and face detection workflows.</p></div>
                    </div>
                    <div class="ri-capability">
                        <div class="ri-icon"><i class="ph ph-map-pin-area"></i></div>
                        <div><h3>Geo-tagging & Field Tracking</h3><p>Associate field activity records with location information for better operational visibility.</p></div>
                    </div>
                    <div class="ri-capability">
                        <div class="ri-icon"><i class="ph ph-bed"></i></div>
                        <div><h3>Linen & Service Management</h3><p>Maintain digital records for linen distribution and related onboard service activities.</p></div>
                    </div>
                    <div class="ri-capability">
                        <div class="ri-icon"><i class="ph ph-chat-circle-text"></i></div>
                        <div><h3>Passenger & TTE Feedback</h3><p>Capture feedback digitally to support service review and follow-up.</p></div>
                    </div>
                    <div class="ri-capability">
                        <div class="ri-icon"><i class="ph ph-chart-line-up"></i></div>
                        <div><h3>Reports & Dashboards</h3><p>Bring operational entries into organised reports for monitoring and management review.</p></div>
                    </div>
                    <div class="ri-capability">
                        <div class="ri-icon"><i class="ph ph-users-three"></i></div>
                        <div><h3>Contractor & Workforce Coordination</h3><p>Support coordination between contractors, supervisors and field staff through role-based workflows.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ri-section ri-soft">
        <div class="container">
            <div class="text-center mb-5">
                <span class="ri-kicker">How it works</span>
                <h2 class="ri-heading">From Field Activity to Operational Insight</h2>
                <p class="ri-lead mx-auto">A connected workflow helps teams record work, review progress and act on operational information.</p>
            </div>
            <div class="row g-3">
                <div class="col-md-6 col-lg-3"><div class="ri-process"><div class="ri-step">1</div><h3>Capture</h3><p>Field teams record attendance, cleaning activities, service entries and feedback.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="ri-process"><div class="ri-step">2</div><h3>Track</h3><p>Supervisors review location-wise and activity-wise updates through the application.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="ri-process"><div class="ri-step">3</div><h3>Review</h3><p>Operational records and reports help identify pending work and service issues.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="ri-process"><div class="ri-step">4</div><h3>Improve</h3><p>Teams use recorded information to coordinate follow-up and improve workflows.</p></div></div>
            </div>
        </div>
    </section>

    <section class="ri-section">
        <div class="container">
            <div class="ri-cta">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-8">
                        <span class="ri-kicker" style="color:#9df2f1">Let's work together</span>
                        <h2 class="mt-2 mb-3">Looking for a Digital Solution for Railway Operations?</h2>
                        <p class="mb-0">Talk to Softmech about OBHS, MCC, SAC or a railway workflow that needs better field-level tracking, coordination and reporting.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ url('/contact') }}" class="ri-btn">Contact Softmech <i class="ph ph-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
