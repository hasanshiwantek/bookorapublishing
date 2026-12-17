@extends('components.layout')

@section('title') {{'Fantasy Novel Writing Services | Bookora Publishing'}} @endsection
@section('description'){{'Take your idea to manuscript with Bookora Publishing’s fantasy novel writing services. Develop your world, plot, and characters. Request a quote.'}}@endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/fantasy-writing" />
<meta name="title" content="Fantasy Novel Writing Services | Bookora Publishing">
<meta name="keywords" content="Fantasy Writing">
<style>
    /* Fantasy Writing page: layout support for the longer content */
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
    .howdoes-contact h2 {
        font-size: 35px;
        font-weight: 700;
        color: #17154c;
        padding: 0 0 10px;
    }
    .processwe-bg .row > [class*="col-"]:not(.main-heading) { display: flex; }
    .processwe-bg .process-cart { height: auto !important; width: 100%; }
    .fantasy-types .process-cart h4 { font-size: 22px; }
    .fantasy-types .fantasy-types-note { padding-top: 30px; }
    .howdoes-disc p { height: auto !important; overflow: visible !important; }
    /* CTA banner: keep text in the clear middle of the background, between the book images */
    .cta-bg .cta-text h2,
    .cta-bg .cta-text p {
        max-width: 44vw;
        margin-left: auto;
        margin-right: auto;
    }
    .cta-bg .cta-btn { justify-content: center; gap: 24px; }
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
        .cta-bg .cta-text h2,
        .cta-bg .cta-text p { max-width: 52vw; }
    }
    @media (max-width: 576px) {
        .cta-bg .cta-text h2,
        .cta-bg .cta-text p { max-width: none; }
        .faq-bg { padding: 50px 0; }
        .faq-bg .accordion-button { font-size: 17px; padding: 16px 18px; }
    }
</style>
@endsection

@section('content')


<!-- Main Header Start -->
<section class="main-banner-bg" style="background-image: url(assets/images/banner/fancy.webp);">
	<div class="container">
		<div class="row">
			<div class="col-md-6 my-auto">
				<div class="banner-content">
					<h5  data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing">Fantasy Writing</h5>
					<h1>Fantasy Novel Writing Services for Your World and Story</h1>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>You might have a kingdom mapped out, a character you keep returning to, or chapters that need a clearer direction. Bookora Publishing’s fantasy novel writing services give those beginnings a path toward a finished manuscript. We work from your concept to develop the story, shape the world around it, and write chapters for your review. Tell us what you have so far and where you need a writer’s help.</p>

					<div class="main-banner-btn ">
	<div class="contact-btn">
		<a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET A QUOTE</a>
	</div>
	<div class="service-btn">
	    <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self" onclick="setButtonURL();"> CHAT NOW</a>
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
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Work With a Writer Who Understands Your Fantasy</h2>
                <br>
                <p>A writer needs to understand what makes your idea matter to you. Perhaps the heart of the book is a broken friendship, even though the plot follows a war between kingdoms. Or your city’s magic depends on a rule that must hold through every chapter.</p>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
			</div>
			<div class="col-md-6 ultimate-main-img my-auto">
				<img src="/assets/images/fantasy-1.webp" class="img-fluid" alt="Bookora Publishing">
			</div>
			<div class="col-md-6 my-auto">
				<div class="exceptional-content">
					<p>Our fantasy book writing work begins with those details. We discuss the readers you have in mind, your preferred tone, and the material you want us to build on. Existing chapters help establish your voice; notes and conversations help when you’re starting from scratch.</p>
					<p>An outline gives you a chance to assess the story’s direction. A sample chapter then makes the voice, pacing, and level of description easier to judge before the manuscript develops further.</p>
					<p>If you’re considering fiction ghostwriting services, bring questions about writer fit and collaboration. Understanding how you’ll share feedback matters as much as finding someone who enjoys your genre.</p>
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
				<h2>Tell Us What You Have So Far</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>A premise, a folder of world notes, or an unfinished chapter is enough to begin a conversation. Share what interests you about the story and where you’re stuck. We can discuss the help your manuscript needs.</p>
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
                <h2  data-aos="zoom-in-up" data-aos-duration="1000">What Our Fantasy Novel Writing Service Includes</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Your project scope sets out the work involved. These are the areas to discuss when planning your manuscript.</p>
			</div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>01</h2>
                    <h4>Story Planning</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Give your premise a workable structure. We develop the central conflict, turning points, and chapter outline around your concept, considering how the ending grows from the choices made earlier in the book.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>02</h2>
                    <h4>World and Magic Rules</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>What does a spell cost? Which political tensions affect the story? We record the details your world relies on, so later chapters don’t contradict earlier ones or bend the rules simply to solve a problem.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>03</h2>
                    <h4>Characters and Relationships</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>What a character wants should influence what they do next. We look at what’s at stake for them and how pressure changes their relationships, giving readers a reason to care about the events that follow.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>04</h2>
                    <h4>Drafting and Author Reviews</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Before drafting starts, we agree on the voice, review points, and how much revision the project covers. You then receive chapters at those stages, with your feedback shaping the changes within the agreed revision rounds.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>05</h2>
                    <h4>Editing and Continuity Checks</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Depending on your package, we check the prose and pacing as well as the details. Do events follow the right chronology? Does character behavior make sense? Names, locations, and the rules of your world also need to stay consistent.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>06</h2>
                    <h4>Rights and Confidentiality</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Before you share a manuscript for commissioned work, ask how author credit, ownership, and confidentiality will be handled. Your agreement should state the rights involved, any transfer conditions, and how your material will be handled throughout the project.</p>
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
					<h2>Build a World That Shapes the Story</h2>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>A setting becomes more convincing when it affects what characters can do. A mountain range might separate rival communities. A spell could cost so much that only wealthy people can use it. Readers can then see how a feature of the setting changes the options available to its characters.</p>
					<p>In fantasy story writing, a difficult choice has to respect the rules you’ve already established. Imagine that saving someone with a spell costs the caster a memory. The next time they need that spell, the price still applies. Whether they use it can move the story forward and show what they fear, whom they’re loyal to, or what they regret.</p>
					<p>Readers need time to get to know your world, yet the story needs to keep moving. We look for the moment when a detail belongs in a scene. A custom that comes up during an argument, for instance, may feel more immediate than explaining it at length beforehand.</p>
					<p>A standalone book needs to resolve its central conflict in a way that leaves readers satisfied. For a planned series, we also consider which questions remain open and which rules later books must preserve. Maps, illustrations, and a separate world guide can be discussed as additional deliverables.</p>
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
				<img src="/assets/images/fantasy-2.webp" class="img-fluid " alt="Bookora Publishing ">
			</div>
		</div>
	</div>
</section>
<!-- Ultimate End -->
<!-- Testimonial Start -->
<!-- Fantasy Types Start -->
<section class="processwe-bg fantasy-types">
    <div class="container">
        <div class="row">
            <div class="main-heading col-md-12 text-center py-3 col-md-9 mx-auto">
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Fantasy Writing for Different Worlds and Readers</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>The kind of fantasy you’re writing affects its pace, atmosphere, and use of detail. Tell us which direction fits your idea, even if it crosses several categories.</p>
			</div>
            <div class="col-lg-3 col-md-6">
                <div class="process-cart">
                    <h4>High and Epic Fantasy</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Large conflicts need a clear human perspective. Keep the characters’ goals visible as kingdoms, histories, and competing powers enter the story.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="process-cart">
                    <h4>Urban Fantasy</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Magic can exist in a familiar, everyday setting, provided readers can believe the rules that let the two coexist.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="process-cart">
                    <h4>Dark Fantasy</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>The atmosphere, the dangers characters face, and the choices they struggle with all contribute to the tension. Discuss how unsettling you want the story to become.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="process-cart">
                    <h4>Romantic Fantasy</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Develop the relationship alongside the fantasy conflict, allowing each to influence the other.</p>
                </div>
            </div>
            <div class="main-heading col-md-9 mx-auto text-center fantasy-types-note">
                <p>Your intended audience matters too. Discuss whether you’re writing for young adults or adults. For projects beyond fantasy, explore our fiction writing services.</p>
            </div>
        </div>
    </div>
</section><!-- Fantasy Types End -->
<x-testimonials heading="What Authors Say About Working With Us" intro="Read our client testimonials for authors’ accounts of working with Bookora Publishing, including their experiences of communication, feedback, and the writing process."></x-testimonials><!-- Testimonial End -->
<!-- How Does It Work Start -->
<section class="howdoes-bg">
	<div class="container">
		<div class="row">
			<div class="col-md-8 mx-auto howdoes-header text-center">
				<h2 data-aos="zoom-in-up" data-aos-duration="1000">From Your First Brief to the Final Manuscript</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>A clear process gives you a way to follow the manuscript’s progress. At the start, agree on the scope, review stages, and delivery expectations so you know what happens next.</p>
			</div>
			<div class="col-md-6 pt-5">
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="1000"><span>1</span></div>
					<div class="col howdoes-disc-content">
						<h3 data-aos="fade-right">Brief and Scope</h3>
						<p>Tell us about your premise, intended readers, and current material. How long do you expect the manuscript to be, and where do you need help? We talk through your budget and preferred schedule as well. Together, these details define the work involved and bring up questions that need answers before the writer starts developing the story.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="2000"><span>2</span></div>
					<div class="col howdoes-disc-content">
						<h3>Writer Matching and Story Plan</h3>
						<p>We talk through how to approach your manuscript, then use that discussion to plan it. The outline draws on your lore and character notes, including any story details you’ve said must stay. Reviewing the plan lets you raise concerns about direction while the structure is still straightforward to adjust.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="3000"><span>3</span></div>
					<div class="col howdoes-disc-content">
						<h3>Sample Chapter Review</h3>
						<p>A sample chapter puts the proposed approach on the page. Read it for voice, viewpoint, dialogue, and pacing. Your feedback helps establish how much description feels right and how you want characters to sound before those choices carry through a longer draft.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="4000"><span>4</span></div>
					<div class="col howdoes-disc-content">
						<h3>Chapter Drafting and Revisions</h3>
						<p>The manuscript develops through the agreed review stages. You can comment on the chapters, clarify a character’s intention, or flag a detail that conflicts with your notes. Changes that affect the outline, length, or scope are discussed so the project remains manageable for everyone involved.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="5000"><span>5</span></div>
					<div class="col howdoes-disc-content">
						<h3>Editing and Continuity Review</h3>
						<p>The agreed book editing work addresses the manuscript at the appropriate level, from structure and pacing to prose. Continuity review checks details such as chronology and magic rules. Proofreading is a separate final check; your package should specify whether it is included.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="6000"><span>6</span></div>
					<div class="col howdoes-disc-content">
						<h3>Final Delivery and Optional Support</h3>
						<p>Once the review work covered by your contract is complete, you receive the manuscript in the file format agreed at the start. If you need formatting, cover design, or publishing assistance, discuss those services separately. The final handoff should make clear what has been delivered and what further production work you may want.</p>
					</div>
				</div>
			</div>
			<div class="col-md-6 my-auto">
				<div class="howdoes-contact text-center">
					<div class="col-md-9 mx-auto py-3">
						<h2>Discuss Your Fantasy Manuscript With Us</h2>
						<p>Tell us about the book you want to write. Include your premise, intended readers, approximate length, and current stage in the message field. Add any questions about scope or timing. We’ll use those details to begin a conversation about the writing support you need.</p>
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
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Questions About Hiring a Fantasy Writer</h2>
                <img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
            </div>
            <div class="col-md-12">
                <div class="accordion" id="fantasyFaq">
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer1" aria-expanded="false" aria-controls="faqAnswer1">Can you start with just an idea?</button>
                        </h3>
                        <div id="faqAnswer1" class="accordion-collapse collapse" aria-labelledby="faqHeading1" data-bs-parent="#fantasyFaq">
                            <div class="accordion-body"><p>Yes. A premise, character, or setting can provide a starting point. Share whatever notes you have and what you hope the book will become. We can then discuss the planning needed to develop that material into a story outline.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer2" aria-expanded="false" aria-controls="faqAnswer2">Can you work with my existing draft or world notes?</button>
                        </h3>
                        <div id="faqAnswer2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#fantasyFaq">
                            <div class="accordion-body"><p>Share your material for an initial scope discussion. Depending on what the draft needs, we can continue it, revise the structure, or rewrite specific passages. Before we plan that work, tell us which details must stay. That includes the rules of your world and the relationships you’ve established between characters.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer3" aria-expanded="false" aria-controls="faqAnswer3">What will it cost to have my fantasy novel written?</button>
                        </h3>
                        <div id="faqAnswer3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#fantasyFaq">
                            <div class="accordion-body"><p>We base your quote on the book’s expected length and the services you need. We also look at the material you’ve already prepared to assess how much development remains. A detailed outline and a loose concept require different amounts of planning. Share your project’s current stage so the proposed scope can reflect the work involved.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer4" aria-expanded="false" aria-controls="faqAnswer4">How long will my manuscript take?</button>
                        </h3>
                        <div id="faqAnswer4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#fantasyFaq">
                            <div class="accordion-body"><p>A longer or more complex manuscript needs a different schedule from a shorter, simpler project. We also allow for the review process you’ve agreed to, including the time you need to answer questions and return feedback. Let us know your deadline at the outset. The schedule needs room for drafting and revisions, plus any editing your project includes.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer5" aria-expanded="false" aria-controls="faqAnswer5">Do I retain ownership, and can I give input on the story?</button>
                        </h3>
                        <div id="faqAnswer5" class="accordion-collapse collapse" aria-labelledby="faqHeading5" data-bs-parent="#fantasyFaq">
                            <div class="accordion-body"><p>Review opportunities should be agreed before drafting begins. Ownership, author credit, confidentiality, and any rights-transfer conditions must be set out in your contract. Ask about these terms before commissioning the work so you understand both your creative involvement and the agreement.</p></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading6">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswer6" aria-expanded="false" aria-controls="faqAnswer6">Does the service include editing and publishing?</button>
                        </h3>
                        <div id="faqAnswer6" class="accordion-collapse collapse" aria-labelledby="faqHeading6" data-bs-parent="#fantasyFaq">
                            <div class="accordion-body"><p>Check the package you’ve chosen to see what it covers. Ask which level of editing is covered and whether proofreading is separate. Formatting, cover design, and publishing assistance should be listed explicitly if commissioned; completing the manuscript does not automatically include those additional services.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!-- FAQ End -->
<!-- Footer Start -->


@endsection