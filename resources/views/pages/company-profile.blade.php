@extends('layouts.app')

@section('title', 'Company Profile | Softmech Solutions')

@section('content')
<!-- ==================== Breadcrumb Start Here ==================== -->
<section style="background-image: url({{ asset('assets/images/bg/breadcrunb-bg-img.png') }});" class="bg-img">
    <div class="breadcrumb pb-120 pt-274">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div>
                        <h2 class="text-center tw-mb-4 tw-text-78-px text-white"> About us</h2>
                        <ul class="d-flex align-items-center justify-content-center tw-gap-4">
                            <li><a href="index.html" class="text-white hover--translate-y-1 hover-underline"> <i class="las la-home"></i> Home</a> </li>
                            <li><i class="ph ph-caret-right text-white"></i></li>
                            <li> <span class="text-white"> About us </span> </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==================== Breadcrumb End Here ==================== -->

        <div class="bg-neutral-30 pt-120">

            <!-- ============================ about us section start ============================ -->
<section class="pb-120 position-relative z-3">
    <img src="{{ asset('assets/images/shape/about-four-shape2.png') }}" alt="shape" class="position-absolute bottom-0 tw-end-0 z-n1 d-xl-block d-none">
    <div class="container">
        <div class="position-relative z-3">
            <img src="{{ asset('assets/images/shape/about-four-shape1.png') }}" alt="shape" class="position-absolute top-0 tw-end-0 d-xl-block d-none z-n1 tw-mt-102-px">
            <div class="d-flex align-items-center tw-gap-5 justify-content-between flex-wrap tw-mb-15">
                <div class="max-w-600-px">
                    <div class="d-inline-flex align-items-center tw-gap-2 tw-py-3 tw-px-6 border-main-600 border rounded-pill tw-mb-5" data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">
                        <span class="tw-w-205 tw-h-205 bg-main-600 rounded-circle"></span>
                        <h2 class="fw-bold text-main-600 h6">
                            Company Profile
                        </h2>
                    </div>
                    <h3 class="fw-bold text-main-two-600 tw-mb-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
                         Driving Digital Transformation for Indian Railways & Public Sector
                    </h3>
                    <p class="fw-semibold tw-text-base text-neutral-600 tw-ps-110-px tw-ps-media-none" data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">
                        Softmech Solution is a trusted software development company
    focused on Indian Railways and public sector automation.
    With expertise in OBHS (On-Board Housekeeping Services),
    MCC (Mechanized Coach Cleaning), and SAC (Station Area Cleaning),
    we deliver scalable, secure and real-time digital platforms.
    Our goal is to simplify complex workflows through intuitive
    design, mobile-first development and robust backend systems.
                </div>
                <div class="d-flex align-items-center tw-gap-4 flex-wrap tw-pe-4 tw-mt-62-px" data-aos="fade-up" data-aos-duration="900" data-aos-delay="350">
                    <span>
                        <img src="{{ asset('assets/images/shape/banner-four-shape1.png') }}" alt="shape">
                    </span>
                    <div class="max-w-230-px w-100">    
                        <h3 class="fw-bold h5 text-main-two-600 tw-mb-1">
                            Achievements
                        </h3>
                        <p class="fw-semibold tw-text-base text-neutral-500">
                            A Modern & Creative“Digital
                            Excellence Awards” 
                        </p>
                    </div>
                </div>
            </div>
            <div class="tw-ps-110-px tw-ps-media-none tw-mb-8">
                <div class="row gy-4">
                    <div class="col-xl-7">
                        <div style="background-image: url({{ asset('assets/images/bg/about-four-bg-img.png') }});" class="bg-img tw-py-50-px tw-ps-50-px tw-pe-114-px bg-white tw-rounded-2xl position-relative">
                            <img src="{{ asset('assets/images/icon/about-four-icon1.png') }}" alt="icon" class="position-absolute top-0 tw-end-0 tw-mt-7 tw-me-7">
                            <div class="d-flex align-items-center tw-gap-5 justify-content-between flex-wrap tw-mb-13">
                                <div class="max-w-166-px w-100" data-aos="fade-right" data-aos-duration="900" data-aos-delay="300">
                                    <h2 class="fw-bold text-main-600 tw-text-42-px tw-mb-1">
                                        126+
                                    </h2>
                                    <span class="fw-semibold tw-text-base text-neutral-600">
                                        Railway Depo 
                                    </span>
                                </div>
                                <span class="tw-w-px tw-h-15 bg-neutral-300 d-sm-block d-none"></span>
                                <div class="max-w-145-px w-100" data-aos="fade-left" data-aos-duration="900" data-aos-delay="300">
                                    <h2 class="fw-bold text-main-600 tw-text-42-px tw-mb-1">
                                        50+
                                    </h2>
                                    <span class="fw-semibold tw-text-base text-neutral-600">
                                        Professional Expert
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center tw-gap-5 justify-content-between flex-wrap">
                                <div class="max-w-166-px w-100" data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">
                                    <h2 class="fw-bold text-main-600 tw-text-42-px tw-mb-1">
                                        145+
                                    </h2>
                                    <span class="fw-semibold tw-text-base text-neutral-600">
                                        Completed Projects
                                    </span>
                                </div>
                                <span class="tw-w-px tw-h-15 bg-neutral-300 d-sm-block d-none"></span>
                                <div class="max-w-145-px w-100" data-aos="fade-down" data-aos-duration="900" data-aos-delay="300">
                                    <h2 class="fw-bold text-main-600 tw-text-42-px tw-mb-1">
                                        20+
                                    </h2>
                                    <span class="fw-semibold tw-text-base text-neutral-600">
                                        Year of Experience
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-5">
                        <div class="w-100 h-100 object-fit-cover tw-rounded-2xl position-relative" data-aos="zoom-in" data-aos-duration="1500">
                            <img src="{{ asset('assets/images/thumbs/about.gif') }}" alt="img" class="w-100 h-100 object-fit-cover tw-rounded-2xl">
                            <div class="position-absolute bottom-0 tw-start-0 tw-ms-10 tw-mb-10">
                                <h2 class="fw-bold text-white d-block tw-mb-1 h5">
                                    Keep Reading
                                </h2>
                                <span class="fw-semibold tw-text-base text-white">
                                    About Softmech
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-center"
     data-aos="fade-up" data-aos-duration="900" data-aos-delay="350">

    <div class="max-w-760-px w-100 bg-white tw-py-4 tw-ps-10 tw-pe-3 rounded-pill tw-media-16-px">

        <div class="d-flex align-items-center tw-gap-5 justify-content-between flex-wrap">

            <span class="fw-bold tw-text-base text-neutral-500">
                Smart Railway Solutions.<br>
                Reliable Technology. Better Results.
            </span>

            <a href="{{ url('/contact') }}"
               class="link-group d-inline-flex align-items-center group group-item">

                <span class="button-icon-one fw-bold bg-main-600 text-white tw-py-3 tw-px-4 tw-rounded-xl tw-text-xl group-hover-bg-black tw-duration-300">
                    <i class="ph-bold ph-arrow-right"></i>
                </span>

                <h3 class="fw-bold h6 bg-main-600 text-white tw-py-4 tw-px-10 tw-rounded-xl group-hover-bg-black tw-duration-300">
                    Know More
                </h3>

                <span class="button-icon-two fw-bold bg-main-600 text-white tw-py-3 tw-px-4 tw-rounded-xl tw-text-xl group-hover-bg-black tw-duration-300">
                    <i class="ph-bold ph-arrow-right"></i>
                </span>

            </a>
        </div>
    </div>
</div>
        </div>
    </div>
</section>
<!-- ============================ about us section end ============================ -->

        </div>

        <!-- ============================ our company about section start ========================== -->
<section class="py-120">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-6">
                <div class="d-inline-flex align-items-center tw-gap-2 tw-py-2 tw-px-5 border-main-100 border rounded-pill tw-mb-5" data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">
                    <span class="tw-w-205 tw-h-205 bg-main-600 rounded-circle"></span>
                    <h2 class="fw-bold h6 text-main-600">
                        Welcome To Our Company
                    </h2>
                </div>
              <h3 class="fw-bold text-main-two-600 tw-mb-7 aos-init" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
                    Connecting People And
                    Build Technology
                </h3>

                <p class="fw-semibold tw-text-base text-neutral-500 tw-mb-7" data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">
                    Softmech Solution is a trusted software development company focused on Indian Railways and public sector automation.

With deep expertise in OBHS (On-Board Housekeeping Services), MCC (Mechanized Cleaning Contracts), and SAC (Service Assurance Contracts), we provide scalable, secure, and real-time digital platforms.

Our goal is to simplify railway workflows through intuitive design, mobile-first development, and robust backend systems — delivering measurable results across zones and divisions.

                </p>
                <div class="tw-mb-5" data-aos="fade-up" data-aos-duration="900" data-aos-delay="330">
                    <h3 class="text-xl h6 fw-bold tw-mb-3 d-block text-heading text-capitalize cursor-small">
                        Business Security
                    </h3>
                    <div class="progress-container style-yellow" data-percentage="62">
                        <div class="progress active"></div>
                        <div class="percentage active cursor-small">0%</div>  
                    </div>
                </div>
                <div class="tw-mb-5" data-aos="fade-up" data-aos-duration="900" data-aos-delay="360">
                    <h3 class="text-xl h6 fw-bold tw-mb-3 d-block text-heading text-capitalize cursor-small">
                       Career Development
                    </h3>
                    <div class="progress-container style-yellow" data-percentage="88">
                        <div class="progress active"></div>
                        <div class="percentage active cursor-small">0%</div>  
                    </div>
                </div>
                <div class="tw-mb-5" data-aos="fade-up" data-aos-duration="900" data-aos-delay="390">
                    <h3 class="text-xl h6 fw-bold tw-mb-3 d-block text-heading text-capitalize cursor-small">
                        Business Inovation
                    </h3>
                    <div class="progress-container style-yellow" data-percentage="90">
                        <div class="progress active"></div>
                        <div class="percentage active cursor-small">0%</div>  
                    </div>
                </div>
                <div class="tw-mb-5" data-aos="fade-up" data-aos-duration="900" data-aos-delay="420">
                    <h3 class="text-xl h6 fw-bold tw-mb-3 d-block text-heading text-capitalize cursor-small">
                        Security Management
                    </h3>
                    <div class="progress-container style-yellow" data-percentage="78">
                        <div class="progress active"></div>
                        <div class="percentage active cursor-small">0%</div>  
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex align-items-center justify-content-center" data-aos="zoom-in" data-aos-duration="1500">
                    <img src="{{ asset('assets/images/thumbs/our-company-about-img1.png') }}" alt="img" class="">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ============================ our company about section end ========================== -->

        <!-- ========================= work process section start =========================== -->

<section class="py-120 bg-neutral-30">
    <div class="container">

        <!-- Section Heading -->
        <div class="d-flex align-items-center justify-content-center tw-mb-15">
            <div class="max-w-600-px w-100 text-center">

                <div class="d-inline-flex align-items-center tw-gap-2 tw-py-2 tw-px-5 border-main-100 border rounded-pill tw-mb-5"
                    data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">

                    <span class="tw-w-205 tw-h-205 bg-main-600 rounded-circle"></span>

                    <h2 class="fw-bold h6 text-main-600">
                        Our Work Process
                    </h2>
                </div>

                <h3 class="fw-bold text-main-two-600"
                    data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
                    Delivering Smart Digital Solutions Through a Proven Process
                </h3>

            </div>
        </div>

        <div class="row gy-4">

            <!-- Step 01 -->
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="position-relative"
                    data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">

                    <div class="text-center animation-item group group-item">

                        <div class="d-flex justify-content-center align-items-center">
                            <div class="tw-w-128-px tw-h-128-px bg-white rounded-circle d-flex align-items-center justify-content-center group-hover-bg-main-600 tw-duration-300 flex-shrink-0 tw-mb-4 position-relative">

                                <img src="{{ asset('assets/images/icon/work-process-about-icon1.png') }}"
                                    alt="Requirement Analysis"
                                    class="animate__wobble tw-duration-300 group-hover-item-text-invert-white">

                                <div class="tw-w-12 tw-h-12 bg-white rounded-circle d-flex align-items-center justify-content-center position-absolute top-0 tw-end-0 group-hover-bg-main-600 tw-duration-300">

                                    <h3 class="fw-bold h6 tw-w-9 tw-h-9 bg-main-600 rounded-circle d-flex align-items-center justify-content-center text-white tw-text-xl group-hover-bg-white group-hover-text-main-600 tw-duration-300">
                                        01
                                    </h3>

                                </div>
                            </div>
                        </div>

                        <h4 class="d-block text-main-two-600 tw-mb-6 group-hover-text-main-600 tw-duration-300">
                            Requirement Analysis
                        </h4>

                        <p class="fw-semibold tw-text-base text-neutral-500">
                            We understand your business needs, railway operations
                            and project requirements to define the right digital solution.
                        </p>

                    </div>

                    <img src="{{ asset('assets/images/icon/arrow-icon-1.png') }}"
                        alt="arrow"
                        class="position-absolute top-0 tw-end-0 tw-mt-5 tw-me--87-px animate__wobble__two d-lg-block d-none">

                </div>
            </div>

            <!-- Step 02 -->
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="position-relative tw-mt-90-px"
                    data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">

                    <div class="text-center animation-item group group-item">

                        <div class="d-flex justify-content-center align-items-center">
                            <div class="tw-w-128-px tw-h-128-px bg-white rounded-circle d-flex align-items-center justify-content-center tw-mb-4 position-relative group-hover-bg-main-600 tw-duration-300">

                                <img src="{{ asset('assets/images/icon/work-process-about-icon1.png') }}"
                                    alt="Planning and Design"
                                    class="animate__wobble tw-duration-300 group-hover-item-text-invert-white">

                                <div class="tw-w-12 tw-h-12 bg-white rounded-circle d-flex align-items-center justify-content-center position-absolute top-0 tw-end-0 group-hover-bg-main-600 tw-duration-300">

                                    <h3 class="fw-bold h6 tw-w-9 tw-h-9 bg-main-600 rounded-circle d-flex align-items-center justify-content-center text-white tw-text-xl group-hover-bg-white group-hover-text-main-600 tw-duration-300">
                                        02
                                    </h3>

                                </div>
                            </div>
                        </div>

                        <h4 class="d-block text-main-two-600 tw-mb-6 group-hover-text-main-600 tw-duration-300">
                            Planning & Designing
                        </h4>

                        <p class="fw-semibold tw-text-base text-neutral-500">
                            We plan the architecture, design user-friendly interfaces
                            and prepare a clear development roadmap.
                        </p>

                    </div>

                    <img src="{{ asset('assets/images/icon/arrow-icon-2.png') }}"
                        alt="arrow"
                        class="position-absolute top-0 tw-end-0 tw-mt--44-px tw-me--87-px animate__wobble__two d-lg-block d-none">

                </div>
            </div>

            <!-- Step 03 -->
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="position-relative"
                    data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">

                    <div class="text-center animation-item group group-item">

                        <div class="d-flex justify-content-center align-items-center">
                            <div class="tw-w-128-px tw-h-128-px bg-white rounded-circle d-flex align-items-center justify-content-center tw-mb-4 position-relative group-hover-bg-main-600 tw-duration-300">

                                <img src="{{ asset('assets/images/icon/work-process-about-icon3.png') }}"
                                    alt="Development and Testing"
                                    class="animate__wobble tw-duration-300 group-hover-item-text-invert-white">

                                <div class="tw-w-12 tw-h-12 bg-white rounded-circle d-flex align-items-center justify-content-center position-absolute top-0 tw-end-0 group-hover-bg-main-600 tw-duration-300">

                                    <h3 class="fw-bold h6 tw-w-9 tw-h-9 bg-main-600 rounded-circle d-flex align-items-center justify-content-center text-white tw-text-xl group-hover-bg-white group-hover-text-main-600 tw-duration-300">
                                        03
                                    </h3>

                                </div>
                            </div>
                        </div>

                        <h4 class="d-block text-main-two-600 tw-mb-6 group-hover-text-main-600 tw-duration-300">
                            Development & Testing
                        </h4>

                        <p class="fw-semibold tw-text-base text-neutral-500">
                            We develop, integrate and test every component to
                            deliver secure, reliable and efficient software.
                        </p>

                    </div>

                    <img src="{{ asset('assets/images/icon/arrow-icon-1.png') }}"
                        alt="arrow"
                        class="position-absolute top-0 tw-end-0 tw-mt-5 tw-me--87-px animate__wobble__two d-xl-block d-none">

                </div>
            </div>

            <!-- Step 04 -->
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="tw-mt-90-px tw-media-me-0"
                    data-aos="fade-up" data-aos-duration="900" data-aos-delay="400">

                    <div class="text-center animation-item group group-item">

                        <div class="d-flex justify-content-center align-items-center">
                            <div class="tw-w-128-px tw-h-128-px bg-white rounded-circle d-flex align-items-center justify-content-center tw-mb-4 position-relative group-hover-bg-main-600 tw-duration-300">

                                <img src="{{ asset('assets/images/icon/work-process-about-icon4.png') }}"
                                    alt="Deployment and Support"
                                    class="animate__wobble tw-duration-300 group-hover-item-text-invert-white">

                                <div class="tw-w-12 tw-h-12 bg-white rounded-circle d-flex align-items-center justify-content-center position-absolute top-0 tw-end-0 group-hover-bg-main-600 tw-duration-300">

                                    <h3 class="fw-bold h6 tw-w-9 tw-h-9 bg-main-600 rounded-circle d-flex align-items-center justify-content-center text-white tw-text-xl group-hover-bg-white group-hover-text-main-600 tw-duration-300">
                                        04
                                    </h3>

                                </div>
                            </div>
                        </div>

                        <h4 class="d-block text-main-two-600 tw-mb-6 group-hover-text-main-600 tw-duration-300">
                            Deployment & Support
                        </h4>

                        <p class="fw-semibold tw-text-base text-neutral-500">
                            We deploy the solution, assist users and provide
                            ongoing maintenance and technical support.
                        </p>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========================= work process section end =========================== -->

        <!-- ========================= our team two section start ========================= -->
<section class="py-120">
    <div class="container max-w-1550-px">
        <div class="d-flex align-items-center tw-gap-4 justify-content-between flex-wrap tw-mb-12">
            <div class="max-w-480-px w-100" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                <div class="d-inline-flex align-items-center tw-gap-2 tw-py-2 tw-px-5 border-main-50 border rounded-pill tw-mb-5">
                    <span class="tw-w-205 tw-h-205 bg-main-600 rounded-circle"></span>
                    <h2 class="fw-bold h6 text-main-600">
                        Meet Our Team
                    </h2>
                </div>
                <h3 class="fw-bold text-main-two-600">
                    See Our IT Professional Staff For you
                </h3>
            </div>
            <a href="team" class="link-group d-inline-flex align-items-center group group-item">
                <span class="button-icon-one fw-bold bg-main-600 text-white tw-py-3 tw-px-4 tw-rounded-xl tw-text-xl group-hover-bg-black tw-duration-300">
                <i class="ph-bold ph-arrow-right"></i>
                </span>
                <h2 class="fw-bold h6 bg-main-600 text-white tw-py-4 tw-px-10 tw-rounded-xl group-hover-bg-black tw-duration-300">
                    See All Members
                </h2>
                <span class="button-icon-two fw-bold bg-main-600 text-white tw-py-3 tw-px-4 tw-rounded-xl tw-text-xl group-hover-bg-black tw-duration-300">
                <i class="ph-bold ph-arrow-right"></i>
                </span>
            </a>
        </div>
        <div class="row gy-4">
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="team-two-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                    <div class="position-relative tw-mb-7">
                        <span class="w-100 tw-p-205 border-neutral-300 border tw-rounded-xl">
                            <img src="{{ asset('assets/images/thumbs/Shital-Pratap-Dubey.jpg') }}" alt="img" class="w-100">
                        </span>
                        <div class="team-two-card-icon">
                            <ul class="d-flex align-items-center tw-gap-2 position-absolute translate-middle-x mx-auto tw-start-50 bottom-0 tw-start-0 tw-mb-7">
                                <li>
                                    <a href="https://www.facebook.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-bold ph-facebook-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.twitter.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-fill ph-twitter-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.youtube.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-fill ph-youtube-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.linkedin.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-bold ph-linkedin-logo"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-center">
                        <h3 class="h5">
                            <a href="team-details.html" class="fw-bold text-main-two-600 tw-mb-2">
                                Shital Pratap Dubey
                            </a>
                        </h3>
                        <span class="fw-medium tw-text-lg text-neutral-600">
                            CEO & Founder
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="team-two-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <div class="position-relative tw-mb-7">
                        <span class="w-100 tw-p-205 border-neutral-300 border tw-rounded-xl">
                            <img src="{{ asset('assets/images/thumbs/ansuk.jpg') }}" alt="img" class="w-100">
                        </span>
                        <div class="team-two-card-icon">
                            <ul class="d-flex align-items-center tw-gap-2 position-absolute translate-middle-x mx-auto tw-start-50 bottom-0 tw-start-0 tw-mb-7">
                                <li>
                                    <a href="https://www.facebook.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-bold ph-facebook-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.twitter.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-fill ph-twitter-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.youtube.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-fill ph-youtube-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.linkedin.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-bold ph-linkedin-logo"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-center">
                        <h3 class="h5">
                            <a href="team-details.html" class="fw-bold text-main-two-600 tw-mb-2">
                               Ansuk 
                            </a>
                        </h3>
                        <span class="fw-medium tw-text-lg text-neutral-600">
                          
                            Managing Director (MD )
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="team-two-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                    <div class="position-relative tw-mb-7">
                        <span class="w-100 tw-p-205 border-neutral-300 border tw-rounded-xl">
                            <img src="{{ asset('assets/images/thumbs/amit.png') }}" alt="img" class="w-100">
                        </span>
                        <div class="team-two-card-icon">
                            <ul class="d-flex align-items-center tw-gap-2 position-absolute translate-middle-x mx-auto tw-start-50 bottom-0 tw-start-0 tw-mb-7">
                                <li>
                                    <a href="https://www.facebook.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-bold ph-facebook-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.twitter.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-fill ph-twitter-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.youtube.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-fill ph-youtube-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.linkedin.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-bold ph-linkedin-logo"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-center">
                        <h3 class="h5">
                            <a href="team-details.html" class="fw-bold text-main-two-600 tw-mb-2">
                              Amit Thakur
                            </a>
                        </h3>
                        <span class="fw-medium tw-text-lg text-neutral-600">
                          Project Manager
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="team-two-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="350">
                    <div class="position-relative tw-mb-7">
                        <span class="w-100 tw-p-205 border-neutral-300 border tw-rounded-xl">
                            <img src="{{ asset('assets/images/thumbs/sunil.jpeg') }}" alt="img" class="w-100">
                        </span>
                        <div class="team-two-card-icon">
                            <ul class="d-flex align-items-center tw-gap-2 position-absolute translate-middle-x mx-auto tw-start-50 bottom-0 tw-start-0 tw-mb-7">
                                <li>
                                    <a href="https://www.facebook.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-bold ph-facebook-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.twitter.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-fill ph-twitter-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.youtube.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-fill ph-youtube-logo"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.linkedin.com/" class="tw-w-11 tw-h-11 bg-white tw-text-lg text-main-two-600 tw-rounded-md d-flex align-items-center justify-content-center hover-bg-main-600 hover-text-white tw-duration-300">
                                        <i class="ph-bold ph-linkedin-logo"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-center">
                        <h3 class="h5">
                            <a href="team-details.html" class="fw-bold text-main-two-600 tw-mb-2">
                              Sunil Sharma
                            </a>
                        </h3>
                        <span class="fw-medium tw-text-lg text-neutral-600">
                          Sr. Android Developer
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ========================= our team two section end ========================= -->

        <!-- =============================== company projects section start ============================ -->



<section class="py-120 company-projects-section">
    <div class="container max-w-1700-px">

        <!-- Section Heading -->
        <div class="d-flex align-items-center justify-content-center tw-mb-15">
            <div class="max-w-570-px w-100 text-center">

                <div class="d-inline-flex align-items-center tw-gap-2 tw-py-2 tw-px-5 border-main-100 border rounded-pill tw-mb-5">

                    <span class="section-dot"></span>

                    <h2 class="fw-bold h6 text-main-600 mb-0">
                        Our Railway Projects
                    </h2>
                </div>

                <h3 class="fw-bold text-main-two-600">
                    Delivering Smart Digital Solutions for Indian Railways
                </h3>

            </div>
        </div>

        <!-- Projects Slider -->
        <div class="swiper company-projects__slider">

            <div class="swiper-wrapper tw-mb-15">

                <!-- OBHS Project -->
                <div class="swiper-slide">
                    <div class="position-relative group-item">

                        <img
                            src="{{ asset('assets/images/projects/obhs-project.png') }}"
                            alt="OBHS Railway Housekeeping Project"
                            class="project-image">

                        <span class="project-overlay tw-bg-main-60 position-absolute top-0 tw-start-0 w-100 h-100 tw-invisible tw-opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-duration-300"></span>

                        <a href="{{ url('/projects') }}"
                           class="shadow__card tw-w-17 tw-h-17 bg-neutral-30 d-flex align-items-end justify-content-end position-absolute bottom-0 tw-end-0 tw-rounded-xl">

                            <span class="tw-w-15 tw-h-15 bg-white tw-rounded-xl tw-text-xl text-main-600 d-flex align-items-center justify-content-center border-main-200 border">
                                <i class="ph-bold ph-arrow-up-right"></i>
                            </span>
                        </a>

                        <div class="position-absolute top-0 tw-start-0 top-50 tw-start-50 translate-middle text-center tw-invisible tw-opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-duration-300">

                            <h4 class="tw-mb-4">
                                <a href="{{ url('/projects') }}" class="fw-bold text-white">
                                    OBHS Application
                                </a>
                            </h4>

                            <span class="fw-semibold text-white tw-text-base">
                                On Board Housekeeping Services
                            </span>
                        </div>

                    </div>
                </div>

                <!-- MCC Project -->
                <div class="swiper-slide">
                    <div class="position-relative group-item">

                        <img
                            src="{{ asset('assets/images/projects/mcc-project.png') }}"
                            alt="MCC Mechanized Coach Cleaning"
                            class="project-image">

                        <span class="project-overlay tw-bg-main-60 position-absolute top-0 tw-start-0 w-100 h-100 tw-invisible tw-opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-duration-300"></span>

                        <a href="{{ url('/projects') }}"
                           class="shadow__card tw-w-17 tw-h-17 bg-neutral-30 d-flex align-items-end justify-content-end position-absolute bottom-0 tw-end-0 tw-rounded-xl">

                            <span class="tw-w-15 tw-h-15 bg-white tw-rounded-xl tw-text-xl text-main-600 d-flex align-items-center justify-content-center border-main-200 border">
                                <i class="ph-bold ph-arrow-up-right"></i>
                            </span>
                        </a>

                        <div class="position-absolute top-0 tw-start-0 top-50 tw-start-50 translate-middle text-center tw-invisible tw-opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-duration-300">

                            <h4 class="tw-mb-4">
                                <a href="{{ url('/projects') }}" class="fw-bold text-white">
                                    MCC Application
                                </a>
                            </h4>

                            <span class="fw-semibold text-white tw-text-base">
                                Mechanized Coach Cleaning
                            </span>
                        </div>

                    </div>
                </div>

                <!-- SAC Project -->
                <div class="swiper-slide">
                    <div class="position-relative group-item">

                        <img
                            src="{{ asset('assets/images/projects/sac-project.jpg') }}"
                            alt="SAC Station Area Cleaning"
                            class="project-image">

                        <span class="project-overlay tw-bg-main-60 position-absolute top-0 tw-start-0 w-100 h-100 tw-rounded-xl tw-invisible tw-opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-duration-300"></span>

                        <a href="{{ url('/projects') }}"
                           class="shadow__card tw-w-17 tw-h-17 bg-neutral-30 d-flex align-items-end justify-content-end position-absolute bottom-0 tw-end-0 tw-rounded-xl">

                            <span class="tw-w-15 tw-h-15 bg-white tw-rounded-xl tw-text-xl text-main-600 d-flex align-items-center justify-content-center border-main-200 border">
                                <i class="ph-bold ph-arrow-up-right"></i>
                            </span>
                        </a>

                        <div class="position-absolute top-0 tw-start-0 top-50 tw-start-50 translate-middle text-center tw-invisible tw-opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-duration-300">

                            <h4 class="tw-mb-4">
                                <a href="{{ url('/projects') }}" class="fw-bold text-white">
                                    SAC Application
                                </a>
                            </h4>

                            <span class="fw-semibold text-white tw-text-base">
                                Station Area Cleaning
                            </span>
                        </div>

                    </div>
                </div>

                <!-- Railway Depot Project -->
                <div class="swiper-slide">
                    <div class="position-relative group-item">

                        <img
                            src="{{ asset('assets/images/projects/railway-depot.jpg') }}"
                            alt="Railway Depot Cleaning Project"
                            class="project-image">

                        <span class="project-overlay tw-bg-main-60 position-absolute top-0 tw-start-0 w-100 h-100 tw-rounded-xl tw-invisible tw-opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-duration-300"></span>

                        <a href="{{ url('/projects') }}"
                           class="shadow__card tw-w-17 tw-h-17 bg-neutral-30 d-flex align-items-end justify-content-end position-absolute bottom-0 tw-end-0 tw-rounded-xl">

                            <span class="tw-w-15 tw-h-15 bg-white tw-rounded-xl tw-text-xl text-main-600 d-flex align-items-center justify-content-center border-main-200 border">
                                <i class="ph-bold ph-arrow-up-right"></i>
                            </span>
                        </a>

                        <div class="position-absolute top-0 tw-start-0 top-50 tw-start-50 translate-middle text-center tw-invisible tw-opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-duration-300">

                            <h4 class="tw-mb-4">
                                <a href="{{ url('/projects') }}" class="fw-bold text-white">
                                    Depot Cleaning
                                </a>
                            </h4>

                            <span class="fw-semibold text-white tw-text-base">
                                Railway Depot Operations
                            </span>
                        </div>

                    </div>
                </div>

                <!-- Railway Operations Project -->
                <div class="swiper-slide">
                    <div class="position-relative group-item">

                        <img
                            src="{{ asset('assets/images/projects/railway-operations.jpg') }}"
                            alt="Railway Operations Digital Platform"
                            class="project-image">

                        <span class="project-overlay tw-bg-main-60 position-absolute top-0 tw-start-0 w-100 h-100 tw-rounded-xl tw-invisible tw-opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-duration-300"></span>

                        <a href="{{ url('/projects') }}"
                           class="shadow__card tw-w-17 tw-h-17 bg-neutral-30 d-flex align-items-end justify-content-end position-absolute bottom-0 tw-end-0 tw-rounded-xl">

                            <span class="tw-w-15 tw-h-15 bg-white tw-rounded-xl tw-text-xl text-main-600 d-flex align-items-center justify-content-center border-main-200 border">
                                <i class="ph-bold ph-arrow-up-right"></i>
                            </span>
                        </a>

                        <div class="position-absolute top-0 tw-start-0 top-50 tw-start-50 translate-middle text-center tw-invisible tw-opacity-0 group-hover-item-visible group-hover-item-opacity-1 tw-duration-300">

                            <h4 class="tw-mb-4">
                                <a href="{{ url('/projects') }}" class="fw-bold text-white">
                                    Railway Operations
                                </a>
                            </h4>

                            <span class="fw-semibold text-white tw-text-base">
                                Digital Monitoring & Analytics
                            </span>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Slider Pagination -->
            <div class="swiper-pagination"></div>

        </div>
    </div>
</section>


<!-- =============================== company projects section end ============================ -->

        <!-- ========================== testimonial section start ========================== -->

<section class="py-120">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-7">
                <div class="">
                    <div class="d-inline-flex align-items-center tw-gap-2 tw-py-2 tw-px-5 border-main-100 border rounded-pill tw-mb-5">
                        <span class="tw-w-205 tw-h-205 bg-main-600 rounded-circle"></span>
                        <h2 class="fw-bold h6 text-main-600">
                            Testimonials
                        </h2>
                    </div>
                    <h3 class="fw-bold text-main-two-600 tw-mb-13">
                        What Our Clients Say About Us
                    </h3>
                    <div class="d-flex align-items-start tw-gap-6 flex-wrap">
                        <span class="text-main-600 tw-text-70-px">
                            <i class="ph-fill ph-quotes"></i>
                        </span>
                        <div class="tw-max-w-600-px">
                            <div class="swiper testimonial-about__slider">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="">
                                            <ul class="d-flex align-items-center tw-gap-1 tw-mb-4">
                                                <li class="tw-text-xl text-warning-500">
                                                    <i class="ph-fill ph-star"></i>
                                                </li>
                                                <li class="tw-text-xl text-warning-500">
                                                    <i class="ph-fill ph-star"></i>
                                                </li>
                                                <li class="tw-text-xl text-warning-500">
                                                    <i class="ph-fill ph-star"></i>
                                                </li>
                                                <li class="tw-text-xl text-warning-500">
                                                    <i class="ph-fill ph-star"></i>
                                                </li>
                                                <li class="tw-text-xl text-warning-500">
                                                    <i class="ph-fill ph-star"></i>
                                                </li>
                                            </ul>
                                            <p class="fw-semibold tw-text-xl text-main-two-600 fst-italic tw-mb-13">
                                                We have been using Softmech's application for over 3 years. It has been working reliably, and their support team has been excellent. Their solution has helped improve our railway operations.
                                            </p>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between tw-gap-3 flex-wrap">
                                            <div>
                                                <h3 class="fw-bold text-main-two-600 h5 tw-mb-3">
                                                    Manish Verma
                                                </h3>
                                                <span class="fw-semibold tw-text-base">
                                                    DLT Depot
                                                </span>
                                            </div>
                                            <span class="tw-w-280-px tw-h-px bg-neutral-300 d-xxl-block d-none"></span>
                                            <div class="d-flex align-items-center tw-gap-3 flex-wrap">
                                                <button type="button" id="swiper-about-button-prev" class="tw-w-16 tw-h-16 border-neutral-200 border rounded-circle bg-white d-flex align-items-center justify-content-center text-main-two-600 tw-text-6 hover-bg-main-600 hover-text-white tw-duration-300">
                                                    <i class="ph-bold ph-arrow-left"></i>
                                                </button>
                                                <button type="button" id="swiper-about-button-next" class="tw-w-16 tw-h-16 border-neutral-200 border rounded-circle bg-white d-flex align-items-center justify-content-center text-main-two-600 tw-text-6 hover-bg-main-600 hover-text-white tw-duration-300">
                                                    <i class="ph-bold ph-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="">
                                            <ul class="d-flex align-items-center tw-gap-1 tw-mb-4">
                                                <li class="tw-text-xl text-warning-500">
                                                    <i class="ph-fill ph-star"></i>
                                                </li>
                                                <li class="tw-text-xl text-warning-500">
                                                    <i class="ph-fill ph-star"></i>
                                                </li>
                                                <li class="tw-text-xl text-warning-500">
                                                    <i class="ph-fill ph-star"></i>
                                                </li>
                                                <li class="tw-text-xl text-warning-500">
                                                    <i class="ph-fill ph-star"></i>
                                                </li>
                                                <li class="tw-text-xl text-warning-500">
                                                    <i class="ph-fill ph-star"></i>
                                                </li>
                                            </ul>
                                            <p class="fw-semibold tw-text-xl text-main-two-600 fst-italic tw-mb-13">
                                                Softmech provides reliable and innovative software solutions. Their professional team understands operational requirements and is committed to quality service and timely support.
                                            </p>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between tw-gap-3 flex-wrap">
                                            <div>
                                                <h3 class="fw-bold text-main-two-600 h5 tw-mb-3">
                                                    Vivek Agrahari
                                                </h3>
                                                <span class="fw-semibold tw-text-base">
                                                    Railway Contractor
                                                </span>
                                            </div>
                                            <span class="tw-w-280-px tw-h-px bg-neutral-300 d-xxl-block d-none"></span>
                                            <div class="d-flex align-items-center tw-gap-3 flex-wrap">
                                                <button type="button" id="swiper-about-two-button-prev" class="tw-w-16 tw-h-16 border-neutral-200 border rounded-circle bg-white d-flex align-items-center justify-content-center text-main-two-600 tw-text-6 hover-bg-main-600 hover-text-white tw-duration-300">
                                                    <i class="ph-bold ph-arrow-left"></i>
                                                </button>
                                                <button type="button" id="swiper-about-two-button-next" class="tw-w-16 tw-h-16 border-neutral-200 border rounded-circle bg-white d-flex align-items-center justify-content-center text-main-two-600 tw-text-6 hover-bg-main-600 hover-text-white tw-duration-300">
                                                    <i class="ph-bold ph-arrow-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="position-relative">
                    <span class="d-flex align-items-center justify-content-end">
                        <img src="{{ asset('assets/images/thumbs/testimonial-about-img1.png') }}" alt="img" class="tw-w-media-100">
                    </span>
                    <div class="tw-py-9 tw-px-8 bg-main-600 tw-rounded-lg text-center position-absolute bottom-0 tw-start-0 tw-mb--22-px">
                        <h3 class="fw-bold text-white tw-mb-2">
                           600+
                        </h3>
                        <span class="fw-semibold tw-text-base text-white tw-mb-3">
                            Customer Reviews
                        </span>
                        <ul class="d-flex align-items-center tw-gap-1 tw-mb-3 justify-content-center">
                            <li class="tw-text-xl text-warning-500">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="tw-text-xl text-warning-500">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="tw-text-xl text-warning-500">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="tw-text-xl text-warning-500">
                                <i class="ph-fill ph-star"></i>
                            </li>
                            <li class="tw-text-xl text-warning-500">
                                <i class="ph-fill ph-star"></i>
                            </li>
                        </ul>
                        <span class="fw-semibold tw-text-base text-white">
                            Average Rating
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================== testimonial section end ========================== -->

        <!-- ========================== brand slider section start ============================ -->




<!-- ========================== brand slider section end ============================ -->

@endsection
