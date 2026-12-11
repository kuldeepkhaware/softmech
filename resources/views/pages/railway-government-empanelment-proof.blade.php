@extends('layouts.app')

@section('title', 'Railway & Government Empanelment Proof | Softmech Solutions')

@section('content')
<style>
    .sm-proof-page{padding:90px 0 100px;background:#f7f8fc}
    .sm-proof-heading{max-width:820px;margin:0 auto 48px;text-align:center}
    .sm-proof-heading .eyebrow{display:inline-block;margin-bottom:12px;color:#4b4099;font-size:13px;font-weight:700;letter-spacing:2px;text-transform:uppercase}
    .sm-proof-heading h2{margin:0 0 16px;color:#17233b;font-size:clamp(30px,4vw,44px);font-weight:700}
    .sm-proof-heading p{margin:0;color:#68738a;font-size:16px;line-height:1.8}
    .sm-proof-card{height:100%;padding:16px;background:#fff;border:1px solid #e9eaf2;border-radius:14px;box-shadow:0 8px 28px rgba(28,35,70,.06);transition:transform .3s ease,box-shadow .3s ease}
    .sm-proof-card:hover{transform:translateY(-6px);box-shadow:0 16px 35px rgba(28,35,70,.12)}
    .sm-proof-image{position:relative;display:flex;align-items:center;justify-content:center;height:300px;padding:10px;overflow:hidden;background:#f5f6fa;border-radius:9px;cursor:zoom-in}
    .sm-proof-image img{width:100%;height:100%;object-fit:contain;transition:transform .35s ease}
    .sm-proof-image:hover img{transform:scale(1.035)}
    .sm-proof-zoom{position:absolute;right:12px;bottom:12px;padding:8px 12px;color:#fff;background:#4b4099;border-radius:20px;font-size:12px;font-weight:600}
    .sm-proof-card h3{margin:17px 4px 5px;color:#17233b;font-size:18px;font-weight:700}
    .sm-proof-card p{margin:0 4px 5px;color:#7a8498;font-size:13px}
    .sm-proof-note{margin-top:40px;padding:22px 26px;color:#59657b;background:#fff;border-left:4px solid #4b4099;border-radius:8px;line-height:1.7}
    .sm-proof-lightbox{position:fixed;inset:0;z-index:99999;display:none;align-items:center;justify-content:center;padding:35px;background:rgba(8,12,28,.92)}
    .sm-proof-lightbox.is-open{display:flex}
    .sm-proof-lightbox img{max-width:95vw;max-height:90vh;object-fit:contain;background:#fff;border-radius:5px;box-shadow:0 15px 50px rgba(0,0,0,.35)}
    .sm-proof-close{position:absolute;top:18px;right:25px;width:44px;height:44px;border:0;border-radius:50%;color:#fff;background:#4b4099;font-size:28px;line-height:1;cursor:pointer}
    @media(max-width:767px){.sm-proof-page{padding:60px 0}.sm-proof-image{height:230px}.sm-proof-lightbox{padding:15px}}
</style>

<section class="sm-proof-page">
    <div class="container">
        <div class="sm-proof-heading">
            <span class="eyebrow">Trust • Recognition • Empanelment</span>
            <h2>Railway &amp; Government Empanelment Proof</h2>
            <p>View the official empanelment, approval and supporting documents of Softmech Solutions. Click any document image to view it in a larger size.</p>
        </div>

        <div class="row g-4">
            {{-- Replace the sample filenames and titles with your actual document details. Duplicate a card to add more images. --}}
            <div class="col-lg-4 col-md-6">
                <article class="sm-proof-card">
                    <div class="sm-proof-image" role="button" tabindex="0" data-proof-image="{{ asset('assets/images/railway-government/empanelment-1.jpg') }}" aria-label="View Railway empanelment document">
                        <img src="{{ asset('assets/images/railway-government/empanelment-1.jpg') }}" alt="Railway empanelment proof" loading="lazy" onerror="this.style.opacity='.15'">
                        <span class="sm-proof-zoom">⌕ View Large</span>
                    </div>
                    <h3>Railway Empanelment</h3>
                    <p>Official Document</p>
                </article>
            </div>
            <div class="col-lg-4 col-md-6">
                <article class="sm-proof-card">
                    <div class="sm-proof-image" role="button" tabindex="0" data-proof-image="{{ asset('assets/images/railway-government/empanelment-2.jpg') }}" aria-label="View Government approval document">
                        <img src="{{ asset('assets/images/railway-government/empanelment-2.jpg') }}" alt="Government approval proof" loading="lazy" onerror="this.style.opacity='.15'">
                        <span class="sm-proof-zoom">⌕ View Large</span>
                    </div>
                    <h3>Government Approval</h3>
                    <p>Approval / Supporting Document</p>
                </article>
            </div>
            <div class="col-lg-4 col-md-6">
                <article class="sm-proof-card">
                    <div class="sm-proof-image" role="button" tabindex="0" data-proof-image="{{ asset('assets/images/railway-government/empanelment-3.jpg') }}" aria-label="View supporting empanelment document">
                        <img src="{{ asset('assets/images/railway-government/empanelment-3.jpg') }}" alt="Supporting empanelment proof" loading="lazy" onerror="this.style.opacity='.15'">
                        <span class="sm-proof-zoom">⌕ View Large</span>
                    </div>
                    <h3>Supporting Documents</h3>
                    <p>Railway / Government Records</p>
                </article>
            </div>
        </div>

        <div class="sm-proof-note">
            <strong>Document Verification</strong><br>
            The displayed images should be replaced with Softmech's actual Railway and Government empanelment documents. Please ensure each document is genuine and up to date.
        </div>
    </div>
</section>

<div class="sm-proof-lightbox" id="smProofLightbox" aria-hidden="true">
    <button type="button" class="sm-proof-close" aria-label="Close image">&times;</button>
    <img src="" alt="Enlarged empanelment document" id="smProofLightboxImage">
</div>

<script>
(function(){
    const lightbox = document.getElementById('smProofLightbox');
    const preview = document.getElementById('smProofLightboxImage');
    const closeButton = lightbox.querySelector('.sm-proof-close');

    function openProof(imageUrl){
        preview.src = imageUrl;
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden','false');
        document.body.style.overflow = 'hidden';
    }
    function closeProof(){
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden','true');
        preview.src = '';
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.sm-proof-image').forEach(function(item){
        item.addEventListener('click',function(){openProof(item.dataset.proofImage)});
        item.addEventListener('keydown',function(event){
            if(event.key === 'Enter' || event.key === ' '){event.preventDefault();openProof(item.dataset.proofImage)}
        });
    });
    closeButton.addEventListener('click',closeProof);
    lightbox.addEventListener('click',function(event){if(event.target === lightbox) closeProof()});
    document.addEventListener('keydown',function(event){if(event.key === 'Escape') closeProof()});
})();
</script>
@endsection
