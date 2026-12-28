<!doctype html>
<html>

<head>
   
    <meta charset="utf-8">
    <!--<meta name="robots" content="noindex, nofollow">-->
    <meta name="facebook-domain-verification" content="ldet7fz0qql4uypvcels0wyeg2rx1n" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title')</title>
    @yield('canonical')
    <meta name="description" content="@yield('description')">
    <link rel="icon" href="/assets/images/favicon1.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0,user-scalable=no">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/assets/css/font-awesome.css">
    <link rel="stylesheet" href="/assets/css/aos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="/assets/css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="/assets/css/style-7.css" />
    <link rel="stylesheet" href="/assets/css/responsive.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

 <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KNW2H6MS');</script>
<!-- End Google Tag Manager -->



<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '897285612702262');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=897285612702262&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

<!-- Google tag (gtag.js) --> <script async src="https://www.googletagmanager.com/gtag/js?id=G-Z81PBJG9EQ"></script> <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date());   gtag('config', 'G-Z81PBJG9EQ'); </script>

    <!-- Responsive fixes (site-wide). Layout only: no content, links, forms or features are changed.
         Kept here, after the theme stylesheets, because public/assets is not tracked by git. -->
    <style>
        /* Laptops (992-1199px): keep the main menu on one line */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .main-header-bg .main-logo { max-width: 175px; }
            .main-header .main-navigation ul li a { font-size: 12px; padding: 0 4px; }
        }

        /* Tablets and phones: top bar on one line, menu button clear of the quote button */
        @media (max-width: 991.98px) {
            .header-top { align-items: center; }
            .header-top-bg .top-number span,
            .header-top-bg .top-number a ~ a { display: none; }
            .header-top-bg .top-number a { font-size: 13px; padding: 5px 0; }
            .header-top-bg .top-btn { padding-right: 58px; white-space: nowrap; }
            .header-top-bg .top-btn-1,
            .header-top-bg .top-btn-2 { font-size: 13px; padding: 6px 12px; }
            .mobile-menu .circle,
            .mobile-menu .mobile-cross { top: 15px; right: 15px; }
            /* footer contact column: long email addresses wrap instead of widening the page */
            .footer-content-3 ul li a { overflow-wrap: anywhere; }
            /* process steps: show the full description instead of a small scrolling box */
            .howdoes-disc p { height: auto; overflow: visible; }
        }

        /* Cards like "What You Get" (Experience, Availability...): show the full text */
        @media (max-width: 1199.98px) {
            .everybook-card p { height: auto; overflow: visible; }
        }

        /* Phones */
        @media (max-width: 991.98px) {
            /* Page hero on phones and tablets: no tall empty gap above the text,
               and the paragraph lines up with the heading. Desktop keeps its spacing. */
            section.main-banner-bg { padding-top: 30px; padding-bottom: 50px; }
            .main-banner-bg .banner-content { padding-top: 10px; }
            .main-banner-bg .banner-content p { padding-left: 0; padding-right: 0; }
        }
        @media (max-width: 767.98px) {
            .whoisghostwriting-line { text-align: left !important; }
            /* "Have a Story That's Worth Telling?" banner on phones and small tablets:
               the book picture is dropped for a plain navy panel, so the text never sits over it. */
            .cta-bg, .cta1-bg { background-image: none !important; background-color: #001d4c !important; }
            .cta-bg .cta-text, .cta1-bg .cta-text { padding: 45px 15px 40px !important; max-width: none !important; }
            .cta-bg .cta-text h2, .cta1-bg .cta-text h2 { font-size: 22px !important; line-height: 1.35 !important; max-width: none !important; }
            .cta-bg .cta-text p, .cta1-bg .cta-text p { font-size: 13px !important; line-height: 1.6; max-width: none !important; padding: 0 !important; }
            .cta-bg .cta-text img, .cta1-bg .cta-text img { padding-top: 14px !important; padding-bottom: 16px !important; }
            .cta-bg .cta-btn, .cta1-bg .cta-btn { padding: 0 !important; margin: 22px 0 0 !important; flex-wrap: wrap; justify-content: center; gap: 10px; }
            .cta-bg .cta-btn a, .cta1-bg .cta-btn a { display: inline-block; font-size: 14px !important; padding: 10px 16px !important; white-space: nowrap; }
        }
        @media (max-width: 575.98px) {
            .header-top { justify-content: flex-start; }
            .everybook-card { height: auto; }
            .everybook-card p { font-size: 15px; }
            /* "Have a Story That's Worth Telling?" banner: readable, tappable buttons */
            .cta-btn { flex-wrap: wrap; justify-content: center; gap: 10px; font-size: 13px; }
            .cta-btn a { display: inline-block; font-size: 13px !important; padding: 9px 14px !important; }
        }
    </style>

</head>

<body>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KNW2H6MS"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

    <header>
        <div class="mobile-menu">
            <div class="circle" id="navbar"><i class="fa fa-bars" aria-hidden="true"></i></div>


            <div class="nveMenu text-left">
                <div class="mobile-cross close-btn-nav" id="navbar"><i class="fas fa-times" aria-hidden="true"></i>
                </div>
                <div>
                    <a href="/"><img src="/assets/images/newlog1.svg" class="img-fluid img-svg-mbl"></a>
                </div>
                <ul class="navlinks p-0 mt-4 mobile-dropdown">
                    <div class="main-dropdown-arrow">
                        <!-- <li><a href="/">home</a></li> -->
                        <li><a href="/about">about</a></li>
                        <li>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" id="dropdownMenuButton1"
                                    data-bs-toggle="dropdown" aria-expanded="false"
                                    onclick="location.href='ghostwriting-services'">
                                    ghost writing
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                    <li><a class="dropdown-item button" href="/story-writing">story writing</a></li>
                                    <li><a class="dropdown-item button" href="/song-writing">song writing</a></li>
                                    <li><a class="dropdown-item button" href="/memoir-writing">memoir writing</a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/rhyme-writing">rhyme writing</a></li>
                                    <li><a class="dropdown-item button" href="/ebook-writing"> ebook writing </a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/novel-writing"> novel writing</a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/autobiography"> AUTOBIOGRAPHY </a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/seo-writing"> seo writing </a></li>
                                    <li><a class="dropdown-item button" href="/wiki-writing"> wiki writing </a></li>
                                    <li><a class="dropdown-item button" href="/comic-book-writing"> comic book
                                            writing </a></li>
                                    <li><a class="dropdown-item button" href="/childrens-books"> children's books
                                        </a></li>
                                    <li><a class="dropdown-item button" href="/speech-writing"> speech writing</a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/script-writing"> script writing</a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/narrative-writing"> narrative writing
                                        </a></li>
                                    <li><a class="dropdown-item button" href="/screen-writing"> screen writing </a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/hip-hop-writing"> hip hop writing</a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/biography-writing"> biography
                                            writing</a></li>
                                    <li><a class="dropdown-item button" href="/movie-writing"> movie writing</a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/military-fiction"> military
                                            fiction</a></li>
                                    <li><a class="dropdown-item button" href="/comedy-writing"> comedy writing</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" id="dropdownMenuButton1"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    fiction writing
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                    <li><a class="dropdown-item button" href="/fiction-writing"> fiction writing</a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/action-and-adventure">action and
                                            adventure </a></li>
                                    <li><a class="dropdown-item button" href="/fantasy-writing"> fantasy writing
                                        </a></li>
                                    <li><a class="dropdown-item button" href="/sci-fi-writing"> sci fi writing</a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/horror-writing"> horror writing </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" id="dropdownMenuButton1"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    book editing
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                    <li><a class="dropdown-item button" href="/book-editing">book editing</a></li>
                                    <li><a class="dropdown-item button" href="/book-formatting"> book formatting</a>
                                    </li>
                                    <li><a class="dropdown-item button" href="/childrens-book-editors"> childrens
                                            book editors</a></li>
                                    <li><a class="dropdown-item button" href="/proofreading"> Proofreading</a></li>
                                </ul>
                            </div>
                        </li>
                        <li>
                            <div class="dropdown">
                                <button class="dropdown-toggle" type="button" id="dropdownMenuButton1"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    other services
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                    <li><a href="/book-publishing" class="button"> Book Publishing </a></li>
                                    <hr class="navi-drop-hr">
                                    <li><a href="/book-marketing" class="button">Book Marketing </a></li>
                                    <hr class="navi-drop-hr">
                                    <li><a href="/book-cover-design" class="button">Book Cover Design</a></li>
                                    <hr class="navi-drop-hr">
                                    <li><a href="/author-website-design" class="button">Author Website Design </a>
                                    </li>
                                    <hr class="navi-drop-hr">
                                    <li><a href="/audiobook-narration" class="button">Audiobook Narration</a></li>
                                    <hr class="navi-drop-hr">
                                    <li><a href="/book-trailer" class="button">Book Trailer </a></li>
                                    <hr class="navi-drop-hr">
                                    <li><a href="/childrens-book-printing" class="button"> Kids' Book Printing</a>
                                    </li>
                                    <li><strong>Translation</strong></li>
                                    <li><a class="dropdown-item button" href="/spanish-translation">spanish
                                            translation</a></li>
                                    <li><a class="dropdown-item button" href="/french-translation"> french
                                            translation</a></li>
                                    <li><a class="dropdown-item button" href="/arabic-translation">arabic
                                            translation</a></li>
                                    <li><a class="dropdown-item button" href="/comic-book-translation">comic book
                                            translation</a></li>
                                </ul>
                            </div>
                        </li>
                        <li><a href="/testimonials">Testimonials</a></li>

                        <li>
                            <a href="/book-store">Books</a>
                        </li>
                        <li>
                            <a href="/contact">contact</a>
                        </li>
                    </div>
                </ul>
            </div>
            <div class="overlay"></div>
        </div>
    </header>

    <header class="header-top-bg">
        <div class="container">
            <div class="row">
                <div class="header-top">
                    <div class="top-number">
                        <a href="tel:+16266860175"> Call us: +1 (626) 686-0175</a> 
                         <span style="color:#fff;"> |</span> 
                         <a href="tel: +16266860171"> (626) 686-0171</a>
                         <span style="color:#fff;"> |</span>
                        <a href="https://wa.me/13479081851?text=Hi">Whatsapp Us: (347) 908-1851</a>
                    </div>
                    <div class="top-btn">
                        <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                            onclick="setButtonURL();"> Live Chat</a>
                        <a href="javascript:;" class="top-btn-2" data-bs-toggle="modal"
                            data-bs-target="#exampleModal">REQUEST
                            QUOTE</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <header class="main-header-bg header">
        <div class="container">
            <div class="main-header active-header">
                <div class="">
                    <a href="/"><img class="img-fluid main-logo" src="/assets/images/newlogo.svg"
                            alt="Bookora Publishing"></a>
                </div>
                <div class="">
                    <div class="main-navigation">
                        <ul class="nav navbar-na">
                            <!-- <li>
                                <a href="/">Home</a>
                            </li> -->
                            <li>
                                <a href="/about">ABOUT</a>
                            </li>
                            <li class="dropdown">
                                <a href="/ghostwriting-services" class="dropdown-toggle">GHOSTWRITING <span
                                        class="caret"></span></a>
                                <ul class="dropdown-menu">
                                    <div class="main-dropdown-arrow "
                                        style="display: flex; justify-content: space-between;">
                                        <div class="">
                                            <li><a href="/story-writing" class="button">STORY WRITING</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/song-writing" class="button">SONG WRITING</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/memoir-writing" class="button">MEMOIR WRITING</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/non-fiction-writing" class="button">NON-FICTION
                                                    WRITING</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/rhyme-writing" class="button">RHYMES WRITING</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/ebook-writing" class="button">EBOOK WRITING</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/novel-writing" class="button">Novel Writing</a></li>
                                        </div>
                                        <div class="">
                                            <li><a href="/autobiography" class="button">AUTOBIOGRAPHY</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/seo-writing" class="button">SEO CONTENT WRITING</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/wiki-writing" class="button">Wiki Writing</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/comic-book-writing" class="button">Comic Book Writing</a>
                                            </li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/childrens-books" class="button">Children’s Books</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/speech-writing" class="button">Speech Writing</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/script-writing" class="button">ScriptWriting</a></li>
                                        </div>
                                        <div class="">
                                            <li><a href="/narrative-writing" class="button">Narrative Writing </a>
                                            </li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/screen-writing" class="button">ScreenWriting</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/hip-hop-writing" class="button">Hip-Hop Writing</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/biography-writing" class="button">Biography Writing</a>
                                            </li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/movie-writing" class="button">Movie Writing</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/military-fiction" class="button">military fiction </a>
                                            </li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/comedy-writing" class="button">Comedy WRITING</a></li>
                                        </div>
                                    </div>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a href="/fiction-writing" class="dropdown-toggle">FICTION WRITING <span
                                        class="caret"></span></a>
                                <ul class="dropdown-menu">
                                    <div class="main-dropdown-arrow "
                                        style="display: flex; justify-content: space-between;">
                                        <div class="">
                                            <li><a href="/action-and-adventure" class="button">Action &
                                                    Adventure</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/fantasy-writing" class="button">fantasy Writing</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/sci-fi-writing" class="button">Sci-fi Writing</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/horror-writing" class="button">Horror Writing </a></li>
                                        </div>
                                    </div>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a href="/book-editing" class="dropdown-toggle">BOOK EDITING <span
                                        class="caret"></span></a>
                                <ul class="dropdown-menu">
                                    <div class="main-dropdown-arrow "
                                        style="display: flex; justify-content: space-between;">
                                        <div class="">
                                            <li><a href="/book-formatting" class="button">Book Formatting</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/childrens-book-editors" class="button">Children’s Book
                                                    Editors</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/proofreading" class="button">Proofreading </a></li>
                                            <hr class="navi-drop-hr">
                                        </div>
                                    </div>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a href="javascript:;" class="dropdown-toggle">OTHER SERVICES<span
                                        class="caret"></span></a>
                                <ul class="dropdown-menu">
                                    <div class="main-dropdown-arrow row "
                                        style="display: flex; justify-content: space-between;">
                                        <div class="">
                                            <li><a href="/book-publishing" class="button"> Book Publishing </a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/book-marketing" class="button">Book Marketing </a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/book-cover-design" class="button">Book Cover Design</a>
                                            </li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/author-website-design" class="button">Author Website
                                                    Design </a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/audiobook-narration" class="button">Audiobook
                                                    Narration</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/book-trailer" class="button">Book Trailer </a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/childrens-book-printing" class="button"> Kids' Book
                                                    Printing</a></li>
                                            <li><strong>Translation</strong></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/spanish-translation" class="button">Spanish
                                                    Translation</a></li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/french-translation" class="button">French Translation</a>
                                            </li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/arabic-translation" class="button">Arabic Translation </a>
                                            </li>
                                            <hr class="navi-drop-hr">
                                            <li><a href="/comic-book-translation" class="button">Comic Book
                                                    Translation</a></li>
                                        </div>
                                        <!-- <div class="col-md-6">
						            		<li><strong>Translation</strong></li>  <hr class="navi-drop-hr">
								            <li><a href="/spanish-translation" class="button">Spanish Translation</a></li> <hr class="navi-drop-hr">
								            <li><a href="/french-translation" class="button">French Translation</a></li> <hr class="navi-drop-hr">
								            <li><a href="/arabic-translation" class="button">Arabic Translation </a></li> <hr class="navi-drop-hr">
								            <li><a href="/comic-book-translation" class="button">Comic Book Translation</a></li> 
								        </div> -->
                                    </div>
                                </ul>
                            </li>
                            <li><a href="/testimonials">Testimonials</a></li>
                            <li>
                                <a href="/book-store">Books</a>
                            </li>
                            <li>
                                <a href="/contact">CONTACT</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>


    @yield('content')

    <section class="footer-bg">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="footer-content-1">
                        <img src="/assets/images/newlogo.svg" class="img-fluid footer-logo"
                            alt="Bookora Publishing">
                        <p>Bookora Publishing is dedicated to providing professional publishing solutions worldwide. <br>

BOOKORA PUBLISHING LLC. <br>
Registered in the state of California, USA  <br>
440 N Barranca Ave, Covina, CA 91723<br>
United States

</p>
                        <!-- <div class="social-icons">
                            <a href="javascript:void(0);"><img src="/assets/images/facebook.webp" class="img-fluid"
                                    alt="Bookora Publishing"></a>
                            <a href="javascript:void(0);"><img src="/assets/images/linkedin.webp" class="img-fluid"
                                    alt="Bookora Publishing"></a>
                            <a href="javascript:void(0);"><img src="/assets/images/instagram.webp" class="img-fluid"
                                    alt="Bookora Publishing"></a>
                            <a href="javascript:void(0);"><img src="/assets/images/twitter.webp" class="img-fluid"
                                    alt="Bookora Publishing"></a>
                            <a href="javascript:void(0);"><img src="/assets/images/pinterest.webp" class="img-fluid"
                                    alt="Bookora Publishing"></a>
                        </div> -->

                        <div class="social-links pt-2">

                            <!-- <a href="javascript:void(0);" class="filterr"><img src="/assets/images/ff-1.png"
                                    width="25px"></a> -->
                            <!-- <a href="javascript:void(0);"><img src="/assets/images/ff-2.webp" width="20px"></a> -->
                            <!-- <a href="javascript:void(0);"><img src="/assets/images/f-3.webp" width="25px"></a> -->
                            <a href="https://www.bark.com/en/us/company/bookora-publishing/N0kege/"><img src="/assets/images/barknew.png" width="45px " ></a>
                            <a href="https://www.instagram.com/bookorapublishing/" target="_blank"><img src="/assets/images/instagram.png" width="25px"></a>
                             <a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/f-4.webp" width="25px"></a> 
                            <a href="https://www.facebook.com/profile.php?id=61591269840312#" target="_blank"><img src="/assets/images/facebook.png" width="25px"></a>
                             <a href="https://www.linkedin.com/in/bookora-publishing/" target="_blank"><img src="/assets/images/linkedin.png" width="25px"></a> 
                            <!-- <a href="javascript:void(0);"><img src="/assets/images/f-5.webp" width="25px"></a> -->
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mx-auto">
                    <div class="footer-content-2">
                        <h4>SERVICES</h4>
                        <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                            alt="Bookora Publishing">
                        <ul>
                            <li><a href="/story-writing">Story Writing</a></li>
                            <li><a href="/fiction-writing">Fiction Writing</a></li>
                            <li><a href="/book-marketing">Book Marketing</a></li>
                            <li><a href="/book-cover-design">Book Cover Design</a></li>
                            <li><a href="/book-publishing">Book Publishing</a></li>
                            <li><a href="/author-website-design">Author Website Design</a></li>
                            <li><a href="/proofreading">Proofreading</a></li>
                            <li><a href="/portfolio">Portfolio</a></li>
                            <li><a href="/testimonials">Testimonials</a></li>
                            <li><a href="/bookora-publishing-llc">Bookora Publishing LLC</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="footer-content-3">
                        <h4>PAYMENT METHODS:</h4>
                        <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                            alt="Bookora Publishing"> <br>
                        <img class="flip-box-img img-fluid py-3 " src="/assets/images/payments.webp"
                            alt="Bookora Publishing"><br>
                        <!-- <ul>
                            <li><i class="fas fa-map-marker-alt"></i>16513 Telescope Lane Dumfries, <br>Virginia 22026, USA </li>
                            
                            <li><i class="fas fa-map-marker-alt"></i>1608 Boulder Ridge Drive Bolingbrook, <br>Illinois 60490, USA </li>
                            
                            <li><i class="fas fa-phone-alt"></i><a href="tel:+16266860175">(626) 686-0175</a></li>
                            <li><i class="far fa-envelope"></i><a
                                    href="mailto:info@bookorapublishing.com">info@bookorapublishing.com</a>
                            </li>
                        </ul> -->
                        <ul>

                            <li><i class="fas fa-phone-alt"></i><a href="tel:+16266860175">+1 (626) 686-0175</a></li>
                            <li><i class="fas fa-phone-alt"></i><a href="tel:+16266860171">Roman Cole Sr. +1 (626) 686-0171</a></li>

                            <li><i class="far fa-envelope"></i><a
                                    href="mailto:sales@bookorapublishing.com">sales@bookorapublishing.com</a>
                            </li>
                            <li><i class="far fa-envelope"></i><a
                                    href="mailto:support@bookorapublishing.com">support@bookorapublishing.com</a>
                            </li>
                        </ul>
                        <a href="javascript:;"> <img class="flip-box-img img-fluid py-2" width="100px"
                                src="/assets/images/design-rush.png" alt="Bookora Publishing"></a>

                    </div>
                </div>
                <hr class="footer-hr">
            </div>
            <div class="col-md-12">
                <div class="footer-btm">
                    <div class="">
                        <p>All Rights Reserved 2026 - Bookora Publishing</p>
                    </div>
                    <div class="">
                        <a href="/privacy-policy">Privacy Policy</a> | <a href="/terms-and-conditions">Terms and Conditions</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer End -->


    <!-- Floatbutton Start -->
    <section>
        <div class="floatbutton">
            <div class="btns_wrap">
                <a href="javascript:;" class="chat_wrap" title="Live Chat" target="_self" onclick="setButtonURL();">
                    <span class="icoo"><i class="fa fa-comment"></i></span>
                    <span>Chat With Us</span>
                </a>
                <a href="tel:+16266860175" class="call_wrap">
                    <span class="icoo"><i class="fa fa-phone"></i></span>
                    <span>(626) 686-0175</span>
                </a>
            </div>
            <div class="clickbutton">
                <div class="crossplus"> LET'S GET STARTED</div>
            </div>
            <div class="banner-form">
                <h3 class="px-3 py-2">Sign Up Now &amp; <br><strong>Let’s Get Started</strong></h3>
                <div class="banform">
                    <div class="container">
                        <div class="row">
                            <div class="ban-form">
                                <form class="addsender"
                                    action='/submitform'
                                    method='POST'>
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="fldset">
                                                <input name="firstName" type="text" placeholder="Enter your name *"
                                                    required="" onkeypress="return (event.charCode > 64 && 
event.charCode < 91) || (event.charCode > 96 && event.charCode < 123)">
                                                <input type="hidden" class="form-control" name="c_pkg"
                                                    placeholder="Title" value="Side bar Form">

                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="fldset">
                                                <input type="email" ftype='email' name="emailAddress"
                                                    placeholder="Enter email here *" required="">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="fldset">
                                                <input name="mobileNumber" type="text" placeholder="Phone Number *"
                                                    maxlength="11" minlength="5"
                                                    onkeypress="return event.charCode>=48 && event.charCode<=57">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="fldset">
                                                <textarea name="description" rows="7"
                                                    placeholder="Talk About Your Project"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="fldset">
                                                <input name="submit" type="submit" value="submit" class="addsenderbtn">
                                                <input class="" type="hidden" name="ctry" value="">
                                                <!--<input type="hidden" name="pc" value="">-->
                                                <input type="hidden" name="cip" value="">
                                                <input type="hidden" name="hiddencapcha" value="">
                                                <input type="hidden" id="location" name="locationURL" value="">
                                                <input type="hidden" id="formtype" name="formtype" value="1">
                                            </div>
                                        </div>
                                    </div>


                                </form>
                                <!--</form>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Floatbutton End -->
    <!-- Modal 1 -->

    <section class="pop-up-modal-bg">
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg mx-auto">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="btn-close cross-btn" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                        <div class="row mx-auto pt-4 col-md-12 text-center popup-modal-content main-modal">
                            <h4>LIMITED TIME OFFER</h4>

                            <h3><span>50%</span> OFF ON ALL SERVICES <br> REDEEM YOUR COUPON: <strong>
                                    AWG50</strong> </h3>
                        </div>
                        <div class="row col-md-10 mx-auto">
                            <form action='/submitform'
                                method='POST'>
                                @csrf
                                <div class="form-floating mb-3 col-md">
                                    <input type="text" name="firstName" class="form-control" id="floatingInput"
                                        placeholder="Name" onkeypress="return (event.charCode > 64 && 
event.charCode < 91) || (event.charCode > 96 && event.charCode < 123)" required>
                                    <label for="floatingInput">Name</label>
                                    <input type="hidden" class="form-control" name="c_pkg" placeholder="Title"
                                        value="Story Form">

                                </div>
                                <div class="form-floating mb-3 col-md">
                                    <input type="email" ftype='email' name="emailAddress" class="form-control"
                                        id="floatingemail" placeholder="Email Address" required>
                                    <label for="floatingemail">Email Address</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="text" name="mobileNumber" class="form-control" id="floatingInput"
                                        placeholder="tel" maxlength="11" minlength="5"
                                        onkeypress="return event.charCode>=48 && event.charCode<=57" required>
                                    <label for="floatingInput">Contact Number</label>
                                </div>
                                <div class="form-floating">
                                    <textarea class="form-control" name="description" placeholder="Project Details"
                                        id="floatingTextarea2" style="height: 100px"></textarea>
                                    <label for="floatingTextarea2">Project Details </label>
                                </div>
                                <div class="main-modal-bg-btn mt-2 col-md-5 mx-auto">
                                    <button type="submit">SEND MESSAGE</button>

                                    <input class="" type="hidden" name="ctry" value="">
                                    <!--<input type="hidden" name="pc" value="">-->
                                    <input type="hidden" name="cip" value="">
                                    <input type="hidden" name="hiddencapcha" value="">
                                    <input type="hidden" id="location" name="locationURL" value="">
                                    <input type="hidden" id="formtype" name="formtype" value="1">
                                </div>
                            </form>
                            <!--</form>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="dmc-badge"><a href="javascript:;" title="DMCA.com Protection Status" class="dmca-badge"> <img
                src="/assets/images.dmca.com/Badges/dmca_protected_sml_120le585.png"
                alt="DMCA.com Protection Status" /></a>

    </div>


    <script src="/assets/js/jquery-3.3.1.min.js"></script>
    <script src="/assets/js/jquery.fancybox.min.js" defer></script>
    <script src="/assets/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="/assets/js/aos.js"></script>
    <script src="/assets/js/custom.js"></script>

    <script>
        $('.tab').on('click', function (evt) {
            evt.preventDefault();
            $(this).toggleClass('active');
            var sel = this.getAttribute('data-toggle-target');
            $('.tab-content').removeClass('active').filter(sel).addClass('active');
        });

        // $(window).ready(function () {

        //     setTimeout(function () {
        //         $('#onpagemodal').modal("show")
        //     }, 5000)
        // })

        // $(window).on('load', function () {
        //     $('#myModal').modal('show');
        // }, 5000);

    </script>

    <script>
        $(document).on('submit', '#faram', function () {
            console.log('form submit');
            var formData = $(this).closest("form").serialize();
            console.log(formData);
            $.ajax({
                url: "/sending/",
                type: 'POST',
                data: formData,
                success: function (res) {
                    console.log(res);
                },
                error: function () {
                    console.log('erorr while submitting for email ');
                }
            })
            //   return false;
        });

    </script>

     <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/6a43e81cb271bd1d477e9141/1jsck5c5a';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
        })();
    </script>
    <!--End of Tawk.to Script-->
    <script>
            function setButtonURL() {
                if (window.Tawk_API && typeof window.Tawk_API.maximize === "function") {
                    window.Tawk_API.maximize();
                } else {
                    console.warn("Tawk.to is not loaded yet.");
                }
            }
    </script>
    
    <script>
 
document.addEventListener("DOMContentLoaded", function() {
    const thirdLink = document.querySelector(".trust-pilots-link li:nth-child(3) a");
 
    if (thirdLink) {
        thirdLink.href = "https://www.trustpilot.com/review/bookorapublishing.com";
        thirdLink.target = "_blank";
    }
});
 
</script>

<!-- WhatsApp Floating Widget -->
<a
    href="https://wa.me/13479081851?text=Hi"
    class="whatsapp-widget"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Chat with us on WhatsApp"
>
    <svg viewBox="0 0 32 32" width="32" height="32" fill="white">
        <path d="M16 .5C7.44.5.5 7.44.5 16c0 2.73.72 5.4 2.08 7.76L.5 31.5l8-2.04A15.4 15.4 0 0 0 16 31.5c8.56 0 15.5-6.94 15.5-15.5S24.56.5 16 .5zm0 28.2a12.65 12.65 0 0 1-6.44-1.76l-.46-.27-4.76 1.22 1.27-4.63-.3-.48A12.65 12.65 0 1 1 16 28.7zm6.95-9.48c-.38-.19-2.22-1.1-2.57-1.22-.34-.13-.6-.19-.85.19-.25.38-.98 1.22-1.2 1.47-.22.25-.44.28-.82.09-.38-.19-1.6-.59-3.05-1.88-1.13-1.01-1.89-2.26-2.11-2.64-.22-.38-.02-.59.17-.78.17-.17.38-.44.57-.66.19-.22.25-.38.38-.63.13-.25.06-.47-.03-.66-.1-.19-.85-2.05-1.17-2.81-.31-.74-.63-.64-.85-.65h-.72c-.25 0-.66.09-1 .47-.35.38-1.32 1.29-1.32 3.15s1.35 3.65 1.54 3.9c.19.25 2.65 4.05 6.43 5.68.9.39 1.6.62 2.15.79.9.29 1.72.25 2.37.15.72-.11 2.22-.91 2.53-1.79.31-.88.31-1.63.22-1.79-.1-.16-.35-.25-.73-.44z"/>
    </svg>
</a>

<style>
    .whatsapp-widget {
        position: fixed;
        bottom: 25px;
        left: 25px;
        width: 60px;
        height: 60px;
        background: #25D366;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        z-index: 99999;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .whatsapp-widget:hover {
        background: #1ebe5d;
        transform: scale(1.1);
    }
    
    .whatsapp-widget svg {
        width: 34px;
        height: 34px;
    }
    
    @media (max-width: 768px) {
        .whatsapp-widget {
            width: 55px;
            height: 55px;
            bottom: 20px;
            right: 20px;
        }
    }
</style>
</body>
</html>