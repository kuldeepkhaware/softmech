@extends('layouts.app')

@section('content')
<style>
    .public-utilities{--pu-navy:#08294e;--pu-blue:#105b91;--pu-teal:#079da7;--pu-gold:#eeb844;--pu-text:#18334e;--pu-muted:#64788b;color:var(--pu-text);overflow:hidden}
    .public-utilities *{box-sizing:border-box}
    .public-utilities .pu-hero{position:relative;isolation:isolate;padding:105px 0 100px;color:#fff;background:linear-gradient(105deg,rgba(4,24,49,.96),rgba(8,57,99,.88) 58%,rgba(7,89,111,.65)),url('{{ asset("assets/images/public-utilities-banner.jpg") }}') center/cover no-repeat}
    .public-utilities .pu-hero:after{content:"";position:absolute;z-index:-1;left:0;right:0;bottom:0;height:6px;background:linear-gradient(90deg,var(--pu-gold),#fff,#159b72,var(--pu-teal))}
    .public-utilities .pu-eyebrow{display:inline-flex;align-items:center;gap:9px;color:#ffdc88;font-size:12px;font-weight:850;letter-spacing:.15em;text-transform:uppercase}
    .public-utilities .pu-eyebrow:before{content:"";width:28px;height:2px;background:var(--pu-gold)}
    .public-utilities .pu-hero h1{color:#fff;font-size:clamp(38px,5vw,64px);font-weight:850;line-height:1.08;letter-spacing:-.03em;margin:20px 0}
    .public-utilities .pu-hero h1 span{color:#72e0dc}
    .public-utilities .pu-hero p{max-width:760px;color:rgba(255,255,255,.83);font-size:17px;line-height:1.85}
    .public-utilities .pu-btn{display:inline-flex;align-items:center;gap:10px;padding:14px 22px;background:var(--pu-gold);color:#142f4a;border-radius:5px;text-decoration:none;font-weight:800;transition:.25s}
    .public-utilities .pu-btn:hover{background:#fff;color:#142f4a;transform:translateY(-3px)}
    .public-utilities .pu-btn-ghost{background:transparent;border:1px solid rgba(255,255,255,.55);color:#fff;margin-left:10px}
    .public-utilities .pu-btn-ghost:hover{background:#fff;color:var(--pu-navy)}
    .public-utilities .pu-section{padding:82px 0}
    .public-utilities .pu-soft{background:#f2f6fa}
    .public-utilities .pu-kicker{color:var(--pu-teal);font-size:12px;font-weight:850;letter-spacing:.15em;text-transform:uppercase}
    .public-utilities .pu-title{color:var(--pu-navy);font-size:clamp(29px,3.3vw,44px);line-height:1.15;font-weight:850;letter-spacing:-.025em;margin:12px 0 15px}
    .public-utilities .pu-lead{max-width:790px;color:var(--pu-muted);font-size:16px;line-height:1.85}
    .public-utilities .pu-intro{padding:32px;background:#fff;border:1px solid #e0e9f0;border-left:5px solid var(--pu-gold);box-shadow:0 15px 40px rgba(8,41,78,.06)}
    .public-utilities .pu-intro h3{font-size:23px;font-weight:850;color:var(--pu-navy);margin:0 0 10px}
    .public-utilities .pu-intro p{color:var(--pu-muted);line-height:1.8;margin:0}
    .public-utilities .pu-card{height:100%;padding:28px;background:#fff;border:1px solid #dfe8f0;box-shadow:0 12px 34px rgba(8,41,78,.06);transition:.25s}
    .public-utilities .pu-card:hover{transform:translateY(-6px);box-shadow:0 20px 42px rgba(8,41,78,.12)}
    .public-utilities .pu-icon{width:55px;height:55px;display:grid;place-items:center;background:#e6f5f7;color:#087f91;font-size:27px;margin-bottom:18px}
    .public-utilities .pu-card h3{color:var(--pu-navy);font-size:20px;font-weight:850;margin-bottom:10px}
    .public-utilities .pu-card p{color:var(--pu-muted);font-size:14px;line-height:1.75;margin:0}
    .public-utilities .pu-cap{display:flex;gap:16px;padding:20px 0;border-bottom:1px solid rgba(255,255,255,.14)}
    .public-utilities .pu-cap:last-child{border:0}
    .public-utilities .pu-cap-icon{width:49px;height:49px;flex:0 0 49px;display:grid;place-items:center;background:rgba(83,207,215,.13);color:#73e0df;font-size:24px}
    .public-utilities .pu-cap h3{color:#fff;font-size:18px;font-weight:800;margin:0 0 6px}
    .public-utilities .pu-cap p{color:#b9c9d9;font-size:14px;line-height:1.7;margin:0}
    .public-utilities .pu-step{height:100%;padding:24px;background:#fff;border-bottom:3px solid var(--pu-teal);box-shadow:0 8px 25px rgba(8,41,78,.05)}
    .public-utilities .pu-step span{color:#078f9d;font-size:12px;font-weight:900;letter-spacing:.12em}
    .public-utilities .pu-step h3{color:var(--pu-navy);font-size:18px;font-weight:850;margin:12px 0 7px}
    .public-utilities .pu-step p{color:var(--pu-muted);font-size:14px;line-height:1.7;margin:0}
    .public-utilities .pu-cta{padding:52px 42px;color:#fff;background:linear-gradient(110deg,#072747,#0c5785 68%,#078e99)}
    .public-utilities .pu-cta h2{color:#fff;font-size:clamp(28px,3.2vw,40px);font-weight:850}
    .public-utilities .pu-cta p{max-width:700px;color:#d8e7f0;line-height:1.8}
    @media(max-width:767px){.public-utilities .pu-hero{padding:75px 0 82px;background-position:62% center}.public-utilities .pu-section{padding:58px 0}.public-utilities .pu-btn-ghost{margin:12px 0 0}.public-utilities .pu-cta{padding:34px 23px}}
</style>

<div class="public-utilities">
    <section class="pu-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <span class="pu-eyebrow">Public Sector · Digital Operations</span>
                    <h1>Connected Technology for <span>Public Service Operations</span></h1>
                    <p>Digital platforms can help public-sector utility teams coordinate field staff, record service activities, monitor work progress and organise operational information across locations.</p>
                    <div class="mt-4">
                        <a href="{{ url('/contact') }}" class="pu-btn">Discuss Your Requirements <i class="ph ph-arrow-up-right"></i></a>
                        <a href="#utility-capabilities" class="pu-btn pu-btn-ghost">Explore Capabilities <i class="ph ph-arrow-down"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pu-section">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-7">
                    <span class="pu-kicker">Digital public services</span>
                    <h2 class="pu-title">Better Visibility Across Distributed Operations</h2>
                    <p class="pu-lead">Public utilities and service organisations often manage teams, assets and activities across multiple locations. Softmech's software development capabilities can support structured workflows for field activity capture, workforce coordination, service records and management reporting.</p>
                </div>
                <div class="col-lg-5">
                    <div class="pu-intro">
                        <h3>Designed around operational requirements</h3>
                        <p>Solutions can be planned around the organisation's processes, user roles, reporting needs and implementation scope. Features are finalised according to project requirements.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pu-section pu-soft">
        <div class="container">
            <div class="text-center mb-5">
                <span class="pu-kicker">Utility service areas</span>
                <h2 class="pu-title">Where Digital Workflows Can Help</h2>
                <p class="pu-lead mx-auto">Flexible application concepts for public utility teams and service operations. The exact modules can be tailored to each project.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="pu-card"><div class="pu-icon"><i class="ph ph-lightning"></i></div><h3>Electricity & Power Services</h3><p>Field staff activity records, inspection workflows, maintenance logs and service status reporting.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="pu-card"><div class="pu-icon"><i class="ph ph-drop"></i></div><h3>Water Supply & Utilities</h3><p>Location-based field updates, maintenance requests, work tracking and operational records.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="pu-card"><div class="pu-icon"><i class="ph ph-recycle"></i></div><h3>Sanitation & Waste Services</h3><p>Workforce attendance, route or area activity records, inspection updates and service monitoring.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="pu-card"><div class="pu-icon"><i class="ph ph-buildings"></i></div><h3>Municipal Operations</h3><p>Department-wise task allocation, field reporting, complaint workflows and progress review.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="pu-card"><div class="pu-icon"><i class="ph ph-road-horizon"></i></div><h3>Public Infrastructure</h3><p>Inspection records, maintenance schedules, asset information and site-level activity tracking.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="pu-card"><div class="pu-icon"><i class="ph ph-users-three"></i></div><h3>Public Service Workforce</h3><p>Role-based access, staff attendance, contractor coordination and team performance reports.</p></div></div>
            </div>
        </div>
    </section>

    <section class="pu-section" id="utility-capabilities" style="background:#08294e">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-5">
                    <span class="pu-kicker" style="color:#73dfdc">Application capabilities</span>
                    <h2 class="pu-title" style="color:#fff">A Practical Digital Layer for Field Teams</h2>
                    <p class="pu-lead" style="color:#bdccdc">Build visibility into daily work with connected tools for people, locations, activities and reports.</p>
                </div>
                <div class="col-lg-7">
                    <div class="pu-cap"><div class="pu-cap-icon"><i class="ph ph-map-pin-area"></i></div><div><h3>Geo-tagged Field Updates</h3><p>Capture location-linked records for field visits, inspections and completed activities.</p></div></div>
                    <div class="pu-cap"><div class="pu-cap-icon"><i class="ph ph-fingerprint"></i></div><div><h3>Workforce Attendance</h3><p>Support attendance workflows using suitable biometric, face detection or other configured methods.</p></div></div>
                    <div class="pu-cap"><div class="pu-cap-icon"><i class="ph ph-clipboard-text"></i></div><div><h3>Work Orders & Activity Logs</h3><p>Organise assigned tasks, field entries, inspection notes and work status updates.</p></div></div>
                    <div class="pu-cap"><div class="pu-cap-icon"><i class="ph ph-chat-circle-dots"></i></div><div><h3>Service Requests & Feedback</h3><p>Record incoming requests, feedback and follow-up actions in a structured workflow.</p></div></div>
                    <div class="pu-cap"><div class="pu-cap-icon"><i class="ph ph-chart-line-up"></i></div><div><h3>MIS Reports & Dashboards</h3><p>Present operational data through role-based dashboards and configurable reports.</p></div></div>
                    <div class="pu-cap"><div class="pu-cap-icon"><i class="ph ph-cloud-arrow-up"></i></div><div><h3>Centralised Data & Integration</h3><p>Connect application modules and approved third-party systems according to project scope.</p></div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="pu-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="pu-kicker">Implementation approach</span>
                <h2 class="pu-title">From Requirements to Operational Use</h2>
                <p class="pu-lead mx-auto">A structured process to shape the application around each utility organisation's actual workflow.</p>
            </div>
            <div class="row g-3">
                <div class="col-md-6 col-lg-3"><div class="pu-step"><span>STEP 01</span><h3>Understand</h3><p>Review departments, users, field activities and reporting requirements.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="pu-step"><span>STEP 02</span><h3>Plan</h3><p>Define modules, roles, data flow, integrations and project scope.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="pu-step"><span>STEP 03</span><h3>Implement</h3><p>Configure, develop, test and roll out the agreed application workflows.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="pu-step"><span>STEP 04</span><h3>Support</h3><p>Provide maintenance and enhancements according to the agreed support plan.</p></div></div>
            </div>
        </div>
    </section>

    <section class="pu-section pt-0">
        <div class="container">
            <div class="pu-cta">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-8">
                        <span class="pu-kicker" style="color:#8ce8e5">Softmech Solutions</span>
                        <h2 class="mt-2 mb-3">Planning a Public Utility Digital Project?</h2>
                        <p class="mb-0">Share your operational requirements with our team. We can discuss suitable application modules, field workflows and reporting options.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end"><a href="{{ url('/contact') }}" class="pu-btn">Contact Our Team <i class="ph ph-arrow-up-right"></i></a></div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
