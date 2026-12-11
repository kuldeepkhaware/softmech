@extends('layouts.app')

@section('content')
<style>
.healthcare-industry-page{--hc-navy:#173653;--hc-blue:#286ca5;--hc-teal:#159b91;color:#4b5b6c;background:#fff}
.healthcare-industry-page .hc-hero{position:relative;min-height:560px;padding:100px 0;display:flex;align-items:center;overflow:hidden;background:linear-gradient(105deg,rgba(13,35,61,.94),rgba(28,86,135,.76)),url('{{ asset("assets/images/healthcare/healthcare-hero.png") }}') center/cover no-repeat;color:#fff}
.healthcare-industry-page .hc-hero-content{position:relative;z-index:1;max-width:780px}
.healthcare-industry-page .hc-eyebrow{display:inline-flex;gap:9px;padding:9px 15px;border:1px solid rgba(255,255,255,.4);border-radius:30px;color:#e1f6f3;font-size:12px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase}
.healthcare-industry-page .hc-hero h1{font-size:clamp(36px,5vw,58px);font-weight:800;line-height:1.12;margin:22px 0;color:#fff}
.healthcare-industry-page .hc-hero p{max-width:700px;color:rgba(255,255,255,.87);font-size:17px;line-height:1.8}
.healthcare-industry-page .hc-btn{display:inline-flex;align-items:center;gap:10px;padding:14px 24px;background:linear-gradient(90deg,#159b91,#2477b8);border-radius:7px;color:#fff;text-decoration:none;font-weight:700;transition:.25s}
.healthcare-industry-page .hc-btn:hover{transform:translateY(-3px);color:#fff}
.healthcare-industry-page .hc-section{padding:82px 0;background:#fff}
.healthcare-industry-page .hc-soft{background:#f3f7fb}
.healthcare-industry-page .hc-kicker{font-size:12px;font-weight:800;letter-spacing:1.6px;text-transform:uppercase;color:var(--hc-teal)}
.healthcare-industry-page .hc-heading{font-size:clamp(29px,3.5vw,42px);line-height:1.2;font-weight:800;color:var(--hc-navy);margin:12px 0 15px}
.healthcare-industry-page .hc-intro{max-width:790px;color:#718093;line-height:1.8}
.healthcare-industry-page .hc-card{height:100%;padding:28px;border:1px solid #e5ecf3;border-radius:15px;background:#fff;box-shadow:0 10px 32px rgba(20,49,83,.055);transition:.28s}
.healthcare-industry-page .hc-card:hover{transform:translateY(-6px);border-color:#b9dfdc;box-shadow:0 18px 38px rgba(20,49,83,.11)}
.healthcare-industry-page .hc-icon{width:58px;height:58px;border-radius:15px;display:grid;place-items:center;background:linear-gradient(135deg,#e4f7f4,#eaf1fc);color:var(--hc-blue);font-size:27px;margin-bottom:19px}
.healthcare-industry-page .hc-card h3{font-size:19px;font-weight:800;color:var(--hc-navy);margin-bottom:10px}
.healthcare-industry-page .hc-card p{color:#758296;line-height:1.75;margin:0}
.healthcare-industry-page .hc-feature{height:100%;padding:38px;border-radius:18px;background:linear-gradient(145deg,#173653,#245f91);color:#fff}
.healthcare-industry-page .hc-feature h2{font-size:31px;line-height:1.2;font-weight:800;margin:13px 0}
.healthcare-industry-page .hc-feature p{color:rgba(255,255,255,.82);line-height:1.8}
.healthcare-industry-page .hc-list{list-style:none;padding:0;margin:22px 0 0}
.healthcare-industry-page .hc-list li{display:flex;gap:11px;padding:11px 0;border-bottom:1px solid rgba(255,255,255,.13);color:#fff}
.healthcare-industry-page .hc-list i{font-size:20px;color:#72ddd1}
.healthcare-industry-page .hc-step{height:100%;padding:25px 22px;background:#fff;border:1px solid #e5ecf3;border-radius:13px}
.healthcare-industry-page .hc-step-no{width:39px;height:39px;border-radius:50%;display:grid;place-items:center;background:#e3f6f3;color:#087d75;font-weight:800;margin-bottom:16px}
.healthcare-industry-page .hc-step h3{font-size:17px;font-weight:800;color:var(--hc-navy)}
.healthcare-industry-page .hc-step p{font-size:14px;color:#758296;line-height:1.7;margin:0}
.healthcare-industry-page .hc-gallery{display:grid;grid-template-columns:1.15fr 1fr 1fr;gap:16px;margin-top:34px}
.healthcare-industry-page .hc-gallery-item{min-height:220px;border-radius:14px;background-position:center;background-size:cover;position:relative;overflow:hidden;background-color:#e6eef5}
.healthcare-industry-page .hc-gallery-item:after{content:"";position:absolute;inset:40% 0 0;background:linear-gradient(transparent,rgba(13,30,52,.75))}
.healthcare-industry-page .hc-gallery-item span{position:absolute;z-index:1;bottom:17px;left:18px;color:#fff;font-weight:800}
.healthcare-industry-page .hc-gallery-item:nth-child(1){background-image:url('{{ asset("assets/images/healthcare/hospital.png") }}')}
.healthcare-industry-page .hc-gallery-item:nth-child(2){background-image:url('{{ asset("assets/images/healthcare/pharmacy.png") }}')}
.healthcare-industry-page .hc-gallery-item:nth-child(3){background-image:url('{{ asset("assets/images/healthcare/medical-management.png") }}')}
.healthcare-industry-page .hc-cta{padding:58px 30px;border-radius:18px;background:linear-gradient(110deg,#e8f6f5,#edf3fc);text-align:center}
.healthcare-industry-page .hc-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--hc-navy);margin-bottom:13px}
.healthcare-industry-page .hc-cta p{max-width:740px;margin:0 auto 24px;color:#6f7f91;line-height:1.8}
.healthcare-industry-page .hc-section{display:block!important;width:100%;color:#4b5b6c!important}
.healthcare-industry-page .hc-section:not(.hc-soft){background:#fff!important}
.healthcare-industry-page .hc-section.hc-soft{background:#f3f7fb!important}
.healthcare-industry-page .hc-heading,.healthcare-industry-page .hc-card h3,.healthcare-industry-page .hc-step h3{color:#173653!important}
.healthcare-industry-page .hc-card,.healthcare-industry-page .hc-step{background:#fff!important;border:1px solid #e5ecf3!important}
.healthcare-industry-page .hc-feature{background:linear-gradient(145deg,#173653,#245f91)!important;color:#fff!important}
.healthcare-industry-page .hc-feature h2,.healthcare-industry-page .hc-feature p,.healthcare-industry-page .hc-feature li{color:#fff!important}
.healthcare-industry-page .hc-cta{background:linear-gradient(110deg,#e8f6f5,#edf3fc)!important}
@media(max-width:767px){.healthcare-industry-page .hc-hero{min-height:480px;padding:70px 0}.healthcare-industry-page .hc-section{padding:58px 0}.healthcare-industry-page .hc-feature{padding:28px}.healthcare-industry-page .hc-gallery{grid-template-columns:1fr}.healthcare-industry-page .hc-gallery-item{min-height:190px}}
</style>

<div class="healthcare-industry-page">
    <section class="hc-hero"><div class="container"><div class="hc-hero-content">
        <span class="hc-eyebrow"><i class="ph ph-heartbeat"></i> Healthcare Technology Solutions</span>
        <h1>Digital Applications for Hospitals & Pharmacies</h1>
        <p>Softmech offers application-based solutions for healthcare operations, helping hospitals and pharmacies organise their day-to-day processes, manage information and improve operational visibility through connected digital workflows.</p>
        <a href="{{ url('/contact') }}" class="hc-btn">Discuss Your Requirements <i class="ph ph-arrow-up-right"></i></a>
    </div></div></section>

    <section class="hc-section"><div class="container">
        <div class="text-center mb-5"><span class="hc-kicker">Healthcare Applications</span>
            <h2 class="hc-heading">Technology Support for Healthcare Operations</h2>
            <p class="hc-intro mx-auto">Different healthcare environments have different operational needs. Our application solutions can be aligned with hospital administration, pharmacy operations, inventory workflows and reporting requirements.</p>
        </div>
        <div class="hc-gallery">
            <div class="hc-gallery-item"><span>Hospital Operations</span></div>
            <div class="hc-gallery-item"><span>Pharmacy Management</span></div>
            <div class="hc-gallery-item"><span>Healthcare Information</span></div>
        </div>
    </div></section>

    <section class="hc-section hc-soft"><div class="container">
        <div class="text-center mb-5"><span class="hc-kicker">Hospital Solutions</span>
            <h2 class="hc-heading">Digital Applications for Hospital Management</h2>
            <p class="hc-intro mx-auto">Support hospital teams with organised information and digital workflows across key administrative and operational areas.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-hospital"></i></div><h3>Hospital Administration</h3><p>Manage hospital information, departments, user roles and routine administrative workflows.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-user-circle"></i></div><h3>Patient Records</h3><p>Maintain structured patient information and visit-related records according to defined access permissions.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-calendar-check"></i></div><h3>Appointments & Scheduling</h3><p>Organise appointment details, schedules and coordination between patients and hospital teams.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-bed"></i></div><h3>Ward & Bed Management</h3><p>Track ward and bed availability with clear operational records for authorised staff.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-users-three"></i></div><h3>Staff & Duty Management</h3><p>Coordinate staff information, duty schedules, attendance and department-level responsibilities.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-chart-line-up"></i></div><h3>Reports & Dashboards</h3><p>Bring operational information together through reports and dashboards for management review.</p></div></div>
        </div>
    </div></section>

    <section class="hc-section"><div class="container">
        <div class="text-center mb-5"><span class="hc-kicker">Pharmacy Solutions</span>
            <h2 class="hc-heading">Application Support for Pharmacy Management</h2>
            <p class="hc-intro mx-auto">Organise product, stock and sales workflows with a pharmacy application designed around the needs of the business.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-package"></i></div><h3>Medicine Inventory</h3><p>Maintain medicine and product stock records with organised inventory information.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-barcode"></i></div><h3>Product & Batch Records</h3><p>Manage product details, batch information and expiry-related records.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-shopping-cart"></i></div><h3>Sales & Billing</h3><p>Support pharmacy sales entries, billing workflows and transaction records.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-truck"></i></div><h3>Supplier Management</h3><p>Organise supplier details, purchase records and stock replenishment workflows.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-calendar-x"></i></div><h3>Expiry & Stock Alerts</h3><p>Highlight expiry dates and low-stock items to support timely inventory review.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="hc-card"><div class="hc-icon"><i class="ph ph-chart-bar"></i></div><h3>Sales & Stock Reports</h3><p>Review sales, purchases and stock information through useful business reports.</p></div></div>
        </div>
    </div></section>

    <section class="hc-section hc-soft"><div class="container"><div class="row g-4 align-items-stretch">
        <div class="col-lg-5"><div class="hc-feature">
            <span class="hc-kicker" style="color:#72ddd1">Connected Operations</span>
            <h2>Bring Healthcare Workflows into One Digital Environment</h2>
            <p>Application modules can be selected and configured according to the workflows, users and reporting needs of each organisation.</p>
            <ul class="hc-list">
                <li><i class="ph-fill ph-check-circle"></i> Role-based user access</li>
                <li><i class="ph-fill ph-check-circle"></i> Centralised operational records</li>
                <li><i class="ph-fill ph-check-circle"></i> Inventory and activity tracking</li>
                <li><i class="ph-fill ph-check-circle"></i> Reports and management dashboards</li>
                <li><i class="ph-fill ph-check-circle"></i> Integration with existing systems, where required</li>
            </ul>
        </div></div>
        <div class="col-lg-7"><div class="row g-4 h-100">
            <div class="col-md-6"><div class="hc-card"><div class="hc-icon"><i class="ph ph-lock-key"></i></div><h3>Access Management</h3><p>Define permissions for departments, teams and authorised users.</p></div></div>
            <div class="col-md-6"><div class="hc-card"><div class="hc-icon"><i class="ph ph-database"></i></div><h3>Structured Information</h3><p>Keep important operational information organised and accessible.</p></div></div>
            <div class="col-md-6"><div class="hc-card"><div class="hc-icon"><i class="ph ph-bell"></i></div><h3>Operational Alerts</h3><p>Surface relevant updates for stock, schedules and defined workflows.</p></div></div>
            <div class="col-md-6"><div class="hc-card"><div class="hc-icon"><i class="ph ph-file-text"></i></div><h3>Management Reports</h3><p>Support reviews with consolidated reports and operational summaries.</p></div></div>
        </div></div>
    </div></div></section>

    <section class="hc-section"><div class="container">
        <div class="text-center mb-5"><span class="hc-kicker">Our Approach</span>
            <h2 class="hc-heading">A Practical Application Implementation Process</h2>
            <p class="hc-intro mx-auto">We understand your operational requirements first, then align the application modules and workflows to your organisation.</p>
        </div>
        <div class="row g-4">
            <div class="col-6 col-lg-3"><div class="hc-step"><div class="hc-step-no">01</div><h3>Understand</h3><p>Discuss hospital or pharmacy workflows, users and requirements.</p></div></div>
            <div class="col-6 col-lg-3"><div class="hc-step"><div class="hc-step-no">02</div><h3>Configure</h3><p>Identify suitable modules, access roles and reports.</p></div></div>
            <div class="col-6 col-lg-3"><div class="hc-step"><div class="hc-step-no">03</div><h3>Implement</h3><p>Set up the agreed application and support user onboarding.</p></div></div>
            <div class="col-6 col-lg-3"><div class="hc-step"><div class="hc-step-no">04</div><h3>Support</h3><p>Review feedback and plan improvements as requirements evolve.</p></div></div>
        </div>
    </div></section>

    <section class="hc-section pt-0"><div class="container"><div class="hc-cta">
        <span class="hc-kicker">Let's Connect</span>
        <h2>Explore Hospital & Pharmacy Applications</h2>
        <p>Tell us about your hospital or pharmacy operations and the application support you need. Our team can discuss the relevant solution and implementation approach.</p>
        <a href="{{ url('/contact') }}" class="hc-btn">Contact Softmech <i class="ph ph-arrow-right"></i></a>
    </div></div></section>
</div>
@endsection
