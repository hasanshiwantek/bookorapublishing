@extends('components.layout')

@section('title') {{'Contact | Support & Publishing Inquiries | Bookora Publishing'}} @endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/contact" />
<meta name="title" content="Contact | Support & Publishing Inquiries | Bookora Publishing">
<meta name="description" content="Contact Bookora Publishing for publishing support and inquiries. Get expert assistance with book publishing services and take the next step today.">
<meta name="keywords" content="Contact, Support & Inquiries, Contact Us,">
<style>
    /* SMS consent checkbox under the contact form's Send Message button */
    .sms-consent {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        width: 90%;
        margin: 4px auto 0;
        text-align: left;
    }
    .sms-consent input[type="checkbox"] {
        flex: 0 0 auto;
        width: 17px;
        height: 17px;
        margin-top: 3px;
        accent-color: #f89938;
        cursor: pointer;
    }
    .sms-consent label {
        font-size: 12.5px;
        line-height: 1.6;
        color: #555;
        cursor: pointer;
    }
    .sms-consent a {
        color: #f89938;
        text-decoration: underline;
        white-space: nowrap;
    }
    /* SMS Disclaimer under the contact form's Send Message button */
    .form-sms-note {
        width: 90%;
        margin: 22px auto 0;
        text-align: left;
    }
    .help-you-out-bg .form-sms-note p {
        margin: 0;
        padding: 0;
        font-size: 10px;
        line-height: 1.7;
        color: #4a4a5e;
    }
    .form-sms-note strong {
        font-weight: 700;
        color: #17154c;
    }
    .form-sms-note a {
        color: #f89938;
        font-weight: 600;
        font-style: normal;
        text-decoration: none;
        white-space: nowrap;
    }
    .form-sms-note a:hover {
        text-decoration: underline;
    }
</style>
@endsection

@section('content')


<!-- Main Header Start -->
<section class="main-banner-bg contact-bg" style="background-image: url(assets/images/banner/contact.webp);">
	<div class="container">
		<div class="row">
			<div class="col-md-6  my-auto pt-5">
				<div class="banner-content">
					<h5  data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing">Best Story Writing Services</h5>
					<h1>CONTACT US</h1>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>We have brilliant writers to accommodate all genres, from suspense novels to marketing books, and memoirs to insight books. Contact us now and tell us about your book.</p>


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
<section class="help-you-out-bg">
	<div class="container">
		<div class="row">
			<div class="main-heading col-md-12 text-center">
	            <h2>Let Us Help You Out</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>Bookora Publishing puts customer satisfaction above everything else. That is why we are always available at your service. <br> Contact us now with your queries to get started.</p>
			</div>
			<div class="col-md-6 help-you-inner">
				<div class="howdoes-contact text-center">
					<div class="col-md-9 mx-auto ">
						<h3>CONTACT US</h3>
						<p class="pb-3">We are an internationally recognized ghostwriting, editing, and publishing agency.</p>
					</div>
					<form action='/submitform' method='POST'>
                 @csrf
						<div class="form-floating mb-3">
							<input type="text" name="firstName" class="form-control" id="floatingInput" placeholder="Name" required>
							<label for="floatingInput">Name</label>
							<input type="hidden" class="form-control" name="c_pkg" placeholder="Title" value="Contact Us page Form">
						</div>
						<div class="form-floating mb-3">
							<input type="email"  name="emailAddress"  ftype='email'  class="form-control" id="floatingPassword" placeholder="email" required>
							<label for="floatingPassword">Email</label>
						</div>
						<div class="form-floating mb-3">
							<input type="number" name="mobileNumber"  class="form-control" id="floatingInput" placeholder="Number" maxlength="11" minlength="5" onkeypress="return event.charCode>=48 && event.charCode<=57" required>
							<label for="floatingInput">Number</label>
						</div>
						<div class="form-floating">
							<textarea class="form-control" name="description"  placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px"></textarea>
							<label for="floatingTextarea2">Message </label>
						</div>

						 <div class="howdoes-contact-btn">
                            <button type="submit">SEND MESSAGE</button>
                        </div>

						<!-- SMS consent: optional and unticked by default. The hidden "no" is sent when the box is
						     left unticked, so every lead records the visitor's choice (see LeadController). -->
						{{-- <div class="sms-consent">
							<input type="hidden" name="smsConsent" value="no">
							<input type="checkbox" id="smsConsent" name="smsConsent" value="yes">
							<label for="smsConsent">By providing your phone number, you agree to receive SMS messages from Bookora Publishing regarding important updates, promotions, and offers. Message frequency may vary. Message and data rates may apply. Reply STOP to unsubscribe at any time. For help, reply HELP or contact us at <a href="tel:+16266860175">+1 (626) 686-0175</a></label>
						</div> --}}

						<!-- SMS Disclaimer -->
						<div class="form-sms-note">
							<p><strong>SMS Disclaimer:</strong> By providing your phone number, you agree to receive SMS messages from Bookora Publishing regarding important updates, promotions, and offers. Message frequency may vary. Message and data rates may apply. Reply STOP to unsubscribe at any time. For help, reply HELP or contact us at <a href="tel:+16266860175">+1 (626) 686-0175</a> or email <a href="mailto:support@bookorapublishing.com">support@bookorapublishing.com</a>.</p>
						</div>
						
					 
    </form>
					<!--</form>-->
				</div>
			</div>
			<div class="col-md-6 help-you-inner my-auto">
				
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6608.389123694594!2d-117.88107909999998!3d34.0901559!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80c32859273c7a1b%3A0x11c9d90ae80b6ca!2s440%20N%20Barranca%20Ave%2C%20Covina%2C%20CA%2091723%2C%20USA!5e0!3m2!1sen!2s!4v1782943518171!5m2!1sen!2s" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
			</div>

		</div>


	</div>
</section>

<!-- Footer Start -->


@endsection