@extends('components.layout')

@section('title') {{'Speech Writing Services Online | Bookora Publishing'}} @endsection
@section('description'){{'Need a speech that sounds like you? Bookora Publishing writes for your voice, audience, and occasion, so your message lands clearly. Request a quote.'}}@endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/speech-writing" />
<meta name="title" content="Speech Writing Services Online | Bookora Publishing">
<meta name="keywords" content="speech writing, professional speech writing services, speech writing services online">
<style>
    /* Speech Writing page: layout support for the longer content */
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
    .exceptional-content h2 {
        font-size: 40px;
        font-weight: 700;
        color: #17154c;
        text-transform: uppercase;
        line-height: 50px;
    }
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
        .cta-bg .cta-text h2,
        .cta-bg .cta-text p { max-width: none; }
    }
</style>
@endsection

@section('content')


<!-- Main Header Start -->
<section class="main-banner-bg" style="background-image: url(assets/images/banner/speech.webp);">
	<div class="container">
		<div class="row">
			<div class="col-md-6 my-auto">
				<div class="banner-content">
					<h5  data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing">Speech Writing</h5>
					<h1>Speech Writing Services That Sound Like You</h1>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>You know what you want to say. Knowing what you want to say doesn’t always make it easy to write—or to stand up and say it. Bookora Publishing’s speech writing services help you put those ideas in order and express them clearly. The occasion shapes the writing: speaking to colleagues calls for a different approach from honoring someone you love or addressing your community. We take that into account when choosing the words. Listeners should recognize your personality in what you say, feel that you’ve considered them, and have time to take in the points that matter.</p>

					<div class="main-banner-btn ">
	<div class="service-btn">
	    <a href="javascript:;" class="top-btn-1" title="Live Chat" target="_self" onclick="setButtonURL();"> CHAT NOW</a>
	</div>
	<div class="contact-btn">
		<a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET A QUOTE</a>
	</div>
	<div class="service-btn">
		<a href="/contact"> CONTACT US </a>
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
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">Give Your Message a Clear Voice and Purpose</h2>
                <br>
                <p>What should people leave with when you stop speaking? Perhaps they’ll understand an idea they hadn’t grasped before. Perhaps they’ll recognize something from their own lives in your experience, or reconsider a view they’ve held. Giving them that much takes more than using up the allotted minutes. <br><br> Maybe you’ve filled a few pages with notes but still don’t have a speech. Or you know what you mean and can’t get the opening right. That’s where we can help. Tell us about the people you’ll be speaking to. What do you want them to get from it? You might want to explain something, share a feeling, or ask them to act. We work from there, keeping the occasion and the way you normally speak in mind. You get a speech made to be listened to.</p>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
			</div>
			<div class="col-md-6 ultimate-main-img my-auto">
				<img src="/assets/images/spech-1.webp" class="img-fluid" alt="Bookora Publishing">
			</div>
			<div class="col-md-6 my-auto">
				<div class="exceptional-content">
					<h5  data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing">Written in Your Voice, for Your Audience and Occasion</h5>
					<h2>Professional Speech Writing Services With a Personal Approach</h2>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>People bring their own knowledge of a subject to an event, as well as expectations about what they’ll hear and reasons for being interested. Industry leaders want something different from the guests at a wedding, so that’s where we start. Let us know who’s coming and why you’ve been asked to speak. We need to hear what matters to you, too. You can send notes or personal experiences to draw on, describe the tone you have in mind, and tell us which subjects to avoid. With that, we can find a direction that suits this occasion and no other. <br><br> Next comes structure. Your material gets organized around one central message. An example can explain it; a story can give it depth. We choose supporting material for the contribution it makes to that message, without letting it take over. We also work out how to get from the opening to the closing, planning the transitions so listeners can follow the progression. If research is needed, we look for information that backs up your purpose. The personal stories and claims about your experience, though, come from you. That keeps the speech rooted in details you can stand behind. <br><br> A speech gets heard, so our professional speech writing services check how every line sounds out loud. Tell us if the formality is wrong or a passage simply doesn’t sound like you. The script needs to be something you can rehearse confidently, then make your own in the delivery.</p>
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
				<h2>Have Something Important to Say?</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>Bring us your occasion, key ideas, and speaking time. We’ll talk through the support you need and the next steps. Whether you’re holding a rough outline or a full first draft, it gives us something to build on.</p>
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
                <h2  data-aos="zoom-in-up" data-aos-duration="1000">What You Get With Our Speech Writing Services</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>You’re trusting another person with words you’ll have to say yourself. We take our direction from what you want the speech to accomplish. You can steer the direction, read the draft, and ask for the changes we’ve agreed on.</p>
			</div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>01</h2>
                    <h4>Experience</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>We look beyond whether a sentence is grammatically correct. Does it belong in this speech? Does the tone fit the occasion, and can a listener follow the move to the next idea? Working through those questions gives the material direction. Your notes become connected parts of a speech, with wording that works aloud.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>02</h2>
                    <h4>Availability</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Sending the brief doesn’t always settle every question. You might remember some useful context later, or want to check something after reading the draft. Get in touch through the communication channel we’ve agreed to use. When you explain exactly what you mean, it’s easier for us to write what you’re expecting.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>03</h2>
                    <h4>Revisions</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>A draft on the page often shows you what you’d like to stress or say another way. Point out what you’d like changed. We can work on the language, reconsider the arrangement, or adjust how the speech comes across. Your project agreement sets out the revisions included and the way requests are handled.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>04</h2>
                    <h4>Research</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Facts earn their place by helping you make your point; the right ones give it more weight. We research the subjects included in the agreed brief and review supporting details. Anything personal is yours to confirm: anecdotes, organizational information, and any statement that needs your approval.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>05</h2>
                    <h4>Ownership</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>This speech is written for you to use. It isn’t a template we recycle. Ownership and usage rights are spelled out in the agreement, so read those terms before work begins and you’ll know what you’re getting and how you can use it.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>06</h2>
                    <h4>Trust</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Personal experiences and business information often sit at the heart of a speech. Before you send the relevant information, settle how it will be shared and what confidentiality you expect. Use the channels agreed for the project. A non-disclosure arrangement, if you need one, belongs in the written project agreement before the writing starts.</p>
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
					<h2>A Custom Speech Writing Service for Your Occasion</h2>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>A business audience’s time is limited, and a speech has to respect that. It also needs a clear purpose. An event opening won’t have quite the same purpose as a speech recognizing employees. You may instead be putting forward an idea or explaining a new direction. We decide what information belongs by looking at what listeners need to understand. Technical material needs explaining without letting the detail obscure the point; an example can help give an abstract idea something concrete. How we address the room depends on your role and the setting. The speech may need formality, encouragement, a conversational manner, or a more direct tone. For keynote and motivational speeches, we take a different starting point. There we look for one central idea that leaves the audience with something useful to remember, and we build it from relevant insights and experiences and keep broad claims out. <br><br> An emotional passage needs restraint, so it says something honest without exaggerating it. Graduation and farewell speeches can look back and then turn toward what’s next. The memories and perspective are yours. Our job is to help you express them clearly. <br><br> A press statement may be heard well beyond the people in front of you. Community addresses and campaign messages can also reach audiences with quite different expectations, which makes the choice of words and emphasis particularly important. We write from your approved position and the information you provide to support it. Opinions remain distinct from statements of fact. Where legal, regulatory, or specialist approval is necessary, arrange it before you give the speech. As with any occasion, our custom speech writing service works from your brief rather than a prepared script. Include the event date and audience, the time you have to speak, and what you hope to achieve. We’ll discuss a suitable scope and work out what we need from you before drafting begins.</p>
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
				<img src="/assets/images/spech-2.webp" class="img-fluid " alt="Bookora Publishing ">
			</div>
		</div>
	</div>
</section>
<!-- Ultimate End -->
<!-- Testimonial Start -->
<x-testimonials
    heading="What Our Clients Say About Us"
    intro="Picking a writing partner is personal. Here’s what clients say about working with Bookora Publishing and the support they received."></x-testimonials><!-- Testimonial End -->
<!-- How Does It Work Start -->
<section class="howdoes-bg">
	<div class="container">
		<div class="row">
			<div class="col-md-8 mx-auto howdoes-header text-center">
				<h2 data-aos="zoom-in-up" data-aos-duration="1000">From First Ideas to a Speech You Can Deliver</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>An outline can come later. To get started, send the notes or questions you have, or describe the occasion in your own words. You can do this remotely and review the drafts through our speech writing services online.</p>
			</div>
			<div class="col-md-6 pt-5">
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="1000"><span>1</span></div>
					<div class="col howdoes-disc-content">
						<h3 data-aos="fade-right">Briefing</h3>
						<p>The most important information that we ask is the event details, including the venue, available time, and target audience. Your intentions and message are our priority. We might polish wordings but try to keep the original idea and core the same as you want. Please tell us what must stay out as well.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="2000"><span>2</span></div>
					<div class="col howdoes-disc-content">
						<h3>Writer Selection and Research</h3>
						<p>We review your requirements to identify a suitable writing approach. Any necessary research follows the agreed scope. We’ll come back to you about gaps or unclear information, and ask for confirmation where it’s needed. That happens before we use the material in the central message or to support it.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="3000"><span>3</span></div>
					<div class="col howdoes-disc-content">
						<h3>Outline and Direction Approval</h3>
						<p>You review the proposed structure before the full speech takes shape. Look at where the emphasis falls. You can ask us to bring in a story, remove a subject, or give a point more attention. Making those decisions at the outline stage keeps the message on course and saves rewriting once there’s a full draft.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="4000"><span>4</span></div>
					<div class="col howdoes-disc-content">
						<h3>Speech Drafting</h3>
						<p>We start the full draft after you approve the direction. That means writing the opening and closing as well as the main points and the passages between them. Your intended delivery and the people listening guide the wording. We connect the ideas in language you can speak naturally, allowing time for the moments that need it instead of packing the script too tightly.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="5000"><span>5</span></div>
					<div class="col howdoes-disc-content">
						<h3>Rechecking and Revisions</h3>
						<p>Try saying the draft aloud. Mark the words you stumble over and the passages that don’t get your message across, then tell us what needs attention. Specific comments give us something useful to work with. We handle the revisions your agreement covers, and if a request would change the original scope, we’ll clarify that with you.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="6000"><span>6</span></div>
					<div class="col howdoes-disc-content">
						<h3>Final Review and Delivery</h3>
						<p>Once the script is ready from our expert writers, it undergoes final checking. It ensure that there’s no error left behind. The revised script is then delivered. Once you have it, rehearse the speech and check how long it takes. Need delivery cues or a particular layout? Raise that when the project scope is being set.</p>
					</div>
				</div>
			</div>
			<div class="col-md-6 my-auto">
				<div class="howdoes-contact text-center">
					<div class="col-md-9 mx-auto py-3">
						<h3>Let’s Put Your Message Into Words</h3>
						<p>So, why wait? Share your event details and deadline with Bookora Publishing. Request a quote and explain your message and speaking style, along with any requirements for the project. That gives us the information to discuss speech writing support suited to you.</p>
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