@extends('layouts.app')

@section('content')

<style>
.offline-sync-page{--os-navy:#102b55;--os-blue:#1769aa;--os-teal:#13a6a0;color:#26364a}
.offline-sync-page .os-hero{background:linear-gradient(115deg,#102b55 0%,#1769aa 58%,#13a6a0 100%);color:#fff;overflow:hidden;position:relative}
.offline-sync-page .os-kicker{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid rgba(255,255,255,.28);border-radius:50px;background:rgba(255,255,255,.1);font-size:13px;font-weight:600}
.offline-sync-page .os-title{font-size:clamp(34px,5vw,58px);line-height:1.12;font-weight:800;letter-spacing:-1.5px}
.offline-sync-page .os-lead{font-size:17px;line-height:1.8;color:rgba(255,255,255,.82);max-width:650px}
.offline-sync-page .os-visual{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.24);border-radius:22px;padding:20px;backdrop-filter:blur(8px)}
.offline-sync-page .os-device{max-width:370px;margin:auto;background:#fff;border-radius:17px;padding:19px;color:#17375f;box-shadow:0 15px 35px rgba(4,25,55,.18)}
.offline-sync-page .os-device-head{display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #eaf0f5;padding-bottom:13px}
.offline-sync-page .os-sync-row{display:flex;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid #edf1f5}
.offline-sync-page .os-sync-row:last-child{border:0}
.offline-sync-page .os-sync-icon{width:38px;height:38px;display:grid;place-items:center;border-radius:11px;background:#eaf5fb;color:#1678a9;font-size:20px;flex:0 0 38px}
.offline-sync-page .os-sync-row strong{font-size:13px;display:block}
.offline-sync-page .os-sync-row small{font-size:11px;color:#7b8999}
.offline-sync-page .os-status{margin-left:auto;font-size:10px;font-weight:700;color:#078b72;background:#e4f8f1;padding:5px 8px;border-radius:20px;white-space:nowrap}
.offline-sync-page .os-progress{height:7px;background:#e8eef4;border-radius:10px;overflow:hidden;margin-top:14px}
.offline-sync-page .os-progress span{display:block;width:72%;height:100%;background:linear-gradient(90deg,#1769aa,#13a6a0);border-radius:10px}
.offline-sync-page .os-section-kicker{color:#168b9a;font-size:13px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase}
.offline-sync-page .os-section-title{color:#122f57;font-size:clamp(27px,3vw,40px);font-weight:800;line-height:1.2}
.offline-sync-page .os-copy{color:#68788c;line-height:1.8}
.offline-sync-page .os-card{height:100%;background:#fff;border:1px solid #e7edf4;border-radius:18px;padding:26px;transition:all .25s ease;box-shadow:0 8px 24px rgba(24,54,88,.04)}
.offline-sync-page .os-card:hover{transform:translateY(-6px);box-shadow:0 18px 38px rgba(24,54,88,.11);border-color:#c9e4ef}
.offline-sync-page .os-icon{width:54px;height:54px;display:grid;place-items:center;border-radius:15px;background:#eaf5fb;color:#1678a9;font-size:27px;margin-bottom:18px}
.offline-sync-page .os-card h3{font-size:19px;color:#17375f;font-weight:700;margin-bottom:10px}
.offline-sync-page .os-card p{font-size:14px;line-height:1.75;color:#718095;margin:0}
.offline-sync-page .os-soft{background:#f4f8fc}
.offline-sync-page .os-step{width:42px;height:42px;display:grid;place-items:center;border-radius:50%;background:linear-gradient(135deg,#1769aa,#13a6a0);color:#fff;font-weight:800;margin-bottom:16px}
.offline-sync-page .os-benefits{background:linear-gradient(120deg,#102b55,#1769aa 65%,#13a6a0);border-radius:24px;color:#fff;padding:42px}
.offline-sync-page .os-benefits p{color:rgba(255,255,255,.78);line-height:1.8}
.offline-sync-page .os-benefit{display:flex;gap:12px;align-items:flex-start;margin-top:18px;color:#fff}
.offline-sync-page .os-benefit i{color:#8df0dc;font-size:21px;margin-top:2px}
.offline-sync-page .os-cta{background:#edf6fb;border:1px solid #dcebf3;border-radius:22px;padding:38px}
.offline-sync-page .os-cta h2{color:#122f57;font-weight:800}
.offline-sync-page .os-cta p{color:#68788c;line-height:1.8}
.offline-sync-page .os-btn{display:inline-flex;align-items:center;gap:9px;background:#fff;color:#145c91;padding:13px 22px;border-radius:50px;font-weight:700;text-decoration:none;transition:.2s}
.offline-sync-page .os-btn:hover{background:#e8f7f6;color:#0c7779;transform:translateY(-2px)}
@media(max-width:767px){.offline-sync-page .os-visual{padding:13px}.offline-sync-page .os-benefits,.offline-sync-page .os-cta{padding:25px}}
</style>

<div class="offline-sync-page">
    <!-- Hero -->
    <section class="os-hero py-5 py-lg-5">
        <div class="container py-4 py-lg-5">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="os-kicker"><i class="ph ph-cloud-arrow-up"></i> Railway Application Solutions</span>
                    <h1 class="os-title mt-4 mb-3">Offline Data Sync &<br>Cloud Backup</h1>
                    <p class="os-lead mb-4">Keep railway housekeeping and cleaning work moving, even when network connectivity is limited. Support offline activity capture, data synchronisation and cloud backup across OBHS, MCC and SAC application workflows.</p>
                    <a href="{{ url('/contact') }}" class="os-btn">Discuss Your Requirements <i class="ph ph-arrow-up-right"></i></a>
                </div>
                <div class="col-lg-5">
                    <div class="os-visual">
                        <div class="os-device">
                            <div class="os-device-head">
                                <div><strong style="font-size:15px">Data Sync Status</strong><div><small class="text-muted">Railway operations data</small></div></div>
                                <i class="ph-fill ph-cloud-check" style="font-size:27px;color:#13a6a0"></i>
                            </div>
                            <div class="os-sync-row">
                                <div class="os-sync-icon"><i class="ph ph-train"></i></div>
                                <div><strong>OBHS Activity Records</strong><small>Offline entries saved</small></div>
                                <span class="os-status">Saved</span>
                            </div>
                            <div class="os-sync-row">
                                <div class="os-sync-icon"><i class="ph ph-broom"></i></div>
                                <div><strong>MCC Cleaning Updates</strong><small>Waiting for connection</small></div>
                                <span class="os-status">Queued</span>
                            </div>
                            <div class="os-sync-row">
                                <div class="os-sync-icon"><i class="ph ph-buildings"></i></div>
                                <div><strong>SAC Site Logs</strong><small>Backup status</small></div>
                                <span class="os-status">Synced</span>
                            </div>
                            <div class="d-flex justify-content-between mt-3"><small class="text-muted">Illustrative sync progress</small><small class="fw-bold" style="color:#1769aa">72%</small></div>
                            <div class="os-progress"><span></span></div>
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
                    <span class="os-section-kicker">OBHS • MCC • SAC</span>
                    <h2 class="os-section-title mt-3">Reliable data handling for railway field operations</h2>
                </div>
                <div class="col-lg-7">
                    <p class="os-copy mb-0">Softmech develops railway applications for On Board Housekeeping Service (OBHS), Mechanized Coach Cleaning (MCC) and Station Area Cleaning (SAC). Offline Data Sync & Cloud Backup capabilities can help staff continue recording supported activities during connectivity interruptions and synchronise saved records when a connection becomes available. Backup and sync behaviour depends on the configured application and infrastructure.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="os-soft py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mx-auto mb-5" style="max-width:720px">
                <span class="os-section-kicker">Key capabilities</span>
                <h2 class="os-section-title mt-3">Keep operational information available and protected</h2>
                <p class="os-copy mt-3">Support railway teams with practical data capture and synchronisation features for day-to-day cleaning operations.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="os-card"><div class="os-icon"><i class="ph ph-wifi-slash"></i></div><h3>Offline Data Capture</h3><p>Allow supported application forms and activity records to be saved locally when network connectivity is unavailable.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="os-card"><div class="os-icon"><i class="ph ph-arrows-clockwise"></i></div><h3>Automatic Synchronisation</h3><p>Synchronise queued records with the central system when connectivity returns, based on configured sync rules.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="os-card"><div class="os-icon"><i class="ph ph-cloud-arrow-up"></i></div><h3>Cloud Backup</h3><p>Support centralised backup of application data through the configured cloud or server infrastructure.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="os-card"><div class="os-icon"><i class="ph ph-train"></i></div><h3>OBHS Record Sync</h3><p>Support synchronisation of relevant onboard housekeeping, coach cleaning and staff activity records.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="os-card"><div class="os-icon"><i class="ph ph-broom"></i></div><h3>MCC & SAC Updates</h3><p>Keep supported mechanized coach cleaning and station area cleaning activity updates aligned with the central system.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="os-card"><div class="os-icon"><i class="ph ph-shield-check"></i></div><h3>Sync Status & Recovery</h3><p>Help users identify pending or completed synchronisation and handle eligible records that need another sync attempt.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Workflow -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="os-section-kicker">How it works</span>
                <h2 class="os-section-title mt-3">From offline entry to centralised data</h2>
                <p class="os-copy mt-3">A simple workflow helps keep field records moving through temporary network interruptions.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3"><div class="os-card"><div class="os-step">01</div><h3>Capture Records</h3><p>Staff enter supported OBHS, MCC or SAC activity details in the application.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="os-card"><div class="os-step">02</div><h3>Save Offline</h3><p>When offline functionality is enabled, entries are stored locally on the device.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="os-card"><div class="os-step">03</div><h3>Sync When Online</h3><p>Queued records are sent to the central system when a supported connection is available.</p></div></div>
                <div class="col-md-6 col-lg-3"><div class="os-card"><div class="os-step">04</div><h3>Back Up & Review</h3><p>Central records can be included in configured backup processes and reviewed by authorised users.</p></div></div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="py-5 py-lg-5">
        <div class="container py-3">
            <div class="os-benefits">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-5">
                        <span class="os-kicker"><i class="ph ph-database"></i> Operational continuity</span>
                        <h2 class="text-white fw-bold mt-3 mb-3">Keep railway field work moving through connectivity gaps</h2>
                        <p class="mb-0">Offline capture and planned synchronisation can help reduce disruption to supported railway housekeeping and cleaning workflows.</p>
                    </div>
                    <div class="col-lg-7">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="os-benefit"><i class="ph-fill ph-check-circle"></i><span>Continue supported data entry offline</span></div>
                                <div class="os-benefit"><i class="ph-fill ph-check-circle"></i><span>Reduce manual re-entry of saved records</span></div>
                                <div class="os-benefit"><i class="ph-fill ph-check-circle"></i><span>Support OBHS, MCC and SAC workflows</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="os-benefit"><i class="ph-fill ph-check-circle"></i><span>Synchronise data when connectivity returns</span></div>
                                <div class="os-benefit"><i class="ph-fill ph-check-circle"></i><span>Centralise records for authorised review</span></div>
                                <div class="os-benefit"><i class="ph-fill ph-check-circle"></i><span>Support configured backup processes</span></div>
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
            <div class="os-cta text-center">
                <span class="os-section-kicker">Connect with Softmech</span>
                <h2 class="mt-3 mb-3">Need dependable data sync for railway applications?</h2>
                <p class="mx-auto mb-4" style="max-width:680px">Talk to Softmech about offline data capture, synchronisation and backup requirements for your OBHS, MCC and SAC railway operations.</p>
                <a href="{{ url('/contact') }}" class="os-btn">Contact Softmech <i class="ph ph-arrow-up-right"></i></a>
            </div>
        </div>
    </section>
</div>

@endsection
