@extends('layouts.app')

@section('title', 'Life at Softmech | Careers | Softmech Solutions')

@section('content')
@php
    // Replace these sample items with actual company photos when available.
    $lifeGallery = $lifeGallery ?? [
        ['image' => 'assets/images/life-at-softmech/team.jpg', 'title' => 'Our Team', 'category' => 'Team'],
        ['image' => 'assets/images/life-at-softmech/celebration.jpg', 'title' => 'Festivals & Celebrations', 'category' => 'Celebrations'],
        ['image' => 'assets/images/life-at-softmech/events.jpg', 'title' => 'Team Events', 'category' => 'Events'],
        ['image' => 'assets/images/life-at-softmech/workspace.jpg', 'title' => 'Our Workplace', 'category' => 'Workplace'],
        ['image' => 'assets/images/life-at-softmech/activities.jpg', 'title' => 'Fun Activities', 'category' => 'Activities'],
        ['image' => 'assets/images/life-at-softmech/teamwork.jpg', 'title' => 'Teamwork', 'category' => 'Team'],
    ];
@endphp

<style>
    .life-softmech { color:#27334b; }
    .life-hero { position:relative; overflow:hidden; padding:108px 0 100px; background:linear-gradient(110deg,rgba(18,35,81,.96),rgba(39,61,132,.87)),url('{{ asset('assets/images/life-at-softmech/life-hero.jpg') }}') center/cover no-repeat; }
    .life-hero:before,.life-hero:after { content:"";position:absolute;border:1px solid rgba(255,255,255,.15);border-radius:50%; }
    .life-hero:before { width:440px;height:440px;right:-100px;top:-210px; }
    .life-hero:after { width:300px;height:300px;right:80px;bottom:-220px; }
    .life-hero .container { position:relative;z-index:1; }
    .life-eyebrow { display:inline-flex;align-items:center;gap:10px;color:#ffd36b;font-size:13px;font-weight:800;letter-spacing:2px;text-transform:uppercase;margin-bottom:17px; }
    .life-eyebrow:before { content:"";width:28px;height:2px;background:#f2a900; }
    .life-hero h1 { color:#fff;font-size:clamp(37px,5vw,60px);font-weight:800;line-height:1.12;margin:0 0 18px; }
    .life-hero p { max-width:680px;color:rgba(255,255,255,.82);font-size:17px;line-height:1.8;margin:0; }
    .life-section { padding:82px 0; }
    .life-section.soft-bg { background:#f7f8fc; }
    .life-heading { max-width:720px;margin:0 auto 42px;text-align:center; }
    .life-heading span { color:#d99500;font-size:12px;font-weight:800;letter-spacing:1.8px;text-transform:uppercase; }
    .life-heading h2 { color:#17264e;font-size:clamp(28px,3vw,40px);font-weight:800;margin:10px 0 12px; }
    .life-heading p { color:#6c778b;line-height:1.8;margin:0; }
    .life-intro-card { height:100%;padding:30px;border:1px solid #e9edf4;border-radius:14px;background:#fff;box-shadow:0 8px 28px rgba(23,38,78,.045);transition:all .25s ease; }
    .life-intro-card:hover { transform:translateY(-5px);box-shadow:0 15px 35px rgba(23,38,78,.09); }
    .life-icon { width:54px;height:54px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:#fff4d6;color:#c58b00;font-size:21px;margin-bottom:19px; }
    .life-intro-card h3 { color:#17264e;font-size:19px;font-weight:800;margin:0 0 10px; }
    .life-intro-card p { color:#6d788c;font-size:14px;line-height:1.8;margin:0; }
    .life-gallery-grid { display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px; }
    .life-gallery-item { position:relative;overflow:hidden;min-height:245px;border-radius:13px;background:#e9edf5;box-shadow:0 8px 25px rgba(23,38,78,.08); }
    .life-gallery-item img { width:100%;height:100%;min-height:245px;object-fit:cover;display:block;transition:transform .55s ease; }
    .life-gallery-item:hover img { transform:scale(1.07); }
    .life-gallery-item:after { content:"";position:absolute;inset:35% 0 0;background:linear-gradient(transparent,rgba(12,24,55,.82));pointer-events:none; }
    .life-gallery-caption { position:absolute;z-index:1;left:20px;right:20px;bottom:18px;color:#fff;font-size:17px;font-weight:800; }
    .life-gallery-caption small { display:block;color:#ffd36b;font-size:10px;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:5px; }
    .life-gallery-empty { grid-column:1/-1;padding:35px 20px;text-align:center;border:1px dashed #cbd2df;border-radius:12px;color:#758096; }
    .life-gallery-empty i { display:block;color:#d99500;font-size:30px;margin-bottom:12px; }
    .life-quote { padding:35px;border-left:4px solid #f2a900;background:#fff;border-radius:0 12px 12px 0;box-shadow:0 8px 28px rgba(23,38,78,.05); }
    .life-quote p { color:#35415a;font-size:19px;line-height:1.8;font-weight:600;margin:0 0 12px; }
    .life-quote span { color:#d99500;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase; }
    .life-cta { padding:65px 0;background:#17264e; }
    .life-cta h2 { color:#fff;font-size:30px;font-weight:800;margin:0 0 10px; }
    .life-cta p { color:rgba(255,255,255,.75);line-height:1.7;margin:0; }
    .life-cta a { display:inline-flex;align-items:center;gap:10px;padding:13px 22px;border-radius:6px;background:#f2a900;color:#17264e!important;text-decoration:none!important;font-size:13px;font-weight:800;transition:all .2s ease; }
    .life-cta a:hover { background:#fff;transform:translateY(-2px); }
    @media(max-width:991px) { .life-gallery-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(max-width:767px) {
        .life-hero { padding:75px 0 68px; }
        .life-section { padding:60px 0; }
        .life-gallery-grid { grid-template-columns:1fr;gap:16px; }
        .life-gallery-item,.life-gallery-item img { min-height:230px; }
        .life-cta .container { text-align:center; }
        .life-cta a { margin-top:22px; }
    }
</style>

<div class="life-softmech">
    <section class="life-hero">
        <div class="container">
            <div class="life-eyebrow">Life at Softmech</div>
            <h1>Work Together.<br>Grow Together.</h1>
            <p>At Softmech, we believe great work happens when people feel valued, supported and inspired. Discover the people, experiences and moments that make our workplace special.</p>
        </div>
    </section>

    <section class="life-section">
        <div class="container">
            <div class="life-heading">
                <span>Our Workplace</span>
                <h2>More Than Just a Workplace</h2>
                <p>We bring people together through collaboration, learning and shared achievements. Every team member contributes to the ideas and solutions we build together.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="life-intro-card">
                        <div class="life-icon"><i class="fas fa-users"></i></div>
                        <h3>People First</h3>
                        <p>We value every individual, encourage open communication and believe every contribution makes a difference.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="life-intro-card">
                        <div class="life-icon"><i class="fas fa-lightbulb"></i></div>
                        <h3>Learn & Innovate</h3>
                        <p>We encourage curiosity, new ideas and continuous learning to help our people and our work move forward.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="life-intro-card">
                        <div class="life-icon"><i class="fas fa-handshake"></i></div>
                        <h3>One Team</h3>
                        <p>Collaboration and mutual support help us solve challenges and celebrate achievements as one team.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="life-section soft-bg">
        <div class="container">
            <div class="life-heading">
                <span>Moments at Softmech</span>
                <h2>Life in Pictures</h2>
                <p>Take a look at the celebrations, team activities and everyday moments that bring our workplace to life.</p>
            </div>

            <div class="life-gallery-grid">
                @forelse($lifeGallery as $item)
                    <div class="life-gallery-item">
                        <img
                            src="{{ asset($item['image'] ?? 'assets/images/life-at-softmech/placeholder.jpg') }}"
                            alt="{{ $item['title'] ?? 'Life at Softmech' }}"
                            loading="lazy"
                            onerror="this.style.display='none'; this.parentElement.classList.add('life-gallery-fallback');"
                        >
                        <div class="life-gallery-caption">
                            <small>{{ $item['category'] ?? 'Life at Softmech' }}</small>
                            {{ $item['title'] ?? 'Our Moments' }}
                        </div>
                    </div>
                @empty
                    <div class="life-gallery-empty">
                        <i class="fas fa-images"></i>
                        <h3>Photos Coming Soon</h3>
                        <p>Our team moments and workplace memories will be shared here soon.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="life-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-5">
                    <div class="life-heading text-lg-start mb-0">
                        <span>Our Culture</span>
                        <h2>Good People. Shared Goals. Great Work.</h2>
                        <p>We are building a workplace where teamwork, responsibility and a positive attitude help everyone do meaningful work and keep growing.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="life-quote">
                        <p>“Success is a team effort. We move forward by supporting one another, sharing ideas and celebrating every milestone together.”</p>
                        <span>Life at Softmech</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="life-cta">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-4">
            <div>
                <h2>Want to Be Part of Our Team?</h2>
                <p>Explore opportunities and take the next step in your career with Softmech.</p>
            </div>
            <a href="{{ url('/current-openings') }}">Explore Current Openings <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>
</div>
@endsection
