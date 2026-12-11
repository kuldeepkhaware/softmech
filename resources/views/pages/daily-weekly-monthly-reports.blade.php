@extends('layouts.app')

@section('content')

<section class="report-page">
    <style>
        .report-page { color:#26364b; overflow:hidden; }
        .report-page .report-hero {
            position:relative; padding:100px 0 90px; color:#fff;
            background:linear-gradient(115deg,#101f45 0%,#1456a5 58%,#12a6a0 100%);
        }
        .report-page .report-hero:after {
            content:""; position:absolute; width:360px; height:360px; right:-100px; top:-150px;
            border:1px solid rgba(255,255,255,.18); border-radius:50%;
            box-shadow:0 0 0 45px rgba(255,255,255,.04),0 0 0 90px rgba(255,255,255,.035);
        }
        .report-page .report-hero-inner { position:relative; z-index:1; }
        .report-page .eyebrow {
            display:inline-flex; align-items:center; gap:8px; padding:8px 14px;
            border:1px solid rgba(255,255,255,.28); border-radius:30px;
            background:rgba(255,255,255,.10); font-size:13px; font-weight:600;
            letter-spacing:.04em; margin-bottom:20px;
        }
        .report-page .report-hero h1 { color:#fff; font-size:clamp(34px,5vw,56px); line-height:1.12; font-weight:800; max-width:800px; margin:0 0 20px; }
        .report-page .report-hero p { color:rgba(255,255,255,.84); max-width:720px; font-size:17px; line-height:1.8; margin:0 0 28px; }
        .report-page .report-btn {
            display:inline-flex; align-items:center; gap:9px; padding:14px 22px; border-radius:9px;
            color:#1456a5; background:#fff; text-decoration:none; font-weight:700; transition:.25s ease;
        }
        .report-page .report-btn:hover { transform:translateY(-3px); box-shadow:0 12px 28px rgba(0,0,0,.16); color:#103d78; }
        .report-page .report-section { padding:82px 0; }
        .report-page .report-section.soft { background:#f4f8fc; }
        .report-page .section-heading { text-align:center; max-width:760px; margin:0 auto 42px; }
        .report-page .section-heading .kicker { color:#168eaa; font-weight:700; text-transform:uppercase; font-size:13px; letter-spacing:.12em; }
        .report-page .section-heading h2 { color:#172b4d; font-size:clamp(27px,3.5vw,39px); font-weight:800; margin:10px 0 13px; }
        .report-page .section-heading p { color:#68788e; line-height:1.8; margin:0; }
        .report-page .report-card {
            height:100%; padding:30px 26px; border-radius:17px; background:#fff;
            border:1px solid #e7edf5; box-shadow:0 12px 35px rgba(25,55,95,.055);
            transition:transform .25s ease,box-shadow .25s ease;
        }
        .report-page .report-card:hover { transform:translateY(-6px); box-shadow:0 18px 42px rgba(25,55,95,.11); }
        .report-page .icon-wrap {
            width:58px; height:58px; display:flex; align-items:center; justify-content:center;
            border-radius:15px; color:#1766b1; background:#eaf3ff; font-size:27px; margin-bottom:20px;
        }
        .report-page .report-card h3 { color:#1b3152; font-size:20px; font-weight:750; margin:0 0 10px; }
        .report-page .report-card p { color:#6b7b90; line-height:1.75; margin:0; }
        .report-page .format-strip {
            display:flex; flex-wrap:wrap; gap:14px; justify-content:center; margin-top:34px;
        }
        .report-page .format-item {
            display:flex; align-items:center; gap:11px; background:#fff; border:1px solid #e4ebf3;
            border-radius:12px; padding:13px 18px; color:#33465f; font-weight:650;
        }
        .report-page .format-item i { font-size:24px; color:#168eaa; }
        .report-page .feature-panel {
            border-radius:22px; padding:42px; color:#fff;
            background:linear-gradient(120deg,#142c55,#1769ad 65%,#13a3a0);
        }
        .report-page .feature-panel h2 { color:#fff; font-size:30px; font-weight:800; margin:0 0 14px; }
        .report-page .feature-panel p { color:rgba(255,255,255,.82); line-height:1.8; margin:0; }
        .report-page .feature-list { list-style:none; padding:0; margin:25px 0 0; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px 22px; }
        .report-page .feature-list li { display:flex; gap:10px; align-items:flex-start; color:#fff; line-height:1.55; }
        .report-page .feature-list i { color:#75e1d4; font-size:20px; flex:0 0 auto; }
        .report-page .workflow { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:18px; }
        .report-page .workflow-step { position:relative; background:#fff; border:1px solid #e6edf5; border-radius:15px; padding:25px 20px; }
        .report-page .step-no { width:34px; height:34px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; background:#1766b1; font-weight:800; margin-bottom:16px; }
        .report-page .workflow-step h3 { color:#1b3152; font-size:17px; font-weight:750; margin:0 0 8px; }
        .report-page .workflow-step p { color:#6b7b90; font-size:14px; line-height:1.7; margin:0; }
        .report-page .report-cta { padding:68px 0; background:#eaf4fb; text-align:center; }
        .report-page .report-cta h2 { color:#172b4d; font-size:clamp(27px,3.4vw,38px); font-weight:800; margin:0 0 12px; }
        .report-page .report-cta p { color:#66778c; max-width:650px; margin:0 auto 24px; line-height:1.8; }
        .report-page .report-cta .report-btn { color:#fff; background:linear-gradient(100deg,#1759a2,#12a1a1); }
        @media(max-width:991px) {
            .report-page .report-hero { padding:78px 0 70px; }
            .report-page .workflow { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .report-page .feature-panel { padding:32px 25px; }
        }
        @media(max-width:575px) {
            .report-page .report-section { padding:58px 0; }
            .report-page .workflow,.report-page .feature-list { grid-template-columns:1fr; }
            .report-page .report-card { padding:25px 22px; }
        }
    </style>

    <section class="report-hero">
        <div class="container report-hero-inner">
            <div class="eyebrow"><i class="ph ph-chart-line-up"></i> Reporting & Analytics</div>
            <h1>Daily, Weekly & Monthly Reports</h1>
            <p>Get a clear view of railway housekeeping and cleaning operations with structured reports. Review work progress, attendance, cleaning activities and site performance through PDF and Excel export options.</p>
            <a href="{{ url('/contact') }}" class="report-btn">Discuss Your Reporting Needs <i class="ph ph-arrow-up-right"></i></a>
        </div>
    </section>

    <section class="report-section">
        <div class="container">
            <div class="section-heading">
                <span class="kicker">Reports for Every Review Cycle</span>
                <h2>Operational Reports Made Easier</h2>
                <p>Access information in a useful format for daily monitoring, weekly reviews and monthly performance analysis across OBHS, MCC and SAC operations.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="report-card">
                        <div class="icon-wrap"><i class="ph ph-calendar-check"></i></div>
                        <h3>Daily Reports</h3>
                        <p>Review day-to-day activities, attendance records, assigned tasks, cleaning updates and reported issues for operational monitoring.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="report-card">
                        <div class="icon-wrap"><i class="ph ph-calendar-week"></i></div>
                        <h3>Weekly Reports</h3>
                        <p>Compare weekly work progress, identify pending activities and review team or site performance over a selected period.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="report-card">
                        <div class="icon-wrap"><i class="ph ph-calendar-dots"></i></div>
                        <h3>Monthly Reports</h3>
                        <p>Prepare consolidated monthly summaries to support management reviews, operational planning and performance tracking.</p>
                    </div>
                </div>
            </div>
            <div class="format-strip">
                <div class="format-item"><i class="ph ph-file-pdf"></i> PDF Reports</div>
                <div class="format-item"><i class="ph ph-file-xls"></i> Excel Reports</div>
                <div class="format-item"><i class="ph ph-funnel"></i> Date & Activity Filters</div>
                <div class="format-item"><i class="ph ph-printer"></i> Print-Friendly Layout</div>
            </div>
        </div>
    </section>

    <section class="report-section soft">
        <div class="container">
            <div class="feature-panel">
                <div class="row align-items-center g-4">
                    <div class="col-lg-5">
                        <h2>One Reporting View for Railway Operations</h2>
                        <p>Bring key operational information together for a more organised review of railway cleaning and housekeeping activities.</p>
                    </div>
                    <div class="col-lg-7">
                        <ul class="feature-list">
                            <li><i class="ph-fill ph-check-circle"></i><span>OBHS coach cleaning and housekeeping summaries</span></li>
                            <li><i class="ph-fill ph-check-circle"></i><span>Attendance and workforce activity records</span></li>
                            <li><i class="ph-fill ph-check-circle"></i><span>MCC cleaning activity and progress reports</span></li>
                            <li><i class="ph-fill ph-check-circle"></i><span>SAC station-area monitoring summaries</span></li>
                            <li><i class="ph-fill ph-check-circle"></i><span>Task status, exceptions and pending activities</span></li>
                            <li><i class="ph-fill ph-check-circle"></i><span>Period-wise reports for management review</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="report-section">
        <div class="container">
            <div class="section-heading">
                <span class="kicker">Simple Reporting Flow</span>
                <h2>From Operational Data to Reports</h2>
                <p>A straightforward process to review records and prepare reports in the required format.</p>
            </div>
            <div class="workflow">
                <div class="workflow-step">
                    <div class="step-no">01</div>
                    <h3>Collect Records</h3>
                    <p>Operational entries are recorded through the configured application modules.</p>
                </div>
                <div class="workflow-step">
                    <div class="step-no">02</div>
                    <h3>Select Period</h3>
                    <p>Choose daily, weekly or monthly dates and the relevant activity or service.</p>
                </div>
                <div class="workflow-step">
                    <div class="step-no">03</div>
                    <h3>Review Summary</h3>
                    <p>Check the available records and summaries before exporting the report.</p>
                </div>
                <div class="workflow-step">
                    <div class="step-no">04</div>
                    <h3>Export & Share</h3>
                    <p>Generate a PDF or Excel file for documentation and review.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="report-cta">
        <div class="container">
            <h2>Need Better Visibility Into Your Operations?</h2>
            <p>Connect with Softmech to discuss reporting requirements for OBHS, MCC, SAC and other railway service operations.</p>
            <a href="{{ url('/contact') }}" class="report-btn">Contact Softmech <i class="ph ph-arrow-right"></i></a>
        </div>
    </section>
</section>

@endsection
