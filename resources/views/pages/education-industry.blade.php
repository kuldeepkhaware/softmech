@extends('layouts.app')

@section('content')
<style>
.education-industry-page{--edu-navy:#183653;--edu-blue:#2869a6;--edu-teal:#159b91;color:#4b5b6c;background:#fff}
.education-industry-page .edu-hero{position:relative;min-height:560px;padding:100px 0;display:flex;align-items:center;overflow:hidden;background:linear-gradient(105deg,rgba(13,35,61,.94),rgba(28,86,135,.76)),url('{{ asset("assets/images/education/education-hero.jpg") }}') center/cover no-repeat;color:#fff}
.education-industry-page .edu-hero-content{position:relative;z-index:1;max-width:760px}
.education-industry-page .edu-eyebrow{display:inline-flex;gap:9px;padding:9px 15px;border:1px solid rgba(255,255,255,.4);border-radius:30px;color:#e1f6f3;font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase}
.education-industry-page .edu-hero h1{font-size:clamp(36px,5vw,58px);font-weight:800;line-height:1.12;margin:22px 0;color:#fff}
.education-industry-page .edu-hero p{max-width:680px;color:rgba(255,255,255,.86);font-size:17px;line-height:1.8}
.education-industry-page .edu-btn{display:inline-flex;align-items:center;gap:10px;padding:14px 24px;background:linear-gradient(90deg,#159b91,#2477b8);border-radius:7px;color:#fff;text-decoration:none;font-weight:700;transition:.25s}
.education-industry-page .edu-btn:hover{transform:translateY(-3px);color:#fff}
.education-industry-page .edu-section{padding:82px 0;background:#fff}
.education-industry-page .edu-kicker{font-size:12px;font-weight:800;letter-spacing:1.6px;text-transform:uppercase;color:var(--edu-teal)}
.education-industry-page .edu-heading{font-size:clamp(29px,3.5vw,42px);line-height:1.2;font-weight:800;color:var(--edu-navy);margin:12px 0 15px}
.education-industry-page .edu-intro{max-width:770px;color:#718093;line-height:1.8}
.education-industry-page .edu-card{height:100%;padding:28px;border:1px solid #e5ecf3;border-radius:15px;background:#fff;box-shadow:0 10px 32px rgba(20,49,83,.055);transition:.28s}
.education-industry-page .edu-card:hover{transform:translateY(-6px);border-color:#b9dfdc;box-shadow:0 18px 38px rgba(20,49,83,.11)}
.education-industry-page .edu-icon{width:58px;height:58px;border-radius:15px;display:grid;place-items:center;background:linear-gradient(135deg,#e4f7f4,#eaf1fc);color:var(--edu-blue);font-size:27px;margin-bottom:19px}
.education-industry-page .edu-card h3{font-size:19px;font-weight:800;color:var(--edu-navy);margin-bottom:10px}
.education-industry-page .edu-card p{color:#758296;line-height:1.75;margin:0}
.education-industry-page .edu-soft{background:#f3f7fb}
.education-industry-page .edu-panel{height:100%;padding:38px;border-radius:18px;background:linear-gradient(145deg,#183653,#245f91);color:#fff}
.education-industry-page .edu-panel h2{font-size:31px;line-height:1.2;font-weight:800;margin:13px 0}
.education-industry-page .edu-panel p{color:rgba(255,255,255,.8);line-height:1.8}
.education-industry-page .edu-checks{list-style:none;padding:0;margin:22px 0 0}
.education-industry-page .edu-checks li{display:flex;gap:11px;padding:11px 0;border-bottom:1px solid rgba(255,255,255,.13);color:#fff}
.education-industry-page .edu-checks i{font-size:20px;color:#72ddd1}
.education-industry-page .edu-step{height:100%;padding:25px 22px;background:#fff;border:1px solid #e5ecf3;border-radius:13px}
.education-industry-page .edu-step-no{width:39px;height:39px;border-radius:50%;display:grid;place-items:center;background:#e3f6f3;color:#087d75;font-weight:800;margin-bottom:16px}
.education-industry-page .edu-step h3{font-size:17px;font-weight:800;color:var(--edu-navy)}
.education-industry-page .edu-step p{font-size:14px;color:#758296;line-height:1.7;margin:0}
.education-industry-page .edu-cta{padding:58px 30px;border-radius:18px;background:linear-gradient(110deg,#e8f6f5,#edf3fc);text-align:center}
.education-industry-page .edu-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--edu-navy);margin-bottom:13px}
.education-industry-page .edu-cta p{max-width:720px;margin:0 auto 24px;color:#6f7f91;line-height:1.8}
.education-industry-page .edu-gallery{display:grid;grid-template-columns:1.15fr 1fr 1fr;gap:16px;margin-top:34px}
.education-industry-page .edu-gallery-item{min-height:215px;border-radius:14px;background-position:center;background-size:cover;position:relative;overflow:hidden;background-color:#e6eef5}
.education-industry-page .edu-gallery-item:after{content:"";position:absolute;inset:40% 0 0;background:linear-gradient(transparent,rgba(13,30,52,.75))}
.education-industry-page .edu-gallery-item span{position:absolute;z-index:1;bottom:17px;left:18px;color:#fff;font-weight:800}
.education-industry-page .edu-gallery-item:nth-child(1){background-image:url('{{ asset("assets/images/education/education-campus.jpg") }}')}
.education-industry-page .edu-gallery-item:nth-child(2){background-image:url('{{ asset("assets/images/education/education-classroom.jpg") }}')}
.education-industry-page .edu-gallery-item:nth-child(3){background-image:url('{{ asset("assets/images/education/education-learning.jpg") }}')}
.education-industry-page .edu-section,.education-industry-page .edu-card,.education-industry-page .edu-step{color:#4b5b6c!important}
.education-industry-page .edu-section{display:block!important;width:100%;background:#fff!important}
.education-industry-page .edu-section.edu-soft{background:#f3f7fb!important}
.education-industry-page .edu-section .edu-heading,.education-industry-page .edu-card h3,.education-industry-page .edu-step h3{color:#183653!important}
.education-industry-page .edu-card,.education-industry-page .edu-step{background:#fff!important;border:1px solid #e5ecf3!important}
.education-industry-page .edu-panel{background:linear-gradient(145deg,#183653,#245f91)!important;color:#fff!important}
.education-industry-page .edu-panel h2,.education-industry-page .edu-panel p,.education-industry-page .edu-panel li{color:#fff!important}
.education-industry-page .edu-cta{background:linear-gradient(110deg,#e8f6f5,#edf3fc)!important}
@media(max-width:767px){.education-industry-page .edu-hero{min-height:480px;padding:70px 0}.education-industry-page .edu-section{padding:58px 0}.education-industry-page .edu-panel{padding:28px}.education-industry-page .edu-gallery{grid-template-columns:1fr}.education-industry-page .edu-gallery-item{min-height:190px}}
</style>

<div class="education-industry-page">
    <section class="edu-hero"><div class="container"><div class="edu-hero-content">
        <span class="edu-eyebrow"><i class="ph ph-graduation-cap"></i> Education Technology Solutions</span>
        <h1>Digital Solutions for Smarter Education Management</h1>
        <p>Connect academic administration, student services, staff coordination and institutional operations through practical digital workflows. Softmech helps educational institutions organise information and improve visibility across everyday activities.</p>
        <a href="{{ url('/contact') }}" class="edu-btn">Discuss Your Requirements <i class="ph ph-arrow-up-right"></i></a>
    </div></div></section>

    <section class="edu-section"><div class="container">
        <div class="text-center mb-5"><span class="edu-kicker">Education & Institutions</span>
            <h2 class="edu-heading">Technology That Supports the Education Ecosystem</h2>
            <p class="edu-intro mx-auto">From schools and colleges to universities, coaching centres and training institutes, structured digital systems can help teams manage information, coordinate activities and serve learners more efficiently.</p>
        </div>
        <div class="edu-gallery">
            <div class="edu-gallery-item"><span>Modern Campus</span></div>
            <div class="edu-gallery-item"><span>Learning Spaces</span></div>
            <div class="edu-gallery-item"><span>Digital Learning</span></div>
        </div>
    </div></section>

    <section class="edu-section edu-soft"><div class="container">
        <div class="text-center mb-5"><span class="edu-kicker">Digital Capabilities</span>
            <h2 class="edu-heading">Connected Solutions for Institutional Operations</h2>
            <p class="edu-intro mx-auto">Build a connected environment for administrative teams, faculty, students and support staff with workflows aligned to institutional requirements.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4"><div class="edu-card"><div class="edu-icon"><i class="ph ph-student"></i></div><h3>Student Information Management</h3><p>Organise student profiles, enrolment details, records and essential student information in a structured system.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="edu-card"><div class="edu-icon"><i class="ph ph-calendar-check"></i></div><h3>Attendance Management</h3><p>Support student and staff attendance workflows with digital records and suitable attendance options.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="edu-card"><div class="edu-icon"><i class="ph ph-chalkboard-teacher"></i></div><h3>Faculty & Staff Management</h3><p>Maintain staff information, role-based access, task coordination and institutional workforce records.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="edu-card"><div class="edu-icon"><i class="ph ph-books"></i></div><h3>Library Management</h3><p>Organise book catalogues, issue and return records, and library-related information.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="edu-card"><div class="edu-icon"><i class="ph ph-currency-circle-dollar"></i></div><h3>Fee & Payment Records</h3><p>Manage fee structures, payment entries, dues and transaction records through defined workflows.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="edu-card"><div class="edu-icon"><i class="ph ph-chart-bar"></i></div><h3>Reports & Dashboards</h3><p>Bring institutional information together through reports and dashboards for operational reviews.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="edu-card"><div class="edu-icon"><i class="ph ph-bell-ringing"></i></div><h3>Notices & Communication</h3><p>Share notices, announcements and important updates with relevant user groups.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="edu-card"><div class="edu-icon"><i class="ph ph-exam"></i></div><h3>Examination & Results</h3><p>Support examination schedules, marks records and result-related administrative workflows.</p></div></div>
            <div class="col-md-6 col-lg-4"><div class="edu-card"><div class="edu-icon"><i class="ph ph-device-mobile"></i></div><h3>Web & Mobile Access</h3><p>Provide authorised users access to relevant information through responsive web and mobile interfaces.</p></div></div>
        </div>
    </div></section>

    <section class="edu-section"><div class="container"><div class="row g-4 align-items-stretch">
        <div class="col-lg-5"><div class="edu-panel">
            <span class="edu-kicker" style="color:#72ddd1">One Connected View</span>
            <h2>Improve Visibility Across Your Institution</h2>
            <p>Bring key administrative activities and information into a connected environment designed around your institution's working processes.</p>
            <ul class="edu-checks">
                <li><i class="ph-fill ph-check-circle"></i> Role-based access for departments</li>
                <li><i class="ph-fill ph-check-circle"></i> Centralised student and staff records</li>
                <li><i class="ph-fill ph-check-circle"></i> Digital forms and activity tracking</li>
                <li><i class="ph-fill ph-check-circle"></i> Reports for management review</li>
                <li><i class="ph-fill ph-check-circle"></i> Integration with existing systems, where required</li>
            </ul>
        </div></div>
        <div class="col-lg-7"><div class="row g-4 h-100">
            <div class="col-md-6"><div class="edu-card"><div class="edu-icon"><i class="ph ph-user-gear"></i></div><h3>Administration</h3><p>Coordinate institutional records, user roles, approvals and routine administrative tasks.</p></div></div>
            <div class="col-md-6"><div class="edu-card"><div class="edu-icon"><i class="ph ph-clipboard-text"></i></div><h3>Academic Records</h3><p>Maintain organised records for attendance, examinations and academic activities.</p></div></div>
            <div class="col-md-6"><div class="edu-card"><div class="edu-icon"><i class="ph ph-megaphone"></i></div><h3>Announcements</h3><p>Keep students, faculty and staff informed through organised communication channels.</p></div></div>
            <div class="col-md-6"><div class="edu-card"><div class="edu-icon"><i class="ph ph-shield-check"></i></div><h3>Access & Accountability</h3><p>Set permissions and maintain activity records according to institutional roles.</p></div></div>
        </div></div>
    </div></div></section>

    <section class="edu-section edu-soft"><div class="container">
        <div class="text-center mb-5"><span class="edu-kicker">Implementation Approach</span>
            <h2 class="edu-heading">From Institutional Needs to Digital Workflows</h2>
            <p class="edu-intro mx-auto">A practical implementation approach shaped around your departments, processes and technology environment.</p>
        </div>
        <div class="row g-4">
            <div class="col-6 col-lg-3"><div class="edu-step"><div class="edu-step-no">01</div><h3>Understand</h3><p>Review institutional requirements, users, processes and priorities.</p></div></div>
            <div class="col-6 col-lg-3"><div class="edu-step"><div class="edu-step-no">02</div><h3>Plan</h3><p>Define modules, access roles, workflows, reports and integrations.</p></div></div>
            <div class="col-6 col-lg-3"><div class="edu-step"><div class="edu-step-no">03</div><h3>Implement</h3><p>Configure and deploy the agreed solution with user onboarding.</p></div></div>
            <div class="col-6 col-lg-3"><div class="edu-step"><div class="edu-step-no">04</div><h3>Enhance</h3><p>Review feedback and refine the system as institutional needs evolve.</p></div></div>
        </div>
    </div></section>

    <section class="edu-section pt-0"><div class="container"><div class="edu-cta">
        <span class="edu-kicker">Let's Connect</span>
        <h2>Build a More Connected Education Environment</h2>
        <p>Share your institution's requirements and explore how Softmech can help streamline administration, improve information access and support day-to-day operations.</p>
        <a href="{{ url('/contact') }}" class="edu-btn">Contact Softmech <i class="ph ph-arrow-right"></i></a>
    </div></div></section>
</div>
@endsection
