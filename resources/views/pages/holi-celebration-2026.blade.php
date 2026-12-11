@extends('layouts.app')

@section('title', 'Holi Celebration 2026 | Softmech India Pvt. Ltd.')

@section('content')
<style>
    .holi-page{--hp-purple:#55206f;--hp-pink:#ed4d91;--hp-orange:#f5a623;--hp-blue:#279bd2;--hp-ink:#30213c;color:var(--hp-ink);overflow:hidden}
    .holi-hero{
        position:relative;min-height:470px;display:flex;align-items:center;justify-content:center;
        text-align:center;padding:80px 20px;isolation:isolate;
        background:
          linear-gradient(100deg,rgba(38,13,61,.78),rgba(38,13,61,.42)),
          url('{{ asset('assets/images/holi/holi-hero.png') }}') center/cover no-repeat,
          linear-gradient(125deg,#57216e,#d83d85 52%,#f2a52d);
    }
    .holi-hero:before{content:"";position:absolute;inset:15px;border:1px solid rgba(255,255,255,.55);pointer-events:none;z-index:-1}
    .holi-hero-content{max-width:850px;color:#fff;position:relative}
    .holi-kicker{display:block;color:#ffe3a2;font-size:13px;font-weight:800;letter-spacing:3px;text-transform:uppercase;margin-bottom:15px}
    .holi-hero h1{color:#fff;font-size:clamp(40px,6vw,72px);line-height:1.08;font-weight:800;margin:0 0 17px;text-shadow:0 4px 22px rgba(0,0,0,.2)}
    .holi-hero h1 span{color:#ffe08b}
    .holi-hero p{color:rgba(255,255,255,.95);font-size:17px;max-width:700px;margin:0 auto 27px}
    .holi-hero-btn{display:inline-block;border:1px solid #ffe08b;border-radius:40px;padding:13px 26px;color:#fff;text-decoration:none;font-weight:700;transition:.3s}
    .holi-hero-btn:hover{background:#ffe08b;color:#49205e;transform:translateY(-3px)}
    .holi-gallery{padding:78px 0 90px}
    .holi-heading{text-align:center;max-width:760px;margin:0 auto 35px}
    .holi-heading small{color:#c34b80;letter-spacing:2px;text-transform:uppercase;font-weight:800}
    .holi-heading h2{font-size:clamp(29px,4vw,43px);font-weight:800;color:#382044;margin:9px 0 12px}
    .holi-heading p{color:#77717d;margin:0}
    .holi-stats{display:flex;justify-content:center;gap:14px;flex-wrap:wrap;margin:28px 0 32px}
    .holi-stat{background:#fff8fc;border:1px solid #f1dce9;border-radius:12px;padding:13px 22px;text-align:center;min-width:125px}
    .holi-stat strong{display:block;color:#51245f;font-size:23px}
    .holi-stat span{font-size:12px;color:#746a7b}
    .holi-filters{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-bottom:32px}
    .holi-filter{border:1px solid #e6deeb;background:#fff;color:#51465e;border-radius:30px;padding:10px 22px;font-weight:700;cursor:pointer;transition:.25s}
    .holi-filter:hover,.holi-filter.active{background:#55206f;color:#fff;border-color:#55206f}
    .holi-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:17px}
    .holi-card{position:relative;overflow:hidden;border-radius:13px;background:#f7edf4;min-height:210px;cursor:pointer;box-shadow:0 8px 24px rgba(34,20,45,.08)}
    .holi-card img{display:block;width:100%;height:245px;object-fit:cover;transition:transform .55s}
    .holi-card:hover img{transform:scale(1.07)}
    .holi-card:after{content:"";position:absolute;inset:35% 0 0;background:linear-gradient(transparent,rgba(35,12,47,.78));pointer-events:none}
    .holi-card-caption{position:absolute;z-index:1;left:16px;right:16px;bottom:15px;color:#fff;font-size:14px;font-weight:700}
    .holi-play{position:absolute;z-index:2;top:13px;right:13px;width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#ffe08b;color:#51245f}
    .holi-empty{grid-column:1/-1;padding:25px;text-align:center;background:#fff8fc;border-radius:12px;color:#756d7c}
    .holi-lightbox{position:fixed;inset:0;z-index:999999;background:rgba(10,5,18,.94);display:none;align-items:center;justify-content:center;padding:25px}
    .holi-lightbox.open{display:flex}
    .holi-lightbox-inner{position:relative;text-align:center;max-width:1150px;width:100%}
    .holi-lightbox img,.holi-lightbox video{max-width:100%;max-height:82vh;border-radius:9px}
    .holi-close{position:absolute;right:0;top:-43px;background:none;border:0;color:#fff;font-size:35px;cursor:pointer}
    .holi-caption{color:#fff;margin-top:10px}
    @media(max-width:991px){.holi-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
    @media(max-width:767px){.holi-hero{min-height:390px;padding:65px 20px}.holi-gallery{padding:55px 0}.holi-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:11px}.holi-card img{height:190px}.holi-card{min-height:170px}}
    @media(max-width:430px){.holi-grid{grid-template-columns:1fr}.holi-card img{height:235px}}
</style>

<div class="holi-page">
    <section class="holi-hero">
        <div class="holi-hero-content">
            <span class="holi-kicker">Softmech India Pvt. Ltd.</span>
            <h1>Holi <span>Celebration 2026</span></h1>
            <p>Colours of Happiness, Joy &amp; Togetherness</p>
            <a href="#holi-memories" class="holi-hero-btn">Explore Our Memories &nbsp; ↓</a>
        </div>
    </section>

    <section class="holi-gallery" id="holi-memories">
        <div class="container">
            <div class="holi-heading">
                <small>Festival of Colours</small>
                <h2>Holi Celebration Gallery</h2>
                <p>Relive the colourful moments, laughter and joyful memories shared by the Softmech family.</p>
                <div class="holi-stats">
                    <div class="holi-stat"><strong>{{ $holiPhotoCount ?? 0 }}</strong><span>Photos</span></div>
                    <div class="holi-stat"><strong>{{ $holiVideoCount ?? 0 }}</strong><span>Videos</span></div>
                    <div class="holi-stat"><strong>{{ ($holiPhotoCount ?? 0) + ($holiVideoCount ?? 0) }}</strong><span>Total Memories</span></div>
                </div>
            </div>

            <div class="holi-filters" role="group" aria-label="Filter gallery">
                <button type="button" class="holi-filter active" data-filter="all">All Memories</button>
                <button type="button" class="holi-filter" data-filter="photo">📸 Photos</button>
                <button type="button" class="holi-filter" data-filter="video">🎬 Videos</button>
            </div>

            @php
                /*
                 * Add your Holi 2026 media filenames in these arrays.
                 * Files should be stored in:
                 * public/assets/images/holi-2026/
                 * public/assets/videos/holi-2026/
                 */
                $holiPhotos = $holiPhotos ?? [];
                $holiVideos = $holiVideos ?? [];
                $holiPhotoPath = 'assets/images/holi-2026/';
                $holiVideoPath = 'assets/videos/holi-2026/';
            @endphp

            <div class="holi-grid" id="holiGrid">
                @forelse($holiPhotos as $photo)
                    @php
                        $photoFile = is_array($photo) ? ($photo['file'] ?? '') : $photo;
                        $photoTitle = is_array($photo) ? ($photo['title'] ?? 'Holi Celebration 2026') : 'Holi Celebration 2026';
                    @endphp
                    @if($photoFile)
                        <div class="holi-card" data-type="photo" data-full="{{ asset($holiPhotoPath . $photoFile) }}" data-title="{{ $photoTitle }}">
                            <img src="{{ asset($holiPhotoPath . $photoFile) }}" alt="{{ $photoTitle }} - Softmech India Pvt. Ltd." loading="lazy">
                            <div class="holi-card-caption">{{ $photoTitle }}</div>
                        </div>
                    @endif
                @empty
                    <div class="holi-empty">Holi photos will be added here soon.</div>
                @endforelse

                @foreach($holiVideos as $videoItem)
                    @php
                        $videoFile = is_array($videoItem) ? ($videoItem['file'] ?? '') : $videoItem;
                        $videoTitle = is_array($videoItem) ? ($videoItem['title'] ?? 'Holi Celebration Video') : 'Holi Celebration Video';
                        $videoPoster = is_array($videoItem) ? ($videoItem['poster'] ?? '') : '';
                    @endphp
                    @if($videoFile)
                        <div class="holi-card" data-type="video" data-full="{{ asset($holiVideoPath . $videoFile) }}" data-title="{{ $videoTitle }}">
                            @if($videoPoster)
                                <img src="{{ asset($holiPhotoPath . $videoPoster) }}" alt="{{ $videoTitle }}" loading="lazy">
                            @else
                                <div style="height:245px;display:grid;place-items:center;background:linear-gradient(135deg,#f6b7d0,#f7d889,#9bd8e9);font-size:42px">▶</div>
                            @endif
                            <span class="holi-play">▶</span>
                            <div class="holi-card-caption">{{ $videoTitle }}</div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <div class="holi-lightbox" id="holiLightbox" aria-hidden="true">
        <div class="holi-lightbox-inner">
            <button type="button" class="holi-close" id="holiClose" aria-label="Close">&times;</button>
            <img id="holiPreviewImage" src="" alt="" style="display:none">
            <video id="holiPreviewVideo" controls playsinline style="display:none"></video>
            <div class="holi-caption" id="holiPreviewCaption"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filters = document.querySelectorAll('.holi-filter');
    const cards = document.querySelectorAll('.holi-card');
    const lightbox = document.getElementById('holiLightbox');
    const image = document.getElementById('holiPreviewImage');
    const video = document.getElementById('holiPreviewVideo');
    const caption = document.getElementById('holiPreviewCaption');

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
            caption.textContent = card.dataset.title || 'Holi Celebration 2026';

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

    function closeHoliLightbox() {
        lightbox.classList.remove('open');
        lightbox.setAttribute('aria-hidden', 'true');
        video.pause();
        video.removeAttribute('src');
        video.load();
        image.removeAttribute('src');
        document.body.style.overflow = '';
    }

    document.getElementById('holiClose').addEventListener('click', closeHoliLightbox);
    lightbox.addEventListener('click', function (event) {
        if (event.target === lightbox) closeHoliLightbox();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeHoliLightbox();
    });
});
</script>
@endsection
