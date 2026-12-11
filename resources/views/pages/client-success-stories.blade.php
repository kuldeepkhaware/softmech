@extends('layouts.app')

@section('content')
<!-- ======================== New Three Testimonials section start ================================= -->
<section class="new-three-testimonials py-120 overflow-hidden">
    <div class="container">
        <div class="max-w-600-px mx-auto text-center tw-mb-16">
            <div
                class="sub-heading tw-py-2 tw-ps-3 tw-pe-6 rounded-pill bg-brand-one border border-brand-40 d-inline-flex align-items-center tw-gap-3 tw-mb-4">
                <span
                    class="bg-brand-light rounded-pill tw-py-105 tw-px-3 d-inline-flex align-items-center tw-gap-2 text-white tw-text-lg fw-semibold flex-shrink-0">
                    <span class="d-flex tw-text-xl">
                        <i class="ph ph-question"></i>
                    </span>
                    <span class="">Testimonial</span>
                </span>
                <p class="text-white tw-text-lg fw-semibold text-start">Client Testimonials</p>
            </div>
            <div class="">
                <h2 class="display-5 text-white fw-semibold text-reveal tw-leading-75">
                    What Our Clients Say
                </h2>
            </div>
            <p class="tw-mt-6 text-white tw-text-lg">We value the trust our clients place in Softmech Solutions and the railway technology solutions we deliver.</p>
        </div>
    </div>


    <div class="left-right-overlay position-relative z-1">

        <!-- First Slider start -->
        <div class="swiper new-three-testimonials-one">
            <div class="swiper-wrapper transition-timing-linear">
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img1.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Rajesh Kumar</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">New Delhi Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“The system has made daily depot operations easier to monitor. Our team can track cleaning activities and review updates from one place.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img2.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Amit Sharma</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">Hazrat Nizamuddin Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“Attendance tracking and staff monitoring have become more organised. The application helps us maintain better visibility across shifts.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img3.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Vikram Singh</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">Anand Vihar Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“The digital reporting process saves time and reduces manual follow-ups. Our supervisors can review work progress more efficiently.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img4.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Sanjay Verma</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">Mumbai Central Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“We can now monitor cleaning tasks and address pending activities faster. The dashboard gives our team a clearer view of operations.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img5.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Rahul Mishra</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">Howrah Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“The application has improved coordination between field staff and supervisors. Updates are easier to record and verify during operations.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img6.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Deepak Yadav</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">Sealdah Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“Online feedback and service records help us identify issues quickly. It has made our review process more structured.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- First Slider end -->
        
        <!-- Second Slider start -->
        <div class="swiper new-three-testimonials-two tw-mt-6">
            <div class="swiper-wrapper transition-timing-linear">
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img1.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Anil Gupta</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">Chennai Central Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“The platform keeps operational information organised and accessible. Our team spends less time managing registers and compiling updates.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img2.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Suresh Patel</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">Bengaluru Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“Geotagged attendance and activity records provide better transparency. It is easier for us to review field-level work.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img3.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Manoj Tiwari</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">Lucknow Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“The reporting features help us follow daily tasks and check completion status. This has improved our overall monitoring process.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img4.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Rohit Chauhan</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">Jaipur Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“Having key operational details in one system makes coordination simpler. Our team can access updates without repeated manual communication.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img5.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Pradeep Kumar</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">Ahmedabad Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“The application supports timely reporting and better follow-up on service activities. It has brought more structure to our daily workflow.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div
                        class="new-three-testimonials__item hover-cursor-light-item tw-p-8 tw-rounded-xl bg-brand-two border border-white-20 hover-border-brand-secondary tw-duration-500 position-relative z-1">
                        <img src="{{ asset('assets/images/bg/new-three-testimonials-card-bg.png') }}" alt="Shape"
                            class="position-absolute top-0 start-0 z-n1 w-100 h-100">

                        <div class="d-flex align-items-center justify-content-between tw-gap-4">
                            <div class="d-flex align-items-center tw-gap-4 flex-grow-1">
                                <span
                                    class="tw-w-74-px tw-h-74-px rounded-circle overflow-hidden border border-white-20">
                                    <img src="{{ asset('assets/images/thumbs/new-three-client-img6.png') }}" alt="Image"
                                        class="w-100 h-100 object-fit-cover">
                                </span>
                                <div class="">
                                    <h2 class="h4 text-white">Nitin Joshi</h2>
                                    <span class="text-new-neutral-40 tw-mt-05">Pune Coaching Depot</span>
                                </div>
                            </div>
                            <span class="opacity-25 flex-shrink-0">
                                <img src="{{ asset('assets/images/icon/quote-three-icon.png') }}" alt="Quote Icon">
                            </span>
                        </div>
                        <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                        <div class="">
                            <div class="d-flex tw-gap-105">
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star"></i>
                                </span>
                                <span class="tw-text-2xl text-brand-secondary d-flex">
                                    <i class="ph-fill ph-star-half"></i>
                                </span>
                            </div>
                            <p class="tw-text-xl text-white tw-mt-4">“The system provides useful visibility into staff attendance and cleaning progress. It helps our supervisors manage activities more effectively.”</p>
                            <span class="d-block border-top border-white-20 tw-h-px w-100 tw-my-8"></span>
                            <div class="d-flex align-items-center justify-content-between tw-gap-4">
                                <span class="text-white tw-text-lg"> Feedback Date </span>
                                <span class="">
                                    <img src="{{ asset('assets/images/thumbs/r1.png') }}" alt="Image">
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- Second Slider end -->

    </div>

    <!-- bottom Contact -->
    <div class="container">
        <div class="tw-mt-10 d-flex align-items-center justify-content-between flex-wrap tw-gap-6">
            <div class="">
                <a href="{{ url('/contact') }}"
                    class="link-group style-two d-inline-flex align-items-center gap-2 gap-0 group group-item bg-main-600 text-white tw-p-2 rounded-pill group-hover-bg-white overflow-hidden">
                    <span
                        class="button-icon-two bg-white text-brand tw-w-9 tw-h-9 rounded-circle d-flex justify-content-center align-items-center tw-duration-500">
                        <i class="ph-bold ph-arrow-right"></i>
                    </span>
                    <span class="fw-bold h6 tw-duration-500 text-white">
                        Get In Touch
                    </span>
                    <span
                        class="button-icon-one bg-white text-brand tw-w-9 tw-h-9 rounded-circle d-flex justify-content-center align-items-center tw-duration-500">
                        <i class="ph-bold ph-arrow-right"></i>
                    </span>
                </a>
            </div>
            <div class="d-flex align-items-center tw-gap-5">
                <div class="d-inline-flex align-items-center pointer-events-auto">
                    <div
                        class="pointer-events-auto tw-w-13 tw-h-13 rounded-circle overflow-hidden tw-rounded-xl tw-duration-300 hover-scale-14 tw-hover-z-4 position-relative border border-black z-0">
                        <img src="{{ asset('assets/images/thumbs/new-three-client-img2.png') }}" alt="Client Image"
                            class="w-100 h-100 object-fit-cover">
                    </div>
                    <div
                        class="pointer-events-auto tw-w-13 tw-h-13 rounded-circle overflow-hidden tw-duration-300 hover-scale-14 tw-hover-z-4 position-relative border border-black tw--ms-18-px z-1">
                        <img src="{{ asset('assets/images/thumbs/new-three-client-img3.png') }}" alt="Client Image"
                            class="w-100 h-100 object-fit-cover">
                    </div>
                    <div
                        class="pointer-events-auto tw-w-13 tw-h-13 rounded-circle overflow-hidden tw-duration-300 hover-scale-14 tw-hover-z-4 position-relative border border-black tw--ms-18-px z-1">
                        <img src="{{ asset('assets/images/thumbs/new-three-client-img6.png') }}" alt="Client Image"
                            class="w-100 h-100 object-fit-cover">
                    </div>
                    <div
                        class="pointer-events-auto tw-w-13 tw-h-13 rounded-circle overflow-hidden border border-black tw-duration-300 hover-scale-14 tw-hover-z-4 position-relative tw--ms-18-px z-1 bg-brand text-white d-flex justify-content-center align-items-center">
                        <i class="ph-bold ph-plus"></i>
                    </div>
                </div>
                <div>
                    <div class="d-inline-flex tw-gap-1">
                        <span class="tw-text-2xl text-brand-secondary d-flex">
                            <i class="ph-fill ph-star"></i>
                        </span>
                        <span class="tw-text-2xl text-brand-secondary d-flex">
                            <i class="ph-fill ph-star"></i>
                        </span>
                        <span class="tw-text-2xl text-brand-secondary d-flex">
                            <i class="ph-fill ph-star"></i>
                        </span>
                        <span class="tw-text-2xl text-brand-secondary d-flex">
                            <i class="ph-fill ph-star"></i>
                        </span>
                        <span class="tw-text-2xl text-brand-secondary d-flex">
                            <i class="ph-fill ph-star-half"></i>
                        </span>
                    </div>
                    <p class="text-white">Client Feedback</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ======================== New Three Testimonials section end ================================= -->
@endsection
