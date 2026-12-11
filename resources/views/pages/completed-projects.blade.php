@extends('layouts.app')

@section('content')
<style>
.completed-railway-page{--cr-navy:#102d4b;--cr-blue:#1769a6;--cr-teal:#13a092;--cr-gold:#e4b65d;color:#4c5d70;background:#fff}
.completed-railway-page .cr-hero{position:relative;min-height:560px;padding:100px 0;display:flex;align-items:center;overflow:hidden;background:linear-gradient(105deg,rgba(7,28,50,.94),rgba(19,75,116,.76)),url('{{ asset("assets/images/completed-projects/railway-projects-hero.png") }}') center/cover no-repeat;color:#fff}
.completed-railway-page .cr-hero-content{position:relative;z-index:1;max-width:820px}
.completed-railway-page .cr-eyebrow{display:inline-flex;gap:9px;align-items:center;padding:9px 15px;border:1px solid rgba(255,255,255,.4);border-radius:30px;color:#e2f5f2;font-size:12px;font-weight:800;letter-spacing:1.4px;text-transform:uppercase}
.completed-railway-page .cr-hero h1{font-size:clamp(36px,5vw,60px);font-weight:800;line-height:1.1;margin:22px 0;color:#fff}
.completed-railway-page .cr-hero p{max-width:720px;color:rgba(255,255,255,.88);font-size:17px;line-height:1.85}
.completed-railway-page .cr-btn{display:inline-flex;align-items:center;gap:10px;padding:14px 24px;background:linear-gradient(90deg,#149b90,#2479b6);border-radius:7px;color:#fff;text-decoration:none;font-weight:800;transition:.25s}
.completed-railway-page .cr-btn:hover{transform:translateY(-3px);color:#fff}
.completed-railway-page .cr-section{padding:82px 0;background:#fff}
.completed-railway-page .cr-soft{background:#f2f6fa}
.completed-railway-page .cr-kicker{font-size:12px;font-weight:800;letter-spacing:1.6px;text-transform:uppercase;color:var(--cr-teal)}
.completed-railway-page .cr-heading{font-size:clamp(29px,3.5vw,42px);line-height:1.2;font-weight:800;color:var(--cr-navy);margin:12px 0 15px}
.completed-railway-page .cr-intro{max-width:820px;color:#718093;line-height:1.85}
.completed-railway-page .cr-stat{height:100%;padding:25px 20px;border:1px solid #e2eaf1;border-radius:14px;background:#fff;text-align:center;box-shadow:0 8px 26px rgba(15,43,70,.05)}
.completed-railway-page .cr-stat strong{display:block;color:var(--cr-navy);font-size:22px;font-weight:850}
.completed-railway-page .cr-stat span{display:block;color:#758296;font-size:13px;margin-top:6px}
.completed-railway-page .cr-card{height:100%;padding:28px;border:1px solid #e3eaf1;border-radius:15px;background:#fff;box-shadow:0 10px 30px rgba(20,49,83,.05);transition:.25s}
.completed-railway-page .cr-card:hover{transform:translateY(-5px);box-shadow:0 18px 36px rgba(20,49,83,.1);border-color:#b9ded9}
.completed-railway-page .cr-icon{width:58px;height:58px;border-radius:15px;display:grid;place-items:center;background:linear-gradient(135deg,#e2f6f2,#e8f0fb);color:var(--cr-blue);font-size:27px;margin-bottom:18px}
.completed-railway-page .cr-card h3{font-size:19px;font-weight:850;color:var(--cr-navy);margin-bottom:10px}
.completed-railway-page .cr-card p{color:#758296;line-height:1.75;margin:0}
.completed-railway-page .cr-project-image{height:190px;border-radius:12px;background-position:center;background-size:cover;background-color:#dfe9f1;margin-bottom:20px}
.completed-railway-page .cr-project-tag{display:inline-block;padding:6px 10px;border-radius:20px;background:#e4f5f2;color:#087d75;font-size:11px;font-weight:850;letter-spacing:.5px;text-transform:uppercase;margin-bottom:12px}
.completed-railway-page .cr-feature{height:100%;padding:38px;border-radius:18px;background:linear-gradient(145deg,#102d4b,#1e5c8d);color:#fff}
.completed-railway-page .cr-feature h2{font-size:30px;line-height:1.2;font-weight:850;color:#fff;margin:12px 0}
.completed-railway-page .cr-feature p{color:rgba(255,255,255,.82);line-height:1.8}
.completed-railway-page .cr-checklist{list-style:none;padding:0;margin:20px 0 0}
.completed-railway-page .cr-checklist li{display:flex;gap:10px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,.14);color:#fff}
.completed-railway-page .cr-checklist i{font-size:19px;color:#75ddd1}
.completed-railway-page .cr-step{height:100%;padding:24px;background:#fff;border:1px solid #e3eaf1;border-radius:13px}
.completed-railway-page .cr-step-no{width:39px;height:39px;border-radius:50%;display:grid;place-items:center;background:#e2f5f1;color:#087d75;font-weight:850;margin-bottom:15px}
.completed-railway-page .cr-step h3{font-size:17px;font-weight:850;color:var(--cr-navy)}
.completed-railway-page .cr-step p{font-size:14px;color:#758296;line-height:1.7;margin:0}
.completed-railway-page .cr-gallery{display:grid;grid-template-columns:1.2fr 1fr 1fr;gap:16px}
.completed-railway-page .cr-gallery-item{height:220px;border-radius:14px;background-position:center;background-size:cover;position:relative;overflow:hidden;background-color:#e2eaf1}
.completed-railway-page .cr-gallery-item:after{content:"";position:absolute;inset:40% 0 0;background:linear-gradient(transparent,rgba(8,28,48,.78))}
.completed-railway-page .cr-gallery-item span{position:absolute;z-index:1;bottom:17px;left:18px;color:#fff;font-weight:850}
.completed-railway-page .cr-gallery-item:nth-child(1){background-image:url('{{ asset("assets/images/completed-projects/railway-depot.jpg") }}')}
.completed-railway-page .cr-gallery-item:nth-child(2){background-image:url('{{ asset("assets/images/completed-projects/railway-cleaning.jpg") }}')}
.completed-railway-page .cr-gallery-item:nth-child(3){background-image:url('{{ asset("assets/images/completed-projects/railway-operations.jpg") }}')}
.completed-railway-page .cr-cta{padding:58px 28px;border-radius:18px;background:linear-gradient(110deg,#e7f5f3,#edf3fb);text-align:center}
.completed-railway-page .cr-cta h2{font-size:clamp(27px,3vw,38px);font-weight:850;color:var(--cr-navy);margin-bottom:13px}
.completed-railway-page .cr-cta p{max-width:740px;margin:0 auto 23px;color:#6f7f91;line-height:1.8}
.completed-railway-page .cr-section{display:block!important;width:100%;color:#4c5d70!important}
.completed-railway-page .cr-section:not(.cr-soft){background:#fff!important}
.completed-railway-page .cr-section.cr-soft{background:#f2f6fa!important}
.completed-railway-page .cr-heading,.completed-railway-page .cr-card h3,.completed-railway-page .cr-step h3{color:#102d4b!important}
.completed-railway-page .cr-card,.completed-railway-page .cr-step,.completed-railway-page .cr-stat{background:#fff!important;border:1px solid #e3eaf1!important}
.completed-railway-page .cr-feature{background:linear-gradient(145deg,#102d4b,#1e5c8d)!important}
.completed-railway-page .cr-feature h2,.completed-railway-page .cr-feature p,.completed-railway-page .cr-feature li{color:#fff!important}
.completed-railway-page .cr-cta{background:linear-gradient(110deg,#e7f5f3,#edf3fb)!important}
@media(max-width:767px){.completed-railway-page .cr-hero{min-height:470px;padding:68px 0}.completed-railway-page .cr-section{padding:58px 0}.completed-railway-page .cr-feature{padding:28px}.completed-railway-page .cr-gallery{grid-template-columns:1fr}.completed-railway-page .cr-gallery-item{height:190px}}
</style>

<div class="completed-railway-page">
    <section class="cr-hero"><div class="container"><div class="cr-hero-content">
        <span class="cr-eyebrow"><i class="ph ph-train"></i> Indian Railways | Completed Projects</span>
        <h1>Our Railway Applications Successfully Running Across Multiple Locations</h1>
        <p>Softmech railway applications are successfully running across the railway locations listed below. Our deployed solutions support day-to-day onboard housekeeping, mechanised coach cleaning, station area cleaning, attendance, field monitoring and operational reporting.</p>
        <a href="#railway-projects" class="cr-btn">Explore Our Railway Work <i class="ph ph-arrow-down"></i></a>
    </div></div></section>

    <section class="cr-section"><div class="container">
        <div class="text-center mb-5"><span class="cr-kicker">Our Railway Experience</span>
            <h2 class="cr-heading">Applications Supporting Real Railway Operations</h2>
            <p class="cr-intro mx-auto">Our railway applications are used in operational environments across multiple depots. The focus is on making field activities easier to record, monitor and review through digital systems.</p>
        </div>
        <div class="row g-4">
            <div class="col-6 col-lg-3"><div class="cr-stat"><strong>Multiple Depots</strong><span>Application deployments across railway locations</span></div></div>
            <div class="col-6 col-lg-3"><div class="cr-stat"><strong>OBHS</strong><span>On Board Housekeeping Service application</span></div></div>
            <div class="col-6 col-lg-3"><div class="cr-stat"><strong>MCC</strong><span>Mechanized Coach Cleaning application</span></div></div>
            <div class="col-6 col-lg-3"><div class="cr-stat"><strong>SAC</strong><span>Station Area Cleaning application</span></div></div>
        </div>
    </div></section>

    <section class="cr-section cr-soft" id="railway-projects"><div class="container">
        <div class="text-center mb-5"><span class="cr-kicker">Completed & Deployed Applications</span>
            <h2 class="cr-heading">Railway Projects & Solutions</h2>
            <p class="cr-intro mx-auto">Key application areas delivered by Softmech for railway housekeeping, cleaning operations and field-level monitoring.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4"><div class="cr-card">
                <div class="cr-project-image" style="background-image:url('{{ asset("assets/images/completed-projects/obhs-project.jpg") }}')"></div>
                <span class="cr-project-tag">Onboard Operations</span><h3>OBHS Application</h3>
                <p>Digital support for On Board Housekeeping Services, including coach cleaning activity reporting, staff attendance, linen distribution, passenger feedback and TTE feedback.</p>
            </div></div>
            <div class="col-md-6 col-lg-4"><div class="cr-card">
                <div class="cr-project-image" style="background-image:url('{{ asset("assets/images/completed-projects/mcc-project.jpg") }}')"></div>
                <span class="cr-project-tag">Coach Cleaning</span><h3>MCC Application</h3>
                <p>Application support for Mechanized Coach Cleaning operations, helping teams record cleaning activities and monitor work progress.</p>
            </div></div>
            <div class="col-md-6 col-lg-4"><div class="cr-card">
                <div class="cr-project-image" style="background-image:url('{{ asset("assets/images/completed-projects/sac-project.jpg") }}')"></div>
                <span class="cr-project-tag">Station Operations</span><h3>SAC Application</h3>
                <p>Digital monitoring support for Station Area Cleaning activities, with structured field updates and operational reporting.</p>
            </div></div>
            <div class="col-md-6 col-lg-4"><div class="cr-card">
                <div class="cr-icon"><i class="ph ph-fingerprint"></i></div><h3>Face & Biometric Attendance</h3>
                <p>Attendance workflows using biometric and face-based verification, with geo-tagging support where configured.</p>
            </div></div>
            <div class="col-md-6 col-lg-4"><div class="cr-card">
                <div class="cr-icon"><i class="ph ph-map-pin-area"></i></div><h3>Geo-Tagged Field Monitoring</h3>
                <p>Location-linked activity records to help supervisors review field updates and operational coverage.</p>
            </div></div>
            <div class="col-md-6 col-lg-4"><div class="cr-card">
                <div class="cr-icon"><i class="ph ph-chart-line-up"></i></div><h3>MIS & Performance Reports</h3>
                <p>Reports and dashboards for reviewing attendance, cleaning activities, feedback and operational performance.</p>
            </div></div>
        </div>
    </div></section>


    <section class="cr-section cr-soft" id="railway-locations"><div class="container">
        <div class="text-center mb-5">
            <span class="cr-kicker">Live Application Coverage</span>
            <h2 class="cr-heading">Our Applications Successfully Running Across Railway Locations</h2>
            <p class="cr-intro mx-auto">Softmech applications are successfully running across the following railway locations, supporting OBHS and MCC operational workflows.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="cr-card">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <span class="cr-project-tag">High Priority</span>
                        <span class="badge rounded-pill text-bg-success">Application Running</span>
                    </div>
                    <h3><i class="ph ph-map-pin-area me-2"></i>Delhi Railway Locations</h3>
                    <p class="mb-3">Delhi, New Delhi, H. Nizamuddin, Anand Vihar</p>
                    <strong class="text-dark">Application: OBHS</strong>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cr-card">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <span class="cr-project-tag">High Priority</span>
                        <span class="badge rounded-pill text-bg-success">Application Running</span>
                    </div>
                    <h3><i class="ph ph-map-pin-area me-2"></i>Uttar Pradesh Railway Locations</h3>
                    <p class="mb-3">Lucknow, Varanasi, Prayagraj</p>
                    <strong class="text-dark">Applications: OBHS / MCC</strong>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cr-card">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <span class="cr-project-tag">High Priority</span>
                        <span class="badge rounded-pill text-bg-success">Application Running</span>
                    </div>
                    <h3><i class="ph ph-map-pin-area me-2"></i>Mumbai Railway Locations</h3>
                    <p class="mb-3">Mumbai, LTT, Bandra</p>
                    <strong class="text-dark">Applications: OBHS / MCC</strong>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cr-card">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <span class="cr-project-tag">High Priority</span>
                        <span class="badge rounded-pill text-bg-success">Application Running</span>
                    </div>
                    <h3><i class="ph ph-map-pin-area me-2"></i>Rajasthan Railway Locations</h3>
                    <p class="mb-3">Jaipur, Jodhpur, Ajmer</p>
                    <strong class="text-dark">Application: OBHS</strong>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cr-card">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <span class="cr-project-tag">High Priority</span>
                        <span class="badge rounded-pill text-bg-success">Application Running</span>
                    </div>
                    <h3><i class="ph ph-map-pin-area me-2"></i>Patna Railway Locations</h3>
                    <p class="mb-3">Patna, Danapur, Rajendra Nagar</p>
                    <strong class="text-dark">Application: OBHS</strong>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cr-card">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <span class="cr-project-tag">High Priority</span>
                        <span class="badge rounded-pill text-bg-success">Application Running</span>
                    </div>
                    <h3><i class="ph ph-map-pin-area me-2"></i>Kolkata Railway Locations</h3>
                    <p class="mb-3">Howrah, Santragachi, Sealdah</p>
                    <strong class="text-dark">Applications: OBHS / MCC</strong>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cr-card">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <span class="cr-project-tag">High Priority</span>
                        <span class="badge rounded-pill text-bg-success">Application Running</span>
                    </div>
                    <h3><i class="ph ph-map-pin-area me-2"></i>Chennai Railway Locations</h3>
                    <p class="mb-3">Chennai, Basin Bridge, Tambaram</p>
                    <strong class="text-dark">Application: OBHS</strong>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cr-card">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <span class="cr-project-tag">Medium Priority</span>
                        <span class="badge rounded-pill text-bg-success">Application Running</span>
                    </div>
                    <h3><i class="ph ph-map-pin-area me-2"></i>East Coast Railway Locations</h3>
                    <p class="mb-3">Bhubaneswar, Puri, Visakhapatnam</p>
                    <strong class="text-dark">Applications: OBHS / MCC</strong>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cr-card">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <span class="cr-project-tag">Medium Priority</span>
                        <span class="badge rounded-pill text-bg-success">Application Running</span>
                    </div>
                    <h3><i class="ph ph-map-pin-area me-2"></i>Hyderabad Railway Locations</h3>
                    <p class="mb-3">Secunderabad, Kacheguda, Hyderabad</p>
                    <strong class="text-dark">Application: OBHS</strong>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="cr-card">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <span class="cr-project-tag">Medium Priority</span>
                        <span class="badge rounded-pill text-bg-success">Application Running</span>
                    </div>
                    <h3><i class="ph ph-map-pin-area me-2"></i>Karnataka Railway Locations</h3>
                    <p class="mb-3">Bengaluru, Mysuru, Hubballi</p>
                    <strong class="text-dark">Application: OBHS</strong>
                </div>
            </div>
        </div>
        <p class="text-center mt-4 mb-0" style="font-size:13px;color:#758296">Location and application coverage shown as provided by Softmech.</p>
    </div></section>

    <section class="cr-section"><div class="container"><div class="row g-4 align-items-stretch">
        <div class="col-lg-5"><div class="cr-feature">
            <span class="cr-kicker" style="color:#75ddd1">Operational Coverage</span>
            <h2>Supporting Railway Teams at the Field Level</h2>
            <p>Our applications are designed around practical workflows used by contractors, supervisors and authorised railway stakeholders.</p>
            <ul class="cr-checklist">
                <li><i class="ph-fill ph-check-circle"></i> Coach and station cleaning activity records</li>
                <li><i class="ph-fill ph-check-circle"></i> Staff attendance and workforce monitoring</li>
                <li><i class="ph-fill ph-check-circle"></i> Linen distribution and service records</li>
                <li><i class="ph-fill ph-check-circle"></i> Passenger and TTE feedback workflows</li>
                <li><i class="ph-fill ph-check-circle"></i> Penalty records and performance review</li>
                <li><i class="ph-fill ph-check-circle"></i> Centralised MIS and operational dashboards</li>
            </ul>
        </div></div>
        <div class="col-lg-7"><div class="row g-4 h-100">
            <div class="col-md-6"><div class="cr-card"><div class="cr-icon"><i class="ph ph-users-three"></i></div><h3>Contractor Coordination</h3><p>Support contractor teams with task updates, attendance and service records.</p></div></div>
            <div class="col-md-6"><div class="cr-card"><div class="cr-icon"><i class="ph ph-clipboard-text"></i></div><h3>Supervisor Monitoring</h3><p>Give supervisors a structured view of reported activities and pending work.</p></div></div>
            <div class="col-md-6"><div class="cr-card"><div class="cr-icon"><i class="ph ph-chat-circle-text"></i></div><h3>Feedback & Service Quality</h3><p>Capture passenger and TTE feedback to support service review processes.</p></div></div>
            <div class="col-md-6"><div class="cr-card"><div class="cr-icon"><i class="ph ph-file-chart-line"></i></div><h3>Digital Records</h3><p>Maintain searchable operational records for reporting and review.</p></div></div>
        </div></div>
    </div></div></section>

    <section class="cr-section cr-soft"><div class="container">
        <div class="text-center mb-5"><span class="cr-kicker">Railway Work In Action</span><h2 class="cr-heading">Railway Depots, Cleaning & Operations</h2><p class="cr-intro mx-auto">Visual highlights representing the railway environments and operational workflows supported by our applications.</p></div>
        <div class="cr-gallery">
            <div class="cr-gallery-item"><span>Railway Depot Operations</span></div>
            <div class="cr-gallery-item"><span>Coach Cleaning Activities</span></div>
            <div class="cr-gallery-item"><span>Digital Field Monitoring</span></div>
        </div>
    </div></section>

    <section class="cr-section pt-0"><div class="container"><div class="cr-cta">
        <span class="cr-kicker">Work With Softmech</span>
        <h2>Looking for Proven Railway Application Solutions?</h2>
        <p>Connect with Softmech to discuss railway application requirements, deployment scope and operational workflows for your location.</p>
        <a href="{{ url('/contact') }}" class="cr-btn">Contact Our Team <i class="ph ph-arrow-right"></i></a>
    </div></div></section>
</div>
@endsection
