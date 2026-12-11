@extends('layouts.app')

@section('title', 'Mechanized Coach Cleaning (MCC) | Softmech Solutions')

@section('content')
<style>
    .mcc-page{--mcc-blue:#174b8c;--mcc-teal:#078b83;--mcc-ink:#172b4d;--mcc-muted:#66758a;color:var(--mcc-ink)}
    .mcc-hero{position:relative;overflow:hidden;padding:100px 0 85px;background:linear-gradient(120deg,#092d59 0%,#174b8c 58%,#087f83 100%);color:#fff}
    .mcc-hero:before,.mcc-hero:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.14);border-radius:50%;pointer-events:none}
    .mcc-hero:before{width:520px;height:520px;right:-120px;top:-270px}.mcc-hero:after{width:350px;height:350px;right:70px;bottom:-260px}
    .mcc-hero .eyebrow{display:inline-flex;align-items:center;gap:9px;padding:8px 15px;border:1px solid rgba(255,255,255,.28);border-radius:30px;background:rgba(255,255,255,.09);font-size:13px;font-weight:700;letter-spacing:.5px}
    .mcc-hero h1{max-width:760px;margin:22px 0 18px;color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800}
    .mcc-hero p{max-width:680px;color:rgba(255,255,255,.83);font-size:17px;line-height:1.8}
    .mcc-visual{min-height:310px;display:flex;align-items:center;justify-content:center}
    .mcc-visual-card{width:min(100%,390px);padding:24px;border:1px solid rgba(255,255,255,.28);border-radius:25px;background:rgba(255,255,255,.12);box-shadow:0 25px 70px rgba(0,0,0,.22);backdrop-filter:blur(10px)}
    .mcc-visual-card .status{display:flex;justify-content:space-between;align-items:center;color:#fff;font-weight:700;margin-bottom:18px}
    .mcc-task{padding:16px;margin:10px 0;border-radius:14px;background:#fff;color:#17365f}
    .mcc-task small{display:block;color:#708198;margin-bottom:5px}
    .mcc-task strong{font-size:18px}
    .mcc-section{padding:82px 0}.mcc-section.soft{background:#f4f8fc}
    .mcc-kicker{color:var(--mcc-teal);font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}
    .mcc-heading{max-width:760px;margin:10px auto 14px;color:var(--mcc-ink);font-size:clamp(28px,3.5vw,42px);font-weight:800;line-height:1.2}
    .mcc-desc{max-width:760px;margin:0 auto;color:var(--mcc-muted);line-height:1.8}
    .mcc-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:18px;background:#fff;transition:.25s ease}
    .mcc-card:hover{transform:translateY(-6px);border-color:#b8d8e7;box-shadow:0 18px 42px rgba(20,58,94,.09)}
    .mcc-icon{width:54px;height:54px;display:grid;place-items:center;margin-bottom:19px;border-radius:15px;background:#eaf5f7;color:var(--mcc-teal);font-size:25px}
    .mcc-card h3{margin-bottom:10px;font-size:19px;font-weight:750}.mcc-card p{margin:0;color:var(--mcc-muted);font-size:14px;line-height:1.75}
    .mcc-step{display:flex;gap:16px;padding:21px 0;border-bottom:1px solid #e8eef4}.mcc-step:last-child{border:0}
    .mcc-step-no{flex:0 0 42px;width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:#eaf5f7;color:var(--mcc-teal);font-weight:800}
    .mcc-step h3{font-size:18px;font-weight:750;margin:0 0 6px}.mcc-step p{margin:0;color:var(--mcc-muted);font-size:14px;line-height:1.7}
    .mcc-highlight{padding:34px;border-radius:22px;background:linear-gradient(135deg,#103d70,#087f83);color:#fff}
    .mcc-highlight h2{color:#fff;font-weight:800}.mcc-highlight p{color:rgba(255,255,255,.82);line-height:1.8}
    .mcc-check{display:flex;gap:10px;margin:13px 0;color:inherit}.mcc-check i{color:#39d1b7;margin-top:3px}
    .mcc-cta{padding:62px 25px;border-radius:24px;background:#edf5fa;text-align:center}.mcc-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--mcc-ink)}.mcc-cta p{max-width:680px;margin:12px auto 25px;color:var(--mcc-muted);line-height:1.8}
    @media(max-width:767px){.mcc-hero{padding:70px 0 55px}.mcc-visual{margin-top:30px;min-height:auto}.mcc-section{padding:58px 0}.mcc-highlight{padding:25px}}
</style>

<div class="mcc-page">
    <section class="mcc-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="eyebrow"><i class="ph ph-train"></i> RAILWAY CLEANING MANAGEMENT</span>
                    <h1>Mechanized Coach Cleaning (MCC)</h1>
                    <p>Support efficient railway coach cleaning operations with a digital platform to record cleaning activities, monitor work progress and improve operational visibility at railway premises.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg">Request a Demo <i class="ph ph-arrow-up-right ms-2"></i></a>
                        <a href="#mcc-features" class="btn btn-outline-light btn-lg">Explore Features</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="mcc-visual">
                        <div class="mcc-visual-card">
                            <div class="status"><span><i class="ph ph-train me-2"></i>MCC Operations</span><i class="ph ph-clipboard-text"></i></div>
                            <div class="mcc-task"><small>Cleaning Activity</small><strong>Coach-wise Work Records</strong></div>
                            <div class="mcc-task d-flex justify-content-between align-items-center"><span><i class="ph ph-check-circle text-success me-2"></i>Task Updates</span><strong class="text-success">Tracked</strong></div>
                            <div class="mcc-task d-flex justify-content-between align-items-center"><span><i class="ph ph-users me-2"></i>Workforce</span><strong>Monitored</strong></div>
                            <div class="mcc-task d-flex justify-content-between align-items-center"><span><i class="ph ph-chart-line-up me-2"></i>Reports</span><strong>Available</strong></div>
                            <small class="text-white-50">Illustrative application preview</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mcc-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="mcc-kicker">Digital cleaning operations</span>
                <h2 class="mcc-heading">Bring better visibility to mechanized coach cleaning</h2>
                <p class="mcc-desc">MCC helps organise cleaning activity information in a structured digital workflow, giving teams a clearer view of work records, task progress and operational reporting.</p>
            </div>
            <div class="row g-4" id="mcc-features">
                @php
                    $mccFeatures = [
                        ['ph-clipboard-text','Digital Work Records','Maintain coach-wise cleaning activity records in a structured digital format.'],
                        ['ph-list-checks','Task Monitoring','Track assigned cleaning activities and review their progress.'],
                        ['ph-users-three','Workforce Coordination','Organise staff-related information to support day-to-day operations.'],
                        ['ph-map-pin-line','Location-based Records','Use location details where enabled to support activity verification.'],
                        ['ph-magnifying-glass','Inspection & Review','Record observations and support supervisory review of cleaning work.'],
                        ['ph-chart-bar','Reports & Insights','Access organised operational information for reporting and analysis.'],
                        ['ph-bell-ringing','Issue Tracking','Document operational issues and follow-up actions for review.'],
                        ['ph-device-mobile','Digital Access','Provide convenient access to relevant operational information through supported devices.'],
                    ];
                @endphp
                @foreach($mccFeatures as $feature)
                    <div class="col-md-6 col-lg-3">
                        <div class="mcc-card">
                            <div class="mcc-icon"><i class="ph {{ $feature[0] }}"></i></div>
                            <h3>{{ $feature[1] }}</h3>
                            <p>{{ $feature[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mcc-section soft">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="mcc-kicker">How it works</span>
                    <h2 class="mcc-heading" style="margin-left:0">A structured process from task assignment to reporting</h2>
                    <p class="mcc-desc" style="margin-left:0">Organise the flow of cleaning activities and make key information easier for the concerned teams to review.</p>
                    <div class="mcc-step"><span class="mcc-step-no">01</span><div><h3>Plan & Assign</h3><p>Organise cleaning tasks and communicate work requirements to the responsible team.</p></div></div>
                    <div class="mcc-step"><span class="mcc-step-no">02</span><div><h3>Record Activities</h3><p>Enter coach-wise cleaning activity details and related operational updates.</p></div></div>
                    <div class="mcc-step"><span class="mcc-step-no">03</span><div><h3>Monitor & Review</h3><p>Review progress, observations and recorded work through the application.</p></div></div>
                    <div class="mcc-step"><span class="mcc-step-no">04</span><div><h3>Generate Reports</h3><p>Use consolidated records to support operational reporting and decision-making.</p></div></div>
                </div>
                <div class="col-lg-7">
                    <div class="mcc-highlight">
                        <span class="text-uppercase fw-bold small" style="letter-spacing:1.5px">Operational benefits</span>
                        <h2 class="mt-3 mb-3">A more organised approach to coach cleaning</h2>
                        <p>Digitally maintained records can help teams coordinate activities, review service progress and access operational information more efficiently.</p>
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="mcc-check"><i class="ph-fill ph-check-circle"></i><span>Centralised cleaning records</span></div>
                                <div class="mcc-check"><i class="ph-fill ph-check-circle"></i><span>Improved task visibility</span></div>
                                <div class="mcc-check"><i class="ph-fill ph-check-circle"></i><span>Structured inspections</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mcc-check"><i class="ph-fill ph-check-circle"></i><span>Workforce coordination</span></div>
                                <div class="mcc-check"><i class="ph-fill ph-check-circle"></i><span>Accessible reports</span></div>
                                <div class="mcc-check"><i class="ph-fill ph-check-circle"></i><span>Better operational review</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mcc-section">
        <div class="container">
            <div class="mcc-cta">
                <span class="mcc-kicker">Softmech Solutions</span>
                <h2>Explore digital solutions for railway cleaning operations</h2>
                <p>Connect with our team to discuss your mechanized coach cleaning workflow and application requirements.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">Contact Our Team <i class="ph ph-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
