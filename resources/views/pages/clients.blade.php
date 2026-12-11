@extends('layouts.app')

@section('title', 'Our Clients | Softmech Solutions')

@section('content')

<!-- ============================ Page Banner Start ============================ -->
<section class="new-banner-one position-relative z-1 overflow-hidden">
    <div class="image-distortion position-absolute top-0 start-0 w-100 h-100 z-n1 bg-img"
         data-background="{{ asset('assets/images/bg/new-banner-bg.png') }}"></div>
    <div class="container max-w-1560-px">
        <div class="position-relative py-120 z-1">
            <div class="max-w-950-px">
                <div class="d-flex align-items-center tw-gap-2 tw-mb-4">
                    <span class="d-flex tw-text-2xl text-brand-secondary"><i class="ph-bold ph-buildings"></i></span>
                    <span class="tw-text-lg text-brand-secondary">Our Network</span>
                </div>
                <h1 class="display-3 fw-bold text-white splitTextStyleOne">Our <span class="text-brand-secondary">Clients</span></h1>
                <p class="text-white tw-text-lg max-w-600-px tw-mt-6">
                    Building trusted relationships through reliable technology, dedicated support and solutions that help our clients work smarter.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- ============================ Page Banner End ============================ -->

<!-- ============================ Our Clients Start ============================ -->
<section class="py-120 position-relative z-1 overflow-hidden">
    <div class="container">

        <div class="text-center max-w-800-px mx-auto tw-mb-15">
            <div class="d-flex align-items-center justify-content-center tw-gap-2">
                <span class="d-flex tw-text-2xl text-brand-secondary">
                    <i class="ph-bold ph-handshake"></i>
                </span>
                <span class="tw-text-lg text-brand-secondary">Trusted Partnerships</span>
            </div>

            <h2 class="display-5 fw-bold text-white tw-mt-4">
                Our Valued Clients
            </h2>

            <p class="text-white tw-mt-4">
                We value the trust our clients place in us and remain committed to delivering dependable digital solutions.
            </p>
        </div>

    </div>

    <div class="container-fluid px-0">
        <img src="{{ asset('assets/images/thumbs/depot.png') }}"
             alt="Railway Depot"
             class="w-100 d-block"
             style="width:100%; height:auto; object-fit:contain;">
    </div>

     <div class="container-fluid px-0">
        <img src="{{ asset('assets/images/thumbs/dopo2.png') }}"
             alt="Railway Depot"
             class="w-100 d-block"
             style="width:100%; height:auto; object-fit:contain;">
    </div>

</section>
<!-- ============================ Our Clients End ============================ -->

@endsection
