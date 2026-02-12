@extends('layouts.front')

@section('content') 


   <!-- content start -->
	<div class="content">
		<div class="banner-video">
			<div class="video-sec">
				<div class="video-block">
						@if( isset($section['Banner-Video']) && $section['Banner-Video']!="" && file_exists("uploads/".$section['Banner-Video']))  
			            <video id="myVideo" loop muted autoplay playsinline  >
			              <source src="{{ config('app.url').'/uploads/'.$section['Banner-Video'] }}" type="video/mp4">
			            </video>
			          @else
			            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
			          @endif 
				</div>
			</div>
		</div>

		<div class="metal-print split-panel">
			<div class="container">
				<div class="text-block">
					<div class="title" data-aos="fade-up" data-aos-offset="50" data-aos-delay="200"
						data-aos-duration="1000" data-aos-easing="ease-in-out">
						<h2>Split Panels</h2>
					</div>
					<p data-aos="fade-up" data-aos-offset="50" data-aos-delay="200" data-aos-duration="1000"
						data-aos-easing="ease-in-out">{!!nl2br($section['Introduction-Text'])!!}</p>
				</div>
			</div>
		</div>

		<div class="grid-main">
			<div class="grid-block">
				<div class="g-label">
					Grid 1
				</div>
				<div class="feature-video">
					<div class="video-block">
						@if( isset($section['Grid-1']) && $section['Grid-1']!="" && file_exists("uploads/".$section['Grid-1']))  
			            <video id="myVideo" loop muted autoplay playsinline  >
			              <source src="{{ config('app.url').'/uploads/'.$section['Grid-1'] }}" type="video/mp4">
			            </video>
			          @else
			            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
			          @endif
					</div>
				</div>
			</div>
			<div class="grid-block">
				<div class="g-label">
					Grid 2
				</div>
				<div class="feature-video">
					<div class="video-block">
						@if( isset($section['Grid-2']) && $section['Grid-2']!="" && file_exists("uploads/".$section['Grid-2']))  
			            <video id="myVideo" loop muted autoplay playsinline  >
			              <source src="{{ config('app.url').'/uploads/'.$section['Grid-2'] }}" type="video/mp4">
			            </video>
			          @else
			            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
			          @endif
					</div>
				</div>
			</div>
			<div class="grid-block">
				<div class="g-label">
					Grid 3
				</div>
				<div class="feature-video">
					<div class="video-block">
						@if( isset($section['Grid-3']) && $section['Grid-3']!="" && file_exists("uploads/".$section['Grid-3']))  
			            <video id="myVideo" loop muted autoplay playsinline  >
			              <source src="{{ config('app.url').'/uploads/'.$section['Grid-3'] }}" type="video/mp4">
			            </video>
			          @else
			            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
			          @endif
					</div>
				</div>
			</div>
		</div>

		<div class="no-framing">
			<div class="container">
				<div class="text-block">
					<div class="title" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
						data-aos-duration="1000" data-aos-easing="ease-in-out">
						<h2>Easy <span>Installation</span></h2>
					</div>
				</div>
			</div>
			<div class="feature-video">
				<div class="video-block">
					@if( isset($section['Easy-Installation']) && $section['Easy-Installation']!="" && file_exists("uploads/".$section['Easy-Installation']))  
			            <video id="myVideo" loop muted autoplay playsinline  >
			              <source src="{{ config('app.url').'/uploads/'.$section['Easy-Installation'] }}" type="video/mp4">
			            </video>
			          @else
			            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
			          @endif
				</div>
			</div>
		</div>


		<div class="commercials">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-sm-12 col-md-6 col-lg-7 col-xl-6 col-xxl-5">
						<div class="text-block m-auto mw-100" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
							data-aos-duration="1000" data-aos-easing="ease-in-out">
							<div class="section-title text-center">
								<h2>Commercials</h2>
							</div>
							
							<div class="price">
								<h6>Split Panel - Any Grid Layout</h6>

								<div class="price-box">
									<h2>
										3875 ₹
									</h2>
									<p>inclusive of GST Rates</p>
								</div>
							</div>
							<a href="{{route('pro-member')}}">Pro Members <img src="{{ asset('front-assets/images/caret.png')}}" alt="arrow" class="img-fluid"></a>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
	<!-- content end -->

	@include('order-enquire-content') 

@endsection
