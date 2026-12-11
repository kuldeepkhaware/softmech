@extends('layouts.app')

@section('title', 'Current Openings | Careers | Softmech Solutions')

@section('content')
@php
    // Add or update job openings here, or pass $openings from your controller.
    $openings = $openings ?? [
        [
            'title' => 'IT Support / Coordinator',
            'department' => 'IT Support',
            'location' => 'Greater Noida, Uttar Pradesh',
            'experience' => 'Fresher – 1 Year',
            'employment' => 'Full Time',
            'work_mode' => 'On-site',
            'description' => 'We are looking for a motivated candidate with basic IT knowledge and good coordination skills to support day-to-day technical and operational activities.',
            'skills' => ['Basic IT knowledge', 'MS Word & Excel', 'Email communication', 'HTML, CSS & JavaScript basics', 'PHP / MVC understanding'],
            'apply_url' => url('/careers'),
        ],
    ];
@endphp

<style>
    .openings-page { --opening-primary:#263b80; --opening-accent:#f2a900; color:#263247; }
    .openings-hero {
        position:relative; overflow:hidden; padding:105px 0 95px;
        background:linear-gradient(115deg,rgba(19,35,82,.96),rgba(38,59,128,.88)),
        url('{{ asset('assets/images/careers/careers-bg.jpg') }}') center/cover no-repeat;
    }
    .openings-hero:before,.openings-hero:after { content:""; position:absolute; border:1px solid rgba(255,255,255,.13); border-radius:50%; }
    .openings-hero:before { width:420px;height:420px;right:-110px;top:-170px; }
    .openings-hero:after { width:300px;height:300px;right:40px;bottom:-210px; }
    .openings-hero .container { position:relative;z-index:1; }
    .openings-kicker { display:inline-flex;align-items:center;gap:9px;color:#ffd36b;font-size:13px;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:17px; }
    .openings-kicker:before { content:"";width:27px;height:2px;background:#f2a900; }
    .openings-hero h1 { color:#fff;font-size:clamp(36px,5vw,58px);font-weight:800;line-height:1.12;margin:0 0 18px; }
    .openings-hero p { color:rgba(255,255,255,.82);font-size:17px;line-height:1.8;max-width:650px;margin:0; }
    .openings-section { padding:85px 0; background:#f7f8fc; }
    .openings-heading { text-align:center;max-width:700px;margin:0 auto 42px; }
    .openings-heading .eyebrow { color:#d99500;font-weight:700;text-transform:uppercase;letter-spacing:1.7px;font-size:12px; }
    .openings-heading h2 { color:#17264e;font-size:clamp(28px,3vw,40px);font-weight:800;margin:10px 0 12px; }
    .openings-heading p { color:#68748a;line-height:1.75;margin:0; }
    .opening-card { background:#fff;border:1px solid #e8ebf2;border-radius:15px;padding:30px;margin-bottom:22px;box-shadow:0 8px 30px rgba(23,38,78,.045);transition:transform .25s ease,box-shadow .25s ease; }
    .opening-card:hover { transform:translateY(-5px);box-shadow:0 16px 38px rgba(23,38,78,.10); }
    .opening-card-top { display:flex;justify-content:space-between;align-items:flex-start;gap:20px;margin-bottom:18px; }
    .opening-card h3 { color:#17264e;font-size:23px;font-weight:750;margin:0 0 12px; }
    .opening-tags { display:flex;flex-wrap:wrap;gap:9px; }
    .opening-tag { display:inline-flex;align-items:center;gap:7px;padding:7px 11px;border-radius:30px;background:#f2f4fa;color:#58647a;font-size:12px;font-weight:600; }
    .opening-tag i { color:#d99500; }
    .opening-badge { flex-shrink:0;background:#fff5d9;color:#936300;border-radius:30px;padding:8px 13px;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.6px; }
    .opening-card p { color:#69758a;line-height:1.75;margin:17px 0 16px; }
    .opening-skills { display:flex;flex-wrap:wrap;gap:8px;margin:0 0 22px;padding:0;list-style:none; }
    .opening-skills li { font-size:12px;color:#4e5c75;background:#f7f8fb;border:1px solid #e9edf4;padding:7px 10px;border-radius:5px; }
    .opening-actions { display:flex;justify-content:space-between;align-items:center;gap:15px;border-top:1px solid #edf0f5;padding-top:20px; }
    .opening-note { color:#8992a3;font-size:12px; }
    .opening-apply { display:inline-flex;align-items:center;gap:10px;background:#f2a900;color:#17264e!important;padding:12px 21px;border-radius:6px;font-size:13px;font-weight:800;text-decoration:none!important;transition:all .2s ease; }
    .opening-apply:hover { background:#17264e;color:#fff!important;transform:translateY(-2px); }
    .no-openings { text-align:center;background:#fff;border:1px dashed #cbd2df;border-radius:14px;padding:45px 20px;color:#68748a; }
    .no-openings i { font-size:34px;color:#d99500;margin-bottom:12px; }
    .career-cta { padding:65px 0;background:#17264e; }
    .career-cta h2 { color:#fff;font-size:30px;font-weight:800;margin:0 0 10px; }
    .career-cta p { color:rgba(255,255,255,.72);margin:0;line-height:1.7; }
    .career-cta a { display:inline-flex;align-items:center;gap:9px;background:#f2a900;color:#17264e!important;text-decoration:none!important;padding:13px 22px;border-radius:6px;font-weight:800;font-size:13px; }
    @media(max-width:767px) {
        .openings-hero { padding:75px 0 68px; }
        .openings-section { padding:60px 0; }
        .opening-card { padding:22px 18px; }
        .opening-card-top,.opening-actions { flex-direction:column;align-items:flex-start; }
        .career-cta .container { text-align:center; }
        .career-cta a { margin-top:22px; }
    }
</style>

<div class="openings-page">
    <section class="openings-hero">
        <div class="container">
            <div class="openings-kicker">Careers at Softmech</div>
            <h1>Build Your Career<br>With Us</h1>
            <p>Be part of a team that builds technology-driven solutions. Explore our current opportunities and take the next step in your professional journey.</p>
        </div>
    </section>

    <section class="openings-section">
        <div class="container">
            <div class="openings-heading">
                <span class="eyebrow">Join Our Team</span>
                <h2>Current Openings</h2>
                <p>Find a role that matches your skills and interests. We welcome enthusiastic candidates who are ready to learn, contribute and grow with Softmech.</p>
            </div>

            @forelse($openings as $opening)
                <article class="opening-card">
                    <div class="opening-card-top">
                        <div>
                            <h3>{{ $opening['title'] ?? 'Open Position' }}</h3>
                            <div class="opening-tags">
                                @if(!empty($opening['department']))
                                    <span class="opening-tag"><i class="fas fa-layer-group"></i> {{ $opening['department'] }}</span>
                                @endif
                                @if(!empty($opening['location']))
                                    <span class="opening-tag"><i class="fas fa-map-marker-alt"></i> {{ $opening['location'] }}</span>
                                @endif
                                @if(!empty($opening['experience']))
                                    <span class="opening-tag"><i class="fas fa-briefcase"></i> {{ $opening['experience'] }}</span>
                                @endif
                                @if(!empty($opening['employment']))
                                    <span class="opening-tag"><i class="far fa-clock"></i> {{ $opening['employment'] }}</span>
                                @endif
                                @if(!empty($opening['work_mode']))
                                    <span class="opening-tag"><i class="fas fa-building"></i> {{ $opening['work_mode'] }}</span>
                                @endif
                            </div>
                        </div>
                        <span class="opening-badge">We're Hiring</span>
                    </div>

                    @if(!empty($opening['description']))
                        <p>{{ $opening['description'] }}</p>
                    @endif

                    @if(!empty($opening['skills']))
                        <ul class="opening-skills">
                            @foreach($opening['skills'] as $skill)
                                <li>{{ $skill }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="opening-actions">
                        <span class="opening-note">Apply now and our HR team will review your profile.</span>
                        <a class="opening-apply" href="{{ $opening['apply_url'] ?? url('/careers') }}">
                            Apply Now <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div class="no-openings">
                    <i class="fas fa-briefcase"></i>
                    <h3>No Current Openings</h3>
                    <p>There are no active vacancies at the moment. Please check again soon or share your CV with us.</p>
                    <a class="opening-apply" href="{{ url('/careers') }}">Submit Your CV <i class="fas fa-arrow-right"></i></a>
                </div>
            @endforelse
        </div>
    </section>

    <section class="career-cta">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-4">
            <div>
                <h2>Didn't find the right role?</h2>
                <p>Share your resume with us. We'll get in touch when a suitable opportunity comes up.</p>
            </div>
            <a href="{{ url('/careers') }}">Submit Your Resume <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>
</div>
@endsection
