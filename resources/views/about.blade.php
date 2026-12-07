@extends('components.layout')

@section('title') {{'About Us | Publishing Services & Expertise | Bookora Publishing'}} @endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/about" />
<meta name="title" content="About Us | Publishing Services & Expertise | Bookora Publishing">
<meta name="description" content="Learn about Bookora Publishing and our professional book publishing services. Discover how we help authors publish, refine, and share their books with readers.">
<meta name="keywords" content="About Us">
@endsection

@section('content')


<!-- Main Header Start -->
<section class="main-banner-bg" style="background-image: url(assets/images/banner/about.webp);">
    <div class="container">
        <div class="row">
            <div class="col-md-6 my-auto">
                <div class="banner-content">
                    <h5 data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg"
                            class="img-fluid px-2" alt="Bookora Publishing">The Leading Writing Services Agency
                    </h5>
                    <h1>A Team of Professional Ghostwriters, Editors, and Marketers. </h1>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>Bookora Publishing is a full-service writing services company that strives to deliver
                        premium ghostwriting, editing, and publishing to our clients.</p>

                    <div class="main-banner-btn ">
                        <div class="service-btn">
                            <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                                onclick="setButtonURL();"> CHAT NOW</a>
                        </div>
                        <div class="contact-btn">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET A QUOTE</a>
                        </div>
                        <div class="service-btn">
                            <a href="/contact"> CONTACT US </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="about-form">
                    <div class="about-form-head">
                        <div class="form-head-content">
                            <h4>ACTIVATE YOUR</h4>
                            <h3>50% OFF</h3>
                            <h4>COUPON NOW!</h4>
                        </div>
                        <div class="form-head-book">
                            <img src="/assets/images/form-book.webp" class="img-fluid" alt="Bookora Publishing">
                        </div>
                    </div>
                    <form action='/submitform' method='POST'>
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="text" name='firstName' class="form-control" id="floatingInput" placeholder="Name" required>
                            <label for="floatingInput">Name</label>
                            <input type="hidden" class="form-control" name="Designation" placeholder="Title"
                                value="About us banner header Form">
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" name="emailAddress" class="form-control" id="floatingInput" ftype='email'
                                placeholder="name@example.com" required>
                            <label for="floatingInput">Email Address</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="mobileNumber" class="form-control" id="floatingnumber"
                                placeholder="Number" maxlength="11" minlength="5"
                                onkeypress="return event.charCode>=48 && event.charCode<=57" required>
                            <label for="floatingnumber">Number</label>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control" name="description" placeholder="Project Details"
                                id="floatingTextarea2" style="height: 80px required"></textarea>
                            <label for="floatingTextarea2">Project Details</label>
                        </div>
                        <div class="form-head-btn ">
                            <button type="submit" id='formsubmit'>SEND MESSAGE</button>
                            
                        </div>
                    </form>
                    <!--</form>-->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Main Header End -->
<!-- Banner Logo Start -->
<section class="banner-logo-bg">
    <div class="container">
        <div class="row">
            <div class="owl-carousel owl-banner-logo owl-theme ">
                <div class="item"><img src="/assets/images/banner-logo/bl-1.webp" class="img-fluid "
                        alt="Bookora Publishing"></div>
                <div class="item"><img src="/assets/images/banner-logo/bl-2.webp" class="img-fluid "
                        alt="Bookora Publishing"></div>
                <div class="item"><img src="/assets/images/banner-logo/bl-3.webp" class="img-fluid "
                        alt="Bookora Publishing"></div>
                <div class="item"><img src="/assets/images/banner-logo/bl-4.webp" class="img-fluid "
                        alt="Bookora Publishing"></div>
                <div class="item"><img src="/assets/images/banner-logo/bl-5.webp" class="img-fluid "
                        alt="Bookora Publishing"></div>
                <div class="item"><img src="/assets/images/banner-logo/bl-6.webp" class="img-fluid "
                        alt="Bookora Publishing"></div>
            </div>
        </div>
    </div>
</section>
<!-- Banner Logo End -->
<!-- The Ultimate Start -->
<section class="the-ultimate-bg">
    <div class="container">
        <div class="row">
            <div class="text-center the-ultimate-content col-md-10 mx-auto">
                <h4>THE ULTIMATE</h4>
                <h2 data-aos="zoom-in-up" data-aos-duration="1000"> ONE-STOP WRITING RESOURCE</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>We provide you with services that accompany you at every stage of your journey, from writing,
                    formatting, and book cover design, to book publishing and marketing.</p>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="container">
        <div class="row">
            <div class="whoisghostwriting col-md-10 mx-auto text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Our Story</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p class="text-center">Bookora Publishing was formed to help people express their stories through
                    professionally written words. It began as a small freelancing provider that gradually grew to become
                    a full-stack firm that delivers a myriad of writing services including but not limited to
                    ghostwriting, content writing, article and book publishing, book marketing, cover designing, etc.
                    <br> <strong class="pt-2 d-block" data-aos="fade-zoom-in" data-aos-easing="ease-in-back"
                        data-aos-delay="300" data-aos-offset="0">“There is no greater agony than bearing an untold story
                        inside you.”</strong> ― Maya Angelou
                </p>
                <div class="row">
                    <div class="col-md-6 text-end my-5 whoisghostwriting-line">
                        <p>We are a passionate group of writers, marketers, and designers who adore books. We love to
                            read and write stories that inspire, enlighten, and motivate us to become better humans.
                            <br><br>
                            This profound affection for books is the primary reason why we have chosen writing as a
                            career. We love to transpire the stories that would otherwise lurk in the shadows and
                            eventually sink into oblivion. Our work also enables us to gain valuable insights and
                            knowledge from people from all walks of life, and that results in making our lives
                            intellectually wholesome. <br><br>As writers of varying disciplines, mindsets, and
                            attitudes,
                        </p>
                    </div>
                    <!-- <div class="col p-0 m-0"> 
                       <img src="/assets/images/line-5.webp" class="img-fluid p-0 m-0" alt="Bookora Publishing">            
                    </div> -->
                    <div class="col-md-6 text-start my-5">
                        <p> we are vastly different but one aspect is mutual, we have worked hard to acquire this craft.
                            It is a skill that we have developed through deliberate practice and study over a long
                            period.
                            <br> <br> When Bookora Publishing was established, there were only a handful of
                            writers. Today, it has grown to become one of the biggest names in ghostwriting, editing,
                            publishing, and cover designing. <br> <br> We take pride in the fact that our company houses
                            masterful writers who can turn any idea into well-written prose. Our company is also proud
                            to have associations with major literary companies, bestselling authors, renowned artists,
                            and esteemed journalists.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- THE Ultimate End -->
<!-- Our Perspective Start -->
<section class="perspective-bg">
    <div class="container">
        <div class="row">
            <div class="text-center perspective col-md-10 mx-auto">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Our Mission and Vision</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Our mission is to provide individuals and businesses with premium writing services. We desire to
                    bring remarkable thoughts, ideas, and opinions into the limelight that would otherwise remain
                    unheard and unread. <br> <br>Our vision is to become synonymous with perfect writing. We envision
                    ourselves as the go-to company for everyone who seeks to transform their ideas into great reads.</p>
            </div>
            <div class="col-md-4">
                <div class="perspective-card">
                    <img src="/assets/images/p2.webp" class="img-fluid" alt="Bookora Publishing">
                    <div class="perspective-inner">
                        <h4>Covering Every Genre</h4>
                        <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                            alt="Bookora Publishing">
                        <p>We encompass all genres of fiction, non-fiction, and business, with specialized ghostwriters
                            in virtually every domain. </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="perspective-card">
                    <img src="/assets/images/p3.webp" class="img-fluid" alt="Bookora Publishing">
                    <div class="perspective-inner">
                        <h4>Personalized Service</h4>
                        <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                            alt="Bookora Publishing">
                        <p>We provide custom-tailored services to every client. This client-centric approach enables us
                            to maximize your chances of success.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="perspective-card">
                    <img src="/assets/images/p1.webp" class="img-fluid" alt="Bookora Publishing">
                    <div class="perspective-inner">
                        <h4>Client Communication</h4>
                        <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                            alt="Bookora Publishing">
                        <p>We assign highly-competent account managers for your project that work with you, answer your
                            queries, and note down your invaluable feedback.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Our Perspective End -->
<!-- CTA Start -->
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
                        <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA End -->
<!-- With Every Book Start -->
<section class="every-book-bg">
    <div class="container">
        <div class="row">
            <div class="perspective-inner">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">WHAT YOU GET WITH OUR WRITING SERVICES</h2>
                <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-3.svg"
                    alt="Bookora Publishing">
                <p>Bookora Publishing is the unparalleled leader in writing services because we prioritize the
                    quality of work and client satisfaction.</p>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-12 mb-3">
                <div class="everybook-card">
                    <h5>Experience</h5>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Our ghostwriters hold immense experience in working with esteemed authors and aspiring writers
                        alike.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-12 mb-3">
                <div class="everybook-card">
                    <h5>Availability</h5>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>We are always just a phone call away from you. Have any queries? Contact Now.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-12 mb-3">
                <div class="everybook-card">
                    <h5>Unlimited Revisions</h5>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>You can ask us for revisions until you are completely satisfied. No questions asked.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-12 mb-3">
                <div class="everybook-card">
                    <h5>Quality</h5>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>We prioritize quality above everything else. That’s our secret to success.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-12 mb-3">
                <div class="everybook-card">
                    <h5>Timeliness</h5>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>We know how to meet <br> deadlines without compromising quality.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-12 mb-3">
                <div class="everybook-card">
                    <h5>Research</h5>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>We do not begin working on your project without undergoing thorough research.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-12 mb-3">
                <div class="everybook-card">
                    <h5>Ownership</h5>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>You always remain the rightful owner of the book and can use your own byline.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-12 mb-3">
                <div class="everybook-card">
                    <h5>Trust</h5>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>You can trust us with sensitive information as we are bound by a strict non-disclosure policy.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- With Every Book End -->
<!-- Testimonial Start -->
<x-testimonials></x-testimonials>
<!-- Testimonial End -->
<!-- How Does It Work Start -->
<section class="howdoes-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto howdoes-header text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">We Make Writing Simpler </h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Bookora Publishing offers writing services that accompany you at every stage of your journey,
                    from ghostwriting, formatting, and cover designs, to marketing and publishing. Give us a call now to
                    embark on your journey towards success.</p>
            </div>
            <div class="col-md-6 pt-5">
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="1000"><span>1</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3 data-aos="fade-right">Briefing</h3>
                        <p>Fill in a few important details about your book and let our project manager guide you from
                            that moment forward.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="2000"><span>2</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Selection and Research</h3>
                        <p>Our strategists select the perfect ghost-writer for your project. The selected writer then
                            delves into extensive research and crafts an outline for your work.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="3000"><span>3</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>First Chapter Approval</h3>
                        <p>The writer pens down the first chapter with the hope of captivating the readers to yearn for
                            more. </p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="4000"><span>4</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Editing and Proofreading</h3>
                        <p>As the writer is crafting your masterpiece, our editors are invested in scrutinizing your
                            book for a critical review.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="5000"><span>5</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Formatting</h3>
                        <p>Once the manuscript is completed and approved by you, it is formatted to publishing
                            standards. The book also gets a distinct look with an artistic cover, elegant font
                            selection, and miscellaneous fine touches.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="6000"><span>6</span>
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
                        <p>We are an internationally recognized ghostwriting, editing, and publishing agency.</p>
                    </div>
                    <form action='/submitform' method='POST'
                        accept-charset='UTF-8'>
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
<!-- Footer Start -->



@endsection