@extends('components.layout')

@section('title') {{'Professional Book Cover Design | Bookora Publishing'}} @endsection
@section('description'){{'Bookora Publishing offers professional book cover design for your genre and audience. Tell us about your book and request a custom quote for your project.'}}@endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/book-cover-design" />
<meta name="title" content="Professional Book Cover Design | Bookora Publishing">
<meta name="keywords" content="Book cover design services, Book Cover Design">
<style>
    /* Book Cover Design page: layout support for the longer content */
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
<section class="main-banner-bg" style="background-image: url(assets/images/banner/book-cover.webp);">
	<div class="container">
		<div class="row">
			<div class="col-md-6 my-auto">
				<div class="banner-content">
					<h5  data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing">Book Cover Design</h5>
					<h1>Professional Book Cover Design</h1>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>In search results, a reader may see your cover only as a thumbnail. Can they read the title? Can they tell whether they’re looking at a family memoir or a crime novel? Bookora Publishing offers professional book cover design shaped around your genre, audience, and the way your book will appear to readers. For a quote, give us a sense of the book, the release date you’re working toward, and what you want a reader to take from the cover. An existing design is useful to see, too. Point out what you’d change so we can discuss the scope.</p>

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
</div>								<div class="trust-pilots-link">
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
                <h2 data-aos="zoom-in-up" data-aos-duration="1000">What Your Cover Tells Readers About the Book</h2>
                <br>
                <p>Send a short synopsis with a note about who you wrote the book for. On any reference covers, point out the choices that caught your eye. You might prefer the way one cover handles a long title and the mood of another cover’s image. For a redesign, we’ll want to see the published cover alongside the new brief. Perhaps the book now reaches a different audience, or you want readers to see it differently. Tell us what’s changed since the first release.</p>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
			</div>
			<div class="col-md-6 ultimate-main-img my-auto">
				<img src="/assets/images/book-cover-1.webp" class="img-fluid" alt="Bookora Publishing">
			</div>
			<div class="col-md-6 my-auto">
				<div class="exceptional-content">
					<p>The lettering, colors, and image give a reader clues about the genre before they’ve read the title. On a practical guide, the subtitle may be the reason they pause. Give it room to explain what they’ll learn. A quiet family memoir may be better served by one photograph with room around it. The choice depends on the story and what its readers expect. <br><br> When you meet with book cover designers for hire, ask them to walk you through a sample. What made that image right for the story? How did they make space for the title? A book cover design company should also explain when you’ll see the work and how to send notes. Find out what they’ll need from you before work starts. Check what the quote includes. Those answers help you compare the scope of the work and know what you’ll be asked to review.</p>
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
				<h2>Tell Us About Your Book</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>What genre is your book? Is it coming out in print, as an ebook, or both? Include a release date if you have one. We can talk through the cover you need and what we’ll need from you to quote the project.</p>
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
                <h2  data-aos="zoom-in-up" data-aos-duration="1000">What Our Book Cover Design Service Includes</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
                <p>Before you approve a cover, you’ll want to know how the designer used your brief, where to send feedback, and what you’ll receive. Here’s what we can discuss when you request a quote.</p>
			</div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>01</h2>
                    <h4>Experience</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Ask which parts of the sample the designer handled. A long title shows how they use space. Series covers show what they repeat across titles and what they change.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>02</h2>
                    <h4>Availability</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Back-cover copy can arrive late, and working titles change. Agree on who receives updates and where to send them. The designer should be able to find the latest wording without piecing it together from old messages.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>03</h2>
                    <h4>Unlimited Revisions</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Bring up revision terms before the design starts. When you send notes, name the change you want and what’s prompting it. A title that disappears at thumbnail size needs a different fix from artwork that gives a dark story too light a mood.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>04</h2>
                    <h4>Research</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>We compare covers in your genre and consider your subject and the people you wrote the book for. That helps us understand which cues readers recognize. Then we can decide whether the title should lead or a detail in the artwork should catch the eye first.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>05</h2>
                    <h4>Ownership</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>Before you agree on the work, talk through any plans to reuse the artwork in an ad or on another edition. Look for the rights you’ll receive in the finished design. Images, illustrations, and typefaces may be licensed separately, with terms of their own.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-cart">
                    <span>STEP</span>
                    <h2>06</h2>
                    <h4>Trust</h4>
                    <img class="flip-box-img img-fluid py-3 " src="/assets/images/line-4.webp" alt="Bookora Publishing">
                    <p>For the first conversation, a synopsis and a few visual references will do. Some designs may need more context from the manuscript or your private notes. Ask how Bookora will handle that material before you send it.</p>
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
					<h2>Custom Book Cover Design for Your Publishing Format</h2>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>A synopsis helps us see where a mystery gets tense, what gives a story its humor, or how closely it follows someone’s private life. That’s where we look for a detail the cover can carry. Suppose a mystery turns on a missing photograph. The cover might show a corner of the print without revealing what’s in it. For a business book, a plainly set title may do more work than the image. It gives a browsing reader the subject right away. <br><br> Flag any images or symbols you’d rather leave off the cover. If there are earlier books in the series, show us the covers and mark the details that should carry over. The lettering might connect the books while the image changes with each title. Your references also help us decide what should catch the reader’s eye first. <br><br> A title can read clearly on the full-size cover and still disappear into the artwork on a retailer’s thumbnail. On the full-size design, look for where lettering crosses a busy part of the image. At thumbnail size, read the title, subtitle, and author name in that order. If the subtitle tells readers what the book is about, give it enough space and contrast to stay readable. <br><br> A different blue won’t necessarily make a thriller-style cover feel right for a cozy mystery. If the design points to the wrong genre, say what kind of book you’d expect from it. The designer can work out which choices give it that edge. Mark the parts you’d keep, too. For instance, you might like the artwork but want more room for the title. That gives the next pass a clear focus. <br><br> Tell us how you’ll publish. A digital edition is generally represented by its front cover, so the title and image have to hold up when a retailer shows them small. A print cover also has to work around the physical book. For a wraparound cover with a front, spine, and back, send the printer’s requirements. Include the trim size, which is the finished size of the pages. Page count is one of the details that determines the spine width. <br><br> If the interior is still changing, let us know. Final page count can depend on <a href="/book-formatting" class="inline-link">book formatting</a>, so it helps to settle those details before the print cover is finalized. Tell us if the back needs room for a description, endorsements, or a barcode. We can discuss which versions and files your quote covers, including any editable files you need. If you also need help with <a href="/book-publishing" class="inline-link">book publishing</a>, bring that up when we talk through the project.</p>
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
				<img src="/assets/images/book-cover-2.webp" class="img-fluid " alt="Bookora Publishing ">
			</div>
		</div>
	</div>
</section>
<!-- Ultimate End -->
<!-- Testimonial Start -->
<x-testimonials
    heading="What Our Clients Say"
    :intro="new \Illuminate\Support\HtmlString('Read our <a href=\'/testimonials\' class=\'inline-link\'>client testimonials</a> to hear how authors describe working with Bookora Publishing across book projects, including their experience sharing feedback and working with the team.')"></x-testimonials><!-- Testimonial End -->
<!-- How Does It Work Start -->
<section class="howdoes-bg">
	<div class="container">
		<div class="row">
			<div class="col-md-8 mx-auto howdoes-header text-center">
				<h2 data-aos="zoom-in-up" data-aos-duration="1000">How We Design Your Book Cover</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>Your brief gives the designer the first direction. Later, your notes can help decide what stays and what changes. Before that work begins, agree on the editions the design needs to cover, when you’ll see it, and what files you’ll receive. The formats, scope, and delivery date help determine your quote and timeline.</p>
			</div>
			<div class="col-md-6 pt-5">
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="1000"><span>1</span></div>
					<div class="col howdoes-disc-content">
						<h3 data-aos="fade-right">Project Brief</h3>
						<p>Put the working title and author name in the brief as you want them to appear on the cover. A short synopsis and the genre give the designer some context. Include a subtitle or series name where relevant, along with the editions you’re planning and your target release date. Mark any title or print details that are still provisional.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="2000"><span>2</span></div>
					<div class="col howdoes-disc-content">
						<h3>Genre Research</h3>
						<p>We look at how other books in the genre use type, imagery, and color. Bring a few covers your readers might know and point out which feel closest to your book. You might like how spare one is or how boldly another sets the title. That detail matters more than the reference alone.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="3000"><span>3</span></div>
					<div class="col howdoes-disc-content">
						<h3>Concept Direction</h3>
						<p>The brief and research give the designer a direction for the cover. This is where the title, image, and overall mood start to work together. Discuss which ideas you’ll see at this stage and mention any elements that need to match an existing series or author brand.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="4000"><span>4</span></div>
					<div class="col howdoes-disc-content">
						<h3>Design Review</h3>
						<p>Open the full-size cover, then shrink it to the size a reader might see online. Is the title easy to pick out? Check that you can see the author name, too, and think about the kind of book the design leads you to expect. Point out what feels right and explain where the design gives the wrong impression.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num"  data-aos="fade-right"  data-aos-duration="5000"><span>5</span></div>
					<div class="col howdoes-disc-content">
						<h3>Revisions and Approval</h3>
						<p>Gather your notes in one place so we can see which changes matter most. When the revision comes back, reread the lines that changed and check the spelling of each name. If it’s a print cover, look over the spine and back as well as the front before you approve it.</p>
					</div>
				</div>
				<div class="howdoes-disc row">
					<div class="col-md-2 howdoes-disc-num" data-aos="fade-right"  data-aos-duration="6000"><span>6</span></div>
					<div class="col howdoes-disc-content">
						<h3>Final Files</h3>
						<p>Before handoff, confirm the formats in your quote and where you’ll use each file. If the printer or publisher gives you a template or a list of requirements, send it early so we have time to go over it. Save the final files by edition so you can find the right cover when it’s time to release each one.</p>
					</div>
				</div>
			</div>
			<div class="col-md-6 my-auto">
				<div class="howdoes-contact text-center">
					<div class="col-md-9 mx-auto py-3">
						<h3>Request a Book Cover Design Quote</h3>
						<p>A quote request can start with the working title, genre, likely publishing format, and the date you’re aiming for. If any of those details are still open, include what you know. We’ll discuss the scope.</p>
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