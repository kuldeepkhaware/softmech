@extends('layouts.app')

@section('content')

<style>
.contractor-report-page{--cr-navy:#102b55;--cr-blue:#1769aa;--cr-teal:#13a6a0;color:#26364a}
.contractor-report-page .cr-hero{background:linear-gradient(115deg,#102b55 0%,#1769aa 58%,#13a6a0 100%);border-radius:0 0 34px 34px;overflow:hidden;color:#fff;position:relative}
.contractor-report-page .cr-hero:after{content:"";position:absolute;width:420px;height:420px;border:1px solid rgba(255,255,255,.15);border-radius:50%;right:-100px;top:-190px;box-shadow:0 0 0 45px rgba(255,255,255,.035),0 0 0 90px rgba(255,255,255,.025)}
.contractor-report-page .cr-kicker{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid rgba(255,255,255,.28);border-radius:50px;background:rgba(255,255,255,.1);font-size:13px;font-weight:600}
.contractor-report-page .cr-title{font-size:clamp(34px,5vw,58px);line-height:1.12;font-weight:800;letter-spacing:-1.5px;color:#fff}
.contractor-report-page .cr-lead{font-size:17px;line-height:1.8;color:rgba(255,255,255,.82);max-width:650px}
.contractor-report-page .cr-btn{display:inline-flex;align-items:center;gap:9px;background:#fff;color:#145c91;padding:13px 22px;border-radius:50px;font-weight:700;text-decoration:none;transition:.2s}
.contractor-report-page .cr-btn:hover{background:#e8f7f6;color:#0c7779;transform:translateY(-2px)}
.contractor-report-page .cr-visual{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.24);border-radius:26px;padding:22px;backdrop-filter:blur(8px);box-shadow:0 24px 60px rgba(4,25,55,.2)}
.contractor-report-page .cr-paper{background:#fff;border-radius:15px;padding:20px;color:#18304e;box-shadow:0 15px 35px rgba(0,0,0,.18)}
.contractor-report-page .cr-paper-head{display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e9eff5;padding-bottom:13px;font-size:13px;font-weight:750}
.contractor-report-page .cr-paper-tag{font-size:10px;color:#168b9a;background:#e8f7f6;padding:5px 8px;border-radius:20px}
.contractor-report-page .cr-paper-row{display:flex;justify-content:space-between;gap:10px;padding:11px 0;border-bottom:1px solid #edf1f5;font-size:12px;color:#60738a}
.contractor-report-page .cr-paper-row strong{color:#1b385c}
.contractor-report-page .cr-paper-foot{margin-top:14px;background:#edf6fb;border-radius:9px;padding:11px;font-size:11px;color:#42617e}
.contractor-report-page .cr-section-kicker{color:#168b9a;font-size:13px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase}
.contractor-report-page .cr-section-title{color:#122f57;font-size:clamp(27px,3vw,40px);font-weight:800;line-height:1.2}
.contractor-report-page .cr-copy{color:#68788c;line-height:1.8}
.contractor-report-page .cr-card{height:100%;background:#fff;border:1px solid #e7edf4;border-radius:18px;padding:26px;transition:all .25s ease;box-shadow:0 8px 24px rgba(24,54,88,.04)}
.contractor-report-page .cr-card:hover{transform:translateY(-6px);box-shadow:0 18px 38px rgba(24,54,88,.11);border-color:#c9e4ef}
.contractor-report-page .cr-icon{width:54px;height:54px;display:grid;place-items:center;border-radius:15px;background:#eaf5fb;color:#1678a9;font-size:27px;margin-bottom:18px}
.contractor-report-page .cr-card h3{font-size:19px;color:#17375f;font-weight:700;margin-bottom:10px}
.contractor-report-page .cr-card p{font-size:14px;line-height:1.75;color:#718095;margin:0}
.contractor-report-page .cr-soft{background:#f4f8fc}
.contractor-report-page .cr-step{width:42px;height:42px;display:grid;place-items:center;border-radius:50%;background:linear-gradient(135deg,#1769aa,#13a6a0);color:#fff;font-weight:800;margin-bottom:16px}
.contractor-report-page .cr-panel{background:linear-gradient(120deg,#102b55,#1769aa 65%,#13a6a0);border-radius:26px;color:#fff;padding:42px}
.contractor-report-page .cr-panel p{color:rgba(255,255,255,.78);line-height:1.8}
.contractor-report-page .cr-benefit{display:flex;gap:12px;align-items:flex-start;margin-top:18px;color:#fff}
.contractor-report-page .cr-benefit i{color:#8df0dc;font-size:21px;margin-top:2px}
.contractor-report-page .cr-format{display:flex;align-items:center;gap:12px;border:1px solid #e4edf5;background:#fff;border-radius:13px;padding:15px 18px;color:#34516f;font-weight:700}
.contractor-report-page .cr-format i{font-size:26px;color:#168b9a}
.contractor-report-page .cr-cta{background:#edf6fb;border:1px solid #dcebf3;border-radius:24px;padding:38px}
.contractor-report-page .cr-cta h2{color:#122f57;font-weight:800}
@media(max-width:767px){.contractor-report-page .cr-hero{border-radius:0 0 24px 24px}.contractor-report-page .cr-visual{margin-top:10px}.contractor-report-page .cr-panel,.contractor-report-page .cr-cta{padding:26px}}
</style>

<div class="contractor-report-page">
    <section class="cr-hero py-5 py-lg-5">
        <div class="container py-4 py-lg-5 position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="cr-kicker"><i class="ph ph-file-text"></i> Contractor Reporting</span>
                    <h1 class="cr-title mt-4 mb-3">Auto-Generated<br>Contractor Reports</h1>
                    <p class="cr-lead mb-4">Simplify contractor reporting for railway housekeeping and cleaning operations. Generate structured summaries from recorded activities, attendance and work updates across OBHS, MCC and SAC services.</p>
                    <a href="{{ url('/contact') }}" class="cr-btn">Discuss Reporting Requirements <i class="ph ph-arrow-up-right"></i></a>
                </div>
                <div class="col-lg-5">
                    <div class="cr-visual">
                        <div class="cr-paper">
                            <div class="cr-paper-head">
                                <span><i class="ph-fill ph-file-pdf me-2" style="color:#df5555;font-size:18px"></i>Contractor Report</span>
                                <span class="cr-paper-tag">REPORT PREVIEW</span>
                            </div>
                            <div class="cr-paper-row"><span>Service</span><strong>OBHS / MCC / SAC</strong></div>
                            <div class="cr-paper-row"><span>Reporting Period</span><strong>Selected Date Range</strong></div>
                            <div class="cr-paper-row"><span>Attendance Records</span><strong>Compiled Summary</strong></div>
                            <div class="cr-paper-row"><span>Work Activities</span><strong>Activity Details</strong></div>
                            <div class="cr-paper-row"><span>Pending Items</span><strong>Review Summary</strong></div>
                            <div class="cr-paper-foot"><i class="ph ph-info me-1"></i>Illustrative report layout — sample fields</div>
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
                    <span class="cr-section-kicker">Simplified documentation</span>
                    <h2 class="cr-section-title mt-3">Less manual report preparation, more operational clarity</h2>
                </div>
                <div class="col-lg-7">
                    <p class="cr-copy mb-0">Contractors and authorised teams can use configured reporting features to compile operational records into organised reports. Report content can be based on available application data, selected services and reporting periods, helping make routine documentation easier to review.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cr-soft py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mx-auto mb-5" style="max-width:720px">
                <span class="cr-section-kicker">Report information</span>
                <h2 class="cr-section-title mt-3">What can contractor reports include?</h2>
                <p class="cr-copy mt-3">Report sections depend on the modules and data fields configured for the contractor and service.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="cr-card"><div class="cr-icon"><i class="ph ph-calendar-check"></i></div><h3>Period-wise Summaries</h3><p>Compile daily, weekly or monthly operational records for a selected reporting period.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="cr-card"><div class="cr-icon"><i class="ph ph-users-three"></i></div><h3>Attendance Details</h3><p>Include available workforce attendance and related staff activity records.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="cr-card"><div class="cr-icon"><i class="ph ph-clipboard-text"></i></div><h3>Work Activity Records</h3><p>Summarise recorded cleaning tasks, housekeeping updates and activity status.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="cr-card"><div class="cr-icon"><i class="ph ph-map-pin-area"></i></div><h3>Site & Location Details</h3><p>Organise available records by station, coach, site, zone or configured location.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="cr-card"><div class="cr-icon"><i class="ph ph-warning-circle"></i></div><h3>Exceptions & Pending Work</h3><p>Bring attention to recorded issues, incomplete activities and items requiring follow-up.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="cr-card"><div class="cr-icon"><i class="ph ph-file-spreadsheet"></i></div><h3>Exportable Documents</h3><p>Prepare reports in supported formats such as PDF and Excel for review and record keeping.</p></div></div>
            </div>
        </div>
    </section>

    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mx-auto mb-5" style="max-width:720px">
                <span class="cr-section-kicker">Simple reporting workflow</span>
                <h2 class="cr-section-title mt-3">From contractor records to a report</h2>
                <p class="cr-copy mt-3">A straightforward process for preparing reports from information available in the application.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3"><div class="cr-card"><div class="cr-step">01</div><h3>Record Activities</h3><p>Enter attendance, cleaning work and service updates in the configured modules.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="cr-card"><div class="cr-step">02</div><h3>Select Report Period</h3><p>Choose the required date range, service, site or other available filters.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="cr-card"><div class="cr-step">03</div><h3>Generate Report</h3><p>Compile available records into the selected report structure for review.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="cr-card"><div class="cr-step">04</div><h3>Export & Share</h3><p>Download the generated document in a supported format, subject to access permissions.</p></div></div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-3">
            <div class="cr-panel">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-5">
                        <span class="cr-kicker"><i class="ph ph-files"></i> Reporting formats</span>
                        <h2 class="text-white fw-bold mt-3 mb-3">Reports ready for review and record keeping</h2>
                        <p class="mb-0">Use supported export formats to share operational summaries with authorised stakeholders and maintain organised records.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="row g-3">
                            <div class="col-sm-6"><div class="cr-format"><i class="ph ph-file-pdf"></i><span>PDF Report</span></div></div>
                            <div class="col-sm-6"><div class="cr-format"><i class="ph ph-file-xls"></i><span>Excel Report</span></div></div>
                            <div class="col-sm-6"><div class="cr-benefit"><i class="ph-fill ph-check-circle"></i><span>Consistent report structure</span></div></div>
                            <div class="col-sm-6"><div class="cr-benefit"><i class="ph-fill ph-check-circle"></i><span>Convenient period-wise review</span></div></div>
                            <div class="col-sm-6"><div class="cr-benefit"><i class="ph-fill ph-check-circle"></i><span>Organised operational documentation</span></div></div>
                            <div class="col-sm-6"><div class="cr-benefit"><i class="ph-fill ph-check-circle"></i><span>Easy sharing with authorised users</span></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5 pb-lg-5">
        <div class="container">
            <div class="cr-cta text-center">
                <span class="cr-section-kicker">Softmech railway solutions</span>
                <h2 class="mt-3 mb-3">Make contractor reporting more organised</h2>
                <p class="cr-copy mx-auto mb-4" style="max-width:650px">Talk to Softmech about contractor reporting requirements for OBHS, MCC, SAC and other railway service operations.</p>
                <a href="{{ url('/contact') }}" class="cr-btn" style="background:linear-gradient(100deg,#1759a2,#12a1a1);color:#fff">Get in Touch <i class="ph ph-arrow-up-right"></i></a>
            </div>
        </div>
    </section>
</div>

@endsection
