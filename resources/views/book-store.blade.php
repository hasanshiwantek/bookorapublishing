@extends('components.layout')

@section('title') {{'Online Book Store | Fiction & Nonfiction | Bookora'}} @endsection
@section('description'){{'Explore the Bookora Publishing online book store for fiction, nonfiction, and children’s books. Browse titles, read descriptions, and find purchase links.'}}@endsection
@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/book-store" />
<meta name="title" content="Online Book Store | Fiction &amp; Nonfiction | Bookora">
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
    /* Online Book Store page: content sections */
    .banner-content .main-banner-btn { padding: 0 !important; justify-content: flex-start; flex-wrap: wrap; gap: 14px; }
    .banner-content .main-banner-btn a { display: inline-block; white-space: nowrap; margin: 0; }
    a.inline-link { color: #f89838; text-decoration: underline; }
    a.inline-link:hover { color: #17154c; }
    .bs-section { padding: 80px 0; }
    .bs-section .main-heading h2 { font-size: 40px; font-weight: 700; color: #17154c; }
    .bs-section p { font-size: 17px; line-height: 1.75; color: #444; }
    .bs-genre { background: #f7f7fb; }
    .bs-genre-card { background: #fff; border-radius: 12px; box-shadow: 0 0 15px #00000017; padding: 35px 40px; margin-top: 30px; border-top: 4px solid #f89838; }
    .bs-genre-card h3 { font-size: 28px; font-weight: 700; color: #17154c; margin-bottom: 15px; }
    .bs-genre-card p:last-child { margin-bottom: 0; }
    .bs-buy .row > .col-md-4 { display: flex; }
    .bs-buy .process-cart { height: auto !important; width: 100%; }
    .bs-buy .process-cart h3 { font-size: 23px; color: #000; font-weight: 700; }
    .bs-buy .bs-buy-notes { padding-top: 40px; }
    .bs-btn { display: inline-block; background: #f89838; color: #fff; font-weight: 700; padding: 14px 34px; border-radius: 6px; text-transform: uppercase; white-space: nowrap; }
    .bs-btn:hover { background: #17154c; color: #fff; }
    .faq-bg { padding: 80px 0; background: #fff; }
    .faq-bg .accordion { max-width: 950px; margin: 0 auto; }
    .faq-bg .accordion-item { border: 1px solid #7070704d; border-radius: 10px; margin-bottom: 14px; overflow: hidden; box-shadow: 0 0 15px #00000017; }
    .faq-bg .accordion-header { margin: 0; }
    .faq-bg .accordion-button { font-size: 20px; font-weight: 700; color: #17154c; background: #fff; padding: 20px 25px; box-shadow: none; }
    .faq-bg .accordion-button:not(.collapsed) { color: #fff; background: #f89838; }
    .faq-bg .accordion-button:not(.collapsed)::after { filter: brightness(0) invert(1); }
    .faq-bg .accordion-button:focus { box-shadow: none; }
    .faq-bg .accordion-body { padding: 20px 25px; }
    .faq-bg .accordion-body p { margin: 0; }
    @media (max-width: 991.98px) {
        .bs-section { padding: 55px 0; }
        .bs-section .main-heading h2 { font-size: 30px; }
        .bs-genre-card { padding: 25px 22px; }
        .bs-genre-card h3 { font-size: 24px; }
        .faq-bg { padding: 50px 0; }
        .faq-bg .accordion-button { font-size: 17px; padding: 16px 18px; }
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
                    <h1>Online Book Store</h1>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>What are you in the mood to read? At the Bookora Publishing online book store, you can browse a suspense novel for the weekend, find nonfiction on a subject you’ve been meaning to explore, or pick out a story to read with a child. Open any title that catches your eye to read about the book and follow its purchase link where available.</p>
                    <div class="main-banner-btn ">
                        <div class="contact-btn">
                            <a href="#book-catalog"> BROWSE BOOKS</a>
                        </div>
                        <div class="service-btn">
                            <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                                onclick="setButtonURL();"> LIVE CHAT</a>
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

<!-- Book Catalog Start -->
<section class="howdoes-bg" id="book-catalog">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto howdoes-header text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Explore the Book Catalog</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Browse the books for sale online below. Each listing shows the title, author, and publication date. Select a book to see what it’s about. If you’re choosing between a few titles, read their descriptions side by side to get a feel for the story, subject, or intended reader.</p>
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
<!-- Book Catalog End -->

<!-- Find Your Next Read by Genre Start -->
<section class="bs-section bs-genre">
    <div class="container">
        <div class="row">
            <div class="main-heading col-md-10 mx-auto text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Find Your Next Read by Genre</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Sometimes you know exactly which book you came for. Other times, you only know what kind of reading you want. Start with one of these picks from the catalog, then open its book page to see if it belongs on your reading list. We list books for readers online so you can compare descriptions before deciding what to buy.</p>
            </div>
            <div class="col-md-10 mx-auto">
                <div class="bs-genre-card">
                    <h3>Fiction</h3>
                    <p>For suspense, try <a href="/book-store/rescue-game" class="inline-link">Rescue Game</a> by Lavon Warner. Brothers Derek and Marcus thought they had put a fatal mistake behind them. When someone seeking revenge targets their families, they have to rely on each other again, even as they disagree about what to do next. Pick this one if you like a thriller where the relationship between the main characters matters as much as the chase.</p>
                    <p>If you’re browsing an online fiction bookstore for a slower, more intimate story, try <a href="/book-store/the-space-between-us" class="inline-link">The Space Between Us</a> by Christian Brown. A return to a coastal research station brings Bob Callahan back into the life of Dr. Janis Merrow. Their unfinished history makes it a pick for readers drawn to second chances and the awkward work of rebuilding trust.</p>
                    <p>Family drama offers another direction. In <a href="/book-store/when-love-turns-cold-a-childs-betrayal" class="inline-link">When Love Turns Cold</a>, Valerie Christine follows a couple who welcome two siblings into their home. As the children grow older, secrets and difficult decisions test the family. If you’re choosing a book for a discussion group, it offers questions about belonging and what forgiveness can ask of people.</p>
                    <p>For darker romance, see Ashley Jade’s <a href="/book-store/the-consequence-star-crossed-lovers-series-book-2" class="inline-link">The Consequence</a>. It’s the second book in the Star-Crossed Lovers series, so check the reading order if you’re new to the story. The title page also notes that the book deals with intense themes, which is worth checking if you’re buying it as a gift.</p>
                </div>
                <div class="bs-genre-card">
                    <h3>Nonfiction</h3>
                    <p>When you browse nonfiction books online, start with what you want out of the reading. Are you looking for short pieces you can come back to, or do you want an author to take you through one subject in depth?</p>
                    <p>For short readings, consider <a href="/book-store/the-art-of-intentional-living-101-lessons-from-historys-greatest-minds" class="inline-link">The Art of Intentional Living</a> by Connect With GROWTH. It gathers 101 lessons drawn from thinkers across different times and traditions. Subjects include how we spend our attention, what we value, and how we show up in our relationships. The short entries make it easy to read a few at a time.</p>
                    <p>If you’re looking for a book on leadership from a Christian perspective, see <a href="/book-store/the-beginning-of-leadership-learning-to-lead-gods-way" class="inline-link">The Beginning of Leadership</a> by Bishop Jeffery Billingsley. The book draws on Scripture to explore humility, integrity, prayer, and service. It may suit a reader who wants to think about leadership in a ministry, a family, or a community.</p>
                </div>
                <div class="bs-genre-card">
                    <h3>Children’s Books</h3>
                    <p>For a silly read-aloud, start with Barbara Hadder’s <a href="/book-store/peanut-the-squirrel" class="inline-link">Peanut the Squirrel</a>. Peanut tells his own story, taking readers from hidden acorns to backyard antics with his siblings. If the child you’re reading with likes spotting squirrels outdoors, ask what they think Peanut might get up to in their own neighborhood.</p>
                    <p>For a quieter story, <a href="/book-store/enzo-meets-his-new-friends-on-cape-cod" class="inline-link">Enzo Meets His New Friends on Cape Cod</a> by Patricia Kent follows a whale and his longtime friend along the coast. The new companions they meet give you a way to talk about welcoming someone into a group and making room for friends who move at a different pace.</p>
                    <p>If you’d like a book a child can work through with a pencil or crayons, try Mary Orjuela’s <a href="/book-store/luke-the-keeshond-on-the-farm-bilingual-childrens-book-for-learning-the-alphabet-and-coloring" class="inline-link">Luke the Keeshond on the Farm</a>. The bilingual activity book pairs English and Spanish farm vocabulary with letter tracing and coloring. It’s a different choice from a bedtime story and gives you something to do together at the table.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Find Your Next Read by Genre End -->

<!-- Small Publishers Start -->
<section class="bs-section">
    <div class="container">
        <div class="row">
            <div class="main-heading col-md-10 mx-auto text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Discover Books from Small Publishers</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
            </div>
            <div class="col-md-10 mx-auto">
                <p>If you enjoy finding books from small publishers, check the publisher credit on the book page. It tells you who published the edition and gives you another way to look for related work. When a particular book appeals to you, note the publisher alongside the author. You may find another writer covering a subject you’re curious about or a story set somewhere you know well.</p>
                <p>A publisher’s catalog is also a way to discover books online when you know what you like but haven’t settled on a title. In the Bookora Publishing catalog, a family drama about adoption sits among a coastal romance, a suspense novel, and a bilingual children’s activity book. If you came for one title, take a look at the ones nearby. Start with one detail that interests you, whether it’s a setting, a family relationship, or a question you’ve been thinking about.</p>
                <p>This is also a handy way to shop for someone whose bookshelf you already know. Think about the book they recommended last time you spoke. Was it the setting they loved, or the way the author handled the subject? Use that detail to narrow your choices, then read the descriptions before you decide.</p>
            </div>
        </div>
    </div>
</section>
<!-- Small Publishers End -->

<!-- How to Buy Books Online Start -->
<section class="processwe-bg bs-buy">
    <div class="container">
        <div class="row">
            <div class="main-heading col-md-9 mx-auto text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">How to Buy Books Online</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>You can browse the online book store and read about each title before opening its retailer listing. Here’s how to get from the catalog to the edition you want.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mt-4">
                <div class="process-cart">
                    <h2>01</h2>
                    <h3>Open the title in the catalog</h3>
                    <img src="/assets/images/line-4.svg" class="img-fluid py-3" alt="Bookora Publishing">
                    <p>Read the description and check the author. If a book is part of a series, look for its subtitle or series number so you know where it fits. This helps if you’re buying a gift and only have part of the title.</p>
                </div>
            </div>
            <div class="col-md-4 mt-4">
                <div class="process-cart">
                    <h2>02</h2>
                    <h3>Select Buy Now where available</h3>
                    <img src="/assets/images/line-4.svg" class="img-fluid py-3" alt="Bookora Publishing">
                    <p>The button on the book page takes you to the retailer’s listing for that title. Check the title and author again, especially if the retailer shows other editions or related books on the same page.</p>
                </div>
            </div>
            <div class="col-md-4 mt-4">
                <div class="process-cart">
                    <h2>03</h2>
                    <h3>Choose the format and review your order</h3>
                    <img src="/assets/images/line-4.svg" class="img-fluid py-3" alt="Bookora Publishing">
                    <p>Select paperback if it’s offered and that’s the edition you want. Check the price and availability for the format you selected. When you buy books online US, enter the delivery ZIP code to see the options for that address before checking out.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="main-heading col-md-9 mx-auto text-center bs-buy-notes">
                <p>If you’re ordering for a birthday, trip, or book club meeting, check the estimated delivery date at checkout. For a digital edition, check that the format works with the device or reading app you plan to use.</p>
                <p>If you need a specific print edition, check the ISBN on the retailer’s listing against the one on your reading list. This can help when a teacher or book club has assigned a particular edition, or when you’re replacing a copy you already own.</p>
                <a href="#book-catalog" class="bs-btn mt-3">Browse All Books</a>
            </div>
        </div>
    </div>
</section>
<!-- How to Buy Books Online End -->

<!-- Book Store FAQs Start -->
<section class="faq-bg">
    <div class="container">
        <div class="row">
            <div class="main-heading col-md-12 text-center py-3">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Book Store FAQs</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
            </div>
            <div class="col-md-12">
                <div class="accordion" id="storeFaq">
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="storeFaqHeading1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#storeFaqAnswer1" aria-expanded="false" aria-controls="storeFaqAnswer1">What should I look for in an online bookstore?</button>
                        </h3>
                        <div id="storeFaqAnswer1" class="accordion-collapse collapse" aria-labelledby="storeFaqHeading1" data-bs-parent="#storeFaq">
                            <div class="accordion-body"><p>The best online bookstore for you makes it easy to tell what a book is about and where to get the edition you want. Look for a clear description, the author’s name, and a purchase link that leads to the same title. If you tend to browse by interest, see whether the catalog helps you spot books that fit the mood or topic you’re after.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="storeFaqHeading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#storeFaqAnswer2" aria-expanded="false" aria-controls="storeFaqAnswer2">Can I buy paperback books online?</button>
                        </h3>
                        <div id="storeFaqAnswer2" class="accordion-collapse collapse" aria-labelledby="storeFaqHeading2" data-bs-parent="#storeFaq">
                            <div class="accordion-body"><p>Yes, when the retailer offers a paperback edition of the title you choose. Start at the book’s detail page and follow <strong>Buy Now</strong>. On the retailer’s listing, select <strong>Paperback</strong> if it appears among the format options. Then check the price and stock for that edition. If you’re ordering for a group, make sure everyone is choosing the same title and, where it matters for the discussion, the same edition.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="storeFaqHeading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#storeFaqAnswer3" aria-expanded="false" aria-controls="storeFaqAnswer3">Where can I check price, availability, and shipping?</button>
                        </h3>
                        <div id="storeFaqAnswer3" class="accordion-collapse collapse" aria-labelledby="storeFaqHeading3" data-bs-parent="#storeFaq">
                            <div class="accordion-body"><p>Check the retailer’s listing for the price and stock of your selected edition. Enter your delivery address or ZIP code to see the shipping options and estimated arrival date. A different format or seller can change what you pay and when the book arrives. Review the total before placing your order, especially if you’re sending the book to someone else.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="storeFaqHeading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#storeFaqAnswer4" aria-expanded="false" aria-controls="storeFaqAnswer4">Who can help with an order I’ve already placed?</button>
                        </h3>
                        <div id="storeFaqAnswer4" class="accordion-collapse collapse" aria-labelledby="storeFaqHeading4" data-bs-parent="#storeFaq">
                            <div class="accordion-body"><p>Contact the retailer listed in your order confirmation for tracking, address changes, cancellations, or returns. Have your order number handy so the retailer can find the purchase. If the issue is with the title or purchase link shown in our catalog, let Bookora Publishing know which book you were viewing so we can look into the listing.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="storeFaqHeading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#storeFaqAnswer5" aria-expanded="false" aria-controls="storeFaqAnswer5">How do I choose a children’s book as a gift?</button>
                        </h3>
                        <div id="storeFaqAnswer5" class="accordion-collapse collapse" aria-labelledby="storeFaqHeading5" data-bs-parent="#storeFaq">
                            <div class="accordion-body"><p>Think about how the child will use it. For a shared story, look for a subject they already like, such as farm animals or the ocean. For independent reading, use any age or reading-level guidance the listing provides. For an activity book, check what’s inside and choose an edition that works for the activities, especially if they involve coloring or writing on the page.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Book Store FAQs End -->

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