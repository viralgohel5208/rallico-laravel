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

		<div class="metal-print">
			<div class="container">
				<div class="text-block">
					<div class="title" data-aos="fade-up" data-aos-offset="50" data-aos-delay="200"
						data-aos-duration="1000" data-aos-easing="ease-in-out">
						<h2>Cubicals</h2>
					</div>
					<p data-aos="fade-up" data-aos-offset="50" data-aos-delay="200" data-aos-duration="1000"
						data-aos-easing="ease-in-out">{!!nl2br($section['Introduction-Text'])!!}</p>
				</div>
			</div>
		</div>

		<div class="cubicals-main">
			<div class="cubical-block">
				<div class="row g-0 align-items-center">
					<div class="col-sm-12 col-md-4 col-lg-4">
						<div class="cub-left" data-aos="fade-up" data-aos-offset="50" data-aos-delay="200"
						data-aos-duration="1000" data-aos-easing="ease-in-out">
							<h2><sup>X</sup>4</h2>
							<h6>{{$section['Set-of-4-cubicals-text']}}</h6>
						</div>
					</div>
					<div class="col-sm-12 col-md-8 col-lg-8">
						<div class="video-block">
							@if( isset($section['Set-of-4-cubicals-video']) && $section['Set-of-4-cubicals-video']!="" && file_exists("uploads/".$section['Set-of-4-cubicals-video']))  
			            <video id="myVideo" loop muted autoplay playsinline  >
			              <source src="{{ config('app.url').'/uploads/'.$section['Set-of-4-cubicals-video'] }}" type="video/mp4">
			            </video>
			          @else
			            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
			          @endif
						</div>
					</div>
				</div>
			</div>
			<div class="cubical-block">
				<div class="row g-0 align-items-center">
					<div class="col-sm-12 col-md-4 col-lg-4">
						<div class="cub-left" data-aos="fade-up" data-aos-offset="50" data-aos-delay="200"
						data-aos-duration="1000" data-aos-easing="ease-in-out">
							<h2><sup>X</sup>6</h2>
							<h6>{{$section['Set-of-6-cubicals-text']}}</h6>
						</div>
					</div>
					<div class="col-sm-12 col-md-8 col-lg-8">
						<div class="video-block">
							@if( isset($section['Set-of-6-cubicals-video']) && $section['Set-of-6-cubicals-video']!="" && file_exists("uploads/".$section['Set-of-6-cubicals-video']))  
			            <video id="myVideo" loop muted autoplay playsinline  >
			              <source src="{{ config('app.url').'/uploads/'.$section['Set-of-6-cubicals-video'] }}" type="video/mp4">
			            </video>
			          @else
			            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
			          @endif
						</div>
					</div>
				</div>
			</div>
			<div class="cubical-block">
				<div class="row g-0 align-items-center">
					<div class="col-sm-12 col-md-4 col-lg-4">
						<div class="cub-left" data-aos="fade-up" data-aos-offset="50" data-aos-delay="200"
						data-aos-duration="1000" data-aos-easing="ease-in-out">
							<h2><sup>X</sup>8</h2>
							<h6>{{$section['Set-of-8-cubicals-text']}}</h6>
						</div>
					</div>
					<div class="col-sm-12 col-md-8 col-lg-8">
						<div class="video-block">
						@if( isset($section['Set-of-8-cubicals-video']) && $section['Set-of-8-cubicals-video']!="" && file_exists("uploads/".$section['Set-of-8-cubicals-video']))  
			            <video id="myVideo" loop muted autoplay playsinline  >
			              <source src="{{ config('app.url').'/uploads/'.$section['Set-of-8-cubicals-video'] }}" type="video/mp4">
			            </video>
			          @else
			            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
			          @endif
						</div>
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
				<div class="row   justify-content-center">
					<div class="col-sm-12 col-md-6 col-lg-5">
						<div class="text-block text-start" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
						data-aos-duration="1000" data-aos-easing="ease-in-out">
							<div class="section-title text-start" >
								<h2>Commercials</h2>
							</div>
							<p>Given rates are inclusive of GST Rates
								Sizes mentioned are in Inches</p>

								<!-- <a href="{{route('pro-member')}}">Pro Members <img src="{{ asset('front-assets/images/caret.png')}}" alt="arrow" class="img-fluid"></a> -->
						</div>
					</div>
					<div class="col-sm-12 col-md-6 col-lg-5">
						<div class="commercial-table">
							<div class="single-table" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
							data-aos-duration="1000" data-aos-easing="ease-in-out">
								<div class="table-title">
									<h3>Sizes</h3>
									<span>8 x 8 Inches / Cubical</span>
								</div>
								<table class="table">

									<tbody>
										<tr><td>4 Cubicals</td><td>  2400 ₹</td></tr>
										<tr><td>6 Cubicals</td><td>3150 ₹</td></tr>
										<tr><td>8 Cubicals</td><td>3650 ₹</td></tr>
									</tbody>
								</table>

							</div>
							<p>Extra Cubicals will cost 430 Inclusive of GST Rates</p>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
	<!-- content end -->

	@include('order-enquire-content') 

@endsection
