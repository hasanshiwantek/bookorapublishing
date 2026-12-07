@extends('components.layout')

@section('title') {{'Book Writing Services | Self Publishing Services | Bookora Publishing'}} @endsection
@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/" />
<meta name="title" content="Book Writing Services | Self Publishing Services | Bookora Publishing">
<meta name="description" content="Need help writing or publishing a book? Bookora Publishing offers book writing, ghostwriting, editing and self publishing services. Get started today!">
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
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function () {

        const mainVideo = document.querySelector('.testimonial-video');
        const backgroundVideo = document.querySelector('.video-bg');

        if (!mainVideo || !backgroundVideo) {
            console.error('Video elements not found');
            return;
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
                    <h1>The Best Ghostwriting, Editing, Publishing and Book Marketing services</h1>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>We provide specialized ghostwriting, publishing, editing and miscellaneous writing
                        services to our clients nationwide.</p>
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
                    <h3>Tell Your Story Brilliantly With Bookora Publishing</h3>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>Humans are prolific storytellers but do not share the same skill level when it comes to
                        writing. Bookora Publishing offers ghostwriting to serve those who possess
                        remarkable stories but lack the time, skill or both to write on their own. <br><br> We
                        offer a myriad a writing services, from ghostwriting, editing, formatting, and cover
                        design, to book marketing and publshing. Contact us now and begin your journey as a
                        writer.</p>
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
                            <h5>Our Books Written</h5>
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
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Why Our Ghostwriters Are Highly Rated</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Our work gets featured in prominent news sites, magazines, and blogs.</p>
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
                                    <h3 class="flip-box-header">Experience</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>Our ghostwriters hold immense experience in working with esteemed authors
                                        and aspiring writers alike.</p>
                                </div>
                            </div>
                            <div class="flip-box-back"
                                style="background-image: url('assets/images/book-cover/f-1b.webp');">
                                <div class="inner leader-inner-text color-white">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-4.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Experience</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>Our ghostwriters hold immense experience in working with esteemed authors
                                        and aspiring writers alike.</p>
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
                                    <h3 class="flip-box-header">Availability</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>We are always just a phone call away from you. Have any queries? Contact
                                        Now.</p>
                                </div>
                            </div>
                            <div class="flip-box-back"
                                style="background-image: url('assets/images/book-cover/f-2b.webp');">
                                <div class="inner leader-inner-text color-white">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-5.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Availability</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>We are always just a phone call away from you. Have any queries? Contact
                                        Now.</p>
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
                                    <h3 class="flip-box-header">Unlimited Revisions</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>You can ask us for revisions until you are completely satisfied. No
                                        questions asked.</p>
                                </div>
                            </div>
                            <div class="flip-box-back"
                                style="background-image: url('assets/images/book-cover/f-3b.webp');">
                                <div class="inner leader-inner-text color-white">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-6.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Unlimited Revisions</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>You can ask us for revisions until you are completely satisfied. No
                                        questions asked.</p>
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
                                    <h3 class="flip-box-header">Quality</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>We prioritize quality above everything else. That’s our secret to
                                        success.</p>
                                </div>
                            </div>
                            <div class="flip-box-back"
                                style="background-image: url('assets/images/book-cover/f-4b.webp');">
                                <div class="inner leader-inner-text color-white">
                                    <img class="flip-box-img img-fluid pb-2" src="/assets/images/icon/icon-7.webp"
                                        alt="Bookora Publishing">
                                    <h3 class="flip-box-header">Quality</h3>
                                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                                        alt="Bookora Publishing">
                                    <p>We prioritize quality above everything else. That’s our secret to
                                        success.</p>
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
                        <a href="/javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                            onclick="setButtonURL();"> Live Chat</a>
                    </div>
                    <div class="contact-btn">
                        <a href="/tel:+16266860175"> Call us: (626) 686-0175 </a>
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
                    <h2>Transform Your Ideas Into A Great Book With Bookora Publishing</h2>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>We write your story in a way that renders the readers utterly spellbound. Our wordsmiths
                        employ their invaluable experience and effective storytelling techniques to captivate
                        the readers until the last page. <br><br> We can transform your life experiences into a
                        spectacular tale full of joys and sorrows, struggles and achievements, and everything in
                        between. Contact us now to have your biography written by our expert writers.</p>
                    <ul class="ultimate-ul mt-2">
                        <div class="row ">
                            <div class="col-md-5 ">
                                <li>Proper planning & guidance</li>
                                <li>Inclusive research, editing and reviewing </li>
                                <li>Drafting of a detailed outline</li>
                            </div>
                            <div class="col-md-6 ">
                                <li>In-depth discussions throughout the process</li>
                                <li>Final product/service refined to perfection </li>
                            </div>
                        </div>
                    </ul>

                </div>
            </div>
            <div class="col-md-6 my-auto">
                <img src="/assets/images/story-1.webp" class="img-fluid " alt="Bookora Publishing ">
            </div>
        </div>
    </div>
</section>
<!-- Ultimate End -->
<section class="our-services-bg">
    <div class="container">
        <div class="row">
            <div class="services-header text-center">
                <h4>OUR SERVICE</h4>
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">CHECK OUT OUR WORK FROM THE VAULT</h2>
            </div>
            <div class="col-md-3 our-service-card-border">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-1.webp" class="img-fluid" alt="Bookora Publishing">
                    <h4>Book Marketing</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>We have mastered the <br> art of connecting your work <br> with readers throughout the
                        world. </p>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-2.webp" class="img-fluid" alt="Bookora Publishing">
                    <h4>Amazon Publishing</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Publish your book <br> like a seasoned <br> professional. </p>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-3.webp" class="img-fluid" alt="Bookora Publishing">
                    <h4>Book Editing</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Get your book <br> edited by experts.!</p>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-4.webp" class="img-fluid" alt="Bookora Publishing">
                    <h4>Book Cover <br> Design</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Adorn your book with <br> an aesthetic and relevant cover.</p>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border2">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-5.webp" class="img-fluid" alt="Bookora Publishing">
                    <h4>Fiction <br> Writing</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Transform your imagination <br> into a great read.</p>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border2">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-6.webp" class="img-fluid" alt="Bookora Publishing">
                    <h4>Biography <br> Writing</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Transform your life stories <br> into a remarkable biography. </p>
                </div>
            </div>
            <div class="col-md-3 our-service-card-border2">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-7.webp" class="img-fluid" alt="Bookora Publishing">
                    <h4>Author’s <br> Website</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Showcase your work on a <br> beautiful and responsive website.</p>
                </div>
            </div>
            <div class="col-md-3 ">
                <div class="our-service-card ">
                    <img src="/assets/images/book-cover/s-8.webp" class="img-fluid pt-2" alt="Bookora Publishing">
                    <h4>Article <br> Writing</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Publish professionally <br> written articles on your blog.</p>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- Our Services End -->
<!-- Portfolio Start -->
<section class="portfolio-bg">
    <div class="container">
        <div class="row">
            <div class="portfolio-header text-center">
                <h4>BOOK BEST SELLERS</h4>
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Our Books Portfolio</h2>
            </div>
            <div class="">
                <ul class="nav nav-pills mb-3 d-flex justify-content-center portfolio-btn" id="pills-tab"
                    role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-1-tab" data-bs-toggle="pill" data-bs-target="#pills-1"
                            type="button" role="tab" aria-controls="pills-1" aria-selected="true">FICTON</button>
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
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/2.webp"><img
                                        src="/assets/images/books/2.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/3.webp"><img
                                        src="/assets/images/books/3.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/4.webp"><img
                                        src="/assets/images/books/4.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/5.webp"><img
                                        src="/assets/images/books/5.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/6.webp"><img
                                        src="/assets/images/books/6.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/7.webp"><img
                                        src="/assets/images/books/7.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/8.webp"><img
                                        src="/assets/images/books/8.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/9.webp"><img
                                        src="/assets/images/books/9.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/10.webp"><img
                                        src="/assets/images/books/10.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/11.webp"><img
                                        src="/assets/images/books/11.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/12.webp"><img
                                        src="/assets/images/books/12.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-2" role="tabpanel" aria-labelledby="pills-2-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-1.webp"><img
                                        src="/assets/images/books/biography/b-1.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-2.webp"><img
                                        src="/assets/images/books/biography/b-2.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-3.webp"><img
                                        src="/assets/images/books/biography/b-3.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-4.webp"><img
                                        src="/assets/images/books/biography/b-4.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-5.webp"><img
                                        src="/assets/images/books/biography/b-5.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-6.webp"><img
                                        src="/assets/images/books/biography/b-6.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-7.webp"><img
                                        src="/assets/images/books/biography/b-7.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-8.webp"><img
                                        src="/assets/images/books/biography/b-8.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-9.webp"><img
                                        src="/assets/images/books/biography/b-9.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-10.webp"><img
                                        src="/assets/images/books/biography/b-10.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-11.webp"><img
                                        src="/assets/images/books/biography/b-11.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/biography/b-12.webp"><img
                                        src="/assets/images/books/biography/b-12.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-3" role="tabpanel" aria-labelledby="pills-3-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-1.webp"><img
                                        src="/assets/images/books/fiction/f-1.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-2.webp"><img
                                        src="/assets/images/books/fiction/f-2.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-3.webp"><img
                                        src="/assets/images/books/fiction/f-3.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-4.webp"><img
                                        src="/assets/images/books/fiction/f-4.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-5.webp"><img
                                        src="/assets/images/books/fiction/f-5.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-6.webp"><img
                                        src="/assets/images/books/fiction/f-6.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-7.webp"><img
                                        src="/assets/images/books/fiction/f-7.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-8.webp"><img
                                        src="/assets/images/books/fiction/f-8.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-9.webp"><img
                                        src="/assets/images/books/fiction/f-9.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-10.webp"><img
                                        src="/assets/images/books/fiction/f-10.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-11.webp"><img
                                        src="/assets/images/books/fiction/f-11.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/fiction/f-12.webp"><img
                                        src="/assets/images/books/fiction/f-12.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-4" role="tabpanel" aria-labelledby="pills-4-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-1.webp"><img
                                        src="/assets/images/books/romance/r-1.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-2.webp"><img
                                        src="/assets/images/books/romance/r-2.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-3.webp"><img
                                        src="/assets/images/books/romance/r-3.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-4.webp"><img
                                        src="/assets/images/books/romance/r-4.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-5.webp"><img
                                        src="/assets/images/books/romance/r-5.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-6.webp"><img
                                        src="/assets/images/books/romance/r-6.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-7.webp"><img
                                        src="/assets/images/books/romance/r-7.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-8.webp"><img
                                        src="/assets/images/books/romance/r-8.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-9.webp"><img
                                        src="/assets/images/books/romance/r-9.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-10.webp"><img
                                        src="/assets/images/books/romance/r-10.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-11.webp"><img
                                        src="/assets/images/books/romance/r-11.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/romance/r-14.webp"><img
                                        src="/assets/images/books/romance/r-14.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-5" role="tabpanel" aria-labelledby="pills-5-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-1.webp"><img
                                        src="/assets/images/books/thriller/t-1.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-2.webp"><img
                                        src="/assets/images/books/thriller/t-2.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-3.webp"><img
                                        src="/assets/images/books/thriller/t-3.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-4.webp"><img
                                        src="/assets/images/books/thriller/t-4.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-5.webp"><img
                                        src="/assets/images/books/thriller/t-5.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-6.webp"><img
                                        src="/assets/images/books/thriller/t-6.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-7.webp"><img
                                        src="/assets/images/books/thriller/t-7.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-8.webp"><img
                                        src="/assets/images/books/thriller/t-8.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-9.webp"><img
                                        src="/assets/images/books/thriller/t-9.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-10.webp"><img
                                        src="/assets/images/books/thriller/t-10.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-11.webp"><img
                                        src="/assets/images/books/thriller/t-11.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/thriller/t-12.webp"><img
                                        src="/assets/images/books/thriller/t-12.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-6" role="tabpanel" aria-labelledby="pills-6-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-1.webp"><img
                                        src="/assets/images/books/children/c-1.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-2.webp"><img
                                        src="/assets/images/books/children/c-2.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-3.webp"><img
                                        src="/assets/images/books/children/c-3.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-4.webp"><img
                                        src="/assets/images/books/children/c-4.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-5.webp"><img
                                        src="/assets/images/books/children/c-5.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-6.webp"><img
                                        src="/assets/images/books/children/c-6.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-7.webp"><img
                                        src="/assets/images/books/children/c-7.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-8.webp"><img
                                        src="/assets/images/books/children/c-8.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-9.webp"><img
                                        src="/assets/images/books/children/c-9.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-10.webp"><img
                                        src="/assets/images/books/children/c-10.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-11.webp"><img
                                        src="/assets/images/books/children/c-11.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="/assets/images/books/children/c-12.webp"><img
                                        src="/assets/images/books/children/c-12.webp" class="img-fluid"
                                        alt="Bookora Publishing"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="portfolio-btn-btm d-flex justify-content-center mx-auto py-4">
                <a href="/#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
            </div>
        </div>
    </div>
</section>
<!-- Portfolio End -->
<!-- Ultimate Start -->
<section class="ultimate-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="ultimate-content">
                    <h5 data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg"
                            class="img-fluid px-2" alt="Bookora Publishing"> We are your</h5>
                    <h2>What Makes Our Ghostwriters Different?</h2>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>Our expert team of ghostwriters sets itself apart from the endless competition with their
                        priceless experience, unwavering passion, and continued emphasis on client satisfaction.
                    </p> <br>
                    <p>We are a cut above the rest because our ghostwriters hold invaluable experience. They
                        have written the finest works of esteemed authors because they possess the skills and
                        expertise required to perform on the biggest stage. Our team has written all subgenres
                        in fiction, non-fiction and business. Moreover, their works have been featured in
                        various Newspapers, Magazines and Blogs. All these facts are testament to the level of
                        experience that makes our ghostwriters different from the rest.</p>
                    <div class="main-banner-btn col-md-9">
                        <div class="service-btn">
                            <a href="/#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
                            <!-- <a href="/" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a> -->
                        </div>
                        <div class="ultimate-btn">
                            <a href="/javascript:;" class="top-btn-1" title="Live Chat" target="_self"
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

<!-- How Does It Work Start -->
<section class="howdoes-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto howdoes-header text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Book Reviews </h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>We have been delivering top-notch services to our clients, which has established us as one of the most trusted book writing, publishing and marketing company in the eyes of every author out there!</p>
            </div>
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
        </div>
    </div>
</section>
<!-- How Does It Work End -->
 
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
                        <a href="/javascript:;" class="top-btn-1" title="Live Chat" target="_self"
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