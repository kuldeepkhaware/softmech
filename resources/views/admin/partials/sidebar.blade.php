
<aside class="sidebar" id="sidebar">

    <div class="logo">
        <img src="{{ asset('assets/images/logo/logo-new-white.png') }}"
             alt="Softmech India Pvt. Ltd.">
    </div>

    <div class="menu-label">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}" class="nav-link active">
        <span class="ico">▦</span> Dashboard
    </a>

    <div class="menu-label">WEBSITE MANAGEMENT</div>

    <!-- PAGES DROPDOWN -->
    <button type="button"
            class="nav-link pages-toggle"
            id="pagesToggle"
            onclick="togglePagesMenu()">

        <span class="ico">▤</span>
        Pages
        <span class="arrow">▼</span>
    </button>

    <div class="pages-submenu" id="pagesSubmenu">

        <!-- COMPANY -->
        <details class="pages-group">
            <summary>01. COMPANY</summary>
            <div class="pages-group-links">
                <a href="{{ url('/company-profile') }}" target="_blank">Company Profile</a>
                <a href="{{ url('/team') }}" target="_blank">Our Team</a>
                <a href="{{ url('/vision-mission') }}" target="_blank">Vision & Mission</a>
                <a href="{{ url('/certifications_compliance') }}" target="_blank">Certifications & Compliance</a>
                <a href="{{ url('/railway-government-empanelment-proof') }}" target="_blank">Railway / Government Empanelment Proof</a>
                <a href="{{ url('/testimonials') }}" target="_blank">Testimonials</a>
                <a href="{{ url('/clients') }}" target="_blank">Our Clients</a>
                <a href="{{ url('/contact') }}" target="_blank">Contact Us</a>
                <a href="{{ url('/diwali-2026') }}" target="_blank">Diwali Celebration 2026</a>
                <a href="{{ url('/holi-celebration-2026') }}" target="_blank">Holi Celebration 2026</a>
                <a href="{{ url('/diwali-celebration-2025') }}" target="_blank">Diwali Celebration 2025</a>
                <a href="{{ url('/birthday-celebration') }}" target="_blank">Birthday Celebration</a>
                <a href="{{ url('/video-gallery') }}" target="_blank">Video Gallery</a>
                <a href="{{ url('/current-openings') }}" target="_blank">Current Openings</a>
                <a href="{{ url('/life-at-softmech') }}" target="_blank">Life @ Softmech</a>
                <a href="{{ url('/internship-programs') }}" target="_blank">Internship Programs</a>
                <a href="{{ url('/blog') }}" target="_blank">Blogs</a>
                <a href="{{ url('/downloads') }}" target="_blank">Downloads</a>
            </div>
        </details>

        <!-- SOLUTIONS / PRODUCTS -->
        <details class="pages-group">
            <summary>02. SOLUTIONS / PRODUCTS</summary>
            <div class="pages-group-links">
                <a href="{{ url('/obhs') }}" target="_blank">OBHS</a>
                <a href="{{ url('/enhance-obhs-application') }}" target="_blank">Enhance OBHS & MCC</a>
                <a href="{{ url('/mcc') }}" target="_blank">MCC</a>
                <a href="{{ url('/sac') }}" target="_blank">SAC</a>
                <a href="{{ url('/biometric-attendance') }}" target="_blank">Biometric Attendance</a>
                <a href="{{ url('/rlms') }}" target="_blank">RLMS</a>
                <a href="{{ url('/rccms') }}" target="_blank">RCCMS</a>
                <a href="{{ url('/tatkal-e-token') }}" target="_blank">E-Token System</a>
                <a href="{{ url('/rcdms') }}" target="_blank">RCDMS</a>
                <a href="{{ url('/tailored-erp-modules') }}" target="_blank">Tailored ERP Modules</a>
                <a href="{{ url('/role-based-dashboards') }}" target="_blank">Role-Based Dashboards</a>
                <a href="{{ url('/api-integration-third-party') }}" target="_blank">API Integration</a>
                <a href="{{ url('/web-design-development') }}" target="_blank">Web Design & Development</a>
                <a href="{{ url('/android-app-development') }}" target="_blank">Android App Development</a>
                <a href="{{ url('/worker-tracking-geo-tagging') }}" target="_blank">Worker Tracking & Geo-Tagging</a>
                <a href="{{ url('/daily-log-entries-real-time-alerts') }}" target="_blank">Daily Log Entries & Alerts</a>
                <a href="{{ url('/offline-data-sync-cloud-backup') }}" target="_blank">Offline Data Sync & Cloud Backup</a>
                <a href="{{ url('/daily-weekly-monthly-reports') }}" target="_blank">Daily / Weekly / Monthly Reports</a>
                <a href="{{ url('/performance-dashboards') }}" target="_blank">Performance Dashboards</a>
                <a href="{{ url('/auto-generated-contractor-reports') }}" target="_blank">Contractor Reports</a>
                <a href="{{ url('/mis-kpi-integration') }}" target="_blank">MIS & KPI Integration</a>
                <a href="{{ url('/annual-maintenance-contracts-amc') }}" target="_blank">AMC</a>
                <a href="{{ url('/24-7-technical-assistance') }}" target="_blank">24/7 Technical Assistance</a>
                <a href="{{ url('/bug-fixing-upgrades-monitoring') }}" target="_blank">Bug Fixing & Upgrades</a>
            </div>
        </details>

        <!-- INDUSTRIES -->
        <details class="pages-group">
            <summary>03. INDUSTRIES</summary>
            <div class="pages-group-links">
                <a href="{{ url('/industries-railway-focused') }}" target="_blank">Railway</a>
                <a href="{{ url('/government-projects') }}" target="_blank">Government Projects</a>
                <a href="{{ url('/public-sector-utilities') }}" target="_blank">Public Sector Utilities</a>
                <a href="{{ url('/hotel-industries') }}" target="_blank">Hotel Industries</a>
                <a href="{{ url('/ecommerce-industry') }}" target="_blank">E Commerce</a>
                <a href="{{ url('/education-industry') }}" target="_blank">Education</a>
                <a href="{{ url('/hospital-pharmacy') }}" target="_blank">Hospital & Pharmacy</a>
                <a href="{{ url('/media-news') }}" target="_blank">Media & News</a>
            </div>
        </details>

        <!-- PROJECTS -->
        <details class="pages-group">
            <summary>04. PROJECTS / CASE STUDIES</summary>
            <div class="pages-group-links">
                <a href="{{ url('/completed-projects') }}" target="_blank">Completed Projects</a>
                <a href="{{ url('/ongoing-deployments') }}" target="_blank">Ongoing Deployments</a>
                <a href="{{ url('/client-success-stories') }}" target="_blank">Client Success Stories</a>
            </div>
        </details>

    </div>

    <div class="menu-label">COMMUNICATION</div>

    <a href="#" class="nav-link">
        <span class="ico">✉</span> Enquiries
    </a>

    <div class="menu-label">SYSTEM</div>

    <a href="#" class="nav-link">
        <span class="ico">⌕</span> SEO Settings
    </a>

    <a href="#" class="nav-link">
        <span class="ico">⚙</span> Settings
    </a>

    <a href="#" class="nav-link">
        <span class="ico">♙</span> Users & Roles
    </a>

    <!-- SIDEBAR BOTTOM -->
    <div class="sidebar-bottom">

        <a href="{{ route('home') }}" target="_blank" class="nav-link">
            <span class="ico">↗</span> View Website
        </a>

        <form method="POST"
              action="{{ route('admin.logout') }}"
              class="logout-form">

            @csrf

            <button type="submit" class="nav-link logout-btn">
                <span class="ico">⇥</span> Logout
            </button>

        </form>

    </div>

</aside>
