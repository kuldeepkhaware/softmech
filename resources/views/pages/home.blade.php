@extends('layouts.app')

@section('content')
<!-- ==================== Header End Here ==================== -->
<style>

/* Railway Depot Badge Slider */

.new-brand-one-slider {
    width: 100%;
    min-width: 0;
    overflow: hidden;
}

.new-brand-one-slider .swiper-slide {
    width: 200px !important;
    flex-shrink: 0;
}

.railway-depot-badge {
    display: block;
    width: 200px !important;
    height: 46px !important;
    max-width: none !important;
    object-fit: fill;
    transition: all 0.3s ease;
}

.railway-depot-badge:hover {
    transform: translateY(-3px);
}

/* Tablet */
@media (max-width: 991px) {
    .new-brand-one-slider .swiper-slide {
        width: 180px !important;
    }

    .railway-depot-badge {
        width: 180px !important;
        height: 42px !important;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .new-brand-one-slider .swiper-slide {
        width: 160px !important;
    }

    .railway-depot-badge {
        width: 160px !important;
        height: 37px !important;
    }
}

</style>
        <!-- ============================ New Banner one section start ================================ -->



<!-- SOFTMECH FUTURISTIC AI HERO SLIDER -->
<section class="sm-ai-hero">

    <div class="swiper sm-ai-swiper">
        <div class="swiper-wrapper">

          
<!-- SOFTMECH FULL BACKGROUND AI HERO SLIDER -->

<!-- SLIDE 1: AI RAILWAY -->
<div class="swiper-slide sm-ai-slide"
     style="background-image: url('{{ asset('assets/images/b1.png') }}');">

    <div class="sm-ai-container">

        <div class="sm-ai-content">

            <div class="sm-ai-label">
                <span class="sm-ai-pulse"></span>
                AI-POWERED RAILWAY SOLUTIONS
            </div>

            <h1>
                Digital Innovation for
                <span>Indian Railways</span>
            </h1>

            <div class="sm-ai-line"></div>

            <p>
                AI-driven, end-to-end applications for Railway
                Contractors to manage housekeeping, cleaning,
                workforce and operations with real-time
                monitoring and insights.
            </p>

            <div class="sm-ai-features">

                <div class="sm-ai-feature">
                    <i class="ph ph-train"></i>
                    <span>OBHS</span>
                </div>

                <div class="sm-ai-feature">
                    <i class="ph ph-broom"></i>
                    <span>MCC</span>
                </div>

                <div class="sm-ai-feature">
                    <i class="ph ph-buildings"></i>
                    <span>SAC</span>
                </div>

                <div class="sm-ai-feature">
                    <i class="ph ph-users-three"></i>
                    <span>Workforce</span>
                </div>

                <div class="sm-ai-feature">
                    <i class="ph ph-chart-bar"></i>
                    <span>Reporting</span>
                </div>

            </div>

            <div class="sm-ai-buttons">

                <a href="industries-railway-focused"
                   class="sm-ai-btn sm-ai-primary">
                    Explore Railway Solutions
                    <i class="ph ph-arrow-right"></i>
                </a>

                <a href="contact"
                   class="sm-ai-btn sm-ai-secondary">
                    Request a Demo
                </a>

            </div>

        </div>

        <div class="sm-ai-status">
            <span class="sm-ai-pulse"></span>
            AI Powered Digital Operations
        </div>

    </div>
</div>


<!-- SLIDE 2: SOFTWARE DEVELOPMENT -->
<div class="swiper-slide sm-ai-slide"
     style="background-image: url('{{ asset('assets/images/b2.jpg') }}');">

    <div class="sm-ai-container">

        <div class="sm-ai-content">

            <div class="sm-ai-label">
                <span class="sm-ai-pulse"></span>
                SOFTWARE ENGINEERING
            </div>

            <h1>
                Building Smarter
                <span>Digital Solutions</span>
            </h1>

            <div class="sm-ai-line"></div>

            <p>
                Powerful web-based software, enterprise
                applications and custom digital platforms
                designed to transform business operations.
            </p>

            <div class="sm-ai-buttons">

                <a href="completed-projects"
                   class="sm-ai-btn sm-ai-primary">
                    Explore Software Solutions
                    <i class="ph ph-arrow-right"></i>
                </a>

                <a href="contact"
                   class="sm-ai-btn sm-ai-secondary">
                    Talk to Our Team
                </a>

            </div>

        </div>

    </div>
</div>


<!-- SLIDE 3: MOBILE APPLICATION -->
<div class="swiper-slide sm-ai-slide"
     style="background-image: url('{{ asset('assets/images/b3.jpg') }}');">

    <div class="sm-ai-container">

        <div class="sm-ai-content">

            <div class="sm-ai-label">
                <span class="sm-ai-pulse"></span>
                MOBILE APPLICATION DEVELOPMENT
            </div>

            <h1>
                Innovation in
                <span>Every Application</span>
            </h1>

            <div class="sm-ai-line"></div>

            <p>
                User-friendly Android and iOS applications
                connecting businesses, teams and customers
                through smart mobile technology.
            </p>

            <div class="sm-ai-buttons">

                <a href="government-projects"
                   class="sm-ai-btn sm-ai-primary">
                    Explore Mobile Apps
                    <i class="ph ph-arrow-right"></i>
                </a>

                <a href="contact"
                   class="sm-ai-btn sm-ai-secondary">
                    Request a Demo
                </a>

            </div>

        </div>

    </div>
</div>


<!-- SLIDE 4: AI & AUTOMATION -->
<div class="swiper-slide sm-ai-slide"
     style="background-image: url('{{ asset('assets/images/b4.png') }}');">

    <div class="sm-ai-container">

        <div class="sm-ai-content">

            <div class="sm-ai-label">
                <span class="sm-ai-pulse"></span>
                ARTIFICIAL INTELLIGENCE
            </div>

            <h1>
                Transforming Business
                <span>With AI Technology</span>
            </h1>

            <div class="sm-ai-line"></div>

            <p>
                Intelligent automation, smart analytics
                and AI-powered digital experiences
                across multiple business domains.
            </p>

            <div class="sm-ai-buttons">

                <a href="ongoing-deployments"
                   class="sm-ai-btn sm-ai-primary">
                    Discover AI Solutions
                    <i class="ph ph-arrow-right"></i>
                </a>

                <a href="contact"
                   class="sm-ai-btn sm-ai-secondary">
                    Get In Touch
                </a>

            </div>

        </div>

    </div>
</div>

<!-- END SOFTMECH FULL BACKGROUND SLIDER -->


        </div>

        <!-- SLIDER NAVIGATION -->
        <button class="sm-ai-arrow sm-ai-prev"
                type="button" aria-label="Previous slide">
            <i class="ph ph-caret-left"></i>
        </button>

        <button class="sm-ai-arrow sm-ai-next"
                type="button" aria-label="Next slide">
            <i class="ph ph-caret-right"></i>
        </button>

        <!-- PAGINATION -->
        <div class="sm-ai-pagination"></div>

    </div>

</section>
<!-- END FUTURISTIC AI HERO -->



<!-- ============================ New Banner one section end ================================ -->


<!-- ============================== Railway Depot Brand Section Start ============================== -->
<div class="depot-marquee">
    <div class="depot-track">

        <div class="depot-items">
            <span>📍 NDLS - New Delhi</span>
            <span>📍 NZM - Hazrat Nizamuddin</span>
            <span>📍 DEE - Delhi Sarai Rohilla</span>
            <span>📍 HWH - Howrah</span>
            <span>📍 SDAH - Sealdah</span>
            <span>📍 RJPB - Rajendra Nagar, Patna</span>
            <span>📍 DNR - Danapur</span>
            <span>📍 LTT - Mumbai</span>
            <span>📍 BDTS - Bandra Terminus</span>
            <span>📍 PUNE - Pune</span>
            <span>📍 ADI - Ahmedabad</span>
            <span>📍 JP - Jaipur</span>
            <span>📍 JU - Jodhpur</span>
            <span>📍 LKO - Lucknow</span>
            <span>📍 GKP - Gorakhpur</span>
            <span>📍 PRYJ - Prayagraj</span>
            <span>📍 BSB - Varanasi</span>
            <span>📍 ASR - Amritsar</span>
            <span>📍 NJP - New Jalpaiguri</span>
            <span>📍 GHY / KYQ - Guwahati / Kamakhya</span>
            <span>📍 BBS - Bhubaneswar</span>
            <span>📍 PURI - Puri</span>
            <span>📍 VSKP - Visakhapatnam</span>
            <span>📍 BSP - Bilaspur</span>
            <span>📍 JBP - Jabalpur</span>
            <span>📍 RKMP - Bhopal / Rani Kamlapati</span>
            <span>📍 SC - Secunderabad</span>
            <span>📍 SBC - Bengaluru</span>
            <span>📍 MYS - Mysuru</span>
            <span>📍 TBM - Tambaram, Chennai</span>
        </div>

        <!-- Duplicate for seamless scrolling -->
        <div class="depot-items" aria-hidden="true">
            <span>📍 NDLS - New Delhi</span>
            <span>📍 NZM - Hazrat Nizamuddin</span>
            <span>📍 DEE - Delhi Sarai Rohilla</span>
            <span>📍 HWH - Howrah</span>
            <span>📍 SDAH - Sealdah</span>
            <span>📍 RJPB - Rajendra Nagar, Patna</span>
            <span>📍 DNR - Danapur</span>
            <span>📍 LTT - Mumbai</span>
            <span>📍 BDTS - Bandra Terminus</span>
            <span>📍 PUNE - Pune</span>
            <span>📍 ADI - Ahmedabad</span>
            <span>📍 JP - Jaipur</span>
            <span>📍 JU - Jodhpur</span>
            <span>📍 LKO - Lucknow</span>
            <span>📍 GKP - Gorakhpur</span>
            <span>📍 PRYJ - Prayagraj</span>
            <span>📍 BSB - Varanasi</span>
            <span>📍 ASR - Amritsar</span>
            <span>📍 NJP - New Jalpaiguri</span>
            <span>📍 GHY / KYQ - Guwahati / Kamakhya</span>
            <span>📍 BBS - Bhubaneswar</span>
            <span>📍 PURI - Puri</span>
            <span>📍 VSKP - Visakhapatnam</span>
            <span>📍 BSP - Bilaspur</span>
            <span>📍 JBP - Jabalpur</span>
            <span>📍 RKMP - Bhopal / Rani Kamlapati</span>
            <span>📍 SC - Secunderabad</span>
            <span>📍 SBC - Bengaluru</span>
            <span>📍 MYS - Mysuru</span>
            <span>📍 TBM - Tambaram, Chennai</span>
        </div>

    </div>
</div>

<!-- ============================== Railway Depot Brand Section End ============================== -->

<!-- ============================== Brand section end ============================== -->

        <!-- =========================== New why choose us one section start ================================= -->
<section class="new-why-choose-one py-120 position-relative z-1 overflow-hidden">
    <img src="{{ asset('assets/images/shape/new-why-choose-one-bg-shape.png') }}" alt="Shape Image"
        class="position-absolute end-0 bottom-0 z-n1">

    <div class="container">
        <div class="tw-mb-15">
            <div class="row gy-4">
                <div class="col-xl-4">
                    <div class="">
                        <div class="d-flex align-items-center tw-gap-2">
                            <span class="d-flex tw-text-2xl text-brand-secondary">
                                <i class="ph-bold ph-sparkle"></i>
                            </span>
                            <span class="tw-text-lg text-brand-secondary">
                                Why Choose Softmech india
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="">
                        <h2 class="display-5 text-white fw-semibold text-reveal tw-leading-75">We create intelligent
                            systems that deliver results & Focused on quality, speed, and long-term value</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gy-4">
            <div class="col-lg-4" data-speed="1.1">
                <div
                    class="border border-white-20 hover-border-effect tw-duration-300 tw-p-3 tw-rounded-xl position-relative overflow-hidden z-1 h-100 d-flex flex-column justify-content-between">
                    <div class="position-absolute top-0 start-0 w-100 h-100 z-n1">
                        <img src="{{ asset('assets/images/shape/new-why-choose-one-bg1.png') }}" alt="Shape"
                            class="w-100 h-100 object-fit-cover">
                    </div>

                    <div class="tw-px-5 tw-pt-5">
                        <div class="d-flex align-items-center tw-gap-205">
                            <h2 class="display-2 fw-bold text-white tw-leading-none">
                                <span class="counter">25</span><span class="text-brand-secondary">+</span>
                            </h2>
                            <span class="text-white max-w-100-px">Years of experiencs</span>
                        </div>
                        <span class="d-block tw-my-6 tw-h-px w-100 bg-white-20"></span>
                        <div class="tw-pb-15">
                            <h2 class="h3 text-white tw-mb-4">AI Integrations</h2>
                            <p class="text-white">Clients-focused data are centric energistically communicate into
                                installed done.</p>
                        </div>
                    </div>
                    <div class="">
                        <div
                            class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-lg">
                            <img src="{{ asset('assets/images/thumbs/new-why-choose-one-img1.png') }}" alt="Image" data-animate="true"
                                class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            <img src="{{ asset('assets/images/thumbs/new-why-choose-one-img1.png') }}" alt="Image"
                                class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="row gy-4">
                    <div class="col-lg-12 col-md-6">
                        <div
                            class="border border-white-20 hover-border-effect tw-duration-300 h-100 tw-p-8 tw-rounded-xl position-relative overflow-hidden z-1 bg-brand-light">
                            <div class="position-absolute top-0 start-0 w-100 h-100 z-n1">
                                <img src="{{ asset('assets/images/shape/new-why-choose-one-bg2.png') }}" alt="Shape"
                                    class="w-100 h-100 object-fit-cover">
                            </div>
                            <p class="text-white fw-medium">Clients-focused data are centric energistically communicate
                                into installed done.</p>
                            <div class="tw-mt-15">
                                <div class="d-flex align-items-end tw-gap-4 justify-content-between">
                                    <h2 class="h3 text-white max-w-200-px">AI System Design</h2>
                                    <div class="text-end">
                                        <div
                                            class="bg-brand-secondary tw-py-205 tw-px-3 rounded-pill d-inline-flex tw-gap-1">
                                            <span class="tw-text-sm text-heading d-flex">
                                                <i class="ph-fill ph-star"></i>
                                            </span>
                                            <span class="tw-text-sm text-heading d-flex">
                                                <i class="ph-fill ph-star"></i>
                                            </span>
                                            <span class="tw-text-sm text-heading d-flex">
                                                <i class="ph-fill ph-star"></i>
                                            </span>
                                            <span class="tw-text-sm text-heading d-flex">
                                                <i class="ph-fill ph-star"></i>
                                            </span>
                                            <span class="tw-text-sm text-heading d-flex">
                                                <i class="ph-fill ph-star-half"></i>
                                            </span>
                                        </div>
                                        <h2 class="text-white tw-mt-2">4.9/5</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-6">
                        <div
                            class="border border-white-20 hover-border-effect tw-duration-300 h-100 tw-p-3 tw-rounded-xl position-relative overflow-hidden z-1 item-overlay-gradient group group-item">
                            <div class="position-absolute top-0 start-0 w-100 h-100 z-n1">
                                <img src="{{ asset('assets/images/thumbs/new-why-choose-one-bg-img1.png') }}" alt="Image"
                                    class="w-100 h-100 object-fit-cover group-hover-item-scale-12 tw-duration-500">
                            </div>

                            <div class="tw-p-5 position-relative z-1">
                                <div class="tw-pt-17 tw-mt-2">
                                    <h2 class="h3 text-white tw-mb-4">Machine Learning</h2>
                                    <p class="text-white fw-medium">Clients-focused data are centric energistically
                                        communicate
                                        into installed done.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4" data-speed="1.1">
                <div
                    class="border border-white-20 hover-border-effect tw-duration-300 tw-p-3 tw-rounded-xl position-relative overflow-hidden z-1 item-overlay-gradient group group-item h-100 item-overlay-gradient-radial">
                    <div class="position-absolute top-0 start-0 w-100 h-100 z-n1">
                        <img src="{{ asset('assets/images/thumbs/new-why-choose-one-bg-img2.png') }}" alt="Image"
                            class="w-100 h-100 object-fit-cover group-hover-item-scale-12 tw-duration-500">
                    </div>

                    <div
                        class="d-flex flex-column align-items-start justify-content-between tw-p-5 z-1 position-relative h-100">
                        <h2 class="h3 text-white tw-mb-4">Enhanced OBHS Application</h2>
                        <p class="text-white fw-medium max-w-280-px text-end ms-auto">Clients-focused data are centric
                            energistically
                            communicate
                            into installed done.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="tw-mt-10 d-flex justify-content-center">
            <div class="custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                <a href="contact"
                    class="link-group style-two d-inline-flex align-items-center gap-2 gap-0 group group-item bg-main-600 text-white tw-p-2 rounded-pill group-hover-bg-white overflow-hidden">
                    <span
                        class="button-icon-two bg-white text-brand tw-w-9 tw-h-9 rounded-circle d-flex justify-content-center align-items-center tw-duration-500">
                        <i class="ph-bold ph-arrow-right"></i>
                    </span>
                    <span class="fw-bold h6 tw-duration-500 text-white">
                        Browse Our Services
                    </span>
                    <span
                        class="button-icon-one bg-white text-brand tw-w-9 tw-h-9 rounded-circle d-flex justify-content-center align-items-center tw-duration-500">
                        <i class="ph-bold ph-arrow-right"></i>
                    </span>
                </a>
            </div>
        </div>

    </div>
</section>
<!-- =========================== New why choose us one section end ================================= -->

        <!-- =============================== New FAQ section start =================================== -->
<section class="new-faq-one py-120 position-relative z-1 overflow-hidden">
    <div class="position-absolute z-n1 z-n1 top-0 start-0">
        <img src="{{ asset('assets/images/shape/corner-left-shape.png') }}" alt="corner shape">
    </div>
    <div class="position-absolute z-n1 z-n1 bottom-0 end-0">
        <img src="{{ asset('assets/images/shape/corner-right-shape.png') }}" alt="corner shape">
    </div>
    <div class="position-absolute z-n1 bottom-0 pb-120 start-0 max-w-17-percent">
        <img src="{{ asset('assets/images/shape/new-faq-one-element1.png') }}" alt="Element" data-speed="1.3">
    </div>
    <div class="position-absolute z-n1 top-0 pt-120 end-0 max-w-17-percent">
        <img src="{{ asset('assets/images/shape/new-faq-one-element2.png') }}" alt="Element" data-speed=".7">
    </div>


    <div class="container">
        <div class="tw-mb-17">
            <div class="row gy-4">
                <div class="col-xl-4">
                    <div class="">
                        <div class="d-flex align-items-center tw-gap-2">
                            <span class="d-flex tw-text-2xl text-brand-secondary">
                                <i class="ph-bold ph-sparkle"></i>
                            </span>
                            <span class="tw-text-lg text-brand-secondary">
                                Innovative IT Solutions
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="position-relative">
                        <h2
                            class="display-1 fw-bold text-stroke position-absolute top-0 translate-middle-y start-0 tw-leading-1 tw-mt--18-px animated-title">
                            Services</h2>
                        <p class="text-white tw-text-lg text-reveal tw-leading-150 fw-normal">We offer a comprehensive
                            range of IT and AI-powered services designed to help businesses innovate, scale, and succeed
                            in a competitive digital landscape. From custom development to intelligent automation, our
                            solutions are tailored to meet your unique needs and deliver measurable results.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="">
            <div class="accordion common-accordion before-arrow-none active-icon-brand-secondary" id="accordionExample">
                <div class="accordion-item rounded-0 bg-transparent tw-p-42-px border-bottom border-white-20 hover-border-effect mb-0 custom-fade-animation magnetic-item"
                    data-delay=".8" data-fade-from="bottom" data-ease="bounce">
                    <h2 class="accordion-header h4">
                        <button
                            class="accordion-button bg-transparent rounded-0 p-0 d-flex align-items-center justify-content-between tw-gap-4 border-0 group group-item"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                            aria-controls="collapseOne">
                            <span class="d-flex align-items-center tw-gap-74-px">
                                <span class="h3 text-new-neutral-70 d-md-inline-block d-none flex-shrink-0">01</span>
                                <span class="h2 text-white text-reveal-wave line-clamp-1">Railway OBHS & Enhance Applications</span>
                            </span>
                            <span
                                class="accordion-arrow tw-w-13 tw-h-13 d-flex align-items-center justify-content-center rounded-circle border border-white-20 tw-text-2xl text-white group-hover-border-white tw-duration-500 bg-brand-one flex-shrink-0">
                                <i class="ph ph-arrow-up-right"></i>
                            </span>
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                        <div class="accordion-body tw-pt-10 pb-0 ps-0 pe-0">
                            <div class="d-flex tw-gap-42-px flex-lg-nowrap flex-wrap">
                                <div class="flex-shrink-0 d-flex">
                                    <div
                                        class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-lg">
                                        <img src="{{ asset('assets/images/thumbs/new-faq-one-img.png') }}" alt="Image"
                                            data-animate="true"
                                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                        <img src="{{ asset('assets/images/thumbs/new-faq-one-img.png') }}" alt="Image"
                                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                    </div>
                                </div>
                                <div class="align-self-center">
                                    <p class="text-white">We develop advanced Railway OBHS and Enhance Applications to digitize and streamline On-Board Housekeeping Services. Our OBHS application enables EHKs (Executive Housekeepers) to manage housekeeping staff attendance through AI-powered Face Detection and GPS-based location tracking, replacing traditional biometric attendance systems. It also helps monitor staff activities, coach cleaning operations, service performance, and daily reports in real time.</p>
                                    <div class="tw-mt-8 d-flex align-items-center tw-gap-2 flex-wrap">
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Robotics</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Automation</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Innovation</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Analytics</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 02 -->
                <div class="accordion-item rounded-0 bg-transparent tw-p-42-px border-bottom border-white-20 hover-border-effect mb-0 custom-fade-animation magnetic-item"
                    data-delay=".8" data-fade-from="bottom" data-ease="bounce">
                    <h2 class="accordion-header h4">
                        <button
                            class="accordion-button bg-transparent rounded-0 p-0 d-flex align-items-center justify-content-between tw-gap-4 border-0 group group-item"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                            aria-controls="collapseTwo">
                            <span class="d-flex align-items-center tw-gap-74-px">
                                <span class="h3 text-new-neutral-70 d-md-inline-block d-none flex-shrink-0">02</span>
                                <span class="h2 text-white text-reveal-wave line-clamp-1">Web Application
                                    Development</span>
                            </span>
                            <span
                                class="accordion-arrow tw-w-13 tw-h-13 d-flex align-items-center justify-content-center rounded-circle border border-white-20 tw-text-2xl text-white group-hover-border-white tw-duration-500 bg-brand-one flex-shrink-0">
                                <i class="ph ph-arrow-up-right"></i>
                            </span>
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body tw-pt-10 pb-0 ps-0 pe-0">
                            <div class="d-flex tw-gap-42-px flex-lg-nowrap flex-wrap">
                                <div class="flex-shrink-0 d-flex">
                                    <div
                                        class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-lg">
                                        <img src="{{ asset('assets/images/thumbs/new-faq-one-img2.png') }}" alt="Image"
                                            data-animate="true"
                                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                        <img src="{{ asset('assets/images/thumbs/new-faq-one-img.png') }}" alt="Image"
                                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                    </div>
                                </div>
                                <div class="align-self-center">
                                    <p class="text-white">We develop scalable and high-performance web applications
                                        tailored to business needs using modern frameworks and clean architecture.</p>
                                    <div class="tw-mt-8 d-flex align-items-center tw-gap-2 flex-wrap">
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">React</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Next.js</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">API</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Performance</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 03 -->
                <div class="accordion-item rounded-0 bg-transparent tw-p-42-px border-bottom border-white-20 hover-border-effect mb-0 custom-fade-animation magnetic-item"
                    data-delay=".8" data-fade-from="bottom" data-ease="bounce">
                    <h2 class="accordion-header h4">
                        <button
                            class="accordion-button bg-transparent rounded-0 p-0 d-flex align-items-center justify-content-between tw-gap-4 border-0 group group-item"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree"
                            aria-expanded="false" aria-controls="collapseThree">
                            <span class="d-flex align-items-center tw-gap-74-px">
                                <span class="h3 text-new-neutral-70 d-md-inline-block d-none flex-shrink-0">03</span>
                                <span class="h2 text-white text-reveal-wave line-clamp-1">Mobile App Solutions</span>
                            </span>
                            <span
                                class="accordion-arrow tw-w-13 tw-h-13 d-flex align-items-center justify-content-center rounded-circle border border-white-20 tw-text-2xl text-white group-hover-border-white tw-duration-500 bg-brand-one flex-shrink-0">
                                <i class="ph ph-arrow-up-right"></i>
                            </span>
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body tw-pt-10 pb-0 ps-0 pe-0">
                            <div class="d-flex tw-gap-42-px flex-lg-nowrap flex-wrap">
                                <div class="flex-shrink-0 d-flex">
                                    <div
                                        class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-lg">
                                        <img src="{{ asset('assets/images/thumbs/new-faq-one-img.png') }}" alt="Image"
                                            data-animate="true"
                                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                        <img src="{{ asset('assets/images/thumbs/new-faq-one-img.png') }}" alt="Image"
                                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                    </div>
                                </div>
                                <div class="align-self-center">
                                    <p class="text-white">Our mobile app solutions deliver seamless user experiences
                                        with fast performance and modern UI for both Android and iOS platforms.</p>
                                    <div class="tw-mt-8 d-flex align-items-center tw-gap-2 flex-wrap">
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Flutter</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">React
                                            Native</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">iOS</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Android</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 04 -->
                <div class="accordion-item rounded-0 bg-transparent tw-p-42-px border-bottom border-white-20 hover-border-effect mb-0 custom-fade-animation magnetic-item"
                    data-delay=".8" data-fade-from="bottom" data-ease="bounce">
                    <h2 class="accordion-header h4">
                        <button
                            class="accordion-button bg-transparent rounded-0 p-0 d-flex align-items-center justify-content-between tw-gap-4 border-0 group group-item"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                            aria-controls="collapseFour">
                            <span class="d-flex align-items-center tw-gap-74-px">
                                <span class="h3 text-new-neutral-70 d-md-inline-block d-none flex-shrink-0">04</span>
                                <span class="h2 text-white text-reveal-wave line-clamp-1">UI/UX Design Strategy</span>
                            </span>
                            <span
                                class="accordion-arrow tw-w-13 tw-h-13 d-flex align-items-center justify-content-center rounded-circle border border-white-20 tw-text-2xl text-white group-hover-border-white tw-duration-500 bg-brand-one flex-shrink-0">
                                <i class="ph ph-arrow-up-right"></i>
                            </span>
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body tw-pt-10 pb-0 ps-0 pe-0">
                            <div class="d-flex tw-gap-42-px flex-lg-nowrap flex-wrap">
                                <div class="flex-shrink-0 d-flex">
                                    <div
                                        class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-lg">
                                        <img src="{{ asset('assets/images/thumbs/new-faq-one-img.png') }}" alt="Image"
                                            data-animate="true"
                                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                        <img src="{{ asset('assets/images/thumbs/new-faq-one-img.png') }}" alt="Image"
                                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                    </div>
                                </div>
                                <div class="align-self-center">
                                    <p class="text-white">We design user-centered interfaces that are visually engaging
                                        and optimized for usability to improve customer satisfaction.</p>
                                    <div class="tw-mt-8 d-flex align-items-center tw-gap-2 flex-wrap">
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Figma</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Wireframe</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Prototype</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">UX
                                            Research</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Item 05 -->
                <div class="accordion-item rounded-0 bg-transparent tw-p-42-px border-bottom border-white-20 hover-border-effect mb-0 custom-fade-animation magnetic-item"
                    data-delay=".8" data-fade-from="bottom" data-ease="bounce">
                    <h2 class="accordion-header h4">
                        <button
                            class="accordion-button bg-transparent rounded-0 p-0 d-flex align-items-center justify-content-between tw-gap-4 border-0 group group-item"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false"
                            aria-controls="collapseFive">
                            <span class="d-flex align-items-center tw-gap-74-px">
                                <span class="h3 text-new-neutral-70 d-md-inline-block d-none flex-shrink-0">05</span>
                                <span class="h2 text-white text-reveal-wave line-clamp-1">Digital Marketing & SEO</span>
                            </span>
                            <span
                                class="accordion-arrow tw-w-13 tw-h-13 d-flex align-items-center justify-content-center rounded-circle border border-white-20 tw-text-2xl text-white group-hover-border-white tw-duration-500 bg-brand-one flex-shrink-0">
                                <i class="ph ph-arrow-up-right"></i>
                            </span>
                        </button>
                    </h2>
                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body tw-pt-10 pb-0 ps-0 pe-0">
                            <div class="d-flex tw-gap-42-px flex-lg-nowrap flex-wrap">
                                <div class="flex-shrink-0 d-flex">
                                    <div
                                        class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-lg">
                                        <img src="{{ asset('assets/images/thumbs/new-faq-one-img.png') }}" alt="Image"
                                            data-animate="true"
                                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                        <img src="{{ asset('assets/images/thumbs/new-faq-one-img.png') }}" alt="Image"
                                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                    </div>
                                </div>
                                <div class="align-self-center">
                                    <p class="text-white">We boost your online presence with data-driven marketing
                                        strategies, SEO optimization, and targeted campaigns.</p>
                                    <div class="tw-mt-8 d-flex align-items-center tw-gap-2 flex-wrap">
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">SEO</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Marketing</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Ads</a>
                                        <a href="javascript:void(0)"
                                            class="border border-white-20 tw-py-1 tw-px-4 bg-brand-one hover-bg-white hover-text-heading tw-text-sm fw-medium text-white rounded-pill">Growth</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="custom-fade-animation d-flex justify-content-center tw-mt-15" data-delay=".7"
            data-fade-from="bottom" data-ease="bounce">
            <a href="company-profile"
                class="link-group style-two d-inline-flex align-items-center gap-2 gap-0 group group-item bg-main-600 text-white tw-p-2 rounded-pill group-hover-bg-white overflow-hidden">
                <span
                    class="button-icon-two bg-white text-brand tw-w-9 tw-h-9 rounded-circle d-flex justify-content-center align-items-center tw-duration-500">
                    <i class="ph-bold ph-arrow-right"></i>
                </span>
                <span class="fw-bold h6 tw-duration-500 text-white">
                    See All Services
                </span>
                <span
                    class="button-icon-one bg-white text-brand tw-w-9 tw-h-9 rounded-circle d-flex justify-content-center align-items-center tw-duration-500">
                    <i class="ph-bold ph-arrow-right"></i>
                </span>
            </a>
        </div>
    </div>
</section>
<!-- =============================== New FAQ section end =================================== -->

        <!-- ============================ New About section start ================================== -->
<section class="new-about-one py-120 position-relative z-1">
    <img src="{{ asset('assets/images/bg/new-about-one-bg.png') }}" alt="Shape Image"
        class="position-absolute start-0 top-0 w-100 h-100 object-fit-cover z-n1">

    <div class="position-relative">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <div class="new-about-one-content-left">
                        <div
                            class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-lg">
                            <img src="{{ asset('assets/images/thumbs/new-about-one-img.png') }}" alt="Image" data-animate="true"
                                class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            <img src="{{ asset('assets/images/thumbs/new-about-one-img.png') }}" alt="Image"
                                class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                        </div>
                        <div
                            class="bg-brand-light border border-black tw-rounded-xl tw-p-6 text-center max-w-230-px position-absolute tw-start-0 bottom-0 tw-mb-12 z-1 custom-fade-animation magnetic-item" data-delay=".6"
                                data-fade-from="bottom" data-ease="bounce">
                            <span class="d-block fw-bold font-heading text-white">Rate For Us</span>
                            <div class="d-inline-flex align-items-center pointer-events-auto tw-my-6">
                                <div
                                    class="pointer-events-auto tw-w-17 tw-h-17 rounded-circle overflow-hidden border border-brand tw-duration-300 hover-scale-14 tw-hover-z-4 position-relative z-0">
                                    <img src="{{ asset('assets/images/thumbs/client-img1.png') }}" alt="Client Image"
                                        class="w-100 h-100 object-fit-cover">
                                </div>
                                <div
                                    class="pointer-events-auto tw-w-17 tw-h-17 rounded-circle overflow-hidden border border-brand tw-duration-300 hover-scale-14 tw-hover-z-4 position-relative tw--ms-28-px z-1">
                                    <img src="{{ asset('assets/images/thumbs/client-img2.png') }}" alt="Client Image"
                                        class="w-100 h-100 object-fit-cover">
                                </div>
                                <div
                                    class="pointer-events-auto tw-w-17 tw-h-17 rounded-circle overflow-hidden border border-brand tw-duration-300 hover-scale-14 tw-hover-z-4 position-relative tw--ms-28-px z-1">
                                    <img src="{{ asset('assets/images/thumbs/client-img3.png') }}" alt="Client Image"
                                        class="w-100 h-100 object-fit-cover">
                                </div>
                            </div>
                            <div class="">
                                <div class="d-inline-flex tw-gap-1">
                                    <span class="tw-text-xl text-white d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-xl text-white d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-xl text-white d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-xl text-white d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-xl text-white d-flex">
                                        <i class="ph-fill ph-star-half"></i>
                                    </span>
                                </div>
                            </div>
                            <p class="fw-medium text-white tw-mt-4">Loved by over 325.9k happy clients's</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="tw-p-60-px tw-rounded-2xl bg-gradient-black-left-right position-relative z-1">
                        <div class="d-flex align-items-center tw-gap-2">
                            <span class="d-flex tw-text-2xl text-brand-secondary">
                                <i class="ph-bold ph-sparkle"></i>
                            </span>
                            <span class="tw-text-lg text-brand-secondary">
                                About Our Company
                            </span>
                        </div>
                        <div class="tw-mt-4">
                            <h2 class="display-5 text-white fw-bold text-reveal tw-leading-75">Simplifying Processes
                              Driving Digital Transformation Through Innovative Software Solutions</h2>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 d-lg-block d-none">
                    <div class="h-100 w-100"></div>
                </div>
                <div class="col-lg-7">
                    <div class="border-top border-white-20 d-flex flex-sm-row flex-column position-relative z-1">
                        <div class="tw-pt-15 w-280-px flex-shrink-0 tw-pe-11 tw-ps-6">
                            <div class="d-flex items-content-wrap tw-gap-5 justify-content-center">
                                <div class="">
                                    <h2 class="tw-text-160-px fw-bold text-white-bg-img counter">13</h2>
                                </div>
                                <div class="d-flex tw-gap-4 flex-column">
                                    <span class="tw-text-lg text-white writing-mode-rl tw-max-h-97-px">Of Years In
                                        Experiences</span>
                                    <span class="tw-text-9 d-flex text-brand-secondary justify-content-center">
                                        <i class="ph-bold ph-plus"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center tw-my-8">
                                <span class="tw-w-px tw-h-96-px bg-brand-secondary"></span>
                            </div>
                            <div class="custom-fade-animation d-flex justify-content-center" data-delay=".7"
                                data-fade-from="bottom" data-ease="bounce">
                                <a href="contact"
                                    class="link-group style-two d-inline-flex align-items-center gap-2 gap-0 group group-item bg-main-600 text-white tw-p-2 rounded-pill group-hover-bg-white overflow-hidden">
                                    <span
                                        class="button-icon-two bg-white text-brand tw-w-9 tw-h-9 rounded-circle d-flex justify-content-center align-items-center tw-duration-500">
                                        <i class="ph-bold ph-arrow-right"></i>
                                    </span>
                                    <span class="fw-bold h6 tw-duration-500 text-white">
                                         Know About Us
                                    </span>
                                    <span
                                        class="button-icon-one bg-white text-brand tw-w-9 tw-h-9 rounded-circle d-flex justify-content-center align-items-center tw-duration-500">
                                        <i class="ph-bold ph-arrow-right"></i>
                                    </span>
                                </a>
                            </div>
                        </div>

                        <div class="tw-pt-15 tw-ps-11 border-start border-white-20">
                            <p class="text-white tw-text-lg">Softmech India is a technology-driven software
                                 company delivering innovative IT solutions for Indian Railways and 
                                 enterprise businesses. We specialize in developing web applications, 
                                 mobile applications, and customized software solutions that simplify 
                                 operations, improve efficiency, and support digital transformation.</p>
                            <div class="tw-mt-12 custom-fade-animation magnetic-item" data-delay=".9"
                                data-fade-from="bottom" data-ease="bounce">
                                <a href="blog"
                                    class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-xl">
                                    <img src="{{ asset('assets/images/thumbs/new-about-one-small-img.png') }}" alt="Image"
                                        data-animate="true"
                                        class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                    <img src="{{ asset('assets/images/thumbs/new-about-one-small-img.png') }}" alt="Image"
                                        class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New counter one start -->
<div class="new-counter-one pt-120">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-3 col-sm-6 custom-fade-animation" data-delay=".6" data-fade-from="bottom" data-ease="bounce">
                <div class="position-relative text-center">
                    <h2 class="h1 text-stroke tw-text-100-px fw-bold hover-text-brand counter tw-leading-1">85.9K+</h2>
                    <span
                        class="text-uppercase fw-bold tw-text-xl stroke-black stroke-black-1-px text-white font-heading position-absolute top-50 start-50 translate-middle min-w-max pointer-event-none">Projects
                        Completed</span>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 custom-fade-animation" data-delay=".7" data-fade-from="bottom" data-ease="bounce">
                <div class="position-relative text-center">
                    <h2 class="h1 text-stroke tw-text-100-px fw-bold hover-text-brand counter tw-leading-1">10.1K+</h2>
                    <span
                        class="text-uppercase fw-bold tw-text-xl stroke-black stroke-black-1-px text-white font-heading position-absolute top-50 start-50 translate-middle min-w-max pointer-event-none">AI
                        Solutions Delivered</span>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 custom-fade-animation" data-delay=".8" data-fade-from="bottom" data-ease="bounce">
                <div class="position-relative text-center">
                    <h2 class="h1 text-stroke tw-text-100-px fw-bold hover-text-brand counter tw-leading-1">56.7K+</h2>
                    <span
                        class="text-uppercase fw-bold tw-text-xl stroke-black stroke-black-1-px text-white font-heading position-absolute top-50 start-50 translate-middle min-w-max pointer-event-none">Client
                        Satisfaction</span>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 custom-fade-animation" data-delay=".9" data-fade-from="bottom" data-ease="bounce">
                <div class="position-relative text-center">
                    <h2 class="h1 text-stroke tw-text-100-px fw-bold hover-text-brand counter tw-leading-1">12.4+</h2>
                    <span
                        class="text-uppercase fw-bold tw-text-xl stroke-black stroke-black-1-px text-white font-heading position-absolute top-50 start-50 translate-middle min-w-max pointer-event-none">Years
                        of Experience</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- New counter one end -->

</section>
<!-- ============================ New About section end ================================== -->

        
<!-- ================================= Softmech How We Work Start ===================================== -->
<section class="new-how-it-work-one py-120 position-relative z-1 overflow-hidden">

    <img src="{{ asset('assets/images/bg/new-how-it-work-one-bg.png') }}"
        alt="Softmech Background"
        class="position-absolute start-0 top-0 w-100 h-100 object-fit-cover z-n1">

    <div class="position-absolute z-n1 top-0 start-0">
        <img src="{{ asset('assets/images/shape/corner-left-shape.png') }}" alt="Corner Shape">
    </div>

    <div class="position-absolute z-n1 bottom-0 end-0">
        <img src="{{ asset('assets/images/shape/corner-right-shape.png') }}" alt="Corner Shape">
    </div>

    <div class="position-absolute z-n1 top-0 pt-120 end-0 max-w-17-percent">
        <img src="{{ asset('assets/images/shape/round-trinagle-shape-two.png') }}"
            alt="Decorative Element" data-speed=".7">
    </div>

    <div class="position-absolute z-n1 bottom-0 start-0 max-w-38-percent robot-hand-wrappe magnetic-item">
        <img src="{{ asset('assets/images/shape/new-about-one-shape.png') }}"
            alt="Softmech Technology" class="robot-hand-img">
    </div>

    <div class="container">
        <div class="row gy-5">

            <!-- Left Content -->
            <div class="col-lg-6">
                <div>

                    <div class="d-flex align-items-center tw-gap-2">
                        <span class="d-flex tw-text-2xl text-brand-secondary">
                            <i class="ph-bold ph-sparkle"></i>
                        </span>
                        <span class="tw-text-lg text-brand-secondary">
                            How We Work
                        </span>
                    </div>

                    <div class="tw-mt-4">
                        <h2 class="display-5 text-white fw-bold text-reveal tw-leading-75">
                            Turning Business Challenges Into Smart Digital Solutions
                        </h2>
                    </div>

                    <div class="pt-120">

                        <p class="text-white max-w-530-px">
                            At Softmech India Pvt. Ltd., we follow a structured
                            approach to understand business requirements, develop
                            innovative software solutions and deliver reliable
                            technology for Indian Railways and enterprises.
                        </p>

                        <div class="custom-fade-animation tw-mt-10"
                            data-delay=".7" data-fade-from="bottom" data-ease="bounce">

                            <a href="{{ url('/contact') }}"
                                class="link-group style-two d-inline-flex align-items-center gap-2 gap-0 group group-item bg-main-600 text-white tw-p-2 rounded-pill group-hover-bg-white overflow-hidden">

                                <span class="button-icon-two bg-white text-brand tw-w-9 tw-h-9 rounded-circle d-flex justify-content-center align-items-center tw-duration-500">
                                    <i class="ph-bold ph-arrow-right"></i>
                                </span>

                                <span class="fw-bold h6 tw-duration-500 text-white">
                                    Discuss Your Project
                                </span>

                                <span class="button-icon-one bg-white text-brand tw-w-9 tw-h-9 rounded-circle d-flex justify-content-center align-items-center tw-duration-500">
                                    <i class="ph-bold ph-arrow-right"></i>
                                </span>

                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Right Content / Work Process -->
            <div class="col-lg-6">
                <div class="d-flex flex-column tw-gap-6">

                    <!-- Step 01 -->
                    <div class="magnetic-item hover-slide-animation card-stack-reveal-item border border-white-20 tw-rounded-2xl overflow-hidden d-flex flex-sm-row flex-column position-relative bg-brand-two z-1 hover-border-effect">

                        <img src="{{ asset('assets/images/bg/new-how-it-work-item-bg.png') }}"
                            alt="Item Background"
                            class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover z-n1">

                        <div class="bg-brand-one tw-p-6 flex-shrink-0 d-flex flex-sm-column flex-row align-items-center tw-gap-6 justify-content-between">

                            <span class="text-brand d-flex tw-text-2xl">
                                <i class="ph ph-magnifying-glass"></i>
                            </span>

                            <div>
                                <h2 class="text-white">01</h2>
                                <span class="tw-mt-05 text-new-neutral-50 font-heading tw-text-lg fw-medium">
                                    STEP
                                </span>
                            </div>
                        </div>

                        <div class="tw-p-8 position-relative">

                            <span class="bg-brand tw-w-16 tw-h-16 text-white tw-text-3xl d-flex align-items-center justify-content-center rounded-bottom-circle position-absolute top-0 tw-end-0 tw-me-8">
                                <i class="ph ph-chart-pie-slice"></i>
                            </span>

                            <h2 class="text-white h3 tw-me-15">
                                Requirement Analysis & Planning
                            </h2>

                            <div class="tw-mt-15 tw-pt-5">

                                <p class="text-new-neutral-50">
                                    We understand your business requirements,
                                    operational challenges and project goals
                                    to identify the right technology and
                                    create a clear implementation roadmap.
                                </p>

                                <a href="{{ url('/contact') }}"
                                    class="text-brand-secondary fw-semibold d-inline-flex align-items-center tw-gap-3 hover-text-white tw-mt-10 hover-underline">

                                    <span class="text-decoration-underline">
                                        Discuss Requirements
                                    </span>

                                    <span class="btn-down-arrow">
                                        <i class="ph ph-arrow-up-right"></i>
                                    </span>

                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Step 02 -->
                    <div class="magnetic-item hover-slide-animation card-stack-reveal-item border border-white-20 tw-rounded-2xl overflow-hidden d-flex flex-sm-row flex-column position-relative bg-brand-two z-1 hover-border-effect">

                        <img src="{{ asset('assets/images/bg/new-how-it-work-item-bg.png') }}"
                            alt="Item Background"
                            class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover z-n1">

                        <div class="bg-brand-one tw-p-6 flex-shrink-0 d-flex flex-sm-column flex-row align-items-center tw-gap-6 justify-content-between">

                            <span class="text-brand d-flex tw-text-2xl">
                                <i class="ph ph-code"></i>
                            </span>

                            <div>
                                <h2 class="text-white">02</h2>
                                <span class="tw-mt-05 text-new-neutral-50 font-heading tw-text-lg fw-medium">
                                    STEP
                                </span>
                            </div>
                        </div>

                        <div class="tw-p-8 position-relative">

                            <span class="bg-brand tw-w-16 tw-h-16 text-white tw-text-3xl d-flex align-items-center justify-content-center rounded-bottom-circle position-absolute top-0 tw-end-0 tw-me-8">
                                <i class="ph ph-laptop"></i>
                            </span>

                            <h2 class="text-white h3 tw-me-15">
                                Solution Development & Implementation
                            </h2>

                            <div class="tw-mt-15 tw-pt-5">

                                <p class="text-new-neutral-50">
                                    Our technical team designs, develops and
                                    implements customized software solutions,
                                    including Railway Management Systems,
                                    enterprise applications and digital platforms.
                                </p>

                                <a href="{{ url('/solutions') }}"
                                    class="text-brand-secondary fw-semibold d-inline-flex align-items-center tw-gap-3 hover-text-white tw-mt-10 hover-underline">

                                    <span class="text-decoration-underline">
                                        Explore Our Solutions
                                    </span>

                                    <span class="btn-down-arrow">
                                        <i class="ph ph-arrow-up-right"></i>
                                    </span>

                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Step 03 -->
                    <div class="magnetic-item hover-slide-animation card-stack-reveal-item border border-white-20 tw-rounded-2xl overflow-hidden d-flex flex-sm-row flex-column position-relative bg-brand-two z-1 hover-border-effect">

                        <img src="{{ asset('assets/images/bg/new-how-it-work-item-bg.png') }}"
                            alt="Item Background"
                            class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover z-n1">

                        <div class="bg-brand-one tw-p-6 flex-shrink-0 d-flex flex-sm-column flex-row align-items-center tw-gap-6 justify-content-between">

                            <span class="text-brand d-flex tw-text-2xl">
                                <i class="ph ph-headset"></i>
                            </span>

                            <div>
                                <h2 class="text-white">03</h2>
                                <span class="tw-mt-05 text-new-neutral-50 font-heading tw-text-lg fw-medium">
                                    STEP
                                </span>
                            </div>
                        </div>

                        <div class="tw-p-8 position-relative">

                            <span class="bg-brand tw-w-16 tw-h-16 text-white tw-text-3xl d-flex align-items-center justify-content-center rounded-bottom-circle position-absolute top-0 tw-end-0 tw-me-8">
                                <i class="ph ph-shield-check"></i>
                            </span>

                            <h2 class="text-white h3 tw-me-15">
                                Deployment, Training & Support
                            </h2>

                            <div class="tw-mt-15 tw-pt-5">

                                <p class="text-new-neutral-50">
                                    We ensure smooth deployment, provide
                                    user training and deliver ongoing
                                    technical support to maintain system
                                    performance, reliability and efficiency.
                                </p>

                                <a href="{{ url('/contact') }}"
                                    class="text-brand-secondary fw-semibold d-inline-flex align-items-center tw-gap-3 hover-text-white tw-mt-10 hover-underline">

                                    <span class="text-decoration-underline">
                                        Connect With Our Team
                                    </span>

                                    <span class="btn-down-arrow">
                                        <i class="ph ph-arrow-up-right"></i>
                                    </span>

                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
<!-- ================================= Softmech How We Work End ===================================== -->


       
<!-- ============================= Softmech Railway Project Showcase Start ================================== -->

<!-- ============================= Softmech Railway Project Showcase End ================================== -->


        <!-- ============================= New testimonials section start ==================================== -->
<section class="new-testimonials-one py-120 position-relative overflow-hidden z-1">
    <div class="position-absolute top-0 start-0 w-100 h-100 z-n1">
        <img src="{{ asset('assets/images/bg/ro.png') }}" alt="Testimonials BG Image"
            class="w-100 h-100 object-fit-cover">
    </div>

    <div class="container max-w-1560-px">
        <div class="max-w-900-px">
            <div class="swiper new-testimonials-one-slider left-right-gradient gradient-width-200">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="tw-rounded-xl overflow-hidden">
                            <div class="bg-brand-two tw-px-60-px tw-py-80-px position-relative z-1 overflow-hidden">
                                <img src="{{ asset('assets/images/shape/new-testimonials-one-item-bg.png') }}" alt="Shape"
                                    class="position-absolute tw-end-0 top-0 z-n1">
                                <img src="{{ asset('assets/images/icon/quate-icon.png') }}" alt="Shape"
                                    class="position-absolute tw-end-0 bottom-0 z-n1 tw-pe-60-px tw-pb-60-px">
                                <div class="d-flex tw-gap-1">
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star-half"></i>
                                    </span>
                                </div>
                                <p class="h3 fw-normal tw-mt-8 text-white tw-leading-150">"
                                   
                                I have been using your application for the last 3+ years. 
                                It has been working perfectly, and your support team has been excellent. 
                                Your application has taken railway operations to the next level.."
                                </p>
                                <div class="tw-mt-12 d-flex align-items-center tw-gap-4">
                                    <span class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden">
                                        <img src="{{ asset('assets/images/thumbs/manish.png') }}" alt="Image"
                                            class="w-100 h-100 object-fit-cover">
                                    </span>
                                    <div class="">
                                        <h2 class="h3 text-white">Manish Verma</h2>
                                        <span class="text-new-neutral-40 tw-mt-2">Regards,
                                              DLT DEPO.</span>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-brand-one tw-py-12 tw-px-4">
                                <div class="">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tw-rounded-xl overflow-hidden">
                            <div class="bg-brand-two tw-px-60-px tw-py-80-px position-relative z-1 overflow-hidden">
                                <img src="{{ asset('assets/images/shape/new-testimonials-one-item-bg.png') }}" alt="Shape"
                                    class="position-absolute tw-end-0 top-0 z-n1">
                                <img src="{{ asset('assets/images/icon/quate-icon.png') }}" alt="Shape"
                                    class="position-absolute tw-end-0 bottom-0 z-n1 tw-pe-60-px tw-pb-60-px">
                                <div class="d-flex tw-gap-1">
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star-half"></i>
                                    </span>
                                </div>
                                <p class="h3 fw-normal tw-mt-8 text-white tw-leading-150">"I had a great experience with SoftMech India Pvt. Ltd. 
                                    The company provides innovative and reliable software solutions, backed by a highly professional and knowledgeable team. Their commitment to quality, 
                                    timely delivery, and customer satisfaction is truly commendable."
                                </p>
                                <div class="tw-mt-12 d-flex align-items-center tw-gap-4">
                                    <span class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden">
                                        <img src="{{ asset('assets/images/thumbs/viviek.png') }}" alt="Image"
                                            class="w-100 h-100 object-fit-cover">
                                    </span>
                                    <div class="">
                                        <h2 class="h3 text-white">Vivek Agrahari</h2>
                                        <span class="text-new-neutral-40 tw-mt-2">Railway Contractor</span>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-brand-one tw-py-12 tw-px-4">
                                <div class="">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tw-rounded-xl overflow-hidden">
                            <div class="bg-brand-two tw-px-60-px tw-py-80-px position-relative z-1 overflow-hidden">
                                <img src="{{ asset('assets/images/shape/new-testimonials-one-item-bg.png') }}" alt="Shape"
                                    class="position-absolute tw-end-0 top-0 z-n1">
                                <img src="{{ asset('assets/images/icon/quate-icon.png') }}" alt="Shape"
                                    class="position-absolute tw-end-0 bottom-0 z-n1 tw-pe-60-px tw-pb-60-px">
                                <div class="d-flex tw-gap-1">
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star-half"></i>
                                    </span>
                                </div>
                                <p class="h3 fw-normal tw-mt-8 text-white tw-leading-150">"“The OBHS App is very useful for coach cleaning. It ensures timely and effective service. The interface is simple and reliable. Thanks to the Softmech team! – (Rajasthan) Supervisor”."
                                </p>
                                <div class="tw-mt-12 d-flex align-items-center tw-gap-4">
                                    <span class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden">
                                        <img src="{{ asset('assets/images/thumbs/pritam.png') }}" alt="Image"
                                            class="w-100 h-100 object-fit-cover">
                                    </span>
                                    <div class="">
                                        <h2 class="h3 text-white">Pritam Singh</h2>
                                        <span class="text-new-neutral-40 tw-mt-2">Railway Contractor</span>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-brand-one tw-py-12 tw-px-4">
                                <div class="">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tw-rounded-xl overflow-hidden">
                            <div class="bg-brand-two tw-px-60-px tw-py-80-px position-relative z-1 overflow-hidden">
                                <img src="{{ asset('assets/images/shape/new-testimonials-one-item-bg.png') }}" alt="Shape"
                                    class="position-absolute tw-end-0 top-0 z-n1">
                                <img src="{{ asset('assets/images/icon/quate-icon.png') }}" alt="Shape"
                                    class="position-absolute tw-end-0 bottom-0 z-n1 tw-pe-60-px tw-pb-60-px">
                                <div class="d-flex tw-gap-1">
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star"></i>
                                    </span>
                                    <span class="tw-text-11 text-brand-secondary d-flex">
                                        <i class="ph-fill ph-star-half"></i>
                                    </span>
                                </div>
                                <p class="h3 fw-normal tw-mt-8 text-white tw-leading-150">"Partnering with ITecho has
                                    truly
                                    transformed
                                    our business landscape. Their innovative AI-powered solutions have enabled us to
                                    automate essential
                                    processes, significantly reduce operational costs, efficiency in our operations."
                                </p>
                                <div class="tw-mt-12 d-flex align-items-center tw-gap-4">
                                    <span class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden">
                                        <img src="{{ asset('assets/images/thumbs/v.png') }}" alt="Image"
                                            class="w-100 h-100 object-fit-cover">
                                    </span>
                                    <div class="">
                                        <h2 class="h3 text-white">Vikash Dubey</h2>
                                        <span class="text-new-neutral-40 tw-mt-2">Railway Contractor</span>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-brand-one tw-py-12 tw-px-4">
                                <div class="">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="new-testimonials-one-slider-pagination new-pagination-style d-flex tw-gap-2 position-absolute start-50 translate-middle-x tw-mb-8 justify-content-center z-1"></div>
            </div>
        </div>
    </div>
</section>
<!-- ============================= New testimonials section end ==================================== -->

        <!-- ============================= new marquee one start ====================================-->

<section class="railway-network-section">
    <div class="railway-network-heading">
        <span class="network-line"></span>
        <span class="network-label">OUR RAILWAY NETWORK</span>
        <span class="network-line"></span>
    </div>

    <div class="railway-region-marquee">
        <div class="railway-region-track">

            @foreach([1, 2] as $repeat)
                <div class="railway-region-group" @if($repeat == 2) aria-hidden="true" @endif>

                    <div class="railway-region-item">
                        <div class="region-icon">📍</div>
                        <div>
                            <small>REGION 01</small>
                            <h3>Delhi Railway Locations</h3>
                            <p>Delhi <span>•</span> New Delhi <span>•</span> H. Nizamuddin <span>•</span> Anand Vihar</p>
                        </div>
                    </div>

                    <div class="region-separator">✦</div>

                    <div class="railway-region-item">
                        <div class="region-icon">📍</div>
                        <div>
                            <small>REGION 02</small>
                            <h3>Uttar Pradesh Railway Locations</h3>
                            <p>Lucknow <span>•</span> Varanasi <span>•</span> Prayagraj <span>•</span> Gorakhpur</p>
                        </div>
                    </div>

                    <div class="region-separator">✦</div>

                    <div class="railway-region-item">
                        <div class="region-icon">📍</div>
                        <div>
                            <small>REGION 03</small>
                            <h3>Mumbai Railway Locations</h3>
                            <p>Mumbai <span>•</span> LTT <span>•</span> Bandra Terminus</p>
                        </div>
                    </div>

                    <div class="region-separator">✦</div>

                    <div class="railway-region-item">
                        <div class="region-icon">📍</div>
                        <div>
                            <small>REGION 04</small>
                            <h3>Rajasthan Railway Locations</h3>
                            <p>Jaipur <span>•</span> Jodhpur <span>•</span> Ajmer</p>
                        </div>
                    </div>

                    <div class="region-separator">✦</div>

                    <div class="railway-region-item">
                        <div class="region-icon">📍</div>
                        <div>
                            <small>REGION 05</small>
                            <h3>Bihar Railway Locations</h3>
                            <p>Patna <span>•</span> Danapur <span>•</span> Rajendra Nagar</p>
                        </div>
                    </div>

                    <div class="region-separator">✦</div>

                </div>
            @endforeach

        </div>
    </div>
</section>

<!-- ============================= new marquee one end ====================================-->

        <!-- ============================== new blog one section start =====================================-->
 <!-- ============================== new blog one section start =====================================-->
<section class="new-blog-one py-120 position-relative z-1 overflow-hidden">
    <img src="{{ asset('assets/images/bg/new-blog-one-bg.png') }}" alt="Shape Image"
        class="position-absolute start-0 top-0 w-100 h-100 object-fit-cover z-n1">

    <div class="position-absolute z-n1 z-n1 top-0 start-0">
        <img src="{{ asset('assets/images/shape/corner-left-shape.png') }}" alt="corner shape">
    </div>
    <div class="position-absolute z-n1 z-n1 bottom-0 end-0">
        <img src="{{ asset('assets/images/shape/corner-right-shape.png') }}" alt="corner shape">
    </div>
    <div class="position-absolute z-n1 top-0 pt-120 end-0 max-w-17-percent">
        <img src="{{ asset('assets/images/shape/round-trinagle-shape-two.png') }}" alt="Element" data-speed=".7">
    </div>
    
    <div class="container">
        <div class="tw-mb-16">
            <div class="row gy-4">
                <div class="col-xl-4">
                    <div class="">
                        <div class="d-flex align-items-center tw-gap-2">
                            <span class="d-flex tw-text-2xl text-brand-secondary">
                                <i class="ph-bold ph-sparkle"></i>
                            </span>
                            <span class="tw-text-lg text-brand-secondary">
                                Insights & Updates
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="position-relative">
                        <h2 class="display-5 text-white text-reveal fw-bold">
                            Discover the latest insights, innovations & digital solutions from Softmech India
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="swiper new-blog-one-slider left-right-gradient gradient-width-200">
            <div class="swiper-wrapper">
                <div class="swiper-slide" data-speed="1.1">
                    <div class="bg-brand-two border border-white-20 tw-rounded-xl overflow-hidden tw-p-3 hover-border-effect tw-duration-300">
                        <div class="position-relative">
                            <div
                                class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-xl">
                                <img src="{{ asset('assets/images/thumbs/new-blog-one-img1.png') }}" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="{{ asset('assets/images/thumbs/new-blog-one-img1.png') }}" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </div>
                            <div
                                class="d-inline-flex rounded-pill overflow-hidden border border-white-20 position-absolute top-0 tw-end-0 tw-mt-4 tw-me-4 z-1">
                                <span class="bg-brand tw-py-2 tw-ps-4 tw-pe-3 fw-bold text-white">25</span>
                                <span class="bg-brand-two tw-py-2 tw-pe-4 tw-ps-3 fw-semibold text-white">May,
                                    2026</span>
                            </div>
                        </div>
                        <div class="tw-pt-10 tw-p-4 position-relative">
                            <span
                                class="new-blog-one__info fw-semibold bg-brand-secondary tw-py-2 tw-px-5 text-heading">Railway
                                Technology</span>
                            <h2 class="h3 text-white">
                                <a href="blog"
                                    class="hover-common-underline text-white hover-text-brand">How Digital Solutions Are Transforming Indian Railways</a>
                            </h2>
                            <div class="tw-my-7 w-100 tw-h-px border border-white-20"></div>
                            <div class="d-flex align-items-center tw-gap-4 flex-wrap justify-content-between">
                                <div class="d-flex align-items-center tw-gap-2">
                                    <span class="tw-w-11 tw-h-11 rounded-circle overflow-hidden">
                                        <img src="{{ asset('assets/images/thumbs/client-img1.png') }}" alt="Image"
                                            class="w-100 h-100 object-fit-cover">
                                    </span>
                                    <div class="">
                                        <h2 class="tw-text-base text-white font-body">Softmech Editorial Team</h2>
                                        <span class="text-new-neutral-40 tw-text-sm">Technology Insights</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center tw-gap-4">
                                    <div class="d-inline-flex align-items-center tw-gap-205">
                                        <span class="text-brand tw-text-2xl d-flex">
                                            <i class="ph ph-chat-centered-text"></i>
                                        </span>
                                        <span class="text-white fw-medium">216</span>
                                    </div>
                                    <a href="blog"
                                        class="d-inline-flex align-items-center tw-gap-205 text-brand-secondary fw-bold hover-text-white hover-common-underline">
                                        <span class="fw-medium">Read</span>
                                        <span class="tw-text-lg d-flex">
                                            <i class="ph-bold ph-arrow-up-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-brand-two border border-white-20 tw-rounded-xl overflow-hidden tw-p-3 hover-border-effect tw-duration-300">
                        <div class="position-relative">
                            <div
                                class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-xl">
                                <img src="{{ asset('assets/images/thumbs/new-blog-one-img2.png') }}" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="{{ asset('assets/images/thumbs/new-blog-one-img2.png') }}" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </div>
                            <div
                                class="d-inline-flex rounded-pill overflow-hidden border border-white-20 position-absolute top-0 tw-end-0 tw-mt-4 tw-me-4 z-1">
                                <span class="bg-brand tw-py-2 tw-ps-4 tw-pe-3 fw-bold text-white">10</span>
                                <span class="bg-brand-two tw-py-2 tw-pe-4 tw-ps-3 fw-semibold text-white">Feb,
                                    2026</span>
                            </div>
                        </div>
                        <div class="tw-pt-10 tw-p-4 position-relative">
                            <span
                                class="new-blog-one__info fw-semibold bg-brand-secondary tw-py-2 tw-px-5 text-heading">Railway
                                Operations</span>
                            <h2 class="h3 text-white">
                                <a href="blog"
                                    class="hover-common-underline text-white hover-text-brand">OBHS Technology: Smarter On-Board Housekeeping Management </a>
                            </h2>
                            <div class="tw-my-7 w-100 tw-h-px border border-white-20"></div>
                            <div class="d-flex align-items-center tw-gap-4 flex-wrap justify-content-between">
                                <div class="d-flex align-items-center tw-gap-2">
                                    <span class="tw-w-11 tw-h-11 rounded-circle overflow-hidden">
                                        <img src="{{ asset('assets/images/thumbs/client-img2.png') }}" alt="Image"
                                            class="w-100 h-100 object-fit-cover">
                                    </span>
                                    <div class="">
                                        <h2 class="tw-text-base text-white font-body">Softmech Editorial Team</h2>
                                        <span class="text-new-neutral-40 tw-text-sm">Railway Solutions</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center tw-gap-4">
                                    <div class="d-inline-flex align-items-center tw-gap-205">
                                        <span class="text-brand tw-text-2xl d-flex">
                                            <i class="ph ph-chat-centered-text"></i>
                                        </span>
                                        <span class="text-white fw-medium">344</span>
                                    </div>
                                    <a href="blog"
                                        class="d-inline-flex align-items-center tw-gap-205 text-brand-secondary fw-bold hover-text-white hover-common-underline">
                                        <span class="fw-medium">Read</span>
                                        <span class="tw-text-lg d-flex">
                                            <i class="ph-bold ph-arrow-up-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide" data-speed="1.1">
                    <div class="bg-brand-two border border-white-20 tw-rounded-xl overflow-hidden tw-p-3 hover-border-effect tw-duration-300">
                        <div class="position-relative">
                            <div
                                class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-xl">
                                <img src="{{ asset('assets/images/thumbs/new-blog-one-img3.png') }}" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="{{ asset('assets/images/thumbs/new-blog-one-img3.png') }}" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </div>
                            <div
                                class="d-inline-flex rounded-pill overflow-hidden border border-white-20 position-absolute top-0 tw-end-0 tw-mt-4 tw-me-4 z-1">
                                <span class="bg-brand tw-py-2 tw-ps-4 tw-pe-3 fw-bold text-white">16</span>
                                <span class="bg-brand-two tw-py-2 tw-pe-4 tw-ps-3 fw-semibold text-white">Jan,
                                    2026</span>
                            </div>
                        </div>
                        <div class="tw-pt-10 tw-p-4 position-relative">
                            <span
                                class="new-blog-one__info fw-semibold bg-brand-secondary tw-py-2 tw-px-5 text-heading">Workforce
                                Management</span>
                            <h2 class="h3 text-white">
                                <a href="blog"
                                    class="hover-common-underline text-white hover-text-brand">How Workforce Management Software Improves Business .</a>
                            </h2>
                            <div class="tw-my-7 w-100 tw-h-px border border-white-20"></div>
                            <div class="d-flex align-items-center tw-gap-4 flex-wrap justify-content-between">
                                <div class="d-flex align-items-center tw-gap-2">
                                    <span class="tw-w-11 tw-h-11 rounded-circle overflow-hidden">
                                        <img src="{{ asset('assets/images/thumbs/client-img3.png') }}" alt="Image"
                                            class="w-100 h-100 object-fit-cover">
                                    </span>
                                    <div class="">
                                        <h2 class="tw-text-base text-white font-body">Softmech Editorial Team</h2>
                                        <span class="text-new-neutral-40 tw-text-sm">Business Technology</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center tw-gap-4">
                                    <div class="d-inline-flex align-items-center tw-gap-205">
                                        <span class="text-brand tw-text-2xl d-flex">
                                            <i class="ph ph-chat-centered-text"></i>
                                        </span>
                                        <span class="text-white fw-medium">654</span>
                                    </div>
                                    <a href="blog"
                                        class="d-inline-flex align-items-center tw-gap-205 text-brand-secondary fw-bold hover-text-white hover-common-underline">
                                        <span class="fw-medium">Read</span>
                                        <span class="tw-text-lg d-flex">
                                            <i class="ph-bold ph-arrow-up-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-brand-two border border-white-20 tw-rounded-xl overflow-hidden tw-p-3 hover-border-effect tw-duration-300">
                        <div class="position-relative">
                            <div
                                class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-xl">
                                <img src="{{ asset('assets/images/thumbs/new-blog-one-img2.png') }}" alt="Image" data-animate="true"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                                <img src="{{ asset('assets/images/thumbs/new-blog-one-img2.png') }}" alt="Image"
                                    class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                            </div>
                            <div
                                class="d-inline-flex rounded-pill overflow-hidden border border-white-20 position-absolute top-0 tw-end-0 tw-mt-4 tw-me-4 z-1">
                                <span class="bg-brand tw-py-2 tw-ps-4 tw-pe-3 fw-bold text-white">10</span>
                                <span class="bg-brand-two tw-py-2 tw-pe-4 tw-ps-3 fw-semibold text-white">Feb,
                                    2026</span>
                            </div>
                        </div>
                        <div class="tw-pt-10 tw-p-4 position-relative">
                            <span
                                class="new-blog-one__info fw-semibold bg-brand-secondary tw-py-2 tw-px-5 text-heading">Railway
                                Operations</span>
                            <h2 class="h3 text-white">
                                <a href="blog"
                                    class="hover-common-underline text-white hover-text-brand">OBHS Technology: Smarter On-Board Housekeeping Management </a>
                            </h2>
                            <div class="tw-my-7 w-100 tw-h-px border border-white-20"></div>
                            <div class="d-flex align-items-center tw-gap-4 flex-wrap justify-content-between">
                                <div class="d-flex align-items-center tw-gap-2">
                                    <span class="tw-w-11 tw-h-11 rounded-circle overflow-hidden">
                                        <img src="{{ asset('assets/images/thumbs/client-img2.png') }}" alt="Image"
                                            class="w-100 h-100 object-fit-cover">
                                    </span>
                                    <div class="">
                                        <h2 class="tw-text-base text-white font-body">Softmech Editorial Team</h2>
                                        <span class="text-new-neutral-40 tw-text-sm">Railway Solutions</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center tw-gap-4">
                                    <div class="d-inline-flex align-items-center tw-gap-205">
                                        <span class="text-brand tw-text-2xl d-flex">
                                            <i class="ph ph-chat-centered-text"></i>
                                        </span>
                                        <span class="text-white fw-medium">344</span>
                                    </div>
                                    <a href="blog"
                                        class="d-inline-flex align-items-center tw-gap-205 text-brand-secondary fw-bold hover-text-white hover-common-underline">
                                        <span class="fw-medium">Read</span>
                                        <span class="tw-text-lg d-flex">
                                            <i class="ph-bold ph-arrow-up-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="new-blog-one-slider-pagination new-pagination-style d-flex tw-gap-2 tw-mt-10 justify-content-center">
            </div>
        </div>

    </div>
</section>
<!-- ============================== new blog one section end =====================================-->
<!-- ============================== new blog one section end =====================================-->

        <!-- ============================== new help center one start =============================== -->
<section class="new-help-center py-120 position-relative z-1 overflow-hidden">
    <img src="{{ asset('assets/images/bg/new-help-center-bg.png') }}" alt="Shape Image"
        class="position-absolute start-0 top-0 w-100 h-100 object-fit-cover z-n1">

    <div class="container">
        <div class="tw-mb-16">
            <div class="row gy-4">
                <div class="col-xl-3">
                    <div class="">
                        <div class="d-flex align-items-center tw-gap-2">
                            <span class="d-flex tw-text-2xl text-brand-secondary">
                                <i class="ph-bold ph-sparkle"></i>
                            </span>
                            <span class="tw-text-lg text-brand-secondary">
                                Help & Support
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="position-relative">
                        <h2 class="display-5 text-white text-reveal fw-bold">
                            How Can We Help You?
                        </h2>
                    </div>
                </div>
                <div class="col-xl-3">
                    <div class="">
                        <p class="text-white">Find answers about Softmech solutions, railway applications, software development and support.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gy-4">
            <div class="col-lg-6">
                <div class="">
                    <div class="accordion accordion-new-style-two" id="accordionExampleTwo">
                        <div
                            class="accordion-item bg-brand-two border border-white-20 tw-rounded-32-px overflow-hidden hover-border-effect tw-duration-300">
                            <h2 class="accordion-header">
                                <button
                                    class="accordion-button bg-transparent border-0 shadow-none text-white tw-py-6 tw-ps-6"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#collapseOnee"
                                    aria-expanded="true" aria-controls="collapseOnee">
                                    <span class="d-flex align-items-center tw-gap-3">
                                        <span class="tw-w-2 tw-h-2 bg-white rounded-circle"></span>
                                        <span class="h5 tw-hidden text-white">What services does Softmech India provide?</span>
                                    </span>
                                </button>
                            </h2>
                            <div id="collapseOnee" class="accordion-collapse collapse show"
                                data-bs-parent="#accordionExampleTwo">
                                <div class="accordion-body tw-p-6 pt-0">
                                    <p class="text-white">
                                        Softmech India provides software development and IT solutions for business operations, including railway-focused applications and workforce management systems. The right solution depends on your project requirements.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div
                            class="accordion-item bg-brand-two border border-white-20 tw-rounded-32-px overflow-hidden hover-border-effect tw-duration-300">
                            <h2 class="accordion-header">
                                <button
                                    class="accordion-button bg-transparent border-0 shadow-none text-white tw-py-6 tw-ps-6 collapsed"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwoe"
                                    aria-expanded="false" aria-controls="collapseTwoe">
                                    <span class="d-flex align-items-center tw-gap-3">
                                        <span class="tw-w-2 tw-h-2 bg-white rounded-circle"></span>
                                        <span class="h5 tw-hidden text-white">What railway solutions does Softmech offer?</span>
                                    </span>
                                </button>
                            </h2>
                            <div id="collapseTwoe" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExampleTwo">
                                <div class="accordion-body tw-p-6 pt-0">
                                    <p class="text-white">
                                        Softmech develops railway-focused applications such as On Board Housekeeping Service (OBHS), Mechanized Coach Cleaning (MCC) and Station Area Cleaning (SAC) solutions.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div
                            class="accordion-item bg-brand-two border border-white-20 tw-rounded-32-px overflow-hidden hover-border-effect tw-duration-300">
                            <h2 class="accordion-header">
                                <button
                                    class="accordion-button bg-transparent border-0 shadow-none text-white tw-py-6 tw-ps-6 collapsed"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#collapseThreee"
                                    aria-expanded="false" aria-controls="collapseThreee">
                                    <span class="d-flex align-items-center tw-gap-3">
                                        <span class="tw-w-2 tw-h-2 bg-white rounded-circle"></span>
                                        <span class="h5 tw-hidden text-white">Can Softmech develop custom software for our business?</span>
                                    </span>
                                </button>
                            </h2>
                            <div id="collapseThreee" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExampleTwo">
                                <div class="accordion-body tw-p-6 pt-0">
                                    <p class="text-white">
                                        Yes. We can discuss your workflows, required features and technical needs to understand the scope of a custom software solution.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div
                            class="accordion-item bg-brand-two border border-white-20 tw-rounded-32-px overflow-hidden hover-border-effect tw-duration-300">
                            <h2 class="accordion-header">
                                <button
                                    class="accordion-button bg-transparent border-0 shadow-none text-white tw-py-6 tw-ps-6 collapsed"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#collapseFourr"
                                    aria-expanded="false" aria-controls="collapseFourr">
                                    <span class="d-flex align-items-center tw-gap-3">
                                        <span class="tw-w-2 tw-h-2 bg-white rounded-circle"></span>
                                        <span class="h5 tw-hidden text-white">How can we request a product demo or consultation?</span>
                                    </span>
                                </button>
                            </h2>
                            <div id="collapseFourr" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExampleTwo">
                                <div class="accordion-body tw-p-6 pt-0">
                                    <p class="text-white">
                                        You can contact the Softmech team with your project details to discuss requirements, arrange a product walkthrough or request a consultation.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div
                            class="accordion-item bg-brand-two border border-white-20 tw-rounded-32-px overflow-hidden hover-border-effect tw-duration-300">
                            <h2 class="accordion-header">
                                <button
                                    class="accordion-button bg-transparent border-0 shadow-none text-white tw-py-6 tw-ps-6 collapsed"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#collapseFivee"
                                    aria-expanded="false" aria-controls="collapseFivee">
                                    <span class="d-flex align-items-center tw-gap-3">
                                        <span class="tw-w-2 tw-h-2 bg-white rounded-circle"></span>
                                        <span class="h5 tw-hidden text-white">Does Softmech provide ongoing technical support?</span>
                                    </span>
                                </button>
                            </h2>
                            <div id="collapseFivee" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExampleTwo">
                                <div class="accordion-body tw-p-6 pt-0">
                                    <p class="text-white">
                                        For support, share your application name, issue details and contact information with the Softmech team so the request can be reviewed.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="position-relative tw-pb-16 h-100 still-have-question-box-wrapper">
                    <div
                        class="image-double-animation clip-animation overflow-hidden position-relative d-block h-100 tw-rounded-xl">
                        <img src="{{ asset('assets/images/thumbs/new-help-center-img.png') }}" alt="Image" data-animate="true"
                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                        <img src="{{ asset('assets/images/thumbs/new-help-center-img.png') }}" alt="Image"
                            class="image-double-animation__element w-100 h-100 object-fit-cover clip-animation-img">
                    </div>
                    <div class="still-have-question-box bg-brand-secondary tw-p-8 tw-rounded-xl border border-black border-5 max-w-440-px">
                        <h2 class="h3">STILL HAVE QUESTIONS?</h2>
                        <p class="tw-mt-4 text-black fw-medium">Have a question about our software solutions, railway applications or services? Our team is here to help.</p>
                        <div class="tw-mt-10 d-flex align-items-center tw-gap-5">
                            <div class="d-inline-flex align-items-center pointer-events-auto">
                                <div
                                    class="pointer-events-auto tw-w-15 tw-h-15 rounded-circle overflow-hidden border border-brand-secondary tw-duration-300 hover-scale-14 tw-hover-z-4 position-relative z-0">
                                    <img src="{{ asset('assets/images/thumbs/client-img1.png') }}" alt="Client Image"
                                        class="w-100 h-100 object-fit-cover">
                                </div>
                                <div
                                    class="pointer-events-auto tw-w-15 tw-h-15 rounded-circle overflow-hidden border border-brand-secondary tw-duration-300 hover-scale-14 tw-hover-z-4 position-relative tw--ms-28-px z-1">
                                    <img src="{{ asset('assets/images/thumbs/client-img2.png') }}" alt="Client Image"
                                        class="w-100 h-100 object-fit-cover">
                                </div>
                                <div
                                    class="pointer-events-auto tw-w-15 tw-h-15 rounded-circle overflow-hidden border border-brand-secondary tw-duration-300 hover-scale-14 tw-hover-z-4 position-relative tw--ms-28-px z-1">
                                    <img src="{{ asset('assets/images/thumbs/client-img3.png') }}" alt="Client Image"
                                        class="w-100 h-100 object-fit-cover">
                                </div>
                            </div>
                            <div class="">
                                <h2 class="tw-text-lg">NEED SUPPORT?</h2>
                                <a href="javascript:void(0)" class="tw-text-base fw-bold d-inline-flex align-items-center tw-gap-205 border-bottom border-brand tw-mt-105 font-heading hover-text-black hover-border-black">
                                    Get In Touch
                                    <span class="d-flex">
                                        <i class="ph ph-arrow-right"></i>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- ============================== new help center one end =============================== -->

        <!-- ============================== Brand section start ============================== -->

<!-- ============================== Brand section end ============================== -->

<!-- ==================== Footer Start ==================== -->

<!-- ==================== Footer Start ==================== -->
@endsection
