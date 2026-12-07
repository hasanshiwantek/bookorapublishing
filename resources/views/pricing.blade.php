@extends('components.layout')

@section('title') {{'Pricing'}} @endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/pricing" />
@endsection

@section('content')


<!-- Main Header Start -->
<section class="main-banner-bg" style="background-image: url(assets/images/banner/main-banner.webp);">
    <div class="container">
        <div class="row">
            <div class="col-md-6  my-auto">
                <div class="banner-content">
                    <h5 data-aos="fade-right"> <img src="/assets/images/line-2.svg" class="img-fluid px-2"
                            alt="Bookora Publishing">PRICING </h5>
                    <h1>Choose the Right Plan for Your Story</h1>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>Professional publishing support designed to take your manuscript from finished draft to a published book.</p>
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
<!-- Banner Logo Start -->
<section class="banner-logo-bg">
	<div class="container">
		<div class="row">
			<div class="owl-carousel owl-banner-logo owl-theme ">
                <div class="item"><img src="/assets/images/banner-logo/bl-1.webp" class="img-fluid " alt="Bookora Publishing"></div>
                <div class="item"><img src="/assets/images/banner-logo/bl-2.webp" class="img-fluid " alt="Bookora Publishing"></div>
                <div class="item"><img src="/assets/images/banner-logo/bl-3.webp" class="img-fluid " alt="Bookora Publishing"></div>
                <div class="item"><img src="/assets/images/banner-logo/bl-4.webp" class="img-fluid " alt="Bookora Publishing"></div>
                <div class="item"><img src="/assets/images/banner-logo/bl-5.webp" class="img-fluid " alt="Bookora Publishing"></div>
                <div class="item"><img src="/assets/images/banner-logo/bl-6.webp" class="img-fluid " alt="Bookora Publishing"></div>
            </div>		</div>
	</div>
</section>
<!-- Banner Logo End -->

<!-- <section class="howdoes-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto howdoes-header text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Publishing Made Simple </h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Choose a package that matches where you are in your publishing journey.</p>
            </div>
        </div>
    </div>
</section> -->

<section class="howdoes-bg">

    <!-- Existing heading -->
    <div class="container">

        <div class="row">
            <div class="col-md-8 mx-auto howdoes-header text-center">

                <h2 data-aos="zoom-in-up" data-aos-duration="1000">
                    Publishing Made Simple
                </h2>

                <img
                    src="/assets/images/line-3.svg"
                    class="img-fluid py-4"
                    alt="Bookora Publishing"
                >
                <p>
                    Choose a package that matches where you are in your publishing journey.
                </p>

            </div>
        </div>


        <!-- ==================================
             PRICING CARDS
        ================================== -->

        <div class="row g-4 bookora-pricing-cards">

        <!-- STARTER -->
        <div class="col-lg-4">
            <div class="bookora-package-card">

                <!-- <div class="package-card-top">
                    <span class="package-number">01</span>

                    <span class="package-tag">
                        STARTER PACKAGE
                    </span>
                </div> -->

                <h3>
                    Starter Author's<br>
                    Launchpad
                </h3>

                <p class="package-intro">
                    Everything you need to professionally prepare
                    and publish your book on Amazon.
                </p>

                <div class="package-price-area">

                    <div class="package-price">
                        <sup>$</sup>199
                    </div>

                    <div class="package-old-price">
                        Regular Price <del>$400</del>
                    </div>

                </div>

                <div class="package-saving">
                    SAVE $201
                </div>

                <a href="https://buy.stripe.com/eVqbJ0eLs63E6dd3Zk2ZO00" class="bookora-package-btn">
                    GET STARTED
                    <span>→</span>
                </a>

                <div class="package-divider"></div>

                <div class="package-includes">
                    <span>PACKAGE INCLUDES</span>
                </div>

                <ul class="package-features">

                    <li>
                        <i>✓</i>
                        Publishing on Amazon
                    </li>

                    <li>
                        <i>✓</i>
                        Editorial review with detailed feedback
                    </li>

                    <li>
                        <i>✓</i>
                        Proofreading, formatting, structuring &amp; typesetting
                    </li>

                    <li>
                        <i>✓</i>
                        Basic cover design
                    </li>

                    <li>
                        <i>✓</i>
                        Amazon account setup
                    </li>

                    <li>
                        <i>✓</i>
                        eBook publishing
                    </li>

                    <li>
                        <i>✓</i>
                        Author profile setup
                    </li>

                    <li>
                        <i>✓</i>
                        Optimized book description
                    </li>

                    <li>
                        <i>✓</i>
                        Keyword &amp; metadata optimization
                    </li>

                    <li>
                        <i>✓</i>
                        Competitor analysis
                    </li>

                    <li>
                        <i>✓</i>
                        Strategic pricing recommendations
                    </li>

                    <li>
                        <i>✓</i>
                        100% ownership rights
                    </li>

                </ul>

            </div>
        </div>


        <!-- PROFESSIONAL -->
        <div class="col-lg-4">

            <div class="bookora-package-card featured">

                <div class="popular-ribbon">
                    MOST POPULAR
                </div>

                <!-- <div class="package-card-top">
                    <span class="package-number">02</span>

                    <span class="package-tag">
                        PROFESSIONAL PACKAGE
                    </span>
                </div> -->

                <h3>
                    Professional Author's<br>
                    Launchpad
                </h3>

                <p class="package-intro">
                    Expand your reach with multi-platform publishing,
                    launch strategy and professional support.
                </p>

                <div class="package-price-area">

                    <div class="package-price">
                        <sup>$</sup>499
                    </div>

                    <div class="package-old-price">
                        Regular Price <del>$1,000</del>
                    </div>

                </div>

                <div class="package-saving">
                    SAVE $501
                </div>

                <a href="https://buy.stripe.com/9B6eVc46OeAaatt53o2ZO01" class="bookora-package-btn featured-btn">
                    GET STARTED
                    <span>→</span>
                </a>

                <div class="package-divider"></div>

                <div class="package-includes">
                    <span>EVERYTHING IN STARTER, PLUS</span>
                </div>

                <ul class="package-features">

                    <li>
                        <i>✓</i>
                        Everything included in Starter
                    </li>

                    <li>
                        <i>✓</i>
                        Publishing on Google Books &amp; Barnes &amp; Noble
                    </li>

                    <li>
                        <i>✓</i>
                        Pre-order setup &amp; launch strategy
                    </li>

                    <li>
                        <i>✓</i>
                        Book launch consultation
                    </li>

                    <li>
                        <i>✓</i>
                        Unlimited revisions
                    </li>

                    <li>
                        <i>✓</i>
                        eBook &amp; Paperback publishing
                    </li>

                </ul>

            </div>

        </div>


        <!-- PREMIUM -->
        <div class="col-lg-4">

            <div class="bookora-package-card">

                <!-- <div class="package-card-top">
                    <span class="package-number">03</span>

                    <span class="package-tag">
                        PREMIUM PACKAGE
                    </span>
                </div> -->

                <h3>
                    Premium Author's<br>
                    Launchpad
                </h3>

                <p class="package-intro">
                    Our complete publishing solution for authors
                    ready to build a global presence.
                </p>

                <div class="package-price-area">

                    <div class="package-price">
                        <sup>$</sup>1,299
                    </div>

                    <div class="package-old-price">
                        Regular Price <del>$2,600</del>
                    </div>

                </div>

                <div class="package-saving">
                    SAVE $1,301
                </div>

                <a href="https://buy.stripe.com/bJecN4cDk9fQ7hh3Zk2ZO02" class="bookora-package-btn">
                    GET STARTED
                    <span>→</span>
                </a>

                <div class="package-divider"></div>

                <div class="package-includes">
                    <span>EVERYTHING IN PROFESSIONAL, PLUS</span>
                </div>

                <ul class="package-features">

                    <li>
                        <i>✓</i>
                        Everything included in Professional
                    </li>

                    <li>
                        <i>✓</i>
                        Global publication
                    </li>

                    <li>
                        <i>✓</i>
                        Professionally designed six-page author website
                    </li>

                    <li>
                        <i>✓</i>
                        Unlimited revisions
                    </li>

                    <li>
                        <i>✓</i>
                        eBook, Paperback &amp; Hardcover publishing
                    </li>

                </ul>

            </div>

        </div>

    </div>


        <!-- ==================================
             BENEFITS
        ================================== -->

        <div class="row package-benefits align-items-center">

        <div class="col-6 col-md-3">
            <div class="package-benefit d-flex align-items-center justify-content-center gap-3 py-3 py-md-4">
                <strong>100%</strong>
                <span>OWNERSHIP RIGHTS</span>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="package-benefit d-flex align-items-center justify-content-center gap-3 py-3 py-md-4">
                <strong>PRO</strong>
                <span>PROFESSIONAL SUPPORT</span>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="package-benefit d-flex align-items-center justify-content-center gap-3 py-3 py-md-4">
                <strong>∞</strong>
                <span>UNLIMITED REVISIONS</span>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="package-benefit d-flex align-items-center justify-content-center gap-3 py-3 py-md-4">
                <strong>GLOBAL</strong>
                <span>GLOBAL PUBLICATION</span>
            </div>
        </div>

    </div>


        <!-- ==================================
             COMPARISON
        ================================== -->


        <div class="row mt-5">
            <div class="col-md-8 mx-auto howdoes-header text-center">

                <h2 data-aos="zoom-in-up" data-aos-duration="1000">
                    Everything Side by Side
                </h2>

                <img
                    src="/assets/images/line-3.svg"
                    class="img-fluid py-4"
                    alt="Bookora Publishing"
                >
                <p>
                    See exactly what is included at each level of support.
                </p>

            </div>
        </div>

        <div class="comparison-wrapper">

            <!-- <div class="comparison-heading text-center">

                <div class="comparison-eyebrow">
                    COMPARE PACKAGES
                </div>

                <h2>
                    Everything Side by Side
                </h2>

                <p>
                    See exactly what is included at each level of support.
                </p>

            </div> -->


            <div class="comparison-table-wrap">

                <table class="bookora-comparison-table">

                    <thead>
                    <tr>
                        <th>
                            INCLUDES
                        </th>

                        <th>
                            <span class="comparison-package-name">
                                STARTER
                            </span>
                            <span class="comparison-package-price">
                                $199
                            </span>
                        </th>

                        <th>
                            <span class="comparison-package-name">
                                PROFESSIONAL
                            </span>
                            <span class="comparison-package-price">
                                $499
                            </span>
                        </th>

                        <th>
                            <span class="comparison-package-name">
                                PREMIUM
                            </span>
                            <span class="comparison-package-price">
                                $1,299
                            </span>
                        </th>
                    </tr>
                </thead>

                    <tbody>

                        <tr>
                            <td>Publishing on Amazon</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Editorial review with detailed feedback</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Proofreading, formatting, structuring &amp; typesetting</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Basic cover design</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Amazon account setup</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>eBook publishing</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Author profile setup</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Optimized book description</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Keyword &amp; metadata optimization</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Competitor analysis</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Strategic pricing recommendations</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>100% ownership rights</td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Google Books &amp; Barnes &amp; Noble</td>
                            <td><span class="dash">—</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Pre-order setup &amp; launch strategy</td>
                            <td><span class="dash">—</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Book launch consultation</td>
                            <td><span class="dash">—</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Unlimited revisions</td>
                            <td><span class="dash">—</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>eBook &amp; Paperback publishing</td>
                            <td><span class="dash">—</span></td>
                            <td><span class="check">✓</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Global publication</td>
                            <td><span class="dash">—</span></td>
                            <td><span class="dash">—</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Six-page author website</td>
                            <td><span class="dash">—</span></td>
                            <td><span class="dash">—</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                        <tr>
                            <td>Hardcover publishing</td>
                            <td><span class="dash">—</span></td>
                            <td><span class="dash">—</span></td>
                            <td><span class="check">✓</span></td>
                        </tr>

                    </tbody>

                </table>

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