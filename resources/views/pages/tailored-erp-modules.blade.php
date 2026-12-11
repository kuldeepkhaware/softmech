@extends('layouts.app')

@section('title', 'Tailored ERP Modules for Operations | Softmech Solutions')

@section('content')
<style>
    .erp-page{--erp-blue:#174b8c;--erp-teal:#078b83;--erp-ink:#172b4d;--erp-muted:#66758a;color:var(--erp-ink)}
    .erp-hero{position:relative;overflow:hidden;padding:100px 0 85px;background:linear-gradient(120deg,#092d59 0%,#174b8c 58%,#087f83 100%);color:#fff}
    .erp-hero:before,.erp-hero:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.14);border-radius:50%;pointer-events:none}
    .erp-hero:before{width:520px;height:520px;right:-120px;top:-270px}.erp-hero:after{width:350px;height:350px;right:70px;bottom:-260px}
    .erp-hero .eyebrow{display:inline-flex;align-items:center;gap:9px;padding:8px 15px;border:1px solid rgba(255,255,255,.28);border-radius:30px;background:rgba(255,255,255,.09);font-size:13px;font-weight:700;letter-spacing:.5px}
    .erp-hero h1{max-width:760px;margin:22px 0 18px;color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800}
    .erp-hero p{max-width:680px;color:rgba(255,255,255,.83);font-size:17px;line-height:1.8}
    .erp-visual{min-height:310px;display:flex;align-items:center;justify-content:center}
    .erp-visual-card{width:min(100%,390px);padding:24px;border:1px solid rgba(255,255,255,.28);border-radius:25px;background:rgba(255,255,255,.12);box-shadow:0 25px 70px rgba(0,0,0,.22);backdrop-filter:blur(10px)}
    .erp-visual-card .status{display:flex;justify-content:space-between;align-items:center;color:#fff;font-weight:700;margin-bottom:18px}
    .erp-task{padding:16px;margin:10px 0;border-radius:14px;background:#fff;color:#17365f}
    .erp-task small{display:block;color:#708198;margin-bottom:5px}
    .erp-task strong{font-size:17px}
    .erp-section{padding:82px 0}.erp-section.soft{background:#f4f8fc}
    .erp-kicker{color:var(--erp-teal);font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}
    .erp-heading{max-width:760px;margin:10px auto 14px;color:var(--erp-ink);font-size:clamp(28px,3.5vw,42px);font-weight:800;line-height:1.2}
    .erp-desc{max-width:760px;margin:0 auto;color:var(--erp-muted);line-height:1.8}
    .erp-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:18px;background:#fff;transition:.25s ease}
    .erp-card:hover{transform:translateY(-6px);border-color:#b8d8e7;box-shadow:0 18px 42px rgba(20,58,94,.09)}
    .erp-icon{width:54px;height:54px;display:grid;place-items:center;margin-bottom:19px;border-radius:15px;background:#eaf5f7;color:var(--erp-teal);font-size:25px}
    .erp-card h3{margin-bottom:10px;font-size:19px;font-weight:750}.erp-card p{margin:0;color:var(--erp-muted);font-size:14px;line-height:1.75}
    .erp-step{display:flex;gap:16px;padding:21px 0;border-bottom:1px solid #e8eef4}.erp-step:last-child{border:0}
    .erp-step-no{flex:0 0 42px;width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:#eaf5f7;color:var(--erp-teal);font-weight:800}
    .erp-step h3{font-size:18px;font-weight:750;margin:0 0 6px}.erp-step p{margin:0;color:var(--erp-muted);font-size:14px;line-height:1.7}
    .erp-highlight{padding:34px;border-radius:22px;background:linear-gradient(135deg,#103d70,#087f83);color:#fff}
    .erp-highlight h2{color:#fff;font-weight:800}.erp-highlight p{color:rgba(255,255,255,.82);line-height:1.8}
    .erp-check{display:flex;gap:10px;margin:13px 0;color:inherit}.erp-check i{color:#39d1b7;margin-top:3px}
    .erp-cta{padding:62px 25px;border-radius:24px;background:#edf5fa;text-align:center}.erp-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--erp-ink)}.erp-cta p{max-width:680px;margin:12px auto 25px;color:var(--erp-muted);line-height:1.8}
    @media(max-width:767px){.erp-hero{padding:70px 0 55px}.erp-visual{margin-top:30px;min-height:auto}.erp-section{padding:58px 0}.erp-highlight{padding:25px}}
</style>

<div class="erp-page">
    <section class="erp-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="eyebrow"><i class="ph ph-squares-four"></i> ENTERPRISE OPERATIONS MANAGEMENT</span>
                    <h1>Tailored ERP Modules for Operations</h1>
                    <p>Bring your business operations into one connected digital workspace with configurable ERP modules for workforce, inventory, workflows, finance, procurement and reporting.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg">Request a Demo <i class="ph ph-arrow-up-right ms-2"></i></a>
                        <a href="#erp-modules" class="btn btn-outline-light btn-lg">Explore Modules</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="erp-visual">
                        <div class="erp-visual-card">
                            <div class="status"><span><i class="ph ph-squares-four me-2"></i>ERP Workspace</span><i class="ph ph-chart-pie-slice"></i></div>
                            <div class="erp-task"><small>Operations Overview</small><strong>Centralised Business Management</strong></div>
                            <div class="erp-task d-flex justify-content-between align-items-center"><span><i class="ph ph-users-three text-success me-2"></i>Workforce</span><strong class="text-success">Organised</strong></div>
                            <div class="erp-task d-flex justify-content-between align-items-center"><span><i class="ph ph-package me-2"></i>Inventory</span><strong>Managed</strong></div>
                            <div class="erp-task d-flex justify-content-between align-items-center"><span><i class="ph ph-chart-line-up me-2"></i>Reports</span><strong>Consolidated</strong></div>
                            <small class="text-white-50">Illustrative application preview</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="erp-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="erp-kicker">Modular business management</span>
                <h2 class="erp-heading">ERP Modules Designed Around Your Operations</h2>
                <p class="erp-desc">Select the modules your organization needs and bring important operational activities into a structured, connected system.</p>
            </div>
            <div class="row g-4" id="erp-modules">
                @php
                    $erpModules = [
                        ['ph-users-three','HR & Workforce Management','Organise employee records, roles, attendance and workforce activities.'],
                        ['ph-package','Inventory & Asset Management','Maintain item details, stock movement, asset records and availability.'],
                        ['ph-list-checks','Task & Workflow Management','Assign responsibilities, monitor progress and manage approval workflows.'],
                        ['ph-wallet','Finance & Expense Management','Structure expense records, financial activities and approval processes.'],
                        ['ph-truck','Procurement & Vendor Management','Maintain vendor information, purchase requests and procurement follow-ups.'],
                        ['ph-chart-bar','Reports & Analytics','Review operational summaries and management reports for better decisions.'],
                        ['ph-headset','Customer & Service Management','Organise customer records, service requests and follow-up activities.'],
                        ['ph-shield-check','Role & Access Management','Control system access according to user roles and responsibilities.'],
                    ];
                @endphp
                @foreach($erpModules as $module)
                    <div class="col-md-6 col-lg-3">
                        <div class="erp-card">
                            <div class="erp-icon"><i class="ph {{ $module[0] }}"></i></div>
                            <h3>{{ $module[1] }}</h3>
                            <p>{{ $module[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="erp-section soft">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="erp-kicker">Implementation approach</span>
                    <h2 class="erp-heading" style="margin-left:0">A Flexible ERP That Grows With Your Business</h2>
                    <p class="erp-desc" style="margin-left:0">Start with the modules that address your immediate requirements. Add more capabilities and integrations as your operational needs evolve.</p>
                    <div class="erp-step"><span class="erp-step-no">01</span><div><h3>Understand Requirements</h3><p>Review your existing processes, teams and operational challenges.</p></div></div>
                    <div class="erp-step"><span class="erp-step-no">02</span><div><h3>Plan Modules</h3><p>Identify required modules, user roles, reports and approval flows.</p></div></div>
                    <div class="erp-step"><span class="erp-step-no">03</span><div><h3>Configure & Develop</h3><p>Configure and develop the solution around the agreed business requirements.</p></div></div>
                    <div class="erp-step"><span class="erp-step-no">04</span><div><h3>Deploy & Enhance</h3><p>Roll out the solution and plan improvements as your business grows.</p></div></div>
                </div>
                <div class="col-lg-7">
                    <div class="erp-highlight">
                        <span class="text-uppercase fw-bold small" style="letter-spacing:1.5px">Operational advantages</span>
                        <h2 class="mt-3 mb-3">Bring teams, processes and information together</h2>
                        <p>A tailored ERP platform helps create a consistent way to manage day-to-day work and review important business information.</p>
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="erp-check"><i class="ph-fill ph-check-circle"></i><span>Connected department workflows</span></div>
                                <div class="erp-check"><i class="ph-fill ph-check-circle"></i><span>Centralised information</span></div>
                                <div class="erp-check"><i class="ph-fill ph-check-circle"></i><span>Structured approvals</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="erp-check"><i class="ph-fill ph-check-circle"></i><span>Role-based access</span></div>
                                <div class="erp-check"><i class="ph-fill ph-check-circle"></i><span>Operational visibility</span></div>
                                <div class="erp-check"><i class="ph-fill ph-check-circle"></i><span>Consolidated reporting</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="erp-section">
        <div class="container">
            <div class="erp-cta">
                <span class="erp-kicker">Softmech Solutions</span>
                <h2>Let's Design an ERP Around Your Business</h2>
                <p>Share your operational requirements with our team and explore the right combination of ERP modules for your organization.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">Contact Our Team <i class="ph ph-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
