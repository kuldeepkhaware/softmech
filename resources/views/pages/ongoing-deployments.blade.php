@extends('layouts.app')

@section('content')
<style>
.ongoing-page{--od-navy:#102d4b;--od-blue:#1769a6;--od-teal:#109b8d;--od-muted:#718196;color:#4c5d70;background:#fff}
.ongoing-page *{box-sizing:border-box}
.ongoing-page .od-hero{position:relative;overflow:hidden;padding:105px 0 90px;background:linear-gradient(115deg,#0b2743 0%,#14547f 65%,#087f80 100%);color:#fff}
.ongoing-page .od-hero:after{content:"";position:absolute;width:480px;height:480px;border:1px solid rgba(255,255,255,.12);border-radius:50%;right:-120px;top:-190px;box-shadow:0 0 0 55px rgba(255,255,255,.035),0 0 0 110px rgba(255,255,255,.025)}
.ongoing-page .od-eyebrow{display:inline-flex;align-items:center;gap:9px;border:1px solid rgba(255,255,255,.3);border-radius:30px;padding:9px 15px;color:#d9f5f0;font-size:12px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase}
.ongoing-page .od-hero h1{max-width:820px;margin:22px 0 16px;color:#fff;font-size:clamp(38px,5vw,62px);line-height:1.08;font-weight:850}
.ongoing-page .od-hero p{max-width:730px;color:rgba(255,255,255,.84);font-size:17px;line-height:1.8}
.ongoing-page .od-btn{display:inline-flex;align-items:center;gap:9px;margin-top:14px;padding:14px 23px;border-radius:8px;background:#16a294;color:#fff;text-decoration:none;font-weight:800}
.ongoing-page .od-section{padding:78px 0}
.ongoing-page .od-soft{background:#f3f7fa}
.ongoing-page .od-kicker{color:var(--od-teal);font-size:12px;font-weight:850;letter-spacing:1.5px;text-transform:uppercase}
.ongoing-page .od-title{margin:11px 0 14px;color:var(--od-navy);font-size:clamp(29px,3.5vw,42px);font-weight:850;line-height:1.2}
.ongoing-page .od-lead{max-width:820px;color:var(--od-muted);line-height:1.8}
.ongoing-page .od-card{height:100%;padding:27px;border:1px solid #e1eaf1;border-radius:17px;background:#fff;box-shadow:0 10px 28px rgba(16,45,75,.055);transition:.25s}
.ongoing-page .od-card:hover{transform:translateY(-4px);box-shadow:0 16px 34px rgba(16,45,75,.1)}
.ongoing-page .od-icon{display:grid;place-items:center;width:56px;height:56px;margin-bottom:17px;border-radius:15px;background:#e8f5f4;color:#0b8e83;font-size:27px}
.ongoing-page .od-card h3{margin:0 0 9px;color:var(--od-navy);font-size:19px;font-weight:850}
.ongoing-page .od-card p{margin:0;color:var(--od-muted);font-size:14px;line-height:1.75}
.ongoing-page .od-status{display:inline-flex;align-items:center;gap:7px;padding:7px 11px;border-radius:30px;background:#fff4dc;color:#8a5a08;font-size:11px;font-weight:850;letter-spacing:.5px;text-transform:uppercase}
.ongoing-page .od-status:before{content:"";width:7px;height:7px;border-radius:50%;background:#e2a12b;box-shadow:0 0 0 4px rgba(226,161,43,.15)}
.ongoing-page .od-attendance{overflow:hidden;border:1px solid #dce9f1;border-radius:22px;background:linear-gradient(135deg,#f4f9fd,#eef9f6);padding:clamp(24px,4vw,42px)}
.ongoing-page .od-attendance h3{color:var(--od-navy);font-size:22px;font-weight:850}
.ongoing-page .od-compare{height:100%;padding:24px;border:1px solid #e0e9ef;border-radius:16px;background:#fff}
.ongoing-page .od-compare.new{border-color:#b9e3d9;background:#fbfffd}
.ongoing-page .od-compare .od-icon{margin-bottom:13px}
.ongoing-page .od-arrow{display:grid;place-items:center;color:var(--od-teal);font-size:28px}
.ongoing-page .od-points{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:23px}
.ongoing-page .od-point{display:flex;align-items:center;gap:9px;padding:13px;border:1px solid #dfeae9;border-radius:11px;background:rgba(255,255,255,.8);color:#29465f;font-size:13px;font-weight:750}
.ongoing-page .od-point i{color:#0b9b8b;font-size:19px}
.ongoing-page .od-note{margin:22px 0 0;text-align:center;color:#805c1b;font-size:13px;font-weight:750}
.ongoing-page .od-location{height:100%;padding:22px;border:1px solid #e2eaf0;border-radius:14px;background:#fff}
.ongoing-page .od-location h3{color:var(--od-navy);font-size:17px;font-weight:850}
.ongoing-page .od-location p{margin:0 0 10px;color:var(--od-muted);font-size:14px;line-height:1.65}
.ongoing-page .od-live{display:inline-block;padding:5px 9px;border-radius:20px;background:#e4f6ee;color:#16804d;font-size:10px;font-weight:850;text-transform:uppercase}
.ongoing-page .od-cta{padding:50px 25px;border-radius:18px;background:linear-gradient(110deg,#e7f5f3,#edf3fb);text-align:center}
.ongoing-page .od-cta h2{color:var(--od-navy);font-size:clamp(27px,3vw,38px);font-weight:850}
.ongoing-page .od-cta p{max-width:720px;margin:12px auto 20px;color:var(--od-muted);line-height:1.8}
@media(max-width:767px){.ongoing-page .od-hero{padding:72px 0}.ongoing-page .od-section{padding:55px 0}.ongoing-page .od-points{grid-template-columns:1fr}.ongoing-page .od-arrow{padding:12px 0;transform:rotate(90deg)}}
</style>

<div class="ongoing-page">
    <section class="od-hero">
        <div class="container">
            <div class="position-relative" style="z-index:1">
                <span class="od-eyebrow"><i class="ph ph-train"></i> Indian Railways | Ongoing Deployments</span>
                <h1>Ongoing Railway Deployments & Technology Upgrades</h1>
                <p>Our railway applications continue to support day-to-day housekeeping and cleaning operations. We are also upgrading the OBHS staff attendance process with face recognition and location-based verification.</p>
                <a href="{{ url('/contact') }}" class="od-btn">Discuss a Deployment <i class="ph ph-arrow-up-right"></i></a>
            </div>
        </div>
    </section>

    <section class="od-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="od-kicker">Deployment Portfolio</span>
                <h2 class="od-title">Railway Applications & Operational Solutions</h2>
                <p class="od-lead mx-auto">Digital tools designed to support railway housekeeping, coach cleaning, station cleaning and workforce monitoring activities.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="od-card">
                    <div class="od-icon"><i class="ph ph-train"></i></div>
                    <h3>OBHS Application</h3>
                    <p>On Board Housekeeping Service workflows for coach cleaning reports, staff attendance, linen distribution, passenger feedback and TTE feedback.</p>
                </div></div>
                <div class="col-md-6 col-lg-4"><div class="od-card">
                    <div class="od-icon"><i class="ph ph-broom"></i></div>
                    <h3>MCC Application</h3>
                    <p>Mechanized Coach Cleaning activity records and operational monitoring to help teams coordinate and review cleaning work.</p>
                </div></div>
                <div class="col-md-6 col-lg-4"><div class="od-card">
                    <div class="od-icon"><i class="ph ph-buildings"></i></div>
                    <h3>SAC Application</h3>
                    <p>Station Area Cleaning monitoring with structured field updates and digital records for station cleaning activities.</p>
                </div></div>
            </div>
        </div>
    </section>

    <section class="od-section od-soft" id="attendance-upgrade">
        <div class="container">
            <div class="od-attendance">
                <div class="text-center mb-4">
                    <span class="od-kicker">OBHS Technology Upgrade</span>
                    <h2 class="od-title">Biometric Attendance to Face Recognition</h2>
                    <p class="od-lead mx-auto">Earlier, OBHS staff attendance was recorded through biometric devices. We are now testing a face recognition-based attendance process with GPS location capture.</p>
                </div>
                <div class="row align-items-stretch g-3">
                    <div class="col-md-5">
                        <div class="od-compare">
                            <div class="od-icon"><i class="ph ph-fingerprint"></i></div>
                            <span class="od-kicker">Earlier Process</span>
                            <h3>Biometric Attendance</h3>
                            <p class="text-secondary mb-0">Staff attendance recorded using biometric verification devices in the OBHS workflow.</p>
                        </div>
                    </div>
                    <div class="col-md-2 od-arrow"><i class="ph ph-arrow-right"></i></div>
                    <div class="col-md-5">
                        <div class="od-compare new">
                            <div class="od-icon"><i class="ph ph-scan-face"></i></div>
                            <span class="od-kicker">New Attendance Process</span>
                            <h3>Face Recognition + GPS</h3>
                            <p class="text-secondary mb-0">The upgraded OBHS attendance workflow is being tested with face recognition and location capture.</p>
                            <div class="mt-3"><span class="od-status">Testing in Progress</span></div>
                        </div>
                    </div>
                </div>
                <div class="od-points">
                    <div class="od-point"><i class="ph ph-user-focus"></i> Face-based staff verification</div>
                    <div class="od-point"><i class="ph ph-map-pin-area"></i> GPS location capture</div>
                    <div class="od-point"><i class="ph ph-clock"></i> Attendance date & time</div>
                </div>
                <p class="od-note">The face recognition and GPS attendance upgrade is currently under testing.</p>
            </div>
        </div>
    </section>

    <section class="od-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="od-kicker">Deployment Coverage</span>
                <h2 class="od-title">Railway Locations</h2>
                <p class="od-lead mx-auto">Softmech applications are running across multiple railway locations. The following coverage reflects the locations shared by Softmech.</p>
            </div>
            <div class="row g-3">
                @php
                    $locations = [
                        ['Delhi Railway Locations','Delhi, New Delhi, H. Nizamuddin, Anand Vihar','OBHS','High'],
                        ['Uttar Pradesh Railway Locations','Lucknow, Varanasi, Prayagraj','OBHS / MCC','High'],
                        ['Mumbai Railway Locations','Mumbai, LTT, Bandra','OBHS / MCC','High'],
                        ['Rajasthan Railway Locations','Jaipur, Jodhpur, Ajmer','OBHS','High'],
                        ['Patna Railway Locations','Patna, Danapur, Rajendra Nagar','OBHS','High'],
                        ['Kolkata Railway Locations','Howrah, Santragachi, Sealdah','OBHS / MCC','High'],
                        ['Chennai Railway Locations','Chennai, Basin Bridge, Tambaram','OBHS','High'],
                        ['East Coast Railway Locations','Bhubaneswar, Puri, Visakhapatnam','OBHS / MCC','Medium'],
                        ['Hyderabad Railway Locations','Secunderabad, Kacheguda, Hyderabad','OBHS','Medium'],
                        ['Karnataka Railway Locations','Bengaluru, Mysuru, Hubballi','OBHS','Medium'],
                    ];
                @endphp
                @foreach($locations as $location)
                    <div class="col-md-6">
                        <div class="od-location">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <span class="od-kicker">{{ $location[3] }} Priority</span>
                                <span class="od-live">Application Running</span>
                            </div>
                            <h3><i class="ph ph-map-pin-area me-2"></i>{{ $location[0] }}</h3>
                            <p>{{ $location[1] }}</p>
                            <strong class="text-dark">Applications: {{ $location[2] }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="od-section od-soft">
        <div class="container">
            <div class="od-cta">
                <span class="od-kicker">Railway Digital Solutions</span>
                <h2>Building Smarter Railway Operations</h2>
                <p>Connect with Softmech to discuss OBHS, MCC, SAC and workforce attendance technology for railway operations.</p>
                <a href="{{ url('/contact') }}" class="od-btn">Get in Touch <i class="ph ph-arrow-right"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
