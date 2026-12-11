@extends('layouts.app')

@section('title', 'Station Area Cleaning (SAC) | Softmech Solutions')

@section('content')
<style>
    .sac-page{--sac-blue:#174b8c;--sac-teal:#078b83;--sac-ink:#172b4d;--sac-muted:#66758a;color:var(--sac-ink)}
    .sac-hero{position:relative;overflow:hidden;padding:100px 0 85px;background:linear-gradient(120deg,#092d59 0%,#174b8c 58%,#087f83 100%);color:#fff}
    .sac-hero:before,.sac-hero:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.14);border-radius:50%;pointer-events:none}
    .sac-hero:before{width:520px;height:520px;right:-120px;top:-270px}.sac-hero:after{width:350px;height:350px;right:70px;bottom:-260px}
    .sac-hero .eyebrow{display:inline-flex;align-items:center;gap:9px;padding:8px 15px;border:1px solid rgba(255,255,255,.28);border-radius:30px;background:rgba(255,255,255,.09);font-size:13px;font-weight:700;letter-spacing:.5px}
    .sac-hero h1{max-width:760px;margin:22px 0 18px;color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800}
    .sac-hero p{max-width:680px;color:rgba(255,255,255,.83);font-size:17px;line-height:1.8}
    .sac-visual{min-height:310px;display:flex;align-items:center;justify-content:center}
    .sac-visual-card{width:min(100%,390px);padding:24px;border:1px solid rgba(255,255,255,.28);border-radius:25px;background:rgba(255,255,255,.12);box-shadow:0 25px 70px rgba(0,0,0,.22);backdrop-filter:blur(10px)}
    .sac-visual-card .status{display:flex;justify-content:space-between;align-items:center;color:#fff;font-weight:700;margin-bottom:18px}
    .sac-task{padding:16px;margin:10px 0;border-radius:14px;background:#fff;color:#17365f}
    .sac-task small{display:block;color:#708198;margin-bottom:5px}.sac-task strong{font-size:18px}
    .sac-section{padding:82px 0}.sac-section.soft{background:#f4f8fc}
    .sac-kicker{color:var(--sac-teal);font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}
    .sac-heading{max-width:760px;margin:10px auto 14px;color:var(--sac-ink);font-size:clamp(28px,3.5vw,42px);font-weight:800;line-height:1.2}
    .sac-desc{max-width:760px;margin:0 auto;color:var(--sac-muted);line-height:1.8}
    .sac-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:18px;background:#fff;transition:.25s ease}
    .sac-card:hover{transform:translateY(-6px);border-color:#b8d8e7;box-shadow:0 18px 42px rgba(20,58,94,.09)}
    .sac-icon{width:54px;height:54px;display:grid;place-items:center;margin-bottom:19px;border-radius:15px;background:#eaf5f7;color:var(--sac-teal);font-size:25px}
    .sac-card h3{margin-bottom:10px;font-size:19px;font-weight:750}.sac-card p{margin:0;color:var(--sac-muted);font-size:14px;line-height:1.75}
    .sac-step{display:flex;gap:16px;padding:21px 0;border-bottom:1px solid #e8eef4}.sac-step:last-child{border:0}
    .sac-step-no{flex:0 0 42px;width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:#eaf5f7;color:var(--sac-teal);font-weight:800}
    .sac-step h3{font-size:18px;font-weight:750;margin:0 0 6px}.sac-step p{margin:0;color:var(--sac-muted);font-size:14px;line-height:1.7}
    .sac-highlight{padding:34px;border-radius:22px;background:linear-gradient(135deg,#103d70,#087f83);color:#fff}
    .sac-highlight h2{color:#fff;font-weight:800}.sac-highlight p{color:rgba(255,255,255,.82);line-height:1.8}
    .sac-check{display:flex;gap:10px;margin:13px 0;color:inherit}.sac-check i{color:#39d1b7;margin-top:3px}
    .sac-cta{padding:62px 25px;border-radius:24px;background:#edf5fa;text-align:center}.sac-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--sac-ink)}.sac-cta p{max-width:680px;margin:12px auto 25px;color:var(--sac-muted);line-height:1.8}
    @media(max-width:767px){.sac-hero{padding:70px 0 55px}.sac-visual{margin-top:30px;min-height:auto}.sac-section{padding:58px 0}.sac-highlight{padding:25px}}
</style>

<div class="sac-page">
    <section class="sac-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="eyebrow"><i class="ph ph-train"></i> RAILWAY STATION MANAGEMENT</span>
                    <h1>Station Area Cleaning (SAC)</h1>
                    <p>Bring station cleaning activities into a structured digital workflow. Monitor cleaning tasks, record inspections and review service performance across station areas with improved operational visibility.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg">Request a Demo <i class="ph ph-arrow-up-right ms-2"></i></a>
                        <a href="#sac-features" class="btn btn-outline-light btn-lg">Explore Features</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="sac-visual">
                        <div class="sac-visual-card">
                            <div class="status"><span><i class="ph ph-buildings me-2"></i>SAC Operations</span><i class="ph ph-clipboard-text"></i></div>
                            <div class="sac-task"><small>Station Cleaning</small><strong>Area-wise Work Records</strong></div>
                            <div class="sac-task d-flex justify-content-between align-items-center"><span><i class="ph ph-check-circle text-success me-2"></i>Task Updates</span><strong class="text-success">Tracked</strong></div>
                            <div class="sac-task d-flex justify-content-between align-items-center"><span><i class="ph ph-magnifying-glass me-2"></i>Inspection</span><strong>Recorded</strong></div>
                            <div class="sac-task d-flex justify-content-between align-items-center"><span><i class="ph ph-chart-line-up me-2"></i>Reports</span><strong>Available</strong></div>
                            <small class="text-white-50">Illustrative application preview</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sac-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="sac-kicker">Digital station cleaning</span>
                <h2 class="sac-heading">Organise and monitor station area cleaning activities</h2>
                <p class="sac-desc">SAC supports digital recording and review of cleaning activities across station premises, helping concerned teams maintain clearer records and monitor day-to-day work.</p>
            </div>
            <div class="row g-4" id="sac-features">
                @php
                    $sacFeatures = [
                        ['ph-map-trifold','Area-wise Cleaning Records','Maintain cleaning activity records for different station areas and locations.'],
                        ['ph-list-checks','Task Assignment & Tracking','Organise cleaning tasks and review their completion status.'],
                        ['ph-users-three','Staff Coordination','Keep workforce-related activity information organised for operational teams.'],
                        ['ph-magnifying-glass','Inspection & Verification','Record inspection observations and support supervisory review.'],
                        ['ph-warning-circle','Issue Management','Document cleaning-related issues and follow-up actions.'],
                        ['ph-camera','Photo-based Updates','Attach visual updates to activity records wherever supported.'],
                        ['ph-chart-bar','Reports & Monitoring','Review recorded activities and operational performance through reports.'],
                        ['ph-device-mobile','Digital Accessibility','Access relevant station cleaning information through supported devices.'],
                    ];
                @endphp
                @foreach($sacFeatures as $feature)
                    <div class="col-md-6 col-lg-3">
                        <div class="sac-card">
                            <div class="sac-icon"><i class="ph {{ $feature[0] }}"></i></div>
                            <h3>{{ $feature[1] }}</h3>
                            <p>{{ $feature[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sac-section soft">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="sac-kicker">How it works</span>
                    <h2 class="sac-heading" style="margin-left:0">A clear workflow for station cleaning management</h2>
                    <p class="sac-desc" style="margin-left:0">Bring task planning, field updates, inspections and reporting into an organised process.</p>
                    <div class="sac-step"><span class="sac-step-no">01</span><div><h3>Define Station Areas</h3><p>Organise the station premises into relevant cleaning areas and work zones.</p></div></div>
                    <div class="sac-step"><span class="sac-step-no">02</span><div><h3>Assign Cleaning Tasks</h3><p>Record work requirements and coordinate tasks with the responsible teams.</p></div></div>
                    <div class="sac-step"><span class="sac-step-no">03</span><div><h3>Update & Inspect</h3><p>Enter activity updates and record inspection observations for review.</p></div></div>
                    <div class="sac-step"><span class="sac-step-no">04</span><div><h3>Review Reports</h3><p>Use consolidated records to understand work progress and operational status.</p></div></div>
                </div>
                <div class="col-lg-7">
                    <div class="sac-highlight">
                        <span class="text-uppercase fw-bold small" style="letter-spacing:1.5px">Operational benefits</span>
                        <h2 class="mt-3 mb-3">Better visibility across station cleaning operations</h2>
                        <p>Digital records help teams coordinate field activities, review inspections and access cleaning information in a consistent format.</p>
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="sac-check"><i class="ph-fill ph-check-circle"></i><span>Area-wise activity records</span></div>
                                <div class="sac-check"><i class="ph-fill ph-check-circle"></i><span>Task progress visibility</span></div>
                                <div class="sac-check"><i class="ph-fill ph-check-circle"></i><span>Inspection documentation</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="sac-check"><i class="ph-fill ph-check-circle"></i><span>Workforce coordination</span></div>
                                <div class="sac-check"><i class="ph-fill ph-check-circle"></i><span>Issue follow-up records</span></div>
                                <div class="sac-check"><i class="ph-fill ph-check-circle"></i><span>Consolidated reporting</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sac-section">
        <div class="container">
            <div class="sac-cta">
                <span class="sac-kicker">Softmech Solutions</span>
                <h2>Digitise your station area cleaning operations</h2>
                <p>Connect with our team to discuss your station cleaning workflow and application requirements.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">Contact Our Team <i class="ph ph-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
