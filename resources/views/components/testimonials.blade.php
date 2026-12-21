@props([
    'heading' => 'What our clients say about us',
    'intro' => 'The invaluable feedback from our clients fuels us with the passion to outperform and fulfill our vision to reach perfection.',
])
<!-- Testimonial Start -->
<section class="testimonial-bg">
	<div class="container">
		<div class="row">
			<div class="testimonial-header col-md-9 mx-auto text-center">
				<h2 data-aos="zoom-in-up" data-aos-duration="1000">{{ $heading }}</h2>
				<img src="/assets/images/line-3.svg" class="img-fluid py-4" alt="Bookora Publishing">
				<p>{{ $intro }}</p>
			</div>
			<div class="">
				<div class="owl-carousel owl-testimonial owl-theme">
					{{-- Review cards: one per entry in resources/data/text-testimonials.php --}}
					@foreach (require resource_path('data/text-testimonials.php') as $review)
					<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>{{ $review['title'] }}</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>{{ $review['text'] }}</p>
							<div class="testimonial-disc">
								<div class="row">
									@if (!empty($review['bark']))
									<div class="col-md-4 testimonial-icon-img"><a href="https://www.bark.com/en/us/company/bookora-publishing/N0kege/" target="blank"><img src="/assets/images/bark-logo.svg" class="img-fluid bark-new" alt="Bookora Publishing"></a></div>
									@endif
									<div class="{{ !empty($review['bark']) ? 'col-md-8' : 'col-md-12' }}">
										<div class="testimonial-inner-content p-0">
											<h3>{{ $review['name'] }}</h3>
										</div>

										<div class="py-2 ">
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
					@endforeach

					{{-- PREVIOUS CARDS (off): the same 11 reviews typed directly into the page, kept for reference.
					     They now come from resources/data/text-testimonials.php.
					<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>The team at bookorapubishing was…</h4>
                            <img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing"
                                style="width: 60px;">
                            <p>“The team at bookorapubishing was helpful from start to finish. I had no idea where to begin with 
                                publishing my first book, but they walked me through every step patiently. 
                                I can't wait to see it live on Amazon!”</p>
                            <div class="testimonial-disc">
								<div class="row">
									
									<div class="col-md-12">
										<div class="testimonial-inner-content p-0">
											<h3>Sophie Devine</h3>
										</div>

										<div class="py-2 ">
											<i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
											<i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
											<i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
											<i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
											<i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
										</div>
									</div>
								</div>
                                <!-- <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank">
									<img src="/assets/images/trustpilot-logo.svg"
                                        class="img-fluid" alt="Bookora Publishing">
									</a></div> -->
                                <!-- <div class="col testimonial-inner-content p-0">
                                    <h3>Sophie Devine </h3>
                                </div>

								<div class="text-center py-2 ">
                               <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                               <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                               <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                               <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                               <i class="fa fa-star" aria-hidden="true" style="color: #f7be27;"></i>
                            </div> -->
							</div>
							
						</div>
					</div>
					<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>I was hesitant about the cost…</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“I was hesitant about the cost at first but the quality of work completely justified it. The editing was thorough, the formatting was clean, 
								and the whole team kept me updated at every stage. Publishing a book felt impossible before, bookorapublishing made it feel easy.”</p>
							<div class="testimonial-disc">
								<div class="row">
									<div class="col-md-4 testimonial-icon-img"><a href="https://www.bark.com/en/us/company/bookora-publishing/N0kege/" target="blank"><img src="/assets/images/bark-logo.svg" class="img-fluid bark-new" alt="Bookora Publishing"></a></div>
									<div class="col-md-8">
										<div class="testimonial-inner-content p-0">
											<h3>Sam Willson </h3>
										</div>

										<div class="py-2 ">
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
					<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>I came to bookorapublishing feeling overwhelmed...</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“I came to bookorapublishing feeling overwhelmed, but they made the entire process feel manageable. Every question I had was answered clearly and quickly. The 
								final manuscript was polished beautifully and the cover design was exactly what I had imagined. I'll definitely be coming back for my next book.”</p>
							<div class="testimonial-disc">
								<div class="row">
									<div class="col-md-4 testimonial-icon-img"><a href="https://www.bark.com/en/us/company/bookora-publishing/N0kege/" target="blank"><img src="/assets/images/bark-logo.svg" class="img-fluid bark-new" alt="Bookora Publishing"></a></div>
									<div class="col-md-8">
										<div class="testimonial-inner-content p-0">
											<h3>Daniel Wellington</h3>
										</div>

										<div class="py-2 ">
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
					<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>My experience was completely stress…</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“My experience was completely stress free. Initially I was skeptical, I had never worked with an online publisher before. But they proved to be
								 professional, trustworthy, and reliable. They always responded quickly to my messages. The costs are very reasonable. Highly recommend!”</p>
							<div class="testimonial-disc">
								<div class="row">
								<!-- <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></a></div> -->
									<div class="col-md-12">
										<div class="testimonial-inner-content p-0">
											<h3>Harry Kane</h3>
										</div>

										<div class="py-2 ">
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
					<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>I am very happy because I chose the…</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“I am very happy because I chose the right people. Everything and everyone was perfect. The attention to detail 
								was something I didn't expect at this price point. A special thanks to the entire editorial team for making this so smooth.”</p>
							<div class="testimonial-disc">
								<div class="row">
								<!-- <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></a></div> -->
									<div class="col-md-12">
										<div class="testimonial-inner-content p-0">
											<h3>Jayden wall</h3>
										</div>

										<div class="py-2 ">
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
					<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>Anton and his team is a Become an author has never been easy but ghostwriting services made my dream come true.bunch of…</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“Anton and his team is a bunch of absolute professionals. They really know how to maintain the quality of work while working under a tight deadline. They made my dream of becoming one of the top-rated published author come true. They are top experts with a lot of creative ideas and took care of everything from finalizing the plot to designing and publishing. They revised the draft a few times till I was 100% satisfied.”</p>
							<div class="testimonial-disc">
								<div class="row">
								<!-- <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></a></div> -->
									<div class="col-md-12">
										<div class="testimonial-inner-content p-0">
											<h3>Elvin Norbert</h3>
										</div>

										<div class="py-2 ">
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
					
					
					
						<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>I hired them to publish my book on Amazon, and…</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“I hired them to publish my book on Amazon, and I’m glad that I picked them because of the results. My children’s book has been performing well and it is all thanks to Bookora Publishing.”</p>
							<div class="testimonial-disc">
								<div class="row">
								<!-- <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></a></div> -->
									<div class="col-md-12">
										<div class="testimonial-inner-content p-0">
											<h3>Chelsea Griffin</h3>
										</div>

										<div class="py-2 ">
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
					
					
						<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>I found out about them through an acquaintance and gave…</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“I found out about them through an acquaintance and gave them a shot after reading his book. So far, I’m happy with their e-book writing services and I’d like to continue working with them in the long term.”</p>
							<div class="testimonial-disc ">
								<div class="row">
								<!-- <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></a></div> -->
									<div class="col-md-12">
										<div class="testimonial-inner-content p-0">
											<h3>Adam McCain</h3>
										</div>

										<div class="py-2 ">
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
					
						<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>Working with American writers was overall a pleasant …</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“Working with American writers was overall a pleasant experience. I had my papers edited by someone who knew about the subject and that was a huge plus for me as it allowed me to discuss and make necessary changes.”</p>
							<div class="testimonial-disc ">
								<div class="row">
								<!-- <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></a></div> -->
									<div class="col-md-12">
										<div class="testimonial-inner-content p-0">
											<h3>Merissa</h3>
										</div>

										<div class="py-2 ">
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
					
						<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>They are a nice group of professionals …</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“They are a nice group of professionals who do not charge insane amounts of money for editing. I’m glad I’ve found a go-to company for all my editing and proofreading needs.”</p>
							<div class="testimonial-disc ">
								<div class="row">
								<!-- <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></a></div> -->
									<div class="col-md-12">
										<div class="testimonial-inner-content p-0">
											<h3>Oliver Finn</h3>
										</div>

										<div class="py-2 ">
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
					
						<div class="item">
						<div class="testimonial-inner">
							<img src="/assets/images/testimonial-arrow.webp" class="img-fluid" alt="Bookora Publishing" style="width:	50px;">
							<h4>These guys have done a great work …</h4>
							<img src="/assets/images/line-3.svg" class="img-fluid py-2" alt="Bookora Publishing" style="width: 60px;">
							<p>“These guys have done a great work for me. They have very professionally written my book and published it on various platforms. I am too happy working with them and will definitely recommend them to other. They have very cooperative and skilled writers. Thanks for the work.!”</p>
							<div class="testimonial-disc ">
								<div class="row">
								<!-- <div class="col-md-4 testimonial-icon-img"><a href="https://www.trustpilot.com/review/bookorapublishing.com" target="_blank"><img src="/assets/images/trustpilot-logo.svg" class="img-fluid" alt="Bookora Publishing"></a></div> -->
									<div class="col-md-12">
										<div class="testimonial-inner-content p-0">
											<h3>Jonathan Pope</h3>
										</div>

										<div class="py-2 ">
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
					PREVIOUS CARDS END --}}


					
				</div>
			</div>
		</div>
	</div>
</section><!-- Testimonial End -->