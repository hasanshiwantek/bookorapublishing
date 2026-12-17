@extends('components.layout')

@section('title') {{'Bookora Publishing’s Arabic Translation Services for Books'}} @endsection
@section('description'){{'Want your book to reach Arabic readers? Bookora Publishing offers Arabic translation services. Share your manuscript and request a project quote today.'}}@endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/arabic-translation" />
<meta name="title" content="Bookora Publishing’s Arabic Translation Services for Books">
<meta name="keywords" content="english to arabic translation services, arabic translation services, Arabic Translation,">
<style>
    /* Arabic Translation page: layout support for the longer content */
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
<section class="main-banner-bg" style="background-image: url(assets/images/banner/arabic.webp);">
	<div class="container">
		<div class="row">
			<div class="col-md-6  my-auto">
				<div class="banner-content">
					<h5  data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing">Arabic Translation</h5>
					<h1>Arabic Translation Services</h1>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>Your book has a voice of its own. When it reaches Arabic readers, the humor, emotion, and ideas should still feel like yours. Bookora Publishing’s Arabic translation services help authors and publishers bring English manuscripts to Arabic readers. We consider your genre, audience, and plans for the edition as we shape the translation. Select Request Quote to tell us about your book and the readers you want to reach.</p>
					<div class="main-banner-btn ">
	<div class="contact-btn">
		<a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> REQUEST QUOTE</a>
	</div>
	<div class="service-btn">
	    <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self" onclick="setButtonURL();"> LIVE CHAT</a>
	</div>
</div>		<div class="trust-pilots-link">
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
					</div>				</div>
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
    <form action='/submitform' method='POST' >
		@csrf
    	 <div class="form-floating mb-3">
            <input type="text" name='firstName'  class="form-control" id="floatingInput" placeholder="Name" onkeypress="return (event.charCode > 64 && 
event.charCode < 91) || (event.charCode > 96 && event.charCode < 123)" required>
            <label for="floatingInput">Name</label>
            <input type="hidden" class="form-control" name="c_pkg" placeholder="Title" value="About us banner header Form">
        </div>
        <div class="form-floating mb-3">
            <input type="email" name="emailAddress" class="form-control" id="floatingInput"  ftype='email'  placeholder="name@example.com" required>
            <label for="floatingInput">Email Address</label>
        </div>
        <div class="form-floating mb-3">
            <input type="text" name="mobileNumber"  class="form-control" id="floatingnumber" placeholder="Number" maxlength="11" minlength="5" onkeypress="return event.charCode>=48 && event.charCode<=57" required>
            <label for="floatingnumber">Number</label>
        </div>
        <div class="form-floating mb-3">
            <textarea class="form-control" name="description" placeholder="Project Details" id="floatingTextarea2" style="height: 80px required"></textarea>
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
</div>			</div>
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
<!-- The Ultimate Start -->
<section class="exceptional-bg">
	<div class="container">
		<div class="row">
           <div class="main-heading col-md-12 text-center">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">English to Arabic Translation Services for Books</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>Start by telling us who will read the book. A novel for readers across several Arabic-speaking countries may call for Modern Standard Arabic in the narration. A story set in Cairo might also raise a question about how characters speak to each other. We’ll discuss whether regional expressions fit your readers and how much of that local flavor you want to carry into the edition.</p>
			</div>
			<div class="col-md-6  ultimate-main-img my-auto">
				<img src="/assets/images/arabic-1.webp" class="img-fluid" alt="Bookora Publishing">
			</div>
			<div class="col-md-6 my-auto">
				<div class="exceptional-content">
					<p>The level of formality matters too. In a practical guide, it can make sense to address readers directly. A historical work may call for a more formal tone. A memoir may change pace and tone as the author moves between childhood memories and adult reflection. Share a few passages that capture the sound of your book. They give us a starting point for decisions that will carry across chapters. For a children’s book, tell us whether it’s meant for independent reading or for an adult to read aloud.</p>
					<p>When choosing an Arabic translation company, share the word count, subject, and format you plan to publish. Tell us if the manuscript contains illustrations with captions, tables, or excerpts that require special treatment. A straightforward manuscript and a heavily illustrated book can call for different preparation and review. We use those details to discuss the work involved and what you want back.</p>
					<p>Send the completed source file once your text is settled. If you use a style sheet, glossary, or preferred spelling for names, include it with your brief. Let us know if you plan to release the translation as a paperback, an ebook, or both. That helps us discuss whether you need translated text for a designer or a separate review of the Arabic layout.</p>
					<p>If you’re still revising the source text, our <a href="/book-editing" class="inline-link">book editing services</a> can help you prepare the manuscript before translation. A settled draft gives everyone a single version to work from and makes review easier. Tell us about any changes you expect to make and flag the passages or terms you’d like to talk through before work begins.</p>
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
counter("count1", 0, 10 , 3000);
 counter("count2", 100, 700, 2500);
 counter("count3", 0, 250, 3000); 
});



</script>		</div>
	</div>
</section>
<!-- THE Ultimate End -->
<!-- CTA Start -->
<section class="cta-bg" data-aos="zoom-in-down" data-aos-duration="3000">
	<div class="container">
		<div class="row">
			<div class="cta-text text-center">
				<h2>Ready to Translate Your Book into Arabic?</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>Planning a book translation into Arabic? Share the source language, word count, intended readers, and deadline. Use Live Chat, call us, or select Get Started to discuss your manuscript and request a quote.</p>
				<div class=" cta-btn pt-3">
					<div class="contact-btn">
						<a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self" onclick="setButtonURL();"> Live Chat</a>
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
                <h2  data-aos="zoom-in-up" data-aos-duration="1000">What Our Professional Arabic Translation Services Cover</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>A clear brief helps you and your translator make choices about voice, terms, and how much context readers need. Here’s what to discuss as you plan the translation and prepare for review.</p>
			</div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>01</h2>
                    <h3>Experience</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>A professional Arabic translator needs to know your genre and both languages. A picture book may depend on rhythm and short sentences. A business book may need precise terms that recur in every chapter. Those details help us match a translator to your manuscript.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>02</h2>
                    <h3>Availability</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Tell us how you’d like to handle questions about meaning or tone. If you’re working with an editor or publisher, name the person who can make decisions. A clear point of contact helps the translator resolve ambiguous passages and carry approved choices into later chapters.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>03</h2>
                    <h3>Translation Revisions</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>We’ll discuss which revisions are included and when to send feedback. You can point us to a passage where the tone or meaning needs another look. If you revise the English text after translation starts, share the changed sections so we can discuss the effect on scope.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>04</h2>
                    <h3>Research</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>A place name, historical reference, or bit of wordplay can need extra context. We’ll ask what the detail means in the book and consider how it will read in Arabic. Your notes can help when a reference has a specific meaning for the characters or setting.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>05</h2>
                    <h3>Translation Rights and Credit</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>We’ll go through the agreement with you to clarify who holds the translation rights and how you can use the Arabic text. Translator credit is part of that discussion. If a publisher is involved, share any instructions for the copyright page or credits. That gives us time to discuss the files and information your publishing team expects to receive.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>06</h2>
                    <h3>Trust</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>We treat unpublished manuscripts and project materials as confidential under our non-disclosure policy. Tell us about any specific handling requirements when you request a quote. We can discuss who needs access to drafts or supporting files and how you want those materials shared during review.</p>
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
					<h2>Arabic Book Translation That Keeps Your Voice</h2>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>In Arabic literary translation, the way a sentence moves can matter as much as the information it carries. A quick line of dialogue may need to stay quick to land a joke. A narrator who leaves something unsaid may need the same room for the reader to infer it. We look at each choice in the context of the scene and the voice you’ve built across the book.</p>
					<p>Idioms deserve the same attention. A phrase a character repeats could signal affection in one chapter and annoyance in another. The translator considers what the phrase does on each occasion and how an Arabic reader is likely to hear it. If its wording matters to a later scene, point that out in your notes so we can preserve the connection.</p>
					<p>For nonfiction, recurring terms help readers connect ideas as they progress through the book. A guide might introduce a concept in an early chapter, use it in a diagram, and return to it in a checklist. Share your glossary or tell us which terms require special care. We can agree on how to handle headings, references, and labels so the edition reads consistently.</p>
					<p>You may also need Arabic document translation services for materials that accompany the book. A retailer description needs to convey what the book is about within the space available. Jacket copy may have to fit a fixed panel, and an author bio may need versions of different lengths. Tell us which materials you want to include so we can confirm the files and scope for your project.</p>
					<p>Where the manuscript and supporting materials share names, titles, or series terms, list those items in the brief. This helps us align how they appear in the book and in the places readers discover it. Have an earlier volume in Arabic? Send it along so we can check the spellings and terms already used in the series. When you request a quote, tell us whether your publisher needs a specific file format or a separate document for each item.</p>
            
					<div class="main-banner-btn col-md-11">
						<div class="service-btn">
							<a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
						</div>
						<div class="ultimate-btn">
							<a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self" onclick="setButtonURL();"> FREE CONSULTING</a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-6 my-auto">
				<img src="/assets/images/arabic-2.webp" class="img-fluid " alt="Bookora Publishing ">
			</div>
		</div>
	</div>
</section>
<!-- Ultimate End -->
<!-- Testimonial Start -->
<x-testimonials heading="Bookora Publishing Client Reviews" :intro="new \Illuminate\Support\HtmlString('Read our <a href=\'/testimonials\' class=\'inline-link\'>client testimonials</a> for accounts from authors who worked with Bookora Publishing. They describe how we kept in touch and what support they received during their projects.')"></x-testimonials><!-- Testimonial End -->
<!-- How Does It Work Start -->
<section class="howdoes-bg">
	<div class="container">
		<div class="row">
			<div class="col-md-8 mx-auto howdoes-header text-center">
				<h2 data-aos="zoom-in-up" data-aos-duration="1000">From Manuscript to Arabic Translation</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>Send your manuscript with a note about who it’s for and when you need the translation back. Before we start, we’ll agree on what to translate and how you’ll review it. The word count, subject, and any layout needs help us prepare a quote and plan the handoff with you.</p>
			</div>
			<div class="col-md-6 pt-5">
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="1000"><span>1</span></div>
					<div class="col howdoes-disc-content">
						<h3 data-aos="fade-right">Share Your Manuscript</h3>
						<p>Send the source file or let us know when it will be ready. Tell us the source language, genre, word count, intended readers, and deadline. Include any style notes or special requirements for passages, captions, or other materials you want us to review.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="2000"><span>2</span></div>
					<div class="col howdoes-disc-content">
						<h3>Choose the Style and Key Terms</h3>
						<p>We’ll talk through which variety of Arabic suits your readers and how formal the writing should sound. Tell us how you prefer to spell names and share any terms your publisher already uses. We can agree on how to record those choices so they guide the translation from chapter to chapter.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="3000"><span>3</span></div>
					<div class="col howdoes-disc-content">
						<h3>Translate the Manuscript</h3>
						<p>The translator works through the agreed text and flags questions that need your input. A line might refer to an earlier scene, or a term might carry a meaning specific to your subject. We’ll share the relevant context so you can make an informed choice.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="4000"><span>4</span></div>
					<div class="col howdoes-disc-content">
						<h3>Review and Revise</h3>
						<p>We’ll explain when you can review the translation and how to send feedback. If a passage needs a change, point to the source and explain the effect you want. The agreed language review and revision rounds help resolve those choices before delivery.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="5000"><span>5</span></div>
					<div class="col howdoes-disc-content">
						<h3>Check the Layout</h3>
						<p>When formatting is in scope, plan for right-to-left text and check how punctuation, numbers, and words in another script appear on the page. If you need layout support, ask which <a href="/book-formatting" class="inline-link">book formatting services</a> can be included for your planned print or ebook edition.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="6000"><span>6</span></div>
					<div class="col howdoes-disc-content">
						<h3>Deliver the Translation Files</h3>
						<p>We’ll confirm the files you’ll receive and what your publisher or designer needs next. If you’re planning a release, ask how our Arabic publishing translation services can support the edition. Our <a href="/book-publishing" class="inline-link">book publishing services</a> team can discuss any additional help you want.</p>
					</div>
				</div>
			</div>
			<div class="col-md-6 my-auto">
				<div class="howdoes-contact text-center">
					<div class="col-md-9 mx-auto py-3">
						<h2>Get a Quote for Arabic Translation</h2>
						<p>Share your source language, word count, intended readers, and deadline. Select Send Message for a quote on our Arabic translation services.</p>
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