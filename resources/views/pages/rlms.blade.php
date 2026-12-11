@extends('layouts.app')

@section('title', 'Railway Laundry Management System (RLMS) | Softmech Solutions')

@section('content')
<style>
    .rlms-page { --rlms-primary:#174b83; --rlms-accent:#e8a629; color:#26364a; }
    .rlms-page .rlms-hero { position:relative; overflow:hidden; padding:100px 0; background:linear-gradient(115deg,#102f52 0%,#174b83 58%,#23659b 100%); color:#fff; }
    .rlms-page .rlms-hero:after { content:""; position:absolute; width:420px;height:420px;border:1px solid rgba(255,255,255,.14);border-radius:50%;right:-110px;top:-150px;box-shadow:0 0 0 45px rgba(255,255,255,.035),0 0 0 90px rgba(255,255,255,.025); }
    .rlms-page .rlms-kicker { display:inline-flex;align-items:center;gap:9px;padding:8px 14px;border:1px solid rgba(255,255,255,.25);border-radius:30px;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:#fff; }
    .rlms-page .rlms-kicker:before { content:"";width:7px;height:7px;border-radius:50%;background:var(--rlms-accent); }
    .rlms-page .rlms-hero h1 { color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800;margin:22px 0 18px; }
    .rlms-page .rlms-hero p { color:rgba(255,255,255,.82);font-size:17px;line-height:1.8;max-width:650px; }
    .rlms-page .rlms-btn { display:inline-flex;align-items:center;gap:10px;padding:14px 24px;border-radius:6px;background:var(--rlms-accent);color:#172b40;font-weight:700;text-decoration:none;transition:.25s; }
    .rlms-page .rlms-btn:hover { transform:translateY(-3px);background:#ffc34d;color:#172b40; }
    .rlms-page .rlms-section { padding:85px 0; }
    .rlms-page .rlms-eyebrow { color:#c28a1e;font-size:13px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;margin-bottom:12px; }
    .rlms-page .rlms-heading { color:#173b61;font-size:clamp(28px,3vw,40px);font-weight:800;line-height:1.2;margin-bottom:18px; }
    .rlms-page .rlms-lead { color:#64748b;line-height:1.8;font-size:16px; }
    .rlms-page .rlms-visual { min-height:330px;border-radius:18px;background:linear-gradient(145deg,#eaf2fa,#dce9f5);display:flex;align-items:center;justify-content:center;padding:28px;position:relative;overflow:hidden; }
    .rlms-page .rlms-visual:before,.rlms-page .rlms-visual:after { content:"";position:absolute;border-radius:50%;background:rgba(23,75,131,.06); }
    .rlms-page .rlms-visual:before { width:260px;height:260px;right:-70px;top:-70px; }
    .rlms-page .rlms-visual:after { width:180px;height:180px;left:-60px;bottom:-80px; }
    .rlms-page .rlms-laundry-icon { position:relative;z-index:1;text-align:center;color:#174b83; }
    .rlms-page .rlms-laundry-icon i { font-size:100px;display:block;margin-bottom:12px; }
    .rlms-page .rlms-laundry-icon strong { display:block;font-size:19px; }
    .rlms-page .rlms-card { height:100%;padding:28px;border:1px solid #e7edf4;border-radius:14px;background:#fff;transition:.3s; }
    .rlms-page .rlms-card:hover { transform:translateY(-6px);box-shadow:0 18px 40px rgba(25,55,88,.09);border-color:#d4e2f0; }
    .rlms-page .rlms-card-icon { width:54px;height:54px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:#edf4fb;color:#174b83;font-size:25px;margin-bottom:20px; }
    .rlms-page .rlms-card h3 { color:#173b61;font-size:19px;font-weight:750;margin-bottom:10px; }
    .rlms-page .rlms-card p { color:#68788a;line-height:1.7;margin:0; }
    .rlms-page .rlms-step { display:flex;gap:18px;align-items:flex-start;padding:22px 0;border-bottom:1px solid #e8edf3; }
    .rlms-page .rlms-step:last-child { border-bottom:0; }
    .rlms-page .rlms-step-no { flex:0 0 42px;width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#174b83;color:#fff;font-weight:800; }
    .rlms-page .rlms-step h3 { color:#173b61;font-size:18px;font-weight:750;margin:0 0 6px; }
    .rlms-page .rlms-step p { color:#68788a;line-height:1.7;margin:0; }
    .rlms-page .rlms-band { background:#f3f7fb; }
    .rlms-page .rlms-cta { padding:55px;border-radius:18px;background:linear-gradient(110deg,#12365c,#1d5b91);color:#fff;display:flex;align-items:center;justify-content:space-between;gap:25px; }
    .rlms-page .rlms-cta h2 { color:#fff;font-size:clamp(25px,3vw,34px);font-weight:800;margin:0 0 10px; }
    .rlms-page .rlms-cta p { color:rgba(255,255,255,.8);margin:0;line-height:1.7; }
    @media(max-width:767px){.rlms-page .rlms-hero{padding:70px 0}.rlms-page .rlms-section{padding:60px 0}.rlms-page .rlms-cta{padding:30px;display:block}.rlms-page .rlms-cta .rlms-btn{margin-top:22px}}
</style>

<div class="rlms-page">
    <!-- Hero -->
    <section class="rlms-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-8">
                    <span class="rlms-kicker">Railway Operations Solution</span>
                    <h1>Railway Laundry<br>Management System (RLMS)</h1>
                    <p>Streamline railway linen and laundry operations with a structured digital management solution. Monitor linen movement, laundry activities, service status and operational records through a centralized platform.</p>
                    <a href="{{ url('/contact') }}" class="rlms-btn">Talk to Our Team <i class="ph ph-arrow-up-right"></i></a>
                </div>
                <div class="col-lg-4 d-none d-lg-block">
                    <div class="rlms-visual" style="min-height:290px;background:rgba(255,255,255,.96)">
                        <div class="rlms-laundry-icon">
                            <i class="ph ph-washing-machine"></i>
                            <strong>Railway Laundry Operations</strong>
                            <span class="d-block mt-2 text-secondary">Digital Management Platform</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Overview -->
    <section class="rlms-section">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="rlms-eyebrow">About RLMS</div>
                    <h2 class="rlms-heading">Better visibility across railway laundry operations</h2>
                    <p class="rlms-lead">The Railway Laundry Management System is designed to help organize and monitor linen-related activities in railway operations. It provides a digital approach to recording processes, tracking operational updates and accessing information from one place.</p>
                    <p class="rlms-lead mb-0">The platform can support improved coordination between teams and help management review activity records and service progress.</p>
                </div>
                <div class="col-lg-6">
                    <div class="rlms-visual">
                        <div class="rlms-laundry-icon">
                            <i class="ph ph-t-shirt"></i>
                            <strong>Linen & Laundry Management</strong>
                            <span class="d-block mt-2 text-secondary">Organized • Trackable • Centralized</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="rlms-section rlms-band">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width:760px">
                <div class="rlms-eyebrow">System Features</div>
                <h2 class="rlms-heading">A connected approach to laundry management</h2>
                <p class="rlms-lead">Bring key laundry and linen activities into a structured digital workflow.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="rlms-card"><div class="rlms-card-icon"><i class="ph ph-package"></i></div><h3>Linen Inventory</h3><p>Maintain organized records of linen stock, availability and related inventory movements.</p></div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="rlms-card"><div class="rlms-card-icon"><i class="ph ph-arrows-left-right"></i></div><h3>Linen Movement Tracking</h3><p>Record linen issue, receipt and transfer activities to improve operational visibility.</p></div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="rlms-card"><div class="rlms-card-icon"><i class="ph ph-washing-machine"></i></div><h3>Laundry Processing</h3><p>Organize laundry process records and monitor the progress of assigned activities.</p></div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="rlms-card"><div class="rlms-card-icon"><i class="ph ph-clipboard-text"></i></div><h3>Digital Records</h3><p>Keep operational entries and activity history accessible through a centralized system.</p></div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="rlms-card"><div class="rlms-card-icon"><i class="ph ph-chart-line-up"></i></div><h3>Reports & Monitoring</h3><p>Review available operational information and reports to support management decisions.</p></div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="rlms-card"><div class="rlms-card-icon"><i class="ph ph-users-three"></i></div><h3>Team Coordination</h3><p>Support coordination between teams involved in linen handling and laundry operations.</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Workflow -->
    <section class="rlms-section">
        <div class="container">
            <div class="row gy-5 align-items-center">
                <div class="col-lg-5">
                    <div class="rlms-eyebrow">Operational Workflow</div>
                    <h2 class="rlms-heading">From linen tracking to operational review</h2>
                    <p class="rlms-lead">A clear workflow helps teams maintain consistent records and gives management a better view of day-to-day activities.</p>
                </div>
                <div class="col-lg-7">
                    <div class="rlms-step"><div class="rlms-step-no">01</div><div><h3>Record Linen Stock</h3><p>Enter and maintain the available linen and inventory details.</p></div></div>
                    <div class="rlms-step"><div class="rlms-step-no">02</div><div><h3>Update Linen Movement</h3><p>Record issue, receipt and transfer details as part of the workflow.</p></div></div>
                    <div class="rlms-step"><div class="rlms-step-no">03</div><div><h3>Monitor Laundry Activities</h3><p>Update laundry processing information and activity status.</p></div></div>
                    <div class="rlms-step"><div class="rlms-step-no">04</div><div><h3>Review Reports</h3><p>Access recorded information for operational monitoring and review.</p></div></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="rlms-section rlms-band">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width:740px">
                <div class="rlms-eyebrow">Why Softmech RLMS</div>
                <h2 class="rlms-heading">Bring more control to railway laundry operations</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3"><div class="rlms-card"><div class="rlms-card-icon"><i class="ph ph-eye"></i></div><h3>Improved Visibility</h3><p>View recorded activities and process updates in one place.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="rlms-card"><div class="rlms-card-icon"><i class="ph ph-clock"></i></div><h3>Timely Updates</h3><p>Keep operational information updated as work progresses.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="rlms-card"><div class="rlms-card-icon"><i class="ph ph-folder-open"></i></div><h3>Centralized Records</h3><p>Organize information for easier access and review.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="rlms-card"><div class="rlms-card-icon"><i class="ph ph-chart-pie-slice"></i></div><h3>Informed Decisions</h3><p>Use available reports to support operational planning.</p></div></div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="rlms-section">
        <div class="container">
            <div class="rlms-cta">
                <div><h2>Looking to streamline railway laundry management?</h2><p>Connect with Softmech Solutions to discuss the Railway Laundry Management System.</p></div>
                <a href="{{ url('/contact') }}" class="rlms-btn">Contact Us <i class="ph ph-arrow-right"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
