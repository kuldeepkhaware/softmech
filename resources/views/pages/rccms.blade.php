@extends('layouts.app')

@section('title', 'Railway Colony Complaint Management System (RCCMS) | Softmech Solutions')

@section('content')
<style>
    .rccms-page{--rccms-primary:#174b83;--rccms-accent:#e8a629;color:#26364a}
    .rccms-page .rccms-hero{position:relative;overflow:hidden;padding:100px 0;background:linear-gradient(115deg,#102f52 0%,#174b83 58%,#23659b 100%);color:#fff}
    .rccms-page .rccms-hero:after{content:"";position:absolute;width:420px;height:420px;border:1px solid rgba(255,255,255,.14);border-radius:50%;right:-110px;top:-150px;box-shadow:0 0 0 45px rgba(255,255,255,.035),0 0 0 90px rgba(255,255,255,.025)}
    .rccms-page .rccms-kicker{display:inline-flex;align-items:center;gap:9px;padding:8px 14px;border:1px solid rgba(255,255,255,.25);border-radius:30px;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:#fff}
    .rccms-page .rccms-kicker:before{content:"";width:7px;height:7px;border-radius:50%;background:var(--rccms-accent)}
    .rccms-page .rccms-hero h1{color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800;margin:22px 0 18px}
    .rccms-page .rccms-hero p{color:rgba(255,255,255,.82);font-size:17px;line-height:1.8;max-width:660px}
    .rccms-page .rccms-btn{display:inline-flex;align-items:center;gap:10px;padding:14px 24px;border-radius:6px;background:var(--rccms-accent);color:#172b40;font-weight:700;text-decoration:none;transition:.25s}
    .rccms-page .rccms-btn:hover{transform:translateY(-3px);background:#ffc34d;color:#172b40}
    .rccms-page .rccms-section{padding:85px 0}
    .rccms-page .rccms-eyebrow{color:#c28a1e;font-size:13px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;margin-bottom:12px}
    .rccms-page .rccms-heading{color:#173b61;font-size:clamp(28px,3vw,40px);font-weight:800;line-height:1.2;margin-bottom:18px}
    .rccms-page .rccms-lead{color:#64748b;line-height:1.8;font-size:16px}
    .rccms-page .rccms-visual{min-height:330px;border-radius:18px;background:linear-gradient(145deg,#eaf2fa,#dce9f5);display:flex;align-items:center;justify-content:center;padding:28px;position:relative;overflow:hidden}
    .rccms-page .rccms-visual:before,.rccms-page .rccms-visual:after{content:"";position:absolute;border-radius:50%;background:rgba(23,75,131,.06)}
    .rccms-page .rccms-visual:before{width:260px;height:260px;right:-70px;top:-70px}
    .rccms-page .rccms-visual:after{width:180px;height:180px;left:-60px;bottom:-80px}
    .rccms-page .rccms-visual-inner{position:relative;z-index:1;text-align:center;color:#174b83}
    .rccms-page .rccms-visual-inner i{font-size:100px;display:block;margin-bottom:12px}
    .rccms-page .rccms-visual-inner strong{display:block;font-size:19px}
    .rccms-page .rccms-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:14px;background:#fff;transition:.3s}
    .rccms-page .rccms-card:hover{transform:translateY(-6px);box-shadow:0 18px 40px rgba(25,55,88,.09);border-color:#d4e2f0}
    .rccms-page .rccms-card-icon{width:54px;height:54px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:#edf4fb;color:#174b83;font-size:25px;margin-bottom:20px}
    .rccms-page .rccms-card h3{color:#173b61;font-size:19px;font-weight:750;margin-bottom:10px}
    .rccms-page .rccms-card p{color:#68788a;line-height:1.7;margin:0}
    .rccms-page .rccms-band{background:#f3f7fb}
    .rccms-page .rccms-step{display:flex;gap:18px;align-items:flex-start;padding:22px 0;border-bottom:1px solid #e8edf3}
    .rccms-page .rccms-step:last-child{border-bottom:0}
    .rccms-page .rccms-step-no{flex:0 0 42px;width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#174b83;color:#fff;font-weight:800}
    .rccms-page .rccms-step h3{color:#173b61;font-size:18px;font-weight:750;margin:0 0 6px}
    .rccms-page .rccms-step p{color:#68788a;line-height:1.7;margin:0}
    .rccms-page .rccms-cta{padding:55px;border-radius:18px;background:linear-gradient(110deg,#12365c,#1d5b91);color:#fff;display:flex;align-items:center;justify-content:space-between;gap:25px}
    .rccms-page .rccms-cta h2{color:#fff;font-size:clamp(25px,3vw,34px);font-weight:800;margin:0 0 10px}
    .rccms-page .rccms-cta p{color:rgba(255,255,255,.8);margin:0;line-height:1.7}
    @media(max-width:767px){.rccms-page .rccms-hero{padding:70px 0}.rccms-page .rccms-section{padding:60px 0}.rccms-page .rccms-cta{padding:30px;display:block}.rccms-page .rccms-cta .rccms-btn{margin-top:22px}}
</style>

<div class="rccms-page">
    <section class="rccms-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-8">
                    <span class="rccms-kicker">Railway Colony Management Solution</span>
                    <h1>Railway Colony Complaint Management System (RCCMS)</h1>
                    <p>A centralized digital platform to register, assign, track and resolve railway colony complaints. RCCMS helps residents and management teams coordinate service requests and monitor complaint status through a transparent workflow.</p>
                    <a href="{{ url('/contact') }}" class="rccms-btn">Talk to Our Team <i class="ph ph-arrow-up-right"></i></a>
                </div>
                <div class="col-lg-4 d-none d-lg-block">
                    <div class="rccms-visual" style="min-height:290px;background:rgba(255,255,255,.96)">
                        <div class="rccms-visual-inner">
                            <i class="ph ph-buildings"></i>
                            <strong>Railway Colony Services</strong>
                            <span class="d-block mt-2 text-secondary">Complaint Management Platform</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rccms-section">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="rccms-eyebrow">About RCCMS</div>
                    <h2 class="rccms-heading">A smarter way to manage colony complaints</h2>
                    <p class="rccms-lead">Railway Colony Complaint Management System (RCCMS) digitizes the complaint-handling process for railway residential colonies. Residents can submit service requests while the concerned teams can review, assign and update complaints through a structured process.</p>
                    <p class="rccms-lead mb-0">The system provides a common view of complaint progress, helping improve coordination, accountability and service monitoring.</p>
                </div>
                <div class="col-lg-6">
                    <div class="rccms-visual">
                        <div class="rccms-visual-inner">
                            <i class="ph ph-house-line"></i>
                            <strong>Colony Complaint Dashboard</strong>
                            <span class="d-block mt-2 text-secondary">Register • Assign • Track • Resolve</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rccms-section rccms-band">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width:760px">
                <div class="rccms-eyebrow">Key Features</div>
                <h2 class="rccms-heading">Complete complaint lifecycle management</h2>
                <p class="rccms-lead">Manage colony service requests with a clear and organized digital workflow.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="rccms-card"><div class="rccms-card-icon"><i class="ph ph-note-pencil"></i></div><h3>Online Complaint Registration</h3><p>Provide a digital interface to submit complaints with relevant details and supporting information.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="rccms-card"><div class="rccms-card-icon"><i class="ph ph-list-checks"></i></div><h3>Complaint Categorization</h3><p>Organize requests by service category, location and complaint type for easier handling.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="rccms-card"><div class="rccms-card-icon"><i class="ph ph-user-gear"></i></div><h3>Assignment to Teams</h3><p>Route complaints to the concerned department or responsible service team.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="rccms-card"><div class="rccms-card-icon"><i class="ph ph-map-pin"></i></div><h3>Location-wise Tracking</h3><p>View and organize complaints based on colony, block, quarter or other configured locations.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="rccms-card"><div class="rccms-card-icon"><i class="ph ph-arrows-clockwise"></i></div><h3>Status Updates</h3><p>Track complaint progress through configured stages from registration to resolution.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="rccms-card"><div class="rccms-card-icon"><i class="ph ph-chart-bar"></i></div><h3>Reports & Dashboard</h3><p>Review complaint volumes, pending requests, completed work and service activity.</p></div></div>
            </div>
        </div>
    </section>

    <section class="rccms-section">
        <div class="container">
            <div class="row gy-5 align-items-center">
                <div class="col-lg-5">
                    <div class="rccms-eyebrow">How It Works</div>
                    <h2 class="rccms-heading">A transparent process from complaint to resolution</h2>
                    <p class="rccms-lead">A structured workflow helps residents and service teams stay informed at every stage of complaint handling.</p>
                </div>
                <div class="col-lg-7">
                    <div class="rccms-step"><div class="rccms-step-no">01</div><div><h3>Register Complaint</h3><p>Resident submits a complaint with its category, location and description.</p></div></div>
                    <div class="rccms-step"><div class="rccms-step-no">02</div><div><h3>Review & Assign</h3><p>Authorized staff reviews the request and assigns it to the concerned team.</p></div></div>
                    <div class="rccms-step"><div class="rccms-step-no">03</div><div><h3>Work & Update Status</h3><p>The assigned team works on the complaint and updates its progress.</p></div></div>
                    <div class="rccms-step"><div class="rccms-step-no">04</div><div><h3>Resolve & Review</h3><p>Resolution details are recorded and the complaint is available for review and reporting.</p></div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="rccms-section rccms-band">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width:740px">
                <div class="rccms-eyebrow">Benefits</div>
                <h2 class="rccms-heading">Improving railway colony service coordination</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3"><div class="rccms-card"><div class="rccms-card-icon"><i class="ph ph-eye"></i></div><h3>Better Visibility</h3><p>Get a clearer view of registered, pending and resolved complaints.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="rccms-card"><div class="rccms-card-icon"><i class="ph ph-users-three"></i></div><h3>Team Coordination</h3><p>Connect residents, administrators and service teams through one workflow.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="rccms-card"><div class="rccms-card-icon"><i class="ph ph-clock-countdown"></i></div><h3>Timely Follow-up</h3><p>Make it easier to identify pending requests and follow up on progress.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="rccms-card"><div class="rccms-card-icon"><i class="ph ph-files"></i></div><h3>Organized Records</h3><p>Maintain complaint history and reports for operational review.</p></div></div>
            </div>
        </div>
    </section>

    <section class="rccms-section">
        <div class="container">
            <div class="rccms-cta">
                <div><h2>Make railway colony complaint handling more organized</h2><p>Connect with Softmech Solutions to discuss the Railway Colony Complaint Management System.</p></div>
                <a href="{{ url('/contact') }}" class="rccms-btn">Contact Us <i class="ph ph-arrow-right"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
