@extends('layouts.app')

@section('content')

<style>
.worker-track-page{--wt-navy:#102b55;--wt-blue:#1769aa;--wt-teal:#13a6a0;color:#26364a}
.worker-track-page .wt-hero{background:linear-gradient(115deg,#102b55 0%,#1769aa 58%,#13a6a0 100%);color:#fff;overflow:hidden;position:relative}
.worker-track-page .wt-kicker{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid rgba(255,255,255,.28);border-radius:50px;background:rgba(255,255,255,.1);font-size:13px;font-weight:600}
.worker-track-page .wt-title{font-size:clamp(34px,5vw,58px);line-height:1.12;font-weight:800;letter-spacing:-1.5px}
.worker-track-page .wt-lead{font-size:17px;line-height:1.8;color:rgba(255,255,255,.82);max-width:650px}
.worker-track-page .wt-visual{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.24);border-radius:22px;padding:22px;backdrop-filter:blur(8px)}
.worker-track-page .wt-map{min-height:290px;border-radius:16px;background-color:#eaf3f6;background-image:linear-gradient(30deg,transparent 48%,rgba(23,105,170,.12) 49%,rgba(23,105,170,.12) 51%,transparent 52%),linear-gradient(120deg,transparent 48%,rgba(19,166,160,.12) 49%,rgba(19,166,160,.12) 51%,transparent 52%);background-size:70px 70px;position:relative;overflow:hidden}
.worker-track-page .wt-map:before,.worker-track-page .wt-map:after{content:"";position:absolute;background:#fff;border-radius:50%;opacity:.75}
.worker-track-page .wt-map:before{width:170px;height:170px;left:18%;top:20%}
.worker-track-page .wt-map:after{width:115px;height:115px;right:12%;bottom:8%}
.worker-track-page .wt-pin{position:absolute;z-index:2;width:38px;height:38px;display:grid;place-items:center;border-radius:50% 50% 50% 4px;transform:rotate(-45deg);background:linear-gradient(135deg,#1769aa,#13a6a0);color:#fff;box-shadow:0 7px 18px rgba(16,43,85,.25)}
.worker-track-page .wt-pin i{transform:rotate(45deg);font-size:19px}
.worker-track-page .wt-pin.one{left:22%;top:28%}.worker-track-page .wt-pin.two{left:57%;top:52%}.worker-track-page .wt-pin.three{right:14%;top:20%}
.worker-track-page .wt-route{position:absolute;z-index:1;left:28%;top:39%;width:43%;height:27%;border-top:4px dashed #13a6a0;border-radius:50%;transform:rotate(14deg)}
.worker-track-page .wt-map-label{position:absolute;z-index:3;bottom:12px;left:12px;background:#fff;color:#17375f;border-radius:10px;padding:8px 12px;font-size:12px;font-weight:700;box-shadow:0 5px 15px rgba(16,43,85,.1)}
.worker-track-page .wt-panel{background:#fff;border:1px solid #e7edf4;border-radius:15px;padding:15px;color:#183657}
.worker-track-page .wt-panel small{color:#738297}
.worker-track-page .wt-panel strong{display:block;font-size:19px;margin-top:4px}
.worker-track-page .wt-section-kicker{color:#168b9a;font-size:13px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase}
.worker-track-page .wt-section-title{color:#122f57;font-size:clamp(27px,3vw,40px);font-weight:800;line-height:1.2}
.worker-track-page .wt-copy{color:#68788c;line-height:1.8}
.worker-track-page .wt-card{height:100%;background:#fff;border:1px solid #e7edf4;border-radius:18px;padding:26px;transition:all .25s ease;box-shadow:0 8px 24px rgba(24,54,88,.04)}
.worker-track-page .wt-card:hover{transform:translateY(-6px);box-shadow:0 18px 38px rgba(24,54,88,.11);border-color:#c9e4ef}
.worker-track-page .wt-icon{width:54px;height:54px;display:grid;place-items:center;border-radius:15px;background:#eaf5fb;color:#1678a9;font-size:27px;margin-bottom:18px}
.worker-track-page .wt-card h3{font-size:19px;color:#17375f;font-weight:700;margin-bottom:10px}
.worker-track-page .wt-card p{font-size:14px;line-height:1.75;color:#718095;margin:0}
.worker-track-page .wt-soft{background:#f4f8fc}
.worker-track-page .wt-step{width:42px;height:42px;display:grid;place-items:center;border-radius:50%;background:linear-gradient(135deg,#1769aa,#13a6a0);color:#fff;font-weight:800;margin-bottom:16px}
.worker-track-page .wt-benefits{background:linear-gradient(120deg,#102b55,#1769aa 65%,#13a6a0);border-radius:24px;color:#fff;padding:42px}
.worker-track-page .wt-benefits p{color:rgba(255,255,255,.78);line-height:1.8}
.worker-track-page .wt-benefit{display:flex;gap:12px;align-items:flex-start;margin-top:18px;color:#fff}
.worker-track-page .wt-benefit i{color:#8df0dc;font-size:21px;margin-top:2px}
.worker-track-page .wt-cta{background:#edf6fb;border:1px solid #dcebf3;border-radius:22px;padding:38px}
.worker-track-page .wt-cta h2{color:#122f57;font-weight:800}
.worker-track-page .wt-cta p{color:#68788c;line-height:1.8}
.worker-track-page .wt-btn{display:inline-flex;align-items:center;gap:9px;background:#fff;color:#145c91;padding:13px 22px;border-radius:50px;font-weight:700;text-decoration:none;transition:.2s}
.worker-track-page .wt-btn:hover{background:#e8f7f6;color:#0c7779;transform:translateY(-2px)}
@media(max-width:767px){.worker-track-page .wt-visual{padding:14px}.worker-track-page .wt-map{min-height:240px}.worker-track-page .wt-benefits,.worker-track-page .wt-cta{padding:25px}}
</style>

<div class="worker-track-page">
    <!-- Hero -->
    <section class="wt-hero py-5 py-lg-5">
        <div class="container py-4 py-lg-5">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="wt-kicker"><i class="ph ph-map-pin-line"></i> Railway Operations Solutions</span>
                    <h1 class="wt-title mt-4 mb-3">Railway Worker Tracking &<br>Geo-Tagging</h1>
                    <p class="wt-lead mb-4">Support railway housekeeping and station-cleaning operations with location-aware attendance, field activity records and geo-tagged updates across OBHS, MCC and SAC applications. Help supervisors monitor on-ground work and coordinate teams across coaches, trains and station areas.</p>
                    <a href="{{ url('/contact') }}" class="wt-btn">Discuss Your Requirements <i class="ph ph-arrow-up-right"></i></a>
                </div>
                <div class="col-lg-5">
                    <div class="wt-visual">
                        <div class="wt-map">
                            <span class="wt-route"></span>
                            <span class="wt-pin one"><i class="ph-fill ph-user"></i></span>
                            <span class="wt-pin two"><i class="ph-fill ph-user"></i></span>
                            <span class="wt-pin three"><i class="ph-fill ph-map-pin"></i></span>
                            <span class="wt-map-label"><i class="ph-fill ph-crosshair me-1"></i> Geo-tagged activity view</span>
                        </div>
                        <div class="row g-2 mt-2">
                            <div class="col-6"><div class="wt-panel"><small>Location records</small><strong><i class="ph ph-map-pin text-info me-1"></i> Geo-tagged</strong></div></div>
                            <div class="col-6"><div class="wt-panel"><small>Workforce view</small><strong><i class="ph ph-users text-info me-1"></i> Centralised</strong></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Intro -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="row align-items-center gy-4">
                <div class="col-lg-5">
                    <span class="wt-section-kicker">OBHS • MCC • SAC</span>
                    <h2 class="wt-section-title mt-3">Track railway cleaning activity at the right location</h2>
                </div>
                <div class="col-lg-7">
                    <p class="wt-copy mb-0">Softmech develops railway applications for operations such as On Board Housekeeping Service (OBHS), Mechanized Coach Cleaning (MCC) and Station Area Cleaning (SAC). Railway Worker Tracking & Geo-Tagging supports these workflows by associating location details with staff attendance, coach or station cleaning activities, inspections and work records, subject to the configured application workflow and device permissions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Capabilities -->
    <section class="wt-soft py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mx-auto mb-5" style="max-width:720px">
                <span class="wt-section-kicker">Key capabilities</span>
                <h2 class="wt-section-title mt-3">Location visibility for railway housekeeping operations</h2>
                <p class="wt-copy mt-3">Capture relevant location-linked information and make it easier for teams to coordinate work across sites.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="wt-card"><div class="wt-icon"><i class="ph ph-map-pin"></i></div><h3>GPS Location Capture</h3><p>Capture location coordinates with staff attendance and cleaning activity records in supported OBHS, MCC and SAC workflows.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="wt-card"><div class="wt-icon"><i class="ph ph-fingerprint"></i></div><h3>Geo-Tagged Attendance</h3><p>Associate housekeeping and cleaning staff attendance with location details to support verification at the assigned coach, train or station site.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="wt-card"><div class="wt-icon"><i class="ph ph-map-trifold"></i></div><h3>Site & Zone Mapping</h3><p>Organise railway stations, platforms, trains, coaches and operational zones for easier workforce oversight.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="wt-card"><div class="wt-icon"><i class="ph ph-clipboard-text"></i></div><h3>Task-Based Location Logs</h3><p>Link coach cleaning, station area cleaning, inspections and task completion updates with their reported locations.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="wt-card"><div class="wt-icon"><i class="ph ph-user-focus"></i></div><h3>Supervisor Monitoring</h3><p>Give authorised railway contractors and supervisors a consolidated view of staff attendance and submitted OBHS, MCC and SAC activity records.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="wt-card"><div class="wt-icon"><i class="ph ph-chart-line-up"></i></div><h3>Reports & History</h3><p>Review location-linked attendance, cleaning records and activity history for railway operations reporting.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Workflow -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="wt-section-kicker">How it works</span>
                <h2 class="wt-section-title mt-3">A simple location-enabled workflow</h2>
                <p class="wt-copy mt-3">A structured flow connects railway cleaning staff activity with the information contractors and supervisors need.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3"><div class="wt-card"><div class="wt-step">01</div><h3>Set Up Sites</h3><p>Configure railway stations, platforms, trains, coaches, work zones and user access as required.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="wt-card"><div class="wt-step">02</div><h3>Record Activity</h3><p>Housekeeping and cleaning staff submit attendance or work updates through the supported OBHS, MCC or SAC mobile workflow.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="wt-card"><div class="wt-step">03</div><h3>Capture Location</h3><p>Where device permission and application settings allow, location details are attached to the attendance or cleaning activity record.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="wt-card"><div class="wt-step">04</div><h3>Review & Report</h3><p>Authorised contractors and supervisors review submitted records for coach, train and station cleaning follow-up.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="wt-benefits">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-5">
                        <span class="wt-kicker"><i class="ph ph-target"></i> Operational benefits</span>
                        <h2 class="text-white fw-bold mt-3 mb-3">Bring workforce activity and location data together</h2>
                        <p class="mb-0">Use location-linked records across OBHS, MCC and SAC to support better coordination, stronger site-level visibility and informed railway housekeeping and cleaning operations.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="wt-benefit"><i class="ph-fill ph-check-circle"></i><span>Improved visibility across work locations</span></div>
                                <div class="wt-benefit"><i class="ph-fill ph-check-circle"></i><span>Location context for attendance records</span></div>
                                <div class="wt-benefit"><i class="ph-fill ph-check-circle"></i><span>More structured field activity reporting</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="wt-benefit"><i class="ph-fill ph-check-circle"></i><span>Centralised review for authorised supervisors</span></div>
                                <div class="wt-benefit"><i class="ph-fill ph-check-circle"></i><span>Better coordination across multiple sites</span></div>
                                <div class="wt-benefit"><i class="ph-fill ph-check-circle"></i><span>Useful history for operational analysis</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="pb-5 pb-lg-5">
        <div class="container">
            <div class="wt-cta text-center">
                <span class="wt-section-kicker">Let's connect</span>
                <h2 class="mt-3 mb-3">Looking to improve railway workforce monitoring?</h2>
                <p class="mx-auto mb-4" style="max-width:650px">Softmech builds railway applications including OBHS, MCC and SAC. Talk to us about staff attendance, worker tracking, geo-tagging and on-ground cleaning activity monitoring for your railway operations.</p>
                <a href="{{ url('/contact') }}" class="wt-btn">Contact Softmech <i class="ph ph-arrow-up-right"></i></a>
            </div>
        </div>
    </section>
</div>

@endsection
