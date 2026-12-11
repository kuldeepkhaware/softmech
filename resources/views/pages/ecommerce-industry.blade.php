@extends('layouts.app')

@section('content')
<style>
.ecommerce-industry-page{--ec-navy:#172b4d;--ec-blue:#245fa8;--ec-teal:#159b91;--ec-gold:#d5a64b;color:#465365}
.ecommerce-industry-page .ec-hero{position:relative;overflow:hidden;padding:105px 0 100px;background:linear-gradient(105deg,rgba(13,30,57,.94),rgba(27,79,132,.78)),url('{{ asset("assets/images/ecommerce/ecommerce-hero.jpg") }}') center/cover no-repeat;color:#fff;min-height:570px;display:flex;align-items:center}
.ecommerce-industry-page .ec-hero:after{content:"";position:absolute;width:430px;height:430px;border:1px solid rgba(255,255,255,.18);border-radius:50%;right:-100px;top:-170px;box-shadow:0 0 0 48px rgba(255,255,255,.04),0 0 0 96px rgba(255,255,255,.025)}
.ecommerce-industry-page .ec-hero-content{position:relative;z-index:1;max-width:760px}
.ecommerce-industry-page .ec-eyebrow{display:inline-flex;align-items:center;gap:9px;padding:9px 15px;border:1px solid rgba(255,255,255,.35);border-radius:30px;color:#d9f5f2;font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase}
.ecommerce-industry-page .ec-hero h1{font-size:clamp(36px,5vw,58px);font-weight:800;line-height:1.12;margin:22px 0;color:#fff}
.ecommerce-industry-page .ec-hero p{max-width:680px;color:rgba(255,255,255,.84);font-size:17px;line-height:1.8}
.ecommerce-industry-page .ec-btn{display:inline-flex;align-items:center;gap:10px;padding:14px 24px;background:linear-gradient(90deg,#159b91,#2477b8);border-radius:7px;color:#fff;text-decoration:none;font-weight:700;transition:.25s}
.ecommerce-industry-page .ec-btn:hover{transform:translateY(-3px);box-shadow:0 12px 26px rgba(0,0,0,.18);color:#fff}
.ecommerce-industry-page .ec-section{padding:82px 0}
.ecommerce-industry-page .ec-kicker{font-size:12px;font-weight:800;letter-spacing:1.6px;text-transform:uppercase;color:var(--ec-teal)}
.ecommerce-industry-page .ec-heading{font-size:clamp(29px,3.5vw,42px);line-height:1.2;font-weight:800;color:var(--ec-navy);margin:12px 0 15px}
.ecommerce-industry-page .ec-intro{max-width:770px;color:#738093;line-height:1.8}
.ecommerce-industry-page .ec-card{height:100%;padding:28px;border:1px solid #e7edf4;border-radius:15px;background:#fff;box-shadow:0 10px 32px rgba(20,49,83,.055);transition:.28s}
.ecommerce-industry-page .ec-card:hover{transform:translateY(-6px);border-color:#b9dfdc;box-shadow:0 18px 38px rgba(20,49,83,.11)}
.ecommerce-industry-page .ec-icon{width:58px;height:58px;border-radius:15px;display:grid;place-items:center;background:linear-gradient(135deg,#e4f7f4,#eaf1fc);color:var(--ec-blue);font-size:27px;margin-bottom:19px}
.ecommerce-industry-page .ec-card h3{font-size:19px;font-weight:800;color:var(--ec-navy);margin-bottom:10px}
.ecommerce-industry-page .ec-card p{color:#758296;line-height:1.75;margin:0}
.ecommerce-industry-page .ec-soft{background:#f4f8fc}
.ecommerce-industry-page .ec-feature-panel{height:100%;padding:38px;border-radius:18px;background:linear-gradient(145deg,#172b4d,#1d6092);color:#fff}
.ecommerce-industry-page .ec-feature-panel h2{font-size:31px;line-height:1.2;font-weight:800;margin:13px 0}
.ecommerce-industry-page .ec-feature-panel p{color:rgba(255,255,255,.78);line-height:1.8}
.ecommerce-industry-page .ec-checks{list-style:none;padding:0;margin:22px 0 0}
.ecommerce-industry-page .ec-checks li{display:flex;gap:11px;padding:11px 0;border-bottom:1px solid rgba(255,255,255,.13);color:#f0f7ff}
.ecommerce-industry-page .ec-checks i{font-size:20px;color:#72ddd1}
.ecommerce-industry-page .ec-step{height:100%;padding:25px 22px;background:#fff;border:1px solid #e7edf4;border-radius:13px}
.ecommerce-industry-page .ec-step-no{width:39px;height:39px;border-radius:50%;display:grid;place-items:center;background:#e3f6f3;color:#087d75;font-weight:800;margin-bottom:16px}
.ecommerce-industry-page .ec-step h3{font-size:17px;font-weight:800;color:var(--ec-navy)}
.ecommerce-industry-page .ec-step p{font-size:14px;color:#758296;line-height:1.7;margin:0}
.ecommerce-industry-page .ec-cta{padding:58px 30px;border-radius:18px;background:linear-gradient(110deg,#e8f6f5,#edf3fc);text-align:center}
.ecommerce-industry-page .ec-cta h2{font-size:clamp(27px,3vw,38px);font-weight:800;color:var(--ec-navy);margin-bottom:13px}
.ecommerce-industry-page .ec-cta p{max-width:720px;margin:0 auto 24px;color:#6f7f91;line-height:1.8}
.ecommerce-industry-page .ec-showcase{display:grid;grid-template-columns:1.15fr 1fr 1fr;gap:16px;margin-top:34px}
.ecommerce-industry-page .ec-showcase-item{min-height:205px;border-radius:14px;background-position:center;background-size:cover;position:relative;overflow:hidden}
.ecommerce-industry-page .ec-showcase-item:after{content:"";position:absolute;inset:40% 0 0;background:linear-gradient(transparent,rgba(12,29,52,.75))}
.ecommerce-industry-page .ec-showcase-item span{position:absolute;z-index:1;bottom:17px;left:18px;color:#fff;font-weight:800}
@media(max-width:767px){.ecommerce-industry-page .ec-hero{min-height:500px;padding:75px 0}.ecommerce-industry-page .ec-section{padding:58px 0}.ecommerce-industry-page .ec-feature-panel{padding:28px}.ecommerce-industry-page .ec-showcase{grid-template-columns:1fr}.ecommerce-industry-page .ec-showcase-item{min-height:190px}}

/* E-Commerce page visual isolation: prevent dark theme/global CSS overrides */
.ecommerce-industry-page{
    display:block !important;
    width:100%;
    background:#ffffff !important;
    color:#465365 !important;
}
.ecommerce-industry-page .ec-hero{
    background-color:#142d50 !important;
    color:#ffffff !important;
}
.ecommerce-industry-page .ec-hero h1,
.ecommerce-industry-page .ec-hero p,
.ecommerce-industry-page .ec-hero .ec-eyebrow{
    color:#ffffff !important;
}
.ecommerce-industry-page .ec-section{
    display:block !important;
    width:100%;
    background:#ffffff !important;
    color:#465365 !important;
}
.ecommerce-industry-page .ec-section.ec-soft{
    background:#f3f7fb !important;
}
.ecommerce-industry-page .ec-section .ec-kicker{
    color:#159b91 !important;
}
.ecommerce-industry-page .ec-section .ec-heading{
    color:#172b4d !important;
}
.ecommerce-industry-page .ec-section .ec-intro{
    color:#68788d !important;
}
.ecommerce-industry-page .ec-card,
.ecommerce-industry-page .ec-step{
    background:#ffffff !important;
    color:#465365 !important;
    border:1px solid #e4eaf1 !important;
}
.ecommerce-industry-page .ec-card h3,
.ecommerce-industry-page .ec-step h3{
    color:#172b4d !important;
}
.ecommerce-industry-page .ec-card p,
.ecommerce-industry-page .ec-step p{
    color:#718096 !important;
}
.ecommerce-industry-page .ec-showcase{
    display:grid !important;
    grid-template-columns:1.15fr 1fr 1fr !important;
    gap:16px !important;
    width:100%;
}
.ecommerce-industry-page .ec-showcase-item{
    display:block !important;
    min-height:230px !important;
    height:230px !important;
    background-color:#dce8f3 !important;
    background-position:center !important;
    background-size:cover !important;
    border:1px solid #e3eaf1;
}
.ecommerce-industry-page .ec-showcase-item:nth-child(1){
    background-image:linear-gradient(135deg,rgba(23,43,77,.12),rgba(21,155,145,.2)),url('{{ asset("assets/images/ecommerce/ecommerce-storefront.png") }}') !important;
}
.ecommerce-industry-page .ec-showcase-item:nth-child(2){
    background-image:linear-gradient(135deg,rgba(23,43,77,.12),rgba(21,155,145,.2)),url('{{ asset("assets/images/ecommerce/ecommerce-products.png") }}') !important;
}
.ecommerce-industry-page .ec-showcase-item:nth-child(3){
    background-image:linear-gradient(135deg,rgba(23,43,77,.12),rgba(21,155,145,.2)),url('{{ asset("assets/images/ecommerce/ecommerce-shopping.png") }}') !important;
}
.ecommerce-industry-page .ec-showcase-item:after{
    background:linear-gradient(transparent,rgba(13,30,57,.78)) !important;
}
.ecommerce-industry-page .ec-showcase-item span{
    color:#ffffff !important;
}
.ecommerce-industry-page .ec-feature-panel{
    background:linear-gradient(145deg,#172b4d,#1d6092) !important;
    color:#ffffff !important;
}
.ecommerce-industry-page .ec-feature-panel h2,
.ecommerce-industry-page .ec-feature-panel p,
.ecommerce-industry-page .ec-feature-panel li{
    color:#ffffff !important;
}
.ecommerce-industry-page .ec-cta{
    background:linear-gradient(110deg,#e8f6f5,#edf3fc) !important;
}
.ecommerce-industry-page .ec-cta h2{
    color:#172b4d !important;
}
.ecommerce-industry-page .ec-cta p{
    color:#68788d !important;
}
@media(max-width:767px){
    .ecommerce-industry-page .ec-showcase{grid-template-columns:1fr !important;}
    .ecommerce-industry-page .ec-showcase-item{height:200px !important;min-height:200px !important;}
}

</style>

<div class="ecommerce-industry-page">
    <section class="ec-hero">
        <div class="container">
            <div class="ec-hero-content">
                <span class="ec-eyebrow"><i class="ph ph-shopping-cart"></i> E-Commerce Solutions</span>
                <h1>Build and Manage Your Online Store with Confidence</h1>
                <p>Softmech's E-Commerce solution brings product catalogues, category navigation, customer accounts, shopping cart and order-related features together in one online shopping experience. Create a convenient storefront for customers and a manageable platform for your business.</p>
                <a href="{{ url('/contact') }}" class="ec-btn">Explore E-Commerce Solution <i class="ph ph-arrow-up-right"></i></a>
            </div>
        </div>
    </section>

    <section class="ec-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="ec-kicker">Your Online Storefront</span>
                <h2 class="ec-heading">Everything Customers Need for a Smooth Shopping Journey</h2>
                <p class="ec-intro mx-auto">The live Softmech E-Commerce storefront demonstrates a multi-category shopping experience with product discovery, customer navigation and essential shopping touchpoints.</p>
            </div>
            <div class="ec-showcase">
                <div class="ec-showcase-item" style="background-image:url('{{ asset("assets/images/ecommerce/ecommerce-storefront.jpg") }}')"><span>Online Storefront</span></div>
                <div class="ec-showcase-item" style="background-image:url('{{ asset("assets/images/ecommerce/ecommerce-products.jpg") }}')"><span>Product Catalogue</span></div>
                <div class="ec-showcase-item" style="background-image:url('{{ asset("assets/images/ecommerce/ecommerce-shopping.jpg") }}')"><span>Shopping Experience</span></div>
            </div>
        </div>
    </section>

    <section class="ec-section ec-soft">
        <div class="container">
            <div class="text-center mb-5">
                <span class="ec-kicker">Platform Features</span>
                <h2 class="ec-heading">A Complete Set of E-Commerce Store Features</h2>
                <p class="ec-intro mx-auto">A practical set of storefront features designed to help customers browse products, manage their shopping journey and stay connected with your store.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4"><div class="ec-card"><div class="ec-icon"><i class="ph ph-squares-four"></i></div><h3>Product Categories</h3><p>Organise a wide range of products into clear categories and subcategories with structured navigation menus.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="ec-card"><div class="ec-icon"><i class="ph ph-magnifying-glass"></i></div><h3>Product Search</h3><p>Help shoppers find relevant products through a dedicated search experience.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="ec-card"><div class="ec-icon"><i class="ph ph-user-circle"></i></div><h3>Customer Accounts</h3><p>Provide customer-facing account access and a familiar sign-in journey.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="ec-card"><div class="ec-icon"><i class="ph ph-shopping-cart"></i></div><h3>Shopping Cart</h3><p>Give shoppers a central place to review items they have selected before proceeding.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="ec-card"><div class="ec-icon"><i class="ph ph-truck"></i></div><h3>Order Tracking</h3><p>Offer a dedicated track-order touchpoint so customers can check order progress.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="ec-card"><div class="ec-icon"><i class="ph ph-tag"></i></div><h3>Deals & Promotions</h3><p>Highlight featured products, promotional banners and special shopping offers.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="ec-card"><div class="ec-icon"><i class="ph ph-envelope-simple"></i></div><h3>Newsletter Subscription</h3><p>Invite visitors to subscribe for store updates, new arrivals and announcements.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="ec-card"><div class="ec-icon"><i class="ph ph-storefront"></i></div><h3>Franchise Information</h3><p>Provide a dedicated section for visitors interested in franchise-related information.</p></div></div>
                <div class="col-md-6 col-lg-4"><div class="ec-card"><div class="ec-icon"><i class="ph ph-headset"></i></div><h3>Customer Support</h3><p>Make support and contact information easy for customers to find.</p></div></div>
            </div>
        </div>
    </section>

    <section class="ec-section">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="ec-feature-panel">
                        <span class="ec-kicker" style="color:#78e0d5">Built for Product Discovery</span>
                        <h2>Make Large Product Catalogues Easier to Explore</h2>
                        <p>From fashion and accessories to electronics, health and household products, the storefront supports a broad category-led shopping experience.</p>
                        <ul class="ec-checks">
                            <li><i class="ph-fill ph-check-circle"></i> Multi-level category navigation</li>
                            <li><i class="ph-fill ph-check-circle"></i> Product listing and descriptions</li>
                            <li><i class="ph-fill ph-check-circle"></i> Featured products and promotional areas</li>
                            <li><i class="ph-fill ph-check-circle"></i> Search and shopping cart access</li>
                            <li><i class="ph-fill ph-check-circle"></i> Customer-facing information pages</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="row g-4 h-100">
                        <div class="col-md-6"><div class="ec-card"><div class="ec-icon"><i class="ph ph-t-shirt"></i></div><h3>Fashion & Accessories</h3><p>Showcase clothing, footwear, bags, watches and other lifestyle products.</p></div></div>
                        <div class="col-md-6"><div class="ec-card"><div class="ec-icon"><i class="ph ph-device-mobile"></i></div><h3>Electronics</h3><p>Organise electronics, computer accessories, audio products and gaming categories.</p></div></div>
                        <div class="col-md-6"><div class="ec-card"><div class="ec-icon"><i class="ph ph-house"></i></div><h3>Health & Household</h3><p>Present household essentials, healthcare products and related categories.</p></div></div>
                        <div class="col-md-6"><div class="ec-card"><div class="ec-icon"><i class="ph ph-percent"></i></div><h3>Deals & Featured Items</h3><p>Give special offers and selected products prominent visibility on the storefront.</p></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ec-section ec-soft">
        <div class="container">
            <div class="text-center mb-5">
                <span class="ec-kicker">How We Work</span>
                <h2 class="ec-heading">From Store Requirements to Online Launch</h2>
                <p class="ec-intro mx-auto">A structured approach to align the online store with your products, customers and business workflow.</p>
            </div>
            <div class="row g-4">
                <div class="col-6 col-lg-3"><div class="ec-step"><div class="ec-step-no">01</div><h3>Understand</h3><p>Discuss your product range, customer journey and store requirements.</p></div></div>
                <div class="col-6 col-lg-3"><div class="ec-step"><div class="ec-step-no">02</div><h3>Organise</h3><p>Plan categories, product information, navigation and storefront content.</p></div></div>
                <div class="col-6 col-lg-3"><div class="ec-step"><div class="ec-step-no">03</div><h3>Implement</h3><p>Configure the storefront experience and required shopping workflows.</p></div></div>
                <div class="col-6 col-lg-3"><div class="ec-step"><div class="ec-step-no">04</div><h3>Support</h3><p>Review the store after launch and plan improvements as needs evolve.</p></div></div>
            </div>
        </div>
    </section>

    <section class="ec-section pt-0">
        <div class="container">
            <div class="ec-cta">
                <span class="ec-kicker">Start Your Online Business</span>
                <h2>Ready to Take Your Products Online?</h2>
                <p>Explore how Softmech's E-Commerce solution can support your online storefront, product catalogue and customer shopping experience.</p>
                <a href="{{ url('/contact') }}" class="ec-btn">Talk to Our Team <i class="ph ph-arrow-right"></i></a>
                <p class="mt-3 mb-0"><a href="https://ecommerce.softmechsolutions.com/" target="_blank" rel="noopener">View Live E-Commerce Store <i class="ph ph-arrow-up-right"></i></a></p>
            </div>
        </div>
    </section>
</div>
@endsection
