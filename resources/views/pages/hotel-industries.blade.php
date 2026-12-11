@extends('layouts.app')

@section('content')
<style>
.hotel-industries-page{--hotel-navy:#26372d;--hotel-blue:#526b55;--hotel-teal:#a18a5b;--hotel-gold:#c9a96e;color:#3f4940;font-family:inherit}
.hotel-industries-page .hotel-hero{position:relative;overflow:hidden;padding:110px 0 100px;background:linear-gradient(90deg,rgba(24,38,29,.84),rgba(36,47,35,.42)),url('{{ asset("assets/images/hotel/hotel-lobby-hero.jpg") }}') center/cover no-repeat;color:#fff;min-height:590px;display:flex;align-items:center}
.hotel-industries-page .hotel-hero:after{content:"";position:absolute;width:420px;height:420px;border:1px solid rgba(255,255,255,.15);border-radius:50%;right:-110px;top:-170px;box-shadow:0 0 0 45px rgba(255,255,255,.035),0 0 0 90px rgba(255,255,255,.025)}
.hotel-industries-page .hero-content{position:relative;z-index:1;max-width:760px}
.hotel-industries-page .eyebrow{display:inline-flex;align-items:center;gap:9px;padding:9px 16px;border:1px solid rgba(225,205,164,.65);border-radius:3px;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#f1dfb9}
.hotel-industries-page .hotel-hero h1{font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800;margin:22px 0}
.hotel-industries-page .hotel-hero p{font-size:17px;line-height:1.8;color:rgba(255,255,255,.83);max-width:680px}
.hotel-industries-page .hotel-btn{display:inline-flex;align-items:center;gap:10px;padding:15px 27px;border-radius:3px;background:#b99a63;color:#fff;text-decoration:none;font-weight:700;letter-spacing:.3px;transition:.25s}
.hotel-industries-page .hotel-btn:hover{transform:translateY(-3px);box-shadow:0 12px 25px rgba(0,0,0,.18);color:#fff}
.hotel-industries-page .hotel-section{padding:90px 0}
.hotel-industries-page .section-kicker{color:#9a8050;font-weight:800;letter-spacing:2px;text-transform:uppercase;font-size:11px}
.hotel-industries-page .section-heading{font-family:Georgia,serif;font-size:clamp(30px,3.5vw,44px);font-weight:600;color:var(--hotel-navy);line-height:1.2;margin:12px 0 16px}
.hotel-industries-page .section-intro{max-width:760px;color:#68798a;line-height:1.8}
.hotel-industries-page .hotel-card{height:100%;padding:30px;border:1px solid #eee9df;border-radius:4px;background:#fff;box-shadow:0 12px 32px rgba(49,55,43,.055);transition:.28s}
.hotel-industries-page .hotel-card:hover{transform:translateY(-6px);border-color:#c9b58c;box-shadow:0 18px 42px rgba(49,55,43,.12)}
.hotel-industries-page .hotel-icon{width:58px;height:58px;display:grid;place-items:center;border-radius:50%;background:#f3efe6;color:#927747;font-size:27px;margin-bottom:20px}
.hotel-industries-page .hotel-card h3{font-family:Georgia,serif;font-size:20px;font-weight:600;color:var(--hotel-navy);margin-bottom:11px}
.hotel-industries-page .hotel-card p{color:#777b70;line-height:1.8;margin:0}
.hotel-industries-page .hotel-hero h1{font-family:Georgia,serif;font-weight:600;letter-spacing:-.5px}
.hotel-industries-page .hotel-hero p{color:rgba(255,255,255,.88)}
.hotel-industries-page .hotel-hero .hotel-btn{margin-top:12px}
.hotel-industries-page .hotel-card:before{content:"";display:block;height:4px;width:42px;background:#b99a63;margin-bottom:22px}
.hotel-industries-page .hotel-card .hotel-icon{box-shadow:inset 0 0 0 1px #e8dfce}
.hotel-industries-page .hotel-industries-intro{background:#fff}
.hotel-industries-page .hotel-photo-strip{display:grid;grid-template-columns:1.2fr 1fr 1fr;gap:16px;margin-top:38px}
.hotel-industries-page .hotel-photo{min-height:190px;border-radius:4px;background-position:center;background-size:cover;position:relative;overflow:hidden}
.hotel-industries-page .hotel-photo:after{content:"";position:absolute;inset:45% 0 0;background:linear-gradient(transparent,rgba(20,30,21,.58))}
.hotel-industries-page .hotel-photo span{position:absolute;z-index:1;bottom:18px;left:20px;color:#fff;font-family:Georgia,serif;font-size:20px}
@media(max-width:767px){.hotel-industries-page .hotel-photo-strip{grid-template-columns:1fr}.hotel-industries-page .hotel-photo{min-height:180px}}
.hotel-industries-page .soft-bg{background:#f6f3ec}
.hotel-industries-page .capability-panel{height:100%;padding:42px;border-radius:4px;background:linear-gradient(145deg,#26372d,#485b45);color:#fff}
.hotel-industries-page .capability-panel h2{font-size:32px;font-weight:800;line-height:1.2;margin:14px 0}
.hotel-industries-page .capability-panel p{color:rgba(255,255,255,.78);line-height:1.8}
.hotel-industries-page .capability-list{list-style:none;padding:0;margin:25px 0 0}
.hotel-industries-page .capability-list li{display:flex;gap:12px;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.13);color:#eef8ff}
.hotel-industries-page .capability-list i{color:#d9bd83;font-size:20px}
.hotel-industries-page .workflow-step{position:relative;padding:28px 22px;background:#fff;border:1px solid #eee9df;border-radius:4px;height:100%}
.hotel-industries-page .step-number{width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#f2ecdf;color:#927747;font-weight:800;margin-bottom:17px}
.hotel-industries-page .workflow-step h3{font-size:17px;color:var(--hotel-navy);font-weight:800}
.hotel-industries-page .workflow-step p{font-size:14px;color:#748294;line-height:1.7;margin:0}
.hotel-industries-page .hotel-cta{padding:65px 30px;border-radius:4px;background:linear-gradient(110deg,#f4eee2,#e9e5d8);text-align:center;border:1px solid #e3d8c2}
.hotel-industries-page .hotel-cta h2{font-family:Georgia,serif;font-size:clamp(28px,3vw,40px);font-weight:600;color:var(--hotel-navy);margin-bottom:13px}
.hotel-industries-page .hotel-cta p{color:#66788a;max-width:700px;margin:0 auto 24px;line-height:1.8}
@media(max-width:767px){.hotel-industries-page .hotel-hero{padding:78px 0 70px}.hotel-industries-page .hotel-section{padding:58px 0}.hotel-industries-page .capability-panel{padding:28px}}

/* Hotel page: isolate this page from global theme styles */
.hotel-industries-page { background:#fff !important; color:#3f4940 !important; }
.hotel-industries-page .hotel-hero { background-color:#26372d !important; }
.hotel-industries-page .hotel-hero h1,
.hotel-industries-page .hotel-hero p,
.hotel-industries-page .hotel-hero .eyebrow { color:#fff !important; }
.hotel-industries-page .hotel-hero h1 { font-size:clamp(36px,5vw,58px) !important; line-height:1.12 !important; }
.hotel-industries-page .hotel-section { background:#fff !important; color:#3f4940 !important; }
.hotel-industries-page .hotel-section.soft-bg { background:#f6f3ec !important; }
.hotel-industries-page .hotel-section .section-heading { color:#26372d !important; }
.hotel-industries-page .hotel-section .section-intro { color:#68798a !important; }
.hotel-industries-page .hotel-photo-strip { display:grid !important; grid-template-columns:1.2fr 1fr 1fr !important; gap:16px !important; width:100%; margin:38px 0 0; }
.hotel-industries-page .hotel-photo { display:block !important; min-height:220px !important; height:220px !important; width:100%; background-position:center !important; background-size:cover !important; }
.hotel-industries-page .hotel-card { background:#fff !important; color:#3f4940 !important; }
.hotel-industries-page .hotel-card h3 { color:#26372d !important; }
.hotel-industries-page .hotel-card p { color:#777b70 !important; }
.hotel-industries-page .hotel-cta { background:linear-gradient(110deg,#f4eee2,#e9e5d8) !important; }
@media(max-width:767px) {
  .hotel-industries-page .hotel-photo-strip { grid-template-columns:1fr !important; }
  .hotel-industries-page .hotel-photo { height:200px !important; min-height:200px !important; }
}

</style>

<div class="hotel-industries-page">
    <section class="hotel-hero">
        <div class="container">
            <div class="hero-content">
                <span class="eyebrow"><i class="ph ph-buildings"></i> Industry Solutions</span>
                <h1>Smart Digital Solutions for the Hospitality Industry</h1>
                <p>Support hotel operations with connected workforce management, housekeeping coordination, service tracking and actionable operational reports. Softmech helps hospitality teams bring everyday processes into a more organised digital workflow.</p>
                <a href="{{ url('/contact') }}" class="hotel-btn">Discuss Your Requirements <i class="ph ph-arrow-up-right"></i></a>
            </div>
        </div>
    </section>

    <section class="hotel-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-kicker">Hotel & Hospitality</span>
                <h2 class="section-heading">Technology That Supports Better Hotel Operations</h2>
                <p class="section-intro mx-auto">From housekeeping and facility teams to front-office coordination and management, digital workflows can help hotels improve visibility, accountability and day-to-day coordination.</p>
            </div>
            <div class="hotel-photo-strip">
                <div class="hotel-photo" style="background-image:url('{{ asset("assets/images/hotel/hotel-lobby.jpg") }}')"><span>Welcoming Spaces</span></div>
                <div class="hotel-photo" style="background-image:url('{{ asset("assets/images/hotel/hotel-room.jpg") }}')"><span>Guest Rooms</span></div>
                <div class="hotel-photo" style="background-image:url('{{ asset("assets/images/hotel/hotel-dining.jpg") }}')"><span>Dining & Hospitality</span></div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="hotel-card"><div class="hotel-icon"><i class="ph ph-bell-concierge"></i></div><h3>Hotel Operations Management</h3><p>Organise operational activities, assign responsibilities and maintain a clear view of work progress across departments.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="hotel-card"><div class="hotel-icon"><i class="ph ph-broom"></i></div><h3>Housekeeping Management</h3><p>Track room cleaning tasks, housekeeping assignments, completion status and inspection updates through a structured workflow.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="hotel-card"><div class="hotel-icon"><i class="ph ph-users-three"></i></div><h3>Staff Attendance & Workforce</h3><p>Support workforce attendance and staff activity monitoring using suitable biometric, face-based or location-enabled solutions.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="hotel-card"><div class="hotel-icon"><i class="ph ph-wrench"></i></div><h3>Maintenance & Work Orders</h3><p>Record maintenance requests, allocate tasks to the relevant team and follow updates through to closure.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="hotel-card"><div class="hotel-icon"><i class="ph ph-chat-circle-dots"></i></div><h3>Guest Feedback & Service Requests</h3><p>Capture service feedback and requests, route them to responsible teams and review resolution status.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="hotel-card"><div class="hotel-icon"><i class="ph ph-chart-line-up"></i></div><h3>Reports & Management Dashboard</h3><p>Bring operational data together in reports and dashboards to support reviews, planning and informed decisions.</p></div></div>
            </div>
        </div>
    </section>

    <section class="hotel-section soft-bg">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="capability-panel">
                        <span class="section-kicker" style="color:#75e1d7">Connected Workflows</span>
                        <h2>Greater Visibility Across Hotel Teams</h2>
                        <p>Bring routine tasks, field updates and operational information into a connected system designed around your hotel's processes.</p>
                        <ul class="capability-list">
                            <li><i class="ph-fill ph-check-circle"></i> Role-based access for teams and managers</li>
                            <li><i class="ph-fill ph-check-circle"></i> Task allocation and status updates</li>
                            <li><i class="ph-fill ph-check-circle"></i> Time-stamped activity records</li>
                            <li><i class="ph-fill ph-check-circle"></i> Centralised reports and dashboards</li>
                            <li><i class="ph-fill ph-check-circle"></i> Integration with existing systems, where required</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="row g-4 h-100">
                        <div class="col-md-6"><div class="hotel-card"><div class="hotel-icon"><i class="ph ph-bed"></i></div><h3>Room Readiness</h3><p>Monitor room preparation and housekeeping progress so teams can coordinate room status updates.</p></div></div>
                        <div class="col-md-6"><div class="hotel-card"><div class="hotel-icon"><i class="ph ph-clipboard-text"></i></div><h3>Inspection Checklists</h3><p>Use digital checklists to record inspections, observations and follow-up actions.</p></div></div>
                        <div class="col-md-6"><div class="hotel-card"><div class="hotel-icon"><i class="ph ph-map-pin-line"></i></div><h3>Location-Based Updates</h3><p>Where appropriate, capture geo-tagged updates for field teams and facility operations.</p></div></div>
                        <div class="col-md-6"><div class="hotel-card"><div class="hotel-icon"><i class="ph ph-device-mobile"></i></div><h3>Web & Mobile Access</h3><p>Enable authorised users to access relevant workflows through responsive web and mobile interfaces.</p></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="hotel-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-kicker">Implementation Approach</span>
                <h2 class="section-heading">From Requirements to Connected Operations</h2>
                <p class="section-intro mx-auto">A practical implementation approach aligned with your hotel's departments, processes and technology environment.</p>
            </div>
            <div class="row g-4">
                <div class="col-6 col-lg-3"><div class="workflow-step"><div class="step-number">01</div><h3>Understand</h3><p>Review operational needs, teams, current processes and pain points.</p></div></div>
                <div class="col-6 col-lg-3"><div class="workflow-step"><div class="step-number">02</div><h3>Configure</h3><p>Define workflows, user roles, forms, reports and required integrations.</p></div></div>
                <div class="col-6 col-lg-3"><div class="workflow-step"><div class="step-number">03</div><h3>Deploy</h3><p>Implement the solution and support onboarding for relevant users.</p></div></div>
                <div class="col-6 col-lg-3"><div class="workflow-step"><div class="step-number">04</div><h3>Improve</h3><p>Review usage and feedback to refine workflows as requirements evolve.</p></div></div>
            </div>
        </div>
    </section>

    <section class="hotel-section pt-0">
        <div class="container">
            <div class="hotel-cta">
                <span class="section-kicker">Let's Work Together</span>
                <h2>Build a More Connected Hospitality Operation</h2>
                <p>Tell us about your hotel, operational challenges and technology requirements. Our team can help identify a suitable digital solution for your workflow.</p>
                <a href="{{ url('/contact') }}" class="hotel-btn">Contact Softmech <i class="ph ph-arrow-right"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
