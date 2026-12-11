
@extends('layouts.app')

@section('title', 'Sitemap | Softmech India Pvt. Ltd.')

@section('content')

<style>
    .sitemap-page {
        --sp-primary: #4b4099;
        --sp-secondary: #7063bd;
        --sp-ink: #29263d;
        --sp-muted: #777486;
        color: var(--sp-ink);
        overflow: hidden;
    }

    /* Hero Banner */
    .sitemap-hero {
        position: relative;
        min-height: 350px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 75px 20px;
        isolation: isolate;
        background:
            linear-gradient(110deg, rgba(35,29,85,.94), rgba(75,64,153,.83)),
            linear-gradient(135deg, #30245f, #7162bb);
    }

    .sitemap-hero:before {
        content: "";
        position: absolute;
        inset: 16px;
        border: 1px solid rgba(255,255,255,.25);
        pointer-events: none;
        z-index: -1;
    }

    .sitemap-hero-content {
        max-width: 800px;
        position: relative;
        z-index: 2;
    }

    .sitemap-kicker {
        display: block;
        color: #d8d1ff;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 16px;
    }

    .sitemap-hero h1 {
        color: #fff !important;
        font-size: clamp(40px, 5vw, 65px);
        font-weight: 800;
        margin-bottom: 17px;
    }

    .sitemap-hero h1 span {
        color: #d8d1ff;
    }

    .sitemap-hero p {
        color: rgba(255,255,255,.92) !important;
        font-size: 16px;
        line-height: 1.8;
        margin: 0;
    }

    .sitemap-breadcrumb {
        display: flex;
        justify-content: center;
        gap: 12px;
        list-style: none;
        padding: 0;
        margin: 22px 0 0;
    }

    .sitemap-breadcrumb li,
    .sitemap-breadcrumb a {
        color: #fff !important;
        font-size: 14px;
        text-decoration: none;
    }

    .sitemap-breadcrumb .active {
        color: #d8d1ff !important;
    }

    /* Sitemap Content */
    .sitemap-content {
        padding: 85px 0 95px;
        background: #fff;
    }

    .sitemap-heading {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 45px;
    }

    .sitemap-heading small {
        color: var(--sp-primary);
        font-weight: 800;
        letter-spacing: 2px;
    }

    .sitemap-heading h2 {
        color: var(--sp-ink) !important;
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 800;
        margin: 12px 0;
    }

    .sitemap-heading p {
        color: var(--sp-muted) !important;
        line-height: 1.8;
    }

    .sitemap-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .sitemap-card {
        background: #fff;
        border: 1px solid #eeedf5;
        border-radius: 13px;
        padding: 27px;
        box-shadow: 0 8px 30px rgba(40,30,80,.045);
        transition: .3s;
    }

    .sitemap-card:hover {
        border-color: #d6d0f1;
        box-shadow: 0 12px 35px rgba(75,64,153,.10);
        transform: translateY(-4px);
    }

    .sitemap-card-head {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 18px;
        border-bottom: 1px solid #eeedf5;
        margin-bottom: 16px;
    }

    .sitemap-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #f0edfc;
        color: var(--sp-primary);
        font-size: 19px;
        font-weight: 800;
    }

    .sitemap-card h3 {
        color: var(--sp-ink) !important;
        font-size: 18px;
        font-weight: 750;
        margin: 0;
    }

    .sitemap-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sitemap-links li {
        margin-bottom: 12px;
    }

    .sitemap-links li:last-child {
        margin-bottom: 0;
    }

    .sitemap-links a {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--sp-muted) !important;
        font-size: 14px;
        text-decoration: none;
        transition: .25s;
    }

    .sitemap-links a:before {
        content: "";
        width: 6px;
        height: 6px;
        flex-shrink: 0;
        background: #a59bd7;
        border-radius: 50%;
        transition: .25s;
    }

    .sitemap-links a:hover {
        color: var(--sp-primary) !important;
        padding-left: 5px;
    }

    .sitemap-links a:hover:before {
        background: var(--sp-primary);
    }

    .sitemap-bottom {
        text-align: center;
        margin-top: 50px;
        padding: 32px;
        border-radius: 13px;
        background: linear-gradient(120deg, #f1effb, #f8f7fc);
    }

    .sitemap-bottom h3 {
        color: var(--sp-ink) !important;
        font-size: 23px;
        font-weight: 800;
    }

    .sitemap-bottom p {
        color: var(--sp-muted) !important;
        line-height: 1.8;
    }

    .sitemap-bottom a {
        display: inline-block;
        padding: 12px 25px;
        background: var(--sp-primary);
        color: #fff !important;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 700;
        transition: .3s;
    }

    .sitemap-bottom a:hover {
        background: #30245f;
        transform: translateY(-3px);
    }

    @media(max-width:991px) {
        .sitemap-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width:767px) {
        .sitemap-hero {
            min-height: 300px;
            padding: 60px 20px;
        }

        .sitemap-content {
            padding: 55px 0;
        }

        .sitemap-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .sitemap-card {
            padding: 23px;
        }

        .sitemap-bottom {
            padding: 25px 20px;
        }
    }
</style>

<div class="sitemap-page">

    <!-- Hero Banner -->
    <section class="sitemap-hero">
        <div class="sitemap-hero-content">

            <span class="sitemap-kicker">
                Softmech India Pvt. Ltd.
            </span>

            <h1>
                Website <span>Sitemap</span>
            </h1>

            <p>
                Explore our website and easily find the information,
                services and solutions you are looking for.
            </p>

            <ul class="sitemap-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>/</li>
                <li class="active">Sitemap</li>
            </ul>

        </div>
    </section>


    <!-- Sitemap Content -->
    <section class="sitemap-content">
        <div class="container">

            <div class="sitemap-heading">
                <small>EXPLORE OUR WEBSITE</small>

                <h2>Find Everything in One Place</h2>

                <p>
                    Browse through the different sections of
                    Softmech India Pvt. Ltd. and discover our
                    company information, technology services,
                    railway solutions and resources.
                </p>
            </div>


            <div class="sitemap-grid">

                <!-- Company -->
                <div class="sitemap-card">
                    <div class="sitemap-card-head">
                        <div class="sitemap-icon">01</div>
                        <h3>Company</h3>
                    </div>

                    <ul class="sitemap-links">
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('/about-us') }}">About Us</a></li>
                        <li><a href="{{ url('/our-team') }}">Our Team</a></li>
                        <li><a href="{{ url('/gallery') }}">Gallery</a></li>
                        <li><a href="{{ url('/life-at-softmech') }}">Life at Softmech</a></li>
                        <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                    </ul>
                </div>


                <!-- Railway Solutions -->
                <div class="sitemap-card">
                    <div class="sitemap-card-head">
                        <div class="sitemap-icon">02</div>
                        <h3>Railway Solutions</h3>
                    </div>

                    <ul class="sitemap-links">
                        <li><a href="{{ url('/obhs') }}">OBHS Application</a></li>
                        <li><a href="{{ url('/mcc') }}">Mechanized Coach Cleaning (MCC)</a></li>
                        <li><a href="{{ url('/sac') }}">Station Area Cleaning (SAC)</a></li>
                        <li><a href="{{ url('/laundry-management-system') }}">Laundry Management System</a></li>
                        <li><a href="{{ url('/colony-management-system') }}">Colony Management System</a></li>
                    </ul>
                </div>


                <!-- IT Services -->
                <div class="sitemap-card">
                    <div class="sitemap-card-head">
                        <div class="sitemap-icon">03</div>
                        <h3>IT Services</h3>
                    </div>

                    <ul class="sitemap-links">
                        <li><a href="{{ url('/software-development') }}">Software Development</a></li>
                        <li><a href="{{ url('/web-development') }}">Web Development</a></li>
                        <li><a href="{{ url('/mobile-app-development') }}">Mobile App Development</a></li>
                        <li><a href="{{ url('/erp-solutions') }}">ERP Solutions</a></li>
                        <li><a href="{{ url('/custom-software-development') }}">Custom Software Development</a></li>
                    </ul>
                </div>


                <!-- Resources -->
                <div class="sitemap-card">
                    <div class="sitemap-card-head">
                        <div class="sitemap-icon">04</div>
                        <h3>Resources</h3>
                    </div>

                    <ul class="sitemap-links">
                        <li><a href="{{ url('/blog') }}">Blog</a></li>
                        <li><a href="{{ url('/news') }}">News & Updates</a></li>
                        <li><a href="{{ url('/events') }}">Events</a></li>
                    </ul>
                </div>


                <!-- Careers -->
                <div class="sitemap-card">
                    <div class="sitemap-card-head">
                        <div class="sitemap-icon">05</div>
                        <h3>Careers</h3>
                    </div>

                    <ul class="sitemap-links">
                        <li><a href="{{ url('/careers') }}">Careers</a></li>
                        <li><a href="{{ url('/current-openings') }}">Current Openings</a></li>
                    </ul>
                </div>


                <!-- Policies -->
                <div class="sitemap-card">
                    <div class="sitemap-card-head">
                        <div class="sitemap-icon">06</div>
                        <h3>Policies & Legal</h3>
                    </div>

                    <ul class="sitemap-links">
                        <li><a href="{{ url('/terms-and-conditions') }}">Terms & Conditions</a></li>
                        <li><a href="{{ url('/privacy-policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ url('/sitemap') }}">Sitemap</a></li>
                    </ul>
                </div>

            </div>


            <!-- Bottom Contact -->
            <div class="sitemap-bottom">

                <h3>Can't Find What You're Looking For?</h3>

                <p>
                    Our team is here to help you.
                    Get in touch with Softmech India Pvt. Ltd.
                    for more information about our services
                    and solutions.
                </p>

                <a href="{{ url('/contact') }}">
                    Contact Our Team &nbsp; →
                </a>

            </div>

        </div>
    </section>

</div>

@endsection
