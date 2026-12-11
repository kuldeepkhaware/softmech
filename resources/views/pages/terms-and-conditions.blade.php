
@extends('layouts.app')

@section('title', 'Terms & Conditions | Softmech India Pvt. Ltd.')

@section('content')

<style>
    .terms-page {
        --tp-primary: #4b4099;
        --tp-secondary: #7063bd;
        --tp-ink: #29263d;
        --tp-muted: #6f6d7b;
        color: var(--tp-ink);
        overflow: hidden;
    }

    /* Hero Banner */
    .terms-hero {
        position: relative;
        min-height: 370px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 75px 20px;
        isolation: isolate;
        background:
            linear-gradient(110deg, rgba(35, 29, 85, .94), rgba(75, 64, 153, .83)),
            linear-gradient(135deg, #30245f, #7162bb);
    }

    .terms-hero:before {
        content: "";
        position: absolute;
        inset: 16px;
        border: 1px solid rgba(255,255,255,.25);
        pointer-events: none;
        z-index: -1;
    }

    .terms-hero-content {
        max-width: 850px;
        position: relative;
        z-index: 2;
        color: #fff;
    }

    .terms-hero .terms-kicker {
        display: inline-block;
        color: #d8d1ff;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 17px;
    }

    .terms-hero h1 {
        color: #fff !important;
        font-size: clamp(38px, 5vw, 65px);
        line-height: 1.15;
        font-weight: 800;
        margin: 0 0 18px;
    }

    .terms-hero h1 span {
        color: #d8d1ff;
    }

    .terms-hero p {
        color: rgba(255,255,255,.9) !important;
        font-size: 16px;
        max-width: 680px;
        margin: 0 auto 20px;
        line-height: 1.8;
    }

    .terms-breadcrumb {
        display: flex;
        justify-content: center;
        list-style: none;
        padding: 0;
        margin: 22px 0 0;
        gap: 12px;
        flex-wrap: wrap;
    }

    .terms-breadcrumb li,
    .terms-breadcrumb a {
        color: #fff !important;
        font-size: 14px;
        text-decoration: none;
    }

    .terms-breadcrumb .active {
        color: #d8d1ff !important;
    }

    /* Main Content */
    .terms-content {
        padding: 85px 0 95px;
        background: #fff;
    }

    .terms-wrapper {
        max-width: 1000px;
        margin: auto;
    }

    .terms-intro {
        padding: 32px;
        background: #f7f6fc;
        border-left: 4px solid var(--tp-primary);
        border-radius: 10px;
        margin-bottom: 42px;
    }

    .terms-intro small {
        display: block;
        color: var(--tp-primary);
        font-weight: 800;
        letter-spacing: 2px;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .terms-intro h2 {
        color: var(--tp-ink) !important;
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 13px;
    }

    .terms-intro p {
        color: var(--tp-muted) !important;
        line-height: 1.8;
        margin: 0;
    }

    .terms-item {
        padding: 0 0 26px;
        margin-bottom: 28px;
        border-bottom: 1px solid #eceaf3;
    }

    .terms-item h4 {
        display: flex;
        align-items: center;
        gap: 13px;
        color: var(--tp-ink) !important;
        font-size: 19px;
        font-weight: 750;
        margin-bottom: 13px;
    }

    .terms-number {
        min-width: 36px;
        height: 36px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        background: #f0edfc;
        color: var(--tp-primary);
        border-radius: 9px;
        font-size: 13px;
        font-weight: 800;
    }

    .terms-item p {
        color: var(--tp-muted) !important;
        font-size: 15px;
        line-height: 1.9;
        margin: 0;
    }

    .terms-contact {
        padding: 35px;
        border-radius: 14px;
        background: linear-gradient(120deg, #f1effb, #f8f7fc);
        margin-top: 45px;
    }

    .terms-contact h3 {
        color: var(--tp-ink) !important;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .terms-contact p {
        color: var(--tp-muted) !important;
        line-height: 1.8;
    }

    .terms-contact a {
        display: inline-block;
        padding: 12px 25px;
        border-radius: 6px;
        background: var(--tp-primary);
        color: #fff !important;
        font-weight: 700;
        text-decoration: none;
        transition: .3s;
    }

    .terms-contact a:hover {
        background: #30245f;
        transform: translateY(-3px);
    }

    .terms-updated {
        color: #858292 !important;
        font-size: 13px;
        margin-top: 25px;
    }

    @media(max-width:767px) {
        .terms-hero {
            min-height: 310px;
            padding: 60px 20px;
        }

        .terms-content {
            padding: 55px 0;
        }

        .terms-intro {
            padding: 23px;
        }

        .terms-intro h2 {
            font-size: 25px;
        }

        .terms-item h4 {
            font-size: 17px;
        }

        .terms-contact {
            padding: 25px;
        }
    }
</style>

<div class="terms-page">

    <!-- Hero Banner -->
    <section class="terms-hero">
        <div class="terms-hero-content">

            <span class="terms-kicker">
                Softmech India Pvt. Ltd.
            </span>

            <h1>
                Terms <span>& Conditions</span>
            </h1>

            <p>
                Please review our terms and conditions to understand
                the guidelines, responsibilities and policies
                governing the use of our website and services.
            </p>

            <ul class="terms-breadcrumb">
                <li>
                    <a href="{{ url('/') }}">Home</a>
                </li>
                <li>/</li>
                <li class="active">Terms & Conditions</li>
            </ul>

        </div>
    </section>


    <!-- Terms Content -->
    <section class="terms-content">
        <div class="container">

            <div class="terms-wrapper">

                <!-- Introduction -->
                <div class="terms-intro">

                    <small>WEBSITE POLICY</small>

                    <h2>Terms of Use</h2>

                    <p>
                        Welcome to Softmech India Pvt. Ltd.
                        These Terms & Conditions govern your access
                        to and use of our website, digital platforms
                        and services. By accessing or using our
                        website, you agree to these terms.
                    </p>

                </div>


                <!-- 01 -->
                <div class="terms-item">
                    <h4>
                        <span class="terms-number">01</span>
                        Acceptance of Terms
                    </h4>

                    <p>
                        By accessing and using the Softmech India Pvt.
                        Ltd. website, you acknowledge that you have
                        read and understood these Terms & Conditions
                        and agree to comply with them. If you do not
                        agree, please discontinue using our website.
                    </p>
                </div>


                <!-- 02 -->
                <div class="terms-item">
                    <h4>
                        <span class="terms-number">02</span>
                        About Our Company & Services
                    </h4>

                    <p>
                        Softmech India Pvt. Ltd. provides software
                        development and technology solutions for
                        businesses and organizations. Our services
                        include Railway Management Solutions,
                        On Board Housekeeping Services (OBHS),
                        Mechanized Coach Cleaning (MCC), Station
                        Area Cleaning (SAC), business automation,
                        web applications and customized software
                        development.
                    </p>
                </div>


                <!-- 03 -->
                <div class="terms-item">
                    <h4>
                        <span class="terms-number">03</span>
                        Website Usage
                    </h4>

                    <p>
                        Users must access and use this website only
                        for lawful purposes. You agree not to misuse
                        the website, attempt unauthorized access,
                        interfere with its functionality or engage
                        in activities that may affect its security
                        and availability.
                    </p>
                </div>


                <!-- 04 -->
                <div class="terms-item">
                    <h4>
                        <span class="terms-number">04</span>
                        Intellectual Property Rights
                    </h4>

                    <p>
                        All website materials, including text,
                        graphics, logos, images, designs, software
                        and other content, are owned by or licensed
                        to Softmech India Pvt. Ltd., unless otherwise
                        stated. No material may be copied,
                        reproduced, modified or distributed without
                        prior written permission from the respective
                        rights holder.
                    </p>
                </div>


                <!-- 05 -->
                <div class="terms-item">
                    <h4>
                        <span class="terms-number">05</span>
                        Enquiries & User Information
                    </h4>

                    <p>
                        When submitting information through our
                        contact forms, enquiry forms or career
                        applications, you agree to provide accurate
                        and complete information. You are responsible
                        for ensuring that the information submitted
                        by you is lawful and up to date.
                    </p>
                </div>


                <!-- 06 -->
                <div class="terms-item">
                    <h4>
                        <span class="terms-number">06</span>
                        Third-Party Links
                    </h4>

                    <p>
                        Our website may contain links to third-party
                        websites and external resources for additional
                        information. These websites are not controlled
                        by Softmech India Pvt. Ltd. We are not
                        responsible for their content, availability
                        or privacy practices.
                    </p>
                </div>


                <!-- 07 -->
                <div class="terms-item">
                    <h4>
                        <span class="terms-number">07</span>
                        Limitation of Liability
                    </h4>

                    <p>
                        We make reasonable efforts to ensure that
                        the information available on our website
                        is accurate and accessible. However, we do
                        not guarantee that the website will always
                        operate without interruption or errors.
                        To the extent permitted by applicable law,
                        Softmech India Pvt. Ltd. shall not be liable
                        for losses arising from the use or inability
                        to use this website.
                    </p>
                </div>


                <!-- 08 -->
                <div class="terms-item">
                    <h4>
                        <span class="terms-number">08</span>
                        Privacy & Data Protection
                    </h4>

                    <p>
                        Any personal information collected through
                        our website, enquiry forms or career forms
                        will be handled in accordance with our
                        Privacy Policy and applicable data
                        protection laws.
                    </p>
                </div>


                <!-- 09 -->
                <div class="terms-item">
                    <h4>
                        <span class="terms-number">09</span>
                        Changes to Terms & Conditions
                    </h4>

                    <p>
                        Softmech India Pvt. Ltd. reserves the right
                        to update, modify or revise these Terms &
                        Conditions whenever necessary. Any changes
                        will be published on this page. Users are
                        encouraged to review this page periodically.
                    </p>
                </div>


                <!-- 10 -->
                <div class="terms-item">
                    <h4>
                        <span class="terms-number">10</span>
                        Governing Law & Jurisdiction
                    </h4>

                    <p>
                        These Terms & Conditions shall be governed
                        by and interpreted in accordance with the
                        applicable laws of India. Any disputes
                        arising in connection with these terms
                        shall be subject to the jurisdiction of
                        the competent courts.
                    </p>
                </div>


                <!-- Contact -->
                <div class="terms-contact">

                    <h3>Have Questions About Our Terms?</h3>

                    <p>
                        If you have any questions or need
                        clarification regarding these Terms &
                        Conditions, please get in touch with
                        Softmech India Pvt. Ltd.
                    </p>

                    <a href="{{ url('/contact') }}">
                        Contact Us &nbsp; →
                    </a>

                </div>

                <p class="terms-updated">
                    Last Updated: December 2026
                </p>

            </div>

        </div>
    </section>

</div>

@endsection
