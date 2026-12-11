@extends('layouts.app')

@section('title', 'Contact Us | Softmech India Pvt. Ltd.')

@section('content')

<div class="contact-page-light">

    @if(session('success'))
        <div class="contact-success-overlay" id="contactSuccessOverlay"
             role="dialog" aria-modal="true" aria-labelledby="contactSuccessTitle">
            <div class="contact-success-modal">
                <button type="button" class="contact-success-close"
                        id="contactSuccessClose" aria-label="Close">&times;</button>
                <div class="contact-success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h3 id="contactSuccessTitle">Enquiry Submitted Successfully!</h3>
                <p>
                    Thank you for contacting Softmech India Pvt. Ltd.
                    Your enquiry has been received successfully. Our team will review
                    your message and get in touch with you soon.
                </p>
                <button type="button" class="contact-success-ok"
                        id="contactSuccessOk">Thank You</button>
            </div>
        </div>
    @endif
<style>
    .contact-page-light { background: #fff !important; color: #071426; }
    .contact-page-light .text-main-two-600 { color: #071426 !important; }
    .contact-page-light .text-neutral-400 { color: #98a2b3 !important; }
    .contact-page-light .border-neutral-200 { border-color: #e2e6ed !important; }
    .contact-page-light .group { background-color: #fff !important; }
    .contact-page-light input, .contact-page-light select, .contact-page-light textarea { background: #fff !important; color: #071426 !important; }
    .contact-page-light .tw-rounded-2xl { background: #fff !important; }

    /* Top success popup */
    .contact-success-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 85px 20px 20px;
        background: rgba(15, 25, 58, .48);
        backdrop-filter: blur(4px);
        animation: contactPopupFade .3s ease both;
    }
    .contact-success-modal {
        position: relative;
        width: 100%;
        max-width: 480px;
        padding: 34px 30px 30px;
        border-radius: 18px;
        background: #fff;
        text-align: center;
        box-shadow: 0 25px 80px rgba(5, 15, 45, .3);
        animation: contactPopupPop .45s cubic-bezier(.2,.8,.2,1) both;
    }
    .contact-success-close {
        position: absolute;
        top: 12px;
        right: 14px;
        width: 32px;
        height: 32px;
        border: 0;
        border-radius: 50%;
        background: #f1f3f8;
        color: #64718a;
        font-size: 20px;
        cursor: pointer;
    }
    .contact-success-icon {
        width: 70px;
        height: 70px;
        display: grid;
        place-items: center;
        margin: 0 auto 17px;
        border-radius: 50%;
        background: #e8f8ef;
        color: #20a46b;
        font-size: 32px;
        animation: contactSuccessPulse 1.8s ease-in-out infinite;
    }
    .contact-success-modal h3 {
        margin: 0 0 10px;
        color: #263b80;
        font-size: 23px;
        font-weight: 800;
    }
    .contact-success-modal p {
        margin: 0 auto 22px;
        max-width: 380px;
        color: #78859a;
        font-size: 14px;
        line-height: 1.7;
    }
    .contact-success-ok {
        min-width: 125px;
        padding: 11px 24px;
        border: 0;
        border-radius: 7px;
        background: linear-gradient(110deg,#263b80,#51459c);
        color: #fff;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
    }
    @keyframes contactPopupFade {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes contactPopupPop {
        from { opacity: 0; transform: translateY(18px) scale(.94); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes contactSuccessPulse {
        0%,100% { box-shadow: 0 0 0 0 rgba(32,164,107,.12); }
        50% { box-shadow: 0 0 0 10px rgba(32,164,107,0); }
    }
    @media(max-width:480px) {
        .contact-success-overlay { padding-top: 72px; }
        .contact-success-modal { padding: 32px 22px 26px; }
        .contact-success-modal h3 { font-size: 21px; }
    }
</style>

        <!-- ==================== Breadcrumb Start Here ==================== -->
<section style="background-image: url({{ asset('assets/images/bg/breadcrunb-bg-img.png') }});" class="bg-img">
    <div class="breadcrumb pb-120 pt-274">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div>
                        <h2 class="text-center tw-mb-4 tw-text-78-px text-white"> Contact</h2>
                        <ul class="d-flex align-items-center justify-content-center tw-gap-4">
                            <li><a href="index.html" class="text-white hover--translate-y-1 hover-underline"> <i class="las la-home"></i> Home</a> </li>
                            <li><i class="ph ph-caret-right text-white"></i></li>
                            <li> <span class="text-white"> Contact </span> </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==================== Breadcrumb End Here ==================== -->

        <!-- ========================== contact section start ========================== -->
<div class="pt-120">
    <div class="container">
        <div class="text-center tw-mb-15">
            <div class="d-inline-flex align-items-center tw-gap-2 tw-py-2 tw-px-5 border-main-100 border rounded-pill tw-mb-5">
                <span class="tw-w-205 tw-h-205 bg-main-600 rounded-circle"></span>
                <h3 class="fw-bold text-main-600 h6">
                    Contact
                </h3>
            </div>
            <h3 class="fw-bold text-main-two-600">
                Contact Softmech India Pvt. Ltd.
            </h3>
        </div>
        <div class="row gy-4">
            <div class="col-lg-4 col-sm-6">
                <div class="tw-py-8 tw-px-9 border-neutral-200 border tw-rounded-xl d-flex align-items-center tw-gap-4 flex-wrap group">
                    <span class="tw-w-15 tw-h-15 bg-main-100 rounded-circle d-flex align-items-center justify-content-center tw-text-3xl text-main-600 group-hover-bg-main-600 group-hover-text-white tw-duration-300">
                        <i class="ph-fill ph-phone-call"></i>
                    </span>
                    <div>
                        <span class="fw-semibold tw-text-base text-neutral-400 tw-mb-2">
                            Call Us
                        </span>
                        <h2 class="h5">
                            <a href="tel:+919717656550" class="fw-bold text-main-two-600">
                                +91 97176 56550
                            </a>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-sm-8">
                <div class="tw-py-8 tw-px-9 border-neutral-200 border tw-rounded-xl d-flex align-items-center tw-gap-4 flex-wrap group">
                    <span class="tw-w-15 tw-h-15 bg-main-100 rounded-circle d-flex align-items-center justify-content-center tw-text-3xl text-main-600 group-hover-bg-main-600 group-hover-text-white tw-duration-300">
                        <i class="ph-fill ph-map-pin-area"></i>
                    </span>
                    <div>
                        <span class="fw-semibold tw-text-base text-neutral-400 tw-mb-2">
                            Location
                        </span>
                        <h2 class="fw-bold text-main-two-600 h5">
                            NX-ONE, Techzone-4, Greater Noida, Uttar Pradesh, India
                        </h2>
                    </div>
                </div>
            </div>
           
        </div>

         <div class="row gy-4">
            <div class="col-lg-4 col-sm-6">
                <div class="tw-py-8 tw-px-9 border-neutral-200 border tw-rounded-xl d-flex align-items-center tw-gap-4 flex-wrap group">
                    <span class="tw-w-15 tw-h-15 bg-main-100 rounded-circle d-flex align-items-center justify-content-center tw-text-3xl text-main-600 group-hover-bg-main-600 group-hover-text-white tw-duration-300">
                          <i class="ph-fill ph-envelope-simple"></i>
                    </span>
                    <div>
                        <span class="fw-semibold tw-text-base text-neutral-400 tw-mb-2">
                           👉 "For General Inquiries & Business Information"
                        </span>
                        <h2 class="h5">
                            <a href="tel:+919717656550" class="fw-bold text-main-two-600">
                              info@softmechsolutions.com
                            </a>
                        </h2>
                    </div>
                </div>
            </div>

             <div class="col-lg-4 col-sm-6">
                <div class="tw-py-8 tw-px-9 border-neutral-200 border tw-rounded-xl d-flex align-items-center tw-gap-4 flex-wrap group">
                    <span class="tw-w-15 tw-h-15 bg-main-100 rounded-circle d-flex align-items-center justify-content-center tw-text-3xl text-main-600 group-hover-bg-main-600 group-hover-text-white tw-duration-300">
                        <i class="ph-fill ph-envelope-simple"></i>
                    </span>
                    <div>
                        <span class="fw-semibold tw-text-base text-neutral-400 tw-mb-2">
                            👉 "We’re Here to Help, Anytime"
                        </span>
                        <h2 class="fw-bold text-main-two-600 h5">
                           support24@softmechsolutions.com
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-sm-6">
                <div class="tw-py-8 tw-px-9 border-neutral-200 border tw-rounded-xl d-flex align-items-center tw-gap-4 flex-wrap group">
                    <span class="tw-w-15 tw-h-15 bg-main-100 rounded-circle d-flex align-items-center justify-content-center tw-text-3xl text-main-600 group-hover-bg-main-600 group-hover-text-white tw-duration-300">
                        <i class="ph-fill ph-envelope-simple"></i>
                    </span>
                    <div>
                        <span class="fw-semibold tw-text-base text-neutral-400 tw-mb-2">
                           👉 "Send Your CV & Grow With Us"
                        </span>
                        <h2 class="fw-bold text-main-two-600 h5">
                         hr@softmechsolutions.com
                        </h2>
                    </div>
                </div>
            </div>
           
        </div>
        
    </div>
</div>


<div class="py-120">
    <div class="container">
        <div class="row gy-5"> 
            <div class="col-xl-6">
                <div class="tw-px-48-px tw-py-15 tw-rounded-2xl tw-border-black-eight">
                    <h2 class="fw-bold text-main-two-600 tw-mb-10 tw-text-42-px">
                        Get In Touch with Softmech
                    </h2>
                    @if($errors->any())
                        <div class="alert alert-danger mb-4" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="row gy-4">
                            <div class="col-sm-6">
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Your Name" required maxlength="150" class="fw-semibold tw-text-base text-neutral-600 tw-py-3 tw-px-5 border-neutral-200 border tw-rounded-lg focus-border-main-600 focus-ring w-100">
                            </div>
                            <div class="col-sm-6">
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required maxlength="150" class="fw-semibold tw-text-base text-neutral-600 tw-py-3 tw-px-5 border-neutral-200 border tw-rounded-lg focus-border-main-600 focus-ring w-100">
                            </div>
                            <div class="col-sm-6">
                                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Phone Number" required maxlength="20" class="fw-semibold tw-text-base text-neutral-600 tw-py-3 tw-px-5 border-neutral-200 border tw-rounded-lg focus-border-main-600 focus-ring w-100"> 
                            </div>
                            <div class="col-sm-6">
                                <select name="requirement" required class="fw-semibold tw-text-base text-neutral-600 tw-py-3 tw-px-5 border-neutral-200 border tw-rounded-lg focus-border-main-600 focus-ring w-100 form-select">
                                    <option value="">Select Requirement</option>
                                    <option value="OBHS" {{ old('requirement') == 'OBHS' ? 'selected' : '' }}>OBHS Application</option>
                                    <option value="MCC" {{ old('requirement') == 'MCC' ? 'selected' : '' }}>MCC Application</option>
                                    <option value="SAC" {{ old('requirement') == 'SAC' ? 'selected' : '' }}>SAC Application</option>
                                    <option value="Railway Software" {{ old('requirement') == 'Railway Software' ? 'selected' : '' }}>Railway Software Development</option>
                                    <option value="Technical Support" {{ old('requirement') == 'Technical Support' ? 'selected' : '' }}>Technical Support / AMC</option>
                                    <option value="Other" {{ old('requirement') == 'Other' ? 'selected' : '' }}>Other Enquiry</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <textarea name="message" placeholder="Tell us about your requirement..." required maxlength="5000" class="fw-semibold tw-text-base text-neutral-600 tw-py-3 tw-px-5 border-neutral-200 border tw-rounded-lg focus-border-main-600 focus-ring w-100 tw-h-120-px">{{ old('message') }}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="d-inline-flex align-items-center group tw-mt-8">
                            <span class="fw-bold bg-main-600 h6 text-white tw-py-4 tw-px-10 tw-rounded-xl group-hover-bg-black tw-duration-300">
                                Send Enquiry
                            </span>
                            <span class="fw-bold bg-main-600 text-white tw-py-3 tw-px-4 tw-rounded-xl tw-text-xl group-hover-bg-black tw-duration-300">
                                <i class="ph-bold ph-arrow-right"></i>
                            </span>
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-xl-6">
                <!-- ======================== map section start ======================== -->
                    <!-- Google Map start -->
                    <div class="tw-h-570-px">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.5079519355813!2d77.4334895!3d28.5845347!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cef7c1b437653%3A0xeb2476b0fddd0aa2!2sSOFTMECH%20INDIA%20PVT.%20LTD.!5e0!3m2!1sen!2sin!4v1795603753887!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                    <!-- Google Map end -->
                <!-- ======================== map section end ======================== -->
            </div>
        </div>
    </div>
</div>
<!-- ========================== contact section end ========================== -->
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.getElementById('contactSuccessOverlay');
    const closeButton = document.getElementById('contactSuccessClose');
    const okButton = document.getElementById('contactSuccessOk');

    function closeContactSuccessPopup() {
        if (!overlay) return;
        overlay.style.animation = 'contactPopupFade .2s ease reverse both';
        window.setTimeout(function () {
            overlay.remove();
        }, 200);
    }

    if (closeButton) closeButton.addEventListener('click', closeContactSuccessPopup);
    if (okButton) okButton.addEventListener('click', closeContactSuccessPopup);

    if (overlay) {
        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) closeContactSuccessPopup();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeContactSuccessPopup();
        });
    }
});
</script>

@endsection
