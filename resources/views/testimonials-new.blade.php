@extends('components.layout')

@section('title') {{'Client Testimonials | Bookora Publishing'}} @endsection
@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/testimonials" />
<meta name="title" content="Client Testimonials | Bookora Publishing">
<meta name="description" content="Read client testimonials about Bookora Publishing’s book writing and publishing services. Discover how we deliver quality work and support authors.">
<meta name="keywords" content="Testimonials">
<style>
    :root {
      --navy: #011f52;
      --orange: #f89838;
      --light: #f4f4f4;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      background: #fff;
      color: var(--navy);
      font-family: Arial, Helvetica, sans-serif;
    }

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
    .testimonial-section.second{
        margin-bottom: 0;
    }
    .testimonial-section.second .content-column{
      background: #f4f4f4;
    min-height: 444px;
    /*background: var(--navy);*/
    color: #fff;
    padding: 68px 48px 68px 48px;
    display: flex;
    flex-direction: column;
    justify-content: center;
     
    }
    
    .testimonial-section.first .content-column{
    min-height: 444px;
    color: #fff;
    padding: 68px 48px 68px 48px;
    display: flex;
    flex-direction: column;
    justify-content: center;
     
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
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function () {

        const mainVideo = document.querySelector('.testimonial-video');
        const backgroundVideo = document.querySelector('.video-bg');

        if (!mainVideo || !backgroundVideo) {
            return; // old vertical layout not on the page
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
    
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const testimonialVideos = document.querySelectorAll('.testimonial-video');
    
        testimonialVideos.forEach(video => {
            video.addEventListener('play', function () {
    
                testimonialVideos.forEach(otherVideo => {
                    if (otherVideo !== video && !otherVideo.paused) {
                        otherVideo.pause();
                    }
                });
    
            });
        });
    });
    </script>

<!-- Styles + script for the NEW horizontal auto-scrolling video testimonials -->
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
@endsection

@section('content')


<section class="main-banner-bg" style="background-image: url(assets/images/banner/main-banner.webp);">
    <div class="container">
        <div class="row">
            <div class="col-md-6  my-auto">
                <div class="banner-content">
                    <h5 data-aos="fade-right"> <img src="/assets/images/line-2.svg" class="img-fluid px-2"
                            alt="Bookora Publishing">We Simplify Book Writing </h5>
                    <h1>99% Client Satisfaction Is Our Biggest Achievement</h1>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>Bookora Publishing continues to provide top-notch book writing, book marketing and publishing services to clients. We have turned authors into best-sellers with our strategic marketing and publishing strategies.</p>
                    <div class="main-banner-btn ">
                        <div class="service-btn">
                            <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                                onclick="setButtonURL();"> CHAT NOW</a>
                        </div>
                        <div class="contact-btn">
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET A
                                QUOTE</a>
                        </div>
                        <div class="service-btn">
                            <a href="/contact"> CONTACT US </a>
                        </div>
                    </div>
                    <div class="trust-pilots-link">
                        <ul>
                            <!--<li>-->
                            <!--    <a href="javascript:void(0);">-->
                            <!--        <img src="/assets/images/barkk.webp" class="img-fluid">-->
                            <!--    </a>-->
                            <!--</li>-->
                            <!-- <li>
                                <a href="javascript:void(0);">
                                    <img src="/assets/images/norton.webp" class="img-fluid">
                                </a>
                            </li>
                            <li>
                                <a href="https://www.trustpilot.com/review/bookorapublishing.com" target="blank">
                                    <img src="/assets/images/trstpilot.webp" class="img-fluid">
                                </a>
                            </li> -->
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 ">
                <img src="/assets/images/banner/author-success-stories.webp" class="img-fluid py-5"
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

<!-- How Does It Work Start -->
<section class="howdoes-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto howdoes-header text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Book Reviews </h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>We have been delivering top-notch services to our clients, which has established us as one of the most trusted book writing, publishing and marketing company in the eyes of every author out there!</p>
            </div>
            {{--
                ===== OLD LAYOUT: vertical video testimonials (one large row per video) =====
                To switch back to this layout:
                  1. Delete the Blade comment opener on the line just below this note,
                     and the matching comment closer on the line right after the closing main tag.
                  2. Comment out the NEW HORIZONTAL LAYOUT block that follows it
                     (wrap it in a Blade comment, or an HTML comment).
            --}}
            {{--
            <main class="testimonial-wrapper">

                <!-- First section: video + content -->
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

                        <h1 class="testimonial-title">
                        How Bookora Publishing Turned My Manuscript Into a Best-Seller
                        </h1>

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
                
                <section class="testimonial-section second">
                <div class="container px-2 px-md-3">
                    <div class="row g-0 testimonial-row">

                    <div class="col-lg-7">
                        <div class="content-column">
                        <div class="quote-mark"><img src="/assets/images/commas.png" alt=""></div>

                        <h1 class="testimonial-title">
                        A heartfelt thank you to Bookora Publishing 
                        </h1>

                        <div class="orange-rule"></div>

                        <p class="testimonial-copy">
                        for making my dream of becoming a published author a reality.
                        </p>
                        </div>
                    </div>
                    <div class="col-lg-5 media-column">
                        <div class="video-wrapper">

                            <video
                            class="video-bg"
                            muted
                            loop
                            playsinline
                            poster="/assets/images/thumbnails/testimonial-4.png">
                            <source src="/assets/testimonials/testimonial-4.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                            <video
                            class="testimonial-video"
                            controls
                            controlsList="nodownload"
                            preload="metadata"
                            poster="/assets/images/thumbnails/testimonial-4.png">
                            <source src="/assets/testimonials/testimonial-4.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                        </div>
                    </div>
                   
                </div>
            </div>
                </section>
                
                
                <section class="testimonial-section first mt-5">
                <div class="container px-2 px-md-3">
                    <div class="row g-0 testimonial-row">

                    <div class="col-lg-5 media-column">
                        <div class="video-wrapper">

                            <video
                            class="video-bg"
                            muted
                            loop
                            playsinline
                            poster="/assets/images/thumbnails/testimonial-2.png">
                            <source src="/assets/testimonials/testimonial-2.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                            <video
                            class="testimonial-video"
                            controls
                            controlsList="nodownload"
                            preload="metadata"
                            poster="/assets/images/thumbnails/testimonial-2.png">
                            <source src="/assets/testimonials/testimonial-2.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                        </div>
                    </div>
                    
                    <div class="col-lg-7">
                        <div class="content-column">
                        <div class="quote-mark"><img src="/assets/images/commas.png" alt=""></div>

                        <h1 class="testimonial-title">
                        I would like to thank bookora publishing
                        </h1>

                        <div class="orange-rule"></div>

                        <p class="testimonial-copy">
                        I would like to thank bookora publishing, especially Ronnie Adams. They have made it possible
                        </p>
                        </div>
                    </div>

                    </div>
                </div>
                </section>
                
                <section class="testimonial-section second">
                <div class="container px-2 px-md-3">
                    <div class="row g-0 testimonial-row">

                    <div class="col-lg-7">
                        <div class="content-column">
                        <div class="quote-mark"><img src="/assets/images/commas.png" alt=""></div>

                        <h1 class="testimonial-title">
                        How Bookora Publishing Turned My Manuscript Into a Best-Seller
                        </h1>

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
                    <div class="col-lg-5 media-column">
                        <div class="video-wrapper">

                            <video
                            class="video-bg"
                            muted
                            loop
                            playsinline
                            poster="/assets/images/thumbnails/testimonial-1-2.png">
                            <source src="/assets/testimonials/testimonial-1-2.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                            <video
                            class="testimonial-video"
                            controls
                            controlsList="nodownload"
                            preload="metadata"
                            poster="/assets/images/thumbnails/testimonial-1-2.png">
                            <source src="/assets/testimonials/testimonial-1-2.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                        </div>
                    </div>
                   
                </div>
            </div>
                </section>
                
                <section class="testimonial-section first mt-5">
                <div class="container px-2 px-md-3">
                    <div class="row g-0 testimonial-row">

                    <div class="col-lg-5 media-column">
                        <div class="video-wrapper">

                            <video
                            class="video-bg"
                            muted
                            loop
                            playsinline
                            poster="/assets/images/thumbnails/testimonial-5.png">
                            <source src="/assets/testimonials/testimonial-5.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                            <video
                            class="testimonial-video"
                            controls
                            controlsList="nodownload"
                            preload="metadata"
                            poster="/assets/images/thumbnails/testimonial-5.png">
                            <source src="/assets/testimonials/testimonial-5.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                        </div>
                    </div>
                    
                    <div class="col-lg-7">
                        <div class="content-column">
                        <div class="quote-mark"><img src="/assets/images/commas.png" alt=""></div>

                        <h1 class="testimonial-title">
                        I would like to thank bookora publishing
                        </h1>

                        <div class="orange-rule"></div>

                        <p class="testimonial-copy">
                        I would like to thank bookora publishing, especially Ronnie Adams. They have made it possible
                        </p>
                        </div>
                    </div>

                    </div>
                </div>
                </section>

                <section class="testimonial-section second">
                <div class="container px-2 px-md-3">
                    <div class="row g-0 testimonial-row">

                    <div class="col-lg-7">
                        <div class="content-column">
                        <div class="quote-mark"><img src="/assets/images/commas.png" alt=""></div>

                        <h1 class="testimonial-title">
                        Cómo Bookora Publishing convirtió mi manuscrito en un éxito de ventas
                        </h1>

                        <div class="orange-rule"></div>

                        <p class="testimonial-copy">
                        "Hola, soy Mariluz Orjuela y 
                        este es nuestro libro Luke the Keeshond On the
                         Farm. Quiero agradecer a Book Ora y especialmente a Ronnie 
                         Adams por su apoyo, consejos y paciencia durante todo el proceso.
                        </p>
                        </div>
                    </div>
                    <div class="col-lg-5 media-column">
                        <div class="video-wrapper">

                            <video
                            class="video-bg"
                            muted
                            loop
                            playsinline
                            poster="/assets/images/thumbnails/testimonial-6.png">
                            <source src="/assets/testimonials/spanish.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                            <video
                            class="testimonial-video"
                            controls
                            controlsList="nodownload"
                            preload="metadata"
                            poster="/assets/images/thumbnails/testimonial-6.png">
                            <source src="/assets/testimonials/spanish.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                        </div>
                    </div>
                   
                </div>
            </div>
                </section>


                 <section class="testimonial-section first mt-5">
                <div class="container px-2 px-md-3">
                    <div class="row g-0 testimonial-row">

                    <div class="col-lg-5 media-column">
                        <div class="video-wrapper">

                            <video
                            class="video-bg"
                            muted
                            loop
                            playsinline
                            poster="/assets/images/thumbnails/testimonial-6-1.png">
                            <source src="/assets/testimonials/englis.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                            <video
                            class="testimonial-video"
                            controls
                            controlsList="nodownload"
                            preload="metadata"
                            poster="/assets/images/thumbnails/testimonial-6-1.png">
                            <source src="/assets/testimonials/englis.mp4" type="video/mp4">
                            Your browser does not support HTML5 video.
                            </video>

                        </div>
                    </div>
                    
                    <div class="col-lg-7">
                        <div class="content-column">
                        <div class="quote-mark"><img src="/assets/images/commas.png" alt=""></div>

                        <h1 class="testimonial-title">
                        I would like to thank bookora publishing
                        </h1>

                        <div class="orange-rule"></div>

                        <p class="testimonial-copy">
                        I am Mary Luz Orjuela and this is my new book, Luke the Keeshond On the Farm. 
                        I want to thank Book Ora and especially Ronnie Adams for all their support, their
                         guidance and patience during the whole publishing process.
                        </p>
                        </div>
                    </div>

                    </div>
                </div>
                </section>

            </main>
            --}}

            <!-- ===== NEW LAYOUT: horizontal auto-scrolling video testimonials =====
                 To go back to the old vertical layout, comment out this whole block
                 (down to "END NEW LAYOUT") and uncomment the OLD LAYOUT block above. -->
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
        </div>
    </div>
</section>



            </main>
        </div>
    </div>
</section>

<!-- How Does It Work End -->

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
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">We Make Writing Simpler </h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Bookora Publishing offers writing services that accompany you at every stage of your
                    journey, from ghostwriting, formatting, and cover designs, to marketing and publishing. Give
                    us a call now to embark on your journey towards success.</p>
            </div>
            <div class="col-md-6 pt-5">
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="1000">
                        <span>1</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3 data-aos="fade-right">Briefing</h3>
                        <p>Fill in a few important details about your book and let our project manager guide you
                            from that moment forward.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="2000">
                        <span>2</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Selection and Research</h3>
                        <p>Our strategists select the perfect ghost-writer for your project. The selected writer
                            then delves into extensive research and crafts an outline for your work.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="3000">
                        <span>3</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>First Chapter Approval</h3>
                        <p>The writer pens down the first chapter with the hope of captivating the readers to
                            yearn for more. </p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="4000">
                        <span>4</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Editing and Proofreading</h3>
                        <p>As the writer is crafting your masterpiece, our editors are invested in scrutinizing
                            your book for a critical review.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="5000">
                        <span>5</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Formatting</h3>
                        <p>Once the manuscript is completed and approved by you, it is formatted to publishing
                            standards. The book also gets a distinct look with an artistic cover, elegant font
                            selection, and miscellaneous fine touches.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="6000">
                        <span>6</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Publishing and Marketing</h3>
                        <p>After a few finishing touches, your book becomes ready to be published. A customized
                            marketing plan is also developed.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 my-auto">
                <div class="howdoes-contact text-center">
                    <div class="col-md-9 mx-auto py-3">
                        <h3>CONTACT US</h3>
                        <p>We are an internationally recognized ghostwriting, editing, and publishing agency.
                        </p>
                    </div>
                    <form action='/submitform' id="faram" method='POST' accept-charset='UTF-8'>
                       @csrf
                        <div class="form-floating mb-3">
                            <input type="text" name="firstName" class="form-control" id="floatingInput"
                                placeholder="Name" required>
                            <label for="floatingInput">Name</label>
                            <input type="hidden" class="form-control" name="Designation" placeholder="Title"
                                value="Contact Us Form">
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" name="emailAddress" class="form-control" ftype='email' id="floatingPassword"
                                placeholder="email" required>
                            <label for="floatingPassword">Email</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="number" name="mobileNumber" class="form-control" id="floatingInput"
                                placeholder="Number" required>
                            <label for="floatingInput">Number</label>
                        </div>
                        <div class="form-floating">
                            <textarea class="form-control" name="description" placeholder="Leave a comment here"
                                id="floatingTextarea2" style="height: 100px"></textarea>
                            <label for="floatingTextarea2">Message </label>
                        </div>
                        <div class="howdoes-contact-btn">
                            <button type="submit">SEND MESSAGE</button>
                        </div>

                    </form>
                    <!--</form>-->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- How Does It Work End -->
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
<x-testimonials></x-testimonials>
<!-- Need To Write Start -->
<section class="need-to-write-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto text-center">
                <div class="needto-inner">
                    <h2>Get In Touch With Us</h2>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>Our customer representatives are always available, to answer your queries and provide you
                        with project updates.</p>
                    <div class="portfolio-btn-btm d-flex justify-content-center mx-auto pt-4">
                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#exampleModal"> SCHEDULE A
                            CONSULTATION</a>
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