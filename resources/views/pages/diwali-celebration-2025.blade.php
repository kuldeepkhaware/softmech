@extends('layouts.app')

@section('title', 'Diwali Celebration 2025 | Softmech India Pvt. Ltd.')

@section('content')
<style>
    .diwali25-page{--d25-purple:#24113f;--d25-gold:#d8a94e;--d25-ink:#342348;color:var(--d25-ink);overflow:hidden}
    .diwali25-hero{position:relative;min-height:470px;display:flex;align-items:center;justify-content:center;text-align:center;padding:80px 20px;background:linear-gradient(100deg,rgba(25,10,43,.82),rgba(25,10,43,.48)),url('{{ asset('assets/images/diwali-2025/diwali-hero.jpg') }}') center/cover no-repeat,var(--d25-purple)}
    .diwali25-hero:after{content:"";position:absolute;inset:15px;border:1px solid rgba(232,190,105,.55);pointer-events:none}
    .diwali25-hero-content{position:relative;max-width:850px;color:#fff}
    .diwali25-kicker{display:block;color:#f1ce83;font-size:13px;font-weight:800;letter-spacing:3px;text-transform:uppercase;margin-bottom:15px}
    .diwali25-hero h1{color:#fff;font-size:clamp(38px,6vw,70px);line-height:1.08;font-weight:800;margin:0 0 17px}
    .diwali25-hero h1 span{color:#f0c66e}
    .diwali25-hero p{color:#fff;font-size:17px;max-width:690px;margin:0 auto 27px}
    .diwali25-hero-btn{display:inline-block;border:1px solid #e8bd69;border-radius:40px;padding:13px 26px;color:#fff;text-decoration:none;font-weight:700;transition:.3s}
    .diwali25-hero-btn:hover{background:#e8bd69;color:#24113f;transform:translateY(-3px)}
    .diwali25-gallery{padding:78px 0 90px}
    .diwali25-heading{text-align:center;max-width:760px;margin:0 auto 35px}
    .diwali25-heading small{color:#b27b27;letter-spacing:2px;text-transform:uppercase;font-weight:800}
    .diwali25-heading h2{font-size:clamp(29px,4vw,43px);font-weight:800;color:#28183d;margin:9px 0 12px}
    .diwali25-heading p{color:#77717d;margin:0}
    .diwali25-stats{display:flex;justify-content:center;gap:14px;flex-wrap:wrap;margin:28px 0 32px}
    .diwali25-stat{background:#fffaf1;border:1px solid #f0e3cd;border-radius:12px;padding:13px 22px;text-align:center;min-width:125px}
    .diwali25-stat strong{display:block;color:#291641;font-size:23px}
    .diwali25-stat span{font-size:12px;color:#746a7b}
    .diwali25-filters{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-bottom:32px}
    .diwali25-filter{border:1px solid #e6deeb;background:#fff;color:#51465e;border-radius:30px;padding:10px 22px;font-weight:700;cursor:pointer;transition:.25s}
    .diwali25-filter:hover,.diwali25-filter.active{background:#281640;color:#fff;border-color:#281640}
    .diwali25-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:17px}
    .diwali25-card{position:relative;overflow:hidden;border-radius:13px;background:#f4f0e9;min-height:210px;cursor:pointer;box-shadow:0 8px 24px rgba(34,20,45,.08)}
    .diwali25-card img{display:block;width:100%;height:245px;object-fit:cover;transition:transform .55s}
    .diwali25-card:hover img{transform:scale(1.07)}
    .diwali25-card:after{content:"";position:absolute;inset:35% 0 0;background:linear-gradient(transparent,rgba(25,10,39,.78));pointer-events:none}
    .diwali25-caption{position:absolute;z-index:1;left:16px;right:16px;bottom:15px;color:#fff;font-size:14px;font-weight:700}
    .diwali25-play{position:absolute;z-index:2;top:13px;right:13px;width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#efc56d;color:#281640}
    .diwali25-empty{grid-column:1/-1;padding:25px;text-align:center;background:#faf7f1;border-radius:12px;color:#756d7c}
    .diwali25-lightbox{position:fixed;inset:0;z-index:999999;background:rgba(10,5,18,.94);display:none;align-items:center;justify-content:center;padding:25px}
    .diwali25-lightbox.open{display:flex}
    .diwali25-lightbox-inner{position:relative;text-align:center;max-width:1150px;width:100%}
    .diwali25-lightbox img,.diwali25-lightbox video{max-width:100%;max-height:82vh;border-radius:9px}
    .diwali25-close{position:absolute;right:0;top:-43px;background:none;border:0;color:#fff;font-size:35px;cursor:pointer}
    .diwali25-lightbox-caption{color:#fff;margin-top:10px}
    @media(max-width:991px){.diwali25-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
    @media(max-width:767px){.diwali25-hero{min-height:390px;padding:65px 20px}.diwali25-gallery{padding:55px 0}.diwali25-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:11px}.diwali25-card img{height:190px}.diwali25-card{min-height:170px}}
    @media(max-width:430px){.diwali25-grid{grid-template-columns:1fr}.diwali25-card img{height:235px}}
</style>

<div class="diwali25-page">
    <section class="diwali25-hero">
        <div class="diwali25-hero-content">
            <span class="diwali25-kicker">Softmech India Pvt. Ltd.</span>
            <h1>Diwali <span>Celebration 2025</span></h1>
            <p>Memories of Togetherness, Joy &amp; Festive Moments</p>
            <a href="#diwali25-memories" class="diwali25-hero-btn">Explore Photo &amp; Video Gallery &nbsp; ↓</a>
        </div>
    </section>

    <section class="diwali25-gallery" id="diwali25-memories">
        <div class="container">
            <div class="diwali25-heading">
                <small>Festival of Lights</small>
                <h2>Diwali Celebration Gallery</h2>
                <p>Relive the lights, laughter, traditions and special moments shared by the Softmech family in 2025.</p>

                @php
                    /*
                     * Add the 2025 media filenames in the arrays below.
                     * Photos: public/assets/images/diwali-2025/
                     * Videos: public/assets/videos/diwali-2025/
                     *
                     * You can also pass $diwali25Photos and $diwali25Videos
                     * from your controller instead of using these defaults.
                     */
                    $diwali25Photos = $diwali25Photos ?? [];
                    $diwali25Videos = $diwali25Videos ?? [];
                    $diwali25PhotoPath = 'assets/images/diwali-2025/';
                    $diwali25VideoPath = 'assets/videos/diwali-2025/';
                    $diwali25PhotoCount = count($diwali25Photos);
                    $diwali25VideoCount = count($diwali25Videos);
                @endphp

                <div class="diwali25-stats">
                    <div class="diwali25-stat"><strong>{{ $diwali25PhotoCount }}</strong><span>Photos</span></div>
                    <div class="diwali25-stat"><strong>{{ $diwali25VideoCount }}</strong><span>Videos</span></div>
                    <div class="diwali25-stat"><strong>{{ $diwali25PhotoCount + $diwali25VideoCount }}</strong><span>Total Memories</span></div>
                </div>
            </div>

            <div class="diwali25-filters" role="group" aria-label="Filter gallery">
                <button type="button" class="diwali25-filter active" data-filter="all">All Memories</button>
                <button type="button" class="diwali25-filter" data-filter="photo">📸 Photos</button>
                <button type="button" class="diwali25-filter" data-filter="video">🎬 Videos</button>
            </div>

            <div class="diwali25-grid" id="diwali25Grid">
                @forelse($diwali25Photos as $photo)
                    @php
                        $photoFile = is_array($photo) ? ($photo['file'] ?? '') : $photo;
                        $photoTitle = is_array($photo) ? ($photo['title'] ?? 'Diwali Celebration 2025') : 'Diwali Celebration 2025';
                    @endphp
                    @if($photoFile)
                        <div class="diwali25-card" data-type="photo" data-full="{{ asset($diwali25PhotoPath . $photoFile) }}" data-title="{{ $photoTitle }}">
                            <img src="{{ asset($diwali25PhotoPath . $photoFile) }}" alt="{{ $photoTitle }} - Softmech India Pvt. Ltd." loading="lazy">
                            <div class="diwali25-caption">{{ $photoTitle }}</div>
                        </div>
                    @endif
                @empty
                    <div class="diwali25-empty">Diwali 2025 photos will be added here soon.</div>
                @endforelse

                @foreach($diwali25Videos as $videoItem)
                    @php
                        $videoFile = is_array($videoItem) ? ($videoItem['file'] ?? '') : $videoItem;
                        $videoTitle = is_array($videoItem) ? ($videoItem['title'] ?? 'Diwali Celebration Video 2025') : 'Diwali Celebration Video 2025';
                        $videoPoster = is_array($videoItem) ? ($videoItem['poster'] ?? '') : '';
                    @endphp
                    @if($videoFile)
                        <div class="diwali25-card" data-type="video" data-full="{{ asset($diwali25VideoPath . $videoFile) }}" data-title="{{ $videoTitle }}">
                            @if($videoPoster)
                                <img src="{{ asset($diwali25PhotoPath . $videoPoster) }}" alt="{{ $videoTitle }}" loading="lazy">
                            @else
                                <div style="height:245px;display:grid;place-items:center;background:linear-gradient(135deg,#f7d58d,#e9b4c8,#b8a2d9);font-size:42px">▶</div>
                            @endif
                            <span class="diwali25-play">▶</span>
                            <div class="diwali25-caption">{{ $videoTitle }}</div>
                        </div>
                    @endif
                @endforeach

                @if($diwali25PhotoCount === 0 && $diwali25VideoCount === 0)
                    <div class="diwali25-empty">Gallery media is not added yet. Add your Diwali 2025 photo and video filenames to display them here.</div>
                @endif
            </div>
        </div>
    </section>

    <div class="diwali25-lightbox" id="diwali25Lightbox" aria-hidden="true">
        <div class="diwali25-lightbox-inner">
            <button type="button" class="diwali25-close" id="diwali25Close" aria-label="Close">&times;</button>
            <img id="diwali25PreviewImage" src="" alt="" style="display:none">
            <video id="diwali25PreviewVideo" controls playsinline style="display:none"></video>
            <div class="diwali25-lightbox-caption" id="diwali25PreviewCaption"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filters = document.querySelectorAll('.diwali25-filter');
    const cards = document.querySelectorAll('.diwali25-card');
    const lightbox = document.getElementById('diwali25Lightbox');
    const image = document.getElementById('diwali25PreviewImage');
    const video = document.getElementById('diwali25PreviewVideo');
    const caption = document.getElementById('diwali25PreviewCaption');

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
            caption.textContent = card.dataset.title || 'Diwali Celebration 2025';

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

    function closeDiwali25Lightbox() {
        lightbox.classList.remove('open');
        lightbox.setAttribute('aria-hidden', 'true');
        video.pause();
        video.removeAttribute('src');
        video.load();
        image.removeAttribute('src');
        document.body.style.overflow = '';
    }

    document.getElementById('diwali25Close').addEventListener('click', closeDiwali25Lightbox);
    lightbox.addEventListener('click', function (event) {
        if (event.target === lightbox) closeDiwali25Lightbox();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeDiwali25Lightbox();
    });
});
</script>
@endsection
