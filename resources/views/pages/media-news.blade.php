@extends('layouts.app')

@section('content')
<style>
.media-news-page{--mn-navy:#173653;--mn-blue:#286ca5;--mn-teal:#159b91;color:#4b5b6c;background:#fff}
.media-news-page .mn-hero{position:relative;min-height:520px;padding:95px 0;display:flex;align-items:center;overflow:hidden;background:linear-gradient(105deg,rgba(13,35,61,.94),rgba(28,86,135,.76)),url('{{ asset("assets/images/media-news/media-news-hero.png") }}') center/cover no-repeat;color:#fff}
.media-news-page .mn-hero-content{position:relative;z-index:1;max-width:780px}
.media-news-page .mn-eyebrow{display:inline-flex;gap:9px;padding:9px 15px;border:1px solid rgba(255,255,255,.4);border-radius:30px;color:#e1f6f3;font-size:12px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase}
.media-news-page .mn-hero h1{font-size:clamp(36px,5vw,58px);font-weight:800;line-height:1.12;margin:22px 0;color:#fff}
.media-news-page .mn-hero p{max-width:700px;color:rgba(255,255,255,.87);font-size:17px;line-height:1.8}
.media-news-page .mn-btn{display:inline-flex;align-items:center;gap:10px;padding:14px 24px;background:linear-gradient(90deg,#159b91,#2477b8);border-radius:7px;color:#fff;text-decoration:none;font-weight:700;transition:.25s}
.media-news-page .mn-btn:hover{transform:translateY(-3px);color:#fff}
.media-news-page .mn-section{padding:78px 0;background:#fff}
.media-news-page .mn-soft{background:#f3f7fb}
.media-news-page .mn-kicker{font-size:12px;font-weight:800;letter-spacing:1.6px;text-transform:uppercase;color:var(--mn-teal)}
.media-news-page .mn-heading{font-size:clamp(29px,3.5vw,42px);line-height:1.2;font-weight:800;color:var(--mn-navy);margin:12px 0 15px}
.media-news-page .mn-intro{max-width:780px;color:#718093;line-height:1.8}
.media-news-page .mn-card{height:100%;overflow:hidden;border:1px solid #e5ecf3;border-radius:15px;background:#fff;box-shadow:0 10px 32px rgba(20,49,83,.055);transition:.28s}
.media-news-page .mn-card:hover{transform:translateY(-5px);box-shadow:0 18px 38px rgba(20,49,83,.11)}
.media-news-page .mn-card-img{height:205px;background-position:center;background-size:cover;background-color:#e5edf5}
.media-news-page .mn-card-body{padding:25px}
.media-news-page .mn-tag{display:inline-block;padding:6px 10px;border-radius:20px;background:#e5f6f3;color:#087d75;font-size:11px;font-weight:800;letter-spacing:.6px;text-transform:uppercase}
.media-news-page .mn-card h3{font-size:19px;font-weight:800;color:var(--mn-navy);margin:13px 0 9px}
.media-news-page .mn-card p{font-size:14px;line-height:1.75;color:#758296;margin:0}
.media-news-page .mn-link{display:inline-flex;align-items:center;gap:7px;margin-top:17px;color:#167e91;text-decoration:none;font-size:13px;font-weight:800}
.media-news-page .mn-link:hover{color:#173653}
.media-news-page .mn-feature{height:100%;padding:36px;border-radius:17px;background:linear-gradient(145deg,#173653,#245f91);color:#fff}
.media-news-page .mn-feature h2{font-size:30px;line-height:1.2;font-weight:800;color:#fff;margin:12px 0}
.media-news-page .mn-feature p{color:rgba(255,255,255,.82);line-height:1.8}
.media-news-page .mn-feature-list{list-style:none;padding:0;margin:20px 0 0}
.media-news-page .mn-feature-list li{display:flex;gap:10px;padding:10px 0;border-bottom:1px solid rgba(255,255,255,.14);color:#fff}
.media-news-page .mn-feature-list i{color:#72ddd1;font-size:19px}
.media-news-page .mn-gallery{display:grid;grid-template-columns:1.2fr 1fr 1fr;gap:16px}
.media-news-page .mn-gallery-item{height:220px;border-radius:14px;background-position:center;background-size:cover;position:relative;overflow:hidden;background-color:#e5edf5}
.media-news-page .mn-gallery-item:after{content:"";position:absolute;inset:35% 0 0;background:linear-gradient(transparent,rgba(13,30,52,.78))}
.media-news-page .mn-gallery-item span{position:absolute;z-index:1;bottom:17px;left:18px;color:#fff;font-weight:800}
.media-news-page .mn-gallery-item:nth-child(1){background-image:url('{{ asset("assets/images/media-news/media-gallery-1.jpg") }}')}
.media-news-page .mn-gallery-item:nth-child(2){background-image:url('{{ asset("assets/images/media-news/media-gallery-2.jpg") }}')}
.media-news-page .mn-gallery-item:nth-child(3){background-image:url('{{ asset("assets/images/media-news/media-gallery-3.jpg") }}')}
.media-news-page .mn-cta{padding:55px 28px;border-radius:18px;background:linear-gradient(110deg,#e8f6f5,#edf3fc);text-align:center}
.media-news-page .mn-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--mn-navy);margin-bottom:13px}
.media-news-page .mn-cta p{max-width:720px;margin:0 auto 23px;color:#6f7f91;line-height:1.8}
.media-news-page .mn-section{display:block!important;width:100%;color:#4b5b6c!important}
.media-news-page .mn-section:not(.mn-soft){background:#fff!important}
.media-news-page .mn-section.mn-soft{background:#f3f7fb!important}
.media-news-page .mn-heading,.media-news-page .mn-card h3{color:#173653!important}
.media-news-page .mn-card{background:#fff!important;border:1px solid #e5ecf3!important}
.media-news-page .mn-feature{background:linear-gradient(145deg,#173653,#245f91)!important}
.media-news-page .mn-feature h2,.media-news-page .mn-feature p,.media-news-page .mn-feature li{color:#fff!important}
.media-news-page .mn-cta{background:linear-gradient(110deg,#e8f6f5,#edf3fc)!important}
@media(max-width:767px){.media-news-page .mn-hero{min-height:450px;padding:68px 0}.media-news-page .mn-section{padding:55px 0}.media-news-page .mn-gallery{grid-template-columns:1fr}.media-news-page .mn-gallery-item{height:190px}.media-news-page .mn-feature{padding:28px}}
</style>

<div class="media-news-page">
    <section class="mn-hero"><div class="container"><div class="mn-hero-content">
        <span class="mn-eyebrow"><i class="ph ph-newspaper"></i> Softmech Media Centre</span>
        <h1>Media, News & Updates</h1>
        <p>Explore company announcements, project highlights, industry updates, events and moments from Softmech. Stay connected with our work across technology and digital solutions.</p>
        <a href="#latest-updates" class="mn-btn">Explore Latest Updates <i class="ph ph-arrow-down"></i></a>
    </div></div></section>

    <section class="mn-section" id="latest-updates"><div class="container">
        <div class="text-center mb-5"><span class="mn-kicker">Latest From Softmech</span>
            <h2 class="mn-heading">News, Announcements & Highlights</h2>
            <p class="mn-intro mx-auto">A central place to share company news, product developments, project milestones and important announcements. Content can be updated from the website admin panel.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4"><article class="mn-card">
                <div class="mn-card-img" style="background-image:url('{{ asset("assets/images/media-news/news-company.jpg") }}')"></div>
                <div class="mn-card-body"><span class="mn-tag">Company News</span><h3>Company Announcements</h3><p>Share important updates, company announcements and milestones with visitors and stakeholders.</p><a class="mn-link" href="{{ url('/contact') }}">Know More <i class="ph ph-arrow-right"></i></a></div>
            </article></div>
            <div class="col-md-6 col-lg-4"><article class="mn-card">
                <div class="mn-card-img" style="background-image:url('{{ asset("assets/images/media-news/news-products.jpg") }}')"></div>
                <div class="mn-card-body"><span class="mn-tag">Product Updates</span><h3>Products & Technology Updates</h3><p>Highlight application enhancements, new features and technology developments across solutions.</p><a class="mn-link" href="{{ url('/contact') }}">Know More <i class="ph ph-arrow-right"></i></a></div>
            </article></div>
            <div class="col-md-6 col-lg-4"><article class="mn-card">
                <div class="mn-card-img" style="background-image:url('{{ asset("assets/images/media-news/news-projects.jpg") }}')"></div>
                <div class="mn-card-body"><span class="mn-tag">Project Highlights</span><h3>Project & Industry Highlights</h3><p>Present project stories, implementation highlights and updates from the industries we serve.</p><a class="mn-link" href="{{ url('/contact') }}">Know More <i class="ph ph-arrow-right"></i></a></div>
            </article></div>
        </div>
    </div></section>

    <section class="mn-section mn-soft"><div class="container"><div class="row g-4 align-items-stretch">
        <div class="col-lg-5"><div class="mn-feature">
            <span class="mn-kicker" style="color:#72ddd1">Media Centre</span>
            <h2>One Place for Softmech Stories</h2>
            <p>Keep visitors informed with organised updates and visual stories from the company.</p>
            <ul class="mn-feature-list">
                <li><i class="ph-fill ph-check-circle"></i> Company news and announcements</li>
                <li><i class="ph-fill ph-check-circle"></i> Product and application updates</li>
                <li><i class="ph-fill ph-check-circle"></i> Events and celebrations</li>
                <li><i class="ph-fill ph-check-circle"></i> Photo and video galleries</li>
                <li><i class="ph-fill ph-check-circle"></i> Press and media resources</li>
            </ul>
        </div></div>
        <div class="col-lg-7"><div class="row g-4 h-100">
            <div class="col-md-6"><div class="mn-card"><div class="mn-card-body"><div class="mn-icon mb-3" style="font-size:30px;color:#286ca5"><i class="ph ph-calendar-star"></i></div><h3>Events & Celebrations</h3><p>Showcase company events, team activities, celebrations and participation in industry programmes.</p></div></div></div>
            <div class="col-md-6"><div class="mn-card"><div class="mn-card-body"><div class="mn-icon mb-3" style="font-size:30px;color:#286ca5"><i class="ph ph-images"></i></div><h3>Photo Gallery</h3><p>Publish photographs from company events, projects, activities and important occasions.</p></div></div></div>
            <div class="col-md-6"><div class="mn-card"><div class="mn-card-body"><div class="mn-icon mb-3" style="font-size:30px;color:#286ca5"><i class="ph ph-video"></i></div><h3>Video Gallery</h3><p>Present company introductions, product demonstrations, event videos and visual explainers.</p></div></div></div>
            <div class="col-md-6"><div class="mn-card"><div class="mn-card-body"><div class="mn-icon mb-3" style="font-size:30px;color:#286ca5"><i class="ph ph-file-pdf"></i></div><h3>Media Resources</h3><p>Provide approved company profiles, brochures, logos and other downloadable media resources.</p></div></div></div>
        </div></div>
    </div></div></section>

    <section class="mn-section"><div class="container">
        <div class="text-center mb-5"><span class="mn-kicker">Inside Softmech</span><h2 class="mn-heading">Moments, People & Activities</h2><p class="mn-intro mx-auto">Use the gallery to share selected moments from company life, events and work activities.</p></div>
        <div class="mn-gallery">
            <div class="mn-gallery-item"><span>Company Events</span></div>
            <div class="mn-gallery-item"><span>Team Activities</span></div>
            <div class="mn-gallery-item"><span>Technology & Projects</span></div>
        </div>
    </div></section>

    <section class="mn-section mn-soft"><div class="container"><div class="mn-cta">
        <span class="mn-kicker">Stay Connected</span>
        <h2>Want to Know More About Softmech?</h2>
        <p>For company information, media enquiries, product details or collaboration opportunities, connect with our team.</p>
        <a href="{{ url('/contact') }}" class="mn-btn">Get In Touch <i class="ph ph-arrow-right"></i></a>
    </div></div></section>
</div>
@endsection
