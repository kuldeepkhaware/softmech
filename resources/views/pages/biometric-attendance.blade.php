@extends('layouts.app')

@section('title', 'Biometric Attendance System | Softmech Solutions')

@section('content')
<style>
    .bio-page{--bio-blue:#174b8c;--bio-teal:#078b83;--bio-ink:#172b4d;--bio-muted:#66758a;color:var(--bio-ink)}
    .bio-hero{position:relative;overflow:hidden;padding:100px 0 85px;background:linear-gradient(120deg,#092d59 0%,#174b8c 58%,#087f83 100%);color:#fff}
    .bio-hero:before,.bio-hero:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.14);border-radius:50%;pointer-events:none}
    .bio-hero:before{width:520px;height:520px;right:-120px;top:-270px}.bio-hero:after{width:350px;height:350px;right:70px;bottom:-260px}
    .bio-hero .eyebrow{display:inline-flex;align-items:center;gap:9px;padding:8px 15px;border:1px solid rgba(255,255,255,.28);border-radius:30px;background:rgba(255,255,255,.09);font-size:13px;font-weight:700;letter-spacing:.5px}
    .bio-hero h1{max-width:760px;margin:22px 0 18px;color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800}
    .bio-hero p{max-width:680px;color:rgba(255,255,255,.83);font-size:17px;line-height:1.8}
    .bio-visual{min-height:310px;display:flex;align-items:center;justify-content:center}
    .bio-preview{width:min(100%,390px);padding:24px;border:1px solid rgba(255,255,255,.28);border-radius:25px;background:rgba(255,255,255,.12);box-shadow:0 25px 70px rgba(0,0,0,.22);backdrop-filter:blur(10px)}
    .bio-preview-head{display:flex;justify-content:space-between;align-items:center;color:#fff;font-weight:700;margin-bottom:18px}
    .bio-preview-card{padding:16px;margin:10px 0;border-radius:14px;background:#fff;color:#17365f}
    .bio-preview-card small{display:block;color:#708198;margin-bottom:5px}
    .bio-face{width:64px;height:64px;display:grid;place-items:center;margin:0 auto 12px;border-radius:50%;background:#e8f4f5;color:#078b83;font-size:32px}
    .bio-section{padding:82px 0}.bio-section.soft{background:#f4f8fc}
    .bio-kicker{color:var(--bio-teal);font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}
    .bio-heading{max-width:760px;margin:10px auto 14px;color:var(--bio-ink);font-size:clamp(28px,3.5vw,42px);font-weight:800;line-height:1.2}
    .bio-desc{max-width:760px;margin:0 auto;color:var(--bio-muted);line-height:1.8}
    .bio-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:18px;background:#fff;transition:.25s ease}
    .bio-card:hover{transform:translateY(-6px);border-color:#b8d8e7;box-shadow:0 18px 42px rgba(20,58,94,.09)}
    .bio-icon{width:54px;height:54px;display:grid;place-items:center;margin-bottom:19px;border-radius:15px;background:#eaf5f7;color:var(--bio-teal);font-size:25px}
    .bio-card h3{margin-bottom:10px;font-size:19px;font-weight:750}.bio-card p{margin:0;color:var(--bio-muted);font-size:14px;line-height:1.75}
    .bio-step{display:flex;gap:16px;padding:21px 0;border-bottom:1px solid #e8eef4}.bio-step:last-child{border:0}
    .bio-step-no{flex:0 0 42px;width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:#eaf5f7;color:var(--bio-teal);font-weight:800}
    .bio-step h3{font-size:18px;font-weight:750;margin:0 0 6px}.bio-step p{margin:0;color:var(--bio-muted);font-size:14px;line-height:1.7}
    .bio-highlight{padding:34px;border-radius:22px;background:linear-gradient(135deg,#103d70,#087f83);color:#fff}
    .bio-highlight h2{color:#fff;font-weight:800}.bio-highlight p{color:rgba(255,255,255,.82);line-height:1.8}
    .bio-check{display:flex;gap:10px;margin:13px 0;color:inherit}.bio-check i{color:#39d1b7;margin-top:3px}
    .bio-cta{padding:62px 25px;border-radius:24px;background:#edf5fa;text-align:center}.bio-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--bio-ink)}.bio-cta p{max-width:680px;margin:12px auto 25px;color:var(--bio-muted);line-height:1.8}
    @media(max-width:767px){.bio-hero{padding:70px 0 55px}.bio-visual{margin-top:30px;min-height:auto}.bio-section{padding:58px 0}.bio-highlight{padding:25px}}
</style>

<div class="bio-page">
    <section class="bio-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="eyebrow"><i class="ph ph-fingerprint"></i> SMART WORKFORCE MANAGEMENT</span>
                    <h1>Biometric Attendance System</h1>
                    <p>Make workforce attendance more organised with biometric and face recognition-based attendance solutions. Record employee check-ins, monitor attendance activity and access structured attendance information.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg">Request a Demo <i class="ph ph-arrow-up-right ms-2"></i></a>
                        <a href="#bio-features" class="btn btn-outline-light btn-lg">Explore Features</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="bio-visual">
                        <div class="bio-preview">
                            <div class="bio-preview-head"><span><i class="ph ph-fingerprint me-2"></i>Attendance System</span><i class="ph ph-dots-three-outline"></i></div>
                            <div class="bio-preview-card text-center">
                                <div class="bio-face"><i class="ph ph-scan-face"></i></div>
                                <strong>Face Recognition</strong>
                                <small>Illustrative attendance screen</small>
                            </div>
                            <div class="bio-preview-card d-flex justify-content-between align-items-center"><span><i class="ph ph-user-check text-success me-2"></i>Attendance Status</span><strong class="text-success">Recorded</strong></div>
                            <div class="bio-preview-card d-flex justify-content-between align-items-center"><span><i class="ph ph-map-pin me-2"></i>Location Details</span><strong>Available</strong></div>
                            <div class="bio-preview-card d-flex justify-content-between align-items-center"><span><i class="ph ph-chart-bar me-2"></i>Attendance Reports</span><strong>Updated</strong></div>
                            <small class="text-white-50">Illustrative application preview</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bio-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="bio-kicker">Smart attendance tracking</span>
                <h2 class="bio-heading">Reliable attendance records with modern verification options</h2>
                <p class="bio-desc">A digital attendance platform can help organisations maintain structured workforce records, simplify attendance review and improve visibility for administrators and supervisors.</p>
            </div>
            <div class="row g-4" id="bio-features">
                @php
                    $bioFeatures = [
                        ['ph-scan-face','Face Recognition','Verify employee attendance through face recognition-enabled devices.'],
                        ['ph-fingerprint','Fingerprint Attendance','Support fingerprint-based attendance capture where compatible devices are deployed.'],
                        ['ph-map-pin-line','Geo-tagged Attendance','Capture location information with attendance entries where enabled.'],
                        ['ph-clock','Check-in & Check-out','Maintain employee in-time and out-time records in a digital format.'],
                        ['ph-calendar-check','Attendance Management','Review daily attendance, working days and attendance history.'],
                        ['ph-users-three','Employee Management','Organise employee profiles and related attendance information.'],
                        ['ph-chart-line-up','Reports & Analytics','Access attendance summaries and reports for review.'],
                        ['ph-device-mobile','Mobile-friendly Access','Support attendance workflows through compatible mobile devices.'],
                    ];
                @endphp
                @foreach($bioFeatures as $feature)
                    <div class="col-md-6 col-lg-3">
                        <div class="bio-card">
                            <div class="bio-icon"><i class="ph {{ $feature[0] }}"></i></div>
                            <h3>{{ $feature[1] }}</h3>
                            <p>{{ $feature[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bio-section soft">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="bio-kicker">How it works</span>
                    <h2 class="bio-heading" style="margin-left:0">A simple digital attendance workflow</h2>
                    <p class="bio-desc" style="margin-left:0">Capture attendance, associate it with employee records and make the information available for authorised review.</p>
                    <div class="bio-step"><span class="bio-step-no">01</span><div><h3>Employee Registration</h3><p>Set up employee profiles and configure supported biometric credentials.</p></div></div>
                    <div class="bio-step"><span class="bio-step-no">02</span><div><h3>Attendance Capture</h3><p>Employees record attendance using the configured face or fingerprint method.</p></div></div>
                    <div class="bio-step"><span class="bio-step-no">03</span><div><h3>Verification & Review</h3><p>Attendance entries can be reviewed by authorised supervisors and administrators.</p></div></div>
                    <div class="bio-step"><span class="bio-step-no">04</span><div><h3>Reports & Records</h3><p>Use attendance history and summaries for workforce administration.</p></div></div>
                </div>
                <div class="col-lg-7">
                    <div class="bio-highlight">
                        <span class="text-uppercase fw-bold small" style="letter-spacing:1.5px">Business benefits</span>
                        <h2 class="mt-3 mb-3">Improve workforce attendance visibility</h2>
                        <p>Digitally maintained attendance information can help reduce manual record handling and give authorised teams a consistent view of workforce attendance.</p>
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="bio-check"><i class="ph-fill ph-check-circle"></i><span>Structured employee records</span></div>
                                <div class="bio-check"><i class="ph-fill ph-check-circle"></i><span>Faster attendance review</span></div>
                                <div class="bio-check"><i class="ph-fill ph-check-circle"></i><span>Digital check-in history</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="bio-check"><i class="ph-fill ph-check-circle"></i><span>Biometric verification options</span></div>
                                <div class="bio-check"><i class="ph-fill ph-check-circle"></i><span>Location-linked records</span></div>
                                <div class="bio-check"><i class="ph-fill ph-check-circle"></i><span>Attendance reporting</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bio-section">
        <div class="container">
            <div class="bio-cta">
                <span class="bio-kicker">Softmech Solutions</span>
                <h2>Bring smarter attendance management to your organisation</h2>
                <p>Connect with our team to discuss your employee attendance requirements and the right biometric or face recognition workflow for your operations.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">Contact Our Team <i class="ph ph-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
