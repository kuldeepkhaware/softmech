@extends('layouts.app')

@section('title', 'Certifications & Compliance | Softmech Solutions')

@section('content')
<style>
    .sm-cert-page { padding: 90px 0 100px; background: #f7f8fc; }
    .sm-cert-heading { max-width: 760px; margin: 0 auto 48px; text-align: center; }
    .sm-cert-heading .eyebrow { display: inline-block; margin-bottom: 12px; color: #4b4099; font-size: 13px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; }
    .sm-cert-heading h2 { margin: 0 0 16px; color: #17233b; font-size: clamp(30px, 4vw, 44px); font-weight: 700; }
    .sm-cert-heading p { margin: 0; color: #68738a; font-size: 16px; line-height: 1.8; }
    .sm-cert-card { height: 100%; padding: 18px; overflow: hidden; background: #fff; border: 1px solid #e9eaf2; border-radius: 14px; box-shadow: 0 8px 28px rgba(28,35,70,.06); transition: transform .3s ease, box-shadow .3s ease; }
    .sm-cert-card:hover { transform: translateY(-7px); box-shadow: 0 16px 35px rgba(28,35,70,.12); }
    .sm-cert-image { display: flex; align-items: center; justify-content: center; height: 260px; padding: 12px; overflow: hidden; background: #f5f6fa; border-radius: 9px; }
    .sm-cert-image img { width: 100%; height: 100%; object-fit: contain; }
    .sm-cert-card h3 { margin: 18px 4px 5px; color: #17233b; font-size: 18px; font-weight: 700; }
    .sm-cert-card p { margin: 0 4px 5px; color: #7a8498; font-size: 13px; }
    .sm-cert-note { margin-top: 42px; padding: 22px 26px; color: #59657b; background: #fff; border-left: 4px solid #4b4099; border-radius: 8px; line-height: 1.7; }
    @media (max-width: 767px) { .sm-cert-page { padding: 60px 0; } .sm-cert-image { height: 220px; } }
</style>

<section class="sm-cert-page">
    <div class="container">
        <div class="sm-cert-heading">
            <span class="eyebrow">Trust • Quality • Compliance</span>
            <h2>Certifications &amp; Compliance</h2>
            <p>Our commitment to quality, professional standards and responsible business practices is reflected in the certifications and compliance documents maintained by Softmech Solutions.</p>
        </div>

        <div class="row g-4">
            {{-- Replace these sample image paths with your actual certificate image filenames. --}}
            <div class="col-lg-4 col-md-6">
                <article class="sm-cert-card">
                    <div class="sm-cert-image">
                        <img src="{{ asset('assets/images/certificates/certificate-1.jpg') }}" alt="Softmech certificate 1" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div style="display:none; width:100%; height:100%; align-items:center; justify-content:center; flex-direction:column; color:#7a8498; text-align:center;">
                            <span style="font-size:42px; color:#4b4099;">▤</span><strong>Certificate Image 1</strong><small>Add your certificate image</small>
                        </div>
                    </div>
                    <h3>Quality &amp; Management</h3>
                    <p>Certificate / Document</p>
                </article>
            </div>
            <div class="col-lg-4 col-md-6">
                <article class="sm-cert-card">
                    <div class="sm-cert-image">
                        <img src="{{ asset('assets/images/certificates/certificate-2.jpg') }}" alt="Softmech certificate 2" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div style="display:none; width:100%; height:100%; align-items:center; justify-content:center; flex-direction:column; color:#7a8498; text-align:center;">
                            <span style="font-size:42px; color:#4b4099;">▤</span><strong>Certificate Image 2</strong><small>Add your certificate image</small>
                        </div>
                    </div>
                    <h3>Business Registration</h3>
                    <p>Registration / Compliance Document</p>
                </article>
            </div>
            <div class="col-lg-4 col-md-6">
                <article class="sm-cert-card">
                    <div class="sm-cert-image">
                        <img src="{{ asset('assets/images/certificates/certificate-3.jpg') }}" alt="Softmech certificate 3" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div style="display:none; width:100%; height:100%; align-items:center; justify-content:center; flex-direction:column; color:#7a8498; text-align:center;">
                            <span style="font-size:42px; color:#4b4099;">▤</span><strong>Certificate Image 3</strong><small>Add your certificate image</small>
                        </div>
                    </div>
                    <h3>Empanelment &amp; Approvals</h3>
                    <p>Approval / Empanelment Document</p>
                </article>
            </div>
        </div>

        <div class="sm-cert-note">
            <strong>Our Commitment</strong><br>
            We aim to maintain applicable statutory requirements, documented processes and quality standards across our business operations. Certificate details should be read from the respective original documents.
        </div>
    </div>
</section>
@endsection
