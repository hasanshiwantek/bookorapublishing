@extends('components.layout')

@section('title') {{'Book Store'}} @endsection
@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/book-store" />
<style>
    /* .book-card img{
        max-width: 100%;
        border-radius: 10px;
    }

    .book-card a{
        color: #17154c;
        font-size: 22px;
        text-decoration: none;
        font-weight: 500;
        text-align: center;
        margin-top: 5px;
        display: block;
    }

    .book-card a:hover{
        color: #17154c;
    } */
     .book-card {
        width: 100%;
        max-width: 360px;
        margin: 0 auto;
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        transition: all 0.35s ease;
    }

    /* Prominent / Featured Card */
    .featured-book {
        position: relative;
        box-shadow:
            0 10px 30px rgba(0, 0, 0, 0.10),
            0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .featured-book:hover {
        transform: translateY(-8px);
        box-shadow:
            0 20px 45px rgba(0, 0, 0, 0.16),
            0 5px 15px rgba(0, 0, 0, 0.08);
    }

    /* Image */
    .book-image-wrapper {
        position: relative;
        width: 100%;
        aspect-ratio: 0.625;
        overflow: hidden;
        background: #f5f5f5;
    }

    .book-image {
        width: 100%;
        height: 100%;
        display: block;

        /* Important: don't crop your book cover */
        object-fit: cover;

        transition: transform 0.45s ease;
    }

    .featured-book:hover .book-image {
        transform: scale(1.025);
    }

    /* Featured Badge */
    .featured-badge {
        position: absolute;
        top: 16px;
        left: 16px;
        z-index: 2;

        padding: 7px 13px;

        background: rgba(255, 255, 255, 0.92);
        color: #17154c;

        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;

        border-radius: 30px;

        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    /* Content */
    .book-content {
        padding: 20px 18px 22px;
        text-align: center;
    }

    .book-title {
        margin: 0;

        color: #17154c;

        font-size: 19px;
        line-height: 1.35;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .book-author {
        margin: 7px 0 7px;
        /* margin: 7px 0 16px; */

        color: #777;
        font-size: 14px;
    }

    /* Button */
    .view-book-btn {
        border: 2px solid transparent;
        border-radius: 5px;

        padding: 8px 24px;

        background: #17154c;
        color: #fff;

        font-size: 16px;
        font-weight: 500;
        text-transform: uppercase;

        cursor: pointer;

        transition: all 0.25s ease;
        text-decoration: none;

    }

    .view-book-btn:hover {
        background: transparent;
        color: #17154c;
        border: 2px solid #17154c;
        transform: translateY(-2px);
    }

    .book-title a {
        color: #10245c;
        text-decoration: none;
        transition: color 0.25s ease;
        text-transform: uppercase;
        font-size: 17px;
    }

    .book-title a:hover {
        color: #10245c;
    }

    .book-image-wrapper > a {
        display: block;
        width: 100%;
        height: 100%;
    }

    .book-image {
        cursor: pointer;
    }

    .book-meta {
        margin: 0px 0 24px;
    }

    .published-date {
        display: inline-flex;
        align-items: center;

        padding: 6px 11px;

        background: #f5f7fb;
        border-radius: 20px;

        color: #6b7280;
        font-size: 12px;
        font-weight: 500;
    }

    /* Mobile */
    @media (max-width: 767px) {
        .book-card {
            max-width: 320px;
        }

        .book-content {
            padding: 17px 15px 20px;
        }

        .book-title {
            font-size: 17px;
        }
        
        section.main-banner-bg {
            padding: 30px 0!important;
        }
    }
</style>
@endsection

@section('content')


<section class="main-banner-bg" style="background-image: url(assets/images/banner/main-banner.webp);">
    <div class="container">
        <div class="row">
            <div class="col-md-6  my-auto">
                <div class="banner-content">
                    <h5 data-aos="fade-right"> <img src="/assets/images/line-2.svg" class="img-fluid px-2"
                            alt="Bookora Publishing">DISCOVER YOUR NEXT GREAT READ </h5>
                    <h1>STORIES THAT INSPIRE, INFORM & STAY WITH YOU</h1>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>Explore our collection of thoughtfully written books from emerging and established authors. Discover powerful stories, meaningful ideas, and books worth adding to your collection.</p>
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
                <img src="/assets/images/banner/testimonials.webp" class="img-fluid py-5"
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
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Book Store </h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>We have been delivering top-notch services to our clients, which has established us as one of the most trusted book writing, publishing and marketing company in the eyes of every author out there!</p>
            </div>
            
        </div>
        <div class="row mt-2">
            @foreach($books as $book)
            <div class="col-md-4">

                <div class="book-card featured-book mt-5">

                    <div class="book-image-wrapper">
                        <span class="featured-badge">Published: {{ $book->published_date->format('F j, Y') }}</span>

                        <a
                            href="/book-store/{{ $book -> slug }}"
                            rel="noopener noreferrer"
                            aria-label="Buy {{ $book -> short_title }} on Amazon"
                        >
                            <img
                                src="{{ asset($book->cover_image) }}"
                                alt="{{ $book->title }}"
                                class="book-image"
                            />
                        </a>
                    </div>

                    <div class="book-content">

                        <h3 class="book-title">
                            <a
                                href="/book-store/{{ $book -> slug }}"
                                rel="noopener noreferrer"
                            >
                                {{ $book->short_title }}
                            </a>
                        </h3>

                        <p class="book-author">{{ $book->author }}</p>

                        <!-- <div class="book-meta">
                            <span class="published-date">
                                Published: September 15, 2026
                            </span>
                        </div> -->

                        <!-- <a
                            href="{{ $book -> button_url }}"
                            class="view-book-btn"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="View Book on Amazon"
                        >
                            View Book
                        </a> -->

                    </div>
                </div>
            </div>
            @endforeach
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