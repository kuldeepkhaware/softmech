@extends('layouts.app')

@section('title', 'Internship Programs | Careers | Softmech Solutions')

@section('content')
@php
    // Update these program details as per active internship batches.
    $internshipPrograms = $internshipPrograms ?? [
        [
            'title' => 'PHP / Web Development Internship',
            'department' => 'Software Development',
            'duration' => '3 Months',
            'mode' => 'On-site',
            'location' => 'Greater Noida, Uttar Pradesh',
            'eligibility' => 'Students and freshers interested in web development',
            'description' => 'Get practical exposure to website development and understand how real-world web applications are planned, developed, tested and maintained.',
            'skills' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL', 'Basic MVC concepts'],
        ],
    ];
@endphp

<style>
    .internship-page { color:#27334b; }
    .internship-hero { position:relative;overflow:hidden;padding:105px 0 95px;background:linear-gradient(110deg,rgba(18,35,81,.96),rgba(39,61,132,.88)),url('{{ asset('assets/images/internship/internship-hero.jpg') }}') center/cover no-repeat; }
    .internship-hero:before,.internship-hero:after { content:"";position:absolute;border:1px solid rgba(255,255,255,.14);border-radius:50%; }
    .internship-hero:before { width:430px;height:430px;right:-110px;top:-190px; }
    .internship-hero:after { width:290px;height:290px;right:80px;bottom:-210px; }
    .internship-hero .container { position:relative;z-index:1; }
    .internship-eyebrow { display:inline-flex;align-items:center;gap:10px;color:#ffd36b;font-size:13px;font-weight:800;letter-spacing:2px;text-transform:uppercase;margin-bottom:17px; }
    .internship-eyebrow:before { content:"";width:28px;height:2px;background:#f2a900; }
    .internship-hero h1 { color:#fff;font-size:clamp(36px,5vw,58px);font-weight:800;line-height:1.12;margin:0 0 18px; }
    .internship-hero p { max-width:680px;color:rgba(255,255,255,.82);font-size:17px;line-height:1.8;margin:0 0 26px; }
    .internship-hero-btn { display:inline-flex;align-items:center;gap:10px;padding:13px 22px;border-radius:6px;background:#f2a900;color:#17264e!important;text-decoration:none!important;font-size:13px;font-weight:800;transition:all .2s ease; }
    .internship-hero-btn:hover { background:#fff;transform:translateY(-2px); }
    .internship-section { padding:82px 0; }
    .internship-section.soft-bg { background:#f7f8fc; }
    .internship-heading { max-width:720px;margin:0 auto 42px;text-align:center; }
    .internship-heading span { color:#d99500;font-size:12px;font-weight:800;letter-spacing:1.8px;text-transform:uppercase; }
    .internship-heading h2 { color:#17264e;font-size:clamp(28px,3vw,40px);font-weight:800;margin:10px 0 12px; }
    .internship-heading p { color:#6c778b;line-height:1.8;margin:0; }
    .internship-benefit { height:100%;padding:28px 25px;background:#fff;border:1px solid #e9edf4;border-radius:13px;box-shadow:0 8px 28px rgba(23,38,78,.045);transition:all .25s ease; }
    .internship-benefit:hover { transform:translateY(-5px);box-shadow:0 15px 35px rgba(23,38,78,.09); }
    .internship-benefit .icon { width:52px;height:52px;display:flex;align-items:center;justify-content:center;border-radius:12px;background:#fff4d6;color:#c58b00;font-size:21px;margin-bottom:17px; }
    .internship-benefit h3 { color:#17264e;font-size:18px;font-weight:800;margin:0 0 9px; }
    .internship-benefit p { color:#6d788c;font-size:14px;line-height:1.75;margin:0; }
    .internship-card { height:100%;padding:28px;background:#fff;border:1px solid #e8ebf2;border-radius:14px;box-shadow:0 8px 30px rgba(23,38,78,.05);transition:all .25s ease; }
    .internship-card:hover { transform:translateY(-5px);box-shadow:0 16px 38px rgba(23,38,78,.1); }
    .internship-card h3 { color:#17264e;font-size:21px;font-weight:800;margin:0 0 15px; }
    .internship-meta { display:flex;flex-wrap:wrap;gap:9px;margin-bottom:17px; }
    .internship-meta span { display:inline-flex;align-items:center;gap:7px;padding:7px 10px;border-radius:30px;background:#f2f4fa;color:#58647a;font-size:11px;font-weight:700; }
    .internship-meta i { color:#d99500; }
    .internship-card p { color:#6d788c;font-size:14px;line-height:1.8;margin:0 0 15px; }
    .internship-card h4 { color:#273653;font-size:13px;font-weight:800;margin:18px 0 10px; }
    .internship-skills { display:flex;flex-wrap:wrap;gap:8px;list-style:none;padding:0;margin:0 0 22px; }
    .internship-skills li { padding:6px 10px;border:1px solid #e9edf4;border-radius:5px;background:#f8f9fc;color:#58647a;font-size:11px; }
    .internship-apply { display:inline-flex;align-items:center;gap:9px;padding:11px 18px;border-radius:6px;background:#f2a900;color:#17264e!important;text-decoration:none!important;font-size:12px;font-weight:800;transition:all .2s ease; }
    .internship-apply:hover { background:#17264e;color:#fff!important; }
    .internship-steps { counter-reset:internstep; }
    .internship-step { position:relative;height:100%;padding:26px 22px 24px;background:#fff;border:1px solid #e9edf4;border-radius:12px; }
    .internship-step:before { counter-increment:internstep;content:"0" counter(internstep);display:block;color:#d99500;font-size:25px;font-weight:900;margin-bottom:13px; }
    .internship-step h3 { color:#17264e;font-size:17px;font-weight:800;margin:0 0 8px; }
    .internship-step p { color:#6d788c;font-size:13px;line-height:1.7;margin:0; }
    .internship-cta { padding:65px 0;background:#17264e; }
    .internship-cta h2 { color:#fff;font-size:30px;font-weight:800;margin:0 0 10px; }
    .internship-cta p { color:rgba(255,255,255,.75);line-height:1.7;margin:0; }
    @media(max-width:767px) {
        .internship-hero { padding:75px 0 68px; }
        .internship-section { padding:60px 0; }
        .internship-cta .container { text-align:center; }
        .internship-cta .internship-apply { margin-top:20px; }
    }
</style>

<div class="internship-page">
    <section class="internship-hero">
        <div class="container">
            <div class="internship-eyebrow">Start Your Journey</div>
            <h1>Learn. Build.<br>Grow With Softmech.</h1>
            <p>Turn your knowledge into practical experience. Explore internship opportunities, work on real-world tasks and learn alongside our team.</p>
            <a href="#internship-programs" class="internship-hero-btn">Explore Programs <i class="fas fa-arrow-down"></i></a>
        </div>
    </section>

    <section class="internship-section">
        <div class="container">
            <div class="internship-heading">
                <span>Why Intern With Us</span>
                <h2>Make Learning Practical</h2>
                <p>Our internship programs are designed to help students and freshers understand professional work environments and strengthen their practical skills.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="internship-benefit">
                        <div class="icon"><i class="fas fa-laptop-code"></i></div>
                        <h3>Practical Exposure</h3>
                        <p>Understand how real projects are approached and how technical concepts are used in day-to-day work.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="internship-benefit">
                        <div class="icon"><i class="fas fa-user-graduate"></i></div>
                        <h3>Guidance & Learning</h3>
                        <p>Learn from team members, ask questions and build confidence as you develop your skills.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="internship-benefit">
                        <div class="icon"><i class="fas fa-rocket"></i></div>
                        <h3>Career Readiness</h3>
                        <p>Improve your problem-solving, communication and workplace skills for your next career step.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="internship-section soft-bg" id="internship-programs">
        <div class="container">
            <div class="internship-heading">
                <span>Explore Opportunities</span>
                <h2>Our Internship Programs</h2>
                <p>Explore the programs currently listed below. Program availability and details can be updated as new batches are announced.</p>
            </div>

            <div class="row g-4">
                @forelse($internshipPrograms as $program)
                    <div class="col-lg-6">
                        <article class="internship-card">
                            <h3>{{ $program['title'] ?? 'Internship Program' }}</h3>
                            <div class="internship-meta">
                                @if(!empty($program['department'])) <span><i class="fas fa-layer-group"></i>{{ $program['department'] }}</span> @endif
                                @if(!empty($program['duration'])) <span><i class="far fa-clock"></i>{{ $program['duration'] }}</span> @endif
                                @if(!empty($program['mode'])) <span><i class="fas fa-building"></i>{{ $program['mode'] }}</span> @endif
                                @if(!empty($program['location'])) <span><i class="fas fa-map-marker-alt"></i>{{ $program['location'] }}</span> @endif
                            </div>
                            @if(!empty($program['description'])) <p>{{ $program['description'] }}</p> @endif
                            @if(!empty($program['eligibility']))
                                <p><strong>Who can apply:</strong> {{ $program['eligibility'] }}</p>
                            @endif
                            @if(!empty($program['skills']))
                                <h4>Skills / Areas of Learning</h4>
                                <ul class="internship-skills">
                                    @foreach($program['skills'] as $skill)
                                        <li>{{ $skill }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            <a href="{{ $program['apply_url'] ?? url('/resume') }}" class="internship-apply">Apply for Internship <i class="fas fa-arrow-right"></i></a>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="internship-benefit text-center">
                            <i class="fas fa-graduation-cap mb-3" style="font-size:32px;color:#d99500;"></i>
                            <h3>No Active Internship Programs</h3>
                            <p>Please check again soon or submit your resume for future opportunities.</p>
                            <a href="{{ url('/resume') }}" class="internship-apply mt-3">Submit Your Resume <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="internship-section">
        <div class="container">
            <div class="internship-heading">
                <span>How It Works</span>
                <h2>Our Application Process</h2>
                <p>A simple process to help us understand your interests, skills and learning goals.</p>
            </div>
            <div class="row g-3 internship-steps">
                <div class="col-lg-3 col-md-6"><div class="internship-step"><h3>Submit Your Resume</h3><p>Share your updated resume and contact details with our team.</p></div></div>
                <div class="col-lg-3 col-md-6"><div class="internship-step"><h3>Profile Review</h3><p>Our team reviews your profile against the program requirements.</p></div></div>
                <div class="col-lg-3 col-md-6"><div class="internship-step"><h3>Discussion</h3><p>Shortlisted candidates may be contacted for a discussion.</p></div></div>
                <div class="col-lg-3 col-md-6"><div class="internship-step"><h3>Program Start</h3><p>Selected candidates receive further details about the internship.</p></div></div>
            </div>
        </div>
    </section>

    <section class="internship-cta">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-4">
            <div>
                <h2>Ready to Start Learning?</h2>
                <p>Share your resume with us and take the first step towards practical experience.</p>
            </div>
            <a href="{{ url('/resume') }}" class="internship-apply">Submit Your Resume <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>
</div>
@endsection
