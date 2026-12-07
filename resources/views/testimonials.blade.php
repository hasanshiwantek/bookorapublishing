@extends('components.layout')

@section('title') {{'Testimonials'}} @endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/testimonials" />
@endsection

@section('content')


<!-- Main Header Start -->
<section class="main-banner-bg" style="background-image: url(assets/images/banner/testimonials-bg.webp);">
	<div class="container">
		<div class="row">
			<div class="col-md-6  my-auto">
				<div class="banner-content">
					<h5  data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing">Clients’ Testimonials</h5>
					<h1>Take A Look at What Our Clients Have to Say About Us</h1>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>We thrive alongside the success of our invaluable clients. Our team works diligently to provide you with quality work.</p>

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
<!-- Ultimate Start -->
<section class="ultimate-bg-2">
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<div class="ultimate-content">
					<h5  data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing"> Our Cornerstones of Success</h5>
					<h2>We Offer Quality of Work and Client Satisfaction</h2>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>Everyone in our team has experienced the power of delivering quality and satisfaction to our clients. We understand that by guiding you towards success, we enable ourselves to trace the same path. We also know that your words are priceless, whether they praise or criticize us because they help us come ever closer to our vision. <br><br>Take a look at what our clients have to say about our services. We would love to hear from you as well. Share your thoughts about Bookora Publishing. It would help us on our journey towards success.</p>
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
				<img src="/assets/images/testimonials-1.webp" class="img-fluid " alt="Bookora Publishing ">
			</div>
		</div>
	</div>
</section>
<!-- Ultimate End -->
<!-- Testimonial Start -->
<!-- <section class="testimonial-bg">
	<div class="container">
		<div class="row">
			<div class="testimonial-header col-md-9 mx-auto text-center">
				<h2 data-aos="zoom-in-up" data-aos-duration="1000">What our clients say about us</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>The invaluable feedback from our clients fuels us with the passion to outperform and fulfill our vision to reach perfection.</p>
			</div>
			<div class="">
				<div class="owl-carousel owl-testimonial owl-theme">
					<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>The team at bookorapubishing was…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“The team at bookorapubishing was helpful from start to finish. I had no idea where to begin with 
                                publishing my first book, but they walked me through every step patiently. 
                                I can't wait to see it live on Amazon!”</p>
                            <div class="testimonial-disc row ">
                                <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing"></a></div>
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
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>It was a pleasure working with their…</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“It was a pleasure working with their editors. They helped me fix some of the structural errors that had been bugging me for a long time. Their account manager also relayed the information effectively so overall, I’m completely satisfied with their service.”</p>
							<div class="testimonial-disc row ">
								<div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></div>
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
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>Thanks so much for translating my work</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“Thanks so much for translating my work. I’ve been getting positive reviews in my Spanish upload of the book so I’m happy, and quite thankful to Bookora Publishing.”</p>
							<div class="testimonial-disc row ">
								<div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></div>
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
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>I would like to thank Kevin for his…</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“I would like to thank Kevin for his excellent work on my project, as well as the writing team. Recommended 10/10!”</p>
							<div class="testimonial-disc row ">
								<div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></div>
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
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>Better than I expected ...</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“I was looking to get my manuscript edited and came across Bookora Publishing. The team here is very friendly and understands your requirements. The price they charge is very competitive compared to the service they provide. Highly recommended for their timely delivery.”</p>
							<div class="testimonial-disc row ">
								<div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></div>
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
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>Anton and his team is a Become an author has never been easy but ghostwriting services made my dream come true.bunch of…</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“Anton and his team is a bunch of absolute professionals. They really know how to maintain the quality of work while working under a tight deadline. They made my dream of becoming one of the top-rated published author come true. They are top experts with a lot of creative ideas and took care of everything from finalizing the plot to designing and publishing. They revised the draft a few times till I was 100% satisfied.”</p>
							<div class="testimonial-disc row ">
								<div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></div>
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
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>I hired them to publish my book on Amazon, and…</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“I hired them to publish my book on Amazon, and I’m glad that I picked them because of the results. My children’s book has been performing well and it is all thanks to Bookora Publishing.”</p>
							<div class="testimonial-disc row ">
								<div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></div>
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
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>I found out about them through an acquaintance and gave…</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“I found out about them through an acquaintance and gave them a shot after reading his book. So far, I’m happy with their e-book writing services and I’d like to continue working with them in the long term.”</p>
							<div class="testimonial-disc row ">
								<div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></div>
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
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>Working with American writers was overall a pleasant …</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“Working with American writers was overall a pleasant experience. I had my papers edited by someone who knew about the subject and that was a huge plus for me as it allowed me to discuss and make necessary changes.”</p>
							<div class="testimonial-disc row ">
								<div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></div>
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
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>They are a nice group of professionals …</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“They are a nice group of professionals who do not charge insane amounts of money for editing. I’m glad I’ve found a go-to company for all my editing and proofreading needs.”</p>
							<div class="testimonial-disc row ">
								<div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></div>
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
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>These guys have done a great work …</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“These guys have done a great work for me. They have very professionally written my book and published it on various platforms. I am too happy working with them and will definitely recommend them to other. They have very cooperative and skilled writers. Thanks for the work.!”</p>
							<div class="testimonial-disc row ">
								<div class="col-md-4 testimonial-icon-img"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></div>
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
<!-- Testimonial End -->

<!-- Footer Start -->


@endsection