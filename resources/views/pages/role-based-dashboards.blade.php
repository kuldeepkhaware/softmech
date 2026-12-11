@extends('layouts.app')

@section('title', 'Role-Based Dashboards for Staff & Admin | Softmech Solutions')

@section('content')
<style>
    .role-page{--role-blue:#174b8c;--role-teal:#078b83;--role-ink:#172b4d;--role-muted:#66758a;color:var(--role-ink)}
    .role-hero{position:relative;overflow:hidden;padding:100px 0 85px;background:linear-gradient(120deg,#092d59 0%,#174b8c 58%,#087f83 100%);color:#fff}
    .role-hero:before,.role-hero:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.14);border-radius:50%;pointer-events:none}
    .role-hero:before{width:520px;height:520px;right:-120px;top:-270px}.role-hero:after{width:350px;height:350px;right:70px;bottom:-260px}
    .role-hero .eyebrow{display:inline-flex;align-items:center;gap:9px;padding:8px 15px;border:1px solid rgba(255,255,255,.28);border-radius:30px;background:rgba(255,255,255,.09);font-size:13px;font-weight:700;letter-spacing:.5px}
    .role-hero h1{max-width:760px;margin:22px 0 18px;color:#fff;font-size:clamp(36px,5vw,58px);line-height:1.12;font-weight:800}
    .role-hero p{max-width:680px;color:rgba(255,255,255,.83);font-size:17px;line-height:1.8}
    .role-preview{width:min(100%,400px);margin:auto;padding:23px;border:1px solid rgba(255,255,255,.28);border-radius:24px;background:rgba(255,255,255,.12);box-shadow:0 25px 70px rgba(0,0,0,.22);backdrop-filter:blur(10px)}
    .role-preview-head{display:flex;justify-content:space-between;align-items:center;color:#fff;font-weight:700;margin-bottom:17px}
    .role-preview-tile{padding:15px;margin:10px 0;border-radius:13px;background:#fff;color:#17365f}
    .role-preview-tile small{display:block;color:#718198;margin-bottom:4px}
    .role-preview-tile strong{font-size:18px}
    .role-section{padding:82px 0}.role-section.soft{background:#f4f8fc}
    .role-kicker{color:var(--role-teal);font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}
    .role-heading{max-width:760px;margin:10px auto 14px;color:var(--role-ink);font-size:clamp(28px,3.5vw,42px);font-weight:800;line-height:1.2}
    .role-desc{max-width:760px;margin:0 auto;color:var(--role-muted);line-height:1.8}
    .role-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:18px;background:#fff;transition:.25s ease}
    .role-card:hover{transform:translateY(-6px);border-color:#b8d8e7;box-shadow:0 18px 42px rgba(20,58,94,.09)}
    .role-icon{width:54px;height:54px;display:grid;place-items:center;margin-bottom:19px;border-radius:15px;background:#eaf5f7;color:var(--role-teal);font-size:25px}
    .role-card h3{margin-bottom:10px;font-size:19px;font-weight:750}.role-card p{margin:0;color:var(--role-muted);font-size:14px;line-height:1.75}
    .role-step{display:flex;gap:16px;padding:21px 0;border-bottom:1px solid #e8eef4}.role-step:last-child{border:0}
    .role-step-no{flex:0 0 42px;width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:#eaf5f7;color:var(--role-teal);font-weight:800}
    .role-step h3{font-size:18px;font-weight:750;margin:0 0 6px}.role-step p{margin:0;color:var(--role-muted);font-size:14px;line-height:1.7}
    .role-highlight{padding:34px;border-radius:22px;background:linear-gradient(135deg,#103d70,#087f83);color:#fff}
    .role-highlight h2{color:#fff;font-weight:800}.role-highlight p{color:rgba(255,255,255,.82);line-height:1.8}
    .role-check{display:flex;gap:10px;margin:13px 0;color:inherit}.role-check i{color:#39d1b7;margin-top:3px}
    .role-cta{padding:62px 25px;border-radius:24px;background:#edf5fa;text-align:center}.role-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--role-ink)}.role-cta p{max-width:680px;margin:12px auto 25px;color:var(--role-muted);line-height:1.8}
    @media(max-width:767px){.role-hero{padding:70px 0 55px}.role-section{padding:58px 0}.role-highlight{padding:25px}}
</style>

<div class="role-page">
    <!-- Hero -->
    <section class="role-hero">
        <div class="container position-relative" style="z-index:1">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="eyebrow"><i class="ph ph-layout"></i> SMART ACCESS & WORKSPACE</span>
                    <h1>Role-Based Dashboards for Staff & Admin</h1>
                    <p>Give every team member a focused workspace with dashboards designed around their role, responsibilities and access permissions. Help staff manage daily tasks while administrators maintain a clear view of operations.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/contact') }}" class="btn btn-light btn-lg">Request a Demo <i class="ph ph-arrow-up-right ms-2"></i></a>
                        <a href="#dashboard-features" class="btn btn-outline-light btn-lg">Explore Features</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="role-preview">
                        <div class="role-preview-head"><span><i class="ph ph-squares-four me-2"></i>Dashboard Preview</span><i class="ph ph-dots-three-outline-vertical"></i></div>
                        <div class="role-preview-tile"><small>Administrator Workspace</small><strong>Operations at a glance</strong></div>
                        <div class="row g-2">
                            <div class="col-6"><div class="role-preview-tile mb-0"><small>Staff Tasks</small><strong>My Work</strong></div></div>
                            <div class="col-6"><div class="role-preview-tile mb-0"><small>Admin Tools</small><strong>Management</strong></div></div>
                        </div>
                        <div class="role-preview-tile"><small>Access model</small><strong><i class="ph ph-shield-check text-success me-2"></i>Role-based permissions</strong></div>
                        <small class="text-white-50">Illustrative application preview</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Intro -->
    <section class="role-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="role-kicker">The right view for every user</span>
                <h2 class="role-heading">A Dashboard Experience Built Around Each Role</h2>
                <p class="role-desc">Different users need different information and tools. Role-based dashboards organise the workspace so each person can focus on the activities relevant to their responsibilities.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="role-card">
                        <div class="role-icon"><i class="ph ph-user"></i></div>
                        <h3>Staff Dashboard</h3>
                        <p>A focused workspace for assigned tasks, daily activities, personal records, updates and work status.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="role-card">
                        <div class="role-icon"><i class="ph ph-user-gear"></i></div>
                        <h3>Admin Dashboard</h3>
                        <p>A central view for user management, operational summaries, approvals, reports and system settings.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="role-section soft" id="dashboard-features">
        <div class="container">
            <div class="text-center mb-5">
                <span class="role-kicker">Dashboard capabilities</span>
                <h2 class="role-heading">Tools That Make Daily Work Clearer</h2>
                <p class="role-desc">Present relevant information, actions and summaries based on the permissions assigned to each user.</p>
            </div>
            <div class="row g-4">
                @php
                    $features = [
                        ['ph-gauge','Personalised Dashboard','Display relevant widgets, shortcuts and summaries for each user role.'],
                        ['ph-lock-key','Role-Based Access','Control access to pages, modules and actions through assigned permissions.'],
                        ['ph-list-checks','Task & Activity View','Help staff review assigned work, deadlines and activity status.'],
                        ['ph-check-square','Approval Management','Provide authorised users with access to pending approvals and decisions.'],
                        ['ph-chart-line-up','Admin Reports','Present operational summaries and reports for management review.'],
                        ['ph-bell','Notifications & Updates','Show important alerts, announcements and workflow updates.'],
                        ['ph-users-three','User Management','Organise user accounts, departments, roles and access settings.'],
                        ['ph-sliders-horizontal','Configurable Widgets','Arrange dashboard components according to business requirements.'],
                    ];
                @endphp
                @foreach($features as $feature)
                    <div class="col-md-6 col-lg-3">
                        <div class="role-card">
                            <div class="role-icon"><i class="ph {{ $feature[0] }}"></i></div>
                            <h3>{{ $feature[1] }}</h3>
                            <p>{{ $feature[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Benefits and workflow -->
    <section class="role-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="role-kicker">How it works</span>
                    <h2 class="role-heading" style="margin-left:0">A Clear Access Structure for Your Team</h2>
                    <p class="role-desc" style="margin-left:0">Set up roles and permissions to make sure users see the workspace and actions relevant to their responsibilities.</p>
                    <div class="role-step"><span class="role-step-no">01</span><div><h3>Define User Roles</h3><p>Identify staff, supervisors, administrators and other user groups.</p></div></div>
                    <div class="role-step"><span class="role-step-no">02</span><div><h3>Assign Permissions</h3><p>Configure access to modules, records and available actions.</p></div></div>
                    <div class="role-step"><span class="role-step-no">03</span><div><h3>Configure Dashboards</h3><p>Choose relevant widgets, shortcuts, tasks and information views.</p></div></div>
                    <div class="role-step"><span class="role-step-no">04</span><div><h3>Review & Improve</h3><p>Refine dashboards and permissions as team responsibilities change.</p></div></div>
                </div>
                <div class="col-lg-7">
                    <div class="role-highlight">
                        <span class="text-uppercase fw-bold small" style="letter-spacing:1.5px">Business advantages</span>
                        <h2 class="mt-3 mb-3">Give teams clarity. Give administrators control.</h2>
                        <p>A well-structured dashboard helps reduce unnecessary navigation and gives users a consistent view of their work.</p>
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="role-check"><i class="ph-fill ph-check-circle"></i><span>Relevant information for each role</span></div>
                                <div class="role-check"><i class="ph-fill ph-check-circle"></i><span>Controlled access to modules</span></div>
                                <div class="role-check"><i class="ph-fill ph-check-circle"></i><span>Clear task visibility</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="role-check"><i class="ph-fill ph-check-circle"></i><span>Simplified administration</span></div>
                                <div class="role-check"><i class="ph-fill ph-check-circle"></i><span>Centralised reporting</span></div>
                                <div class="role-check"><i class="ph-fill ph-check-circle"></i><span>Flexible role configuration</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="role-section soft">
        <div class="container">
            <div class="role-cta">
                <span class="role-kicker">Softmech Solutions</span>
                <h2>Build the Right Dashboard for Every Team</h2>
                <p>Talk to our team about staff workflows, administrator controls and the dashboard structure your organisation needs.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">Contact Our Team <i class="ph ph-arrow-right ms-2"></i></a>
            </div>
        </div>
    </section>
</div>
@endsection
