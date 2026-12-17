@extends('components.layout')

@section('title') {{'Action and Adventure Writing Services | Bookora Publishing'}} @endsection
@section('description'){{'Turn your idea into a manuscript with Bookora Publishing’s action and adventure writing services for stories and novels. Request a quote for your project.'}}@endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/action-and-adventure" />
<meta name="title" content="Action and Adventure Writing Services | Bookora Publishing">
<meta name="keywords" content="Action & Adventure">
<style>
    /* Action and Adventure page: layout support for the longer content */
    .banner-content .main-banner-btn,
    .ultimate-content .main-banner-btn {
        padding: 0 !important;
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 14px;
    }
    .banner-content .main-banner-btn a,
    .ultimate-content .main-banner-btn a {
        display: inline-block;
        white-space: nowrap;
        margin: 0;
    }
    .ultimate-content h3.sub-heading {
        font-size: 24px;
        font-weight: 700;
        color: #17154c;
        padding: 20px 0 8px;
    }
    .howdoes-contact h2 {
        font-size: 35px;
        font-weight: 700;
        color: #17154c;
        padding: 0 0 10px;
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
    .process-cart h3 { font-size: 25px; color: #000; font-weight: 700; }
    @media (max-width: 991.98px) {
        .ultimate-content h3.sub-heading { font-size: 21px; }
        .howdoes-contact h2 { font-size: 28px; }
        .cta-bg .cta-text h2,
        .cta-bg .cta-text p { max-width: 52vw; }
    }
    @media (max-width: 576px) {
        .cta-bg .cta-text h2,
        .cta-bg .cta-text p { max-width: none; }
    }
</style>
@endsection

@section('content')


<!-- Main Header Start -->
<section class="main-banner-bg" style="background-image: url(assets/images/banner/action.webp);">
    <div class="container">
        <div class="row">
            <div class="col-md-6 my-auto">
                <div class="banner-content">
                    <h5 data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg"
                            class="img-fluid px-2" alt="Bookora Publishing">Action & Adventure</h5>
                    <h1>Action and Adventure Writing Services</h1>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>You have a story in mind. It might start with a rescue, a dangerous crossing, or a character who takes one risk too many. Bookora Publishing’s action and adventure writing services help you turn that idea, outline, or partial draft into a manuscript. We develop the plot, build the tension, and write in a voice that fits your story. Use Request Quote to tell us what you’re working on.</p>

                    <div class="main-banner-btn ">
                        <div class="contact-btn">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> REQUEST QUOTE</a>
                        </div>
                        <div class="service-btn">
                            <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self"
                                onclick="setButtonURL();"> LIVE CHAT</a>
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
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Adventure Book Writing Services Built Around Your Idea</h2>
                <br>
                <p>Bring us the pieces you already have. That could be a few pages, a map of the world, or a scene you know belongs near the end. We start by working out who your main character is, what they want, and what they stand to lose.</p>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
            </div>
            <div class="col-md-6 ultimate-main-img my-auto">
                <img src="/assets/images/action-1.webp" class="img-fluid" alt="Bookora Publishing">
            </div>
            <div class="col-md-6 my-auto">
                <div class="exceptional-content">
                    <p>An outline shows you how those moments fit together before the draft takes shape. Say your protagonist has to lead a group out of a valley before the river rises. A washed-out bridge can force them to take a longer route and decide whom to trust along the way. That one setback can move the plot and reveal something about the people in it.</p>
                    <p>Our action novel writing services help you carry that momentum across a full book. In a chase, readers need to know where the characters are headed and why getting there matters. Across several chapters, the outcome of one scene should shape the next. A narrow escape can cost your protagonist an ally or force them to take on a problem they had hoped to leave behind.</p>
                    <p>We look at where to pick up the pace and where to give readers room to absorb a choice or a loss. If a scene is hard to follow, we look at whose point of view it uses, where the action happens, and which details the reader needs at that moment. Explore our <a href="/novel-writing" class="inline-link">novel writing services</a> if you’re planning a full-length manuscript.</p>
                    <p>With our adventure story writing services, we build around a tighter goal. A messenger trying to reach an island before the last ferry leaves may need only a few setbacks and one hard choice under pressure. Each scene earns its place by bringing the character closer to the goal or making it harder to reach. We shape the ending around what the character does when time runs out.</p>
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
</section>
<!-- THE Ultimate End -->
<!-- CTA Start -->
<section class="cta-bg" data-aos="zoom-in-down" data-aos-duration="3000">
    <div class="container">
        <div class="row">
            <div class="cta-text text-center">
                <h2>Have an Action or Adventure Story in Mind?</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Tell us what happens in your story and how far along you are. We’ll talk through how our action and adventure writing services can help. Start a live chat, give us a call, or select Get Started.</p>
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
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">What Our Action Fiction Writing Services Include</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>You should know who will work on your story, where to give feedback, and what happens to the finished manuscript. We talk through those details with you early so you can decide how hands-on you want to be.</p>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>01</h2>
                    <h3>Experience</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>We match you with a writer who understands how to pace action and keep characters believable under pressure. Your writer can show you why an escape feels too easy, where a scene should move faster, or when readers need a quiet moment.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>02</h2>
                    <h3>Availability</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>You can ask questions and share feedback as the project moves forward. If a chapter changes your mind about a character, bring it up at the next review. We’ll explain what the change would mean for the rest of the draft.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>03</h2>
                    <h3>Unlimited Revisions</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>We agree on the scope of revisions before writing begins. You can flag issues with tone, pacing, dialogue, or continuity during review. If your feedback calls for a bigger change, such as adding a new viewpoint, we’ll explain how it affects the project scope.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>04</h2>
                    <h3>Research</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>We research details that help readers believe the story. A scene set in a historic port may depend on how people travel, where the docks sit, or what a character could see from a warehouse roof. Those details help the setting stay consistent from scene to scene.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>05</h2>
                    <h3>Ownership</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>You retain ownership of the manuscript and can use your own byline under your project agreement. We’ll walk through the ownership and credit terms with you before work begins, so you know how they apply when you’re ready to publish or share the finished work.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>06</h2>
                    <h3>Trust</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp"
                        alt="Bookora Publishing">
                    <p>We treat the notes, outlines, and manuscript pages you share as confidential under our non-disclosure policy. You can tell us which parts of the project are especially sensitive and ask how we handle working drafts. We’ll review the confidentiality terms with you before you begin.</p>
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
                    <h2>Adventure Writers for Hire Who Build Tension</h2>
                    <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                    <p>The right writer for your project depends on the book you want readers to experience. A fast-moving urban adventure calls for a different voice than an expedition story told by someone who’s never left home. We match you with professional adventure writers based on your genre, audience, and the tone you want on the page.</p>
                    <p>You can share a few pages of your own writing, explain what you like about a book’s pace, or tell us who you picture reading yours. If you already have an outline, we’ll ask which scenes and character choices are important to keep. Our <a href="/fiction-writing" class="inline-link">fiction ghostwriting</a> team can also help you decide how to handle point of view and how much of the story to reveal early.</p>
                    <p>Our adventure novel writing services help you turn a quest or survival premise into a book that keeps moving after the opening chapters. Your character might set out to find a missing person or lead a group home after an expedition goes wrong. A goal like that gives readers a reason to follow the journey. The decisions along the way give them a reason to care how it ends.</p>
                    <p>Each setback can shift the plan. Supplies run low, a guide turns back, or a discovery changes what the group thinks it’s looking for. We use those moments to bring out disagreements, test loyalties, and give the protagonist choices that matter later in the book. That helps the middle chapters build toward the ending you have in mind.</p>
                    <p>With our action story writing services, we pay close attention to what the reader can follow in the moment. Imagine a rescue where the person calling for help suddenly goes quiet. A clear sense of distance, sound, and time can make the next decision feel urgent. We shape each beat around what the character notices, how they respond, and what their response costs. For a standalone piece, our <a href="/story-writing" class="inline-link">story writing services</a> can help you develop it around one central conflict.</p>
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
                <img src="/assets/images/action-2.webp" class="img-fluid " alt="Bookora Publishing ">
            </div>
        </div>
    </div>
</section>
<!-- Ultimate End -->
<x-testimonials heading="What Our Clients Say About Us" :intro="new \Illuminate\Support\HtmlString('Read our <a href=\'/testimonials\' class=\'inline-link\'>client testimonials</a> to hear how authors describe working with Bookora Publishing, from early drafts to the steps they took toward publication.')"></x-testimonials>
<!-- How Does It Work Start -->
<section class="howdoes-bg">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto howdoes-header text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">How We Write Your Action or Adventure Book</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Our adventure ghostwriting services give you a say in how the book takes shape. You’ll discuss the outline with us, review the opening chapter, and share feedback as the draft develops. We’ll talk through the length, the research involved, and your review schedule when we put together your quote.</p>
            </div>
            <div class="col-md-6 pt-5">
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="1000"><span>1</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3 data-aos="fade-right">Briefing</h3>
                        <p>Tell us what your story is about, who you’re writing for, and how you want the book to feel. Send any notes, sample scenes, or chapters you have. We’ll use them to discuss the target length, what help you need, and where to begin.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="2000"><span>2</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Selection and Research</h3>
                        <p>We match you with a writer who fits your project. Your writer researches the setting and develops an outline around your characters, their goals, and the main turning points. You’ll have a chance to weigh in before the story moves into the first chapter.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="3000"><span>3</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>First Chapter Approval</h3>
                        <p>Read the opening chapter and see how the voice, pace, and point of view feel on the page. Tell us where the story sounds right and where you want a change. Your feedback gives the writer a clear direction to carry through the full draft.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="4000"><span>4</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Editing and Proofreading</h3>
                        <p>We review your feedback and check how the draft holds together. That may mean catching a shift in the timeline or making a character’s choice clearer. Our <a href="/book-editing" class="inline-link">book editing</a> team can also proofread the manuscript for errors in spelling, punctuation, and grammar.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="5000"><span>5</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Formatting</h3>
                        <p>Once you approve the manuscript, we can prepare it for the format you’ve chosen. We’ll discuss details such as chapter headings, scene breaks, and how the pages should read in print or on a screen. If your project includes <a href="/book-cover-design" class="inline-link">cover design</a>, we’ll coordinate that stage with you.</p>
                    </div>
                </div>
                <div class="howdoes-disc row">
                    <div class="col-md-2 howdoes-disc-num" data-aos="fade-right" data-aos-duration="6000"><span>6</span>
                    </div>
                    <div class="col howdoes-disc-content">
                        <h3>Publishing and Marketing</h3>
                        <p>If you want help publishing the book, we’ll discuss the formats and platforms you’re considering. We can also talk through marketing options for the readers you want to reach. Your quote will set out the services you’ve chosen and what you’ll need to provide.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 my-auto">
                <div class="howdoes-contact text-center">
                    <div class="col-md-9 mx-auto py-3">
                        <h2>Tell Us About Your Story</h2>
                        <p>Share your premise, any draft material, and what you need from our action and adventure writing services. Select Send Message to request a quote.</p>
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