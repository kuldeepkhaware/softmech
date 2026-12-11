@extends('layouts.app')

@section('title', 'OBHS – On Board Housekeeping Service | Softmech Solutions')

@section('content')

<!-- Page Banner -->
<section class="position-relative overflow-hidden py-5" style="background: linear-gradient(115deg, #101d49 0%, #174a83 58%, #1676a5 100%);">
    <div class="container py-5 position-relative">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="d-inline-flex align-items-center gap-2 text-white fw-semibold mb-3">
                    <i class="ph ph-train"></i> RAILWAY DIGITAL SOLUTIONS
                </span>
                <h1 class="display-4 fw-bold text-white mb-3">On Board Housekeeping Service (OBHS)</h1>
                <p class="text-white fs-5 mb-4" style="max-width: 650px; opacity:.9;">
                    A smart digital platform to monitor coach cleaning, staff attendance, linen distribution and service quality across railway operations.
                </p>
                <a href="{{ url('/contact') }}" class="btn btn-light rounded-pill px-4 py-3 fw-semibold">
                    Talk to Our Team <i class="ph ph-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="col-lg-5 text-center">
                <img src="{{ asset('assets/images/railway/obhs-hero.png') }}" alt="OBHS Railway Housekeeping Management" class="img-fluid" onerror="this.style.display='none'">
            </div>
        </div>
    </div>
</section>

<!-- Introduction -->
<section class="py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <span class="text-uppercase fw-bold small" style="color:#1976b9; letter-spacing:2px;">About the Solution</span>
                <h2 class="display-6 fw-bold mt-2 mb-3">Smarter housekeeping management for better passenger experience</h2>
                <p class="text-secondary">
                    Softmech's OBHS solution helps railway housekeeping contractors and supervisors manage day-to-day onboard cleaning activities through a centralized digital platform.
                </p>
                <p class="text-secondary mb-0">
                    From attendance and coach-wise cleaning reports to linen distribution and passenger feedback, the platform brings key service activities together for better visibility and control.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="rounded-4 overflow-hidden bg-light p-3">
                    <img src="{{ asset('assets/images/railway/obhs-overview.jpg') }}" alt="On board housekeeping service" class="img-fluid w-100 rounded-3" onerror="this.style.display='none'">
                    <div class="row g-3 mt-1">
                        <div class="col-6"><div class="bg-white rounded-3 p-3 h-100"><h3 class="fw-bold mb-1" style="color:#1976b9;">Digital</h3><p class="small text-secondary mb-0">Workforce and service records</p></div></div>
                        <div class="col-6"><div class="bg-white rounded-3 p-3 h-100"><h3 class="fw-bold mb-1" style="color:#1976b9;">Real-time</h3><p class="small text-secondary mb-0">Operational monitoring</p></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key Features -->
<section class="py-5 bg-light">
    <div class="container py-lg-4">
        <div class="text-center mx-auto mb-5" style="max-width:760px;">
            <span class="text-uppercase fw-bold small" style="color:#1976b9; letter-spacing:2px;">Platform Features</span>
            <h2 class="display-6 fw-bold mt-2">Complete control over onboard housekeeping operations</h2>
            <p class="text-secondary mb-0">A connected workflow for contractors, housekeeping teams and railway supervisors.</p>
        </div>
        <div class="row g-4">
            @php
                $obhsFeatures = [
                    ['ph-broom', 'Coach Cleaning Reporting', 'Record and monitor coach-wise cleaning activities and service status.'],
                    ['ph-fingerprint', 'Biometric & Face Attendance', 'Capture staff attendance using biometric and face detection technology.'],
                    ['ph-map-pin', 'Geo-tagged Attendance', 'Associate attendance records with location for improved workforce visibility.'],
                    ['ph-bed', 'Linen Distribution', 'Maintain digital records of linen distribution and related service activities.'],
                    ['ph-warning-circle', 'Penalty Management', 'Record service-related penalties and track them through the system.'],
                    ['ph-chat-circle-dots', 'Passenger Feedback', 'Collect online passenger feedback to understand service quality.'],
                    ['ph-clipboard-text', 'TTE Feedback', 'Capture feedback from TTEs for better monitoring and follow-up.'],
                    ['ph-chart-line-up', 'Centralized Monitoring', 'View operational information and service records from one platform.'],
                ];
            @endphp
            @foreach($obhsFeatures as $feature)
                <div class="col-md-6 col-lg-3">
                    <div class="bg-white rounded-4 p-4 h-100 shadow-sm">
                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-3" style="width:58px;height:58px;background:#eaf4fb;color:#176da8;font-size:28px;">
                            <i class="ph {{ $feature[0] }}"></i>
                        </div>
                        <h5 class="fw-bold mb-2">{{ $feature[1] }}</h5>
                        <p class="text-secondary small mb-0">{{ $feature[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Workflow -->
<section class="py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center gy-4">
            <div class="col-lg-5">
                <span class="text-uppercase fw-bold small" style="color:#1976b9; letter-spacing:2px;">How It Works</span>
                <h2 class="display-6 fw-bold mt-2 mb-3">A connected workflow from attendance to feedback</h2>
                <p class="text-secondary">The OBHS platform brings important housekeeping activities into a structured digital process, helping teams record work and supervisors review service delivery.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary rounded-pill px-4 py-3">Enquire About OBHS <i class="ph ph-arrow-right ms-2"></i></a>
            </div>
            <div class="col-lg-7">
                <div class="d-flex gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold text-white" style="width:44px;height:44px;background:#176da8;">01</div>
                    <div><h5 class="fw-bold mb-1">Staff Attendance</h5><p class="text-secondary mb-0">Record workforce attendance with biometric, face detection and geo-tagging.</p></div>
                </div>
                <div class="border-start ms-3 my-2" style="height:22px;border-color:#cbd8e4!important;"></div>
                <div class="d-flex gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold text-white" style="width:44px;height:44px;background:#176da8;">02</div>
                    <div><h5 class="fw-bold mb-1">Cleaning & Linen Activities</h5><p class="text-secondary mb-0">Maintain coach cleaning reports and linen distribution records.</p></div>
                </div>
                <div class="border-start ms-3 my-2" style="height:22px;border-color:#cbd8e4!important;"></div>
                <div class="d-flex gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold text-white" style="width:44px;height:44px;background:#176da8;">03</div>
                    <div><h5 class="fw-bold mb-1">Service Review</h5><p class="text-secondary mb-0">Review passenger and TTE feedback and record applicable penalties.</p></div>
                </div>
                <div class="border-start ms-3 my-2" style="height:22px;border-color:#cbd8e4!important;"></div>
                <div class="d-flex gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold text-white" style="width:44px;height:44px;background:#176da8;">04</div>
                    <div><h5 class="fw-bold mb-1">Centralized Monitoring</h5><p class="text-secondary mb-0">Bring operational records together for easier supervision and follow-up.</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Benefits -->
<section class="py-5" style="background:#101d49;">
    <div class="container py-lg-4">
        <div class="row align-items-center gy-4">
            <div class="col-lg-5">
                <span class="text-uppercase fw-bold small text-info" style="letter-spacing:2px;">Why OBHS</span>
                <h2 class="display-6 fw-bold text-white mt-2 mb-3">More visibility. Better coordination. Digital records.</h2>
                <p class="text-white-50 mb-0">Support housekeeping operations with a single digital workflow designed around the needs of railway service management.</p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    @foreach(['Centralized operational information','Digital attendance records','Coach-wise cleaning visibility','Feedback-based service review'] as $benefit)
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 h-100" style="background:rgba(255,255,255,.09);">
                                <i class="ph-fill ph-check-circle text-info fs-4"></i>
                                <span class="text-white fw-medium">{{ $benefit }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5">
    <div class="container py-3">
        <div class="rounded-4 p-4 p-lg-5 text-center" style="background:#eaf4fb;">
            <span class="text-uppercase fw-bold small" style="color:#176da8;letter-spacing:2px;">Let's Connect</span>
            <h2 class="display-6 fw-bold mt-2 mb-3">Looking to digitize railway housekeeping operations?</h2>
            <p class="text-secondary mx-auto mb-4" style="max-width:650px;">Connect with Softmech Solutions to learn more about the OBHS platform and its features.</p>
            <a href="{{ url('/contact') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-semibold">Contact Softmech <i class="ph ph-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

@endsection
