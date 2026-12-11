@extends('components.layout')

@section('title') {{'Best Ebook Writing Services by Bookora Publishing'}} @endsection
@section('description'){{'Finding the best ebook writing services is now easy. Bookora Publishing can write, edit, format, design, and publish your ebook, from draft to release.'}}@endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/ebook-writing" />
<meta name="title" content="Best Ebook Writing Services by Bookora Publishing">
<meta name="keywords" content="Ebook Writing, writing ebooks,">
<style>
    /* eBook Writing page: layout support for the longer content */
    .exceptional-content h2 {
        font-size: 40px;
        font-weight: 700;
        color: #17154c;
        text-transform: uppercase;
        line-height: 50px;
    }
    a.inline-link { color: #f89838; text-decoration: underline; }
    a.inline-link:hover { color: #17154c; }
    .processwe-bg .row > .col-md-4 { display: flex; }
    .processwe-bg .process-cart { height: auto !important; width: 100%; }
    .howdoes-disc p { height: auto !important; overflow: visible !important; }
    /* CTA banner: keep text in the clear middle of the background, between the book images */
    .cta-bg .cta-text h2,
    .cta-bg .cta-text p {
        max-width: 44vw;
        margin-left: auto;
        margin-right: auto;
    }
    @media (max-width: 991.98px) {
        .exceptional-content h2 { font-size: 28px; line-height: 36px; }
        .cta-bg .cta-text h2,
        .cta-bg .cta-text p { max-width: 52vw; }
    }
    @media (max-width: 576px) {
        .exceptional-content h2 { font-size: 22px; line-height: 30px; }
        /* the theme removes the book background on phones, so use the full width */
        .cta-bg .cta-text h2,
        .cta-bg .cta-text p { max-width: none; }
    }
</style>

@endsection

@section('content')


<!-- Main Header Start -->
<section class="main-banner-bg" style="background-image: url(assets/images/banner/e-book.webp);">
    <div class="container">
        <div class="row">
            <div class="col-md-6 my-auto">
                <div class="banner-content">
                    <h5 data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg"
                            class="img-fluid px-2" alt="Bookora Publishing">E-book Writing </h5>
                    <h1>Professional eBook Writing Services</h1>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>A blog won't set you apart anymore. People want proof that you know your subject properly,
                        and a well-written ebook gives them that. Bookora Publishing offers the best ebook writing
                        services for building credibility. They also capture leads and drive sales. Our writers take
                        you from the first outline to a finished manuscript, and it sounds like you throughout. You
                        keep running your business.</p>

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
                    <div class="trust-pilots-link">
                        <ul>
                            <li>
                                <a href="javascript:;">
                                    <img src="/assets/images/barkk.webp" class="img-fluid">
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <img src="/assets/images/norton.webp" class="img-fluid">
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <img src="/assets/images/trstpilot.webp" class="img-fluid">
                                </a>
                            </li>
                        </ul>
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
                            <input type="text" name='firstName' class="form-control" id="floatingInput" placeholder="Name"
                                onkeypress="return (event.charCode > 64 && 
event.charCode < 91) || (event.charCode > 96 && event.charCode < 123)" required>
                            <label for="floatingInput">Name</label>
                            <input type="hidden" class="form-control" name="c_pkg" placeholder="Title"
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
<section class="exceptional-bg">
    <div class="container">
        <div class="row">
            <div class="main-heading col-md-12 text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">eBooks That Build Authority, Leads and Sales</h2>
                <br>
                <p>Blog posts get skimmed, then forgotten. An ebook is different. People save it to finish later or
                    pass on. If you’re a blogger, business owner, coach, or consultant, those extra pages give
                    readers room to see how you work through a subject. New leads come in. Your sales
                    conversations have something solid to point to. And you become the expert people call first.
                    Hire ebook writers through us and you bring the expertise while we handle the writing. Every
                    ebook we build has one goal behind it: more trust from the readers who matter most to your
                    business.</p>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
            </div>
            <div class="col-md-6  ultimate-main-img my-auto">
                <img src="/assets/images/eb-1.webp" class="img-fluid" alt="Bookora Publishing">
            </div>
            <div class="col-md-6 my-auto">
                <div class="exceptional-content">
                    <h5 data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg"
                            class="img-fluid px-2" alt="Bookora Publishing">An Effective Marketing Tool For Your
                        Brand</h5>
                    <h2>Hire eBook Writers Who Know Your Industry and Audience</h2>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>An ebook about your industry should sound like it came from inside it. So we don't hand
                        projects to whoever happens to be free. We match you with a ghostwriter who has worked in
                        your field, whether it’s finance, health, marketing, education, or technology. Through our
                        <a href="/ghostwriting-services" class="inline-link">ghostwriting services</a>, we’ve worked with business
                        owners, people writing their first book, and established experts. Your writer learns your
                        terminology and your goals, and how you talk to customers. A generalist would learn your
                        market on your time, and you won't pay for that here. Expect a draft that sounds right from
                        page one, and fewer questions along the way. <br><br> Research comes before writing. Always.
                        Your ghostwriter looks at your topic and the angles, then at the people you want to reach:
                        what they know, where they get stuck, what they'll want next. From that we put together a
                        detailed chapter outline and send it to you. You approve it before anything else happens.
                        You get the whole structure at once. Spot a chapter that doesn't belong, or something
                        missing? Say so. You also get a say in the angle, the examples and the tone. Doing this
                        groundwork first keeps the draft focused and means fewer revisions later. After you sign
                        off, the writing starts. <br><br> Goals and budgets differ from business to business, so our
                        packages do too. Maybe all you need is the manuscript. Fine by us. Maybe you want a designed
                        cover and a launch plan on top of it, and we can include those. Our professional ebook
                        writing services run from short lead magnets up to full-length books, and you can start
                        small and add more as your plans grow. If you're after an ebook writer for hire who respects
                        your budget, start by telling us your plans. We'll put a package together around them. What
                        it includes gets spelled out before you commit.</p>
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
</section>
<!-- THE Ultimate End -->
<!-- CTA Start -->
<section class="cta-bg" data-aos="zoom-in-down" data-aos-duration="3000">
    <div class="container">
        <div class="row">
            <div class="cta-text text-center">
                <h2>Ready to Turn Your Idea Into an eBook?</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Got something to say? Tell us. Our experts know very well how to express themselves through
                    words. Here you can find a writer who can let your book shine.</p>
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
<!-- Process We Follow Start -->
<section class="processwe-bg">
    <div class="container">
        <div class="row">
            <div class="main-heading col-md-12 text-center py-3 col-md-9 mx-auto">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Professional eBook Writing Services That Put You First</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>At Bookora Publishing, quality and client satisfaction come first. Here is what sets us apart if
                    you want the best eBook writing services. We stay with the project the whole way, up to the
                    finished file.</p>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>01</h2>
                    <h4>Experience</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Our ghostwriters have written for business leaders, coaches and first-time authors, across plenty of industries. Not much surprises them anymore. You'll field fewer questions, things move faster, and the manuscript reads like a seasoned author's. That's 700+ books so far, over more than ten years.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>02</h2>
                    <h4>Ready to Help</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Wondering where your project stands is no fun, so don't worry. We stay available to let you know how things are going. Whether you’re going to contact us via call, chat or email, our team will respond to share progress. Looking for an answer to any query or wanting to make any change? Go on. A real person is ready to help.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>03</h2>
                    <h4>Unlimited Revisions</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>The ebook isn't done until you love it. Want the tone changed? The structure? The content? Don’t hesitate! Just ask as many times as you want. We don't refuse any revision until you're completely satisfied.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>04</h2>
                    <h4>Research</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Want to produce good content? Solid facts add more to the credibility. Before drafting, our writers dig into your subject first, then your audience and market. Afterward they check the claims that make it into the book. The chapters come out accurate and relevant. They reflect your expertise, and they speak to what your readers care about.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>05</h2>
                    <h4>Ownership</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>We write it. You own it. Full rights stay with you, and the ebook goes out under your own name. We never claim credit. Where and how it's released is your decision.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>06</h2>
                    <h4>Trust</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>Whatever you tell us stays private. Our non-disclosure policy is strict. Your concept, your notes and the manuscript are confidential from the first conversation to the final file. Your project stays between you and our team.</p>
                </div>
            </div>
        </div>
    </div>
</section><!-- Process We Follow End -->
<!-- Ultimate Start -->
<section class="ultimate-bg-2">
    <div class="container">
        <div class="row">
            <div class="col-md-6 my-auto">
                <div class="ultimate-content">
                    <!-- <h5><img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing">Our troupe of diversified songwriters encompasses virtually every genre of music. </h5> -->
                    <h2>An eBook Writer for Hire Across Fiction and Nonfiction</h2>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>An ebook puts you in front of readers directly. Nothing to print, no bookstore shelf to wait for.
                        People download it and pass it on, so it's a good way to build an audience. Our
                        <a href="/non-fiction-writing" class="inline-link">nonfiction writing</a> team can turn your expertise into a
                        practical guide, a lead magnet, a how-to book, or a business ebook. We put the material in an
                        order readers can follow and edit each chapter so it teaches what they came to learn. Where
                        your offer fits, the book can give them a reason to take the next step. Maybe the aim is a
                        bigger email list. Maybe it's a course launch, or getting a lifetime of experience down on
                        paper. Whichever it is, we start with a single reader and a single outcome.
                        <br><br>Fiction deserves the same care. We have a creative team of ghostwriters with expertise
                        in writing ebooks from versatile genre including fantasy, sci-fi, historical fiction, fairy
                        tales and romance. Worlds, characters, pacing: they handle all of it, so readers keep turning
                        pages. The <a href="/fiction-writing" class="inline-link">fiction ghostwriting</a> team can work from a full
                        outline, a few rough scenes or one spark of an idea. When you’re choosing an ebook writer,
                        look for someone who can carry a story from its opening through to the ending. Share the plot
                        and who you’re writing for. We’ll match you with a writer whose style fits the genre. The tone
                        might be playful. It can be dark.
                        <br><br>There are hundreds of titles we've worked on. Many are from fiction and the rest from
                        nonfiction. Clients say the process feels clear and organized. Every project moves forward in
                        a disciplined way, with a team that gives honest feedback. Most importantly, a project manager
                        follows it from initial drafts to the last proof. By the end, you have a manuscript you're
                        glad to publish. Authors and brands already trust us with their ideas. If you're launching
                        your first ebook, or adding another title to a catalog you already have, we're ready. Reach
                        out for the best ebook writing services and a free consultation.
                    </p>
                    <div class="main-banner-btn col-md-11">
                        <div class="service-btn">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
                        </div>
                        <div class="ultimate-btn">
                            <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                                onclick="setButtonURL();"> FREE CONSULTING</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 my-auto">
                <img src="/assets/images/eb-2.webp" class="img-fluid " alt="Bookora Publishing ">
            </div>
        </div>
    </div>
</section>
<!-- Ultimate End -->
<!-- Testimonial Start -->
<x-testimonials
    heading="Hear From the Authors and Brands We Work With"
    :intro="new \Illuminate\Support\HtmlString('Clients describe working with our writers, editors and project managers in these <a href=\'/testimonials\' class=\'inline-link\'>testimonials</a>.')"></x-testimonials><!-- Testimonial End -->
<!-- How Does It Work Start -->
<section class="howdoes-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto howdoes-header text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Best eBook Writing Services: From First Brief to Final Book</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Bookora Publishing takes care of the ebook from the first conversation through launch. The people
                    who write, edit, design, and market it work together, so you have one team to deal with. You see
                    what’s been done at each stage and approve it before the team starts the next one. Here’s what
                    you’ll review along the way.</p>
            </div>
            <div class="col-md-6 pt-5">
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="1000"><span>1</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3 data-aos="fade-right">Briefing</h3>
                        <p>What should the ebook help readers do, and how do you want it to sound? Send us your topic, intended audience, and goals. Your project manager will read the brief, follow up on anything that needs clarification, and explain the next step before writing starts. You can take questions to that same person throughout the project.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="2000"><span>2</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Selection and Research</h3>
                        <p>We use your brief and preferences to choose a writer with relevant experience. The writer spends time on the subject and works out what the intended reader already knows and what they need explained. We then provide a detailed chapter outline for your approval. We begin drafting after you approve the outline.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="3000"><span>3</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>First Chapter Approval</h3>
                        <p>You’ll see the first chapter early enough to judge the voice and style, and to tell us if the subject needs more or less detail. Something off? Say so and we adjust straight away. Once you approve it, we write the rest of the book in that voice.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="4000"><span>4</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Editing and Proofreading</h3>
                        <p>As writers are done with their work, then comes editing. Our <a href="/book-editing" class="inline-link">book editing</a> team reads the whole manuscript, looking at the order of the chapters and how one section leads into the next. They also correct grammar and smooth out sentences that interrupt the flow. You can ask for further revisions until you’re satisfied with each page.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="5000"><span>5</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Formatting</h3>
                        <p>If you find the manuscript well, we move forward with formatting. We ensure it meets all publishing standards for readers and online stores. We create a custom <a href="/book-cover-design" class="inline-link">cover design</a> that suits the genre and reflects your brand. We choose the type and set the layout so the finished ebook looks professional.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="6000"><span>6</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Publishing and Marketing</h3>
                        <p>Once you’ve given final approval, we help you release the ebook on your chosen platforms. A marketing plan built around your goals comes with it. Then the book can find the readers, subscribers and customers you're after.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 my-auto">
                <div class="howdoes-contact text-center">
                    <div class="col-md-9 mx-auto py-3">
                        <h3>Start Your eBook With a Free Conversation</h3>
                        <p>Bookora Publishing is an internationally recognized ghostwriting, editing and publishing
                            agency. Contact us for the best ebook writing services and a free consultation.</p>
                    </div>
                    <form action='/submitform' id="faram" method='POST'
                        onSubmit='javascript:document.charset="UTF-8"; return checkMandatory51982510000004090015()'
                        accept-charset='UTF-8'>
                        @csrf
                        <input type='text' style='display:none;' name='xnQsjsdp'
                            value='c114f108b6132a6acda81eadefc2343139be04c25c14ab66497e9a5b865b1ea7'></input>
                        <input type='hidden' name='zc_gad' id='zc_gad' value=''></input>
                        <input type='text' style='display:none;' name='xmIwtLD'
                            value='0b7768710c0eb39568af1b50c60e1104fd9861a51b206ee6a74f77bf69e79e17'></input>
                        <input type='text' style='display:none;' name='actionType' value='TGVhZHM='></input>
                        <input type='text' style='display:none;' name='returnURL' value=''> </input>

                        <input type='text' style='display:none;' name="Country" id="Country" value='---'> </input>
                        <input type='text' style='display:none;' name="state" value='---'> </input>
                        <input type='text' style='display:none;' name="City" id="City" value='---'> </input>
                        <input type='text' style='display:none;' name="Zip Code" id="Zip_Code" value='---'> </input>
                        <!--<input type='text' style='display:none;' name="lat" id="lat" value=''> </input>-->
                        <!--<input type='text' style='display:none;' name="lng" id="lng" value=''> </input>-->
                        <input type='text' style='display:none;' name="Street" id="Street" value='---'> </input>
                        <div class="form-floating mb-3">
                            <input type="text" name="firstName" class="form-control" id="floatingInput"
                                placeholder="Name" required>
                            <label for="floatingInput">Name</label>
                            <input type="hidden" class="form-control" name="c_pkg" placeholder="Title"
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
                        <script>
                            function validateEmail51982510000004090015() {
                                var form = document.forms['WebToLeads51982510000004090015'];
                                var emailFld = form.querySelectorAll('[ftype=email]');
                                var i;
                                for (i = 0; i < emailFld.length; i++) {
                                    var emailVal = emailFld[i].value;
                                    if ((emailVal.replace(/^\s+|\s+$/g, '')).length != 0) {
                                        var atpos = emailVal.indexOf('@');
                                        var dotpos = emailVal.lastIndexOf('.');
                                        if (atpos < 1 || dotpos < atpos + 2 || dotpos + 2 >= emailVal.length) {
                                            alert('Please enter a valid email address. ');
                                            emailFld[i].focus();
                                            return false;
                                        }
                                    }
                                }
                                return true;
                            }

                            function checkMandatory51982510000004090015() {
                                var mndFileds = new Array('Last Name');
                                var fldLangVal = new Array('Last\x20Name');
                                for (i = 0; i < mndFileds.length; i++) {
                                    var fieldObj = document.forms['WebToLeads51982510000004090015'][mndFileds[i]];
                                    if (fieldObj) {
                                        if (((fieldObj.value).replace(/^\s+|\s+$/g, '')).length == 0) {
                                            if (fieldObj.type == 'file') {
                                                alert('Please select a file to upload.');
                                                fieldObj.focus();
                                                return false;
                                            }
                                            alert(fldLangVal[i] + ' cannot be empty.');
                                            fieldObj.focus();
                                            return false;
                                        } else if (fieldObj.nodeName == 'SELECT') {
                                            if (fieldObj.options[fieldObj.selectedIndex].value == '-None-') {
                                                alert(fldLangVal[i] + ' cannot be none.');
                                                fieldObj.focus();
                                                return false;
                                            }
                                        } else if (fieldObj.type == 'checkbox') {
                                            if (fieldObj.checked == false) {
                                                alert('Please accept  ' + fldLangVal[i]);
                                                fieldObj.focus();
                                                return false;
                                            }
                                        }
                                        try {
                                            if (fieldObj.name == 'Last Name') {
                                                name = fieldObj.value;
                                            }
                                        } catch (e) { }
                                    }
                                }
                                if (!validateEmail51982510000004090015()) { return false; }
                                document.querySelector('.crmWebToEntityForm .formsubmit').setAttribute('disabled', true);
                            }

                            function tooltipShow5198251000000409001(el) {
                                var tooltip = el.nextElementSibling;
                                var tooltipDisplay = tooltip.style.display;
                                if (tooltipDisplay == 'none') {
                                    var allTooltip = document.getElementsByClassName('zcwf_tooltip_over');
                                    for (i = 0; i < allTooltip.length; i++) {
                                        allTooltip[i].style.display = 'none';
                                    }
                                    tooltip.style.display = 'block';
                                } else {
                                    tooltip.style.display = 'none';
                                }
                            }
                        </script>

                    </form>
                    <!--</form>-->
                </div>
            </div>
        </div>
    </div>
</section><!-- How Does It Work End -->
<!-- Footer Start -->


@endsection