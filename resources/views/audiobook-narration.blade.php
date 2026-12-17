@extends('components.layout')

@section('title') {{'Audiobook Narration Services at Bookora Publishing'}} @endsection
@section('description'){{'Bookora Publishing offers audiobook narration services. Discuss voice selection, recording, and editing for your book, then request a project quote.'}}@endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/audiobook-narration" />
<meta name="title" content="Audiobook Narration Services at Bookora Publishing">
<meta name="keywords" content="Audiobook production services, Audiobook conversion services, Audiobook Narration">
<style>
    /* Audiobook Narration page: layout support for the longer content */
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
    .cta-bg .cta-btn { justify-content: center; gap: 24px; }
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
<section class="main-banner-bg" style="background-image: url(assets/images/banner/book-audio.webp);">
	<div class="container">
		<div class="row">
			<div class="col-md-6 my-auto">
				<div class="banner-content">
					<h5  data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing">Audiobook Narration</h5>
					<h1>Audiobook Narration Services That Bring Your Book to Life</h1>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>Your book needs a voice that listeners connect with. Bookora Publishing’s audiobook narration services carry its tone, personality, and purpose into the recording. Whether you’ve written a novel, memoir, or practical guide, we help you find a professional audiobook narrator who suits your work. Share your manuscript and tell us how you want it to sound. From there, we’ll explore voices and narration styles, then plan production around your book and audience.</p>

					<div class="main-banner-btn ">
	<div class="contact-btn">
		<a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> REQUEST A QUOTE</a>
	</div>
	<div class="service-btn">
	    <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self" onclick="setButtonURL();"> LIVE CHAT</a>
	</div>
</div>									<div class="trust-pilots-link">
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
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Audiobook Production Services From Script to Finished Audio</h2>
                <br>
                <p>Your book already has a voice on the page. An audiobook gives that voice pace, expression, and presence. A thoughtful pause can build suspense. A change in emphasis can make an explanation easier to follow. These choices help the writing sound natural aloud. Our audiobook narration services begin with your manuscript, its listeners, and the experience you want to give them.</p>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
			</div>
			<div class="col-md-6 ultimate-main-img my-auto">
				<img src="/assets/images/audio-book-1.webp" class="img-fluid" alt="Bookora Publishing">
			</div>
			<div class="col-md-6 my-auto">
				<div class="exceptional-content">
					<p>Our audiobook creation services follow one plan, covering the choice of narrator through recording, audio editing, and final file preparation. We’ll discuss what your book needs at each stage. For a business guide, the delivery might be steady and confident. A memoir may need warmth and restraint. Character-driven fiction may need a wider performance range. Your goals help shape the approach, while the proposal sets out the included services and deliverables.</p>
					<p>Authors, publishers, and rights holders can come to us with a completed manuscript and an idea of their preferred sound. Before recommending an approach, we’ll ask about your word count, narration format, budget, and release plans. The book’s length, casting, production work, and review needs all affect the price and schedule. If you need <a href="/book-publishing" class="inline-link">book publishing support</a>, we can discuss that as a separate service. You can ask questions about each stage before deciding to proceed.</p>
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
				<h2>Ready to Give Your Book a Voice</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>Tell us about your book, your preferred narration style, and your release plans. We’ll help you explore a suitable approach and identify the details needed for a project quote. Start the conversation with Bookora Publishing about your audiobook.</p>
				<div class=" cta-btn pt-3">
					<div class="service-btn">
						<a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
					</div>
					<div class="contact-btn">
						<a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self" onclick="setButtonURL();"> Live Chat</a>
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
                <h2  data-aos="zoom-in-up" data-aos-duration="1000">What You Get With Our Audiobook Narration Services</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Choosing an audiobook narration company means choosing how your work will sound to listeners. We help you consider the voice, recording quality, review process, and delivery details that matter to your book.</p>
			</div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>01</h2>
                    <h4>A Voice Matched to Your Book</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>The right performance starts with understanding your manuscript. A conversational voice may suit your book; another manuscript may need a more dramatic reading. Your genre and audience help us narrow the choice of audiobook voice actors. Tone and character requirements also guide the decision.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>02</h2>
                    <h4>Recording for Clarity and Consistency</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Listeners should hear every word clearly, with consistent delivery. That’s the focus of our audiobook recording services. We pay attention to recording conditions, pace, and pronunciation so listeners can follow the text, using the direction you’ve agreed throughout.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>03</h2>
                    <h4>Audio Editing and Quality Review</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>A stumble or stray sound can distract a listener. Depending on the agreed work, our audiobook editing services correct mistakes, remove noise, and smooth out rough transitions. We check the recording against your manuscript for missing words or passages that need another take.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>04</h2>
                    <h4>Approval at Defined Stages</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>You’ll have set points to listen and give feedback on the performance. Use those reviews to comment on the voice and pronunciation, or explain where the delivery needs adjusting. The project agreement explains the correction process and which revisions are included. You’ll know when to listen, review, and respond.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>05</h2>
                    <h4>Clearly Defined Audio Deliverables</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Know what you’ll receive before production begins. Your proposal lists the agreed audio files, chapter organization, credits, and other materials. We ask where you plan to release the audiobook so the scope includes the file preparation it needs.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>06</h2>
                    <h4>Clear Communication and Usage Terms</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>We set out the milestones and delivery arrangements, including who provides feedback, so you can follow each stage of the work. Your agreement also records the applicable confidentiality and audio usage terms, giving you a clear basis for planning your audiobook’s release.</p>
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
					<h2>Find an Audiobook Narrator for Hire Who Fits Your Book</h2>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>The narration format shapes how listeners experience your work. Our book voice over services help you explore a single narrator or a cast with distinct voices. Your genre and budget matter, as do the viewpoints and character exchanges in your book. We’ll discuss availability and production needs once you have a format in mind.</p>
					<h3 class="sub-heading">Solo Narration</h3>
					<p>In solo narration, the same person reads the whole book, giving listeners one voice to follow across chapters. For fiction, a change of tone or rhythm can separate characters. Nonfiction tends to need a clear reading that keeps the listener connected. Memoirs, guides, business books, and novels can all work in this format. The narrator’s range and delivery should fit the demands of your manuscript. For books in a series, consider how the same voice could support continuity across titles.</p>
					<h3 class="sub-heading">Duet Narration</h3>
					<p>Duet narration can give assigned characters their own consistent voices across scenes. Each performer speaks the roles agreed for the production, allowing conversations to move between voices. It can work well when relationships and dialogue drive the story. We settle character assignments before recording, including who will read the narrative passages. We also plan how to coordinate the recordings so the performances fit together throughout the book.</p>
					<h3 class="sub-heading">Multicast Narration</h3>
					<p>Several narrators share the book’s chapters, viewpoints, or roles, as agreed in the production plan. Hearing another voice can signal a new perspective, particularly in a story with several central characters. We map out who reads each passage and how the performances connect. Between narrators, pronunciation and pacing need to stay consistent, as do character choices, so the recording holds together when the perspective changes.</p>
					<h3 class="sub-heading">Narration With a Full Cast</h3>
					<p>Each character or role has an assigned performer in a full-cast recording. The performance comes from their interactions. Books with extensive dialogue may benefit from this approach. Casting and coordination become a larger part of the production, so we discuss the scale of your project early. Music and sound effects are separate creative choices. Their availability, permissions, and production costs need to be agreed before they become part of your audiobook.</p>
					<div class="main-banner-btn col-md-11">
						<div class="service-btn">
							<a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
						</div>
						<div class="ultimate-btn">
							<a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self" onclick="setButtonURL();"> DISCUSS YOUR PROJECT</a>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-6 my-auto">
				<img src="/assets/images/audio-book-2.webp" class="img-fluid " alt="Bookora Publishing ">
			</div>
		</div>
	</div>
</section>
<!-- Ultimate End -->
<!-- Testimonial Start -->
<x-testimonials heading="What Authors Say About Working With Us" :intro="new \Illuminate\Support\HtmlString('Explore our <a href=\'/testimonials\' class=\'inline-link\'>client testimonials</a> for perspectives on working with Bookora Publishing. Ask us about audiobook examples when discussing the approach for your project.')"></x-testimonials><!-- Testimonial End -->
<!-- How Does It Work Start -->
<section class="howdoes-bg">
	<div class="container">
		<div class="row">
			<div class="col-md-8 mx-auto howdoes-header text-center">
				<h2 data-aos="zoom-in-up" data-aos-duration="1000">How We Turn Your Manuscript Into an Audiobook</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>A clear workflow helps you understand what happens next. Your manuscript and the agreed scope shape the plan for our audiobook production services. That plan assigns responsibility for each stage and sets milestones and review points before recording begins.</p>
			</div>
			<div class="col-md-6 pt-5">
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="1000"><span>1</span></div>
					<div class="col howdoes-disc-content">
						<h3 data-aos="fade-right">Reviewing Your Manuscript and Defining the Project</h3>
						<p>Send your finished manuscript and tell us its word count, genre, audience, and your preferred release date. Add notes on accents, character voices, or pronunciation. We’ll discuss how tables, illustrations, and footnotes might work for listeners. From this brief, we recommend a narration approach and prepare a proposal for the work, estimated schedule, and costs. We also establish who will provide feedback.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="2000"><span>2</span></div>
					<div class="col howdoes-disc-content">
						<h3>Narrator Selection and Voice Approval</h3>
						<p>We start with what the voice needs to do for your book. Listen for clear speech and the emotional range your book needs. A conversational style should fit the material, too. If samples or auditions are part of your proposal, listen to them to compare the voices. We’ll settle the narrator or cast and record the creative decisions before recording starts.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="3000"><span>3</span></div>
					<div class="col howdoes-disc-content">
						<h3>Reviewing a Sample and Confirming Direction</h3>
						<p>If your project includes a sample stage, hear the reading early and tell us what should change. Include specific comments on pace and emphasis, as well as pronunciation and character voices. Use a pronunciation guide for names, technical terms, and unfamiliar places. Settling these points gives the narrator a reference for later chapters and can reduce changes further into recording.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="4000"><span>4</span></div>
					<div class="col howdoes-disc-content">
						<h3>Recording Your Complete Audiobook</h3>
						<p>The agreed manuscript and approved direction guide the recording. Our audiobook recording services maintain that tone between chapters while allowing the delivery to change with the mood or subject. The project’s communication and review schedule tells you when feedback is needed. If you change the manuscript once recording has started, we’ll discuss the effect on cost or timing.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="5000"><span>5</span></div>
					<div class="col howdoes-disc-content">
						<h3>Audio Editing and Mastering</h3>
						<p>The audio then moves into editing for final review. Our audiobook editing services may include reading corrections, removal of distracting sounds, chapter assembly, and checks against your manuscript, as agreed. Mastering is carried out to the intended destination’s specifications when it’s included. If any passage needs recording again, the agreed correction process applies.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="6000"><span>6</span></div>
					<div class="col howdoes-disc-content">
						<h3>Approving and Receiving the Finished Audio</h3>
						<p>Review the finished audio and send any corrections within the agreed period. After approval, you receive the files and materials in your proposal. We’ll clarify whether uploading, distribution, and account setup are included or need separate support. If you’re planning promotion alongside the release, ask about <a href="/book-marketing" class="inline-link">book marketing services</a> as a separate next step.</p>
					</div>
				</div>
			</div>
			<div class="col-md-6 my-auto">
				<div class="howdoes-contact text-center">
					<div class="col-md-9 mx-auto py-3">
						<h2>Discuss Your Audiobook Project</h2>
						<p>Ready to explore audiobook narration services for your book? Tell us your book’s word count and genre, the voice you’d like, and your planned release date. Please include any pronunciation concerns. Bookora Publishing can help you choose an approach and understand what the project would cover, with a quote as the next step.</p>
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
                            <button type="submit">REQUEST MY AUDIOBOOK QUOTE</button>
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