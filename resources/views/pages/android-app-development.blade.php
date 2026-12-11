@extends('layouts.app')

@section('content')

<style>
.android-page{--android-navy:#102b55;--android-blue:#1769aa;--android-teal:#13a6a0;color:#26364a}
.android-page .android-hero{background:linear-gradient(115deg,#102b55 0%,#1769aa 58%,#13a6a0 100%);border-radius:0 0 34px 34px;overflow:hidden;color:#fff;position:relative}
.android-page .android-hero:after{content:"";position:absolute;width:420px;height:420px;border:1px solid rgba(255,255,255,.15);border-radius:50%;right:-100px;top:-190px;box-shadow:0 0 0 45px rgba(255,255,255,.035),0 0 0 90px rgba(255,255,255,.025)}
.android-page .android-kicker{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid rgba(255,255,255,.28);border-radius:50px;background:rgba(255,255,255,.1);font-size:13px;font-weight:600}
.android-page .android-title{font-size:clamp(34px,5vw,58px);line-height:1.12;font-weight:800;letter-spacing:-1.5px}
.android-page .android-lead{font-size:17px;line-height:1.8;color:rgba(255,255,255,.82);max-width:650px}
.android-page .android-visual{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.24);border-radius:26px;padding:22px;backdrop-filter:blur(8px);box-shadow:0 24px 60px rgba(4,25,55,.2)}
.android-page .phone-frame{max-width:245px;margin:auto;background:#f8fbff;border:8px solid #172b46;border-radius:34px;padding:18px 14px;color:#18304e;box-shadow:0 18px 35px rgba(0,0,0,.2)}
.android-page .phone-notch{height:5px;width:58px;border-radius:8px;background:#172b46;margin:-9px auto 18px}
.android-page .phone-tile{background:#eaf3fb;border-radius:12px;padding:12px;margin-top:10px;font-size:12px}
.android-page .section-kicker{color:#168b9a;font-size:13px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase}
.android-page .section-title{color:#122f57;font-size:clamp(27px,3vw,40px);font-weight:800;line-height:1.2}
.android-page .section-copy{color:#68788c;line-height:1.8}
.android-page .android-card{height:100%;background:#fff;border:1px solid #e7edf4;border-radius:18px;padding:26px;transition:all .25s ease;box-shadow:0 8px 24px rgba(24,54,88,.04)}
.android-page .android-card:hover{transform:translateY(-6px);box-shadow:0 18px 38px rgba(24,54,88,.11);border-color:#c9e4ef}
.android-page .android-icon{width:54px;height:54px;display:grid;place-items:center;border-radius:15px;background:#eaf5fb;color:#1678a9;font-size:27px;margin-bottom:18px}
.android-page .android-card h3{font-size:19px;color:#17375f;font-weight:700;margin-bottom:10px}
.android-page .android-card p{font-size:14px;line-height:1.75;color:#718095;margin:0}
.android-page .soft-section{background:#f4f8fc}
.android-page .step-number{width:42px;height:42px;display:grid;place-items:center;border-radius:50%;background:linear-gradient(135deg,#1769aa,#13a6a0);color:#fff;font-weight:800;margin-bottom:16px}
.android-page .android-benefits{background:linear-gradient(120deg,#102b55,#1769aa 65%,#13a6a0);border-radius:26px;color:#fff;padding:42px}
.android-page .android-benefits p{color:rgba(255,255,255,.78);line-height:1.8}
.android-page .android-benefit{display:flex;gap:12px;align-items:flex-start;margin-top:18px;color:#fff}
.android-page .android-benefit i{color:#8df0dc;font-size:21px;margin-top:2px}
.android-page .android-cta{background:#edf6fb;border:1px solid #dcebf3;border-radius:24px;padding:38px}
.android-page .android-cta h2{color:#122f57;font-weight:800}
.android-page .android-cta p{color:#68788c;line-height:1.8}
.android-page .android-btn{display:inline-flex;align-items:center;gap:9px;background:#fff;color:#145c91;padding:13px 22px;border-radius:50px;font-weight:700;text-decoration:none;transition:.2s}
.android-page .android-btn:hover{background:#e8f7f6;color:#0c7779;transform:translateY(-2px)}
@media(max-width:767px){.android-page .android-hero{border-radius:0 0 24px 24px}.android-page .android-visual{margin-top:10px}.android-page .android-benefits,.android-page .android-cta{padding:26px}}
</style>

<div class="android-page">
    <!-- Hero -->
    <section class="android-hero py-5 py-lg-5">
        <div class="container py-4 py-lg-5 position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="android-kicker"><i class="ph ph-device-mobile"></i> Mobile Application Solutions</span>
                    <h1 class="android-title mt-4 mb-3">Android App<br>Development</h1>
                    <p class="android-lead mb-4">Build practical, reliable and user-friendly Android applications that help your business connect with customers, simplify operations and deliver services on the move.</p>
                    <a href="{{ url('/contact') }}" class="android-btn">Discuss Your App Idea <i class="ph ph-arrow-up-right"></i></a>
                </div>
                <div class="col-lg-5">
                    <div class="android-visual">
                        <div class="phone-frame">
                            <div class="phone-notch"></div>
                            <div class="d-flex justify-content-between align-items-center">
                                <strong style="font-size:15px">Your App</strong>
                                <i class="ph-fill ph-bell" style="font-size:19px;color:#1769aa"></i>
                            </div>
                            <div class="mt-3 p-3 rounded-3 text-white" style="background:linear-gradient(120deg,#1769aa,#13a6a0)">
                                <small class="opacity-75">Welcome back</small>
                                <h5 class="text-white fw-bold mb-1 mt-1">Everything in one place</h5>
                                <small class="opacity-75">A simple mobile experience</small>
                            </div>
                            <div class="phone-tile"><i class="ph-fill ph-chart-line-up me-2" style="color:#168b9a"></i> Activity & Insights</div>
                            <div class="phone-tile"><i class="ph-fill ph-list-checks me-2" style="color:#168b9a"></i> Tasks & Services</div>
                            <div class="phone-tile"><i class="ph-fill ph-user-circle me-2" style="color:#168b9a"></i> Profile & Settings</div>
                            <div class="text-center mt-3"><span class="badge rounded-pill text-bg-light px-3 py-2">Designed for Android</span></div>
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
                    <span class="section-kicker">Android solutions</span>
                    <h2 class="section-title mt-3">Mobile experiences built around your business</h2>
                </div>
                <div class="col-lg-7">
                    <p class="section-copy mb-0">Softmech develops Android application experiences around real business needs. From customer-facing apps to internal workforce tools, we focus on clear navigation, useful features, dependable performance and a consistent user experience across supported devices.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section class="soft-section py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mx-auto mb-5" style="max-width:720px">
                <span class="section-kicker">What we develop</span>
                <h2 class="section-title mt-3">Android app development services</h2>
                <p class="section-copy mt-3">Flexible application solutions for customers, employees, partners and business operations.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="android-card"><div class="android-icon"><i class="ph ph-device-mobile"></i></div><h3>Custom Android Apps</h3><p>Purpose-built applications designed around your business workflows, users and functional requirements.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="android-card"><div class="android-icon"><i class="ph ph-users-three"></i></div><h3>Business & Enterprise Apps</h3><p>Mobile tools for teams, field staff, managers and administrators to coordinate daily operations.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="android-card"><div class="android-icon"><i class="ph ph-shopping-cart"></i></div><h3>E-commerce Applications</h3><p>Convenient product browsing, search, cart and order journeys for mobile shoppers.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="android-card"><div class="android-icon"><i class="ph ph-map-pin-area"></i></div><h3>Location-Based Apps</h3><p>Location-aware features for field operations, service tracking and location-enabled workflows.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="android-card"><div class="android-icon"><i class="ph ph-bell-ringing"></i></div><h3>Push Notifications</h3><p>Timely alerts and updates to help users stay informed about activities, tasks and important events.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="android-card"><div class="android-icon"><i class="ph ph-plugs-connected"></i></div><h3>API & System Integration</h3><p>Connect mobile applications with supported websites, business platforms and third-party services through APIs.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="row align-items-center gy-5">
                <div class="col-lg-5">
                    <span class="section-kicker">Application capabilities</span>
                    <h2 class="section-title mt-3">Features that make everyday work easier</h2>
                    <p class="section-copy mt-3">We plan features around the way people use your application, keeping the experience intuitive and the important actions easy to reach.</p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-sm-6"><div class="android-card"><h3><i class="ph ph-fingerprint me-2 text-info"></i>Secure Login</h3><p>Authentication and access flows based on project requirements.</p></div></div>
                        <div class="col-sm-6"><div class="android-card"><h3><i class="ph ph-cloud-arrow-up me-2 text-info"></i>Data Synchronisation</h3><p>Connect app data with supported server-side systems.</p></div></div>
                        <div class="col-sm-6"><div class="android-card"><h3><i class="ph ph-camera me-2 text-info"></i>Camera & Media</h3><p>Capture or upload images and documents where required.</p></div></div>
                        <div class="col-sm-6"><div class="android-card"><h3><i class="ph ph-chart-bar me-2 text-info"></i>Reports & Activity</h3><p>Present useful summaries, records and activity information.</p></div></div>
                        <div class="col-sm-6"><div class="android-card"><h3><i class="ph ph-wifi-slash me-2 text-info"></i>Offline Workflows</h3><p>Plan selected offline capabilities and later synchronisation.</p></div></div>
                        <div class="col-sm-6"><div class="android-card"><h3><i class="ph ph-arrows-clockwise me-2 text-info"></i>App Maintenance</h3><p>Updates and improvements as business requirements evolve.</p></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process -->
    <section class="soft-section py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="section-kicker">Our approach</span>
                <h2 class="section-title mt-3">From idea to Android application</h2>
                <p class="section-copy mt-3">A clear development process keeps the project aligned with your goals.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3"><div class="android-card"><div class="step-number">01</div><h3>Understand</h3><p>Discuss users, business goals, workflows and application requirements.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="android-card"><div class="step-number">02</div><h3>Design</h3><p>Plan the screens, navigation and user experience before development.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="android-card"><div class="step-number">03</div><h3>Develop & Test</h3><p>Build the application and test key flows across supported devices.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="android-card"><div class="step-number">04</div><h3>Launch & Improve</h3><p>Prepare the release and plan ongoing support and enhancements.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="android-benefits">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-5">
                        <span class="android-kicker"><i class="ph ph-rocket-launch"></i> Business value</span>
                        <h2 class="text-white fw-bold mt-3 mb-3">Bring your services closer to your users</h2>
                        <p class="mb-0">A well-planned Android app can make services easier to access, help teams work efficiently and create a direct mobile channel for your business.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="android-benefit"><i class="ph-fill ph-check-circle"></i><span>Convenient access to services and information</span></div>
                                <div class="android-benefit"><i class="ph-fill ph-check-circle"></i><span>Better coordination for mobile teams</span></div>
                                <div class="android-benefit"><i class="ph-fill ph-check-circle"></i><span>Streamlined digital workflows</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="android-benefit"><i class="ph-fill ph-check-circle"></i><span>Timely communication with users</span></div>
                                <div class="android-benefit"><i class="ph-fill ph-check-circle"></i><span>Integration with existing business systems</span></div>
                                <div class="android-benefit"><i class="ph-fill ph-check-circle"></i><span>Room to expand as needs change</span></div>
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
            <div class="android-cta text-center">
                <span class="section-kicker">Start your project</span>
                <h2 class="mt-3 mb-3">Have an Android app idea?</h2>
                <p class="mx-auto mb-4" style="max-width:650px">Tell us about your application, target users and business requirements. Let's discuss a practical mobile solution for your organisation.</p>
                <a href="{{ url('/contact') }}" class="android-btn">Get in Touch <i class="ph ph-arrow-up-right"></i></a>
            </div>
        </div>
    </section>
</div>

@endsection
