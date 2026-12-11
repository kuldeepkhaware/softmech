@extends('layouts.app')

@section('title', 'Blog & Insights | Softmech Solutions')

@section('content')

<section class="bg-img" style="background-image: url('{{ asset('assets/images/bg/breadcrunb-bg-img.png') }}');">
<div class="breadcrumb pb-120 pt-274">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-8">
<div>
<h2 class="text-center tw-mb-4 tw-text-78-px text-white"> Blog</h2>
<ul class="d-flex align-items-center justify-content-center tw-gap-4">
<li><a class="text-white hover--translate-y-1 hover-underline" href="{{ url('/') }}"> <i class="las la-home"></i> Home</a> </li>
<li><i class="ph ph-caret-right text-white"></i></li>
<li> <span class="text-white"> Blog </span> </li>
</ul>
</div>
</div>
</div>
</div>
</div>
</section>

<section class="py-120">
<div class="container">
<div class="row gy-4">
<div class="col-lg-8">
<div class="tw-shadow-five tw-rounded-xl tw-mb-5">
<div class="w-100 tw-mb-205">
<img alt="img" class="w-100" src="{{ asset('assets/images/thumbs/blog-inner-img1.png') }}"/>
</div>
<div class="tw-py-10 tw-px-8">
<div class="d-flex align-items-center tw-gap-5 flex-wrap tw-mb-5">
<div class="d-flex align-items-center tw-gap-2">
<span class="tw-text-lg text-main-600">
<i class="ph-fill ph-user-plus"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-500">
                                    Admin
                                </span>
</div>
<div class="d-flex align-items-center tw-gap-2">
<span class="tw-text-lg text-main-600">
<i class="ph-fill ph-calculator"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-500">
                                    July /07/2026
                                </span>
</div>
</div>
<a class="fw-bold h4 text-main-two-600 tw-text-42-px tw-mb-5" href="{{ url('blog-details') }}">
                            How Digital Solutions Are Transforming Railway Housekeeping Operations
                        </a>
<p class="fw-medium tw-text-base text-neutral-500 tw-mb-5">
                            Explore updates, insights and practical perspectives on railway technology, digital operations, workforce management and software solutions.
                        </p>
<h3 class="h6">
<a class="fw-bold text-main-two-600 d-flex align-items-center tw-gap-205 hover-underline tw-duration-300" href="{{ url('blog-details') }}">
                                Read More
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</h3>
</div>
</div>
<div class="tw-shadow-five tw-rounded-xl tw-mb-5">
<div class="w-100 tw-mb-205">
<img alt="img" class="w-100" src="{{ asset('assets/images/thumbs/blog-inner-img2.png') }}"/>
</div>
<div class="tw-py-10 tw-px-8">
<div class="d-flex align-items-center tw-gap-5 flex-wrap tw-mb-5">
<div class="d-flex align-items-center tw-gap-2">
<span class="tw-text-lg text-main-600">
<i class="ph-fill ph-user-plus"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-500">
                                    Admin
                                </span>
</div>
<div class="d-flex align-items-center tw-gap-2">
<span class="tw-text-lg text-main-600">
<i class="ph-fill ph-calculator"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-500">
                                    July /07/2026
                                </span>
</div>
</div>
<a class="fw-bold h4 text-main-two-600 tw-text-42-px tw-mb-5" href="{{ url('blog-details') }}">
                            The Role of Technology in Modern Station Cleaning Management
                        </a>
<p class="fw-medium tw-text-base text-neutral-500 tw-mb-5">
                            Explore updates, insights and practical perspectives on railway technology, digital operations, workforce management and software solutions.
                        </p>
<h3 class="h6">
<a class="fw-bold text-main-two-600 d-flex align-items-center tw-gap-205 hover-underline tw-duration-300" href="{{ url('blog-details') }}">
                                Read More
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</h3>
</div>
</div>
<div class="tw-shadow-five tw-rounded-xl tw-mb-5">
<div class="w-100 tw-mb-205">
<img alt="img" class="w-100" src="{{ asset('assets/images/thumbs/blog-inner-img3.png') }}"/>
</div>
<div class="tw-py-10 tw-px-8">
<div class="d-flex align-items-center tw-gap-5 flex-wrap tw-mb-5">
<div class="d-flex align-items-center tw-gap-2">
<span class="tw-text-lg text-main-600">
<i class="ph-fill ph-user-plus"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-500">
                                    Admin
                                </span>
</div>
<div class="d-flex align-items-center tw-gap-2">
<span class="tw-text-lg text-main-600">
<i class="ph-fill ph-calculator"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-500">
                                    July /07/2026
                                </span>
</div>
</div>
<a class="fw-bold h4 text-main-two-600 tw-text-42-px tw-mb-5" href="{{ url('blog-details') }}">
                            MCC Sustainable Success Using Smart &amp; Forward-Thinking Digital Ideas.
                        </a>
<p class="fw-medium tw-text-base text-neutral-500 tw-mb-5">
                            Explore updates, insights and practical perspectives on railway technology, digital operations, workforce management and software solutions.
                        </p>
<h3 class="h6">
<a class="fw-bold text-main-two-600 d-flex align-items-center tw-gap-205 hover-underline tw-duration-300" href="{{ url('blog-details') }}">
                                Read More
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</h3>
</div>
</div>
<div class="tw-shadow-five tw-rounded-xl tw-mb-5">
<div class="w-100 tw-mb-205">
<img alt="img" class="w-100" src="{{ asset('assets/images/thumbs/blog-inner-img4.png') }}"/>
</div>
<div class="tw-py-10 tw-px-8">
<div class="d-flex align-items-center tw-gap-5 flex-wrap tw-mb-5">
<div class="d-flex align-items-center tw-gap-2">
<span class="tw-text-lg text-main-600">
<i class="ph-fill ph-user-plus"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-500">
                                    Admin
                                </span>
</div>
<div class="d-flex align-items-center tw-gap-2">
<span class="tw-text-lg text-main-600">
<i class="ph-fill ph-calculator"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-500">
                                    July /07/2026
                                </span>
</div>
</div>
<a class="fw-bold h4 text-main-two-600 tw-text-42-px tw-mb-5" href="{{ url('blog-details') }}">
                            Why Real-Time Monitoring Matters in Railway Cleaning Services
                        </a>
<p class="fw-medium tw-text-base text-neutral-500 tw-mb-5">
                            Explore updates, insights and practical perspectives on railway technology, digital operations, workforce management and software solutions.
                        </p>
<h3 class="h6">
<a class="fw-bold text-main-two-600 d-flex align-items-center tw-gap-205 hover-underline tw-duration-300" href="{{ url('blog-details') }}">
                                Read More
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</h3>
</div>
</div>
<div class="tw-shadow-five tw-rounded-xl">
<div class="w-100 tw-mb-205">
<img alt="img" class="w-100" src="{{ asset('assets/images/thumbs/blog-inner-img5.png') }}"/>
</div>
<div class="tw-py-10 tw-px-8">
<div class="d-flex align-items-center tw-gap-5 flex-wrap tw-mb-5">
<div class="d-flex align-items-center tw-gap-2">
<span class="tw-text-lg text-main-600">
<i class="ph-fill ph-user-plus"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-500">
                                    Admin
                                </span>
</div>
<div class="d-flex align-items-center tw-gap-2">
<span class="tw-text-lg text-main-600">
<i class="ph-fill ph-calculator"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-500">
                                    July /07/2026
                                </span>
</div>
</div>
<a class="fw-bold h4 text-main-two-600 tw-text-42-px tw-mb-5" href="{{ url('blog-details') }}">
                            Building Smarter Railway Operations Through Digital Innovation
                        </a>
<p class="fw-medium tw-text-base text-neutral-500 tw-mb-5">
                            Explore updates, insights and practical perspectives on railway technology, digital operations, workforce management and software solutions.
                        </p>
<h3 class="h6">
<a class="fw-bold text-main-two-600 d-flex align-items-center tw-gap-205 hover-underline tw-duration-300" href="{{ url('blog-details') }}">
                                Read More
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</h3>
</div>
</div>
</div>
<div class="col-lg-4">
<div class="bg-neutral-20 tw-rounded-md tw-py-10 tw-px-7 tw-mb-6">
<form action="#">
<h2 class="tw-mb-6 h4">
<label class="tw-text-36-px fw-bold text-main-two-600">
                                Search
                            </label>
</h2>
<div class="position-relative">
<input class="fw-semibold tw-text-base text-neutral-600 tw-py-4 tw-ps-4 tw-pe-8 bg-white tw-rounded-lg w-100 border-0 focus-border-green-600 focus-ring" id="search" placeholder="Search" type="text"/>
<button class="tw-text-base text-neutral-600 position-absolute top-0 tw-end-0 top-50 translate-middle-y tw-me-3" type="submit">
<i class="ph-bold ph-magnifying-glass"></i>
</button>
</div>
</form>
</div>
<div class="bg-neutral-20 tw-rounded-md tw-py-10 tw-px-7 tw-mb-6">
<h2 class="tw-text-36-px fw-bold text-main-two-600 tw-mb-10">
                        Our Services
                    </h2>
<ul>
<li class="tw-mb-5">
<a class="fw-semibold tw-text-base text-neutral-600 d-flex align-items-center tw-gap-3 justify-content-between tw-py-5 tw-px-5 bg-white tw-rounded-lg hover-bg-main-600 hover-text-white tw-duration-300 w-100" href="{{ url('blog-details') }}">
                                Railway Digital India Solutions
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</li>
<li class="tw-mb-5">
<a class="fw-semibold tw-text-base text-neutral-600 d-flex align-items-center tw-gap-3 justify-content-between tw-py-5 tw-px-5 bg-white tw-rounded-lg hover-bg-main-600 hover-text-white tw-duration-300 w-100" href="{{ url('blog-details') }}">
                                OBHS Management System
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</li>
<li class="tw-mb-5">
<a class="fw-semibold tw-text-base text-neutral-600 d-flex align-items-center tw-gap-3 justify-content-between tw-py-5 tw-px-5 bg-white tw-rounded-lg hover-bg-main-600 hover-text-white tw-duration-300 w-100" href="{{ url('blog-details') }}">
                                MCC & Station Cleaning
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</li>
<li class="tw-mb-5">
<a class="fw-semibold tw-text-base text-neutral-600 d-flex align-items-center tw-gap-3 justify-content-between tw-py-5 tw-px-5 bg-white tw-rounded-lg hover-bg-main-600 hover-text-white tw-duration-300 w-100" href="{{ url('blog-details') }}">
                                Website &amp; Mobile App
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</li>
<li class="tw-mb-5">
<a class="fw-semibold tw-text-base text-neutral-600 d-flex align-items-center tw-gap-3 justify-content-between tw-py-5 tw-px-5 bg-white tw-rounded-lg hover-bg-main-600 hover-text-white tw-duration-300 w-100" href="{{ url('blog-details') }}">
                                Digital Attendance Systems
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</li>
<li class="tw-mb-5">
<a class="fw-semibold tw-text-base text-neutral-600 d-flex align-items-center tw-gap-3 justify-content-between tw-py-5 tw-px-5 bg-white tw-rounded-lg hover-bg-main-600 hover-text-white tw-duration-300 w-100" href="{{ url('blog-details') }}">
                                Digital India Development
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</li>
<li class="tw-mb-5">
<a class="fw-semibold tw-text-base text-neutral-600 d-flex align-items-center tw-gap-3 justify-content-between tw-py-5 tw-px-5 bg-white tw-rounded-lg hover-bg-main-600 hover-text-white tw-duration-300 w-100" href="{{ url('blog-details') }}">
                                OBHS &amp; Analytics Services
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</li>
<li class="tw-mb-5">
<a class="fw-semibold tw-text-base text-neutral-600 d-flex align-items-center tw-gap-3 justify-content-between tw-py-5 tw-px-5 bg-white tw-rounded-lg hover-bg-main-600 hover-text-white tw-duration-300 w-100" href="{{ url('blog-details') }}">
                                IT Consulting &amp; Strategy
                                <span>
<i class="ph-bold ph-arrow-right"></i>
</span>
</a>
</li>
</ul>
</div>
<div class="bg-neutral-20 tw-rounded-md tw-py-10 tw-px-7 tw-mb-6">
<h2 class="tw-text-36-px fw-bold text-main-two-600 tw-mb-10">
                        Tags
                    </h2>
<div class="d-flex align-items-center tw-gap-2 flex-wrap justify-content-center">
<a class="tw-p-5 bg-white hover-bg-main-600 hover-text-white tw-duration-300 tw-rounded-lg fw-semibold tw-text-base text-neutral-600" href="{{ url('blog-details') }}">
                            Railways
                        </a>
<a class="tw-p-5 bg-white hover-bg-main-600 hover-text-white tw-duration-300 tw-rounded-lg fw-semibold tw-text-base text-neutral-600" href="{{ url('blog-details') }}">
                            OBHS
                        </a>
<a class="tw-p-5 bg-white hover-bg-main-600 hover-text-white tw-duration-300 tw-rounded-lg fw-semibold tw-text-base text-neutral-600" href="{{ url('blog-details') }}">
                            MCC
                        </a>
<a class="tw-p-5 bg-white hover-bg-main-600 hover-text-white tw-duration-300 tw-rounded-lg fw-semibold tw-text-base text-neutral-600" href="{{ url('blog-details') }}">
                            SAC
                        </a>
<a class="tw-p-5 bg-white hover-bg-main-600 hover-text-white tw-duration-300 tw-rounded-lg fw-semibold tw-text-base text-neutral-600" href="{{ url('blog-details') }}">
                            Technology
                        </a>
<a class="tw-p-5 bg-white hover-bg-main-600 hover-text-white tw-duration-300 tw-rounded-lg fw-semibold tw-text-base text-neutral-600" href="{{ url('blog-details') }}">
                            Attendance
                        </a>
<a class="tw-p-5 bg-white hover-bg-main-600 hover-text-white tw-duration-300 tw-rounded-lg fw-semibold tw-text-base text-neutral-600" href="{{ url('blog-details') }}">
                            Digital India
                        </a>
</div>
</div>
<div class="bg-neutral-20 tw-rounded-md tw-py-10 tw-px-7 tw-mb-6">
<h2 class="tw-text-36-px fw-bold text-main-two-600 tw-mb-10">
                        Recent Post
                    </h2>
<div class="d-flex align-items-center tw-gap-4 flex-wrap tw-mb-7">
<span>
<img alt="img" src="{{ asset('assets/images/thumbs/blog-inner-img6.png') }}"/>
</span>
<div class="max-w-260-px">
<div class="d-flex align-items-center tw-gap-3 tw-mb-3">
<span class="tw-text-base text-main-600">
<i class="ph-fill ph-calculator"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-600">
                                    July /07/2025
                                </span>
</div>
<h3 class="h6">
<a class="fw-bold text-main-two-600 hover-text-main-600" href="{{ url('blog-details') }}">
                                    Amplify your inspiring ideas today to build your future success.
                                </a>
</h3>
</div>
</div>
<div class="d-flex align-items-center tw-gap-4 flex-wrap tw-mb-7">
<span>
<img alt="img" src="{{ asset('assets/images/thumbs/blog-inner-img7.png') }}"/>
</span>
<div class="max-w-260-px">
<div class="d-flex align-items-center tw-gap-3 tw-mb-3">
<span class="tw-text-base text-main-600">
<i class="ph-fill ph-calculator"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-600">
                                    July /07/2025
                                </span>
</div>
<h3 class="h6">
<a class="fw-bold text-main-two-600 hover-text-main-600" href="{{ url('blog-details') }}">
                                    The Role of Technology in Modern Station Cleaning Management
                                </a>
</h3>
</div>
</div>
<div class="d-flex align-items-center tw-gap-4 flex-wrap">
<span>
<img alt="img" src="{{ asset('assets/images/thumbs/blog-inner-img8.png') }}"/>
</span>
<div class="max-w-260-px">
<div class="d-flex align-items-center tw-gap-3 tw-mb-3">
<span class="tw-text-base text-main-600">
<i class="ph-fill ph-calculator"></i>
</span>
<span class="fw-semibold tw-text-base text-neutral-600">
                                    July /07/2025
                                </span>
</div>
<h3 class="h6">
<a class="fw-bold text-main-two-600 hover-text-main-600" href="{{ url('blog-details') }}">
                                    MCC sustainable success using &amp; forward-thinking digital ideas.
                                </a>
</h3>
</div>
</div>
</div>
<div class="pt-120 tw-pb-7 tw-ps-7 tw-pe-7 w-100 object-fit-cover" style="background-image: url(assets/images/bg/blog-inner-bg-img.png);">
<h2 class="fw-bold h5 text-white tw-mb-8">
                        How We Can Help You!
                    </h2>
<div class="d-flex align-items-center tw-gap-3 flex-wrap">
<div class="tw-w-15 tw-h-15 bg-white d-flex align-items-center justify-content-center rounded-circle tw-text-7 text-main-600">
<i class="ph-bold ph-phone-call"></i>
</div>
<div>
<h3 class="fw-bold h6 text-white d-block tw-mb-3">
                                Need help? 
                            </h3>
<a class="text-white fw-semibold tw-text-base" href="tel:+123(4567)8901">
                                +123 (4567) 8901
                            </a>
</div>
</div>
</div>
</div>
</div>
</div>
</section>

@endsection
