@extends('layouts.app')

@section('content')

<style>
.performance-page{--performance-navy:#102b55;--performance-blue:#1769aa;--performance-teal:#13a6a0;color:#26364a}
.performance-page .performance-hero{background:linear-gradient(115deg,#102b55 0%,#1769aa 58%,#13a6a0 100%);border-radius:0 0 34px 34px;overflow:hidden;color:#fff;position:relative}
.performance-page .performance-hero:after{content:"";position:absolute;width:420px;height:420px;border:1px solid rgba(255,255,255,.15);border-radius:50%;right:-100px;top:-190px;box-shadow:0 0 0 45px rgba(255,255,255,.035),0 0 0 90px rgba(255,255,255,.025)}
.performance-page .performance-kicker{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid rgba(255,255,255,.28);border-radius:50px;background:rgba(255,255,255,.1);font-size:13px;font-weight:600}
.performance-page .performance-title{font-size:clamp(34px,5vw,58px);line-height:1.12;font-weight:800;letter-spacing:-1.5px;color:#fff}
.performance-page .performance-lead{font-size:17px;line-height:1.8;color:rgba(255,255,255,.82);max-width:650px}
.performance-page .dashboard-visual{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.24);border-radius:26px;padding:22px;backdrop-filter:blur(8px);box-shadow:0 24px 60px rgba(4,25,55,.2)}
.performance-page .dashboard-screen{background:#f8fbff;border:7px solid #172b46;border-radius:22px;padding:17px;color:#18304e;box-shadow:0 18px 35px rgba(0,0,0,.2)}
.performance-page .dashboard-screen-head{display:flex;justify-content:space-between;align-items:center;font-size:13px;font-weight:700}
.performance-page .dashboard-highlight{background:linear-gradient(120deg,#1769aa,#13a6a0);border-radius:12px;padding:15px;color:#fff;margin-top:15px}
.performance-page .dashboard-highlight small{color:rgba(255,255,255,.78)}
.performance-page .dashboard-highlight strong{display:block;font-size:21px;margin-top:4px}
.performance-page .dashboard-mini-grid{display:grid;grid-template-columns:1fr 1fr;gap:9px;margin-top:10px}
.performance-page .dashboard-mini{background:#eaf3fb;border-radius:10px;padding:11px;font-size:11px;color:#35516f}
.performance-page .dashboard-mini strong{display:block;font-size:15px;color:#1769aa;margin-top:5px}
.performance-page .section-kicker{color:#168b9a;font-size:13px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase}
.performance-page .section-title{color:#122f57;font-size:clamp(27px,3vw,40px);font-weight:800;line-height:1.2}
.performance-page .section-copy{color:#68788c;line-height:1.8}
.performance-page .performance-card{height:100%;background:#fff;border:1px solid #e7edf4;border-radius:18px;padding:26px;transition:all .25s ease;box-shadow:0 8px 24px rgba(24,54,88,.04)}
.performance-page .performance-card:hover{transform:translateY(-6px);box-shadow:0 18px 38px rgba(24,54,88,.11);border-color:#c9e4ef}
.performance-page .performance-icon{width:54px;height:54px;display:grid;place-items:center;border-radius:15px;background:#eaf5fb;color:#1678a9;font-size:27px;margin-bottom:18px}
.performance-page .performance-card h3{font-size:19px;color:#17375f;font-weight:700;margin-bottom:10px}
.performance-page .performance-card p{font-size:14px;line-height:1.75;color:#718095;margin:0}
.performance-page .soft-section{background:#f4f8fc}
.performance-page .step-number{width:42px;height:42px;display:grid;place-items:center;border-radius:50%;background:linear-gradient(135deg,#1769aa,#13a6a0);color:#fff;font-weight:800;margin-bottom:16px}
.performance-page .performance-benefits{background:linear-gradient(120deg,#102b55,#1769aa 65%,#13a6a0);border-radius:26px;color:#fff;padding:42px}
.performance-page .performance-benefits p{color:rgba(255,255,255,.78);line-height:1.8}
.performance-page .performance-benefit{display:flex;gap:12px;align-items:flex-start;margin-top:18px;color:#fff}
.performance-page .performance-benefit i{color:#8df0dc;font-size:21px;margin-top:2px}
.performance-page .performance-cta{background:#edf6fb;border:1px solid #dcebf3;border-radius:24px;padding:38px}
.performance-page .performance-cta h2{color:#122f57;font-weight:800}
.performance-page .performance-cta p{color:#68788c;line-height:1.8}
.performance-page .performance-btn{display:inline-flex;align-items:center;gap:9px;background:#fff;color:#145c91;padding:13px 22px;border-radius:50px;font-weight:700;text-decoration:none;transition:.2s}
.performance-page .performance-btn:hover{background:#e8f7f6;color:#0c7779;transform:translateY(-2px)}
@media(max-width:767px){.performance-page .performance-hero{border-radius:0 0 24px 24px}.performance-page .dashboard-visual{margin-top:10px}.performance-page .performance-benefits,.performance-page .performance-cta{padding:26px}}
</style>

<div class="performance-page">
    <!-- Hero -->
    <section class="performance-hero py-5 py-lg-5">
        <div class="container py-4 py-lg-5 position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="performance-kicker"><i class="ph ph-chart-line-up"></i> Operational Intelligence</span>
                    <h1 class="performance-title mt-4 mb-3">Performance<br>Dashboards</h1>
                    <p class="performance-lead mb-4">Get a consolidated view of railway cleaning and housekeeping operations. Monitor activity status, attendance, task completion and site-level progress across OBHS, MCC and SAC services.</p>
                    <a href="{{ url('/contact') }}" class="performance-btn">Discuss Your Dashboard <i class="ph ph-arrow-up-right"></i></a>
                </div>
                <div class="col-lg-5">
                    <div class="dashboard-visual">
                        <div class="dashboard-screen">
                            <div class="dashboard-screen-head">
                                <span><i class="ph-fill ph-chart-pie-slice me-2" style="color:#168b9a"></i>Operations Overview</span>
                                <i class="ph-fill ph-bell" style="font-size:18px;color:#1769aa"></i>
                            </div>
                            <div class="dashboard-highlight">
                                <small>Performance Summary</small>
                                <strong>Live Operational View</strong>
                                <small>Illustrative dashboard preview</small>
                            </div>
                            <div class="dashboard-mini-grid">
                                <div class="dashboard-mini"><i class="ph-fill ph-list-checks"></i> Task Activity<strong>Overview</strong></div>
                                <div class="dashboard-mini"><i class="ph-fill ph-users-three"></i> Workforce<strong>Attendance</strong></div>
                                <div class="dashboard-mini"><i class="ph-fill ph-map-pin"></i> Site Tracking<strong>Location-wise</strong></div>
                                <div class="dashboard-mini"><i class="ph-fill ph-chart-line-up"></i> Performance<strong>Trends</strong></div>
                            </div>
                            <div class="text-center mt-3"><span class="badge rounded-pill text-bg-light px-3 py-2">Sample UI Preview</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Introduction -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="row align-items-center gy-4">
                <div class="col-lg-5">
                    <span class="section-kicker">Performance monitoring</span>
                    <h2 class="section-title mt-3">Important operational information at a glance</h2>
                </div>
                <div class="col-lg-7">
                    <p class="section-copy mb-0">Softmech performance dashboards are designed to bring key operational information into a clear and organised view. Depending on the configured modules, supervisors and management teams can review work progress, workforce records, cleaning activities and site-wise summaries for railway services.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Dashboard areas -->
    <section class="soft-section py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mx-auto mb-5" style="max-width:720px">
                <span class="section-kicker">Dashboard insights</span>
                <h2 class="section-title mt-3">Monitor the areas that matter</h2>
                <p class="section-copy mt-3">Bring operational records together to support regular monitoring and informed management reviews.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="performance-card"><div class="performance-icon"><i class="ph ph-clipboard-text"></i></div><h3>Task & Activity Status</h3><p>Review recorded activities, task progress, pending work and operational updates across configured services.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="performance-card"><div class="performance-icon"><i class="ph ph-users-three"></i></div><h3>Workforce & Attendance</h3><p>View available attendance records and workforce activity to support staff and shift monitoring.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="performance-card"><div class="performance-icon"><i class="ph ph-map-pin-area"></i></div><h3>Location-wise Monitoring</h3><p>Organise activity information by station, site, zone or other configured operational locations.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="performance-card"><div class="performance-icon"><i class="ph ph-train"></i></div><h3>OBHS Operations</h3><p>Review coach housekeeping activities, cleaning updates and related operational records.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="performance-card"><div class="performance-icon"><i class="ph ph-broom"></i></div><h3>MCC & SAC Activities</h3><p>Monitor cleaning progress and activity summaries for mechanized coach and station-area cleaning.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="performance-card"><div class="performance-icon"><i class="ph ph-chart-line-up"></i></div><h3>Trends & Summaries</h3><p>Review available period-wise trends and summaries to identify areas that may need attention.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="row align-items-center gy-5">
                <div class="col-lg-5">
                    <span class="section-kicker">Dashboard capabilities</span>
                    <h2 class="section-title mt-3">A clearer picture for every level of operations</h2>
                    <p class="section-copy mt-3">Present relevant information in a structured format so operational teams can review current activities and management can understand overall progress.</p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-sm-6"><div class="performance-card"><h3><i class="ph ph-squares-four me-2 text-info"></i>Centralised View</h3><p>Bring selected operational indicators together in one dashboard.</p></div></div>
                        <div class="col-sm-6"><div class="performance-card"><h3><i class="ph ph-funnel me-2 text-info"></i>Filters & Periods</h3><p>Review information using available service, site and date filters.</p></div></div>
                        <div class="col-sm-6"><div class="performance-card"><h3><i class="ph ph-chart-bar me-2 text-info"></i>Visual Summaries</h3><p>Understand activity patterns through charts and summary indicators.</p></div></div>
                        <div class="col-sm-6"><div class="performance-card"><h3><i class="ph ph-user-gear me-2 text-info"></i>Role-based Access</h3><p>Present relevant information according to configured user permissions.</p></div></div>
                        <div class="col-sm-6"><div class="performance-card"><h3><i class="ph ph-file-pdf me-2 text-info"></i>Report Support</h3><p>Connect dashboard reviews with available PDF and Excel reports.</p></div></div>
                        <div class="col-sm-6"><div class="performance-card"><h3><i class="ph ph-clock-counter-clockwise me-2 text-info"></i>Activity History</h3><p>Review available historical records for follow-up and analysis.</p></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process -->
    <section class="soft-section py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="section-kicker">How it works</span>
                <h2 class="section-title mt-3">From field activity to management overview</h2>
                <p class="section-copy mt-3">A structured flow helps teams turn day-to-day operational entries into useful dashboard information.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3"><div class="performance-card"><div class="step-number">01</div><h3>Capture Activities</h3><p>Record attendance, cleaning tasks and service updates through configured modules.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="performance-card"><div class="step-number">02</div><h3>Organise Records</h3><p>Arrange information by service, location, team or selected reporting period.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="performance-card"><div class="step-number">03</div><h3>Review Dashboard</h3><p>View available indicators, activity trends and pending work summaries.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="performance-card"><div class="step-number">04</div><h3>Plan Follow-up</h3><p>Use the operational overview to support reviews and identify next actions.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="performance-benefits">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-5">
                        <span class="performance-kicker"><i class="ph ph-target"></i> Business value</span>
                        <h2 class="text-white fw-bold mt-3 mb-3">Make operational performance easier to understand</h2>
                        <p class="mb-0">A consolidated dashboard view can help teams spend less time gathering information and more time reviewing operations and planning improvements.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="performance-benefit"><i class="ph-fill ph-check-circle"></i><span>Quick access to key operational information</span></div>
                                <div class="performance-benefit"><i class="ph-fill ph-check-circle"></i><span>Better visibility into work progress</span></div>
                                <div class="performance-benefit"><i class="ph-fill ph-check-circle"></i><span>Structured site and service reviews</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="performance-benefit"><i class="ph-fill ph-check-circle"></i><span>Support for data-based decisions</span></div>
                                <div class="performance-benefit"><i class="ph-fill ph-check-circle"></i><span>Improved follow-up on pending activities</span></div>
                                <div class="performance-benefit"><i class="ph-fill ph-check-circle"></i><span>Consistent operational reporting view</span></div>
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
            <div class="performance-cta text-center">
                <span class="section-kicker">Let's discuss your requirements</span>
                <h2 class="mt-3 mb-3">Need a clearer view of your railway operations?</h2>
                <p class="mx-auto mb-4" style="max-width:650px">Talk to Softmech about performance dashboard requirements for OBHS, MCC, SAC and other railway service operations.</p>
                <a href="{{ url('/contact') }}" class="performance-btn">Get in Touch <i class="ph ph-arrow-up-right"></i></a>
            </div>
        </div>
    </section>
</div>

@endsection
