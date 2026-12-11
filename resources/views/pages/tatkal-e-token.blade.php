@extends('layouts.app')

@section('title', 'E-Token System for Tatkal Ticket | Softmech Solutions')

@section('content')
<style>
    .tatkal-page{--tatkal-primary:#174b83;--tatkal-accent:#e8a629;color:#26364a}
    .tatkal-page .tatkal-hero{position:relative;overflow:hidden;padding:100px 0;background:linear-gradient(115deg,#102f52 0%,#174b83 58%,#23659b 100%);color:#fff}
    .tatkal-page .tatkal-hero:after{content:"";position:absolute;width:420px;height:420px;border:1px solid rgba(255,255,255,.14);border-radius:50%;right:-110px;top:-150px;box-shadow:0 0 0 45px rgba(255,255,255,.035),0 0 0 90px rgba(255,255,255,.025)}
    .tatkal-page .tatkal-kicker{display:inline-flex;align-items:center;gap:9px;padding:8px 14px;border:1px solid rgba(255,255,255,.25);border-radius:30px;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:#fff}
    .tatkal-page .tatkal-kicker:before{content:"";width:7px;height:7px;border-radius:50%;background:var(--tatkal-accent)}
    .tatkal-page .tatkal-hero h1{color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800;margin:22px 0 18px}
    .tatkal-page .tatkal-hero p{color:rgba(255,255,255,.82);font-size:17px;line-height:1.8;max-width:660px}
    .tatkal-page .tatkal-btn{display:inline-flex;align-items:center;gap:10px;padding:14px 24px;border-radius:6px;background:var(--tatkal-accent);color:#172b40;font-weight:700;text-decoration:none;transition:.25s}
    .tatkal-page .tatkal-btn:hover{transform:translateY(-3px);background:#ffc34d;color:#172b40}
    .tatkal-page .tatkal-section{padding:85px 0}
    .tatkal-page .tatkal-eyebrow{color:#c28a1e;font-size:13px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;margin-bottom:12px}
    .tatkal-page .tatkal-heading{color:#173b61;font-size:clamp(28px,3vw,40px);font-weight:800;line-height:1.2;margin-bottom:18px}
    .tatkal-page .tatkal-lead{color:#64748b;line-height:1.8;font-size:16px}
    .tatkal-page .tatkal-band{background:#f3f7fb}
    .tatkal-page .tatkal-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:14px;background:#fff;transition:.3s}
    .tatkal-page .tatkal-card:hover{transform:translateY(-6px);box-shadow:0 18px 40px rgba(25,55,88,.09);border-color:#d4e2f0}
    .tatkal-page .tatkal-icon{width:54px;height:54px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:#edf4fb;color:#174b83;font-size:25px;margin-bottom:20px}
    .tatkal-page .tatkal-card h3{color:#173b61;font-size:19px;font-weight:750;margin-bottom:10px}
    .tatkal-page .tatkal-card p{color:#68788a;line-height:1.7;margin:0}
    .tatkal-page .tatkal-preview{max-width:430px;margin:auto;background:#fff;border:1px solid #e2eaf2;border-radius:18px;padding:24px;box-shadow:0 20px 55px rgba(10,35,65,.15);color:#243b53;position:relative;z-index:1}
    .tatkal-page .tatkal-preview-head{display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #edf1f5;padding-bottom:16px;margin-bottom:18px}
    .tatkal-page .tatkal-preview-head strong{color:#173b61}
    .tatkal-page .tatkal-status{font-size:11px;font-weight:800;color:#18794e;background:#e8f7ef;padding:6px 9px;border-radius:20px}
    .tatkal-page .tatkal-token{background:#f1f6fb;border:1px dashed #9bb5ce;border-radius:12px;padding:18px;text-align:center;margin:15px 0}
    .tatkal-page .tatkal-token small{display:block;color:#68788a;font-size:11px;letter-spacing:.1em;text-transform:uppercase}
    .tatkal-page .tatkal-token b{display:block;color:#174b83;font-size:32px;letter-spacing:3px;margin:5px 0}
    .tatkal-page .tatkal-progress{height:7px;border-radius:10px;background:#e8eef5;overflow:hidden;margin-top:8px}
    .tatkal-page .tatkal-progress span{display:block;width:68%;height:100%;background:#e8a629;border-radius:10px}
    .tatkal-page .tatkal-step{display:flex;gap:18px;align-items:flex-start;padding:22px 0;border-bottom:1px solid #e8edf3}
    .tatkal-page .tatkal-step:last-child{border-bottom:0}
    .tatkal-page .tatkal-step-no{flex:0 0 42px;width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#174b83;color:#fff;font-weight:800}
    .tatkal-page .tatkal-step h3{color:#173b61;font-size:18px;font-weight:750;margin:0 0 6px}
    .tatkal-page .tatkal-step p{color:#68788a;line-height:1.7;margin:0}
    .tatkal-page .tatkal-cta{padding:55px;border-radius:18px;background:linear-gradient(110deg,#12365c,#1d5b91);color:#fff;display:flex;align-items:center;justify-content:space-between;gap:25px}
    .tatkal-page .tatkal-cta h2{color:#fff;font-size:clamp(25px,3vw,34px);font-weight:800;margin:0 0 10px}
    .tatkal-page .tatkal-cta p{color:rgba(255,255,255,.8);margin:0;line-height:1.7}
    @media(max-width:767px){.tatkal-page .tatkal-hero{padding:70px 0}.tatkal-page .tatkal-section{padding:60px 0}.tatkal-page .tatkal-cta{padding:30px;display:block}.tatkal-page .tatkal-cta .tatkal-btn{margin-top:22px}}
</style>

<div class="tatkal-page">
    <section class="tatkal-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="tatkal-kicker">Railway Passenger Service Solution</span>
                    <h1>E-Token System for Tatkal Ticket</h1>
                    <p>A digital token-based queue management solution designed to organize passenger requests at railway reservation counters during Tatkal booking hours. Manage token issuance, queue sequence and counter activity through a structured workflow.</p>
                    <a href="{{ url('/contact') }}" class="tatkal-btn">Talk to Our Team <i class="ph ph-arrow-up-right"></i></a>
                </div>
                <div class="col-lg-5">
                    <div class="tatkal-preview">
                        <div class="tatkal-preview-head"><strong><i class="ph ph-ticket me-2"></i> E-Token Queue</strong><span class="tatkal-status">Illustrative Preview</span></div>
                        <div class="d-flex justify-content-between small text-secondary"><span>Booking Counter</span><b class="text-dark">Counter 02</b></div>
                        <div class="tatkal-token"><small>Sample Token Number</small><b>T-024</b><span class="small text-secondary">Please wait for your turn</span></div>
                        <div class="d-flex justify-content-between small"><span class="text-secondary">Queue progress</span><b>Illustrative</b></div>
                        <div class="tatkal-progress"><span></span></div>
                        <div class="d-flex justify-content-between mt-3 small"><span class="text-secondary">Queue status</span><b class="text-primary">In Queue</b></div>
                        <p class="small text-secondary mt-3 mb-0">Sample interface for demonstration. Token values and queue status are not live.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tatkal-section">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="tatkal-eyebrow">About E-Token System</div>
                    <h2 class="tatkal-heading">Organized passenger queues for Tatkal reservation counters</h2>
                    <p class="tatkal-lead">The E-Token System is intended to help manage passenger queues at designated railway reservation locations. Passengers can be issued a token, and counter staff can call tokens in sequence according to the configured process.</p>
                    <p class="tatkal-lead mb-0">A digital queue record can help reduce confusion around turn order and provide staff with a clearer view of token activity during busy booking periods.</p>
                </div>
                <div class="col-lg-6">
                    <div class="p-4 p-md-5 rounded-4" style="background:linear-gradient(145deg,#eaf2fa,#dce9f5)">
                        <div class="text-center text-primary"><i class="ph ph-users-three" style="font-size:90px"></i><h3 class="mt-3 fw-bold" style="color:#173b61">Smart Queue Management</h3><p class="text-secondary mb-0">Token issue • Queue sequence • Counter calling</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tatkal-section tatkal-band">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width:760px">
                <div class="tatkal-eyebrow">Key Features</div>
                <h2 class="tatkal-heading">Digital tools for a smoother counter queue</h2>
                <p class="tatkal-lead">A centralized interface to support token handling and queue visibility.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="tatkal-card"><div class="tatkal-icon"><i class="ph ph-ticket"></i></div><h3>Digital Token Generation</h3><p>Generate a unique queue token for each passenger or booking request as configured.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="tatkal-card"><div class="tatkal-icon"><i class="ph ph-list-numbers"></i></div><h3>Queue Sequence Management</h3><p>Maintain token order and provide staff with a structured view of the waiting queue.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="tatkal-card"><div class="tatkal-icon"><i class="ph ph-megaphone"></i></div><h3>Token Calling Display</h3><p>Display or announce the token currently being served, subject to the deployed setup.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="tatkal-card"><div class="tatkal-icon"><i class="ph ph-monitor"></i></div><h3>Counter-wise Management</h3><p>View token activity for configured reservation counters and service desks.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="tatkal-card"><div class="tatkal-icon"><i class="ph ph-clock-counter-clockwise"></i></div><h3>Queue Status Tracking</h3><p>Track waiting, called, served or other configured token statuses.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="tatkal-card"><div class="tatkal-icon"><i class="ph ph-chart-bar"></i></div><h3>Reports & Activity Logs</h3><p>Review token issuance and counter activity through available reports and records.</p></div></div>
            </div>
        </div>
    </section>

    <section class="tatkal-section">
        <div class="container">
            <div class="row gy-5 align-items-center">
                <div class="col-lg-5">
                    <div class="tatkal-eyebrow">How It Works</div>
                    <h2 class="tatkal-heading">A simple token-based queue workflow</h2>
                    <p class="tatkal-lead">The process can be configured to match the operating procedure of the railway reservation location.</p>
                </div>
                <div class="col-lg-7">
                    <div class="tatkal-step"><div class="tatkal-step-no">01</div><div><h3>Passenger Registration</h3><p>Passenger details or request information are entered as required by the local process.</p></div></div>
                    <div class="tatkal-step"><div class="tatkal-step-no">02</div><div><h3>Token Generation</h3><p>The system issues a token and adds it to the configured queue.</p></div></div>
                    <div class="tatkal-step"><div class="tatkal-step-no">03</div><div><h3>Token Calling</h3><p>Counter staff calls the next token and updates its service status.</p></div></div>
                    <div class="tatkal-step"><div class="tatkal-step-no">04</div><div><h3>Queue Closure & Reporting</h3><p>Token activity is recorded for operational review and reporting.</p></div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="tatkal-section tatkal-band">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width:740px">
                <div class="tatkal-eyebrow">Operational Benefits</div>
                <h2 class="tatkal-heading">More clarity during high-demand booking hours</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3"><div class="tatkal-card"><div class="tatkal-icon"><i class="ph ph-arrows-down-up"></i></div><h3>Orderly Queue</h3><p>Help maintain a visible and organized sequence for waiting passengers.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="tatkal-card"><div class="tatkal-icon"><i class="ph ph-eye"></i></div><h3>Queue Visibility</h3><p>Give staff a quick view of token and counter status.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="tatkal-card"><div class="tatkal-icon"><i class="ph ph-clipboard-text"></i></div><h3>Digital Records</h3><p>Maintain token activity records for reference and review.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="tatkal-card"><div class="tatkal-icon"><i class="ph ph-users"></i></div><h3>Staff Coordination</h3><p>Support coordination between token desk and reservation counters.</p></div></div>
            </div>
        </div>
    </section>

    <section class="tatkal-section">
        <div class="container">
            <div class="tatkal-cta">
                <div><h2>Looking to organize Tatkal counter queues?</h2><p>Connect with Softmech Solutions to discuss an E-Token queue management solution for your railway location.</p></div>
                <a href="{{ url('/contact') }}" class="tatkal-btn">Contact Us <i class="ph ph-arrow-right"></i></a>
            </div>
            <p class="small text-secondary mt-3 mb-0">Note: This page describes a queue/token management concept. It does not represent an IRCTC booking service, guarantee Tatkal tickets, or bypass official railway reservation rules. Final features depend on approved requirements and deployment.</p>
        </div>
    </section>
</div>
@endsection
