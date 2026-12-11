@extends('layouts.app')

@section('title', 'Birthday Celebrations | Softmech India Pvt. Ltd.')

@section('content')
<style>
    .birthday-page{--bp:#38204f;--bpink:#e86b9b;--bgold:#efc66e;--bink:#33233d;color:var(--bink);overflow:hidden}
    .birthday-hero{position:relative;min-height:470px;display:flex;align-items:center;justify-content:center;text-align:center;padding:80px 20px;background:linear-gradient(100deg,rgba(35,15,54,.82),rgba(35,15,54,.42)),url('{{ asset('assets/images/birthday/birthday-hero.jpg') }}') center/cover no-repeat,linear-gradient(125deg,#39204f,#a64f86 55%,#f0a96c)}
    .birthday-hero:after{content:"";position:absolute;inset:15px;border:1px solid rgba(255,255,255,.55);pointer-events:none}
    .birthday-hero-content{position:relative;max-width:850px;color:#fff}
    .birthday-kicker{display:block;color:#ffe2a0;font-size:13px;font-weight:800;letter-spacing:3px;text-transform:uppercase;margin-bottom:15px}
    .birthday-hero h1{color:#fff;font-size:clamp(38px,6vw,70px);line-height:1.08;font-weight:800;margin:0 0 17px}
    .birthday-hero h1 span{color:#ffd27c}
    .birthday-hero p{color:#fff;font-size:17px;max-width:690px;margin:0 auto 27px}
    .birthday-hero-btn{display:inline-block;border:1px solid #ffd27c;border-radius:40px;padding:13px 26px;color:#fff;text-decoration:none;font-weight:700;transition:.3s}
    .birthday-hero-btn:hover{background:#ffd27c;color:#38204f;transform:translateY(-3px)}
    .birthday-gallery{padding:78px 0 90px}
    .birthday-heading{text-align:center;max-width:760px;margin:0 auto 35px}
    .birthday-heading small{color:#bd5786;letter-spacing:2px;text-transform:uppercase;font-weight:800}
    .birthday-heading h2{font-size:clamp(29px,4vw,43px);font-weight:800;color:#382044;margin:9px 0 12px}
    .birthday-heading p{color:#77717d;margin:0}
    .birthday-stats{display:flex;justify-content:center;gap:14px;flex-wrap:wrap;margin:28px 0 32px}
    .birthday-stat{background:#fff7fb;border:1px solid #f0dce8;border-radius:12px;padding:13px 22px;text-align:center;min-width:125px}
    .birthday-stat strong{display:block;color:#51245f;font-size:23px}
    .birthday-stat span{font-size:12px;color:#746a7b}
    .birthday-filters{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-bottom:32px}
    .birthday-filter{border:1px solid #e6deeb;background:#fff;color:#51465e;border-radius:30px;padding:10px 22px;font-weight:700;cursor:pointer;transition:.25s}
    .birthday-filter:hover,.birthday-filter.active{background:#38204f;color:#fff;border-color:#38204f}
    .birthday-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:17px}
    .birthday-card{position:relative;overflow:hidden;border-radius:13px;background:#f7edf4;min-height:210px;cursor:pointer;box-shadow:0 8px 24px rgba(34,20,45,.08)}
    .birthday-card img{display:block;width:100%;height:245px;object-fit:cover;transition:transform .55s}
    .birthday-card:hover img{transform:scale(1.07)}
    .birthday-card:after{content:"";position:absolute;inset:35% 0 0;background:linear-gradient(transparent,rgba(35,12,47,.78));pointer-events:none}
    .birthday-caption{position:absolute;z-index:1;left:16px;right:16px;bottom:15px;color:#fff;font-size:14px;font-weight:700}
    .birthday-play{position:absolute;z-index:2;top:13px;right:13px;width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#ffd27c;color:#51245f}
    .birthday-empty{grid-column:1/-1;padding:25px;text-align:center;background:#fff8fc;border-radius:12px;color:#756d7c}
    .birthday-lightbox{position:fixed;inset:0;z-index:999999;background:rgba(10,5,18,.94);display:none;align-items:center;justify-content:center;padding:25px}
    .birthday-lightbox.open{display:flex}
    .birthday-lightbox-inner{position:relative;text-align:center;max-width:1150px;width:100%}
    .birthday-lightbox img,.birthday-lightbox video{max-width:100%;max-height:82vh;border-radius:9px}
    .birthday-close{position:absolute;right:0;top:-43px;background:none;border:0;color:#fff;font-size:35px;cursor:pointer}
    .birthday-lightbox-caption{color:#fff;margin-top:10px}
    @media(max-width:991px){.birthday-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
    @media(max-width:767px){.birthday-hero{min-height:390px;padding:65px 20px}.birthday-gallery{padding:55px 0}.birthday-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:11px}.birthday-card img{height:190px}.birthday-card{min-height:170px}}
    @media(max-width:430px){.birthday-grid{grid-template-columns:1fr}.birthday-card img{height:235px}}
</style>

<div class="birthday-page">
    <section class="birthday-hero">
        <div class="birthday-hero-content">
            <span class="birthday-kicker">Softmech India Pvt. Ltd.</span>
            <h1>Birthday <span>Celebrations</span></h1>
            <p>Celebrating Our People, Sharing Smiles &amp; Creating Happy Memories</p>
            <a href="#birthday-memories" class="birthday-hero-btn">Explore Birthday Gallery &nbsp; ↓</a>
        </div>
    </section>

    <section class="birthday-gallery" id="birthday-memories">
        <div class="container">
            <div class="birthday-heading">
                <small>Moments of Joy</small>
                <h2>Birthday Celebration Gallery</h2>
                <p>A collection of cheerful birthday moments and celebrations with the Softmech family.</p>

                @php
                    /*
                     * Add image/video filenames in the arrays below, or pass them
                     * from your controller.
                     * Photos: public/assets/images/birthday/
                     * Videos: public/assets/videos/birthday/
                     */
                    $birthdayPhotos = $birthdayPhotos ?? [];
                    $birthdayVideos = $birthdayVideos ?? [];
                    $birthdayPhotoPath = 'assets/images/birthday/';
                    $birthdayVideoPath = 'assets/videos/birthday/';
                    $birthdayPhotoCount = count($birthdayPhotos);
                    $birthdayVideoCount = count($birthdayVideos);
                @endphp

                <div class="birthday-stats">
                    <div class="birthday-stat"><strong>{{ $birthdayPhotoCount }}</strong><span>Photos</span></div>
                    <div class="birthday-stat"><strong>{{ $birthdayVideoCount }}</strong><span>Videos</span></div>
                    <div class="birthday-stat"><strong>{{ $birthdayPhotoCount + $birthdayVideoCount }}</strong><span>Total Memories</span></div>
                </div>
            </div>

            <div class="birthday-filters" role="group" aria-label="Filter gallery">
                <button type="button" class="birthday-filter active" data-filter="all">All Memories</button>
                <button type="button" class="birthday-filter" data-filter="photo">📸 Photos</button>
                <button type="button" class="birthday-filter" data-filter="video">🎬 Videos</button>
            </div>

            <div class="birthday-grid" id="birthdayGrid">
                @forelse($birthdayPhotos as $photo)
                    @php
                        $photoFile = is_array($photo) ? ($photo['file'] ?? '') : $photo;
                        $photoTitle = is_array($photo) ? ($photo['title'] ?? 'Birthday Celebration') : 'Birthday Celebration';
                    @endphp
                    @if($photoFile)
                        <div class="birthday-card" data-type="photo" data-full="{{ asset($birthdayPhotoPath . $photoFile) }}" data-title="{{ $photoTitle }}">
                            <img src="{{ asset($birthdayPhotoPath . $photoFile) }}" alt="{{ $photoTitle }} - Softmech India Pvt. Ltd." loading="lazy">
                            <div class="birthday-caption">{{ $photoTitle }}</div>
                        </div>
                    @endif
                @empty
                    <div class="birthday-empty">Birthday photos will be added here soon.</div>
                @endforelse

                @foreach($birthdayVideos as $videoItem)
                    @php
                        $videoFile = is_array($videoItem) ? ($videoItem['file'] ?? '') : $videoItem;
                        $videoTitle = is_array($videoItem) ? ($videoItem['title'] ?? 'Birthday Celebration Video') : 'Birthday Celebration Video';
                        $videoPoster = is_array($videoItem) ? ($videoItem['poster'] ?? '') : '';
                    @endphp
                    @if($videoFile)
                        <div class="birthday-card" data-type="video" data-full="{{ asset($birthdayVideoPath . $videoFile) }}" data-title="{{ $videoTitle }}">
                            @if($videoPoster)
                                <img src="{{ asset($birthdayPhotoPath . $videoPoster) }}" alt="{{ $videoTitle }}" loading="lazy">
                            @else
                                <div style="height:245px;display:grid;place-items:center;background:linear-gradient(135deg,#f6b7d0,#f7d889,#b9a6dd);font-size:42px">▶</div>
                            @endif
                            <span class="birthday-play">▶</span>
                            <div class="birthday-caption">{{ $videoTitle }}</div>
                        </div>
                    @endif
                @endforeach

                @if($birthdayPhotoCount === 0 && $birthdayVideoCount === 0)
                    <div class="birthday-empty">Birthday gallery media has not been added yet. Add your photo and video filenames to display them here.</div>
                @endif
            </div>
        </div>
    </section>

    <div class="birthday-lightbox" id="birthdayLightbox" aria-hidden="true">
        <div class="birthday-lightbox-inner">
            <button type="button" class="birthday-close" id="birthdayClose" aria-label="Close">&times;</button>
            <img id="birthdayPreviewImage" src="" alt="" style="display:none">
            <video id="birthdayPreviewVideo" controls playsinline style="display:none"></video>
            <div class="birthday-lightbox-caption" id="birthdayPreviewCaption"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filters = document.querySelectorAll('.birthday-filter');
    const cards = document.querySelectorAll('.birthday-card');
    const lightbox = document.getElementById('birthdayLightbox');
    const image = document.getElementById('birthdayPreviewImage');
    const video = document.getElementById('birthdayPreviewVideo');
    const caption = document.getElementById('birthdayPreviewCaption');

    filters.forEach(function (button) {
        button.addEventListener('click', function () {
            filters.forEach(item => item.classList.remove('active'));
            button.classList.add('active');
            cards.forEach(function (card) {
                card.style.display = button.dataset.filter === 'all' || card.dataset.type === button.dataset.filter ? '' : 'none';
            });
        });
    });

    cards.forEach(function (card) {
        card.addEventListener('click', function () {
            image.style.display = 'none';
            video.style.display = 'none';
            video.pause();
            video.removeAttribute('src');
            video.load();
            caption.textContent = card.dataset.title || 'Birthday Celebration';

            if (card.dataset.type === 'video') {
                video.src = card.dataset.full;
                video.style.display = 'inline-block';
                video.play().catch(() => {});
            } else {
                image.src = card.dataset.full;
                image.alt = caption.textContent;
                image.style.display = 'inline-block';
            }

            lightbox.classList.add('open');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        });
    });

    function closeBirthdayLightbox() {
        lightbox.classList.remove('open');
        lightbox.setAttribute('aria-hidden', 'true');
        video.pause();
        video.removeAttribute('src');
        video.load();
        image.removeAttribute('src');
        document.body.style.overflow = '';
    }

    document.getElementById('birthdayClose').addEventListener('click', closeBirthdayLightbox);
    lightbox.addEventListener('click', function (event) {
        if (event.target === lightbox) closeBirthdayLightbox();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeBirthdayLightbox();
    });
});
</script>
@endsection
