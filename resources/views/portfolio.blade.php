@extends('components.layout')

@section('title') {{'Portfolio | Book Writing & Publishing | Bookora Publishing'}} @endsection

@section('canonical')
<link rel="canonical" href="https://bookorapublishing.com/portfolio" />
<meta name="title" content="Portfolio | Book Writing & Publishing | Bookora Publishing">
<meta name="description" content="Explore Bookora Publishing’s portfolio of book writing and publishing projects, showcasing creativity, expertise, and quality work for authors.">
<meta name="keywords" content="Portfolio">
@endsection

@section('content')


<!-- Main Header Start -->
<section class="main-banner-bg" style="background-image: url(assets/images/banner/portfolio.webp);">
	<div class="container">
		<div class="row">
			<div class="col-md-6  my-auto">
				<div class="banner-content">
					<h5  data-aos="fade-right" data-aos-duration="2000"> <img src="/assets/images/line-2.svg" class="img-fluid px-2" alt="Bookora Publishing">Our Portfolio</h5>
					<h1>Projects That Make Us Proud as A Team</h1>
					<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
					<p>Our portfolio showcases the extraordinary ability and commitment of our entire team.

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
<!-- Portfolio Start -->
<section class="portfolio-bg">
	<div class="container">
		<div class="row">
			<div class="portfolio-header text-center">
				<h4>BOOK BEST SELLERS</h4>
				<h2 data-aos="zoom-in-up" data-aos-duration="1000">Our Books Portfolio</h2>
			</div>
            <div class="">
                <ul class="nav nav-pills mb-3 d-flex justify-content-center portfolio-btn" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-1-tab" data-bs-toggle="pill" data-bs-target="#pills-1" type="button" role="tab" aria-controls="pills-1" aria-selected="true">FICTON</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-2-tab" data-bs-toggle="pill" data-bs-target="#pills-2" type="button" role="tab" aria-controls="pills-2" aria-selected="false">BIOGRAPHY</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-3-tab" data-bs-toggle="pill" data-bs-target="#pills-3" type="button" role="tab" aria-controls="pills-3" aria-selected="false">NON FICTION</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-4-tab" data-bs-toggle="pill" data-bs-target="#pills-4" type="button" role="tab" aria-controls="pills-4" aria-selected="false">ROMANCE</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-5-tab" data-bs-toggle="pill" data-bs-target="#pills-5" type="button" role="tab" aria-controls="pills-5" aria-selected="false">THRILLER</button>
                    </li>
                     <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-6-tab" data-bs-toggle="pill" data-bs-target="#pills-6" type="button" role="tab" aria-controls="pills-6" aria-selected="false">CHILDRENS BOOK</button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-1" role="tabpanel" aria-labelledby="pills-1-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/1.webp"><img src="/assets/images/books/1.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/2.webp"><img src="/assets/images/books/2.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/3.webp"><img src="/assets/images/books/3.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/4.webp"><img src="/assets/images/books/4.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/5.webp"><img src="/assets/images/books/5.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/6.webp"><img src="/assets/images/books/6.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/7.webp"><img src="/assets/images/books/7.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/8.webp"><img src="/assets/images/books/8.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/9.webp"><img src="/assets/images/books/9.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/10.webp"><img src="/assets/images/books/10.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/11.webp"><img src="/assets/images/books/11.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/12.webp"><img src="/assets/images/books/12.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-2" role="tabpanel" aria-labelledby="pills-2-tab">
                        <div class="row">
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-1.webp"><img src="/assets/images/books/biography/b-1.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-2.webp"><img src="/assets/images/books/biography/b-2.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-3.webp"><img src="/assets/images/books/biography/b-3.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-4.webp"><img src="/assets/images/books/biography/b-4.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-5.webp"><img src="/assets/images/books/biography/b-5.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-6.webp"><img src="/assets/images/books/biography/b-6.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-7.webp"><img src="/assets/images/books/biography/b-7.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-8.webp"><img src="/assets/images/books/biography/b-8.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-9.webp"><img src="/assets/images/books/biography/b-9.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-10.webp"><img src="/assets/images/books/biography/b-10.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-11.webp"><img src="/assets/images/books/biography/b-11.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/biography/b-12.webp"><img src="/assets/images/books/biography/b-12.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                            </div>
                        </div>
                    <div class="tab-pane fade" id="pills-3" role="tabpanel" aria-labelledby="pills-3-tab">
                        <div class="row">
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-1.webp"><img src="/assets/images/books/fiction/f-1.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-2.webp"><img src="/assets/images/books/fiction/f-2.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-3.webp"><img src="/assets/images/books/fiction/f-3.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-4.webp"><img src="/assets/images/books/fiction/f-4.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-5.webp"><img src="/assets/images/books/fiction/f-5.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-6.webp"><img src="/assets/images/books/fiction/f-6.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-7.webp"><img src="/assets/images/books/fiction/f-7.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-8.webp"><img src="/assets/images/books/fiction/f-8.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-9.webp"><img src="/assets/images/books/fiction/f-9.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-10.webp"><img src="/assets/images/books/fiction/f-10.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-11.webp"><img src="/assets/images/books/fiction/f-11.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/fiction/f-12.webp"><img src="/assets/images/books/fiction/f-12.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                            </div>
                        </div>
                    <div class="tab-pane fade" id="pills-4" role="tabpanel" aria-labelledby="pills-4-tab">
                        <div class="row">
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-1.webp"><img src="/assets/images/books/romance/r-1.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-2.webp"><img src="/assets/images/books/romance/r-2.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-3.webp"><img src="/assets/images/books/romance/r-3.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-4.webp"><img src="/assets/images/books/romance/r-4.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-5.webp"><img src="/assets/images/books/romance/r-5.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-6.webp"><img src="/assets/images/books/romance/r-6.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-7.webp"><img src="/assets/images/books/romance/r-7.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-8.webp"><img src="/assets/images/books/romance/r-8.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-9.webp"><img src="/assets/images/books/romance/r-9.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-10.webp"><img src="/assets/images/books/romance/r-10.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-11.webp"><img src="/assets/images/books/romance/r-11.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                                <div class="col-md-2 p-3">
                                    <a data-fancybox="gallery" href="assets/images/books/romance/r-14.webp"><img src="/assets/images/books/romance/r-14.webp" class="img-fluid" alt="Bookora Publishing"></a>
                                </div>
                            </div>
                        </div>
                    <div class="tab-pane fade" id="pills-5" role="tabpanel" aria-labelledby="pills-5-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-1.webp"><img src="/assets/images/books/thriller/t-1.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-2.webp"><img src="/assets/images/books/thriller/t-2.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-3.webp"><img src="/assets/images/books/thriller/t-3.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-4.webp"><img src="/assets/images/books/thriller/t-4.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-5.webp"><img src="/assets/images/books/thriller/t-5.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-6.webp"><img src="/assets/images/books/thriller/t-6.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-7.webp"><img src="/assets/images/books/thriller/t-7.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-8.webp"><img src="/assets/images/books/thriller/t-8.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-9.webp"><img src="/assets/images/books/thriller/t-9.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-10.webp"><img src="/assets/images/books/thriller/t-10.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-11.webp"><img src="/assets/images/books/thriller/t-11.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/thriller/t-12.webp"><img src="/assets/images/books/thriller/t-12.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-6" role="tabpanel" aria-labelledby="pills-6-tab">
                        <div class="row">
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-1.webp"><img src="/assets/images/books/children/c-1.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-2.webp"><img src="/assets/images/books/children/c-2.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-3.webp"><img src="/assets/images/books/children/c-3.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-4.webp"><img src="/assets/images/books/children/c-4.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-5.webp"><img src="/assets/images/books/children/c-5.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-6.webp"><img src="/assets/images/books/children/c-6.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-7.webp"><img src="/assets/images/books/children/c-7.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-8.webp"><img src="/assets/images/books/children/c-8.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-9.webp"><img src="/assets/images/books/children/c-9.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-10.webp"><img src="/assets/images/books/children/c-10.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-11.webp"><img src="/assets/images/books/children/c-11.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                            <div class="col-md-2 p-3">
                                <a data-fancybox="gallery" href="assets/images/books/children/c-12.webp"><img src="/assets/images/books/children/c-12.webp" class="img-fluid" alt="Bookora Publishing"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="portfolio-btn-btm d-flex justify-content-center mx-auto py-4">
                <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> GET STARTED</a>
            </div>
		</div>
	</div>
</section>
<!-- Portfolio End -->
<!-- Footer Start -->


@endsection