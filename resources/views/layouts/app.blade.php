<!DOCTYPE html>
<html lang="en" class="home-dark font-size-style-new nunito-font">


<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Softmech Solutions - Railway Software, IT Solutions & Web Development Company</title>

    <meta name="author" content="Softmech Solutions">

    <meta name="description"
        content="Softmech Solutions provides professional IT solutions, railway software, OBHS, MCC, SAC applications, mobile apps, web development and digital transformation services in India.">

    <meta name="keywords"
        content="Softmech Solutions, Railway Software, OBHS Software, MCC App, SAC Railway Software, Railway Housekeeping App, Railway Management System, IT Solutions, Web Development, Mobile App Development, Software Company Greater Noida">

    <meta name="robots" content="INDEX,FOLLOW">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logo/favicon.png') }}" type="image/png">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Magnific Popup -->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">

    <!-- Swiper Bundle -->
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">

    <!-- AOS -->
    <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">


    <style>
        .company-mega-menu { width: min(900px, 90vw); left: 0; padding: 28px !important; }
        .company-menu-heading { display:flex; align-items:center; gap:10px; color:#4B4099; font-weight:700; font-size:15px; margin-bottom:12px; }
        .company-menu-heading i { font-size:20px; }
        .company-menu-list { list-style:none; padding:0; margin:0; }
        .company-menu-list li { margin:0 0 8px; }
        .company-menu-list a { display:block; color:#333; font-size:14px; line-height:1.45; padding:4px 0; transition:all .2s ease; }
        .company-menu-list a:hover { color:#4B4099; padding-left:5px; }
        .company-mobile-heading { color:#4B4099 !important; font-weight:700; margin-top:12px; padding:8px 12px 4px; }
        .mobile-company-menu, .mobile-company-menu ul { list-style:none; padding-left:0; margin:0; }
        .mobile-company-menu > li { padding:8px 0; }
        .mobile-company-menu .nav-submenu { position:static !important; display:block; width:100%; box-shadow:none; padding:8px 0 8px 12px !important; }
        .mobile-company-menu .nav-submenu a { display:block; padding:7px 12px; color:#333; font-size:14px; }
        @media (max-width: 991.98px) { .company-mega-menu { position:static !important; width:100%; } }

        /* Refined Softmech navigation mega menus */
        .company-mega-menu {
            width: min(1160px, calc(100vw - 48px)) !important;
            left: 50% !important;
            transform: translateX(-22%);
            padding: 30px !important;
            border: 1px solid rgba(75,64,153,.10);
            border-top: 3px solid #4B4099;
            border-radius: 14px !important;
            box-shadow: 0 18px 55px rgba(24,20,55,.16);
            background: #fff;
        }
        .company-mega-menu .row { --bs-gutter-x: 26px; --bs-gutter-y: 22px; }
        .company-mega-menu .company-menu-heading {
            font-size: 14px;
            letter-spacing: .15px;
            color: #4B4099;
            padding: 0 0 10px;
            margin: 0 0 10px;
            border-bottom: 1px solid #eceaf5;
        }
        .company-mega-menu .company-menu-heading i {
            width: 34px; height: 34px; display:inline-flex; align-items:center; justify-content:center;
            border-radius: 9px; background:#f1effa; color:#4B4099; font-size:18px;
        }
        .company-mega-menu .company-menu-list li { margin: 0 0 3px; }
        .company-mega-menu .company-menu-list a {
            position:relative; border-radius:6px; padding:7px 9px !important;
            font-size:13px; line-height:1.4; color:#55516a;
        }
        .company-mega-menu .company-menu-list a:hover {
            color:#4B4099; background:#f5f3fc; padding-left:14px !important;
        }
        .nav-menu > .nav-menu__item > .nav-menu__link { white-space:nowrap; }
        .mobile-company-menu > .nav-menu__item > .nav-menu__link { font-weight:700; }
        @media (min-width: 992px) {
            .header-menu .nav-menu { gap: 28px !important; }
            .company-mega-menu { max-height: min(78vh, 720px); overflow-y:auto; }
        }
        @media (max-width: 991.98px) {
            .company-mega-menu { width:100% !important; left:auto !important; transform:none; border-radius:8px !important; box-shadow:none; }
        }

        /* Mega menu icons and smooth entrance / hover motion */
        .nav-top-icon { color:#4B4099; font-size:17px; margin-right:7px; vertical-align:-2px; transition:transform .25s ease,color .25s ease; }
        .nav-menu__item:hover > .nav-menu__link .nav-top-icon { color:#7468c5; transform:translateY(-2px) scale(1.08); }
        .company-mega-menu { transform-origin:top center; animation:softmechMegaIn .28s cubic-bezier(.2,.75,.25,1) both; }
        @keyframes softmechMegaIn { from { opacity:0; translate:0 12px; scale:.985; } to { opacity:1; translate:0 0; scale:1; } }
        .company-menu-list a { display:flex !important; align-items:flex-start; gap:8px; transition:color .22s ease,background .22s ease,transform .22s ease,padding .22s ease !important; }
        .company-menu-list a .company-link-icon { color:#9b94c5; font-size:13px; flex:0 0 13px; margin-top:2px; transition:transform .22s ease,color .22s ease; }
        .company-menu-list a:hover .company-link-icon { color:#4B4099; transform:translate(2px,-2px); }
        .company-menu-heading i { transition:transform .25s ease,background .25s ease; }
        .company-menu-heading:hover i { transform:rotate(-7deg) scale(1.08); background:#e8e4fb; }
        @media (prefers-reduced-motion: reduce) { .company-mega-menu, .company-menu-list a, .company-menu-heading i, .nav-top-icon { animation:none !important; transition:none !important; } }


        /* Fresh 2026 mega-menu visual system */
        .company-mega-menu {
            width: min(1180px, calc(100vw - 40px)) !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            padding: 26px !important;
            background: linear-gradient(145deg,#ffffff 0%,#fbfaff 100%) !important;
            border: 1px solid #e8e4f5 !important;
            border-radius: 20px !important;
            box-shadow: 0 24px 70px rgba(35,27,83,.19), 0 4px 14px rgba(35,27,83,.06) !important;
            overflow: hidden;
            isolation: isolate;
        }
        .company-mega-menu:before {
            content: ""; position:absolute; z-index:-1; top:-95px; right:-65px;
            width:260px; height:260px; border-radius:50%;
            background:radial-gradient(circle,rgba(112,91,205,.12),rgba(112,91,205,0) 70%);
        }
        .company-mega-menu:after {
            content:"SOFTMECH SOLUTIONS  •  TECHNOLOGY THAT WORKS";
            display:block; margin-top:20px; padding-top:13px;
            border-top:1px solid #eeebf7; color:#9892b2;
            font-size:10px; font-weight:800; letter-spacing:1.5px;
        }
        .company-mega-menu > .row { --bs-gutter-x:18px; --bs-gutter-y:18px; }
        .company-mega-menu > .row > .col {
            padding:18px; border:1px solid #efedf7; border-radius:15px;
            background:rgba(255,255,255,.88); transition:transform .28s ease,box-shadow .28s ease,border-color .28s ease;
        }
        .company-mega-menu > .row > .col:hover {
            transform:translateY(-4px); border-color:#d9d2f3;
            box-shadow:0 12px 28px rgba(75,64,153,.09);
        }
        .company-mega-menu .company-menu-heading {
            display:flex; align-items:center; gap:10px; margin:0 0 12px !important;
            padding:0 0 12px; border-bottom:1px solid #efedf7;
            color:#33286f; font-size:13px; line-height:1.35; font-weight:800;
            letter-spacing:.25px;
        }
        .company-mega-menu .company-menu-heading i {
            flex:0 0 36px; width:36px; height:36px; display:inline-flex;
            align-items:center; justify-content:center; border-radius:12px;
            background:linear-gradient(135deg,#eeeaff,#f7f5ff); color:#5848ad;
            font-size:19px; box-shadow:inset 0 0 0 1px rgba(75,64,153,.07);
        }
        .company-mega-menu .company-menu-list { margin:0; padding:0; list-style:none; }
        .company-mega-menu .company-menu-list li { margin:2px 0 !important; }
        .company-mega-menu .company-menu-list a {
            display:flex !important; align-items:flex-start; gap:9px;
            padding:8px 9px !important; border-radius:9px; color:#55516b;
            font-size:12.5px; line-height:1.45; font-weight:600;
            transition:background .2s ease,color .2s ease,transform .2s ease !important;
        }
        .company-mega-menu .company-menu-list a:hover {
            color:#4b4099 !important; background:#f1effb !important;
            padding-left:12px !important; transform:translateX(2px);
        }
        .company-mega-menu .company-link-icon {
            flex:0 0 14px; margin-top:2px; color:#aaa3d0;
            font-size:13px; transition:transform .2s ease,color .2s ease;
        }
        .company-mega-menu .company-menu-list a:hover .company-link-icon {
            color:#4b4099; transform:translate(2px,-2px);
        }
        .company-mega-menu > .company-menu-list { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:5px 18px; }
        .nav-menu > .nav-menu__item > .nav-menu__link { transition:color .2s ease,transform .2s ease; }
        .nav-menu > .nav-menu__item:hover > .nav-menu__link { color:#bcb3ff !important; }
        .nav-top-icon { color:#bcb3ff !important; font-size:18px; margin-right:7px; transition:transform .25s ease; }
        .nav-menu > .nav-menu__item:hover > .nav-menu__link .nav-top-icon { transform:translateY(-3px) rotate(-6deg); }
        @keyframes smMegaReveal { from {opacity:0; transform:translate(-50%,12px) scale(.985);} to {opacity:1; transform:translate(-50%,0) scale(1);} }
        .company-mega-menu { animation:smMegaReveal .32s cubic-bezier(.2,.8,.2,1) both; }
        @media (min-width:992px) { .company-mega-menu { max-height: min(78vh,760px); overflow-y:auto; } }
        @media (max-width:991.98px) {
            .company-mega-menu { width:100% !important; left:auto !important; transform:none !important; padding:12px !important; border-radius:12px !important; box-shadow:none !important; animation:none; }
            .company-mega-menu > .row > .col { padding:13px; }
            .company-mega-menu > .company-menu-list { grid-template-columns:1fr; }
            .company-mega-menu:after { margin-top:12px; }
        }
        @media (prefers-reduced-motion:reduce) { .company-mega-menu,.company-mega-menu * { animation:none !important; transition:none !important; } }

    </style>


    <style>
    /* FIX: keep desktop mega menus fully inside the viewport */
    @media (min-width: 992px) {
        .header-menu .nav-menu > .nav-menu__item { position: static !important; }
        .header-menu .nav-menu { position: static !important; }
        .header-menu { position: relative !important; }
        .header-menu .company-mega-menu {
            position: absolute !important;
            left: 20px !important;
            right: 20px !important;
            top: 100% !important;
            width: auto !important;
            max-width: 1420px !important;
            margin: 0 auto !important;
            transform: none !important;
            box-sizing: border-box !important;
            overflow-x: hidden !important;
        }
        .header-menu .company-mega-menu > .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .header-menu .company-mega-menu > .row > .col {
            min-width: 0;
        }
        .company-mega-menu { animation: smMenuDrop .24s ease-out both !important; }
        @keyframes smMenuDrop {
            from { opacity: 0; translate: 0 10px; }
            to { opacity: 1; translate: 0 0; }
        }
    }
    @media (max-width: 991.98px) {
        .header-menu .company-mega-menu {
            position: static !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }
    }
    </style>


    <style>
    /* Softmech mega-menu typography refinement */
    .company-mega-menu,
    .company-mega-menu * {
        font-family: "Nunito", "Nunito Sans", Arial, sans-serif !important;
        font-style: normal;
        text-rendering: optimizeLegibility;
    }
    .company-mega-menu .company-menu-heading {
        font-size: 15px !important;
        line-height: 1.4 !important;
        font-weight: 800 !important;
        letter-spacing: 0 !important;
    }
    .company-mega-menu .company-menu-list a {
        font-size: 14px !important;
        line-height: 1.55 !important;
        font-weight: 600 !important;
        letter-spacing: 0 !important;
        color: #55516b !important;
    }
    .company-mega-menu .company-menu-list a:hover {
        color: #4b4099 !important;
    }
    .company-mega-menu .company-link-icon {
        font-size: 13px !important;
    }
    @media (max-width: 991.98px) {
        .company-mega-menu .company-menu-heading { font-size: 14px !important; }
        .company-mega-menu .company-menu-list a { font-size: 14px !important; }
    }
    </style>


<style>
/* Final mega-menu font tuning */
.company-mega-menu,
.company-mega-menu * {
    font-family: inherit !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
}
.company-mega-menu .company-menu-heading {
    font-size: 14px !important;
    line-height: 1.35 !important;
    font-weight: 700 !important;
    color: #352d70 !important;
}
.company-mega-menu .company-menu-list a {
    font-size: 13.5px !important;
    line-height: 1.45 !important;
    font-weight: 500 !important;
    color: #5c5870 !important;
    white-space: normal !important;
    overflow-wrap: anywhere;
}
.company-mega-menu .company-menu-list a:hover {
    color: #4b4099 !important;
}
.company-mega-menu .company-menu-heading i {
    font-size: 17px !important;
}
.company-mega-menu .company-menu-list a .company-link-icon {
    font-size: 12px !important;
}
</style>

</head>

<body>


   
<!--==================== Preloader Start ====================-->
<div class="preloader" id="preloader">
    <div class="loader-wrapper">
        <div class="ring ring-1"></div>
        <div class="ring ring-2"></div>
        <div class="ring ring-3"></div>

        <div class="loader-logo">
            <i class="ph ph-cpu icon"></i>
            <span class="name h4">Softmech</span>
        </div>

        <div class="loading-text">
            <span>L</span>
            <span>O</span>
            <span>A</span>
            <span>D</span>
            <span>I</span>
            <span>N</span>
            <span>G</span>
        </div>
    </div>
</div>
<!--==================== Preloader End ====================-->


    <!-- ========================== Settings Panel start ==================================== -->
<div
  class="settings-panel position-fixed top-50 translate-middle-y tw-z-999 d-flex align-items-center"
>
  <button
    type="button"
    class="settings-button tw-w-12 tw-h-12 bg-main-600 text-white hover-bg-main-800 tw-duration-100 d-flex justify-content-center align-items-center"
  >
    <i
      class="ph-fill ph-gear-six setting-icon tw-text-2xl tw-leading-none animation-rotate tw-w-6 tw-h-6"
    ></i>
    <i
      class="ph-bold ph-x close-icon tw-text-2xl tw-leading-none tw-w-6 tw-h-6"
    ></i>
  </button>


   
  </div>
</div>
<!-- ========================== Settings Panel end ==================================== -->


    <!--==================== Overlay Start ====================-->
    <div class="overlay"></div>
    <!--==================== Overlay End ====================-->

    <!--==================== Sidebar Overlay End ====================-->
    <div class="side-overlay"></div>
    <!--==================== Sidebar Overlay End ====================-->

    <!-- Custom Toast Message start -->
    <div id="toast-container"></div>
    <!-- Custom Toast Message End -->

    <!-- ==================== Scroll to Top End Here ==================== -->
    <div class="progress-wrap cursor-big">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>
    <!-- ==================== Scroll to Top End Here ==================== -->

    <!-- Custom Cursor Start -->
    <div class="cursor"></div>
    <span class="dot"></span>
    <!-- Custom Cursor End -->


    <div class="search_popup">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="search_wrapper">
                        <div class="search_top d-flex justify-content-between align-items-center">
                            <div class="search_logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo">
                                </a>
                            </div>
                            <div class="search_close">
                                <button type="button" class="search_close_btn">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17 1L1 17" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M1 1L17 17" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="search_form">
                            <form action="#">
                                <div class="search_input">
                                    <input class="search-input-field" type="text" placeholder="Type here to search...">
                                    <span class="search-focus-border"></span>
                                    <button type="submit">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9.55 18.1C14.272 18.1 18.1 14.272 18.1 9.55C18.1 4.82797 14.272 1 9.55 1C4.82797 1 1 4.82797 1 9.55C1 14.272 4.82797 18.1 9.55 18.1Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M19.0002 19.0002L17.2002 17.2002" stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="search-popup-overlay"></div>

    <!-- ==================== bottom blur shadow start Here ==================== -->
    <div class="blur-bottom-shadow tw-duration-300"></div>
    <!-- ==================== bottom blur shadow End Here ==================== -->


    <!-- ==================== Mobile Menu Start Here ==================== -->
<div class="mobile-menu d-lg-none d-block scroll-sm position-fixed bg-white tw-w-300-px tw-h-screen overflow-y-auto tw-p-6 tw-z-9999 tw--translate-x-full tw-pb-68 ">

    <button type="button" class="close-button position-absolute tw-end-0 top-0 tw-me-2 tw-mt-2 tw-w-605 tw-h-605 rounded-circle d-flex justify-content-center align-items-center text-neutral-900 bg-neutral-200 hover-bg-neutral-900 hover-text-white"> 
        <i class="ph ph-x"></i>
    </button>

    <div class="mobile-menu__inner">
        <a href="{{ route('home') }}" class="mobile-menu__logo">
            <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo">
        </a>
        <div class="mobile-menu__menu">
            <ul class="nav-menu mobile-company-menu">
                <li class="nav-menu__item has-submenu">
                    <a class="nav-menu__link" href="javascript:void(0)">Company</a>
                  <ul class="nav-submenu">
    <li class="company-mobile-heading">01. About Us</li>
    <li><a href="company-profile">Company Profile</a></li>
    <li><a href="team">Our Team</a></li>
    <li><a href="vision-mission">Vision &amp; Mission</a></li>
    <li><a href="Certifications_Compliance">Certifications &amp; Compliance</a></li>
    <li><a href="empanelment">Railway or Government Empanelment Proof</a></li>
    <li><a href="testimonials">Testimonials</a></li>
    <li><a href="clients">Our Clients</a></li>

    <li class="company-mobile-heading">02. Contact Us</li>
    <li><a href="contact">Contact Us</a></li>

    <li class="company-mobile-heading">03. Gallery</li>
    <li><a href="diwali-celebration-2026">Diwali Celebration 2026</a></li>
    <li><a href="holi-celebration-2026">Holi Celebration 2026</a></li>
    <li><a href="diwali-celebration-2025">Diwali Celebration 2025</a></li>
    <li><a href="birthday-celebration">Birthday Celebration</a></li>
    <li><a href="video-gallery">Video Gallery</a></li>

    <li class="company-mobile-heading">04. Career</li>
    <li><a href="current-openings">Current Openings</a></li>
    <li><a href="life-at-softmech">Life @ Softmech</a></li>
    <li><a href="internship-programs">Internship Programs</a></li>

    <li class="company-mobile-heading">05. Resources</li>
    <li><a href="blogs">Blogs</a></li>
    <li><a href="downloads">Downloads (Brochures, PDFs)</a></li>
</ul>
                </li>
<li class="nav-menu__item has-submenu"><a class="nav-menu__link" href="javascript:void(0)">Solutions / Products</a><ul class="nav-submenu"><li class="company-mobile-heading">Railway Application Development</li><li><a href="obhs-software.html">OBHS (On-Board Housekeeping Service) Software</a></li><li><a href="obhs-mcc-integration.html">Integrate OBHS & MCC Application</a></li><li><a href="mcc.html">MCC (Mechanized Coach Cleaning)</a></li><li><a href="sac.html">SAC (Station Area Cleaning)</a></li><li><a href="biometric-attendance.html">Biometric Attendance for Different Contractual Work</a></li><li><a href="rlms.html">RLMS (Railway Laundry Management System)</a></li><li><a href="rccms.html">RCCMS (Railway Colony Complaint Management System)</a></li><li><a href="e-token-system.html">E-Token System for Tatkal Ticket</a></li><li><a href="rcdms.html">RCDMS (Railway Coaching Depot Management System)</a></li><li class="company-mobile-heading">Custom Software Development</li><li><a href="erp-development.html">Tailored ERP Modules for Operations</a></li><li><a href="role-based-dashboards.html">Role-Based Dashboards for Staff & Admin</a></li><li><a href="api-integration.html">API Integration with Third-Party</a></li><li><a href="web-design-development.html">Web Design & Development</a></li><li class="company-mobile-heading">Mobile App Solutions</li><li><a href="android-app-development.html">Android App Development</a></li><li><a href="worker-tracking.html">Worker Tracking & Geo-Tagging</a></li><li><a href="daily-logs-alerts.html">Daily Log Entries & Real-Time Alerts</a></li><li><a href="offline-sync-cloud-backup.html">Offline Data Sync & Cloud Backup</a></li><li class="company-mobile-heading">Data Reporting & Analytics</li><li><a href="reports-analytics.html">Daily, Weekly & Monthly Reports (PDF, Excel)</a></li><li><a href="performance-dashboards.html">Performance Dashboards</a></li><li><a href="contractor-reports.html">Auto-Generated Contractor Reports</a></li><li><a href="mis-kpi-integration.html">MIS & KPI Integration</a></li><li class="company-mobile-heading">AMC & Technical Support</li><li><a href="amc.html">Annual Maintenance Contracts (AMC)</a></li><li><a href="technical-assistance.html">24/7 Technical Assistance</a></li><li><a href="support-maintenance.html">Bug Fixing, Upgrades & Monitoring</a></li></ul></li><li class="nav-menu__item has-submenu"><a class="nav-menu__link" href="javascript:void(0)">Industries</a><ul class="nav-submenu"><li><a href="railway.html">Railway</a></li><li><a href="government-projects.html">Government Projects</a></li><li><a href="public-sector-utilities.html">Public Sector Utilities</a></li><li><a href="hotel-industries.html">Hotel Industries</a></li><li><a href="e-commerce.html">E Commerce</a></li><li><a href="education.html">Education</a></li><li><a href="hospital-&-pharmacy.html">Hospital & Pharmacy</a></li><li><a href="media-&-news.html">Media & News</a></li></ul></li><li class="nav-menu__item has-submenu"><a class="nav-menu__link" href="javascript:void(0)">Projects / Case Studies</a><ul class="nav-submenu"><li><a href="completed-projects.html">Completed Projects</a></li><li><a href="ongoing-deployments.html">Ongoing Deployments</a></li><li><a href="client-success-stories.html">Client Success Stories</a></li></ul></li>
            </ul>
        </div>
    </div>
</div>
<!-- ==================== Mobile Menu End Here ==================== -->

    <!-- ========================= Right sidebar start ============================ -->
    
<div class="right-sidebar">
    <img src="{{ asset('assets/images/bg/right-sidebar-bg.png') }}" alt="Shape Image"
        class="position-absolute start-0 top-0 w-100 h-100 object-fit-cover z-n1">

    <div class="tw-p-10 text-center">
        <div class="">
            <div class="d-flex justify-content-end">
                <button type="button"
                    class="right-sidebar__close tw-text-2xl text-white hover-text-brand tw-duration-300">
                    <i class="ph ph-x"></i>
                </button>
            </div>

            <div class="logo tw-mt-12">
                <a href="{{ route('home') }}" class="link">
                    <img src="{{ asset('assets/images/logo/logo-new-white.png') }}" alt="Logo" class="max-w-200-px">
                </a>
            </div>

            <p class="text-white tw-text-lg tw-mt-8">
                Softmech India Pvt. Ltd. delivers smart IT solutions, innovative software, and AI-powered technology to solve business challenges.
            </p>

            <div class="tw-my-10 w-100 tw-h-px border border-white-20"></div>

            <!-- Upcoming Work Updates -->
            <div class="">
                <h2 class="text-white h5 tw-mb-8">Upcoming Work Updates</h2>

                <div class="text-start">

                    <div class="border border-white-20 rounded-3 tw-p-4 tw-mb-4">
                        <h3 class="text-white h6 tw-mb-2">
                            <i class="ph ph-train me-2"></i>
                            OBHS Software Enhancements
                        </h3>
                        <p class="text-white tw-text-sm mb-0">
                            Upcoming improvements in On Board Housekeeping Service management and monitoring.
                        </p>
                    </div>

                    <div class="border border-white-20 rounded-3 tw-p-4 tw-mb-4">
                        <h3 class="text-white h6 tw-mb-2">
                            <i class="ph ph-buildings me-2"></i>
                            MCC & SAC Solutions
                        </h3>
                        <p class="text-white tw-text-sm mb-0">
                            Enhancing cleaning operations monitoring for railway stations and platforms.
                        </p>
                    </div>

                    <div class="border border-white-20 rounded-3 tw-p-4">
                        <h3 class="text-white h6 tw-mb-2">
                            <i class="ph ph-code me-2"></i>
                            New Technology Initiatives
                        </h3>
                        <p class="text-white tw-text-sm mb-0">
                            Exploring new software features and technology-driven business solutions.
                        </p>
                    </div>

                </div>
            </div>
            <!-- End Upcoming Work Updates -->

            <div class="tw-my-10 w-100 tw-h-px border border-white-20"></div>

            <div class="">
                <h2 class="text-white h5 tw-mb-8">Follow</h2>
                <ul class="d-inline-flex align-items-center tw-gap-205">
                    <li>
                        <a href="https://www.facebook.com/"
                            class="tw-text-xl d-flex text-white hover-text-white justify-content-center align-items-center tw-w-11 tw-h-11 border border-white-20 rounded-circle hover-bg-brand">
                            <i class="ph ph-facebook-logo"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.linkedin.com/"
                            class="tw-text-xl d-flex text-white hover-text-white justify-content-center align-items-center tw-w-11 tw-h-11 border border-white-20 rounded-circle hover-bg-brand">
                            <i class="ph ph-linkedin-logo"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.pinterest.com/"
                            class="tw-text-xl d-flex text-white hover-text-white justify-content-center align-items-center tw-w-11 tw-h-11 border border-white-20 rounded-circle hover-bg-brand">
                            <i class="ph ph-pinterest-logo"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.instagram.com/"
                            class="tw-text-xl d-flex text-white hover-text-white justify-content-center align-items-center tw-w-11 tw-h-11 border border-white-20 rounded-circle hover-bg-brand">
                            <i class="ph ph-instagram-logo"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

    <!-- ========================= Right sidebar end ============================ -->


<div id="smooth-wrapper">
    <div id="smooth-content">

        <!-- =============================== New top header one start ================================ -->
<div class="new-top-header-one tw-py-3 bg-brand-two">
    <div class="container max-w-1560-px">
        <div class="d-flex align-items-center tw-gap-6 justify-content-between">

            <div class="d-sm-flex d-none align-items-center tw-gap-6">
                <div class="d-sm-flex d-none align-items-center tw-gap-2 fw-medium">
                    <span class="d-md-flex d-none tw-text-xl text-white">
                        <i class="ph ph-phone-call"></i>
                    </span>
                    <a class="d-flex hover-common-underline fw-medium text-new-neutral-40 hover-text-white" href="whatsapp://send?phone=18096598654">
                      +91-6826-2168-63
                    </a>
                </div>
                <span class="tw-w-px tw-h-6 bg-white-20"></span>
                <div class="d-flex align-items-center tw-gap-2 fw-medium">
                    <span class="d-md-flex d-none tw-text-xl text-white">
                        <i class="ph ph-envelope-open"></i>
                    </span>
                    <a href="mailto:demo@gmail.com"
                        class="d-flex hover-common-underline fw-medium text-new-neutral-40 hover-text-white">info@softmechsolution.com</a>
                </div>
                <span class="d-lg-flex d-none tw-w-px tw-h-6 bg-white-20"></span>
                <div class="d-lg-flex d-none align-items-center tw-gap-2 fw-medium">
                    <span class="d-md-flex d-none tw-text-xl text-white">
                        <i class="ph ph-map-pin-line"></i>
                    </span>
                    <span class="d-flex fw-medium text-new-neutral-40">NX-ONE , G Noida , UP</span>
                </div>
            </div>

            <div class="d-xl-flex d-none align-items-center tw-gap-3">
                <span class="d-flex fw-medium text-new-neutral-40 text-white">Follow US -</span>
                <ul class="d-flex align-items-center tw-gap-205">
                    <li>
                        <a href="https://www.facebook.com/"
                            class="hover-icon-fill text-new-neutral-40 tw-text-xl d-flex hover-text-white">
                            <i class="ph ph-facebook-logo"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.linkedin.com/"
                            class="hover-icon-fill text-new-neutral-40 tw-text-xl d-flex hover-text-white">
                            <i class="ph ph-linkedin-logo"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.pinterest.com/"
                            class="hover-icon-fill text-new-neutral-40 tw-text-xl d-flex hover-text-white">
                            <i class="ph ph-pinterest-logo"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.instagram.com/"
                            class="hover-icon-fill text-new-neutral-40 tw-text-xl d-flex hover-text-white">
                            <i class="ph ph-instagram-logo"></i>
                        </a>
                    </li>
                </ul>
            </div>

            <div
                class="d-flex align-items-center tw-gap-6 flex-sm-grow-0 flex-grow-1 justify-content-between justify-content-sm-start">
                <div class="d-flex align-items-center tw-gap-2 fw-medium">
                    <span class="d-flex tw-text-xl text-white">
                        <i class="ph ph-users"></i>
                    </span>
                    <a href="javascript:void(0)"
                        class="d-flex hover-common-underline fw-medium text-new-neutral-40 hover-text-white">Sign In</a>
                </div>
                <span class="tw-w-px tw-h-6 bg-white-20"></span>
                <div class="d-flex align-items-center tw-gap-2 fw-medium">
                    <span class="d-flex tw-text-xl text-white">
                        <i class="ph ph-user-plus"></i>
                    </span>
                    <a href="javascript:void(0)"
                        class="d-flex hover-common-underline fw-medium text-new-neutral-40 hover-text-white">Register</a>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- =============================== New top header one end ================================ -->

        <!-- ==================== Header Start Here ==================== -->

@include('partials.header')

<main>
    @yield('content')
</main>

@include('partials.footer')

<!-- ==================== Footer End ==================== -->




    </div>
</div>

<!-- Jquery js -->
<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<!-- phosphor Js -->
<script src="{{ asset('assets/js/phosphor-icon.js') }}"></script>
<!-- Bootstrap Bundle Js -->
<script src="{{ asset('assets/js/boostrap.bundle.min.js') }}"></script>
<!-- aos -->
<script src="{{ asset('assets/js/aos.js') }}"></script>

<!-- GSAP js -->
<script src="{{ asset('assets/js/gsap-plugin.js') }}"></script>
<!-- Marquee -->
<script src="{{ asset('assets/js/marquee-main.js') }}"></script>
<!-- swiper bundel -->
<script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
<!-- custom GSAP -->
<script src="{{ asset('assets/js/custom-gsap.js') }}"></script>
<!-- counter up -->
<script src="{{ asset('assets/js/counter-up.main.js') }}"></script>
<!-- magific popup -->
<script src="{{ asset('assets/js/magific-popup.js') }}"></script>
<!-- typed -->
<script src="{{ asset('assets/js/typed.min.js') }}"></script>
<!-- distortion img -->
<script type="module" src="{{ asset('assets/js/distortion-img.js') }}"></script>

<!-- main js -->
<script src="{{ asset('assets/js/main.js') }}"></script>




</body>
</html>
