@extends('layouts.app')

@section('title', 'Diwali Celebration 2026 | Softmech India Pvt. Ltd.')

@section('content')
<style>
    .diwali-page{--dp:#24113f;--dg:#d8a94e;--dt:#342348;color:#342348;overflow:hidden}
    .diwali-hero{position:relative;min-height:470px;display:flex;align-items:center;justify-content:center;text-align:center;padding:80px 20px;background:linear-gradient(90deg,rgba(25,10,43,.82),rgba(25,10,43,.48)),url('{{ asset('assets/images/diwali/diwali-hero.png') }}') center/cover no-repeat,var(--dp)}
    .diwali-hero:after{content:"";position:absolute;inset:15px;border:1px solid rgba(232,190,105,.55);pointer-events:none}
    .diwali-hero-content{position:relative;max-width:850px;color:#fff}
    .diwali-kicker{display:block;color:#f1ce83;font-size:13px;font-weight:800;letter-spacing:3px;text-transform:uppercase;margin-bottom:15px}
    .diwali-hero h1{color:#fff;font-size:clamp(38px,6vw,70px);line-height:1.08;font-weight:800;margin:0 0 17px}
    .diwali-hero h1 span{color:#f0c66e}
    .diwali-hero p{color:#fff;font-size:17px;max-width:690px;margin:0 auto 27px}
    .diwali-hero-btn{display:inline-block;border:1px solid #e8bd69;border-radius:40px;padding:13px 26px;color:#fff;text-decoration:none;font-weight:700;transition:.3s}
    .diwali-hero-btn:hover{background:#e8bd69;color:#24113f;transform:translateY(-3px)}
    .diwali-gallery{padding:78px 0 90px}
    .diwali-heading{text-align:center;max-width:760px;margin:0 auto 35px}
    .diwali-heading small{color:#b27b27;letter-spacing:2px;text-transform:uppercase;font-weight:800}
    .diwali-heading h2{font-size:clamp(29px,4vw,43px);font-weight:800;color:#28183d;margin:9px 0 12px}
    .diwali-heading p{color:#77717d;margin:0}
    .diwali-stats{display:flex;justify-content:center;gap:14px;flex-wrap:wrap;margin:28px 0 32px}
    .diwali-stat{background:#fffaf1;border:1px solid #f0e3cd;border-radius:12px;padding:13px 22px;text-align:center;min-width:125px}
    .diwali-stat strong{display:block;color:#291641;font-size:23px}
    .diwali-stat span{font-size:12px;color:#746a7b}
    .diwali-filters{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-bottom:32px}
    .diwali-filter{border:1px solid #e6deeb;background:#fff;color:#51465e;border-radius:30px;padding:10px 22px;font-weight:700;cursor:pointer;transition:.25s}
    .diwali-filter:hover,.diwali-filter.active{background:#281640;color:#fff;border-color:#281640}
    .diwali-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:17px}
    .diwali-card{position:relative;overflow:hidden;border-radius:13px;background:#f4f0e9;min-height:210px;cursor:pointer;box-shadow:0 8px 24px rgba(34,20,45,.08)}
    .diwali-card img{display:block;width:100%;height:245px;object-fit:cover;transition:transform .55s}
    .diwali-card:hover img{transform:scale(1.07)}
    .diwali-card:after{content:"";position:absolute;inset:35% 0 0;background:linear-gradient(transparent,rgba(25,10,39,.78));pointer-events:none}
    .diwali-card-caption{position:absolute;z-index:1;left:16px;right:16px;bottom:15px;color:#fff;font-size:14px;font-weight:700}
    .diwali-play{position:absolute;z-index:2;top:13px;right:13px;width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#efc56d;color:#281640}
    .diwali-no-media{grid-column:1/-1;padding:25px;text-align:center;background:#faf7f1;border-radius:12px;color:#756d7c}
    .diwali-lightbox{position:fixed;inset:0;z-index:999999;background:rgba(10,5,18,.94);display:none;align-items:center;justify-content:center;padding:25px}
    .diwali-lightbox.open{display:flex}
    .diwali-lightbox-inner{position:relative;text-align:center;max-width:1150px;width:100%}
    .diwali-lightbox img,.diwali-lightbox video{max-width:100%;max-height:82vh;border-radius:9px}
    .diwali-close{position:absolute;right:0;top:-43px;background:none;border:0;color:#fff;font-size:35px;cursor:pointer}
    .diwali-caption{color:#fff;margin-top:10px}
    @media(max-width:991px){.diwali-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
    @media(max-width:767px){.diwali-hero{min-height:390px;padding:65px 20px}.diwali-gallery{padding:55px 0}.diwali-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:11px}.diwali-card img{height:190px}.diwali-card{min-height:170px}}
    @media(max-width:430px){.diwali-grid{grid-template-columns:1fr}.diwali-card img{height:235px}}
</style>

<div class="diwali-page">
    <section class="diwali-hero">
        <div class="diwali-hero-content">
            <span class="diwali-kicker">Softmech India Pvt. Ltd.</span>
            <h1>Diwali <span>2026</span><br>Celebrating Happiness Together</h1>
            <p>Softmech India Pvt. Ltd. celebrated Diwali with joy, positivity and togetherness. From traditional celebrations and Diwali Pooja to fun activities, games, special lunch and beautiful memories, we came together to celebrate the festival of lights.</p>
            <a href="#diwali-memories" class="diwali-hero-btn">Explore Our Memories &nbsp; ↓</a>
        </div>
    </section>

    <section class="diwali-gallery" id="diwali-memories">
        <div class="container">
            <div class="diwali-heading">
                <small>Festival of Lights</small>
                <h2>Diwali Celebration Gallery</h2>
                <p>Relive the special moments, smiles and celebrations of the Softmech family.</p>
                <div class="diwali-stats">
                    <div class="diwali-stat"><strong>15</strong><span>Photos</span></div>
                    <div class="diwali-stat"><strong>29</strong><span>Videos</span></div>
                    <div class="diwali-stat"><strong>44</strong><span>Total Memories</span></div>
                </div>
            </div>

            <div class="diwali-filters">
                <button type="button" class="diwali-filter active" data-filter="all">All Memories</button>
                <button type="button" class="diwali-filter" data-filter="photo">📸 Photos</button>
                <button type="button" class="diwali-filter" data-filter="video">🎬 Videos</button>
            </div>

            @php
                $diwaliBase = 'admin/assets/img/DIWALI-2026/';
                $diwaliPhotos = [
                    'IMG20261106160248.jpg',
                    'IMG20261106160235.jpg',
                    'IMG20261106160230_BURST002.jpg',
                    'IMG20261106160231_BURST000_COVER.jpg',
                    'IMG20261106160230_BURST000_COVER.jpg',
                    'IMG20261106145205.jpg',
                    'IMG20261106145107.jpg',
                    'IMG20261106145051.jpg',
                    'IMG20261106145030.jpg',
                    'IMG20261106145013.jpg',
                    'IMG20261106144947.jpg',
                    'IMG20261106140242.jpg',
                    '6f8fdfc2-a67f-43a7-bfb3-69213f18bd51.jpg',
                    '320d81cc-50fe-40c4-8eed-30cd8bc20d6a.jpg',
                    'diwali.png',
                ];
            @endphp

            <div class="diwali-grid" id="diwaliGrid">
                @foreach($diwaliPhotos as $photo)
                    <div class="diwali-card" data-type="photo" data-full="{{ asset($diwaliBase . $photo) }}" data-title="Diwali Celebration 2026">
                        <img src="{{ asset($diwaliBase . $photo) }}" alt="Diwali Celebration 2026 at Softmech India Pvt. Ltd." loading="lazy">
                        <div class="diwali-card-caption">Diwali Celebration 2026</div>
                    </div>
                @endforeach

                {{--
                    Add the 29 existing video file names below in the same directory.
                    Example:
                    @foreach($diwaliVideos as $video)
                        <div class="diwali-card" data-type="video" data-full="{{ asset($diwaliVideoBase . $video) }}" data-title="Diwali Celebration Video">
                            <video muted preload="metadata" poster="{{ asset('assets/images/video-thumb.jpg') }}">
                                <source src="{{ asset($diwaliVideoBase . $video) }}" type="video/mp4">
                            </video>
                            <span class="diwali-play">▶</span>
                            <div class="diwali-card-caption">Diwali Celebration Video</div>
                        </div>
                    @endforeach
                --}}
            </div>
        </div>
    </section>

    <div class="diwali-lightbox" id="diwaliLightbox" aria-hidden="true">
        <div class="diwali-lightbox-inner">
            <button type="button" class="diwali-close" id="diwaliClose" aria-label="Close">&times;</button>
            <img id="diwaliPreviewImage" src="" alt="" style="display:none">
            <video id="diwaliPreviewVideo" controls playsinline style="display:none"></video>
            <div class="diwali-caption" id="diwaliPreviewCaption"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filters = document.querySelectorAll('.diwali-filter');
    const cards = document.querySelectorAll('.diwali-card');
    const lightbox = document.getElementById('diwaliLightbox');
    const image = document.getElementById('diwaliPreviewImage');
    const video = document.getElementById('diwaliPreviewVideo');
    const caption = document.getElementById('diwaliPreviewCaption');

    filters.forEach(function (btn) {
        btn.addEventListener('click', function () {
            filters.forEach(x => x.classList.remove('active'));
            btn.classList.add('active');
            cards.forEach(function (card) {
                card.style.display = btn.dataset.filter === 'all' || card.dataset.type === btn.dataset.filter ? '' : 'none';
            });
        });
    });

    cards.forEach(function (card) {
        card.addEventListener('click', function () {
            const src = card.dataset.full;
            caption.textContent = card.dataset.title || 'Diwali Celebration 2026';
            image.style.display = 'none';
            video.style.display = 'none';
            video.pause();
            video.removeAttribute('src');
            video.load();

            if (card.dataset.type === 'video') {
                video.src = src;
                video.style.display = 'inline-block';
                video.play().catch(() => {});
            } else {
                image.src = src;
                image.style.display = 'inline-block';
            }
            lightbox.classList.add('open');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        });
    });

    function closeLightbox() {
        lightbox.classList.remove('open');
        lightbox.setAttribute('aria-hidden', 'true');
        video.pause();
        video.removeAttribute('src');
        video.load();
        image.removeAttribute('src');
        document.body.style.overflow = '';
    }

    document.getElementById('diwaliClose').addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
});
</script>
@endsection
