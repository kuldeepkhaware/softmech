@extends('layouts.app')

@section('title', 'Video Gallery | Softmech India Pvt. Ltd.')

@section('content')
<style>
    .video-gallery-page{--vg-purple:#24113f;--vg-gold:#d8a94e;color:#342348;overflow:hidden}
    .vg-hero{position:relative;min-height:430px;display:flex;align-items:center;justify-content:center;text-align:center;padding:75px 20px;background:linear-gradient(100deg,rgba(25,10,43,.84),rgba(25,10,43,.48)),url('{{ asset('assets/images/video-gallery/video-gallery-hero.jpg') }}') center/cover no-repeat,var(--vg-purple)}
    .vg-hero:after{content:"";position:absolute;inset:15px;border:1px solid rgba(232,190,105,.55);pointer-events:none}
    .vg-hero-content{position:relative;max-width:850px;color:#fff}
    .vg-kicker{display:block;color:#f1ce83;font-size:13px;font-weight:800;letter-spacing:3px;text-transform:uppercase;margin-bottom:15px}
    .vg-hero h1{color:#fff;font-size:clamp(38px,6vw,68px);line-height:1.08;font-weight:800;margin:0 0 17px}
    .vg-hero h1 span{color:#f0c66e}
    .vg-hero p{color:#fff;font-size:17px;max-width:700px;margin:0 auto 25px}
    .vg-hero-btn{display:inline-block;border:1px solid #e8bd69;border-radius:40px;padding:13px 26px;color:#fff;text-decoration:none;font-weight:700;transition:.3s}
    .vg-hero-btn:hover{background:#e8bd69;color:#24113f;transform:translateY(-3px)}
    .vg-section{padding:75px 0 90px}
    .vg-heading{text-align:center;max-width:760px;margin:0 auto 35px}
    .vg-heading small{color:#b27b27;letter-spacing:2px;text-transform:uppercase;font-weight:800}
    .vg-heading h2{font-size:clamp(29px,4vw,43px);font-weight:800;color:#28183d;margin:9px 0 12px}
    .vg-heading p{color:#77717d;margin:0}
    .vg-count{display:inline-flex;align-items:center;gap:8px;background:#fff8eb;border:1px solid #f0e3cd;border-radius:30px;padding:9px 18px;margin-top:20px;color:#4b365e;font-weight:700}
    .vg-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
    .vg-card{position:relative;overflow:hidden;border-radius:14px;background:#f4f0e9;box-shadow:0 8px 25px rgba(34,20,45,.09);cursor:pointer;transition:transform .3s,box-shadow .3s}
    .vg-card:hover{transform:translateY(-6px);box-shadow:0 15px 32px rgba(34,20,45,.15)}
    .vg-thumb{height:245px;position:relative;overflow:hidden;background:linear-gradient(135deg,#39204f,#a64f86,#e7b65d);display:grid;place-items:center}
    .vg-thumb img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s}
    .vg-card:hover .vg-thumb img{transform:scale(1.06)}
    .vg-play{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:62px;height:62px;border-radius:50%;display:grid;place-items:center;background:rgba(255,255,255,.94);color:#4b205f;font-size:22px;padding-left:4px;box-shadow:0 5px 20px rgba(0,0,0,.2)}
    .vg-card-body{padding:18px 20px}
    .vg-card-body h3{font-size:17px;color:#2c1b3d;font-weight:800;margin:0 0 6px}
    .vg-card-body p{font-size:13px;color:#817887;margin:0}
    .vg-empty{grid-column:1/-1;padding:35px;text-align:center;background:#faf7f1;border-radius:12px;color:#756d7c}
    .vg-modal{position:fixed;inset:0;z-index:999999;background:rgba(8,4,15,.94);display:none;align-items:center;justify-content:center;padding:25px}
    .vg-modal.open{display:flex}
    .vg-modal-inner{position:relative;width:min(1100px,100%);text-align:center}
    .vg-modal video{width:100%;max-height:82vh;background:#000;border-radius:10px}
    .vg-close{position:absolute;right:0;top:-43px;background:none;border:0;color:#fff;font-size:35px;cursor:pointer}
    .vg-modal-title{color:#fff;margin-top:12px}
    @media(max-width:991px){.vg-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:600px){.vg-hero{min-height:360px;padding:60px 20px}.vg-section{padding:55px 0}.vg-grid{grid-template-columns:1fr;gap:16px}.vg-thumb{height:230px}}
</style>

<div class="video-gallery-page">
    <section class="vg-hero">
        <div class="vg-hero-content">
            <span class="vg-kicker">Softmech India Pvt. Ltd.</span>
            <h1>Our <span>Video Gallery</span></h1>
            <p>Explore our company moments, celebrations, events, product showcases and stories through videos.</p>
            <a href="#all-videos" class="vg-hero-btn">Watch Our Videos &nbsp; ↓</a>
        </div>
    </section>

    <section class="vg-section" id="all-videos">
        <div class="container">
            <div class="vg-heading">
                <small>Watch &amp; Explore</small>
                <h2>Stories in Motion</h2>
                <p>Discover the people, milestones and moments that make the Softmech journey special.</p>
                @php
                    /*
                     * Pass $videos from the controller, or define filenames here.
                     * Video files: public/assets/videos/gallery/
                     * Thumbnail images: public/assets/images/video-gallery/
                     *
                     * Each item may be a filename string or:
                     * ['file' => 'video.mp4', 'title' => 'Video title',
                     *  'description' => 'Short description', 'thumbnail' => 'thumb.jpg']
                     */
                    $videos = $videos ?? [];
                    $videoPath = 'assets/videos/gallery/';
                    $thumbnailPath = 'assets/images/video-gallery/';
                @endphp
                <div class="vg-count">▶ &nbsp; {{ count($videos) }} Videos</div>
            </div>

            <div class="vg-grid">
                @forelse($videos as $videoItem)
                    @php
                        $videoFile = is_array($videoItem) ? ($videoItem['file'] ?? '') : $videoItem;
                        $videoTitle = is_array($videoItem) ? ($videoItem['title'] ?? 'Softmech Video') : pathinfo($videoFile, PATHINFO_FILENAME);
                        $videoDescription = is_array($videoItem) ? ($videoItem['description'] ?? 'Softmech India Pvt. Ltd.') : 'Softmech India Pvt. Ltd.';
                        $videoThumbnail = is_array($videoItem) ? ($videoItem['thumbnail'] ?? '') : '';
                    @endphp
                    @if($videoFile)
                        <article class="vg-card"
                                 data-video="{{ asset($videoPath . $videoFile) }}"
                                 data-title="{{ $videoTitle }}">
                            <div class="vg-thumb">
                                @if($videoThumbnail)
                                    <img src="{{ asset($thumbnailPath . $videoThumbnail) }}" alt="{{ $videoTitle }}" loading="lazy">
                                @else
                                    <span style="color:#fff;font-size:48px" aria-hidden="true">▶</span>
                                @endif
                                <span class="vg-play" aria-hidden="true">▶</span>
                            </div>
                            <div class="vg-card-body">
                                <h3>{{ $videoTitle }}</h3>
                                <p>{{ $videoDescription }}</p>
                            </div>
                        </article>
                    @endif
                @empty
                    <div class="vg-empty">Videos will be added here soon. Add video filenames to the <code>$videos</code> array in your controller.</div>
                @endforelse
            </div>
        </div>
    </section>

    <div class="vg-modal" id="vgModal" aria-hidden="true">
        <div class="vg-modal-inner">
            <button type="button" class="vg-close" id="vgClose" aria-label="Close">&times;</button>
            <video id="vgPlayer" controls playsinline></video>
            <div class="vg-modal-title" id="vgModalTitle"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('vgModal');
    const player = document.getElementById('vgPlayer');
    const title = document.getElementById('vgModalTitle');

    document.querySelectorAll('.vg-card').forEach(function (card) {
        card.addEventListener('click', function () {
            player.src = card.dataset.video;
            title.textContent = card.dataset.title || 'Softmech Video';
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            player.play().catch(() => {});
        });
    });

    function closeVideo() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        player.pause();
        player.removeAttribute('src');
        player.load();
        document.body.style.overflow = '';
    }

    document.getElementById('vgClose').addEventListener('click', closeVideo);
    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeVideo();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeVideo();
    });
});
</script>
@endsection
