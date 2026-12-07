@extends('components.layout')

@section('title') {{ $book->title }} @endsection
@section('canonical')
<link rel="canonical" href="{{ route('book-store.show', $book->slug) }}" />

<style>
    /* =========================================
    BOOK DETAIL SECTION
    ========================================= */

    .book-detail-section {
        width: 100%;
        padding: 70px 0 90px;
        background: #ffffff;
    }

    .book-detail-row {
        max-width: 1250px;
        margin: 0 auto;
    }

    section.main-banner-bg{
        padding: 200px 0 100px 0!important;
    }
    
    .book-detail-row .col-md-4{
        position: sticky;
        top: 120px;
    }


    /* =========================================
    BOOK IMAGE
    ========================================= */

    .book-detail-image-wrapper {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .book-detail-image {
        display: block;
        width: 100%;
        max-width: 385px;
        height: 575px;
        object-fit: cover;
        border-radius: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    }

    .book-detail-no-image {
        width: 100%;
        max-width: 385px;
        height: 575px;
        border-radius: 25px;
        background: #f1f1f1;

        display: flex;
        align-items: center;
        justify-content: center;

        color: #777;
        font-size: 18px;
    }

    /* =========================================
    CONTENT
    ========================================= */

    .book-detail-content {
        padding-left: 45px;
    }

    .book-detail-content *{
        color: #333 !important;
    }

    .book-detail-title {
        margin: 0 0 12px;
        font-size: 36px ;
        text-transform: uppercase;
        line-height: 56px;
        color: #080808;
        font-weight: 700;
    }

    /* =========================================
    AUTHOR
    ========================================= */

    .book-detail-author {
        display: flex;
        align-items: baseline;
        gap: 7px;

        margin-bottom: 12px;

        font-size: 17px;
        line-height: 1.5;

        color: #1b1b1b;
    }

    .book-detail-author strong {
        font-weight: 700;
    }

    .book-detail-author span {
        font-weight: 400;
    }

    /* =========================================
    DESCRIPTION
    ========================================= */

    /* .book-detail-description {
        max-width: 850px;

        margin-bottom: 30px;

        font-size: 18px;
        line-height: 1.85;
        letter-spacing: 0.7px;

        color: #151515;
    } */

    /* Rich editor HTML styling */

    .book-detail-description p {
        margin: 0 0 15px;
        font-size: 15px;
    }

    .book-detail-description p:last-child {
        margin-bottom: 0;
    }

    .book-detail-description h2,
    .book-detail-description h3,
    .book-detail-description h4 {
        margin-top: 25px;
        margin-bottom: 12px;

        color: #111;
    }

    .book-detail-description ul,
    .book-detail-description ol {
        margin: 15px 0;
        padding-left: 20px;
    }

    .book-detail-description li {
        /* margin-bottom: 8px; */
        font-size: 15px;
    }

    .book-detail-description a {
        color: #111144;
        text-decoration: underline;
    }

    /* =========================================
    BOOK META
    ========================================= */

    .book-detail-meta {
        display: flex;
        align-items: baseline;
        gap: 7px;

        margin-bottom: 12px;

        font-size: 17px;
        line-height: 1.5;

        color: #1b1b1b;
    }

    .book-detail-meta strong {
        font-weight: 700;
    }

    .book-detail-meta span {
        font-weight: 400;
    }

    /* =========================================
    BUY AREA
    ========================================= */

    .book-detail-buy {
        display: flex;
        align-items: center;
        gap: 22px;

        margin-top: 35px;
    }

    /* Buy Now button */

    .book-buy-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        min-width: 230px;
        height: 60px;

        padding: 0 30px;

        border-radius: 4px;

        background: #f15b48;
        color: #ffffff;

        font-size: 20px;
        font-weight: 500;

        text-decoration: none;

        transition: all 0.25s ease;
    }

    .book-buy-button:hover {
        background: #df4937;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .book-detail-buy .view-book-btn {
        border: 2px solid transparent;
        border-radius: 5px;
        padding: 8px 24px;
        background: #17154c;
        color: #fff !important;
        font-size: 16px;
        font-weight: 500;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.25s ease;
        text-decoration: none;
    }

    .view-book-btn:hover {
        background: transparent;
        color: #17154c!important;
        border: 2px solid #17154c;
        transform: translateY(-2px);
    }

    /* =========================================
    AMAZON LOGO
    ========================================= */

    .amazon-link {
        position: relative;

        display: inline-flex;
        flex-direction: column;
        justify-content: center;

        /* width: 205px; */
        /* height: 65px; */

        text-decoration: none;

        color: #222;
    }

    .amazon-text {
        display: block;

        font-family: Arial, Helvetica, sans-serif;
        font-size: 45px;
        line-height: 40px;
        font-weight: 700;
        letter-spacing: -2px;
    }

    /* Amazon smile */

    .amazon-smile {
        position: absolute;

        left: 28px;
        bottom: 5px;

        width: 115px;
        height: 18px;

        border-bottom: 5px solid #f5a623;
        border-radius: 0 0 80% 80%;

        transform: rotate(-4deg);
    }

    .amazon-smile::after {
        content: "";

        position: absolute;

        right: -3px;
        bottom: -7px;

        width: 0;
        height: 0;

        border-top: 6px solid transparent;
        border-bottom: 6px solid transparent;
        border-left: 10px solid #f5a623;

        transform: rotate(15deg);
    }

    .book-description-wrapper {
        position: relative;
        margin-bottom: 30px;
    }

    .book-detail-description {
        max-width: 850px;

        font-family: "Trebuchet MS", Arial, sans-serif;
        font-size: 18px;
        line-height: 1.85;
        letter-spacing: 0.7px;
        color: #151515;

        overflow: hidden;

        /* Show approximately half / initial portion */
        max-height: 275px;

        transition: max-height 0.5s ease;
    }

    /* Expanded description */
    .book-detail-description.expanded {
        max-height: 5000px;
    }

    /* Read More button */

    .book-read-more {
        margin-top: 15px;

        border: 0;
        background: transparent;

        padding: 0;

        font-family: "Trebuchet MS", Arial, sans-serif;
        font-size: 17px;
        font-weight: 700;

        color: #111144;

        cursor: pointer;

        transition: color 0.2s ease;
    }

    .book-read-more:hover {
        color: #f15b48;
    }

    /* =========================================
    TABLET
    ========================================= */

    @media (max-width: 991.98px) {

        .book-detail-section {
            padding: 55px 0 70px;
        }

        .book-detail-content {
            padding-left: 25px;
        }

        .book-detail-title {
            font-size: 36px;
        }

        .book-detail-description {
            font-size: 17px;
            line-height: 1.75;
        }

        .book-detail-image {
            max-width: 320px;
            height: 480px;
        }

        .book-detail-no-image {
            max-width: 320px;
            height: 480px;
        }

        .book-detail-buy {
            gap: 15px;
        }

        .book-buy-button {
            min-width: 190px;
        }
        
        section.main-banner-bg {
        padding: 30px 0 30px 0 !important;
    }
    }

    /* =========================================
    MOBILE
    ========================================= */

    @media (max-width: 767.98px) {

        .book-detail-section {
            padding: 40px 20px 60px;
        }

        .book-detail-row {
            display: flex;
            flex-direction: column;
        }

        .book-detail-image-wrapper {
            margin-bottom: 35px;
        }

        .book-detail-image {
            width: 100%;
            max-width: 320px;
            height: auto;
            aspect-ratio: 2 / 3;
        }

        .book-detail-no-image {
            width: 100%;
            max-width: 320px;
            height: 480px;
        }

        .book-detail-content {
            padding-left: 0;
        }

        .book-detail-title {
            font-size: 32px;
            line-height: 1.2;
            margin-bottom: 18px;
        }

        .book-detail-author {
            font-size: 17px;
            margin-bottom: 20px;
        }

        .book-detail-description {
            font-size: 16px;
            line-height: 1.7;
            letter-spacing: 0.4px;
        }

        .book-detail-meta {
            font-size: 17px;
            margin-bottom: 18px;
        }

        .book-detail-buy {
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .book-buy-button {
            width: 100%;
            min-width: 0;
        }

        .amazon-link {
            margin: 5px auto 0;
        }
        
        .book-detail-row .col-md-4{
            position: static;
        }
    }

    /* =========================================
    SMALL MOBILE
    ========================================= */

    @media (max-width: 400px) {

        .book-detail-section {
            padding-left: 15px;
            padding-right: 15px;
        }

        .book-detail-title {
            font-size: 28px;
        }

        .book-detail-description {
            font-size: 15px;
        }

        .book-detail-meta {
            font-size: 16px;
            flex-wrap: wrap;
        }
        
        
    }
</style>
@endsection

@section('content')


<section class="main-banner-bg" style="background-image: url(/assets/images/banner/main-banner.webp);">
    <div class="container">
        <div class="row">
            <div class="col-md-12  my-auto">
                <div class="banner-content">
                    <h1>{{ $book -> title }}</h1>
                </div>
            </div>
           
        </div>
    </div>
</section>    
   
<!-- Main Header End -->

<section class="book-detail-section">
    <div class="container">
        <div class="row align-items-start book-detail-row">

            {{-- Book Cover --}}
            <div class="col-lg-4 col-md-4">
                <div class="book-detail-image-wrapper">
                    @if($book->cover_image)
                        <img
                            src="{{ asset($book->cover_image) }}"
                            alt="{{ $book->title }}"
                            class="book-detail-image"
                        >
                    @else
                        <div class="book-detail-no-image">
                            <span>No Cover Available</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Book Information --}}
            <div class="col-lg-8 col-md-8">
                <div class="book-detail-content">

                    {{-- Title --}}
                    <h2 class="book-detail-title">
                        {{ $book->title }}
                    </h2>

                    {{-- Author --}}
                    @if($book->author)
                        <div class="book-detail-author">
                            <strong>Author:</strong>
                            <span>{{ $book->author }}</span>
                        </div>
                    @endif

                    {{-- Description --}}
                    @if($book->description)
                        <div class="book-description-wrapper">

                            <div class="book-detail-description" id="bookDescription">
                                {!! $book->description !!}
                            </div>

                            <button
                                type="button"
                                class="book-read-more"
                                id="bookReadMore"
                            >
                                Read More
                            </button>

                        </div>
                    @endif

                    {{-- Published Date --}}
                    @if($book->published_date)
                        <div class="book-detail-meta">
                            <strong>Publishing Date:</strong>
                            <span>
                                {{ $book->published_date->format('F j, Y') }}
                            </span>
                        </div>
                    @endif

                    {{-- Publisher --}}
                    @if($book->publisher)
                        <div class="book-detail-meta">
                            <strong>Publisher:</strong>
                            <span>{{ $book->publisher }}</span>
                        </div>
                    @endif

                    {{-- Buy Button + Amazon --}}
                    @if($book->button_url)
                        <div class="book-detail-buy">

                            <a
                                href="{{ $book->button_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="view-book-btn"
                            >
                                Buy Now
                            </a>

                            <a
                                href="{{ $book->button_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="amazon-link"
                                aria-label="Buy {{ $book->title }} on Amazon"
                            >
                                <!-- <span class="amazon-text">amazon</span>
                                <span class="amazon-smile"></span> -->
                                <img src="/assets/images/amazon.png" alt="Amazon Icon" srcset="" width="80%">
                            </a>

                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</section>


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

<script>
document.addEventListener('DOMContentLoaded', function () {

    const description = document.getElementById('bookDescription');
    const readMoreButton = document.getElementById('bookReadMore');

    if (!description || !readMoreButton) {
        return;
    }

    // Check if the description is actually longer than the collapsed height
    if (description.scrollHeight <= description.clientHeight) {
        readMoreButton.style.display = 'none';
        return;
    }

    readMoreButton.addEventListener('click', function () {

        description.classList.toggle('expanded');

        if (description.classList.contains('expanded')) {
            readMoreButton.textContent = 'Read Less';
        } else {
            readMoreButton.textContent = 'Read More';

            // Scroll slightly back to the description when collapsing
            description.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }

    });

});
</script>
@endsection