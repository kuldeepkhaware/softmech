@extends('layouts.app')

@section('title', 'Face Recognition Attendance System | Softmech Solutions')

@section('content')
<style>
    .face-page{--face-blue:#174b8c;--face-teal:#078b83;--face-ink:#172b4d;--face-muted:#66758a;color:var(--face-ink)}
    .face-hero{position:relative;overflow:hidden;padding:100px 0 85px;background:linear-gradient(120deg,#092d59 0%,#174b8c 58%,#087f83 100%);color:#fff}
    .face-hero:before,.face-hero:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.14);border-radius:50%;pointer-events:none}
    .face-hero:before{width:520px;height:520px;right:-120px;top:-270px}.face-hero:after{width:350px;height:350px;right:70px;bottom:-260px}
    .face-hero .eyebrow{display:inline-flex;align-items:center;gap:9px;padding:8px 15px;border:1px solid rgba(255,255,255,.28);border-radius:30px;background:rgba(255,255,255,.09);font-size:13px;font-weight:700;letter-spacing:.5px}
    .face-hero h1{max-width:760px;margin:22px 0 18px;color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800}
    .face-hero p{max-width:680px;color:rgba(255,255,255,.83);font-size:17px;line-height:1.8}
    .face-visual{min-height:310px;display:flex;align-items:center;justify-content:center}
    .face-preview{width:min(100%,390px);padding:24px;border:1px solid rgba(255,255,255,.28);border-radius:25px;background:rgba(255,255,255,.12);box-shadow:0 25px 70px rgba(0,0,0,.22);backdrop-filter:blur(10px)}
    .face-preview-head{display:flex;justify-content:space-between;align-items:center;color:#fff;font-weight:700;margin-bottom:18px}
    .face-scan{width:118px;height:118px;display:grid;place-items:center;margin:8px auto 15px;border:2px solid #35d1b5;border-radius:28px;color:#fff;font-size:54px;position:relative}
    .face-scan:after{content:"";position:absolute;left:12px;right:12px;top:50%;height:2px;background:#35d1b5;box-shadow:0 0 12px #35d1b5}
    .face-preview-card{padding:15px;margin:10px 0;border-radius:14px;background:#fff;color:#17365f}
    .face-preview-card small{display:block;color:#708198;margin-bottom:4px}
    .face-section{padding:82px 0}.face-section.soft{background:#f4f8fc}
    .face-kicker{color:var(--face-teal);font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}
    .face-heading{max-width:760px;margin:10px auto 14px;color:var(--face-ink);font-size:clamp(28px,3.5vw,42px);font-weight:800;line-height:1.2}
    .face-desc{max-width:760px;margin:0 auto;color:var(--face-muted);line-height:1.8}
    .face-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:18px;background:#fff;transition:.25s ease}
    .face-card:hover{transform:translateY(-6px);border-color:#b8d8e7;box-shadow:0 18px 42px rgba(20,58,94,.09)}
    .face-icon{width:54px;height:54px;display:grid;place-items:center;margin-bottom:19px;border-radius:15px;background:#eaf5f7;color:var(--face-teal);font-size:25px}
    .face-card h3{margin-bottom:10px;font-size:19px;font-weight:750}.face-card p{margin:0;color:var(--face-muted);font-size:14px;line-height:1.75}
    .face-step{display:flex;gap:16px;padding:21px 0;border-bottom:1px solid #e8eef4}.face-step:last-child{border:0}
    .face-step-no{flex:0 0 42px;width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:#eaf5f7;color:var(--face-teal);font-weight:800}
    .face-step h3{font-size:18px;font-weight:750;margin:0 0 6px}.face-step p{margin:0;color:var(--face-muted);font-size:14px;line-height:1.7}
    .face-highlight{padding:34px;border-radius:22px;background:linear-gradient(135deg,#103d70,#087f83);color:#fff}
    .face-highlight h2{color:#fff;font-weight:800}.face-highlight p{color:rgba(255,255,255,.82);line-height:1.8}
    .face-check{display:flex;gap:10px;margin:13px 0;color:inherit}.face-check i{color:#39d1b7;margin-top:3px}
    .face-cta{padding:62px 25px;border-radius:24px;background:#edf5fa;text-align:center}.face-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--face-ink)}.face-cta p{max-width:680px;margin:12px auto 25px;color:var(--face-muted);line-height:1.8}
    @media(max-width:767px){.face-hero{padding:70px 0 55px}.face-visual{margin-top:30px;min-height:auto}.face-section{padding:58px 0}.face-highlight{padding:25px}}
</style>

<div class="face-page">
    <section class="face-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="eyebrow"><i class="ph ph-scan-face"></i> INTELLIGENT ATTENDANCE TECHNOLOGY</span>
                    <h1>Face Recognition Attendance System</h1>
                    <p>Modernise workforce attendance with face recognition technology. Capture attendance through supported devices, maintain digital records and give authorised teams a clearer view of employee presence.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg">Request a Demo <i class="ph ph-arrow-up-right ms-2"></i></a>
                        <a href="#face-features" class="btn btn-outline-light btn-lg">Explore Features</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="face-visual">
                        <div class="face-preview">
                            <div class="face-preview-head"><span><i class="ph ph-scan-face me-2"></i>Face Attendance</span><i class="ph ph-dots-three-outline"></i></div>
                            <div class="face-scan"><i class="ph ph-user"></i></div>
                            <div class="text-center text-white fw-semibold mb-3">Face Verification</div>
                            <div class="face-preview-card d-flex justify-content-between align-items-center"><span><i class="ph ph-check-circle text-success me-2"></i>Identity Status</span><strong class="text-success">Verified</strong></div>
                            <div class="face-preview-card d-flex justify-content-between align-items-center"><span><i class="ph ph-clock me-2"></i>Attendance</span><strong>Recorded</strong></div>
                            <div class="face-preview-card d-flex justify-content-between align-items-center"><span><i class="ph ph-map-pin me-2"></i>Location</span><strong>Captured*</strong></div>
                            <small class="text-white-50">Illustrative screen; features depend on deployment configuration</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="face-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="face-kicker">Face-based verification</span>
                <h2 class="face-heading">A convenient and contactless way to record attendance</h2>
                <p class="face-desc">Face recognition attendance helps organisations move beyond manual registers and maintain a consistent digital record of employee check-in and check-out activity.</p>
            </div>
            <div class="row g-4" id="face-features">
                @php
                    $faceFeatures = [
                        ['ph-scan-face','Face Recognition','Capture employee attendance using face recognition-enabled devices.'],
                        ['ph-user-check','Employee Verification','Associate attendance entries with registered employee profiles.'],
                        ['ph-clock','Check-in & Check-out','Maintain digital records of employee arrival and departure times.'],
                        ['ph-map-pin-line','Geo-tagging Support','Capture location details where geo-tagging is enabled in the deployment.'],
                        ['ph-calendar-check','Attendance History','Review daily attendance entries and employee attendance history.'],
                        ['ph-shield-check','Access Control','Support authorised access to attendance information and management screens.'],
                        ['ph-chart-bar','Reports & Analytics','View attendance summaries and generate reports for administration.'],
                        ['ph-device-mobile','Device-based Access','Use compatible mobile or face recognition devices as configured.'],
                    ];
                @endphp
                @foreach($faceFeatures as $feature)
                    <div class="col-md-6 col-lg-3">
                        <div class="face-card">
                            <div class="face-icon"><i class="ph {{ $feature[0] }}"></i></div>
                            <h3>{{ $feature[1] }}</h3>
                            <p>{{ $feature[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="face-section soft">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="face-kicker">How it works</span>
                    <h2 class="face-heading" style="margin-left:0">A straightforward face attendance process</h2>
                    <p class="face-desc" style="margin-left:0">Register employees, capture attendance through a supported device and review attendance information through the configured system.</p>
                    <div class="face-step"><span class="face-step-no">01</span><div><h3>Employee Registration</h3><p>Create employee profiles and register face data in accordance with the configured process.</p></div></div>
                    <div class="face-step"><span class="face-step-no">02</span><div><h3>Face Capture</h3><p>Employee presents their face to a compatible device for attendance capture.</p></div></div>
                    <div class="face-step"><span class="face-step-no">03</span><div><h3>Verification</h3><p>The system checks the captured face against registered information, subject to device and configuration capabilities.</p></div></div>
                    <div class="face-step"><span class="face-step-no">04</span><div><h3>Attendance Record</h3><p>Successful attendance entries are stored for authorised review and reporting.</p></div></div>
                </div>
                <div class="col-lg-7">
                    <div class="face-highlight">
                        <span class="text-uppercase fw-bold small" style="letter-spacing:1.5px">Why face attendance?</span>
                        <h2 class="mt-3 mb-3">Clearer workforce records with contactless verification</h2>
                        <p>Face-based attendance can make daily attendance capture convenient while helping authorised teams review employee attendance information in a structured way.</p>
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="face-check"><i class="ph-fill ph-check-circle"></i><span>Contactless attendance capture</span></div>
                                <div class="face-check"><i class="ph-fill ph-check-circle"></i><span>Digital attendance history</span></div>
                                <div class="face-check"><i class="ph-fill ph-check-circle"></i><span>Employee-wise records</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="face-check"><i class="ph-fill ph-check-circle"></i><span>Faster attendance review</span></div>
                                <div class="face-check"><i class="ph-fill ph-check-circle"></i><span>Optional geo-tagging support</span></div>
                                <div class="face-check"><i class="ph-fill ph-check-circle"></i><span>Consolidated reports</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="face-section">
        <div class="container">
            <div class="face-cta">
                <span class="face-kicker">Softmech Solutions</span>
                <h2>Make employee attendance smarter with face recognition</h2>
                <p>Contact our team to discuss your workforce attendance needs and the right face recognition solution for your organisation.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">Contact Our Team <i class="ph ph-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
