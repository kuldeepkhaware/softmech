@extends('layouts.app')

@section('title', 'Vision & Mission | Softmech Solutions')

@section('content')

<!-- ==================== Breadcrumb Start Here ==================== -->
<section style="background-image: url('{{ asset('assets/images/bg/breadcrunb-bg-img.png') }}');" class="bg-img">
    <div class="breadcrumb pb-120 pt-274">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div>
                        <h2 class="text-center tw-mb-4 tw-text-78-px text-white">Vision &amp; Mission</h2>
                        <ul class="d-flex align-items-center justify-content-center tw-gap-4">
                            <li><a href="{{ url('/') }}" class="text-white hover--translate-y-1 hover-underline"><i class="las la-home"></i> Home</a></li>
                            <li><i class="ph ph-caret-right text-white"></i></li>
                            <li><span class="text-white">Vision &amp; Mission</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==================== Breadcrumb End Here ==================== -->

<!-- ============================= Vision & Mission Section Start =========================== -->
<section class="py-120">
    <div class="container">
        <div class="bg-neutral-30 tw-rounded-lg tw-p-6 tw-mb-17">
            <div class="row align-items-center gy-4">
                <div class="col-lg-2 col-md-3 text-center">
                    <span class="tw-w-32 tw-h-32 bg-white rounded-circle d-inline-flex align-items-center justify-content-center tw-text-6xl text-main-two-600">
                        <i class="ph ph-eye"></i>
                    </span>
                </div>
                <div class="col-lg-10 col-md-9">
                    <span class="fw-semibold text-black text-main-two-600 tw-mb-4">Our Vision</span>
                    <h2 class="fw-semibold text-main-two-600 tw-text-36-px tw-mb-5">Building a Smarter and Connected Future</h2>
                    <p class="fw-medium tw-text-base text-neutral-600 tw-mb-0">
                        To be a trusted technology partner delivering innovative, reliable and scalable digital solutions that help organizations improve efficiency, transparency and service quality. We envision a future where technology makes complex operations simpler, smarter and more accessible.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-neutral-30 tw-rounded-lg tw-p-6 tw-mb-17">
            <div class="row align-items-center gy-4">
                <div class="col-lg-2 col-md-3 text-center">
                    <span class="tw-w-32 tw-h-32 bg-white rounded-circle d-inline-flex align-items-center justify-content-center tw-text-6xl text-main-two-600">
                        <i class="ph ph-target"></i>
                    </span>
                </div>
                <div class="col-lg-10 col-md-9">
                    <span class="fw-semibold text-black text-main-two-600 tw-mb-4">Our Mission</span>
                    <h2 class="fw-semibold text-main-two-600 tw-text-36-px tw-mb-5">Delivering Technology That Creates Impact</h2>
                    <p class="fw-medium tw-text-base text-neutral-600 tw-mb-0">
                        Our mission is to develop customer-focused software and technology solutions through continuous innovation, domain knowledge and dependable support. We aim to empower businesses and institutions with tools that streamline workflows, strengthen accountability and deliver measurable value.
                    </p>
                </div>
            </div>
        </div>

        <div class="row gy-5">
            <div class="col-md-6">
                <h2 class="fw-bold h5 text-main-two-600 tw-mb-6">Our Commitment</h2>
                <p class="fw-normal tw-text-base text-neutral-600 tw-mb-6">
                    We are committed to understanding our clients’ operational needs and translating them into practical, secure and scalable technology solutions.
                </p>
                <p class="fw-normal tw-text-base text-neutral-600 tw-mb-6">
                    Through collaboration, quality-focused development and responsive support, we work to build long-term relationships and contribute to our clients’ success.
                </p>
            </div>
            <div class="col-md-6">
                <div class="tw-mb-5" data-aos="fade-up" data-aos-duration="900" data-aos-delay="150">
                    <h3 class="text-xl h6 fw-bold tw-mb-3 d-block text-heading text-capitalize cursor-small">Innovation &amp; Improvement</h3>
                    <div class="progress-container style-yellow" data-percentage="90"><div class="progress active"></div><div class="percentage active cursor-small">0%</div></div>
                </div>
                <div class="tw-mb-5" data-aos="fade-up" data-aos-duration="900" data-aos-delay="250">
                    <h3 class="text-xl h6 fw-bold tw-mb-3 d-block text-heading text-capitalize cursor-small">Customer Focus</h3>
                    <div class="progress-container style-yellow" data-percentage="95"><div class="progress active"></div><div class="percentage active cursor-small">0%</div></div>
                </div>
                <div class="tw-mb-5" data-aos="fade-up" data-aos-duration="900" data-aos-delay="350">
                    <h3 class="text-xl h6 fw-bold tw-mb-3 d-block text-heading text-capitalize cursor-small">Quality &amp; Reliability</h3>
                    <div class="progress-container style-yellow" data-percentage="92"><div class="progress active"></div><div class="percentage active cursor-small">0%</div></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ============================= Vision & Mission Section End =========================== -->

@endsection
