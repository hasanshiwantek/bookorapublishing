@extends('components.layout')

@section('title') {{'Comic Translation Services | Bookora Publishing'}} @endsection
@section('description'){{'Comic translation services for comics, graphic novels, and manga. Keep character voices, humor, and cultural meaning. Request a quote for your project.'}}@endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/comic-book-translation" />
<meta name="title" content="Comic Translation Services | Bookora Publishing">
<meta name="keywords" content="Comic Book Translation">
<style>
    /* Comic Translation page: layout support for the longer content */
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
    .ultimate-content p strong { color: #17154c; }
    .howdoes-contact h2 {
        font-size: 35px;
        font-weight: 700;
        color: #17154c;
        padding: 0 0 10px;
    }
    .processwe-bg .row > [class*="col-"]:not(.main-heading) { display: flex; }
    .processwe-bg .process-cart { height: auto !important; width: 100%; }
    .process-cart h3 { font-size: 25px; color: #000; font-weight: 700; }
    .howdoes-disc p { height: auto !important; overflow: visible !important; }
    /* CTA banner (Explore Languages): centre the background so the book images stay at the
       edges when the banner grows taller, and set the longer copy in readable sentence case */
    .cta-bg { background-position: center center; background-color: #001d4c; }
    .cta-bg .cta-text { max-width: 820px; margin: 0 auto; padding: 100px 15px 70px; }
    .cta-bg .cta-text h2 { font-size: 35px; line-height: 1.3; margin-bottom: 0; }
    .cta-bg .cta-text img { padding-top: 18px !important; padding-bottom: 22px !important; }
    .cta-bg .cta-text p {
        text-transform: none;
        font-size: 17px;
        line-height: 1.75;
        color: rgba(255, 255, 255, 0.9);
        margin: 0 0 14px;
    }
    .cta-bg .cta-btn {
        padding: 0 !important;
        margin: 34px 0 0;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    .cta-bg .cta-btn a { white-space: nowrap; }
    /* What your project includes */
    .comic-includes { padding: 80px 0; background: #fff; }
    .comic-includes .comic-includes-text p { margin-bottom: 15px; }
    .comic-includes .comic-includes-text ul { margin: 0 0 20px; padding-left: 22px; }
    .comic-includes .comic-includes-text li { margin-bottom: 8px; }
    .comic-includes .comic-includes-text li::marker { color: #f89838; }
    /* Why choose */
    .comic-why .comic-why-btn { display: flex; justify-content: center; padding-top: 30px; }
    .comic-why .comic-why-btn a { white-space: nowrap; }
    /* FAQ */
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
        .howdoes-contact h2 { font-size: 28px; }
        .cta-bg .cta-text { padding: 80px 15px 60px; }
        .cta-bg .cta-text h2 { font-size: 28px; }
    }
    @media (max-width: 576px) {
        .cta-bg .cta-text { padding: 60px 15px 50px; }
        .cta-bg .cta-text h2 { font-size: 24px; }
        .cta-bg .cta-text p { font-size: 16px; }
        .comic-includes, .faq-bg { padding: 50px 0; }
        .faq-bg .accordion-button { font-size: 17px; padding: 16px 18px; }
    }
</style>
@endsection

@section('content')


<!-- Main Header Start -->
<section class="main-banner-bg" style="background-image: url(assets/images/banner/comic-book-trans.webp);">
	<div class="container">
		<div class="row">
			<div class="col-md-6  my-auto">
				<div class="banner-content">
					<h5  data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing">Comic Book Translation</h5>
					<h1>Comic Translation Services That Bring Your Stories to New Readers</h1>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>Your characters have something to say. Help readers experience their stories in another language with comic translation services from Bookora Publishing.</p>
					<p>Every word shapes how a comic reads, whether it’s a brief exchange between characters or a caption that builds the world around them. A successful translation carries that meaning forward while respecting the artwork, pacing, and personality of your original.</p>
					<p>Whether you’re planning an international edition of a standalone comic or exploring translation for a continuing series, tell us about your project, audience, and publishing goals.</p>
					<div class="main-banner-btn ">
	<div class="contact-btn">
		<a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> REQUEST A TRANSLATION QUOTE</a>
	</div>
	<div class="service-btn">
	    <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self" onclick="setButtonURL();"> LIVE CHAT</a>
	</div>
</div>							<div class="trust-pilots-link">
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
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Comic Book Translation That Preserves Your Creative Voice</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>A comic tells its story through words and images working together. Sarcasm, a whispered warning, and a dramatic reveal all need to fit what is happening in the panel. Each also has to sound like something that character would say.</p>
			</div>
			<div class="col-md-6  ultimate-main-img my-auto">
				<img src="/assets/images/comics-1.webp" class="img-fluid" alt="Bookora Publishing">
			</div>
			<div class="col-md-6 my-auto">
				<div class="exceptional-content">
					<p>Dialogue tells readers how characters relate to one another. Captions must support the action, and names and recurring expressions must stay consistent. The translator needs to account for all of this in each sentence.</p>
					<p>Text can take up more space after translation. Concise wording helps keep it readable. When you brief Bookora Publishing, start with your story and who you’re writing for.</p>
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
				<h2>Explore Languages for Your Comic Translation Project</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>Bookora Publishing welcomes inquiries about comic translation involving French, Spanish, and Arabic. Share your source language and requested target language so we can confirm the available language pair and project scope.</p>
					<p>Tell us where your readers are based, too. A Spanish edition intended for readers in Spain may call for different vocabulary from an edition aimed at a particular Latin American market.</p>
					<p>For Arabic projects, language choices, text direction, and page-layout requirements should be discussed together. For every language, the intended audience helps guide decisions about tone, terminology, and readability.</p>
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
                <h2  data-aos="zoom-in-up" data-aos-duration="1000">Translation Support for Comics, Graphic Novels, and Manga</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Different formats bring different storytelling demands. Tell us what you’re creating so we can discuss the language expertise and scope your project requires.</p>
			</div>
            <div class="col-md-4">
                <div class="process-cart">
                    <h3>Comic Book Translation</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>A single issue can introduce a world, develop a conflict, and end on a cliffhanger within a few pages. Translation needs to respect that pace.</p>
                    <p>The brief for a standalone comic or a series should describe how the characters speak. It should also identify recurring terms and catchphrases, along with references to events that happened earlier. Existing issues, character notes, and series glossaries can help establish continuity from the beginning.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <h3>Graphic Novel Translation</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Longer narratives give readers time to recognize each character’s voice and become familiar with the world around them.</p>
                    <p>Graphic novel translation calls for consistency across chapters, changes in perspective, and emotional developments. Share the complete work where possible, along with any background material that explains invented terms, character histories, or important narrative choices.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <h3>Manga Translation Services</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Manga projects may involve decisions about honorifics, culturally specific expressions, sound effects, and text that appears within the artwork.</p>
                    <p>For manga translation services, send a few sample pages and tell us the source and target languages. Let us know who the edition is for.</p>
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
					<h2>Comic Localization Services for Your Intended Readers</h2>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>A word-for-word translation can miss what an expression means. Wordplay might be the whole point of a joke. A nickname can tell readers something about a relationship that would otherwise be lost in another language.</p>
					<p>Comic localization services consider what those expressions mean in the story. The goal is to help readers understand them while keeping the setting, the story’s identity, and the effect you intended.</p>
					<p>The localization brief can set out how to handle the following:</p>
					<p><strong>Humor and wordplay:</strong> What makes the joke work, and how that effect might be recreated in translation.</p>
					<p><strong>Idioms and slang:</strong> Choose expressions the character would use and that sound natural to the intended readers.</p>
					<p><strong>Cultural references:</strong> Decide what to leave unchanged, what to adapt, and what to explain.</p>
					<p><strong>Sound effects:</strong> Choose whether to keep the original effects in the artwork, translate them, or add explanatory notes.</p>
					<p><strong>Names and honorifics:</strong> How you want names spelled, and which titles and forms of address to use.</p>
					<p>Some creators prefer extensive adaptation; others want to preserve more of the original language and culture. Establishing that preference early gives the project a clear direction.</p>
            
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
				<img src="/assets/images/comics-2.webp" class="img-fluid " alt="Bookora Publishing ">
			</div>
		</div>
	</div>
</section>
<!-- Ultimate End -->
<!-- Testimonial Start -->
<!-- Project Includes Start -->
<section class="comic-includes">
    <div class="container">
        <div class="row">
            <div class="main-heading col-md-12 text-center py-3">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">What Your Comic Translation Project Includes</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
            </div>
            <div class="col-lg-9 mx-auto comic-includes-text">
                <p>The work may include dialogue and narration, as well as captions, chapter titles, character introductions, and any other text in the comic. If you also need the cover copy, promotional descriptions, or supplementary pages translated, identify those at the same time.</p>
                <p>The project proposal should define:</p>
                <ul>
                    <li>Which text and pages are included.</li>
                    <li>How recurring terminology and character names will be handled.</li>
                    <li>The language-review and feedback stages.</li>
                    <li>The number and scope of revisions.</li>
                    <li>The final delivery formats.</li>
                </ul>
                <p>Tell us whether you need translated text only or also require lettering, typesetting, sound-effect treatment, or artwork adjustments. We’ll confirm which requirements can be accommodated before the work begins.</p>
            </div>
        </div>
    </div>
</section><!-- Project Includes End -->
<!-- Why Choose Start -->
<section class="processwe-bg comic-why">
    <div class="container">
        <div class="row">
            <div class="main-heading col-md-12 text-center py-3 col-md-9 mx-auto">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Why Choose Bookora Publishing for Comic Translation?</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Your translation project should begin with a clear conversation about the story, the audience, and the result you need.</p>
                <p>At Bookora Publishing, bring your creative priorities into that conversation—from a character’s distinctive speech to terminology that needs to remain consistent across a series.</p>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <h3>A Brief Built Around Your Story</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Share the details that make your work recognizable. Character profiles and earlier editions provide useful background. Glossaries and style preferences also help establish what the translation needs to follow.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <h3>Know What Your Project Includes</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Before agreeing to the work, discuss what you’ll receive and when. Confirm the feedback stages and any production work you need. Knowing what is included helps you plan the next stage of publication.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <h3>Attention to the Complete Reading Experience</h3>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>A translated line needs to work with the illustration beside it. Your project discussion should consider meaning, voice, visual context, and space together.</p>
                </div>
            </div>
            <div class="col-md-12 comic-why-btn">
                <div class="service-btn">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> TELL US ABOUT YOUR COMIC</a>
                </div>
            </div>
        </div>
    </div>
</section><!-- Why Choose End -->
<x-testimonials></x-testimonials><!-- Testimonial End -->
<!-- How Does It Work Start -->
<section class="howdoes-bg">
	<div class="container">
		<div class="row">
			<div class="col-md-8 mx-auto howdoes-header text-center">
				<h2 data-aos="zoom-in-up" data-aos-duration="1000">How the Translation Project Proceeds</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
			</div>
			<div class="col-md-6 pt-5">
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="1000"><span>1</span></div>
					<div class="col howdoes-disc-content">
						<h3 data-aos="fade-right">Tell Us About the Comic</h3>
						<p>Give us a short overview of the comic and who it’s for. Tell us which language it’s written in and which language you need it translated into. Add the page count, the files you have, and the deadline you’re hoping to meet.</p>
						<p>A few sample pages show how much text there is and how it works with the artwork. They also help identify any production work the project may need.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="2000"><span>2</span></div>
					<div class="col howdoes-disc-content">
						<h3>Confirm the Work to Be Done</h3>
						<p>Agree on the text to translate and the localization approach. Set out what you’ll receive, when reviews will happen, and the revision terms.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="3000"><span>3</span></div>
					<div class="col howdoes-disc-content">
						<h3>Read the Words Alongside the Artwork</h3>
						<p>The artwork helps explain the dialogue and narration. A gesture or facial expression can affect how a line is understood. Changes of scene and relationships between characters also help establish its meaning and how it should read.</p>
						<p>Reference material gives the translator something to check when the same choice comes up later in the comic.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="4000"><span>4</span></div>
					<div class="col howdoes-disc-content">
						<h3>Review the Wording and Accuracy</h3>
						<p>The agreed review looks at whether the translation is accurate and clear, and whether the dialogue reads well. Names and terminology are checked for consistency. If your project includes a page-layout review, that should also check how the text reads in the panels.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="5000"><span>5</span></div>
					<div class="col howdoes-disc-content">
						<h3>Review the Draft at the Agreed Stages</h3>
						<p>Read the translation at the stages we’ve agreed on and send your comments. Notes about the characters can help resolve questions. If a line is deliberately ambiguous, explaining that choice can also guide revisions.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="6000"><span>6</span></div>
					<div class="col howdoes-disc-content">
						<h3>Receive Your Approved Files</h3>
						<p>The final materials are delivered in the formats agreed for your project. Any additional production or publishing support should follow the scope established for your project.</p>
					</div>
				</div>
			</div>
			<div class="col-md-6 my-auto">
				<div class="howdoes-contact text-center">
					<div class="col-md-9 mx-auto py-3">
						<h2>Talk to Us About Translating Your Comic</h2>
						<p>Help new readers get to know your characters and the world they live in as they follow the story.</p>
						<p>Share your comic, graphic novel, or manga project with Bookora Publishing. Tell us which language you need, who you’re creating for, and what you want the translated edition to achieve.</p>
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
<!-- FAQ Start -->
<section class="faq-bg">
    <div class="container">
        <div class="row">
            <div class="main-heading col-md-12 text-center py-3">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Frequently Asked Questions</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
            </div>
            <div class="col-md-12">
                <div class="accordion" id="comicFaq">
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer1" aria-expanded="false" aria-controls="faqAnswer1">Can you translate my comic into French, Spanish, or Arabic?</button>
                        </h3>
                        <div id="faqAnswer1" class="accordion-collapse collapse" aria-labelledby="faqHeading1" data-bs-parent="#comicFaq">
                            <div class="accordion-body"><p>Get in touch about French, Spanish, or Arabic translation. Tell us which language your comic is written in and which language you need so we can check availability for that pair.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer2" aria-expanded="false" aria-controls="faqAnswer2">Can I ask about manga translation services?</button>
                        </h3>
                        <div id="faqAnswer2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#comicFaq">
                            <div class="accordion-body"><p>Send a few manga pages and tell us the source and target languages, along with your audience requirements. We’ll look at the project and confirm whether the translation and production support you need are available.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer3" aria-expanded="false" aria-controls="faqAnswer3">What matters when choosing a graphic novel translator?</button>
                        </h3>
                        <div id="faqAnswer3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#comicFaq">
                            <div class="accordion-body"><p>The brief for choosing a graphic novel translator should account for the languages involved, the genre, and who will read the book. The way the story is told matters, too. Ask about experience relevant to your work and whether any sample-review options are available.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer4" aria-expanded="false" aria-controls="faqAnswer4">How do you approach humor, character voices, and cultural references?</button>
                        </h3>
                        <div id="faqAnswer4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#comicFaq">
                            <div class="accordion-body"><p>These should be central considerations in the translation brief. Some expressions have close equivalents; others require a creative decision. Character notes and feedback help guide choices where several interpretations are possible.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer5" aria-expanded="false" aria-controls="faqAnswer5">Are lettering and typesetting included?</button>
                        </h3>
                        <div id="faqAnswer5" class="accordion-collapse collapse" aria-labelledby="faqHeading5" data-bs-parent="#comicFaq">
                            <div class="accordion-body"><p>Inclusion depends on the agreed scope. Tell us whether you want the translated text on its own, pages with the lettering in place, or files prepared for a specific publishing format. The quote should spell out which production tasks it covers.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading6">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer6" aria-expanded="false" aria-controls="faqAnswer6">What should I send for the initial assessment?</button>
                        </h3>
                        <div id="faqAnswer6" class="accordion-collapse collapse" aria-labelledby="faqHeading6" data-bs-parent="#comicFaq">
                            <div class="accordion-body"><p>Send the files you already have, with a few sample pages. A script or readable page files can help with the assessment; editable artwork may be useful too. Character notes and a terminology list may also help. The required file formats can be confirmed when we agree on the work.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading7">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer7" aria-expanded="false" aria-controls="faqAnswer7">How should I arrange feedback and revisions?</button>
                        </h3>
                        <div id="faqAnswer7" class="accordion-collapse collapse" aria-labelledby="faqHeading7" data-bs-parent="#comicFaq">
                            <div class="accordion-body"><p>Before work begins, settle the revision terms and the points at which you’ll review the translation. This helps clarify how creative decisions will be handled and what to expect for delivery.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!-- FAQ End -->
<!-- Footer Start -->


@endsection