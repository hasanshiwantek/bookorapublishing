@extends('components.layout')

@section('title') {{'Professional Book Writing Services | Bookora Publishing'}} @endsection
@section('description'){{'Writing, editing, eBook formatting, publishing and marketing for authors. Bookora Publishing helps turn a book idea into a finished book.'}}@endsection
@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/" />
<meta name="title" content="Professional Book Writing Services | Bookora Publishing">
<meta name="keywords" content="book writing services, Self Publishing Services, ghost writing book, children's writing books,">

<style>
    :root {
      --navy: #011f52;
      --orange: #f89838;
      --light: #f4f4f4;
    }

    * { box-sizing: border-box; }
/* 
    body {
      margin: 0;
      background: #fff;
      color: var(--navy);
      font-family: Arial, Helvetica, sans-serif;
    } */

    .testimonial-wrapper {
      padding: 40px 0 8px;
      overflow: hidden;
    }

    .testimonial-section {
      position: relative;
      max-width: 1440px;
      margin: 0 auto 40px;
      min-height: 335px;
      overflow: hidden;
    }

    .testimonial-section.first::before {
      content: "";
      position: absolute;
      left: 16px;
      top: -18px;
      width: 100px;
      height: 165px;
      background: #f2d7dc;
      border-radius: 0 0 45px 0;
      z-index: 0;
    }

    .testimonial-row {
      position: relative;
      z-index: 1;
      min-height: 335px;
    }

    .media-column {
      min-height: 335px;
      position: relative;
      overflow: hidden;
    }

    .testimonial-video,
    .testimonial-image {
      display: block;
      /* width: 100%; */
      /* height: 335px;
      object-fit: cover;
      background: #ddd; */
      /* height: 100%; */
        /* object-fit: contain; */
        background: #ddd;
        /* padding-bottom: 50px; */
        aspect-ratio: 8 / 7;
        padding-bottom: 0;
        object-fit: contain;
        width: 100%;
        height: 100%;
    }

    .video-wrapper {
        position: relative;
        width: 100%;
        height: 100%;
        min-height: 335px;
        overflow: hidden;
        background: #222;
    }

    /* Blurred/enlarged background */
    .video-bg {
        position: absolute;
        inset: -30px;
        width: calc(100% + 60px);
        height: calc(100% + 60px);

        object-fit: cover;

        filter: blur(18px);
        transform: scale(1.08);

        opacity: 0.75;

        pointer-events: none;
    }

    /* Main portrait video */
    .testimonial-video {
        position: relative;
        z-index: 2;

        /* display: block;
        width: 100%;
        height: 100%; */

        object-fit: contain;

        background: transparent;
    }

    .media-column::after {
      content: "";
      position: absolute;
      right: 0;
      top: 0;
      bottom: 0;
      width: 58px;
      pointer-events: none;
      background: linear-gradient(
        90deg,
        rgba(255,255,255,0),
        rgba(30,26,89,.05),
        rgba(30,26,89,.17)
      );
    }

    .content-column {
      min-height: 335px;
      background: var(--navy);
      color: #fff;
      padding: 68px 48px 68px 48px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .quote-mark {
      /* color: var(--orange);
      font-family: Georgia, serif;
      font-size: 64px;
      font-weight: 700;
      line-height: .55;
      height: 44px;
      margin-bottom: 17px; */
      margin-bottom: 25px;
    }

    .quote-mark img{
        max-width: 100%;
    }

    .testimonial-title {
      margin: 0;
      max-width: 700px;
      color: #fff;
      font-size: clamp(23px, 2vw, 32px);
      line-height: 1.14;
      font-weight: 800;
      letter-spacing: -.7px;
    }

    .orange-rule {
      width: 100%;
      max-width: 700px;
      height: 2px;
      background: var(--orange);
      margin: 24px 0 20px;
    }

    .testimonial-copy {
      max-width: 700px;
      margin: 0;
      font-size: 15px;
      line-height: 1.95;
      color: rgba(255,255,255,.96);
    }

    /* Second block */
    .testimonial-section.second {
      background: #f4f4f4;
      margin-bottom: 0;
    }

    .second .content-column {
      background: #f4f4f4;
      color: var(--navy);
      padding: 45px 50px 35px 40px;
      order: 1;
    }

    .second .media-column {
      order: 2;
    }

    .second .testimonial-title {
      color: var(--navy);
      max-width: 680px;
    }

    .second .testimonial-copy {
      color: var(--navy);
      max-width: 690px;
    }

    .second .media-column::before {
      content: "";
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 67px;
      z-index: 2;
      pointer-events: none;
      background: linear-gradient(
        90deg,
        rgba(220,220,220,.95),
        rgba(220,220,220,.28),
        rgba(220,220,220,0)
      );
    }

    .second .media-column::after {
      width: 67px;
      background: linear-gradient(
        90deg,
        rgba(220,220,220,0),
        rgba(220,220,220,.32),
        rgba(220,220,220,.95)
      );
    }

    @media (max-width: 991.98px) {
      .testimonial-section,
      .testimonial-row,
      .media-column,
      .content-column {
        min-height: auto;
      }

      .testimonial-video,
      .testimonial-image {
        height: 360px;
      }

      .content-column,
      .second .content-column {
        padding: 40px 30px;
      }

      .testimonial-title {
        font-size: 27px;
      }
    }

    @media (max-width: 767.98px) {
      .testimonial-wrapper { padding: 0; }

      .testimonial-row {
        display: flex;
        flex-direction: column;
      }

      .media-column,
      .content-column,
      .second .media-column,
      .second .content-column {
        width: 100%;
        order: initial;
      }

      .testimonial-video,
      .testimonial-image {
        height: 300px;
      }

      .content-column,
      .second .content-column {
        padding: 35px 24px 38px;
      }

      .quote-mark {
        font-size: 55px;
        margin-bottom: 14px;
      }

      .testimonial-title {
        font-size: 23px;
      }

      .orange-rule {
        margin: 19px 0 17px;
      }

      .testimonial-copy {
        font-size: 13px;
        line-height: 1.8;
      }
    }

    @media (max-width: 480px) {
      .testimonial-video,
      .testimonial-image {
        height: 260px;
      }

      .content-column,
      .second .content-column {
        padding: 30px 20px 32px;
      }

      .testimonial-title { font-size: 21px; }
      .testimonial-copy { font-size: 12px; }
    }

    /* Homepage content: headings now use h2 where the theme styled h3 */
    .exceptional-content h2 {
      font-size: 40px;
      font-weight: 700;
      color: #17154c;
      text-transform: uppercase;
      line-height: 50px;
    }
    .howdoes-contact h2 {
      font-size: 35px;
      font-weight: 700;
      color: #17154c;
      padding: 0 0 10px;
    }

    /* Hero buttons: longer labels, keep each button on one line */
    .banner-content .main-banner-btn {
      padding: 0 !important;
      justify-content: flex-start;
      flex-wrap: wrap;
      gap: 14px;
    }
    .banner-content .main-banner-btn a {
      display: inline-block;
      white-space: nowrap;
      margin: 0;
    }

    /* Why Choose cards: room for the longer copy */
    .leader-card .flip-box-front,
    .leader-card .flip-box-back { min-height: 370px; }

    /* Services: intro + explore links */
    .services-header p { max-width: 820px; margin: 15px auto 0; font-size: 17px; }
    .our-service-card p { font-size: 16px; }
    .our-service-card .service-explore {
      display: inline-block;
      margin: 5px 0 10px;
      color: #f89838;
      font-weight: 700;
      text-decoration: none;
    }
    .our-service-card .service-explore:hover { color: #17154c; }

    /* Portfolio intro */
    .portfolio-header p { color: #fff; max-width: 820px; margin: 0 auto; }
    /* Book store covers on the homepage: same size as the old portfolio covers (213 x 304) */
    .home-book-store img {
      width: 100%;
      max-width: 213px;
      height: auto;
      aspect-ratio: 213 / 304;
      object-fit: cover;
    }

    /* Story / writer sections: sub-points */
    .ultimate-ul.story-points li { padding: 0 0 10px; }
    .ultimate-content h3.writer-point {
      font-size: 20px;
      font-weight: 700;
      color: #17154c;
      margin: 15px 0 5px;
    }

    /* Process steps: show the full step text on tablet/mobile */
    .howdoes-disc p { height: auto !important; overflow: visible !important; }

    @media (max-width: 991.98px) {
      .exceptional-content h2 { font-size: 28px; line-height: 36px; }
      .howdoes-contact h2 { font-size: 28px; }
    }
    @media (max-width: 767.98px) {
      .leader-card .flip-box-front,
      .leader-card .flip-box-back { min-height: 340px; }
    }
    @media (max-width: 576px) {
      .exceptional-content h2 { font-size: 22px; line-height: 30px; }
    }
  </style>

<!-- Video testimonials: horizontal auto-scrolling row (copied from the testimonials page) -->
<style>
    /* Video testimonials slider: one video at a time, arrows to move by hand,
       moves on its own every few seconds (pauses on hover and while a video plays) */
    .hs-testimonials { padding: 40px 0 10px; position: relative; max-width: 1000px; margin: 0 auto; }
    .hs-viewport { overflow: hidden; margin: 0 64px; border-radius: 12px; touch-action: pan-y; }
    .hs-track { display: flex; will-change: transform; }
    .hs-track.is-animating { transition: transform .6s ease; }
    .hs-card {
        flex: 0 0 100%;
        min-width: 0;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #7070704d;
        display: flex;
        flex-direction: row;
    }
    .hs-media { background: #222; flex: 0 0 40%; aspect-ratio: 4 / 5; }
    .hs-media video { display: block; width: 100%; height: 100%; object-fit: contain; background: #222; }
    .hs-body { flex: 1 1 auto; padding: 34px 36px; text-align: left; display: flex; flex-direction: column; justify-content: center; min-width: 0; }
    .hs-quote img { max-width: 38px; margin-bottom: 14px; }
    .hs-title { font-size: 24px; line-height: 1.3; font-weight: 800; color: #011f52; margin: 0; }
    .hs-rule { width: 100%; height: 2px; background: #f89838; margin: 16px 0 14px; }
    .hs-copy {
        font-size: 16px; line-height: 1.75; color: #011f52; margin: 0;
        display: -webkit-box; -webkit-line-clamp: 10; -webkit-box-orient: vertical; overflow: hidden;
    }
    /* Arrows: at the sides on tablet/desktop, under the video on phones */
    .hs-nav { position: absolute; inset: 0; pointer-events: none; }
    .hs-arrow {
        pointer-events: auto;
        position: absolute; top: 50%; transform: translateY(-50%);
        width: 48px; height: 48px; border-radius: 50%;
        border: 2px solid #f89838; background: #f89838; color: #fff;
        font-size: 20px; line-height: 1; display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: .3s; box-shadow: 0 0 15px #00000017;
    }
    .hs-arrow:hover, .hs-arrow:focus-visible { background: #fff; color: #f89838; outline: none; }
    .hs-prev { left: 0; }
    .hs-next { right: 0; }
    @media (max-width: 991.98px) {
        .hs-title { font-size: 20px; }
        .hs-body { padding: 24px; }
        .hs-copy { font-size: 15px; }
    }
    @media (max-width: 767.98px) {
        .hs-viewport { margin: 0; }
        .hs-card { flex-direction: column; }
        .hs-media { flex-basis: auto; }
        .hs-nav { position: static; display: flex; justify-content: center; gap: 18px; margin-top: 16px; }
        .hs-arrow { position: static; transform: none; width: 44px; height: 44px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .hs-track.is-animating { transition: none; }
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var wrap = document.querySelector('.hs-testimonials');
    var viewport = wrap && wrap.querySelector('.hs-viewport');
    var track = viewport && viewport.querySelector('.hs-track');
    if (!track) return;
    var cards = Array.prototype.slice.call(track.children);
    var count = cards.length;
    if (count < 2) return;

    // Copies of the last and first card at the ends make the loop seamless
    var head = cards[count - 1].cloneNode(true), tail = cards[0].cloneNode(true);
    [head, tail].forEach(function (c) {
        c.setAttribute('aria-hidden', 'true');
        c.querySelectorAll('video').forEach(function (v) { v.removeAttribute('controls'); v.setAttribute('tabindex', '-1'); });
    });
    track.insertBefore(head, cards[0]);
    track.appendChild(tail);

    // Arrow buttons
    var nav = document.createElement('div');
    nav.className = 'hs-nav';
    nav.innerHTML = '<button type="button" class="hs-arrow hs-prev" aria-label="Previous testimonial"><i class="fa fa-chevron-left" aria-hidden="true"></i></button>' +
                    '<button type="button" class="hs-arrow hs-next" aria-label="Next testimonial"><i class="fa fa-chevron-right" aria-hidden="true"></i></button>';
    wrap.appendChild(nav);

    var index = 1, busy = false;
    var videos = track.querySelectorAll('.hs-video');
    function place(animate) {
        track.classList.toggle('is-animating', animate);
        track.style.transform = 'translateX(' + (-index * 100) + '%)';
    }
    function go(step) {
        if (busy) return;
        busy = true;
        videos.forEach(function (v) { if (!v.paused) v.pause(); });
        index += step;
        place(true);
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) settle();
    }
    function settle() {
        if (index === 0) { index = count; place(false); }
        else if (index === count + 1) { index = 1; place(false); }
        busy = false;
    }
    track.addEventListener('transitionend', function (e) { if (e.target === track) settle(); });
    place(false);

    nav.querySelector('.hs-prev').addEventListener('click', function () { go(-1); restart(); });
    nav.querySelector('.hs-next').addEventListener('click', function () { go(1); restart(); });

    // Swipe on touch screens
    var startX = null;
    viewport.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    viewport.addEventListener('touchend', function (e) {
        if (startX === null) return;
        var dx = e.changedTouches[0].clientX - startX; startX = null;
        if (Math.abs(dx) > 40) { go(dx > 0 ? -1 : 1); restart(); }
    });

    // Moves on its own (left to right), but not while hovered, while a video plays,
    // or for visitors who turned animations off
    var hovering = false, timer = null, DELAY = 6000;
    function playing() { return Array.prototype.some.call(videos, function (v) { return !v.paused && !v.ended; }); }
    function restart() {
        clearInterval(timer);
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        timer = setInterval(function () {
            if (!hovering && !playing() && !document.hidden) go(-1);
        }, DELAY);
    }
    wrap.addEventListener('mouseenter', function () { hovering = true; });
    wrap.addEventListener('mouseleave', function () { hovering = false; });

    // Only one video plays at a time
    videos.forEach(function (video) {
        video.addEventListener('play', function () {
            videos.forEach(function (other) { if (other !== video && !other.paused) other.pause(); });
        });
    });
    restart();
});
</script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {

        const mainVideo = document.querySelector('.testimonial-video');
        const backgroundVideo = document.querySelector('.video-bg');

        if (!mainVideo || !backgroundVideo) {
            return; // single-video layout is commented out; nothing to sync
        }

        mainVideo.addEventListener('play', function () {
            backgroundVideo.currentTime = mainVideo.currentTime;
            backgroundVideo.play();
        });

        mainVideo.addEventListener('pause', function () {
            backgroundVideo.pause();
        });

        mainVideo.addEventListener('seeking', function () {
            backgroundVideo.currentTime = mainVideo.currentTime;
        });

        mainVideo.addEventListener('timeupdate', function () {
            if (Math.abs(
                backgroundVideo.currentTime - mainVideo.currentTime
            ) > 0.2) {
                backgroundVideo.currentTime = mainVideo.currentTime;
            }
        });

    });
    </script>
@endsection

@section('content')


<section class="main-banner-bg" style="background-image: url(assets/images/banner/main-banner.webp);">
    <div class="container">
        <div class="row">
            <div class="col-md-6  my-auto">
                <div class="banner-content">
                    <h5 data-aos="fade-right"> <img src="/assets/images/line-2.svg" class="img-fluid px-2"
                            alt="Bookora Publishing">We Simplify Book Writing </h5>
                    <h1>Professional Book Writing Services for Every Author</h1>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>A book starts as an idea. Getting it written and then into readers' hands takes more time
                        than most people expect. Bookora Publishing works with first-time and established authors.
                        We write and edit, design and format, then publish and market. If you're ready to get your
                        book moving, take a look at our book writing services.</p>
                    <div class="main-banner-btn ">
                        <div class="contact-btn">
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#exampleModal"> DISCUSS
                                YOUR BOOK IDEA</a>
                        </div>
                        <div class="service-btn">
                            <a href="#services"> EXPLORE OUR SERVICES </a>
                        </div>
                        <div class="service-btn">
                            <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                                onclick="setButtonURL();"> CHAT NOW</a>
                        </div>
                    </div>
                    <div class="trust-pilots-link">
                        <ul>
                            <!--<li>-->
                            <!--    <a href="javascript:void(0);">-->
                            <!--        <img src="/assets/images/barkk.webp" class="img-fluid">-->
                            <!--    </a>-->
                            <!--</li>-->
                            <li>
                                <a href="javascript:void(0);">
                                    <img src="/assets/images/norton.webp" class="img-fluid">
                                </a>
                            </li>
                            <li>
                                <a href="https://www.trustpilot.com/review/bookorapublishing.com" target="blank">
                                    <img src="/assets/images/trstpilot.webp" class="img-fluid">
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 ">
                <img src="/assets/images/banner/main-banner-1.webp" class="img-fluid py-5"
                    alt="Bookora Publishing">
            </div>
        </div>
    </div>
    <div class="col-md-12 container-fluid">
        <div class="ticker-wrap">
            <div class="ticker">
                <div class="ticker__item">We transform your thoughts, into great reads.</div>
                <div class="ticker__item">We transform your thoughts, into great reads.</div>
                <div class="ticker__item">We transform your thoughts, into great reads.</div>
            </div>
        </div>
    </div>
</section>
<!-- Main Header End -->
<!-- Banner Logo Start -->
<section class="banner-logo-bg">
    <div class="container">
        <div class="row">
            <!-- <img src="/assets/images/banner/banner-logo.svg" class="img-fluid pt-5" alt="Bookora Publishing"> -->
            <div class="">
                <div class="owl-carousel owl-banner-logo owl-theme ">
                    <div class="item"><img src="/assets/images/banner-logo/bl-1.webp" class="img-fluid"
                            alt="Bookora Publishing"></div>
                    <div class="item"><img src="/assets/images/banner-logo/bl-2.webp" class="img-fluid"
                            alt="Bookora Publishing"></div>
                    <div class="item"><img src="/assets/images/banner-logo/bl-3.webp" class="img-fluid"
                            alt="Bookora Publishing"></div>
                    <div class="item"><img src="/assets/images/banner-logo/bl-4.webp" class="img-fluid"
                            alt="Bookora Publishing"></div>
                    <div class="item"><img src="/assets/images/banner-logo/bl-5.webp" class="img-fluid"
                            alt="Bookora Publishing"></div>
                    <div class="item"><img src="/assets/images/banner-logo/bl-6.webp" class="img-fluid"
                            alt="Bookora Publishing"></div>
                </div>
            </div>
            <div class="banner-form" data-aos="fade-up" data-aos-duration="1000">
                <form class="row" action='/submitform' id="faram" method='POST' accept-charset='UTF-8'>
                    @csrf
                   
                    <div class="col-md-3 col-md-3">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Name" id="LastName" name="firstName"
                                required >
                        </div>
                        <!--<div class="input-group">-->
                        <input type="hidden" class="form-control" name="description" id="Designation"
                            placeholder="Title" value="Horizontal Form">
                        <!--</div>-->
                    </div>
                    <div class="col-md-3 col-md-3">
                        <div class="input-group">
                            <input type="email" class="form-control" ftype='email' id="Email" name="emailAddress"
                                placeholder="Email" required>
                        </div>
                    </div>
                    <div class="col-md-3 col-md-3">
                        <div class="input-group">
                            <input name="mobileNumber" class="form-control" type="text" id="Mobile" maxlength="11"
                                minlength="5" onkeypress="return event.charCode>=48 && event.charCode<=57"
                                placeholder="Number">

                        </div>
                    </div>
                    <div class="banner-btn col-md-3">
                        <button type="submit" id="btnSubmitFaram"> LET'S START</button>
                    </div>
                   
                </form>
                <!--</form>-->
            </div>
        </div>
    </div>
</section>
<!-- Banner Logo End -->
<!-- Video Testimonials Start -->
<section class="howdoes-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto howdoes-header text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Authors on Working With Us</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>See what authors say about working with Bookora Publishing, including manuscript
                    development, editorial help and the final publishing stages.</p>
            </div>
            <!-- ===== NEW LAYOUT: horizontal auto-scrolling video testimonials (same as the testimonials page) =====
                 To go back to the single-video layout, delete this block (down to "END NEW LAYOUT")
                 and remove the "OLD LAYOUT" comment markers below it. -->
            <div class="col-12 hs-testimonials">
                <div class="hs-viewport">
                    <div class="hs-track">
                        <div class="hs-card">
                            <div class="hs-media">
                                <video class="hs-video" controls controlsList="nodownload" preload="none" playsinline poster="/assets/images/thumbnails/testimonial-3.png">
                                    <source src="/assets/testimonials/testimonial-3.mp4" type="video/mp4">
                                    Your browser does not support HTML5 video.
                                </video>
                            </div>
                            <div class="hs-body">
                                <div class="hs-quote"><img src="/assets/images/commas.png" alt=""></div>
                                <h3 class="hs-title">How Bookora Publishing Turned My Manuscript Into a Best-Seller</h3>
                                <div class="hs-rule"></div>
                                <p class="hs-copy">Working with Bookora Publishing was a transformative experience. From refining the manuscript to launch, their dedicated editorial and marketing team supported me at every step—turning my book into a true reader favorite. I couldn’t have asked for a more professional, caring, and results-driven partner.</p>
                            </div>
                        </div>
                        <div class="hs-card">
                            <div class="hs-media">
                                <video class="hs-video" controls controlsList="nodownload" preload="none" playsinline poster="/assets/images/thumbnails/testimonial-4.png">
                                    <source src="/assets/testimonials/testimonial-4.mp4" type="video/mp4">
                                    Your browser does not support HTML5 video.
                                </video>
                            </div>
                            <div class="hs-body">
                                <div class="hs-quote"><img src="/assets/images/commas.png" alt=""></div>
                                <h3 class="hs-title">A heartfelt thank you to Bookora Publishing</h3>
                                <div class="hs-rule"></div>
                                <p class="hs-copy">for making my dream of becoming a published author a reality.</p>
                            </div>
                        </div>
                        <div class="hs-card">
                            <div class="hs-media">
                                <video class="hs-video" controls controlsList="nodownload" preload="none" playsinline poster="/assets/images/thumbnails/testimonial-2.png">
                                    <source src="/assets/testimonials/testimonial-2.mp4" type="video/mp4">
                                    Your browser does not support HTML5 video.
                                </video>
                            </div>
                            <div class="hs-body">
                                <div class="hs-quote"><img src="/assets/images/commas.png" alt=""></div>
                                <h3 class="hs-title">I would like to thank bookora publishing</h3>
                                <div class="hs-rule"></div>
                                <p class="hs-copy">I would like to thank bookora publishing, especially Ronnie Adams. They have made it possible</p>
                            </div>
                        </div>
                        <div class="hs-card">
                            <div class="hs-media">
                                <video class="hs-video" controls controlsList="nodownload" preload="none" playsinline poster="/assets/images/thumbnails/testimonial-1-2.png">
                                    <source src="/assets/testimonials/testimonial-1-2.mp4" type="video/mp4">
                                    Your browser does not support HTML5 video.
                                </video>
                            </div>
                            <div class="hs-body">
                                <div class="hs-quote"><img src="/assets/images/commas.png" alt=""></div>
                                <h3 class="hs-title">How Bookora Publishing Turned My Manuscript Into a Best-Seller</h3>
                                <div class="hs-rule"></div>
                                <p class="hs-copy">Working with Bookora Publishing was a transformative experience. From refining the manuscript to launch, their dedicated editorial and marketing team supported me at every step—turning my book into a true reader favorite. I couldn’t have asked for a more professional, caring, and results-driven partner.</p>
                            </div>
                        </div>
                        <div class="hs-card">
                            <div class="hs-media">
                                <video class="hs-video" controls controlsList="nodownload" preload="none" playsinline poster="/assets/images/thumbnails/testimonial-5.png">
                                    <source src="/assets/testimonials/testimonial-5.mp4" type="video/mp4">
                                    Your browser does not support HTML5 video.
                                </video>
                            </div>
                            <div class="hs-body">
                                <div class="hs-quote"><img src="/assets/images/commas.png" alt=""></div>
                                <h3 class="hs-title">I would like to thank bookora publishing</h3>
                                <div class="hs-rule"></div>
                                <p class="hs-copy">I would like to thank bookora publishing, especially Ronnie Adams. They have made it possible</p>
                            </div>
                        </div>
                        <div class="hs-card">
                            <div class="hs-media">
                                <video class="hs-video" controls controlsList="nodownload" preload="none" playsinline poster="/assets/images/thumbnails/testimonial-6.png">
                                    <source src="/assets/testimonials/spanish.mp4" type="video/mp4">
                                    Your browser does not support HTML5 video.
                                </video>
                            </div>
                            <div class="hs-body">
                                <div class="hs-quote"><img src="/assets/images/commas.png" alt=""></div>
                                <h3 class="hs-title">Cómo Bookora Publishing convirtió mi manuscrito en un éxito de ventas</h3>
                                <div class="hs-rule"></div>
                                <p class="hs-copy">"Hola, soy Mariluz Orjuela y este es nuestro libro Luke the Keeshond On the Farm. Quiero agradecer a Book Ora y especialmente a Ronnie Adams por su apoyo, consejos y paciencia durante todo el proceso.</p>
                            </div>
                        </div>
                        <div class="hs-card">
                            <div class="hs-media">
                                <video class="hs-video" controls controlsList="nodownload" preload="none" playsinline poster="/assets/images/thumbnails/testimonial-6-1.png">
                                    <source src="/assets/testimonials/englis.mp4" type="video/mp4">
                                    Your browser does not support HTML5 video.
                                </video>
                            </div>
                            <div class="hs-body">
                                <div class="hs-quote"><img src="/assets/images/commas.png" alt=""></div>
                                <h3 class="hs-title">I would like to thank bookora publishing</h3>
                                <div class="hs-rule"></div>
                                <p class="hs-copy">I am Mary Luz Orjuela and this is my new book, Luke the Keeshond On the Farm. I want to thank Book Ora and especially Ronnie Adams for all their support, their guidance and patience during the whole publishing process.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ===== END NEW LAYOUT ===== -->

            {{-- OLD LAYOUT: single video testimonial START
            <main class="testimonial-wrapper">

                <!-- First section: video + content -->
                <!--<section class="testimonial-section first">-->
                <!--<div class="container px-2 px-md-3">-->
                <!--    <div class="row g-0 testimonial-row">-->

                <!--    <div class="col-lg-5 media-column">-->
                <!--        <div class="video-wrapper">-->

                <!--            <video-->
                <!--            class="video-bg"-->
                <!--            muted-->
                <!--            loop-->
                <!--            playsinline-->
                <!--            poster="/assets/images/thumbnails/testimonial-1-2.png">-->
                <!--            <source src="/assets/testimonials/testimonial-1-2.mp4" type="video/mp4">-->
                <!--            Your browser does not support HTML5 video.-->
                <!--            </video>-->

                <!--            <video-->
                <!--            class="testimonial-video"-->
                <!--            controls-->
                <!--            autoplay-->
                <!--            controlsList="nodownload"-->
                <!--            preload="metadata"-->
                <!--            poster="/assets/images/thumbnails/testimonial-1-2.png">-->
                <!--            <source src="/assets/testimonials/testimonial-1-2.mp4" type="video/mp4">-->
                <!--            Your browser does not support HTML5 video.-->
                <!--            </video>-->

                <!--        </div>-->
                <!--    </div>-->

                <!--    <div class="col-lg-7">-->
                <!--        <div class="content-column">-->
                <!--        <div class="quote-mark"><img src="/assets/images/commas.png" alt=""></div>-->

                <!--        <h1 class="testimonial-title">-->
                <!--        How Bookora Publishing Turned My Manuscript Into a Best-Seller-->
                <!--        </h1>-->

                <!--        <div class="orange-rule"></div>-->

                <!--        <p class="testimonial-copy">-->
                <!--        Working with Bookora Publishing was a transformative experience.-->
                <!--        From refining the manuscript to launch, their dedicated editorial and-->
                <!--        marketing team supported me at every step—turning my book into a true-->
                <!--        reader favorite. I couldn’t have asked for a more professional, caring,-->
                <!--        and results-driven partner.-->
                <!--        </p>-->
                <!--        </div>-->
                <!--    </div>-->

                <!--    </div>-->
                <!--</div>-->
                <!--</section>-->
                <section class="testimonial-section first">
                <div class="container px-2 px-md-3">
                    <div class="row g-0 testimonial-row">

                    <div class="col-lg-5 media-column">
                        <div class="video-wrapper">

                            <video
                            class="video-bg"
                            muted
                            loop
                            playsinline
                            poster="/assets/images/thumbnails/testimonial-3.png">
                            <source src="/assets/testimonials/testimonial-3.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                            <video
                            class="testimonial-video"
                            controls
                            controlsList="nodownload"
                            preload="metadata"
                            poster="/assets/images/thumbnails/testimonial-3.png">
                            <source src="/assets/testimonials/testimonial-3.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="content-column">
                        <div class="quote-mark"><img src="/assets/images/commas.png" alt=""></div>

                        <h3 class="testimonial-title">
                        How Bookora Publishing Turned My Manuscript Into a Best-Seller
                        </h3>

                        <div class="orange-rule"></div>

                        <p class="testimonial-copy">
                        Working with Bookora Publishing was a transformative experience.
                        From refining the manuscript to launch, their dedicated editorial and
                        marketing team supported me at every step—turning my book into a true
                        reader favorite. I couldn’t have asked for a more professional, caring,
                        and results-driven partner.
                        </p>
                        </div>
                    </div>

                    </div>
                </div>
                </section>

                <!-- Second section: content + image -->
                <!-- <section class="testimonial-section second">
                <div class="container-fluid px-2 px-md-3">
                    <div class="row g-0 testimonial-row">

                    <div class="col-lg-7 content-column">
                        <div class="content-column">
                        <div class="quote-mark"><img src="/assets/images/commas.png" alt=""></div>

                        <h2 class="testimonial-title">
                        Why I Chose Atlas Publishing Group and the Results Surprised Me
                        </h2>

                        <div class="orange-rule"></div>

                        <p class="testimonial-copy">
                        Working with Atlas Publishing Group exceeded all my expectations.
                        Their team guided me beyond just editing they helped shape my vision,
                        build confidence, and elevate my story to a level I couldn’t have
                        achieved alone. The support, understanding, and professionalism they
                        offered made this journey not just successful, but truly fulfilling.
                        </p>
                    </div>
                    </div>

                    <div class="col-lg-5 media-column">
                        <img
                        src="testimonial-2.jpg"
                        class="testimonial-image"
                        alt="Atlas Publishing Group testimonial">
                    </div>

                    </div>
                </div>
                </section> -->

            </main>
            OLD LAYOUT END --}}
        </div>
    </div>
</section>
<!-- Video Testimonials End -->
<!-- Book Store (replaces Portfolio) Start -->
<section class="portfolio-bg">
    <div class="container">
        <div class="row">
            <div class="portfolio-header text-center">
                <h4>BOOK STORE</h4>
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">A Look at Books and Projects</h2>
                <p>Browse titles and projects linked to the book writing company, Bookora Publishing. You'll
                    see different book categories and the creative work behind each featured title.</p>
            </div>
            {{-- BOOK STORE COVERS (new): the latest published books from the book store.
                 To bring back the old portfolio with category tabs, delete this block and
                 remove the "OLD PORTFOLIO" comment markers below. --}}
            <div class="row justify-content-center home-book-store">
                @foreach($books ?? [] as $book)
                <div class="col-md-2 p-3">
                    <a href="/book-store/{{ $book->slug }}" title="{{ $book->short_title }}"><img
                            src="{{ asset($book->cover_image) }}" class="img-fluid" width="213" height="304"
                            loading="lazy" alt="{{ $book->title }} by {{ $book->author }}"></a>
                </div>
                @endforeach
            </div>
            {{-- OLD PORTFOLIO (category tabs) START
            <div class="">
                <ul class="nav nav-pills mb-3 d-flex justify-content-center portfolio-btn" id="pills-tab"
                    role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-1-tab" data-bs-toggle="pill" data-bs-target="#pills-1"
                            type="button" role="tab" aria-controls="pills-1" aria-selected="true">FICTION</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-2-tab" data-bs-toggle="pill" data-bs-target="#pills-2"
                            type="button" role="tab" aria-controls="pills-2" aria-selected="false">BIOGRAPHY</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-3-tab" data-bs-toggle="pill" data-bs-target="#pills-3"
                            type="button" role="tab" aria-controls="pills-3" aria-selected="false">NON
                            FICTION</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-4-tab" data-bs-toggle="pill" data-bs-target="#pills-4"
                            type="button" role="tab" aria-controls="pills-4" aria-selected="false">ROMANCE</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-5-tab" data-bs-toggle="pill" data-bs-target="#pills-5"
                            type="button" role="tab" aria-controls="pills-5" aria-selected="false">THRILLER</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-6-tab" data-bs-toggle="pill" data-bs-target="#pills-6"
                            type="button" role="tab" aria-controls="pills-6" aria-selected="false">CHILDRENS
                            BOOK</button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-1" role="tabpanel" aria-labelledby="pills-1-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/1.webp"><img
                                        src="/assets/images/books/1.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/2.webp"><img
                                        src="/assets/images/books/2.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/3.webp"><img
                                        src="/assets/images/books/3.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/4.webp"><img
                                        src="/assets/images/books/4.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/5.webp"><img
                                        src="/assets/images/books/5.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/6.webp"><img
                                        src="/assets/images/books/6.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/7.webp"><img
                                        src="/assets/images/books/7.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/8.webp"><img
                                        src="/assets/images/books/8.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/9.webp"><img
                                        src="/assets/images/books/9.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/10.webp"><img
                                        src="/assets/images/books/10.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/11.webp"><img
                                        src="/assets/images/books/11.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/12.webp"><img
                                        src="/assets/images/books/12.webp" class="img-fluid"
                                        alt="Fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-2" role="tabpanel" aria-labelledby="pills-2-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-1.webp"><img
                                        src="/assets/images/books/biography/b-1.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-2.webp"><img
                                        src="/assets/images/books/biography/b-2.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-3.webp"><img
                                        src="/assets/images/books/biography/b-3.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-4.webp"><img
                                        src="/assets/images/books/biography/b-4.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-5.webp"><img
                                        src="/assets/images/books/biography/b-5.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-6.webp"><img
                                        src="/assets/images/books/biography/b-6.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-7.webp"><img
                                        src="/assets/images/books/biography/b-7.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-8.webp"><img
                                        src="/assets/images/books/biography/b-8.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-9.webp"><img
                                        src="/assets/images/books/biography/b-9.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-10.webp"><img
                                        src="/assets/images/books/biography/b-10.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-11.webp"><img
                                        src="/assets/images/books/biography/b-11.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-12.webp"><img
                                        src="/assets/images/books/biography/b-12.webp" class="img-fluid"
                                        alt="Biography book cover - Bookora Publishing portfolio"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-3" role="tabpanel" aria-labelledby="pills-3-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-1.webp"><img
                                        src="/assets/images/books/fiction/f-1.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-2.webp"><img
                                        src="/assets/images/books/fiction/f-2.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-3.webp"><img
                                        src="/assets/images/books/fiction/f-3.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-4.webp"><img
                                        src="/assets/images/books/fiction/f-4.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-5.webp"><img
                                        src="/assets/images/books/fiction/f-5.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-6.webp"><img
                                        src="/assets/images/books/fiction/f-6.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-7.webp"><img
                                        src="/assets/images/books/fiction/f-7.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-8.webp"><img
                                        src="/assets/images/books/fiction/f-8.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-9.webp"><img
                                        src="/assets/images/books/fiction/f-9.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-10.webp"><img
                                        src="/assets/images/books/fiction/f-10.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-11.webp"><img
                                        src="/assets/images/books/fiction/f-11.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-12.webp"><img
                                        src="/assets/images/books/fiction/f-12.webp" class="img-fluid"
                                        alt="Non-fiction book cover - Bookora Publishing portfolio"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-4" role="tabpanel" aria-labelledby="pills-4-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-1.webp"><img
                                        src="/assets/images/books/romance/r-1.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-2.webp"><img
                                        src="/assets/images/books/romance/r-2.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-3.webp"><img
                                        src="/assets/images/books/romance/r-3.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-4.webp"><img
                                        src="/assets/images/books/romance/r-4.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-5.webp"><img
                                        src="/assets/images/books/romance/r-5.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-6.webp"><img
                                        src="/assets/images/books/romance/r-6.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-7.webp"><img
                                        src="/assets/images/books/romance/r-7.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-8.webp"><img
                                        src="/assets/images/books/romance/r-8.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-9.webp"><img
                                        src="/assets/images/books/romance/r-9.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-10.webp"><img
                                        src="/assets/images/books/romance/r-10.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-11.webp"><img
                                        src="/assets/images/books/romance/r-11.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-14.webp"><img
                                        src="/assets/images/books/romance/r-14.webp" class="img-fluid"
                                        alt="Romance book cover - Bookora Publishing portfolio"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-5" role="tabpanel" aria-labelledby="pills-5-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-1.webp"><img
                                        src="/assets/images/books/thriller/t-1.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-2.webp"><img
                                        src="/assets/images/books/thriller/t-2.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-3.webp"><img
                                        src="/assets/images/books/thriller/t-3.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-4.webp"><img
                                        src="/assets/images/books/thriller/t-4.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-5.webp"><img
                                        src="/assets/images/books/thriller/t-5.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-6.webp"><img
                                        src="/assets/images/books/thriller/t-6.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-7.webp"><img
                                        src="/assets/images/books/thriller/t-7.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-8.webp"><img
                                        src="/assets/images/books/thriller/t-8.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-9.webp"><img
                                        src="/assets/images/books/thriller/t-9.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-10.webp"><img
                                        src="/assets/images/books/thriller/t-10.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-11.webp"><img
                                        src="/assets/images/books/thriller/t-11.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-12.webp"><img
                                        src="/assets/images/books/thriller/t-12.webp" class="img-fluid"
                                        alt="Thriller book cover - Bookora Publishing portfolio"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-6" role="tabpanel" aria-labelledby="pills-6-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-1.webp"><img
                                        src="/assets/images/books/children/c-1.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-2.webp"><img
                                        src="/assets/images/books/children/c-2.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-3.webp"><img
                                        src="/assets/images/books/children/c-3.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-4.webp"><img
                                        src="/assets/images/books/children/c-4.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-5.webp"><img
                                        src="/assets/images/books/children/c-5.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-6.webp"><img
                                        src="/assets/images/books/children/c-6.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-7.webp"><img
                                        src="/assets/images/books/children/c-7.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-8.webp"><img
                                        src="/assets/images/books/children/c-8.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-9.webp"><img
                                        src="/assets/images/books/children/c-9.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-10.webp"><img
                                        src="/assets/images/books/children/c-10.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-11.webp"><img
                                        src="/assets/images/books/children/c-11.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-12.webp"><img
                                        src="/assets/images/books/children/c-12.webp" class="img-fluid"
                                        alt="Children's book cover - Bookora Publishing portfolio"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            OLD PORTFOLIO END --}}
            <div class="portfolio-btn-btm d-flex justify-content-center mx-auto py-4">
                <a href="/book-store"> VIEW ALL BOOKS</a>
            </div>
        </div>
    </div>
</section>
<!-- Book Store (replaces Portfolio) End -->
<!-- Exceptational  Approach Start -->
<section class="exceptional-bg">
    <div class="container-fluid">
        <div class="row ">
            <div class="col-md-6 p-0 my-auto">
                <img src="/assets/images/exceptional.webp" class="img-fluid exceptional-right-img"
                    alt="Bookora Publishing">
            </div>
            <div class="col-lg-5 m-auto ">
                <div class="exceptional-content">
                    <h5 data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg"
                            class="img-fluid px-2" alt="Bookora Publishing">We Simplify Book Writing</h5>
                    <h2>Numbers Behind Our Work</h2>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                </div>
                <div class="exceptional-icon-inner">
                    <div class="exceptional-icon row">
                        <div class="col-md-5">
                            <img src="/assets/images/icon/icon-1.webp" class="img-fluid" alt="Bookora Publishing">
                        </div>
                        <div class="col-md-7 py-2">
                            <h2 id="count1">10 +</h2>
                            <h5>Years of Experience</h5>
                        </div>
                    </div>
                    <div class="exceptional-icon row">
                        <div class="col-md-5">
                            <img src="/assets/images/icon/icon-2.webp" class="img-fluid" alt="Bookora Publishing">
                        </div>
                        <div class="col-md-7 py-2">
                            <h2 id="count2">700 +</h2>
                            <h5>Books Written</h5>
                        </div>
                    </div>
                    <div class="exceptional-icon row">
                        <div class="col-md-5">
                            <img src="/assets/images/icon/icon-3.webp" class="img-fluid" alt="Bookora Publishing">
                        </div>
                        <div class="col-md-7 py-2">
                            <h2 id="count3">250 +</h2>
                            <h5>American Writers</h5>
                        </div>
                    </div>
                </div>

                <script type="text/javascript">

                    document.addEventListener("DOMContentLoaded", () => {
                        function counter(id, start, end, duration) {
                            let obj = document.getElementById(id),
                                current = start,
                                range = end - start,
                                increment = end > start ? 1 : -1,
                                step = Math.abs(Math.floor(duration / range)),
                                timer = setInterval(() => {
                                    current += increment;
                                    obj.textContent = current + '+';
                                    // console.log(obj.textContent);
                                    if (current == end) {
                                        clearInterval(timer);
                                    }
                                }, step);
                        }
                        counter("count1", 0, 10, 3000);
                        counter("count2", 100, 700, 2500);
                        counter("count3", 0, 250, 3000);
                    });



                </script>
            </div>
        </div>
    </div>
</section>
<!-- Exceptational Approach End -->
<!-- Your Leader Start -->
<section class="leader-bg">
    <div class="container">
        <div class="row">
            <div class="leader-text col-md-9 mx-auto">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Support That Goes Beyond the Manuscript</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Giving a book to another team takes trust, and not just in your ideas. Your time and creative
                    direction are involved too. Bookora Publishing, a book writing company, answers that with plain
                    guidance and quick replies. We also keep a close eye on each project so you're never left
                    guessing where it stands.</p>
            </div>
            <div class="leader-card ">
                <div class="box-container row ">
                    <div class="box-item col-md-3 col-md-4">
                        <div class="flip-box">
                            <div class="flip-box-front "
                                style="background-image: url('assets/images/book-cover/f-1.webp');">
                                <div class="inner leader-inner-text color-black">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-4.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Clear Project Guidance</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>We start by talking. We want to hear your concept and who you're writing it for. Your goals matter too. Once we know all that, we can say what kind of support the book needs.</p>
                                </div>
                            </div>
                            <div class="flip-box-back"
                                style="background-image: url('assets/images/book-cover/f-1b.webp');">
                                <div class="inner leader-inner-text color-white">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-4.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Clear Project Guidance</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>We start by talking. We want to hear your concept and who you're writing it for. Your goals matter too. Once we know all that, we can say what kind of support the book needs.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-item col-md-3 col-md-4">
                        <div class="flip-box">
                            <div class="flip-box-front "
                                style="background-image: url('assets/images/book-cover/f-2.webp');">
                                <div class="inner leader-inner-text color-black">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-5.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Responsive Communication</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>Questions are welcome at any point. The team sends updates as the project moves through its planned stages.</p>
                                </div>
                            </div>
                            <div class="flip-box-back"
                                style="background-image: url('assets/images/book-cover/f-2b.webp');">
                                <div class="inner leader-inner-text color-white">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-5.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Responsive Communication</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>Questions are welcome at any point. The team sends updates as the project moves through its planned stages.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-item col-md-3 col-md-4">
                        <div class="flip-box">
                            <div class="flip-box-front "
                                style="background-image: url('assets/images/book-cover/f-3.webp');">
                                <div class="inner leader-inner-text color-black">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-6.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Revision Support</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>Got feedback on a draft? Send it over and the team will talk through the changes with you, within the revision terms agreed for your project.</p>
                                </div>
                            </div>
                            <div class="flip-box-back"
                                style="background-image: url('assets/images/book-cover/f-3b.webp');">
                                <div class="inner leader-inner-text color-white">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-6.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Revision Support</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>Got feedback on a draft? Send it over and the team will talk through the changes with you, within the revision terms agreed for your project.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-item col-md-3 col-md-4">
                        <div class="flip-box">
                            <div class="flip-box-front "
                                style="background-image: url('assets/images/book-cover/f-4.webp');">
                                <div class="inner leader-inner-text color-black">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-7.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Careful Review</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>Every stage gets a proper look, whether it's the outline, the first draft, the final manuscript or the publishing files.</p>
                                </div>
                            </div>
                            <div class="flip-box-back"
                                style="background-image: url('assets/images/book-cover/f-4b.webp');">
                                <div class="inner leader-inner-text color-white">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-7.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Careful Review</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>Every stage gets a proper look, whether it's the outline, the first draft, the final manuscript or the publishing files.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Your Leader End -->
<section class="cta-bg" data-aos="zoom-in-down" data-aos-duration="3000">
    <div class="container">
        <div class="row">
            <div class="cta-text text-center">
                <h2>Have a Story That’s Worth Telling?</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>We write your story in a way that renders the readers utterly spellbound.</p>
                <div class=" cta-btn pt-3">
                    <div class="contact-btn">
                        <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                            onclick="setButtonURL();"> Live Chat</a>
                    </div>
                    <div class="contact-btn">
                        <a href="tel:+16266860175"> Call us: (626) 686-0175 </a>
                    </div>
                    <div class="service-btn">
                        <a href="/#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Services Start -->
<!-- Ultimate Start -->
<section class="ultimate-bg-2">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="ultimate-content">
                    <h5 data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg"
                            class="img-fluid px-2" alt="Bookora Publishing"> Have a Story That’s Worth
                        Telling?</h5>
                    <h2>Start With the Idea You Already Have</h2>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>Some books come out of a personal experience. A business idea can be the starting point.
                        Or maybe it's a fictional character that's stayed in your head, or an idea you've meant to
                        write down for years. You can begin without having every chapter worked out. We have a
                        team of professional book writers who can efficiently transform your thoughts into quality
                        words. <br><br> Before writing begins, we need to know who you hope will read the book.
                        Then there's the question of how you want it to sound. We keep both answers in view
                        throughout the project, right up to the final manuscript.</p>
                    <p class="mt-3"><strong>What goes into the work:</strong></p>
                    <ul class="ultimate-ul story-points mt-2">
                        <li><strong>Project Planning:</strong> At the start, we settle the purpose, the scope and
                            the direction of the book.</li>
                        <li><strong>Research and Development:</strong> We gather the facts and background material
                            the manuscript needs. Some details call for a closer look.</li>
                        <li><strong>Book Outlining:</strong> Your ideas become a detailed plan for the chapters,
                            showing how the book fits together.</li>
                        <li><strong>Writer Collaboration:</strong> You'll see drafts while the writing is in
                            progress. Your comments and preferences help us work out what to change.</li>
                        <li><strong>Final Refinement:</strong> One more careful read, and any last changes, before
                            the manuscript moves toward publication.</li>
                    </ul>
                    <div class="main-banner-btn">
                        <div class="contact-btn">
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                LET'S DISCUSS YOUR STORY</a>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-md-6 my-auto">
                <img src="/assets/images/story-1.webp" class="img-fluid " alt="Bookora Publishing ">
            </div>
        </div>
    </div>
</section>
<!-- Ultimate End -->
<section class="our-services-bg" id="services">
    <div class="container">
        <div class="row">
            <div class="services-header text-center">
                <h4>OUR SERVICE</h4>
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Writing and Publishing, All in One Place</h2>
                <p>Need help with one part of your book? You can choose just that service. Or, if you'd rather
                    keep the work together, we can help with the stages leading from the manuscript to
                    publication and promotion.</p>
            </div>
            <div class="col-md-3 our-service-card-border">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-7.webp" class="img-fluid" alt="Book Writing - Bookora Publishing">
                    <h4>Book Writing</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Thinking about a book but haven't started drafting? It might be a novel, a memoir, a biography or a nonfiction book. We work from your concept, organizing and writing the material into a complete manuscript that's easy to follow.</p>
                    <a href="/ebook-writing" class="service-explore">Explore Book Writing &rarr;</a>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-6.webp" class="img-fluid" alt="Ghostwriting - Bookora Publishing">
                    <h4>Ghostwriting</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Your ideas, experiences or expertise go in. A manuscript comes out, written in a voice that reflects your vision. That's our book ghostwriting services.</p>
                    <a href="/ghostwriting-services" class="service-explore">Explore Ghostwriting &rarr;</a>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-3.webp" class="img-fluid" alt="Book Editing and Proofreading - Bookora Publishing">
                    <h4>Book Editing and Proofreading</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Some drafts need a closer look at the chapter order or the way one passage leads to the next. Others need attention to grammar, wording or details that don't agree. We deal with those issues during editing, then proofread for errors still left on the page.</p>
                    <a href="/book-editing" class="service-explore">Explore Book Editing &rarr;</a>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-5.webp" class="img-fluid" alt="eBook Formatting - Bookora Publishing">
                    <h4>eBook Formatting</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Layout matters on a screen. Our ebook formatting services give your manuscript a clean, readable look on compatible digital devices and publishing platforms.</p>
                    <a href="/book-formatting" class="service-explore">Explore eBook Formatting &rarr;</a>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border2">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-2.webp" class="img-fluid" alt="eBook Publishing - Bookora Publishing">
                    <h4>eBook Publishing</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Preparing a digital book for release comes with its own files and requirements. We guide you through those and through the remaining steps that make the book available to readers.</p>
                    <a href="/book-publishing" class="service-explore">Explore eBook Publishing services &rarr;</a>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border2">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-4.webp" class="img-fluid" alt="Book Cover Design - Bookora Publishing">
                    <h4>Book Cover Design</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>A cover needs to look professional. It also has to communicate subject, genre, and tone. Our book cover design services aim for exactly that.</p>
                    <a href="/book-cover-design" class="service-explore">Explore Cover Design &rarr;</a>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border2">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-1.webp" class="img-fluid" alt="Book Marketing - Bookora Publishing">
                    <h4>Book Marketing</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Marketing support is built around your launch goals. Together we plan how to introduce the book to potential readers, using promotional content.</p>
                    <a href="/book-marketing" class="service-explore">Explore Book Marketing &rarr;</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-8.webp" class="img-fluid pt-2" alt="Author Website Design - Bookora Publishing">
                    <h4>Author Website Design</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Your author website is somewhere readers can find your books, get to know your work and contact you.</p>
                    <a href="/author-website-design" class="service-explore">Explore Author Websites &rarr;</a>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- Our Services End -->
<!-- Ultimate Start -->
<section class="ultimate-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="ultimate-content">
                    <h5 data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg"
                            class="img-fluid px-2" alt="Bookora Publishing"> We are your</h5>
                    <h2>Writers Who Follow Your Lead</h2>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>The writers matter as much as the process does. Our professional book writers handle
                        fiction, nonfiction, biographies and business books, along with other subjects. There's
                        research to do, a structure to work out and, of course, the actual writing. Your purpose
                        and the voice you want on the page guide that work.</p> <br>
                    <p>Some projects need imagination. Others need real events and ideas presented carefully.
                        That changes how we approach the writing, but not the need to get your meaning across.
                        You'll have drafts to comment on while the book is taking shape.</p>
                    <h3 class="writer-point">Genre and Reader Expectations</h3>
                    <p>Someone reading a business book expects something different from a novel reader. A
                        biography has its own demands, too. We take those differences into account when deciding
                        on the tone and approach.</p>
                    <h3 class="writer-point">Research and Outlining</h3>
                    <p>A question might come up halfway through a chapter, or an important detail might be
                        missing. Research helps us deal with that. The outline gives the material a place and
                        keeps the manuscript focused.</p>
                    <h3 class="writer-point">Author Collaboration</h3>
                    <p class="mb-4">Your feedback steers the content, the writing style and how the finished
                        manuscript develops.</p>
                    <div class="main-banner-btn col-md-9">
                        <div class="service-btn">
                            <a href="/#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
                            <!-- <a href="/" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a> -->
                        </div>
                        <div class="ultimate-btn">
                            <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                                onclick="setButtonURL();"> Live Chat</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <img src="/assets/images/ultimate.webp" class="img-fluid" alt="Bookora Publishing ">
            </div>
        </div>
    </div>
</section>
<!-- Ultimate End -->

 
<!-- CTA Start -->
<section class="cta1-bg">
    <div class="container">
        <div class="row">
            <div class="cta-text text-center" data-aos="zoom-in-down" data-aos-duration="3000">
                <h2>Have a Story That’s Worth Telling?</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>We write your story in a way that renders the readers utterly spellbound.</p>
                <div class=" cta-btn pt-3">
                    <div class="contact-btn">
                        <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                            onclick="setButtonURL();"> Live Chat</a>
                    </div>
                    <div class="contact-btn">
                        <a href="tel:+16266860175"> Call us: (626) 686-0175 </a>
                    </div>
                    <div class="service-btn">
                        <a href="/#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- CTA End -->
<!-- How Does It Work Start -->
<section class="howdoes-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto howdoes-header text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">From Your Brief to the Finished Book</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>We don't hand every author the same routine. Early on, we'll talk through what your book
                    needs and when we'd like you to send material. You'll get drafts to review and updates as
                    the work goes on. If you haven't approved the direction, we don't move ahead.</p>
            </div>
            <div class="col-md-6 pt-5">
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="1000">
                        <span>1</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3 data-aos="fade-right">Project Briefing</h3>
                        <p>Send us your idea and goals, along with the genre and audience. Any material you already have is welcome too.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="2000">
                        <span>2</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Research and Writer Selection</h3>
                        <p>We read through the requirements for your book before choosing a writer. Then we prepare an outline to discuss with you.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="3000">
                        <span>3</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>First Chapter Review</h3>
                        <p>The opening chapter is your first chance to see the writing on the page. Tell us what you would change. We develop the rest of the manuscript after that feedback.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="4000">
                        <span>4</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Writing and Editing</h3>
                        <p>Editorial reviews run while the manuscript takes shape. Editors check whether the ideas are easy to follow, whether one section leads into the next and whether the details remain consistent.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="5000">
                        <span>5</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Formatting and Design</h3>
                        <p>After you approve the manuscript, we prepare its layout and work on a cover that suits the book.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="6000">
                        <span>6</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Publishing and Marketing</h3>
                        <p>Then the publishing steps get completed, and we discuss how promotion can introduce the book to readers.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 my-auto">
                <div class="howdoes-contact text-center">
                    <div class="col-md-10 mx-auto py-3">
                        <h2>Tell Us What You Want to Create</h2>
                        <p>Idea only? Working outline? Finished manuscript? Get in touch at whichever stage you're
                            at. A short description of the book will give us somewhere to start.</p>
                        <p>For authors seeking book writing services in USA, Bookora Publishing provides writing
                            and publishing support from its California-registered business.</p>
                    </div>
                    <form action='/submitform' id="faram" method='POST' accept-charset='UTF-8'>
                       @csrf
                        <div class="form-floating mb-3">
                            <input type="text" name="firstName" class="form-control" id="contactFullName"
                                placeholder="Full Name" required>
                            <label for="contactFullName">Full Name</label>
                            <input type="hidden" class="form-control" name="Designation" placeholder="Title"
                                value="Contact Us Form">
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" name="emailAddress" class="form-control" ftype='email' id="contactEmail"
                                placeholder="Email Address" required>
                            <label for="contactEmail">Email Address</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" name="mobileNumber" class="form-control" id="contactPhone"
                                placeholder="Phone Number" required>
                            <label for="contactPhone">Phone Number</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="bookType" class="form-control" id="contactBookType"
                                placeholder="Type of Book" maxlength="155">
                            <label for="contactBookType">Type of Book</label>
                        </div>
                        <div class="form-floating">
                            <textarea class="form-control" name="description" placeholder="Project Details"
                                id="contactProjectDetails" style="height: 100px"></textarea>
                            <label for="contactProjectDetails">Project Details</label>
                        </div>
                        <div class="howdoes-contact-btn">
                            <button type="submit">SEND YOUR INQUIRY</button>
                        </div>

                    </form>
                    <!--</form>-->
                </div>
            </div>
        </div>
    </div>
</section><!-- How Does It Work End -->
<!-- Testimonial Start -->
<!-- <section class="testimonial-bg">
    <div class="container">
        <div class="row">
            <div class="testimonial-header col-md-9 mx-auto text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">What our clients say about us</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>The invaluable feedback from our clients fuels us with the passion to outperform and fulfill
                    our vision to reach perfection.</p>
            </div>
            <div class="">
                <div class="owl-carousel owl-testimonial owl-theme">
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>The team at bookorapubishing was…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“The team at bookorapubishing was helpful from start to finish. I had no idea where to begin with 
                                publishing my first book, but they walked me through every step patiently. 
                                I can't wait to see it live on Amazon!”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing "></a></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Sophie Devine </h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>It was a pleasure working with their…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“It was a pleasure working with their editors. They helped me fix some of the
                                structural errors that had been bugging me for a long time. Their account
                                manager also relayed the information effectively so overall, I’m completely
                                satisfied with their service.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Danny Diazion </h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>Thanks so much for translating my work</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“Thanks so much for translating my work. I’ve been getting positive reviews in my
                                Spanish upload of the book so I’m happy, and quite thankful to American writers
                                group.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Carol Anissa</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>I would like to thank Kevin for his…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“I would like to thank Kevin for his excellent work on my project, as well as the
                                writing team. Recommended 10/10!”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Sasha Grey</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>Better than I expected ...</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“I was looking to get my manuscript edited and came across American Writers
                                Group. The team here is very friendly and understands your requirements. The
                                price they charge is very competitive compared to the service they provide.
                                Highly recommended for their timely delivery.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Mike</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>Anton and his team is a Become an author has never been easy but ghostwriting
                                services made my dream come true.bunch of…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“Anton and his team is a bunch of absolute professionals. They really know how to
                                maintain the quality of work while working under a tight deadline. They made my
                                dream of becoming one of the top-rated published author come true. They are top
                                experts with a lot of creative ideas and took care of everything from finalizing
                                the plot to designing and publishing. They revised the draft a few times till I
                                was 100% satisfied.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Elvin Norbert</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>



                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>I hired them to publish my book on Amazon, and…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“I hired them to publish my book on Amazon, and I’m glad that I picked them
                                because of the results. My children’s book has been performing well and it is
                                all thanks to Bookora Publishing.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Chelsea Griffin</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>


                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>I found out about them through an acquaintance and gave…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“I found out about them through an acquaintance and gave them a shot after
                                reading his book. So far, I’m happy with their e-book writing services and I’d
                                like to continue working with them in the long term.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Adam McCain</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>Working with American writers was overall a pleasant …</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“Working with American writers was overall a pleasant experience. I had my papers
                                edited by someone who knew about the subject and that was a huge plus for me as
                                it allowed me to discuss and make necessary changes.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Merissa</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>They are a nice group of professionals …</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“They are a nice group of professionals who do not charge insane amounts of money
                                for editing. I’m glad I’ve found a go-to company for all my editing and
                                proofreading needs.”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Oliver Finn</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="testimonial-inner">
                            <img src="/assets/images/testimonial-arrow.webp" class="img-fluid"
                                alt="Bookora Publishing" style="width:	50px;">
                            <h4>These guys have done a great work …</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“These guys have done a great work for me. They have very professionally written
                                my book and published it on various platforms. I am too happy working with them
                                and will definitely recommend them to other. They have very cooperative and
                                skilled writers. Thanks for the work.!”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></div>
                                <div class="col testimonial-inner-content p-0">
                                    <h3>Jonathan Pope</h3>
                                </div>
                            </div>
                            <div class="text-center py-2 ">
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                                <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div>
                        </div>
                    </div>



                </div>
            </div>
        </div>
    </div>
</section> -->
<x-testimonials
    heading="What Our Clients Say"
    intro="Clients have shared their experiences with Bookora Publishing. Their comments cover the writing collaboration and editorial support. They also comprise communication and publishing assistance."></x-testimonials>
<!-- Need To Write Start -->
<section class="need-to-write-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto text-center">
                <div class="needto-inner">
                    <h2>Your Book Starts With an Idea</h2>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>Details can wait. Have a rough idea or a manuscript already in progress? Send it to us. We
                        can talk about what needs doing next. Explore <strong>professional book writing
                        services</strong> with Bookora Publishing.</p>
                    <div class="portfolio-btn-btm d-flex justify-content-center mx-auto pt-4">
                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#exampleModal"> START
                            YOUR BOOK PROJECT</a>
                        <a href="/testimonials" class="mx-3"> TESTIMONIALS</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Need To Write End -->

<!-- Modal  2 -->
<section class="pop-up-modal-bg ">
    <div class="modal fade" id="onpagemodal" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg mx-auto">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close cross-btn" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                    <div class="row mx-auto col-md-12 text-center popup-modal-content main-modal">
                        <h4>Ready To Become<br> A Bestselling Author?</h4>
                        <div class="">
                            <span id="countdown" style="font-weight: bold; color: #fff;"></span>
                        </div>
                        <h3>Start Your Journey Now With Up To <span>50%</span> <!--<strong> AWG50</strong> -->
                        </h3>
                    </div>
                    <div class="row col-md-10 mx-auto hamzaPHP">
                        <form action='/submitform' method='POST'>
                            @csrf

                            <div class="form-floating mb-3 col-md">
                                <!--<input type="text" name="cn" class="form-control" id="floatingInput" placeholder="Name" required="">-->
                                <input type="text" name='firstName' class="form-control" id="LastName"
                                    placeholder="Last Name" required="">
                                <label for="LastName">Name</label>
                                <input type="hidden" class="form-control" id="Designation" name="Designation"
                                    placeholder="Title" value="Timer Popup Form">

                            </div>
                            <div class="form-floating mb-3 col-md">
                                <input type="email" name="emailAddress" class="form-control" ftype='email' id="Email"
                                    placeholder="Email Address" required="">
                                <label for="Email">Email Address</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" name="mobileNumber" class="form-control" id="Mobile" placeholder="Number"
                                    maxlength="11" minlength="5"
                                    onkeypress="return event.charCode>=48 && event.charCode<=57" required="">
                                <label for="Mobile">Contact Number</label>
                            </div>
                            <!--<div class="form-floating mb-3 pop-up-coupon">-->
                            <!--  <input type="text" name="coupon" class="form-control" id="floatingInput" placeholder="Number" required="">-->
                            <!--  <label for="floatingInput">Coupon</label>-->
                            <!--</div>-->
                            <div class="form-floating">
                                <textarea class="form-control" name="description" placeholder="Project Details"
                                    id="Description" style="height: 100px"></textarea>
                                <label for="Description">Project Details </label>
                            </div>
                            <div class="main-modal-bg-btn mt-2 col-md-5 mx-auto">
                                <button type="submit" id='btnSubmitFaram'>SEND MESSAGE</button>
                            </div>
                            

                        </form>
                        <!--</form>-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Footer Start -->


@endsection