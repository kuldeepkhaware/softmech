@extends('layouts.app')

@section('content')

<style>
.daily-log-page{--dl-navy:#102b55;--dl-blue:#1769aa;--dl-teal:#13a6a0;color:#26364a}
.daily-log-page .dl-hero{background:linear-gradient(115deg,#102b55 0%,#1769aa 58%,#13a6a0 100%);color:#fff;overflow:hidden;position:relative}
.daily-log-page .dl-kicker{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid rgba(255,255,255,.28);border-radius:50px;background:rgba(255,255,255,.1);font-size:13px;font-weight:600}
.daily-log-page .dl-title{font-size:clamp(34px,5vw,58px);line-height:1.12;font-weight:800;letter-spacing:-1.5px}
.daily-log-page .dl-lead{font-size:17px;line-height:1.8;color:rgba(255,255,255,.82);max-width:650px}
.daily-log-page .dl-visual{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.24);border-radius:22px;padding:20px;backdrop-filter:blur(8px)}
.daily-log-page .dl-feed{background:#fff;border-radius:16px;padding:17px;color:#183657;box-shadow:0 14px 35px rgba(4,25,55,.16)}
.daily-log-page .dl-feed-head{display:flex;justify-content:space-between;align-items:center;padding-bottom:13px;border-bottom:1px solid #eaf0f5}
.daily-log-page .dl-live{font-size:11px;font-weight:700;color:#078b72;background:#e4f8f1;border-radius:30px;padding:6px 9px}
.daily-log-page .dl-entry{display:flex;gap:12px;padding:14px 0;border-bottom:1px solid #edf1f5}
.daily-log-page .dl-entry:last-child{border:0;padding-bottom:0}
.daily-log-page .dl-entry-icon{width:38px;height:38px;flex:0 0 38px;border-radius:12px;background:#eaf5fb;color:#1678a9;display:grid;place-items:center;font-size:19px}
.daily-log-page .dl-entry strong{font-size:13px;color:#17375f;display:block}
.daily-log-page .dl-entry small{font-size:11px;color:#7b8999}
.daily-log-page .dl-alert{background:#fff4e9;color:#a75a12;border-radius:10px;padding:10px 12px;font-size:11px;font-weight:600;margin-top:12px}
.daily-log-page .dl-section-kicker{color:#168b9a;font-size:13px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase}
.daily-log-page .dl-section-title{color:#122f57;font-size:clamp(27px,3vw,40px);font-weight:800;line-height:1.2}
.daily-log-page .dl-copy{color:#68788c;line-height:1.8}
.daily-log-page .dl-card{height:100%;background:#fff;border:1px solid #e7edf4;border-radius:18px;padding:26px;transition:all .25s ease;box-shadow:0 8px 24px rgba(24,54,88,.04)}
.daily-log-page .dl-card:hover{transform:translateY(-6px);box-shadow:0 18px 38px rgba(24,54,88,.11);border-color:#c9e4ef}
.daily-log-page .dl-icon{width:54px;height:54px;display:grid;place-items:center;border-radius:15px;background:#eaf5fb;color:#1678a9;font-size:27px;margin-bottom:18px}
.daily-log-page .dl-card h3{font-size:19px;color:#17375f;font-weight:700;margin-bottom:10px}
.daily-log-page .dl-card p{font-size:14px;line-height:1.75;color:#718095;margin:0}
.daily-log-page .dl-soft{background:#f4f8fc}
.daily-log-page .dl-step{width:42px;height:42px;display:grid;place-items:center;border-radius:50%;background:linear-gradient(135deg,#1769aa,#13a6a0);color:#fff;font-weight:800;margin-bottom:16px}
.daily-log-page .dl-benefits{background:linear-gradient(120deg,#102b55,#1769aa 65%,#13a6a0);border-radius:24px;color:#fff;padding:42px}
.daily-log-page .dl-benefits p{color:rgba(255,255,255,.78);line-height:1.8}
.daily-log-page .dl-benefit{display:flex;gap:12px;align-items:flex-start;margin-top:18px;color:#fff}
.daily-log-page .dl-benefit i{color:#8df0dc;font-size:21px;margin-top:2px}
.daily-log-page .dl-cta{background:#edf6fb;border:1px solid #dcebf3;border-radius:22px;padding:38px}
.daily-log-page .dl-cta h2{color:#122f57;font-weight:800}
.daily-log-page .dl-cta p{color:#68788c;line-height:1.8}
.daily-log-page .dl-btn{display:inline-flex;align-items:center;gap:9px;background:#fff;color:#145c91;padding:13px 22px;border-radius:50px;font-weight:700;text-decoration:none;transition:.2s}
.daily-log-page .dl-btn:hover{background:#e8f7f6;color:#0c7779;transform:translateY(-2px)}
@media(max-width:767px){.daily-log-page .dl-visual{padding:13px}.daily-log-page .dl-benefits,.daily-log-page .dl-cta{padding:25px}}
</style>

<div class="daily-log-page">
    <!-- Hero -->
    <section class="dl-hero py-5 py-lg-5">
        <div class="container py-4 py-lg-5">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="dl-kicker"><i class="ph ph-train"></i> Railway Operations Applications</span>
                    <h1 class="dl-title mt-4 mb-3">Daily Log Entries &<br>Real-Time Alerts</h1>
                    <p class="dl-lead mb-4">Record daily railway housekeeping and cleaning activities, maintain work updates and notify authorised teams about important events across OBHS, MCC and SAC operations.</p>
                    <a href="{{ url('/contact') }}" class="dl-btn">Discuss Your Requirements <i class="ph ph-arrow-up-right"></i></a>
                </div>
                <div class="col-lg-5">
                    <div class="dl-visual">
                        <div class="dl-feed">
                            <div class="dl-feed-head">
                                <div><strong style="font-size:15px">Operations Activity Log</strong><div><small class="text-muted">Daily updates & notifications</small></div></div>
                                <span class="dl-live"><i class="ph-fill ph-circle me-1"></i> LIVE ALERTS</span>
                            </div>
                            <div class="dl-entry">
                                <div class="dl-entry-icon"><i class="ph ph-broom"></i></div>
                                <div><strong>OBHS – Coach cleaning update</strong><small>Daily activity entry recorded</small></div>
                            </div>
                            <div class="dl-entry">
                                <div class="dl-entry-icon"><i class="ph ph-train"></i></div>
                                <div><strong>MCC – Cleaning task update</strong><small>Work progress submitted</small></div>
                            </div>
                            <div class="dl-entry">
                                <div class="dl-entry-icon"><i class="ph ph-map-pin"></i></div>
                                <div><strong>SAC – Station area inspection</strong><small>Inspection log updated</small></div>
                            </div>
                            <div class="dl-alert"><i class="ph-fill ph-bell-ringing me-1"></i> Sample alert: Activity update requires supervisor review</div>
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
                    <span class="dl-section-kicker">OBHS • MCC • SAC</span>
                    <h2 class="dl-section-title mt-3">Keep railway work records organised and teams informed</h2>
                </div>
                <div class="col-lg-7">
                    <p class="dl-copy mb-0">Softmech develops railway applications for On Board Housekeeping Service (OBHS), Mechanized Coach Cleaning (MCC) and Station Area Cleaning (SAC). Daily Log Entries & Real-Time Alerts support these applications by helping staff record operational updates and helping authorised supervisors stay informed about submitted activities, exceptions and important notifications.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="dl-soft py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mx-auto mb-5" style="max-width:720px">
                <span class="dl-section-kicker">Key capabilities</span>
                <h2 class="dl-section-title mt-3">Daily records and timely operational notifications</h2>
                <p class="dl-copy mt-3">Maintain a structured activity history for railway cleaning operations and bring important updates to the attention of the right people.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="dl-card"><div class="dl-icon"><i class="ph ph-notebook"></i></div><h3>Daily Log Entries</h3><p>Record day-to-day housekeeping, coach cleaning and station cleaning activities in a structured format.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="dl-card"><div class="dl-icon"><i class="ph ph-bell-ringing"></i></div><h3>Real-Time Alerts</h3><p>Notify authorised users about configured events, submitted updates and operational exceptions.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="dl-card"><div class="dl-icon"><i class="ph ph-train"></i></div><h3>OBHS Activity Updates</h3><p>Maintain records related to onboard housekeeping, coach cleaning and service activities.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="dl-card"><div class="dl-icon"><i class="ph ph-broom"></i></div><h3>MCC Cleaning Logs</h3><p>Document mechanized coach cleaning progress and related work updates for review.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="dl-card"><div class="dl-icon"><i class="ph ph-buildings"></i></div><h3>SAC Site Records</h3><p>Capture station area cleaning activities, inspections and operational observations.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="dl-card"><div class="dl-icon"><i class="ph ph-clock-counter-clockwise"></i></div><h3>Activity History</h3><p>Review available log entries by date, activity type, location or configured application filters.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Workflow -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="dl-section-kicker">How it works</span>
                <h2 class="dl-section-title mt-3">From daily activity to timely action</h2>
                <p class="dl-copy mt-3">A simple workflow helps keep railway operations records current and visible.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3"><div class="dl-card"><div class="dl-step">01</div><h3>Record Activity</h3><p>Staff enter daily updates for OBHS, MCC or SAC work through the relevant application.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="dl-card"><div class="dl-step">02</div><h3>Save Log Entry</h3><p>Submitted details are stored as an activity record with available date and reference information.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="dl-card"><div class="dl-step">03</div><h3>Generate Alerts</h3><p>Configured events or exceptions can trigger notifications for the relevant authorised users.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="dl-card"><div class="dl-step">04</div><h3>Review & Respond</h3><p>Supervisors review the update, follow up where needed and maintain operational continuity.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="dl-benefits">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-5">
                        <span class="dl-kicker"><i class="ph ph-clipboard-text"></i> Railway operations management</span>
                        <h2 class="text-white fw-bold mt-3 mb-3">Better records. Faster awareness. Clearer follow-up.</h2>
                        <p class="mb-0">Bring daily activity logs and operational notifications together to support railway housekeeping and cleaning teams.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="dl-benefit"><i class="ph-fill ph-check-circle"></i><span>Structured daily work records</span></div>
                                <div class="dl-benefit"><i class="ph-fill ph-check-circle"></i><span>Timely visibility of important updates</span></div>
                                <div class="dl-benefit"><i class="ph-fill ph-check-circle"></i><span>Support for OBHS, MCC and SAC workflows</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="dl-benefit"><i class="ph-fill ph-check-circle"></i><span>Centralised activity review</span></div>
                                <div class="dl-benefit"><i class="ph-fill ph-check-circle"></i><span>Improved supervisor coordination</span></div>
                                <div class="dl-benefit"><i class="ph-fill ph-check-circle"></i><span>Useful history for operational reporting</span></div>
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
            <div class="dl-cta text-center">
                <span class="dl-section-kicker">Connect with Softmech</span>
                <h2 class="mt-3 mb-3">Need better activity reporting for railway operations?</h2>
                <p class="mx-auto mb-4" style="max-width:680px">Explore how Softmech railway applications for OBHS, MCC and SAC can support daily log entries, operational updates and timely alerts for your teams.</p>
                <a href="{{ url('/contact') }}" class="dl-btn">Contact Softmech <i class="ph ph-arrow-up-right"></i></a>
            </div>
        </div>
    </section>
</div>

@endsection
