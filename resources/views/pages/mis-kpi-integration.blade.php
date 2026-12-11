@extends('layouts.app')

@section('content')

<style>
.mis-kpi-page{--mk-navy:#102b55;--mk-blue:#1769aa;--mk-teal:#13a6a0;color:#26364a}
.mis-kpi-page .mk-hero{background:linear-gradient(115deg,#102b55 0%,#1769aa 58%,#13a6a0 100%);border-radius:0 0 34px 34px;overflow:hidden;color:#fff;position:relative}
.mis-kpi-page .mk-hero:after{content:"";position:absolute;width:420px;height:420px;border:1px solid rgba(255,255,255,.15);border-radius:50%;right:-100px;top:-190px;box-shadow:0 0 0 45px rgba(255,255,255,.035),0 0 0 90px rgba(255,255,255,.025)}
.mis-kpi-page .mk-kicker{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid rgba(255,255,255,.28);border-radius:50px;background:rgba(255,255,255,.1);font-size:13px;font-weight:600}
.mis-kpi-page .mk-title{font-size:clamp(34px,5vw,58px);line-height:1.12;font-weight:800;letter-spacing:-1.5px;color:#fff}
.mis-kpi-page .mk-lead{font-size:17px;line-height:1.8;color:rgba(255,255,255,.82);max-width:650px}
.mis-kpi-page .mk-btn{display:inline-flex;align-items:center;gap:9px;background:#fff;color:#145c91;padding:13px 22px;border-radius:50px;font-weight:700;text-decoration:none;transition:.2s}
.mis-kpi-page .mk-btn:hover{background:#e8f7f6;color:#0c7779;transform:translateY(-2px)}
.mis-kpi-page .mk-visual{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.24);border-radius:26px;padding:22px;backdrop-filter:blur(8px);box-shadow:0 24px 60px rgba(4,25,55,.2)}
.mis-kpi-page .mk-screen{background:#f8fbff;border:6px solid #172b46;border-radius:20px;padding:17px;color:#18304e;box-shadow:0 18px 35px rgba(0,0,0,.2)}
.mis-kpi-page .mk-screen-head{display:flex;justify-content:space-between;align-items:center;font-size:13px;font-weight:750}
.mis-kpi-page .mk-screen-banner{margin-top:14px;padding:14px;border-radius:11px;background:linear-gradient(110deg,#1769aa,#13a6a0);color:#fff}
.mis-kpi-page .mk-screen-banner small{color:rgba(255,255,255,.8)}
.mis-kpi-page .mk-screen-banner strong{display:block;font-size:19px;margin-top:4px}
.mis-kpi-page .mk-kpi-grid{display:grid;grid-template-columns:1fr 1fr;gap:9px;margin-top:10px}
.mis-kpi-page .mk-kpi-tile{background:#eaf3fb;border-radius:10px;padding:11px;font-size:11px;color:#35516f}
.mis-kpi-page .mk-kpi-tile strong{display:block;font-size:14px;color:#1769aa;margin-top:5px}
.mis-kpi-page .mk-section-kicker{color:#168b9a;font-size:13px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase}
.mis-kpi-page .mk-section-title{color:#122f57;font-size:clamp(27px,3vw,40px);font-weight:800;line-height:1.2}
.mis-kpi-page .mk-copy{color:#68788c;line-height:1.8}
.mis-kpi-page .mk-card{height:100%;background:#fff;border:1px solid #e7edf4;border-radius:18px;padding:26px;transition:all .25s ease;box-shadow:0 8px 24px rgba(24,54,88,.04)}
.mis-kpi-page .mk-card:hover{transform:translateY(-6px);box-shadow:0 18px 38px rgba(24,54,88,.11);border-color:#c9e4ef}
.mis-kpi-page .mk-icon{width:54px;height:54px;display:grid;place-items:center;border-radius:15px;background:#eaf5fb;color:#1678a9;font-size:27px;margin-bottom:18px}
.mis-kpi-page .mk-card h3{font-size:19px;color:#17375f;font-weight:700;margin-bottom:10px}
.mis-kpi-page .mk-card p{font-size:14px;line-height:1.75;color:#718095;margin:0}
.mis-kpi-page .mk-soft{background:#f4f8fc}
.mis-kpi-page .mk-step{width:42px;height:42px;display:grid;place-items:center;border-radius:50%;background:linear-gradient(135deg,#1769aa,#13a6a0);color:#fff;font-weight:800;margin-bottom:16px}
.mis-kpi-page .mk-panel{background:linear-gradient(120deg,#102b55,#1769aa 65%,#13a6a0);border-radius:26px;color:#fff;padding:42px}
.mis-kpi-page .mk-panel p{color:rgba(255,255,255,.78);line-height:1.8}
.mis-kpi-page .mk-benefit{display:flex;gap:12px;align-items:flex-start;margin-top:18px;color:#fff}
.mis-kpi-page .mk-benefit i{color:#8df0dc;font-size:21px;margin-top:2px}
.mis-kpi-page .mk-cta{background:#edf6fb;border:1px solid #dcebf3;border-radius:24px;padding:38px}
.mis-kpi-page .mk-cta h2{color:#122f57;font-weight:800}
@media(max-width:767px){.mis-kpi-page .mk-hero{border-radius:0 0 24px 24px}.mis-kpi-page .mk-visual{margin-top:10px}.mis-kpi-page .mk-panel,.mis-kpi-page .mk-cta{padding:26px}}
</style>

<div class="mis-kpi-page">
    <section class="mk-hero py-5 py-lg-5">
        <div class="container py-4 py-lg-5 position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="mk-kicker"><i class="ph ph-chart-pie-slice"></i> Management Information System</span>
                    <h1 class="mk-title mt-4 mb-3">MIS & KPI<br>Integration</h1>
                    <p class="mk-lead mb-4">Bring operational information and key performance indicators together for a clearer view of railway housekeeping and cleaning services. Support management reviews with organised data from OBHS, MCC and SAC operations.</p>
                    <a href="{{ url('/contact') }}" class="mk-btn">Discuss MIS & KPI Needs <i class="ph ph-arrow-up-right"></i></a>
                </div>
                <div class="col-lg-5">
                    <div class="mk-visual">
                        <div class="mk-screen">
                            <div class="mk-screen-head">
                                <span><i class="ph-fill ph-chart-donut me-2" style="color:#168b9a;font-size:18px"></i>Management Overview</span>
                                <i class="ph-fill ph-sliders-horizontal" style="font-size:18px;color:#1769aa"></i>
                            </div>
                            <div class="mk-screen-banner">
                                <small>MIS & KPI Snapshot</small>
                                <strong>Operational Performance</strong>
                                <small>Illustrative dashboard preview</small>
                            </div>
                            <div class="mk-kpi-grid">
                                <div class="mk-kpi-tile"><i class="ph-fill ph-clipboard-text"></i> Service Activity<strong>Summary</strong></div>
                                <div class="mk-kpi-tile"><i class="ph-fill ph-users-three"></i> Workforce<strong>Attendance</strong></div>
                                <div class="mk-kpi-tile"><i class="ph-fill ph-map-pin"></i> Site Monitoring<strong>Location-wise</strong></div>
                                <div class="mk-kpi-tile"><i class="ph-fill ph-chart-line-up"></i> KPI Review<strong>Performance</strong></div>
                            </div>
                            <div class="text-center mt-3"><span class="badge rounded-pill text-bg-light px-3 py-2">Sample UI Preview</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="row align-items-center gy-4">
                <div class="col-lg-5">
                    <span class="mk-section-kicker">Connected information</span>
                    <h2 class="mk-section-title mt-3">Turn operational data into management insights</h2>
                </div>
                <div class="col-lg-7">
                    <p class="mk-copy mb-0">MIS and KPI integration helps organise information from configured application modules into structured summaries and measurable indicators. Management teams can review service activity, workforce records and operational progress using a consistent reporting view.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mk-soft py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mx-auto mb-5" style="max-width:720px">
                <span class="mk-section-kicker">Key information areas</span>
                <h2 class="mk-section-title mt-3">A connected view of railway operations</h2>
                <p class="mk-copy mt-3">Bring relevant information together across services, locations and operational teams.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="mk-card"><div class="mk-icon"><i class="ph ph-chart-line-up"></i></div><h3>KPI Monitoring</h3><p>Review configured performance indicators and compare operational progress over selected periods.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="mk-card"><div class="mk-icon"><i class="ph ph-database"></i></div><h3>Centralised MIS Data</h3><p>Organise information from available modules into a consistent management reporting structure.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="mk-card"><div class="mk-icon"><i class="ph ph-users-three"></i></div><h3>Workforce Indicators</h3><p>Bring attendance and workforce activity records into relevant operational summaries.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="mk-card"><div class="mk-icon"><i class="ph ph-train"></i></div><h3>OBHS Performance</h3><p>Review available coach housekeeping, cleaning activity and service-related records.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="mk-card"><div class="mk-icon"><i class="ph ph-broom"></i></div><h3>MCC & SAC Indicators</h3><p>Bring mechanized cleaning and station-area activity summaries into the reporting view.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="mk-card"><div class="mk-icon"><i class="ph ph-map-trifold"></i></div><h3>Location-wise Analysis</h3><p>Compare available operational information by station, site, zone or configured location.</p></div></div>
            </div>
        </div>
    </section>

    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="row align-items-center gy-5">
                <div class="col-lg-5">
                    <span class="mk-section-kicker">KPI framework</span>
                    <h2 class="mk-section-title mt-3">Measure the indicators that support your service goals</h2>
                    <p class="mk-copy mt-3">KPI definitions can be aligned with operational requirements, data availability and agreed review processes.</p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-sm-6"><div class="mk-card"><h3><i class="ph ph-list-checks me-2 text-info"></i>Task Completion</h3><p>Review recorded tasks and completion status.</p></div></div>
                        <div class="col-sm-6"><div class="mk-card"><h3><i class="ph ph-clock me-2 text-info"></i>Timeliness</h3><p>Monitor time-related indicators where timestamps are recorded.</p></div></div>
                        <div class="col-sm-6"><div class="mk-card"><h3><i class="ph ph-identification-card me-2 text-info"></i>Attendance</h3><p>Review workforce attendance information and trends.</p></div></div>
                        <div class="col-sm-6"><div class="mk-card"><h3><i class="ph ph-map-pin me-2 text-info"></i>Site Performance</h3><p>Compare activity summaries across configured locations.</p></div></div>
                        <div class="col-sm-6"><div class="mk-card"><h3><i class="ph ph-warning-circle me-2 text-info"></i>Exceptions</h3><p>Identify recorded issues and activities requiring follow-up.</p></div></div>
                        <div class="col-sm-6"><div class="mk-card"><h3><i class="ph ph-calendar-range me-2 text-info"></i>Periodic Trends</h3><p>Compare indicators across daily, weekly and monthly periods.</p></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mk-soft py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="mk-section-kicker">Integration workflow</span>
                <h2 class="mk-section-title mt-3">From application records to KPI reporting</h2>
                <p class="mk-copy mt-3">A structured approach to connecting operational information with management reporting.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3"><div class="mk-card"><div class="mk-step">01</div><h3>Identify Data Sources</h3><p>Identify the application modules and operational records needed for reporting.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="mk-card"><div class="mk-step">02</div><h3>Define KPIs</h3><p>Agree on indicator definitions, calculation rules and reporting periods.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="mk-card"><div class="mk-step">03</div><h3>Consolidate Information</h3><p>Organise available records into dashboards and MIS summaries.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="mk-card"><div class="mk-step">04</div><h3>Review & Improve</h3><p>Review results with authorised teams and refine indicators as requirements evolve.</p></div></div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-3">
            <div class="mk-panel">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-5">
                        <span class="mk-kicker"><i class="ph ph-target"></i> Management benefits</span>
                        <h2 class="text-white fw-bold mt-3 mb-3">A consistent view for better operational decisions</h2>
                        <p class="mb-0">MIS and KPI integration can help management teams understand service delivery, spot trends and focus attention on areas that need review.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mk-benefit"><i class="ph-fill ph-check-circle"></i><span>Consolidated management information</span></div>
                                <div class="mk-benefit"><i class="ph-fill ph-check-circle"></i><span>Consistent performance measurement</span></div>
                                <div class="mk-benefit"><i class="ph-fill ph-check-circle"></i><span>Service and location-wise visibility</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mk-benefit"><i class="ph-fill ph-check-circle"></i><span>Support for periodic reviews</span></div>
                                <div class="mk-benefit"><i class="ph-fill ph-check-circle"></i><span>Better identification of exceptions</span></div>
                                <div class="mk-benefit"><i class="ph-fill ph-check-circle"></i><span>Data-supported planning and follow-up</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5 pb-lg-5">
        <div class="container">
            <div class="mk-cta text-center">
                <span class="mk-section-kicker">Let's discuss your requirements</span>
                <h2 class="mt-3 mb-3">Connect your operational data with meaningful KPIs</h2>
                <p class="mk-copy mx-auto mb-4" style="max-width:650px">Talk to Softmech about MIS and KPI requirements for OBHS, MCC, SAC and other railway service operations.</p>
                <a href="{{ url('/contact') }}" class="mk-btn" style="background:linear-gradient(100deg,#1759a2,#12a1a1);color:#fff">Get in Touch <i class="ph ph-arrow-up-right"></i></a>
            </div>
        </div>
    </section>
</div>

@endsection
