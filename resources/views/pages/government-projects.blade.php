@extends('layouts.app')

@section('content')
<style>
    .gov-projects{--gp-navy:#08294e;--gp-blue:#105b91;--gp-teal:#079da7;--gp-gold:#eeb844;--gp-text:#18334e;--gp-muted:#64788b;color:var(--gp-text);overflow:hidden}
    .gov-projects *{box-sizing:border-box}
    .gov-projects .gp-hero{position:relative;isolation:isolate;padding:105px 0 100px;color:#fff;background:linear-gradient(105deg,rgba(4,24,49,.96),rgba(8,57,99,.88) 58%,rgba(7,89,111,.6)),url('{{ asset("assets/images/railway/government-projects-banner.jpg") }}') center/cover no-repeat}
    .gov-projects .gp-hero:after{content:"";position:absolute;z-index:-1;left:0;right:0;bottom:0;height:7px;background:linear-gradient(90deg,var(--gp-gold) 0 25%,#fff 25% 50%,#159b72 50% 75%,var(--gp-teal) 75%)}
    .gov-projects .gp-eyebrow{display:inline-flex;align-items:center;gap:9px;color:#ffdc88;font-size:12px;font-weight:850;letter-spacing:.15em;text-transform:uppercase}
    .gov-projects .gp-eyebrow:before{content:"";width:28px;height:2px;background:var(--gp-gold)}
    .gov-projects .gp-hero h1{color:#fff;font-size:clamp(38px,5vw,64px);font-weight:850;line-height:1.08;letter-spacing:-.03em;margin:20px 0}
    .gov-projects .gp-hero h1 span{color:#72e0dc}
    .gov-projects .gp-hero p{max-width:760px;color:rgba(255,255,255,.83);font-size:17px;line-height:1.85}
    .gov-projects .gp-btn{display:inline-flex;align-items:center;gap:10px;padding:14px 22px;background:var(--gp-gold);color:#142f4a;border-radius:5px;text-decoration:none;font-weight:800;transition:.25s}
    .gov-projects .gp-btn:hover{background:#fff;color:#142f4a;transform:translateY(-3px)}
    .gov-projects .gp-btn-ghost{background:transparent;border:1px solid rgba(255,255,255,.55);color:#fff;margin-left:10px}
    .gov-projects .gp-btn-ghost:hover{background:#fff;color:var(--gp-navy)}
    .gov-projects .gp-section{padding:82px 0}
    .gov-projects .gp-soft{background:#f2f6fa}
    .gov-projects .gp-kicker{color:var(--gp-teal);font-size:12px;font-weight:850;letter-spacing:.15em;text-transform:uppercase}
    .gov-projects .gp-title{color:var(--gp-navy);font-size:clamp(29px,3.3vw,44px);line-height:1.15;font-weight:850;letter-spacing:-.025em;margin:12px 0 15px}
    .gov-projects .gp-lead{max-width:790px;color:var(--gp-muted);font-size:16px;line-height:1.85}
    .gov-projects .gp-intro{padding:32px;background:#fff;border:1px solid #e0e9f0;border-left:5px solid var(--gp-gold);box-shadow:0 15px 40px rgba(8,41,78,.06)}
    .gov-projects .gp-intro h3{font-size:23px;font-weight:850;color:var(--gp-navy);margin:0 0 10px}
    .gov-projects .gp-intro p{color:var(--gp-muted);line-height:1.8;margin:0}
    .gov-projects .gp-card{height:100%;background:#fff;border:1px solid #dfe8f0;box-shadow:0 12px 34px rgba(8,41,78,.06);transition:.25s;overflow:hidden}
    .gov-projects .gp-card:hover{transform:translateY(-6px);box-shadow:0 20px 42px rgba(8,41,78,.12)}
    .gov-projects .gp-card-head{padding:25px 27px;color:#fff;background:linear-gradient(125deg,#08294e,#126b91)}
    .gov-projects .gp-tag{display:inline-block;padding:5px 9px;background:rgba(255,255,255,.14);color:#ffdf91;font-size:11px;font-weight:850;letter-spacing:.1em}
    .gov-projects .gp-card-head h3{color:#fff;font-size:23px;font-weight:850;margin:16px 0 7px}
    .gov-projects .gp-card-head p{color:#d7e7f2;font-size:14px;line-height:1.65;margin:0}
    .gov-projects .gp-card-body{padding:25px 27px}
    .gov-projects .gp-card-body ul{list-style:none;margin:0 0 20px;padding:0}
    .gov-projects .gp-card-body li{display:flex;gap:10px;padding:8px 0;color:#586d80;font-size:14px;line-height:1.55;border-bottom:1px dashed #e4ecf2}
    .gov-projects .gp-card-body li:last-child{border:0}
    .gov-projects .gp-card-body li i{color:var(--gp-teal);font-size:18px;flex:0 0 auto}
    .gov-projects .gp-link{display:inline-flex;align-items:center;gap:8px;color:#087d99;text-decoration:none;font-weight:850}
    .gov-projects .gp-link:hover{color:var(--gp-navy)}
    .gov-projects .gp-cap{height:100%;padding:25px;background:#fff;border:1px solid #e0e9f0}
    .gov-projects .gp-cap-icon{width:52px;height:52px;display:grid;place-items:center;background:#e6f5f7;color:#087f91;font-size:25px;margin-bottom:17px}
    .gov-projects .gp-cap h3{color:var(--gp-navy);font-size:18px;font-weight:850;margin-bottom:8px}
    .gov-projects .gp-cap p{color:var(--gp-muted);font-size:14px;line-height:1.75;margin:0}
    .gov-projects .gp-step{height:100%;padding:24px;background:#fff;border-bottom:3px solid var(--gp-teal);box-shadow:0 8px 25px rgba(8,41,78,.05)}
    .gov-projects .gp-step span{color:#078f9d;font-size:12px;font-weight:900;letter-spacing:.12em}
    .gov-projects .gp-step h3{color:var(--gp-navy);font-size:18px;font-weight:850;margin:12px 0 7px}
    .gov-projects .gp-step p{color:var(--gp-muted);font-size:14px;line-height:1.7;margin:0}
    .gov-projects .gp-cta{padding:52px 42px;color:#fff;background:linear-gradient(110deg,#072747,#0c5785 68%,#078e99)}
    .gov-projects .gp-cta h2{color:#fff;font-size:clamp(28px,3.2vw,40px);font-weight:850}
    .gov-projects .gp-cta p{max-width:700px;color:#d8e7f0;line-height:1.8}
    @media(max-width:767px){.gov-projects .gp-hero{padding:75px 0 82px;background-position:62% center}.gov-projects .gp-section{padding:58px 0}.gov-projects .gp-btn-ghost{margin:12px 0 0}.gov-projects .gp-cta{padding:34px 23px}}
</style>

<div class="gov-projects">
    <section class="gp-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <span class="gp-eyebrow">Government & Public Sector Solutions</span>
                    <h1>Digital Solutions for <span>Government Projects</span></h1>
                    <p>Softmech builds and supports operational software for public-sector service environments, with a strong focus on Indian Railway housekeeping, coach cleaning and station cleaning operations.</p>
                    <div class="mt-4">
                        <a href="{{ url('/contact') }}" class="gp-btn">Discuss a Project <i class="ph ph-arrow-up-right"></i></a>
                        <a href="#government-solutions" class="gp-btn gp-btn-ghost">Explore Solutions <i class="ph ph-arrow-down"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="gp-section">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-7">
                    <span class="gp-kicker">Our public-sector focus</span>
                    <h2 class="gp-title">Technology for Essential Service Operations</h2>
                    <p class="gp-lead">Government and public-service projects need dependable workflows, clear activity records and practical tools for teams working across multiple locations. Softmech focuses on digital systems that help organise field operations, workforce information, service feedback and reporting.</p>
                </div>
                <div class="col-lg-5">
                    <div class="gp-intro">
                        <h3>Indian Railways is our primary focus</h3>
                        <p>Our railway solution portfolio includes OBHS, MCC and SAC applications, supported by capabilities such as attendance monitoring, geo-tagging, feedback capture and operational dashboards.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="gp-section gp-soft" id="government-solutions">
        <div class="container">
            <div class="text-center mb-5">
                <span class="gp-kicker">Railway project portfolio</span>
                <h2 class="gp-title">Railway Operations Solutions</h2>
                <p class="gp-lead mx-auto">Digital applications supporting onboard housekeeping, mechanized coach cleaning and station area cleaning workflows.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <article class="gp-card">
                        <div class="gp-card-head"><span class="gp-tag">PROJECT AREA 01 · OBHS</span><h3>On Board Housekeeping Service</h3><p>Digital monitoring of onboard coach housekeeping and service activities.</p></div>
                        <div class="gp-card-body">
                            <ul>
                                <li><i class="ph-fill ph-check-circle"></i> Coach cleaning activity reporting</li>
                                <li><i class="ph-fill ph-check-circle"></i> Biometric and face detection attendance</li>
                                <li><i class="ph-fill ph-check-circle"></i> Geo-tagged staff activity records</li>
                                <li><i class="ph-fill ph-check-circle"></i> Linen distribution management</li>
                                <li><i class="ph-fill ph-check-circle"></i> Passenger and TTE feedback</li>
                                <li><i class="ph-fill ph-check-circle"></i> Penalty and service reporting workflow</li>
                            </ul>
                            <a href="{{ url('/obhs') }}" class="gp-link">View OBHS <i class="ph ph-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
                <div class="col-lg-4">
                    <article class="gp-card">
                        <div class="gp-card-head"><span class="gp-tag">PROJECT AREA 02 · MCC</span><h3>Mechanized Coach Cleaning</h3><p>Activity tracking and supervision for mechanized coach cleaning services.</p></div>
                        <div class="gp-card-body">
                            <ul>
                                <li><i class="ph-fill ph-check-circle"></i> Coach cleaning activity records</li>
                                <li><i class="ph-fill ph-check-circle"></i> Workforce attendance monitoring</li>
                                <li><i class="ph-fill ph-check-circle"></i> Location-wise work updates</li>
                                <li><i class="ph-fill ph-check-circle"></i> Supervisor activity review</li>
                                <li><i class="ph-fill ph-check-circle"></i> Cleaning progress reports</li>
                            </ul>
                            <a href="{{ url('/mcc') }}" class="gp-link">View MCC <i class="ph ph-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
                <div class="col-lg-4">
                    <article class="gp-card">
                        <div class="gp-card-head"><span class="gp-tag">PROJECT AREA 03 · SAC</span><h3>Station Area Cleaning</h3><p>Digital supervision and reporting for station premises and platform cleaning.</p></div>
                        <div class="gp-card-body">
                            <ul>
                                <li><i class="ph-fill ph-check-circle"></i> Station and area-wise cleaning records</li>
                                <li><i class="ph-fill ph-check-circle"></i> Staff attendance and task monitoring</li>
                                <li><i class="ph-fill ph-check-circle"></i> Geo-tagged field updates</li>
                                <li><i class="ph-fill ph-check-circle"></i> Inspection and feedback records</li>
                                <li><i class="ph-fill ph-check-circle"></i> Operational summaries and reports</li>
                            </ul>
                            <a href="{{ url('/sac') }}" class="gp-link">View SAC <i class="ph ph-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="gp-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="gp-kicker">Project capabilities</span>
                <h2 class="gp-title">Digital Tools for Project Monitoring</h2>
                <p class="gp-lead mx-auto">Supporting features that help project teams record work, coordinate staff and review service information.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="gp-cap"><div class="gp-cap-icon"><i class="ph ph-fingerprint"></i></div><h3>Attendance & Workforce Tracking</h3><p>Digital attendance workflows using supported biometric and face detection methods.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="gp-cap"><div class="gp-cap-icon"><i class="ph ph-map-pin-area"></i></div><h3>Geo-tagged Field Records</h3><p>Location-linked activity records to support field-level visibility and review.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="gp-cap"><div class="gp-cap-icon"><i class="ph ph-chat-circle-text"></i></div><h3>Feedback Management</h3><p>Digital capture of passenger, TTE and operational feedback for follow-up.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="gp-cap"><div class="gp-cap-icon"><i class="ph ph-clipboard-text"></i></div><h3>Activity & Inspection Logs</h3><p>Organised entries for work activities, inspections and service records.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="gp-cap"><div class="gp-cap-icon"><i class="ph ph-chart-line-up"></i></div><h3>MIS Reports & Dashboards</h3><p>Operational summaries and reports for supervisors and management review.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="gp-cap"><div class="gp-cap-icon"><i class="ph ph-users-three"></i></div><h3>Contractor Coordination</h3><p>Role-based workflows to support coordination among contractors, supervisors and field teams.</p></div></div>
            </div>
        </div>
    </section>

    <section class="gp-section gp-soft">
        <div class="container">
            <div class="text-center mb-5">
                <span class="gp-kicker">Our approach</span>
                <h2 class="gp-title">A Structured Project Delivery Workflow</h2>
                <p class="gp-lead mx-auto">A practical approach to understanding project needs and shaping the right digital workflow.</p>
            </div>
            <div class="row g-3">
                <div class="col-md-6 col-lg-3"><div class="gp-step"><span>STEP 01</span><h3>Understand Requirements</h3><p>Review project scope, users, operational activities and reporting needs.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="gp-step"><span>STEP 02</span><h3>Configure the Solution</h3><p>Map the required workflows, roles, forms and application modules.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="gp-step"><span>STEP 03</span><h3>Deploy & Support</h3><p>Plan implementation, user guidance and support according to project scope.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="gp-step"><span>STEP 04</span><h3>Monitor & Improve</h3><p>Review feedback and operational data to identify practical improvements.</p></div></div>
            </div>
        </div>
    </section>

    <section class="gp-section pt-0">
        <div class="container">
            <div class="gp-cta">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-8">
                        <span class="gp-kicker" style="color:#8ce8e5">Softmech Solutions</span>
                        <h2 class="mt-2 mb-3">Have a Government or Railway Technology Requirement?</h2>
                        <p class="mb-0">Connect with our team to discuss railway operations software, workforce monitoring, cleaning management or project-specific digital requirements.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end"><a href="{{ url('/contact') }}" class="gp-btn">Contact Our Team <i class="ph ph-arrow-up-right"></i></a></div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
