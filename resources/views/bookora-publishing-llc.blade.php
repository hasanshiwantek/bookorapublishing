@extends('components.layout')

@section('title') {{'BookoraPublishingLLC – About Bookora Publishing'}} @endsection
@section('description'){{'Learn about BookoraPublishingLLC, our publishing company, mission, professional writing team, and commitment to helping authors bring their books to life.'}}@endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/bookora-publishing-llc" />
<meta name="title" content="BookoraPublishingLLC – About Bookora Publishing">
<meta name="keywords" content="BookoraPublishingLLC, Bookora Publishing LLC, publishing company, professional book writing services, book publishing services, book editing and publishing">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Bookora Publishing">
<meta property="og:title" content="BookoraPublishingLLC – About Bookora Publishing">
<meta property="og:description" content="Learn about BookoraPublishingLLC, our publishing company, mission, professional writing team, and commitment to helping authors bring their books to life.">
<meta property="og:url" content="https://bookorapublishing.com/bookora-publishing-llc">
<meta property="og:image" content="https://bookorapublishing.com/media/bookora-publishing-llc/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="BookoraPublishingLLC – About Bookora Publishing">
<meta name="twitter:description" content="Learn about BookoraPublishingLLC, our publishing company, mission, professional writing team, and commitment to helping authors bring their books to life.">
<meta name="twitter:image" content="https://bookorapublishing.com/media/bookora-publishing-llc/og-image.png">
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "Organization",
            "@id": "https://bookorapublishing.com/#organization",
            "name": "Bookora Publishing",
            "legalName": "Bookora Publishing LLC",
            "alternateName": "BookoraPublishingLLC",
            "url": "https://bookorapublishing.com/",
            "logo": "https://bookorapublishing.com/assets/images/newlogo.svg",
            "telephone": "+1-626-686-0175",
            "email": "sales@bookorapublishing.com",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "440 N Barranca Ave",
                "addressLocality": "Covina",
                "addressRegion": "CA",
                "postalCode": "91723",
                "addressCountry": "US"
            },
            "sameAs": [
                "https://www.instagram.com/bookorapublishing/",
                "https://www.facebook.com/profile.php?id=61591269840312",
                "https://www.linkedin.com/in/bookora-publishing/",
                "https://www.trustpilot.com/review/bookorapublishing.com",
                "https://www.bark.com/en/us/company/bookora-publishing/N0kege/"
            ]
        },
        {
            "@type": "AboutPage",
            "@id": "https://bookorapublishing.com/bookora-publishing-llc#webpage",
            "url": "https://bookorapublishing.com/bookora-publishing-llc",
            "name": "BookoraPublishingLLC – About Bookora Publishing",
            "description": "Learn about BookoraPublishingLLC, our publishing company, mission, professional writing team, and commitment to helping authors bring their books to life.",
            "about": { "@id": "https://bookorapublishing.com/#organization" },
            "publisher": { "@id": "https://bookorapublishing.com/#organization" }
        }
    ]
}
</script>
<style>
    /* ===== Bookora Publishing LLC page (styles for this page only) ===== */
    .llc-page { --llc-navy: #17154c; --llc-navy-2: #232170; --llc-orange: #f89838; --llc-cream: #f7f2e8; --llc-text: #4a4a5e; }
    .llc-page p { font-size: 16px; line-height: 1.8; color: var(--llc-text); }
    .llc-page a.llc-link { color: var(--llc-orange); font-weight: 600; text-decoration: none; border-bottom: 1px solid rgba(248, 152, 56, .45); transition: color .2s, border-color .2s; }
    .llc-page a.llc-link:hover { color: #d97a1c; border-bottom-color: #d97a1c; }
    .llc-section { padding: 90px 0; position: relative; }
    .llc-eyebrow { display: inline-flex; align-items: center; gap: 10px; color: var(--llc-orange); font-size: 13px; font-weight: 700; letter-spacing: 2.5px; text-transform: uppercase; margin-bottom: 14px; }
    .llc-eyebrow::before { content: ""; width: 34px; height: 2px; background: var(--llc-orange); border-radius: 2px; }
    .llc-h2 { font-size: 36px; line-height: 1.25; font-weight: 700; color: var(--llc-navy); margin-bottom: 22px; overflow-wrap: anywhere; }
    .llc-h2 span { color: var(--llc-orange); }
    .llc-center { text-align: center; }
    .llc-center .llc-eyebrow { justify-content: center; }
    .llc-center .llc-eyebrow::after { content: ""; width: 34px; height: 2px; background: var(--llc-orange); border-radius: 2px; }
    .llc-illustration { width: 100%; height: auto; display: block; }

    /* Buttons */
    .llc-btns { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 30px; }
    .llc-btn { display: inline-flex; align-items: center; gap: 10px; padding: 13px 26px; border-radius: 6px; font-size: 15px; font-weight: 600; text-decoration: none; border: 2px solid var(--llc-orange); transition: all .25s ease; white-space: nowrap; }
    .llc-btn-solid { background: var(--llc-orange); color: #fff; }
    .llc-btn-solid:hover { background: transparent; color: var(--llc-orange); }
    .llc-btn-ghost { background: transparent; color: #fff; border-color: rgba(255, 255, 255, .7); }
    .llc-btn-ghost:hover { background: var(--llc-orange); border-color: var(--llc-orange); color: #fff; }

    /* Hero */
    section.main-banner-bg.llc-hero { background: radial-gradient(ellipse at 80% 40%, #2c2a7a 0%, rgba(44, 42, 122, 0) 55%), linear-gradient(135deg, #0f0d38 0%, #17154c 55%, #1f1d63 100%); padding-bottom: 150px; overflow: hidden; position: relative; }
    .llc-hero::after { content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 90px; background: linear-gradient(to bottom right, transparent 49.5%, #fff 50%); }
    .llc-hero .container { position: relative; z-index: 1; }
    .llc-hero h5 { display: flex; align-items: center; flex-wrap: wrap; gap: 4px; font-size: 14px; letter-spacing: 1.5px; }
    .llc-hero h1 { text-transform: none !important; font-size: 50px !important; line-height: 1.15 !important; margin: 6px 0 4px; overflow-wrap: anywhere; }
    .llc-hero h1 span { display: block; color: var(--llc-orange); }
    .llc-hero p { font-size: 16px !important; line-height: 1.8; color: rgba(255, 255, 255, .86) !important; max-width: 560px; }
    .llc-hero p + p { margin-top: 14px; }
    .llc-hero-art { position: relative; }
    .llc-hero-art img { filter: drop-shadow(0 30px 40px rgba(0, 0, 0, .35)); animation: llcFloat 7s ease-in-out infinite; }
    @keyframes llcFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }

    /* Company card overlapping the hero */
    .llc-identity { margin-top: -110px; position: relative; z-index: 2; padding-bottom: 20px; }
    .llc-identity-card { background: #fff; border-radius: 18px; box-shadow: 0 24px 60px rgba(23, 21, 76, .16); display: grid; grid-template-columns: 1.35fr 1fr; overflow: hidden; }
    .llc-identity-text { padding: 42px 44px; position: relative; }
    .llc-identity-text::before { content: "\201C"; position: absolute; top: 4px; left: 26px; font-family: Georgia, serif; font-size: 90px; line-height: 1; color: rgba(248, 152, 56, .25); }
    .llc-identity-text p { font-size: 17px; margin: 0; position: relative; }
    .llc-identity-facts { background: var(--llc-navy); color: #fff; padding: 34px 38px; display: flex; flex-direction: column; justify-content: center; gap: 18px; }
    .llc-fact { display: flex; align-items: center; gap: 16px; }
    .llc-fact i { width: 46px; height: 46px; flex: 0 0 46px; border-radius: 12px; background: rgba(248, 152, 56, .16); color: var(--llc-orange); display: inline-flex; align-items: center; justify-content: center; font-size: 18px; }
    .llc-fact small { display: block; font-size: 11px; letter-spacing: 1.6px; text-transform: uppercase; color: rgba(255, 255, 255, .6); }
    .llc-fact strong { font-size: 16px; font-weight: 600; color: #fff; }

    /* Story */
    .llc-story-art { position: relative; }
    .llc-story-art::before { content: ""; position: absolute; inset: 8% 6% 6% 10%; border: 2px dashed rgba(248, 152, 56, .45); border-radius: 30px; transform: rotate(-4deg); }
    .llc-path { display: flex; align-items: stretch; gap: 0; margin-top: 28px; counter-reset: llcpath; }
    .llc-path li { list-style: none; flex: 1; position: relative; padding: 16px 14px 14px; background: var(--llc-cream); border-radius: 12px; font-size: 13.5px; font-weight: 600; color: var(--llc-navy); line-height: 1.45; }
    .llc-path li + li { margin-left: 26px; }
    .llc-path li + li::before { content: "\f061"; font-family: "Font Awesome 5 Free"; font-weight: 900; position: absolute; left: -21px; top: 50%; transform: translateY(-50%); color: var(--llc-orange); font-size: 14px; }
    .llc-path li span { display: block; font-size: 11px; letter-spacing: 1.5px; text-transform: uppercase; color: var(--llc-orange); margin-bottom: 4px; }

    /* Mission & vision */
    .llc-mv { background: var(--llc-cream); }
    .llc-mv-card { background: #fff; border-radius: 18px; padding: 42px 38px 38px; height: 100%; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(23, 21, 76, .07); transition: transform .3s, box-shadow .3s; }
    .llc-mv-card:hover { transform: translateY(-6px); box-shadow: 0 22px 44px rgba(23, 21, 76, .12); }
    .llc-mv-card::after { content: ""; position: absolute; right: -60px; top: -60px; width: 170px; height: 170px; border-radius: 50%; background: rgba(248, 152, 56, .10); }
    .llc-mv-card.is-vision::after { background: rgba(23, 21, 76, .07); }
    .llc-icon { width: 64px; height: 64px; border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; font-size: 26px; background: var(--llc-orange); color: #fff; margin-bottom: 22px; box-shadow: 0 10px 22px rgba(248, 152, 56, .35); position: relative; z-index: 1; }
    .llc-mv-card.is-vision .llc-icon { background: var(--llc-navy); box-shadow: 0 10px 22px rgba(23, 21, 76, .3); }
    .llc-mv-card h3 { font-size: 24px; font-weight: 700; color: var(--llc-navy); margin-bottom: 14px; position: relative; z-index: 1; }
    .llc-mv-card p { margin: 0; position: relative; z-index: 1; }

    /* What we do */
    .llc-services { background: linear-gradient(160deg, #0f0d38 0%, #17154c 60%, #1f1d63 100%); overflow: hidden; }
    .llc-services::before { content: ""; position: absolute; width: 520px; height: 520px; border-radius: 50%; border: 2px dashed rgba(248, 152, 56, .22); right: -160px; top: -200px; }
    .llc-services .llc-h2 { color: #fff; }
    .llc-service-card { background: #fff; border-radius: 16px; padding: 34px 32px; height: 100%; position: relative; border-top: 4px solid var(--llc-orange); transition: transform .3s, box-shadow .3s; }
    .llc-service-card:hover { transform: translateY(-6px); box-shadow: 0 26px 50px rgba(0, 0, 0, .3); }
    .llc-service-card .llc-num { position: absolute; top: 22px; right: 26px; font-size: 44px; font-weight: 800; line-height: 1; color: rgba(23, 21, 76, .07); }
    .llc-service-card .llc-icon { width: 56px; height: 56px; font-size: 22px; border-radius: 14px; margin-bottom: 18px; }
    .llc-service-card h3 { font-size: 21px; font-weight: 700; color: var(--llc-navy); margin-bottom: 12px; }
    .llc-service-card p { margin: 0; font-size: 15.5px; }

    /* Why choose */
    .llc-why-points { margin-top: 6px; }
    .llc-why-points p { padding-left: 22px; border-left: 3px solid var(--llc-orange); }
    .llc-why-points p + p { margin-top: 18px; }
    .llc-why-lead { font-size: 18px !important; color: var(--llc-navy) !important; font-weight: 500; font-style: italic; }

    /* Approach */
    .llc-approach { background: var(--llc-cream); }
    .llc-intro { max-width: 680px; margin: 0 auto 46px; }
    .llc-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 26px; counter-reset: llcstep; }
    .llc-step { background: #fff; border-radius: 16px; padding: 30px 28px 28px; position: relative; box-shadow: 0 10px 28px rgba(23, 21, 76, .06); transition: transform .3s, box-shadow .3s; }
    .llc-step:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(23, 21, 76, .11); }
    .llc-step::before { counter-increment: llcstep; content: "0" counter(llcstep); display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; border-radius: 50%; background: var(--llc-navy); color: #fff; font-weight: 700; font-size: 15px; margin-bottom: 18px; box-shadow: 0 0 0 6px rgba(248, 152, 56, .18); }
    .llc-step:nth-child(even)::before { background: var(--llc-orange); box-shadow: 0 0 0 6px rgba(23, 21, 76, .08); }
    .llc-step h3 { font-size: 19px; font-weight: 700; color: var(--llc-navy); margin-bottom: 10px; }
    .llc-step p { margin: 0; font-size: 15px; }

    /* Commitment */
    .llc-commit-art { position: relative; }

    /* Closing call to action */
    .llc-cta { background: radial-gradient(ellipse at 15% 20%, rgba(248, 152, 56, .18) 0%, rgba(248, 152, 56, 0) 45%), linear-gradient(135deg, #0f0d38 0%, #17154c 60%, #232170 100%); overflow: hidden; }
    .llc-cta::before, .llc-cta::after { content: ""; position: absolute; border-radius: 50%; border: 2px dashed rgba(255, 255, 255, .12); }
    .llc-cta::before { width: 360px; height: 360px; left: -120px; bottom: -160px; }
    .llc-cta::after { width: 260px; height: 260px; right: -80px; top: -90px; border-color: rgba(248, 152, 56, .3); }
    .llc-cta .container { position: relative; z-index: 1; }
    .llc-cta .llc-h2 { color: #fff; max-width: 820px; margin-left: auto; margin-right: auto; }
    .llc-cta p { color: rgba(255, 255, 255, .85); max-width: 760px; margin-left: auto; margin-right: auto; }
    .llc-cta p + p { margin-top: 14px; }
    .llc-cta .llc-btns { justify-content: center; }

    /* Tablet */
    @media (max-width: 991.98px) {
        .llc-section { padding: 70px 0; }
        .llc-h2 { font-size: 30px; }
        .llc-hero h1 { font-size: 40px !important; }
        .llc-hero-art { max-width: 480px; margin: 34px auto 0; }
        .llc-identity-card { grid-template-columns: 1fr; }
        .llc-steps { grid-template-columns: repeat(2, 1fr); }
        .llc-story-art, .llc-why-art, .llc-commit-art { max-width: 460px; margin: 0 auto 30px; }
    }
    /* Phone */
    @media (max-width: 767.98px) {
        .llc-section { padding: 56px 0; }
        .llc-h2 { font-size: 26px; }
        section.main-banner-bg.llc-hero { padding-bottom: 130px; }
        .llc-hero h1 { font-size: 7.1vw !important; }
        .llc-hero h5 img { display: none; }
        .llc-hero p { font-size: 15px !important; }
        .llc-identity { margin-top: -90px; }
        .llc-identity-text { padding: 34px 24px 28px; }
        .llc-identity-text p { font-size: 16px; }
        .llc-identity-facts { padding: 28px 24px; }
        .llc-path { flex-direction: column; }
        .llc-path li + li { margin-left: 0; margin-top: 26px; }
        .llc-path li + li::before { content: "\f063"; left: 50%; top: -20px; transform: translateX(-50%); }
        .llc-steps { grid-template-columns: 1fr; }
        .llc-mv-card, .llc-service-card { padding: 30px 24px; }
        .llc-btn { padding: 12px 20px; font-size: 14px; white-space: normal; text-align: center; justify-content: center; }
    }
    @media (prefers-reduced-motion: reduce) {
        .llc-hero-art img { animation: none; }
    }
</style>
@endsection

@section('content')
<div class="llc-page">

    <!-- Hero Start -->
    <section class="main-banner-bg llc-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="banner-content">
                        <h5 data-aos="fade-right" data-aos-duration="1500"><img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="">Bookora Publishing LLC · Covina, California</h5>
                        <h1>About <span>BookoraPublishingLLC</span></h1>
                        <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="">
                        <p>Authors come to BookoraPublishingLLC for help writing, editing, publishing, and marketing their first book or their tenth. We often begin by asking who you picture reading the first page.</p>
                        <p>If you’re writing a family history for your grandchildren, you might open with a name they know by heart. If you’re writing for a wider audience, you might start with the day that person changed the family’s fortunes. The same story can have two very different beginnings.</p>
                        <div class="llc-btns">
                            <a href="#" class="llc-btn llc-btn-solid" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="fas fa-feather-alt" aria-hidden="true"></i> GET A QUOTE</a>
                            <a href="javascript:;" class="llc-btn llc-btn-ghost" title="Live Chat" onclick="setButtonURL();"><i class="fas fa-comments" aria-hidden="true"></i> LIVE CHAT</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="llc-hero-art" data-aos="fade-left" data-aos-duration="1500">
                        <img src="/media/bookora-publishing-llc/hero-open-book.svg" class="llc-illustration" width="560" height="480" alt="An open book with manuscript pages rising from it and a fountain pen">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Hero End -->

    <!-- Company Card Start -->
    <section class="llc-identity">
        <div class="container">
            <div class="llc-identity-card" data-aos="fade-up" data-aos-duration="1000">
                <div class="llc-identity-text">
                    <p><a href="/" class="llc-link">Bookora Publishing</a> is the public name of Bookora Publishing LLC, a publishing company based in Covina, California. Our writers, editors, designers, and marketers keep that reader in mind as we work on everything from your opening line to the description on the back cover.</p>
                </div>
                <div class="llc-identity-facts">
                    <div class="llc-fact"><i class="fas fa-book-open" aria-hidden="true"></i><div><small>Public name</small><strong>Bookora Publishing</strong></div></div>
                    <div class="llc-fact"><i class="fas fa-building" aria-hidden="true"></i><div><small>Company</small><strong>Bookora Publishing LLC</strong></div></div>
                    <div class="llc-fact"><i class="fas fa-map-marker-alt" aria-hidden="true"></i><div><small>Based in</small><strong>Covina, California</strong></div></div>
                </div>
            </div>
        </div>
    </section>
    <!-- Company Card End -->

    <!-- Our Story Start -->
    <section class="llc-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="llc-story-art" data-aos="fade-right" data-aos-duration="1200">
                        <img src="/media/bookora-publishing-llc/story-memory-trunk.svg" class="llc-illustration" width="520" height="440" loading="lazy" alt="An open trunk holding a folded tuxedo, family letters, a trumpet and an old photograph">
                    </div>
                </div>
                <div class="col-lg-7 ps-lg-5">
                    <div class="llc-eyebrow">Our Story</div>
                    <h2 class="llc-h2">Our Story – How <span>BookoraPublishingLLC</span> Began</h2>
                    <p>Bookora Publishing began with a small group of freelance writers. We wanted to help people who could captivate a room with a story but struggled to write the first paragraph.</p>
                    <p class="mt-3">Imagine opening a memoir with the tuxedo your grandfather kept in the trunk of his car. Your family knows he played trumpet in a wedding band, sometimes on an hour’s notice. For a reader, that discovery is part of the fun. We help you decide when to reveal it.</p>
                    <p class="mt-3">As more of those stories became full manuscripts, we expanded into editing, cover design, publishing, and marketing. Today, authors choose where to begin with Bookora Publishing LLC. Some bring a box of family letters and need help piecing together a timeline. Others have a draft ready for proofreading.</p>
                    <ul class="llc-path ps-0">
                        <li><span>Began</span>A small group of freelance writers</li>
                        <li><span>Grew</span>Stories became full manuscripts</li>
                        <li><span>Today</span>Editing, cover design, publishing, and marketing</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Our Story End -->

    <!-- Mission and Vision Start -->
    <section class="llc-section llc-mv">
        <div class="container">
            <div class="llc-center">
                <div class="llc-eyebrow">What Drives Us</div>
                <h2 class="llc-h2">Our Mission and Vision</h2>
            </div>
            <div class="row g-4 mt-2">
                <div class="col-md-6" data-aos="fade-up" data-aos-duration="1000">
                    <div class="llc-mv-card">
                        <span class="llc-icon"><i class="fas fa-bullseye" aria-hidden="true"></i></span>
                        <h3>Our Mission</h3>
                        <p>Our mission is to help authors turn experience, knowledge, and imagination into books they’re proud to share. Whether we’re drafting a chapter, editing a scene, or preparing a book for publication, we explain our choices and make time for you to review the work. We want you to recognize your own voice when you read a passage aloud.</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="150">
                    <div class="llc-mv-card is-vision">
                        <span class="llc-icon"><i class="fas fa-binoculars" aria-hidden="true"></i></span>
                        <h3>Our Vision</h3>
                        <p>We want more people to feel comfortable approaching a publishing company with an idea, even if they’ve never written a chapter. We aim to build relationships that last beyond one book, so when you’re ready to write again, you know whom to call and what to expect.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Mission and Vision End -->

    <!-- What We Do Start -->
    <section class="llc-section llc-services">
        <div class="container">
            <div class="llc-center">
                <div class="llc-eyebrow">Our Services</div>
                <h2 class="llc-h2">What <span>BookoraPublishingLLC</span> Does</h2>
            </div>
            <div class="row g-4 mt-2">
                <div class="col-md-6" data-aos="fade-up" data-aos-duration="1000">
                    <div class="llc-service-card">
                        <span class="llc-num">01</span>
                        <span class="llc-icon"><i class="fas fa-feather-alt" aria-hidden="true"></i></span>
                        <h3>Book Writing and Ghostwriting</h3>
                        <p>A few lines in your notes might suggest an opening chapter. A <a href="/ghostwriting-services" class="llc-link">ghostwriter</a> can draw on those notes, interviews, and research to outline the chapters and draft the book in your voice. We offer professional book writing services for fiction and nonfiction, including novels, memoirs, and biographies.</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                    <div class="llc-service-card">
                        <span class="llc-num">02</span>
                        <span class="llc-icon"><i class="fas fa-spell-check" aria-hidden="true"></i></span>
                        <h3>Book Editing and Proofreading</h3>
                        <p>To make a chapter easier to follow, our <a href="/book-editing" class="llc-link">editors</a> might suggest moving a scene or defining a term sooner. During <a href="/proofreading" class="llc-link">proofreading</a>, we check grammar, spelling, and punctuation. We also look for inconsistencies, like Clare becoming Claire on page 40.</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-duration="1000">
                    <div class="llc-service-card">
                        <span class="llc-num">03</span>
                        <span class="llc-icon"><i class="fas fa-book-open" aria-hidden="true"></i></span>
                        <h3>Book Publishing and Formatting</h3>
                        <p>If you choose our <a href="/book-publishing" class="llc-link">book publishing services</a>, we can prepare your files and guide you through submission. When we <a href="/book-formatting" class="llc-link">format your book</a>, we plan chapter openings for the paperback and link the table of contents in the ebook.</p>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                    <div class="llc-service-card">
                        <span class="llc-num">04</span>
                        <span class="llc-icon"><i class="fas fa-palette" aria-hidden="true"></i></span>
                        <h3>Book Cover Design and Book Marketing</h3>
                        <p>Our <a href="/book-cover-design" class="llc-link">cover designers</a> use imagery, type, and color to convey your book’s tone and genre. Our <a href="/book-marketing" class="llc-link">marketing team</a> can prepare a launch announcement or select an excerpt to introduce new readers to an earlier title.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- What We Do End -->

    <!-- Why Authors Choose Start -->
    <section class="llc-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 order-2 order-lg-1 pe-lg-5">
                    <div class="llc-eyebrow">Why Bookora</div>
                    <h2 class="llc-h2">Why Authors Choose <span>Bookora Publishing</span></h2>
                    <p class="llc-why-lead">How long should a reader have to wait for an answer? In a practical guide, we might suggest putting the answer in the first line. In a courtroom scene, the silence before a witness speaks might deserve a paragraph of its own.</p>
                    <div class="llc-why-points mt-4">
                        <p>At Bookora Publishing, we explain the reasoning behind an edit so you can decide whether it suits your book. We also compare drafts with interview notes, letters, and other research materials you share with us. If a class photograph places you in a town a year before your memoir says you moved there, we’ll flag the date and ask about it.</p>
                        <p>Your account manager keeps track of questions and feedback as the work moves between writers, editors, and designers. You have someone to call who knows the history of your project.</p>
                    </div>
                </div>
                <div class="col-lg-5 order-1 order-lg-2">
                    <div class="llc-why-art" data-aos="fade-left" data-aos-duration="1200">
                        <img src="/media/bookora-publishing-llc/why-fact-check.svg" class="llc-illustration" width="520" height="440" loading="lazy" alt="A manuscript page checked with a magnifying glass against a class photograph, with a date flagged in the margin">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Why Authors Choose End -->

    <!-- Our Approach Start -->
    <section class="llc-section llc-approach">
        <div class="container">
            <div class="llc-center llc-intro">
                <div class="llc-eyebrow">How We Work</div>
                <h2 class="llc-h2">Our Approach to Helping Authors</h2>
                <p>The steps we take depend on the services you choose and how far along you are with the book.</p>
            </div>
            <div class="llc-steps">
                <div class="llc-step" data-aos="fade-up" data-aos-duration="900">
                    <h3>Start with your goals.</h3>
                    <p>We discuss your readers, your material, and where you need help.</p>
                </div>
                <div class="llc-step" data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">
                    <h3>Plan the manuscript.</h3>
                    <p>As we outline each chapter, we note which questions still need research.</p>
                </div>
                <div class="llc-step" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
                    <h3>Work through the draft.</h3>
                    <p>After we write and edit the manuscript, you read it and help decide which passages to revise.</p>
                </div>
                <div class="llc-step" data-aos="fade-up" data-aos-duration="900">
                    <h3>Decide how the book will look.</h3>
                    <p>We prepare the interior layout and cover for the formats you’ve selected.</p>
                </div>
                <div class="llc-step" data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">
                    <h3>Prepare for publication.</h3>
                    <p>We check the files for each edition and help you submit them.</p>
                </div>
                <div class="llc-step" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
                    <h3>Plan promotion.</h3>
                    <p>If you’d like marketing help, we discuss how to reach your readers.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Our Approach End -->

    <!-- Our Commitment Start -->
    <section class="llc-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="llc-commit-art" data-aos="fade-right" data-aos-duration="1200">
                        <img src="/media/bookora-publishing-llc/commitment-shield.svg" class="llc-illustration" width="520" height="440" loading="lazy" alt="A signed author agreement, a sealed personal letter and a shield with a lock, standing for confidentiality">
                    </div>
                </div>
                <div class="col-lg-7 ps-lg-5">
                    <div class="llc-eyebrow">Our Promise</div>
                    <h2 class="llc-h2">Our Commitment to Authors and Their Stories</h2>
                    <p>A personal letter might help a writer understand a relationship even if you never want a word of it printed. We ask which details are for background and which belong in the book. Your voice and your intentions guide those decisions.</p>
                    <p class="mt-3">We handle your manuscript and personal information in confidence, as described in our <a href="/terms-and-conditions" class="llc-link">confidentiality terms</a> and <a href="/privacy-policy" class="llc-link">privacy policy</a>. Before work begins, we agree on what we’ll deliver, when you’ll receive it, and how revisions will work. We respect the intellectual property rights set out in your agreement and discuss any questions about ownership or credit with you.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Our Commitment End -->

    <!-- Closing Call to Action Start -->
    <section class="llc-section llc-cta">
        <div class="container llc-center">
            <div class="llc-eyebrow">Start Your Book</div>
            <h2 class="llc-h2"><span>BookoraPublishingLLC</span> – Helping Authors Bring Their Stories to Life</h2>
            <p>Perhaps you know exactly how your book should end but haven’t found the opening yet. Or you’ve finished the last round of revisions and want to see how the pages will look in print.</p>
            <p>Tell us what you’ve written so far and who you picture reading it. We can help you work through a difficult chapter or explore your book editing and publishing options. If you’re ready to publish, we’ll discuss the editions you have in mind.</p>
            <div class="llc-btns">
                <a href="/contact" class="llc-btn llc-btn-solid">Have a Book Idea? Let’s Bring Your Story to Life. <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                <a href="javascript:;" class="llc-btn llc-btn-ghost" title="Live Chat" onclick="setButtonURL();"><i class="fas fa-comments" aria-hidden="true"></i> LIVE CHAT</a>
            </div>
        </div>
    </section>
    <!-- Closing Call to Action End -->

</div>
@endsection
