<!doctype html>
<html lang="en">

<head>

    <!-- Required meta tags -->

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Book Publishing Service | Bookora Publishing</title>



    <!-- Favicon -->

    <link rel="shortcut icon" type="image/x-icon" href="/assets/images/favicon.png" />

    <!-- bootstrap.min css -->

    <!-- <link rel="stylesheet" href="plugins/bootstrap/css/bootstrap.min.css"> -->

    <link rel="stylesheet" href="/stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <!-- Animate Css -->

    <link rel="stylesheet" href="plugins/animate-css/animate.css">

    <!--  icon Css -->

    <link rel="stylesheet" href="plugins/fontawesome/css/all.css">

    <link rel="stylesheet" href="plugins/themify/css/themify-icons.css">

    <link rel="stylesheet" href="plugins/magnific-popup/magnific-popup.css">

    <link rel="stylesheet" href="plugins/slick-carousel/slick/slick.css">

    <!-- Owl Carousel CSS -->

    <link rel="stylesheet" href="plugins/owl-carousel/owl.carousel.min.css">

    <link rel="stylesheet" href="plugins/owl-carousel/owl.theme.default.min.css">

    <!-- Snap CSS -->

    <link rel="stylesheet" href="plugins/snap/style.css">

    <!-- intTel CSS -->

    <link rel="stylesheet" href="plugins/intl-tel-input/css/intlTelInput.min.css">

    <!-- Main Stylesheet -->

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="css/popup.css">

    <link rel="stylesheet" href="css/multistep.css">

    <link rel="stylesheet" href="css/custom9093.css?v=0.02">

    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="/css/boxicons.min.css">



    <!-- Main jQuery -->

    <script src="plugins/jquery/jquery.min.js"></script>

    <!-- Bootstrap 4.3.1 -->

    <script src="/cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
        crossorigin="anonymous"></script>

    <script src="/stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
        crossorigin="anonymous"></script>



</head>
<style>
    @keyframes blinking {
        from {
            background-color: #ee9235;
            color: #fff;
            transform: scale(1);
        }

        to {
            background-color: transparent;
            color: #ee9235;
            transform: scale(1.05);
        }
    }

    .free-consultation {
        position: relative;
        animation: blinking 1s alternate;
        animation-iteration-count: infinite;
    }

    @media(max-width:425px) {
        .free-consultation {
            display: none;
        }

        .navbar>.container,
        .navbar>.container-fluid {
            flex-wrap: nowrap;
        }

        a.navbar-brand {
            width: 100px;
        }
    }
</style>




<body id="top-header" class=" light-theme">


    <!-- NAVBAR
    ================================================= -->
    <div class="main-navigation fixed-top site-header border-bottom" id="mainmenu-area">
        <nav class="navbar navbar-expand-lg ">
            <div class="container-fluid align-items-center">
                <a class="navbar-brand" href="javascript:void(0);">
                    <h2 class="mb-0">
                        <img class="logo" src="/assets/images/logo.webp" height="72" width="100">
                    </h2>
                </a>
                <!-- Toggler -->
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarmain"
                    aria-controls="navbarmain" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="ti-menu-alt"></span>
                </button>
                <div class="navbar-btn">

                    <!-- <div class="btn-div btn-quote-div">
                        <a class="btn btn-arrow btn-main-2 mt-3" onclick="$zopim.livechat.window.show();"
                            href="javascript:;" target="">start
                            live chat </a>
                    </div> -->

                    <div class="btn-div btn-quote-div d-flex justify-content-center align-items-baseline">
                        <a style="margin-right: 20px;" class="btn btn-arrow btn-main-2 mt-3 free-consultation"
                            href="tel:+16266860175">Free Consultation (626) 686-0175 </a>
                        <a href="javascript:void(0);"
                            class="btn btn-arrow btn-main-2 mt-2 d-none d-md-block popup-form-btn">
                            Get a Quote </a>
                    </div>
                    <div class="btn-div btn-quote-div">
                        <a href="tel:+1 (626) 686-0175" class="btn btn-arrow btn-main-2 mt-2 d-md-none">
                            Call Now </a>
                    </div>
                </div>
            </div>
        </nav>
    </div>


    <div class="mystickyelements-fixed mystickyelements-position-right mystickyelements-position-mobile-right mystickyelements-on-hover mystickyelements-size-large mystickyelements-mobile-size-small mystickyelements-entry-effect-slide-in mystickyelements-templates-default entry-effect"
        data-custom-position="" style="transition: all 0s ease 0s; right:0;" aria-hidden="false">

        <div class="mystickyelement-lists-wrap">

            <ul class="mystickyelements-lists mystickyno-minimize">

                <li id="mystickyelements-contact-form"
                    class="mystickyelements-contact-form element-desktop-on element-mobile-on element-contact-active">

                    <span class="mystickyelements-social-icon sticky-bg-clr " id="ecf" style="color: #ffffff;"><i
                            class="far fa-envelope"></i>Contact Us</span>

                    <div class="element-contact-form">

                        <h3 class="sticky-txt-clr" style="">

                            Contact Us

                            <a href="javascript:void(0);" class="element-contact-close"><i class="fas fa-times"></i></a>

                        </h3>

                        <form class="sticky-form" method="post" action='/submitform' novalidate="novalidate">

                            @csrf


                            <input type="hidden" name="form-name" value="Sticky Form">



                            <input class="required" type="text" id="name" name="firstName" value="" placeholder="Name"
                                required="">

                            <input id="mar-top" class="required" type="tel" id="phone" name="mobileNumber" value=""
                                placeholder="Phone" required="">

                            <input class="email  required" type="email" id="email" name="emailAddress" value=""
                                placeholder="Email" required="">

                            <textarea class="" id="message" name="description" placeholder="Message"></textarea>

                            <input type="hidden" name="form-name" value="Sticky">

                            <input id="stickyelements-submit-form " class="sticky-bg-clr" type="submit"
                                name="contact-form-submit" value="Submit" style="color:#FFFFFF;">

                        </form>

                    </div>

                </li>

                <li id="mystickyelements-social-wechat"
                    class="mystickyelements-social-wechat element-desktop-on element-mobile-on">

                    <span class="mystickyelements-social-icon social-wechat sticky-bg-clr"
                        style=" border-bottom-left-radius: 10px;">

                        <i class="fab fa-weixin"></i>

                    </span>

                    <span class="mystickyelements-social-text mystickyelements-social-no-link sticky-bg-clr"
                        style=" top: 0; height: 60px; padding: 0px 26px;min-width: auto;">

                        <a class="chat" onclick="$zopim.livechat.window.show();" href="#">Chat Now</a>

                    </span>

                </li>



                <li id="mystickyelements-social-phone"
                    class="mystickyelements-social-wechat element-desktop-on element-mobile-on">

                    <span class="mystickyelements-social-icon social-wechat sticky-bg-clr"
                        style=" border-bottom-left-radius: 10px;">

                        <i class="fa fa-phone" style="color:#fff;"></i>

                    </span>

                    <span class="mystickyelements-social-text mystickyelements-social-no-link sticky-bg-clr"
                        style=" top: 0; height: 60px; padding: 0px 26px;min-width: auto;">

                        <a class="phone" href="tel:+1 (626) 686-0175">+1 (626) 686-0175 </a>

                    </span>

                </li>



            </ul>



        </div>

    </div>


    <!-- 
<div class="mystickyelements-fixed mystickyelements-position-right mystickyelements-position-mobile-right mystickyelements-on-hover mystickyelements-size-large mystickyelements-mobile-size-small mystickyelements-left-imp mystickyelements-entry-effect-slide-in mystickyelements-templates-default entry-effect" data-custom-position="" style="transition: all 0s ease 0s; right:0;" aria-hidden="false">

	<div class="mystickyelement-lists-wrap">

		<ul class="mystickyelements-lists mystickyno-minimize">

			<li id="mystickyelements-social-phone" class="mystickyelements-social-phone element-desktop-on element-mobile-on">

				<span class="mystickyelements-social-icon social-phone sticky-bg-clr" style="">

					<a href="#">

						<i class="fa fa-phone" style="color:#fff;"></i>

					</a>

				</span>

				<span class="mystickyelements-social-text sticky-bg-clr " style="color: #ffffff; height: auto; padding: 4px 27px 12px;">

					<a class="chat" href="tel:+1 (626) 686-0175 " >+1 (626) 686-0175 </a>

				</span>

			</li>

		</ul>

	</div>

</div> -->



    <!-- Banner -->

    <section class="banner-main bg-grey" id="banner">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-8 col-md-12">

                    <div class="main-banner no-padding">

                        <p class="font-weight-light font-family-poppins num-one-he">RANKED #1 PUBLISHING COMPANY</p>

                        <h1 class="mb-3	 font-family-poppins font-weight-900">

                            The Best<br>
                            Book Publishing,<br>
                            Book Editing &<br>
                            Marketing Solutions!

                        </h1>



                        <p class="font-weight-light font-family-poppins">

                            WE HAVE A TRACK RECORD OF DELIVERING THOUSANDS OF SUCCESSFUL PUBLICATIONS – METICULOUSLY
                            WRITTEN, EDITED, DESIGNED AND PUBLISHED. MANY OF THE PUBLISHED WORKS WE HAVE DONE FOR OUR
                            CLIENTS HAVE CREATED A BUZZ IN THE LITERARY SPHERE AND RANKED AMONG THE BEST SELLERS.




                        <div class="btn-div btn-quote-div">
                            <a href="javascript:void(0);" class="btn btn-arrow btn-main-2 mt-2 popup-form-btn">
                                Get A Quote </a>
                        </div>
                        <div class="btn-div btn-quote-div">
                            <a class="btn btn-arrow btn-main-2 mt-3" href="javascript:void(Tawk_API.toggle())"
                                target="">start live chat </a>
                        </div>

                        <div class="images-banner">
                            <ul>
                                <li><img src="images/best-content-marketing.png" alt=""></li>
                                <li><img src="images/clutch-badge.png" alt=""></li>
                                <li><img src="images/design-rush-badge.png" alt=""></li>
                                <li><img src="images/top-markeintg-agencies.png" alt=""></li>
                            </ul>
                        </div>

                        <div class="star-rating">
                            <p>Rated 9 out of 10 <i class="fa fa-star" aria-hidden="true"></i><i class="fa fa-star"
                                    aria-hidden="true"></i><i class="fa fa-star" aria-hidden="true"></i><i
                                    class="fa fa-star" aria-hidden="true"></i><i class="fa fa-star"
                                    aria-hidden="true"></i> based on 3,543 satisfied customers.</p>
                        </div>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="banner-from form-b-white">

                        <div class="row ">

                            <div class="col-12 ">
                                <h3 class="banner-form-h1 ani">July 2023 Only!</h3>
                                <h3 class="banner-form-h1 ani">50% OFF ON !!</h3>

                                <p style="color:black;" class="font-family-poppins banner-form-h2">GHOSTWRITING, EDITING
                                    AND<br> PUBLICATION PACKAGES</p>

                            </div>

                            <div class=" col-12">

                                <!-- Include Bannfer Form Here -->

                                <form class="contact__form  contact-form " method="post" action='/submitform'>
                                    @csrf

                                    <div class="row">





                                        <div class="col-lg-12">

                                            <div class="form-group">

                                                <input type="hidden" name="form-name"
                                                    value="Bookora Publishing - Banner Form">

                                                <input type="hidden" name="recaptcha_response"
                                                    class="recaptchaResponse">

                                                <input type="text" name="firstName" class="form-control required"
                                                    placeholder="Enter your name *" required="required">

                                            </div>

                                        </div>

                                        <div class="col-lg-12">

                                            <div class="form-group">

                                                <input type="tel" id="phone" name="mobileNumber"
                                                    class="form-control required" placeholder="Phone Number *"
                                                    required="required">

                                            </div>

                                        </div>

                                        <div class="col-lg-12">

                                            <div class="form-group">

                                                <input type="text" name="emailAddress" class="form-control required"
                                                    placeholder="Enter email here *" required="required">

                                            </div>

                                        </div>

                                        <div class="col-lg-12">

                                            <div class="form-group">

                                                <textarea name="description" cols="30" rows="4"
                                                    class="form-control txt-area"
                                                    placeholder="Enter a brief description about your book"></textarea>

                                            </div>

                                        </div>

                                    </div>



                                    <div class="col-lg-12">

                                        <div class="d-flex justify-content-center mt-2">

                                            <span class="btn-arr">

                                                <input id="submit" name="submit" type="submit"
                                                    class="btn btn-main-2 btn-arrow btn-rounded" value="Claim Discount">

                                            </span>

                                        </div>

                                    </div>
                                    <div class="loc important_fields" style="display: none;"><input type="hidden"
                                            name="u_ip" value="103.159.74.153"><input type="hidden" name="u_city"
                                            value="Karachi"><input type="hidden" name="u_region" value="Sindh"><input
                                            type="hidden" name="u_country" value="PK"><input type="hidden"
                                            name="from-website" value="../" /><input type="hidden" name="from-page"
                                            value="" /></div>
                                </form>


                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- Featured CLients -->

    <section class="featured-client border section-bottom ">

        <div class="container">

            <div class="row">

                <div class="col-lg-12">

                    <div class="text-center  p-4">

                        <div class="row align-items-center">

                            <div class="owl-logo owl-carousel owl-theme" style="opacity: 1; display: block;">





                                <div class="col-12">

                                    <img src="images/client-logo3.png" alt="" class="img-fluid">

                                </div>

                                <div class="col-12">

                                    <img src="images/client-logo4.png" alt="" class="img-fluid">

                                </div>





                                <div class="col-12">

                                    <img src="images/client-logo6.png" alt="" class="img-fluid">

                                </div>

                                <div class="col-12">

                                    <img src="images/client-logo7.png" alt="" class="img-fluid">

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!--  -->

    <section class="featured-client section-bottom bg-grey">

        <div class="container">

            <div class="row">

                <div class="col-lg-12">

                    <div class="text-center  p-4">

                        <h2 class="mb-3 font-family-poppins font-weight-900 font-h2-size">Publishing A Book Is No Longer
                            A Hassle</h2>

                        <div class="row align-items-center">

                            <div class="col-12 ">

                                <p class="mb-5 font-weight-light font-family-poppins">

                                    Traditional book publishing seems like a lot of hard work with no guarantee of a
                                    massive fanbase. At Bookora Publishing, we make publishing a book easy, and
                                    that too on multiple platforms such as Amazon Kindle, Barnes & Noble, & Ingram
                                    Spark. This gives our clients a massive opportunity to create a name for themselves
                                    as published authors and let millions of people learn about their books!

                                </p>

                            </div>

                            <div class="col-12 ">

                                <div class="chapter-inner">

                                    <ul class="custom-li li-col-1">

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Fiction</h4>

                                                </div>

                                            </div>

                                        </li>

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Informative</h4>

                                                </div>

                                            </div>

                                        </li>

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Action & Adventure</h4>

                                                </div>

                                            </div>

                                        </li>

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Romance</h4>

                                                </div>

                                            </div>

                                        </li>

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Non-fiction</h4>

                                                </div>

                                            </div>

                                        </li>

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Autobiography</h4>

                                                </div>

                                            </div>

                                        </li>

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Western</h4>

                                                </div>

                                            </div>

                                        </li>

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Thrilling</h4>

                                                </div>

                                            </div>

                                        </li>

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Biography</h4>

                                                </div>

                                            </div>

                                        </li>

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Memoirs</h4>

                                                </div>

                                            </div>

                                        </li>

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Anthology</h4>

                                                </div>

                                            </div>

                                        </li>

                                        <li>

                                            <div class="chapter-item align-center d-flex justify-content-left">

                                                <i class="ti-check"></i>

                                                <div class="content pl-4">

                                                    <h4>Mysterious</h4>

                                                </div>

                                            </div>

                                        </li>

                                    </ul>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>







    <!-- Book preview -->

    <section class="">

        <div class="container">

            <h2 class="mb-3 font-family-poppins font-weight-900 font-h2-size text-center">Quality Publishing Solutions
            </h2>

            <div class="row">



                <div class="col-lg-5 col-md-6 eq-col">

                    <div class="book-preview">

                        <img src="images/about/kindle.png" class="background-device img-fluid" alt="">

                        <div class="owl-book owl-carousel owl-theme" style="opacity: 1; display: block;">

                            <div class="book-item">

                                <img src="images/aa.jpg" alt="" class="img-fluid">

                                <div class="overlay">

                                    <a href="images/b1.jpg" class="popup-gallery img-fluid"
                                        data-title="Image Caption"><i class="ti-fullscreen"></i></a>

                                </div>

                            </div>



                            <div class="book-item">

                                <img src="images/bb.jpg" alt="" class="img-fluid">

                                <div class="overlay">

                                    <a href="images/b1.jpg" class="popup-gallery img-fluid"
                                        data-title="Image Caption"><i class="ti-fullscreen"></i></a>

                                </div>

                            </div>



                            <div class="book-item">

                                <img src="images/cc.jpg" alt="" class="img-fluid">

                                <div class="overlay">

                                    <a href="images/b1.jpg" class="popup-gallery img-fluid"
                                        data-title="Image Caption"><i class="ti-fullscreen"></i></a>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                <div class="col-lg-6 col-md-6">

                    <div class="book-info mt-5 mt-lg-0 pl-4">

                        <div class="about-features mt-5">

                            <div class="about-item mb-40">

                                <h5>Looking to Improve Manuscript Before Publishing?</h5>

                                <p class="font-weight-light font-family-poppins">If you are looking to further refine
                                    your content before it gets published, we at Bookora Publishing are here to
                                    help. Our expert book editors and proofreaders will eliminate any and every possible
                                    error or language issue and make your writing flawless. </p>

                            </div>

                            <div class="about-item mb-40">

                                <h5>Looking for an Affordable Publisher But without Compromising on Quality?</h5>

                                <p>We not only go above and beyond when it comes to a project’s success, but we also
                                    offer among the most affordable rates of any reputable publisher! Try us, and we
                                    will guarantee exceptional value for money. </p>

                            </div>

                            <div class="about-item">

                                <h5>Ownership Rights</h5>

                                <p class="font-weight-light font-family-poppins">One of the top perks of being a part of
                                    Bookora Publishing is 100% Ownership of all the services rendered. Unlike
                                    others, we do not account for any royalties or fees after all the committed services
                                    have been rendered.</p>

                            </div>

                            <div class="about-item">

                                <h5>Publishing Across Various Platforms</h5>

                                <p class="font-weight-light font-family-poppins">

                                    Bookora Publishing offer book publishing services on multiple platforms such
                                    as Amazon Kindle, Barnes & Noble, & Ingram Spark.

                                </p>

                                <p>

                                    More Formats, More Recognition<br>

                                    As a cherry on top, what else we offer our clients is their manuscripts in numerous
                                    formats to be published in. The most popular ones include eBook, Softcopy, &
                                    Hardcover. Be a part of Bookora Publishing, and let’s get your project
                                    started!



                                </p>

                            </div>



                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- banner small -->

    <section class="small-banner bg-grey">

        <div class="container">

            <div class="row">

                <div class="col-lg-12">

                    <h2 class="mb-3 font-family-poppins font-weight-900 font-h2-size text-center">OFFERING 50% DISCOUNT
                        ON ALL SERVICES FOR OUR VALUABLE CUSTOMERS</h2>

                    <p class="text-center">Bookora Publishing offers an exclusive discount of 50% on all of its
                        services. This is a limited-time offer. The opportunity is yours to avail the offer before it’s
                        too late.</p>

                    <div class="btn-con ">


                        <div class="btn-div btn-quote-div">
                            <a href="javascript:void(0);" class="btn btn-arrow btn-main-2 mt-2 popup-form-btn">
                                Get A Quote </a>
                        </div>
                        <div class="btn-div btn-call-div">
                            <a href="tel:+1 (626) 686-0175" class="btn btn-main-1 mt-2 ">
                                Call Us </a>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </section>







    <!-- Order Process -->

    <section class="text-center pos-r ">

        <div class="container">

            <div class="row">

                <div class="col-lg-6 col-md-10 ml-auto mr-auto">

                    <div class="section-title">

                        <div class="title-effect">

                            <div class="bar bar-top"></div>

                            <div class="bar bar-right"></div>

                            <div class="bar bar-bottom"></div>

                            <div class="bar bar-left"></div>

                        </div>



                        <h2 class="mb-3 font-family-poppins font-weight-900 font-h2-size title">Our Process</h2>

                    </div>

                </div>

            </div>



            <div class="row">

                <div class="col-lg-4 col-md-12">

                    <div class="work-process">

                        <div class="box-loader"> <span></span>

                            <span></span>

                            <span></span>

                        </div>

                        <div class="step-num-box">

                            <div class="step-icon"><span><i class="st-ic st-ic-1"></i></span>

                            </div>

                            <div class="step-num">01</div>

                        </div>

                        <div class="step-desc">

                            <h4>DRAFT SUBMISSION</h4>

                            <p class="mb-0 font-weight-light font-family-poppins">Once your order has been placed at
                                Bookora Publishing, you are assigned a dedicated Account Manager that helps you
                                through every single phase of the project. They will further discuss the details with
                                you and coordinate with professional editors to ensure your editing goals are met with
                                your expectations. </p>

                        </div>

                    </div>

                </div>

                <div class="col-lg-4 col-md-12 md-mt-5">

                    <div class="work-process">

                        <div class="box-loader"> <span></span>

                            <span></span>

                            <span></span>

                        </div>

                        <div class="step-num-box">

                            <div class="step-icon"><span><i class="st-ic st-ic-2"></i></span>

                            </div>

                            <div class="step-num">02</div>

                        </div>

                        <div class="step-desc">

                            <h4>PROOFREADING AND EDITING </h4>

                            <p class="mb-0 font-weight-light font-family-poppins">Our editors and proofreaders scan
                                through your content twice before making possible changes. Every edited draft, be it the
                                outline, a chapter, or an edited copy of a manuscript, is submitted to you for review
                                and feedback. If there are any revisions required, we cater to them on short notice.
                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-lg-4 col-md-12 md-mt-5">

                    <div class="work-process">

                        <div class="step-num-box">

                            <div class="step-icon"><span><i class="st-ic st-ic-3"></i></span>

                            </div>

                            <div class="step-num">03</div>

                        </div>

                        <div class="step-desc">

                            <h4>TYPESETTING, ILLUSTRATIONS & IMAGES </h4>

                            <p class="mb-0 font-weight-light font-family-poppins">

                                Following the editing and proofreading of the manuscript, we proceed to the formatting
                                phase of the book. We correct the fonts, alignments, layouts, and more, resulting in a
                                highly polished, professional presentation.

                            </p>

                        </div>

                    </div>

                </div>



                <div class="offset-lg-2 col-lg-4 col-md-12 md-mt-5">

                    <div class="work-process">

                        <div class="box-loader"> <span></span>

                            <span></span>

                            <span></span>

                        </div>

                        <div class="step-num-box">

                            <div class="step-icon"><span><i class="st-ic st-ic-4"></i></span>

                            </div>

                            <div class="step-num">04</div>

                        </div>

                        <div class="step-desc">

                            <h4>DESIGNING THE BOOK</h4>

                            <p class="mb-0 font-weight-light font-family-poppins">We design books that leave an
                                impression. From the cover to the author’s bio, we ensure every element of the book is
                                up to the highest standard. </p>

                        </div>

                    </div>

                </div>



                <div class=" col-lg-4 col-md-12 md-mt-5">

                    <div class="work-process">

                        <div class="step-num-box">

                            <div class="step-icon"><span><i class="st-ic st-ic-5"></i></span>

                            </div>

                            <div class="step-num">05</div>

                        </div>

                        <div class="step-desc">

                            <h4>PUBLISHING AND DISTRIBUTION</h4>

                            <p class="mb-0 font-weight-light font-family-poppins">Following approval, we proceed to
                                publish your book on major platforms and promote it across various channels. </p>

                        </div>

                    </div>

                </div>

            </div>



        </div>

    </section>

    <!-- Book preview -->

    <section class="bg-grey">

        <div class="container">



            <h2 class="mb-3 font-family-poppins font-weight-900 font-h2-size text-center">What We Do For You?</h2>

            <div class="main-boxess">

                <div class="row lan-ser-ic ">



                    <div class="vc_column_container col-md-1-5">

                        <div class="wpb_wrapper vc_column-inner">



                            <div class="porto-sicon-box" style="cursor: pointer;">

                                <div class="porto-sicon-top">

                                    <div class="porto-just-icon-wrapper" style="text-align:center;">

                                        <div class="porto-icon none"></div>

                                    </div>

                                </div>

                                <div class="porto-sicon-header">

                                    <h3 class="porto-sicon-title" style="">BookPublishing</h3>

                                </div>

                            </div>



                        </div>

                    </div>

                    <div class="vc_column_container col-md-1-5">

                        <div class="wpb_wrapper vc_column-inner">



                            <div class="porto-sicon-box" style="cursor: pointer;">

                                <div class="porto-sicon-top">

                                    <div class="porto-just-icon-wrapper" style="text-align:center;">

                                        <div class="porto-icon none"></div>

                                    </div>

                                </div>

                                <div class="porto-sicon-header">

                                    <h3 class="porto-sicon-title" style="">GhostWriting</h3>

                                </div>

                            </div>



                        </div>

                    </div>

                    <div class="vc_column_container col-md-1-5">

                        <div class="wpb_wrapper vc_column-inner">



                            <div class="porto-sicon-box" style="cursor: pointer;">

                                <div class="porto-sicon-top">

                                    <div class="porto-just-icon-wrapper" style="text-align:center;">

                                        <div class="porto-icon none"></div>

                                    </div>

                                </div>

                                <div class="porto-sicon-header">

                                    <h3 class="porto-sicon-title" style="">Proofreading</h3>

                                </div>

                            </div>



                        </div>

                    </div>

                    <div class="vc_column_container col-md-1-5">

                        <div class="wpb_wrapper vc_column-inner">



                            <div class="porto-sicon-box" style="cursor: pointer;">

                                <div class="porto-sicon-top">

                                    <div class="porto-just-icon-wrapper" style="text-align:center;">

                                        <div class="porto-icon none"></div>

                                    </div>

                                </div>

                                <div class="porto-sicon-header">

                                    <h3 class="porto-sicon-title" style="">Publication</h3>

                                </div>

                            </div>



                        </div>

                    </div>

                    <div class="vc_column_container col-md-1-5">

                        <div class="wpb_wrapper vc_column-inner">



                            <div class="porto-sicon-box" style="cursor: pointer;">

                                <div class="porto-sicon-top">

                                    <div class="porto-just-icon-wrapper" style="text-align:center;">

                                        <div class="porto-icon none"></div>

                                    </div>

                                </div>

                                <div class="porto-sicon-header">

                                    <h3 class="porto-sicon-title" style="">BookWriting</h3>

                                </div>

                            </div>



                        </div>

                    </div>





                </div>



                <div class="main-boxess img-changee">

                    <div class="row lan-ser-ic ">



                        <div class="vc_column_container col-md-1-5">

                            <div class="wpb_wrapper vc_column-inner">



                                <div class="porto-sicon-box" style="cursor: pointer;">

                                    <div class="porto-sicon-top">

                                        <div class="porto-just-icon-wrapper" style="text-align:center;">

                                            <div class="porto-icon none"></div>

                                        </div>

                                    </div>

                                    <div class="porto-sicon-header">

                                        <h3 class="porto-sicon-title" style="">NovelWriting</h3>

                                    </div>

                                </div>



                            </div>

                        </div>

                        <div class="vc_column_container col-md-1-5">

                            <div class="wpb_wrapper vc_column-inner">



                                <div class="porto-sicon-box" style="cursor: pointer;">

                                    <div class="porto-sicon-top">

                                        <div class="porto-just-icon-wrapper" style="text-align:center;">

                                            <div class="porto-icon none"></div>

                                        </div>

                                    </div>

                                    <div class="porto-sicon-header">

                                        <h3 class="porto-sicon-title" style="">EBookWriting</h3>

                                    </div>

                                </div>



                            </div>

                        </div>

                        <div class="vc_column_container col-md-1-5">

                            <div class="wpb_wrapper vc_column-inner">



                                <div class="porto-sicon-box" style="cursor: pointer;">

                                    <div class="porto-sicon-top">

                                        <div class="porto-just-icon-wrapper" style="text-align:center;">

                                            <div class="porto-icon none"></div>

                                        </div>

                                    </div>

                                    <div class="porto-sicon-header">

                                        <h3 class="porto-sicon-title" style="">BookPromotion</h3>

                                    </div>

                                </div>



                            </div>

                        </div>

                        <div class="vc_column_container col-md-1-5">

                            <div class="wpb_wrapper vc_column-inner">



                                <div class="porto-sicon-box" style="cursor: pointer;">

                                    <div class="porto-sicon-top">

                                        <div class="porto-just-icon-wrapper" style="text-align:center;">

                                            <div class="porto-icon none"></div>

                                        </div>

                                    </div>

                                    <div class="porto-sicon-header">

                                        <h3 class="porto-sicon-title" style="">BookMarketing</h3>

                                    </div>

                                </div>



                            </div>

                        </div>

                        <div class="vc_column_container col-md-1-5">

                            <div class="wpb_wrapper vc_column-inner">



                                <div class="porto-sicon-box" style="cursor: pointer;">

                                    <div class="porto-sicon-top">

                                        <div class="porto-just-icon-wrapper" style="text-align:center;">

                                            <div class="porto-icon none"></div>

                                        </div>

                                    </div>

                                    <div class="porto-sicon-header">

                                        <h3 class="porto-sicon-title" style="">BookEditing</h3>

                                    </div>

                                </div>



                            </div>

                        </div>





                    </div>

                </div>

            </div>

    </section>



    <!-- banner small -->

    <section class="small-banner">

        <div class="container">

            <div class="row">

                <div class="col-lg-12">

                    <h2 class="mb-3 font-family-poppins font-weight-900 font-h2-size text-center">We Have Helped
                        Thousands If Not Less Authors Get Their Work Recognized by The World!</h2>

                    <p class="text-center">Bookora Publishing offers an exclusive discount of 50% on all of its
                        services. This is a limited-time offer. The opportunity is yours to avail the offer before it’s
                        too late.</p>

                    <div class="row proft">

                        <div class="anim lan-img-ab">

                            <img src="images/1.jpg">

                        </div>

                        <div class="anim lan-img-ab">

                            <img src="images/2.jpg">

                        </div>

                        <div class="anim lan-img-ab">

                            <img src="images/3.jpg">

                        </div>

                        <div class="anim lan-img-ab">

                            <img src="images/4.jpg">

                        </div>





                    </div>

                    <div class="row proft">

                        <div class="anim lan-img-ab">

                            <img src="images/5.jpg">

                        </div>

                        <div class="anim lan-img-ab">

                            <img src="images/6.jpg">

                        </div>

                        <div class="anim lan-img-ab">

                            <img src="images/7.jpg">

                        </div>

                        <div class="anim lan-img-ab">

                            <img src="images/8.jpg">

                        </div>



                    </div>

                </div>

            </div>

        </div>

    </section>





    <!-- Include Pricing section -->

    <section class="pricing-area pt-100 pb-70 bg-f4f5fe" id="pricing-pkgs">

        <div class="container">

            <div class="section-title">

                <h2>Choose The Pricing Plan</h2>

            </div>

            <div class="tab pricing-list-tab">

                <!-- <ul class="tabs">

                        <li><a href="#">

                            <i class="bx bxs-calendar-check"></i> Monthly

                        </a></li>

                        

                        <li><a href="#">

                            <i class="bx bxs-calendar-check"></i> Yearly

                        </a></li>

                    </ul> -->



                <div class="tab_content">

                    <div class="tabs_item">

                        <div class="row">

                            <div class="col-lg-4 col-md-6 col-sm-6">

                                <div class="single-pricing-table">

                                    <div class="pricing-header">

                                        <h3>Basic</h3>

                                    </div>



                                    <div class="price">

                                        <sup>$</sup>499<sub></sub>
                                        <div class="cut_price">
                                            <h4><span>$1,000</span></h4>
                                        </div>

                                    </div>




                                    <ul class="pricing-features">

                                        <li><i class="bx bxs-badge-check"></i>Evaluation</li>
                                        <li><i class="bx bxs-badge-check"></i>Proofreading</li>
                                        <li><i class="bx bxs-badge-check"></i>Formatting &amp; Typesetting</li>
                                        <li><i class="bx bxs-badge-check"></i>Layout Adjustment</li>
                                        <!-- <li><i class="bx bxs-badge-check"></i>Unlimited Revisions</li> -->
                                        <li><i class="bx bxs-badge-check"></i>100% Ownership Rights</li>
                                        <li><i class="bx bxs-badge-check"></i>Publication On Amazon </li>
                                        <li><i class="bx bxs-badge-check"></i>EBook Format</li>

                                    </ul>



                                    <div class="btn-box">

                                        <a href="javascript:void(0);" class="default-btn popup-form-btn"><i
                                                class="bx bxs-hot"></i> Get
                                            a quote <span></span></a>

                                    </div>

                                </div>

                            </div>



                            <div class="col-lg-4 col-md-6 col-sm-6">

                                <div class="single-pricing-table">

                                    <div class="pricing-header">

                                        <h3>Startup</h3>

                                    </div>



                                    <div class="price">

                                        <sup>$</sup>999<sub></sub>
                                        <div class="cut_price">
                                            <h4><span>$2,000</span></h4>
                                        </div>

                                    </div>



                                    <ul class="pricing-features">
                                        <li><i class="bx bxs-badge-check"></i>Evaluation</li>
                                        <li><i class="bx bxs-badge-check"></i>Editing</li>
                                        <li><i class="bx bxs-badge-check"></i>Proofreading</li>
                                        <li><i class="bx bxs-badge-check"></i>Formatting &amp; Typesetting</li>
                                        <li><i class="bx bxs-badge-check"></i>Layout Adjustment</li>
                                        <li><i class="bx bxs-badge-check"></i>Book Cover Design</li>
                                        <!-- <li><i class="bx bxs-badge-check"></i>Unlimited Revisions</li> -->
                                        <li><i class="bx bxs-badge-check"></i>100% Ownership Rights</li>
                                        <li><i class="bx bxs-badge-check"></i>Publication On Amazon &amp; Barnes &amp;
                                            Noble </li>
                                        <li><i class="bx bxs-badge-check"></i>EBook &amp; Paperback </li>

                                    </ul>



                                    <div class="btn-box">

                                        <a href="javascript:void(0);" class="default-btn popup-form-btn"><i
                                                class="bx bxs-hot"></i> Get
                                            a quote <span></span></a>

                                    </div>

                                </div>

                            </div>



                            <div class="col-lg-4 col-md-6 col-sm-6 offset-lg-0 offset-md-3 offset-sm-3">

                                <div class="single-pricing-table">

                                    <div class="pricing-header">

                                        <h3>Standard</h3>

                                    </div>



                                    <div class="price">

                                        <sup>$</sup>1,599 <sub></sub>
                                        <div class="cut_price">
                                            <h4><span>$3,000</span></h4>
                                        </div>

                                    </div>



                                    <ul class="pricing-features">

                                        <li><i class="bx bxs-badge-check"></i>Evaluation</li>
                                        <li><i class="bx bxs-badge-check"></i>Editing</li>
                                        <li><i class="bx bxs-badge-check"></i>Proofreading</li>
                                        <li><i class="bx bxs-badge-check"></i>Formatting &amp; Typesetting</li>
                                        <li><i class="bx bxs-badge-check"></i>Layout Adjustment</li>
                                        <li><i class="bx bxs-badge-check"></i>Book Cover Design</li>
                                        <li><i class="bx bxs-badge-check"></i>ISBN + Barcode</li>
                                        <!-- <li><i class="bx bxs-badge-check"></i>Unlimited Revisions</li> -->
                                        <li><i class="bx bxs-badge-check"></i>100% Ownership Rights</li>
                                        <li><i class="bx bxs-badge-check"></i>Publication On Amazon, Barnes &amp; Noble
                                            &amp; Google Books</li>
                                        <li><i class="bx bxs-badge-check"></i>EBook, Paperback &amp; Hardcover</li>

                                    </ul>



                                    <div class="btn-box">

                                        <a href="javascript:void(0);" class="default-btn popup-form-btn"><i
                                                class="bx bxs-hot"></i> Get
                                            a quote <span></span></a>

                                    </div>

                                </div>

                            </div>






                            <div class="col-lg-4 col-md-6 col-sm-6">

                                <div class="single-pricing-table">

                                    <div class="pricing-header">

                                        <h3>Expert</h3>

                                    </div>



                                    <div class="price">

                                        <sup>$</sup>3,099<sub></sub>
                                        <div class="cut_price">
                                            <h4><span>$9,000</span></h4>
                                        </div>

                                    </div>



                                    <ul class="pricing-features">


                                        <li><i class="bx bxs-badge-check"></i>Evaluation</li>
                                        <li><i class="bx bxs-badge-check"></i>Editing</li>
                                        <li><i class="bx bxs-badge-check"></i>Proofreading</li>
                                        <li><i class="bx bxs-badge-check"></i>Formatting & Typesetting</li>
                                        <li><i class="bx bxs-badge-check"></i>Layout Adjustment</li>
                                        <li><i class="bx bxs-badge-check"></i>Book Cover Design</li>
                                        <li><i class="bx bxs-badge-check"></i>ISBN + Barcode</li>
                                        <!-- <li ><i class="bx bxs-badge-check"></i>Unlimited Revisions</li> -->
                                        <li><i class="bx bxs-badge-check"></i>100% Ownership Rights</li>
                                        <li><i class="bx bxs-badge-check"></i>Publication On Amazon, Barnes & Noble,
                                            Google Books & Kobo</li>
                                        <li><i class="bx bxs-badge-check"></i>EBook, Paperback & Hardcover</li>
                                        <li><i class="bx bxs-badge-check"></i>2-4 pages Author's Interactive Website
                                        </li>
                                        <li><i class="bx bxs-badge-check"></i>Book Video Trailer</li>
                                        <li><i class="bx bxs-badge-check"></i>Premium Support</li>


                                    </ul>



                                    <div class="btn-box">

                                        <a href="javascript:void(0);" class="default-btn popup-form-btn"><i
                                                class="bx bxs-hot"></i> Get
                                            a quote <span></span></a>

                                    </div>

                                </div>

                            </div>






                            <div class="col-lg-4 col-md-6 col-sm-6">

                                <div class="single-pricing-table">

                                    <div class="pricing-header">

                                        <h3>Brand</h3>

                                    </div>



                                    <div class="price">

                                        <sup>$</sup>6,999<sub></sub>
                                        <div class="cut_price">
                                            <h4><span>$20,000</span></h4>
                                        </div>

                                    </div>



                                    <ul class="pricing-features">


                                        <li><i class="bx bxs-badge-check"></i>Evaluation</li>
                                        <li><i class="bx bxs-badge-check"></i>Editing</li>
                                        <li><i class="bx bxs-badge-check"></i>Proofreading</li>
                                        <li><i class="bx bxs-badge-check"></i>Formatting & Typesetting</li>
                                        <li><i class="bx bxs-badge-check"></i>Layout Adjustment</li>
                                        <li><i class="bx bxs-badge-check"></i>Book Cover Design</li>
                                        <li><i class="bx bxs-badge-check"></i>ISBN + Barcode</li>
                                        <!-- <li ><i class="bx bxs-badge-check"></i>Unlimited Revisions</li> -->
                                        <li><i class="bx bxs-badge-check"></i>100% Ownership Rights</li>
                                        <li><i class="bx bxs-badge-check"></i>Publication On Amazon, Barnes & Noble,
                                            Google Books & Kobo</li>
                                        <li><i class="bx bxs-badge-check"></i>EBook, Paperback & Hardcover</li>
                                        <li><i class="bx bxs-badge-check"></i>2-4 pages Author's Interactive Website
                                        </li>
                                        <li><i class="bx bxs-badge-check"></i>Book Video Trailer</li>
                                        <li><i class="bx bxs-badge-check"></i>1 full year Brand Marketing</li>
                                        <li><i class="bx bxs-badge-check"></i>Premium Support</li>

                                    </ul>



                                    <div class="btn-box">

                                        <a href="javascript:void(0);" class="default-btn popup-form-btn"><i
                                                class="bx bxs-hot"></i> Get
                                            a quote <span></span></a>

                                    </div>

                                </div>

                            </div>





                            <div class="col-lg-4 col-md-6 col-sm-6">

                                <div class="single-pricing-table">

                                    <div class="pricing-header">

                                        <h3>Bestseller</h3>

                                    </div>



                                    <div class="price">

                                        <sup>$</sup>9,599<sub></sub>
                                        <div class="cut_price">
                                            <h4><span>$27,500</span></h4>
                                        </div>

                                    </div>



                                    <ul class="pricing-features">


                                        <li><i class="bx bxs-badge-check"></i>Evaluation</li>
                                        <li><i class="bx bxs-badge-check"></i>Editing</li>
                                        <li><i class="bx bxs-badge-check"></i>Proofreading</li>
                                        <li><i class="bx bxs-badge-check"></i>Formatting & Typesetting</li>
                                        <li><i class="bx bxs-badge-check"></i>Layout Adjustment</li>
                                        <li><i class="bx bxs-badge-check"></i>Book Cover Design</li>
                                        <li><i class="bx bxs-badge-check"></i>ISBN + Barcode</li>
                                        <!-- <li ><i class="bx bxs-badge-check"></i>Unlimited Revisions</li> -->
                                        <li><i class="bx bxs-badge-check"></i>100% Ownership Rights</li>
                                        <li><i class="bx bxs-badge-check"></i>Publication On Amazon, Barnes & Noble,
                                            Google Books & Kobo</li>
                                        <li><i class="bx bxs-badge-check"></i>EBook, Paperback & Hardcover</li>
                                        <li><i class="bx bxs-badge-check"></i>2-4 pages Author's Interactive Website
                                        </li>
                                        <li><i class="bx bxs-badge-check"></i>Book Video Trailer</li>
                                        <li><i class="bx bxs-badge-check"></i>2 year Brand Marketing</li>
                                        <li><i class="bx bxs-badge-check"></i>Press Release</li>
                                        <li><i class="bx bxs-badge-check"></i>Premium Support</li>


                                    </ul>



                                    <div class="btn-box">

                                        <a href="javascript:void(0);" class="default-btn popup-form-btn"><i
                                                class="bx bxs-hot"></i> Get
                                            a quote <span></span></a>

                                    </div>

                                </div>

                            </div>



                        </div>

                    </div>





                </div>

            </div>

        </div>

    </section>






    <!-- Headings -->

    <section class="heading-with-cta bg-grey">

        <div class="container">

            <div class="row">

                <div class="row proofread mt-4">

                    <div class="col-lg-12">

                        <h2 class="mb-3 font-family-poppins font-weight-900 font-h2-size text-center">FACING TROUBLE
                            FINISHING A BOOK ALL BY YOURSELF?</h2>

                        <!-- <p class="text-center font-weight-light font-family-poppins">

                	Our team of writers helps you anonymously. We write a book that holds your audience's attention. With our assistance, you can fulfill your dream to become a successful author. We have a team of talented and award-winning ghostwriters. 

                </p> -->

                    </div>

                    <div class="col-lg-12">

                        <h2 class="mb-3 font-family-poppins font-weight-900 font-h2-size text-center ">WHY NOT ENLIST
                            THE ASSISTANCE OF A PROFESSIONAL? ASK US FOR FURTHER INFORMATION</h2>

                    </div>



                    <div class="col-lg-12">

                        <div class="btn-con ">


                            <div class="btn-div btn-quote-div">
                                <a href="javascript:void(0);" class="btn btn-arrow btn-main-2 mt-2 popup-form-btn">
                                    Get A Quote </a>
                            </div>
                            <div class="btn-div btn-call-div">
                                <a href="tel:+1 (626) 686-0175" class="btn btn-main-1 mt-2 ">
                                    Call Us </a>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

    </section>







    <!-- Book preview -->

    <section class="">

        <div class="container">



            <div class="row">

                <div class="col-lg-6 col-md-6">

                    <h4 class="text-md mb-4 ">CHOOSE Bookora Publishing' SERVICES</h4>

                    <p class="font-weight-light font-family-poppins">We add creativity and excellence to your work. At
                        Bookora Publishing, our team of expert ghostwriters focuses on creating a solid plot. The
                        storyline is written by using multiple exciting characters. We enthrall our audience and entice
                        them from the first page till the end. <br><br>

                        Our entire focus is customer satisfaction, and this is why we have a team of highly qualified
                        and experienced professionals that create appealing and award-winning content. We are available
                        to assist you 24/7 if you have an idea. Let us schedule a call to discuss further possibilities.

                    </p>


                    <div class="btn-div btn-quote-div">
                        <a href="javascript:void(0);" class="btn btn-arrow btn-main-2 mt-2 popup-form-btn">
                            Get A Quote </a>
                    </div>
                </div>

                <div class="col-lg-5 col-md-6 ">

                    <div class="book-preview">

                        <div class="img-con">

                            <img src="images/book3.png" width="4000" height="2667" class="" alt="">

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- Services -->

    <section class="service bg-grey">

        <div class="container">

            <div class="row ">

                <div class="col-lg-4 col-md-12  mt-4">

                    <div class="service-block mb-4 mb-lg-0 bg-grey">

                        <i class="ct-ic ct-one "></i>

                        <h5 class="mb-3 mt-4">BRANDING AND PUBLICITY</h5>

                        <p class="mb-0 font-weight-light font-family-poppins">Your book's branding is a crucial
                            component of any product. To make your book accessible to readers everywhere, our team will
                            stop at nothing to promote it.</p>

                    </div>

                </div>

                <div class="col-lg-4 col-md-12  mt-4">

                    <div class="service-block mb-4 mb-lg-0 bg-grey">

                        <i class="ct-ic ct-two"></i>

                        <h5 class="mb-3 mt-4">VIDEO BOOK TRAILERS</h5>

                        <p class="mb-0 font-weight-light font-family-poppins">

                            The most excellent way to advertise your book is through video book trailers. Our skilled
                            marketing team will create brief, eye-catching, captivating video trailers to increase
                            interest in your book.

                        </p>

                    </div>

                </div>

                <div class="col-lg-4 col-md-12 mt-4">

                    <div class="service-block mb-4 mb-lg-0 bg-grey">

                        <i class="ct-ic ct-three "></i>

                        <h5 class="mb-3 mt-4">WEB DESIGN</h5>

                        <p class="mb-0 font-weight-light font-family-poppins">Your efforts will be in vain if users are
                            unable to locate and browse your book's website. A clever web design raises your digital
                            marketing's usability and ranking.</p>

                    </div>

                </div>

                <div class="col-lg-4 col-md-12 mt-4">

                    <div class="service-block mb-4 mb-lg-0 bg-grey">

                        <i class="ct-ic ct-four "></i>

                        <h5 class="mb-3 mt-4">SEO MARKETING</h5>

                        <p class="mb-0">The most challenging digital marketing tactic is search engine optimization
                            (SEO), which increases websites' search engine rankings by allowing them to become more
                            search engine friendly. Your website will be more responsive to global searches if your SEO
                            is effective.</p>

                    </div>

                </div>

                <div class="col-lg-4 col-md-12 mt-4">

                    <div class="service-block mb-4 mb-lg-0 bg-grey">

                        <i class="ct-ic ct-five "></i>

                        <h5 class="mb-3 mt-4">COVER DESIGN</h5>

                        <p class="mb-0 font-weight-light font-family-poppins">

                            First impressions last; thus, it makes sense that a good cover design influences the
                            reader's decision even before they open the book. So, to draw the reader's attention, we
                            have a team of designers who will create a distinctive and innovative cover design.

                        </p>

                    </div>

                </div>

                <div class="col-lg-4 col-md-12 mt-4">

                    <div class="service-block mb-4 mb-lg-0 bg-grey">

                        <i class="ct-ic ct-five "></i>

                        <h5 class="mb-3 mt-4">AUDIOBOOKS</h5>

                        <p class="mb-0 font-weight-light font-family-poppins">

                            It is indeed thrilling to make your book accessible on multiple platforms. Thanks to it,
                            you'll be able to forge meaningful connections with your reader. In addition, audiobooks are
                            more convenient and engaging and stimulate the listener's creative side.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>





    <!--  -->

    <section class="sec-after-1">

        <div class="container">



            <div class="row">

                <div class="col-lg-5 col-md-6 ">

                    <div class="book-preview">

                        <div class="img-con">

                            <img src="images/book-lg.png" width="4000" height="2667" class="" alt="">

                        </div>

                    </div>

                </div>

                <div class="col-lg-6 col-md-6 eq-col eq-cen my-col">

                    <div class="mt-5 mt-lg-0 eq-inner">

                        <h2 class="mb-3 font-family-poppins font-weight-900 font-h2-size ">ON-TIME DELIVERY OF PROJECT
                            IS GUARANTEED</h4>

                            <p class="font-weight-light font-family-poppins">We ensure to deliver your work on time. We
                                never miscommit or take advantage of your situation. At Bookora Publishing, we
                                offer genuine and honest services.</p>



                            <div class="btn-div btn-call-div">
                                <a href="tel:+1 (626) 686-0175" class="btn btn-main-1 mt-2 ">
                                    Call Us </a>
                            </div>
                    </div>





                </div>



            </div>

        </div>

    </section>





    <!-- Call to action -->

    <section class="section cta-home">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-12">

                    <h2 class="mb-3 font-family-poppins font-weight-900 font-h2-size text-center">Do You Feel That Your
                        Book Can Inspire Millions? Share Your Story with Us & Get in Touch with Our Book Publishing
                        Specialists Today!</h2>

                </div>



                <div class="col-lg-6">

                    <div class="btn-con ">

                        <div class="btn-div btn-call-div">
                            <a href="tel:+1 (626) 686-0175" class="btn btn-main-1 mt-2 ">
                                Call Us </a>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- Book preview -->

    <section class="bg-grey">

        <div class="container">



            <div class="row">

                <div class="col-lg-6 col-md-6">

                    <h4 class="text-md mb-4 ">RECEIVE MORE IN LESS PRICE</h4>

                    <p class="font-weight-light font-family-poppins">Bookora Publishing believe in offering more
                        for less. We are the one-stop solution to all of your writing, editing, proofreading, and
                        publication needs. We never overcharge our customers for the outclass services we offer. We
                        offer the following,</p>

                    <div class="book-info mt-5 mt-lg-0 ">

                        <ul class="custom-li li-col-2">

                            <li>

                                <div class="chapter-item align-center d-flex ">

                                    <i class="ti-check"></i>

                                    <div class="content pl-2">

                                        <h4>Book Publications.</h4>

                                    </div>

                                </div>

                            </li>

                            <li>

                                <div class="chapter-item align-center d-flex ">

                                    <i class="ti-check"></i>

                                    <div class="content pl-2">

                                        <h4>Branding & Marketing.</h4>

                                    </div>

                                </div>

                            </li>

                            <li>

                                <div class="chapter-item align-center d-flex ">

                                    <i class="ti-check"></i>

                                    <div class="content pl-2">

                                        <h4>Video Book Trailers.</h4>

                                    </div>

                                </div>

                            </li>

                            <li>

                                <div class="chapter-item align-center d-flex ">

                                    <i class="ti-check"></i>

                                    <div class="content pl-2">

                                        <h4>Web Designing & SEO</h4>

                                    </div>

                                </div>

                            </li>

                            <li>

                                <div class="chapter-item align-center d-flex ">

                                    <i class="ti-check"></i>

                                    <div class="content pl-2">

                                        <h4>Audiobooks.</h4>

                                    </div>

                                </div>

                            </li>

                            <li>

                                <div class="chapter-item align-center d-flex ">

                                    <i class="ti-check"></i>

                                    <div class="content pl-2">

                                        <h4>Cover Designing & Typesetting.</h4>

                                    </div>

                                </div>

                            </li>

                        </ul>

                        <div class="btn-con btn-quote-div ">


                            <div class="btn-div btn-quote-div">
                                <a href="javascript:void(0);" class="btn btn-arrow btn-main-2 mt-2 popup-form-btn">
                                    Get A Quote </a>
                            </div>


                        </div>

                    </div>

                </div>

                <div class="col-lg-5 col-md-6 ">

                    <div class="book-preview">

                        <div class="img-con">

                            <img src="images/bbkk.png" width="4000" height="2667" class="" alt="">

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- Call to action -->

    <section class="cta-2 py-5">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-8">

                    <div class="cta-content text-center">

                        <span>KNOWN TO DELIVER BEST-SELLING STORIES.</span>

                        <h2 class="mb-3 font-family-poppins font-weight-900 font-h2-size">Book Editing, Ghostwriting, &
                            Publishing. Everything At 50% Off!</h2>


                        <div class="btn-div btn-quote-div">
                            <a href="javascript:void(0);" class="btn btn-arrow btn-main-2 mt-2 popup-form-btn">
                                Get A Quote </a>
                        </div>


                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- Include Reviews section -->


    <!-- Review-->
    <div class="section bg-grey" data-aos="fade-up" id="reviews">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <h2 class="text-lg mb-5">CUSTOMER REVIEWS</h2>
                    <h4 class="text-md mb-5">HERE IS WHAT SOME OF OUR VALUABLE CUSTOMERS HAVE TO SAY ABOUT US.</h4>
                </div>
            </div>
            <div class="row justify-content-center text-center" data-aos="fade-up">
                <div class="col-md-8">
                    <div class="owl-carousel home-slider-loop-false owl-theme">
                        <div class="testimonial-item">
                            <blockquote class="testimonial2">
                                <p>I would highly recommend Bookora Publishing, these people are amazing, and I am
                                    honestly happy with their editors and proofreaders. Good job!!</p>
                                <div class="author mt-5">
                                    <img src="images/M1-80x80.png" alt="Image placeholder" class="mb-4">
                                    <h4 class="mb-0"> Christopher James</h4>
                                </div>
                            </blockquote>
                        </div>
                        <div class="testimonial-item">
                            <blockquote class="testimonial2">
                                <p>I had a deadline for publishing my book within two weeks. I was stuck somewhere in
                                    the ending. I came across these people, and they offered me an excellent second
                                    opinion. <br>
                                    I published my book through them and completed my book from them too. Honest
                                    services and reasonable prices.
                                </p>
                                <div class="author mt-5">
                                    <img src="images/M3-80x80.png" alt="Image placeholder" class="mb-4">
                                    <h4 class="mb-0">Sarah Miller</h4>
                                </div>
                            </blockquote>
                        </div>
                        <div class="testimonial-item">
                            <blockquote class="testimonial2">
                                <p>We work in the educational industry and often need support to boost our sales in
                                    eBooks. These people helped us, and we are happy with their services.</p>
                                <div class="author mt-5">
                                    <img src="images/M2-80x80.png" alt="Image placeholder" class="mb-4">
                                    <h4 class="mb-0">Martin R. Jr.</h4>
                                </div>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- .section -->






    <!-- Contact -->

    <section class="section contact " id="contact">

        <div class="container">

            <div class="row">

                <div class="col-md-12">

                    <div class="section-heading">

                        <h2 class="mb-2 text-lg text-center">LET’S GET STARTED</h2>

                        <p class="text-center text-fo font-weight-light font-family-poppins">Call <a
                                href="tel:+1 (626) 686-0175">+1 (626) 686-0175 </a> or fill the form below to start a
                            conversation. Let us know how can we help you!</p>

                    </div>

                </div>

            </div> <!-- / .row -->



            <div class="row">

                <div class=" col-12">

                    <!-- Include Bottom Form Here -->

                    <form class="contact__form  contact-form " method="post" action='/submitform'>
                        @csrf

                        <div class="row">



                            <div class="col-lg-6">

                                <div class="form-group">

                                    <input type="hidden" name="form-name"
                                        value="Bookora Publishing - Bottom Form">

                                    <input type="hidden" name="recaptcha_response" class="recaptchaResponse">

                                    <input type="text" id="name" required="required" name="firstName"
                                        class="required form-control" placeholder="Enter Your Name">

                                </div>

                            </div>



                            <div class="col-lg-6">

                                <div class="form-group">

                                    <input type="text" required="required" name="emailAddress" id="email"
                                        class=" required form-control" placeholder="Enter Your Email Address">

                                </div>

                            </div>

                            <div class="col-lg-12">

                                <div class="form-group">

                                    <input type="tel" id="phone" name="mobileNumber" class="form-control required"
                                        placeholder="Enter Your Phone No." required="required">

                                </div>

                            </div>

                            <div class="col-lg-12">

                                <div class="form-group">

                                    <textarea id="message" name="description" cols="30" rows="6" class="form-control"
                                        placeholder="Your Message"></textarea>

                                </div>

                            </div>

                        </div>



                        <div class="col-lg-12">

                            <div class="d-lg-flex justify-content-between mt-4">

                                <input id="submit" name="submit" type="submit" class="btn btn-main btn-rounded"
                                    value="Submit">

                                <p>* Rest assured.We will not spam at your inbox.</p>

                            </div>

                        </div>

                    </form>


                </div>

            </div>

        </div>

    </section>



    <!-- details -->
    <section class="section contact details bg-grey py-5 ">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="contact-info-block cfb-1">
                        <h4 class="mb-2">Disclaimer</h4>
                        <p>All the information on this website is published in good faith and for general information
                            purpose only. Bookora Publishing does not make any warranties about the completeness,
                            reliability and accuracy of this information.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info-block cfb-2">
                        <h4 class="mb-2">Email</h4>
                        <p>
                            <a href="mailto:support@bookorapublishing.com">support@bookorapublishing.com</a>
                        </p>
                        <h4 class="mb-2">Phone</h4>
                        <p>
                            <a href="tel:+16266860175">+1 (626) 686-0175 </a>
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info-block cfb-3">
                        <h4 class="mb-2">Location</h4>
                        <p>


                            United States : 16513 Telescope Lane Dumfries,
                            Virginia 22026, USA<br>

                            United States : 1608 Boulder Ridge Drive Bolingbrook,
                            Illinois 60490, USA </p>
                    </div>
                </div>

                <div class="offset-md-6 col-md-6 col-12">
                    <div class="footer-links">
                        <div class="fl fl-1">
                            <a href="/privacy">Privacy Policy</a>
                        </div>
                        <span class="fl-brd"></span>
                        <div class="fl fl-2">
                            <a href="/terms">Terms and Conditions</a>
                        </div>


                    </div>
                </div>
            </div> <!-- / .row -->
        </div>
    </section>



    <!--  Footer start -->

    <footer class="footer bg-dark">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <p class="footer-copy text-white-50 mb-0">
                        &copy; Copyright <span class="current-year">2023</span> All rights reserved by Bookora Publishing.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="footer-btm-menu text-lg-right mt-3 mt-lg-0">
                        <!-- <img src="images/about/cards-3.png" alt="" class="img-fluid"> -->
                    </div>
                </div>
            </div> <!-- / .row -->
        </div>
    </footer>


    <!--  Phone icon for mobile  -->

    <a class="d-flex d-md-none call_to_action_mobile" href="tel:+1 (626) 686-0175" title="+1 (626) 686-0175 ">
        <i class="fa fa-phone"></i>
    </a>
    <!--  Page Scroll to Top  -->

    <a class="scroll-to-top smoth-scroll" href="#top-header">
        <i class="ti-angle-up"></i>
    </a>
    <!-- 
    Essential Scripts
    =====================================-->
    <script src="plugins/owl-carousel/owl.carousel.min.js"></script>
    <script src="plugins/magnific-popup/jquery.magnific-popup.js"></script>
    <script src="plugins/slick-carousel/slick/slick.min.js"></script>
    <!-- intlTel -->
    <script src="plugins/intl-tel-input/js/intlTelInput.min.js"></script>

    <script src="js/intlTelInput.min.js"></script>
    <!-- jquery-validate -->
    <script src="plugins/jquery-validate/jquery.validate.min.js"></script>
    <script src="plugins/jquery-validate/additional-methods.min.js"></script>
    <!-- Sweet alert -->
    <script src="plugins/sweet-alert/sweetalert.min.js"></script>
    <!-- Counter Js -->
    <script src="plugins/counterup/waypoint.js"></script>
    <script src="plugins/counterup/jquery.counterup.min.js"></script>

    <script src="cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"
        integrity="sha512-0QbL0ph8Tc8g5bLhfVzSqxe9GERORsKhIn1IrpxDAgUsbBGz/V7iSav2zzW325XGd1OMLdL4UiqRJj702IeqnQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="js/contacta139.js"></script>
    <script src="js/multistep.js"></script>
    <script src="js/theme.js"></script>

    <style type="text/css">
        .popup-coupon {

            position: fixed;

            height: 100%;

            width: 100%;

            left: 0;

            top: 0;

            display: flex;

            justify-content: center;

            align-items: center;

            z-index: 999;

            background-color: rgb(0 0 0 / 60%);

        }



        .popup-coupon-inner {

            background-color: #fff;

            padding: 20px 40px;

            border-radius: 15px;

            max-width: 600px;

            position: relative;

        }

        .popup-coupon-close {

            position: absolute;

            height: 40px;

            width: 40px;

            right: 10px;

            top: 15px;

            display: flex;

            justify-content: center;

            align-items: center;

        }

        .popup-coupon-close a {

            color: #fff;

            font-size: 30px;

            font-weight: 900;

            text-align: center;

            border-radius: 50%;

            border-width: 0;

            background: #cd1010;

            border: 2px solid transparent;

            transition: all 0.2s linear;

            box-sizing: border-box;

            z-index: 2;

            height: 100%;

            display: flex;

            width: 100%;

            justify-content: center;

            line-height: 30px;

        }



        .popup-coupon-close a:hover {

            background: #fff;

            border-color: #cd1010;

            color: #cd1010;

        }

        .popup-coupon-main textarea.form-control {

            resize: none;

        }

        .popup-coupon-main .form-control {

            border-radius: 10px;

        }

        .popup-coupon-buttons {

            display: flex;

            justify-content: space-around;

            align-items: center;

        }

        @media (max-width:767px) {

            .popup-coupon {

                padding: 0 10px;

            }

            .popup-coupon-inner {

                padding: 20px 20px;

                margin-top: 50px;

            }

            .popup-coupon-last {

                font-size: 22px;

            }

            .popup-coupon-activate {

                font-size: 20px;

                padding-right: 20px
            }

            .popup-coupon-main input.form-control {

                line-height: 1;

                font-size: 14px;

                height: 45px;

            }

            .popup-coupon-main textarea.form-control {

                height: 120px;

            }

            .popup-coupon-close {

                height: 25px;

                width: 25px;

            }

            .popup-coupon-close a {

                font-size: 18px;

                line-height: 17.5px;

                display: flex;

                justify-content: center;

                align-items: center;

            }

            .popup-coupon-buttons input[type="submit"] {

                margin-bottom: 10px;

                padding: 10px 15px;

                font-size: 16px;

            }

            .popup-coupon-buttons input[type="submit"] {

                width: 100%;

            }

            .popup-coupon-buttons {

                /*flex-direction: row; */

            }

        }

        @media (max-width:500px) {

            .popup-coupon-inner {

                max-width: 320px;

            }

            .popup-coupon-main textarea.form-control {

                height: 100px;

            }

            .popup-coupon-main input.form-control {

                height: 40px;

            }

            .form-group {

                margin-bottom: 10px;

            }

            .popup-coupon-last {

                font-size: 20px;

            }



            .popup-coupon-activate {

                font-size: 16px;

            }



        }

        .fixed-top,
        .mystickyelements-fixed {

            z-index: 999;

        }
    </style>

    <!-- popup coupon -->

    <div class="popup-coupon" id="popup-form">

        <div class="popup-coupon-inner">

            <div class="popup-coupon-main">

                <div class="popup-coupon-close">

                    <a class="close-pop" href="javascript:;">x</a>

                </div>

                <div class="popup-coupon-headings">

                    <h4 class="popup-coupon-activate">Activate Your <span class="clr-1">BOOK PUBLISHING</span> Coupon To
                        Avail 50% Discount!</h4>

                    <h2 class="popup-coupon-last">Last 9 Coupon Left</h2>

                </div>

                <div class="popup-coupon-form">

                    <form class="contact__form form-row contact-form " method="post" action='/submitform'
                        id="popup-coupon-form">
                        @csrf


                        <div class="row">

                            <div class="col-lg-12">

                                <div class="form-group">

                                    <input type="text" id="" name="firstName" class="form-control required" required=""
                                        placeholder="Your Name">

                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-group">

                                    <input type="tel" id="" name="mobileNumber" class="form-control required"
                                        required="" placeholder="Your Phone Number">

                                </div>

                            </div>



                            <div class="col-lg-6">

                                <div class="form-group">

                                    <input type="email" name="emailAddress" class="form-control required" required=""
                                        placeholder="Your Email Address">

                                </div>

                            </div>

                            <div class="col-lg-12">

                                <div class="form-group">

                                    <textarea id="" name="description" cols="30" rows="6" class="form-control "
                                        placeholder="Enter a brief description about your book"></textarea>

                                </div>

                            </div>

                        </div>

                        <input type="hidden" name="form-name" value="Popup coupon form (Book Publshing Offers)">

                        <div class="col-lg-12">

                            <div class=" popup-coupon-buttons">

                                <input id="popup-coupon-form-submit" name="submit" type="submit"
                                    class="btn btn-main btn-rounded" value="Activate Coupon Now">

                                <input id="popup-coupon-form-submit2" name="submit" type="submit"
                                    class="btn btn-main btn-rounded smooth-scroll" value="View Pricing">

                            </div>

                        </div>
                        <div class="loc important_fields" style="display: none;"><input type="hidden" name="u_ip"
                                value="103.159.74.153"><input type="hidden" name="u_city" value="Karachi"><input
                                type="hidden" name="u_region" value="Sindh"><input type="hidden" name="u_country"
                                value="PK"><input type="hidden" name="from-website" value="" /><input type="hidden"
                                name="from-page" value="" /></div>
                    </form>

                </div>

            </div>

        </div>

    </div>
    <section class="main-popu">

        <div class="cus-overlay"></div>

        <div id="ouibounce-modal" style="display: none;" class="hallow-form spring-form halween-form">

            <div class="underlay">

            </div>

            <div class="modal">

                <div class="modal-footer">

                    <a class="close-pop"
                        onclick="document.getElementById(&#39;ouibounce-modal&#39;).style.display = &#39;none&#39;"></a>

                </div>

                <div class="modal-body">



                    <div class="col-md-12">

                        <!-- Include Popup Form here -->

                        <div class="popup-banner-form">
                            <i><span class="sptag"></span> </i>
                            <div class="pop-he">
                                <h2>Get Your Book Published</h2>
                            </div>

                            <!-- <h5>Activate Your 70% Coupon Now</h5> -->
                            <!--<h6>Get started before it’s too late!</h6>-->
                            <form action='/submitform' method="post" class="form-banner popup-questionnaire"
                                id="popup-1" novalidate="novalidate">

                                @csrf

                                <ul>
                                    <li class="full-line first"><label class="f_lbl">What type of book do you plan to
                                            publish? *</label>
                                        <select class="form-control custom-select" name="book_type" required="">
                                            <option value="">Select a genre:</option>
                                            <option value="Art">Art</option>
                                            <option value="Mystery">Mystery</option>
                                            <option value="Biography/Memoir">Biography/Memoir</option>
                                            <option value="Non-Fiction">Non-Fiction</option>
                                            <option value="Business">Business</option>
                                            <option value="Other">Other</option>
                                            <option value="Children's">Children's</option>
                                            <option value="Photography">Photography</option>
                                            <option value="Cooking">Cooking</option>
                                            <option value="Poetry">Poetry</option>
                                            <option value="Faith and Spirituality">Faith and Spirituality</option>
                                            <option value="Religion">Religion</option>
                                            <option value="Fiction">Fiction</option>
                                            <option value="Romance">Romance</option>
                                            <option value="Health">Health</option>
                                            <option value="Science Fiction">Science Fiction</option>
                                            <option value="History">History</option>
                                            <option value="Self-Help">Self-Help</option>
                                            <option value="Hobby/Special Interest">Hobby/Special Interest</option>
                                            <option value="Sports">Sports</option>
                                            <option value="Horror/Thriller">Horror/Thriller</option>
                                            <option value="Travel">Travel</option>
                                            <option value="Humor/Comedy">Humor/Comedy</option>
                                        </select>
                                    </li>
                                    <li class="full-line first"><label class="f_lbl">What is your estimated budget for
                                            this project? *</label>
                                        <select class="form-control custom-select" name="budget" required="">
                                            <option value="">Select Budget:</option>
                                            <option value="$500 - $900">$500 - $900 </option>
                                            <option value="$1000 - $2999 ">$1000 - $2999 </option>
                                            <option value="$3000 - $5999">$3000 - $5999 </option>
                                            <option value="$6000 - $7999">$6000 - $7999</option>
                                            <option value="$8000 or more"> $8000 or more</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </li>
                                    <li class="full-line"><label class="f_lbl">Is your book completed? *</label>
                                        <input type="text" class="required" required="" placeholder="Brief Description"
                                            name="pages">
                                    </li>
                                    <li class="full-line"><label class="f_lbl">What email would you like to use for this
                                            publishing? *</label>
                                        <input type="email" class="required email" required="" placeholder="Enter Email"
                                            name="email">
                                    </li>
                                    <li class="full-line"><label class="f_lbl">Where our publishing team can contact
                                            you? *</label>
                                        <input type="tel" class="required number" required=""
                                            placeholder="Enter Phone No." name="phone">
                                    </li>
                                    <li class="full-line"><label class="f_lbl">What is your name? *</label>
                                        <input type="text" class="required " required="" placeholder="Enter Your Name"
                                            name="name">
                                    </li>

                                    <li class="full-line last buttons-corner popup-btns-center ">
                                        <input type="submit" value="Get Guide">
                                        <input type="hidden" name="form-name"
                                            value="Bookora Publishing - Popup main page">
                                        <input type="hidden" name="recaptcha_response" class="recaptchaResponse">
                                    </li>
                                </ul>

                            </form>
                        </div>


                    </div>

                </div>

            </div>

        </div>

    </section>


    <script>
        $(document).ready(function () {
            $(".popup-form-btn").click(function () {
                $("#popup-form").addClass("pop-active");
            });
        });
    </script>

    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/64be922e94cf5d49dc661b19/1h646m1kf';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->

</html>