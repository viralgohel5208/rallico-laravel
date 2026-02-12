@extends('layouts.front')

@section('content') 



	<!-- content start -->
	<div class="content">
		<div class="banner-video">
			<div class="video-sec">
				<div class="video-block">
					@if( isset($section['banner-video']) && $section['banner-video']!="" && file_exists("uploads/".$section['banner-video']))  
			            <video id="myVideo" loop muted autoplay playsinline  >
			              <source src="{{ config('app.url').'/uploads/'.$section['banner-video'] }}" type="video/mp4">
			            </video>
			          @else
			            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
			          @endif
					 
				</div>
			</div>
		</div>

		<div class="metal-print-main">
			<div class="intro-sec">
				<div class="container">
					<div class="row">
						<div class="col-sm-12 col-md-6">
							<div class="title" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
							data-aos-duration="1000" data-aos-easing="ease-in-out">
								<h2><span>Introducing</span>HD Metal Prints</h2>
							</div>
							<p data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
							data-aos-duration="1000" data-aos-easing="ease-in-out">{!!nl2br($section['Intro-HD-Metal-Prints'])!!}</p>
						</div>
						<div class="col-sm-12 col-md-6">
							<div class="intro-img" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
							data-aos-duration="1000" data-aos-easing="ease-in-out">
								@if( isset($section['HD-Metal-Prints-image']) && $section['HD-Metal-Prints-image']!="" && file_exists("uploads/".$section['HD-Metal-Prints-image']))
									<img src="{{ config('app.url').'/uploads/'.$section['HD-Metal-Prints-image'] }}" alt="intro" class="img-fluid">
								@else
									<img src="{{ asset('front-assets/images/intro.png')}}" alt="intro" class="img-fluid">
								@endif

							</div>
						</div>
					</div>
				</div>

			</div>

			<div class="feature-video">
				<div class="video-block">
					  @if( isset($section['HD-Metal-Prints-Video']) && $section['HD-Metal-Prints-Video']!="" && file_exists("uploads/".$section['HD-Metal-Prints-Video']))  
			            <video id="myVideo" loop muted autoplay playsinline  >
			              <source src="{{ config('app.url').'/uploads/'.$section['HD-Metal-Prints-Video'] }}" type="video/mp4">
			            </video>
			          @else
			            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
			          @endif 
				</div>
			</div>


			<div class="easy-hanging">
				<div class="container">
					<div class="row align-items-center">
						<div class="col-sm-12 col-md-12 col-lg-5">
							<div class="hang-text">
								<div class="title" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">
									<h2>Easy 
										<span>Hanging</span></h2>
								</div>
								<p data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">{!!nl2br($section['Easy-Hanging'])!!}</p>
							</div>
						</div>
						<div class="col-sm-12 col-md-12 col-lg-7">
							<div class="video-block" id="video-container">
								  @if( isset($section['Easy-Hanging-Video']) && $section['Easy-Hanging-Video']!="" && file_exists("uploads/".$section['Easy-Hanging-Video']))  
						            <video id="video" preload="metadata" poster="{{ config('app.url').'/uploads/'.$section['Easy-Hanging-video-poster'] }}" >
						              <source src="{{ config('app.url').'/uploads/'.$section['Easy-Hanging-Video'] }}" type="video/mp4">
						            </video>
						          @else
						            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
						          @endif

						          

								<div title="Play video" class="play-button" id="circle-play">
									<img src="{{ asset('front-assets/images/play.png')}}" alt="play" 
									class="img-fluid">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="image-block">
				@if( isset($section['Rounded-Edges-Banner']) && $section['Rounded-Edges-Banner']!="" && file_exists("uploads/".$section['Rounded-Edges-Banner']))
					<img src="{{ config('app.url').'/uploads/'.$section['Rounded-Edges-Banner'] }}" alt="gif-image" class="img-fluid">
				@else 
					<img src="{{ asset('front-assets/images/gif-image.png')}}" alt="gif-image" class="img-fluid">
				@endif
			</div>

			<div class="round-edge">
				<div class="container">
					<div class="row">
						<div class="col-sm-12 col-md-12 col-lg-6">
							<div class="text-block">
								<div class="title" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">
									<h2>Rounded <br>
										Edges <span>for</span> </h2>
										<span>Smooth Finish</span>
								</div>
								<div class="edge-img d-block d-md-none" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">
									<img src="{{ asset('front-assets/images/edge-img.png')}}" alt="edge-image" class="img-fluid">
								</div>
								<p data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">{!!nl2br($section['Rounded-Edges'])!!}</p>
							</div>
						</div>
						<div class="col-sm-12 col-md-12 col-lg-6">
							<div class="edge-img d-none d-md-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
							data-aos-duration="1000" data-aos-easing="ease-in-out">
								@if( isset($section['Rounded-Edges-image']) && $section['Rounded-Edges-image']!="" && file_exists("uploads/".$section['Rounded-Edges-image']))
									<img src="{{ config('app.url').'/uploads/'.$section['Rounded-Edges-image'] }}" alt="gif-image" class="img-fluid">
								@else  
									<img src="{{ asset('front-assets/images/edge-img.png') }}" alt="edge-image" class="img-fluid">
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
							<h2>No Framing <span>Required</span></h2>							
						</div>
						<p data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
						data-aos-duration="1000" data-aos-easing="ease-in-out">{!!nl2br($section['No-Framing'])!!}</p>
					</div>
				</div>
			</div>

			<div class="feature-video">
				<div class="video-block">
					@if( isset($section['No-Framing-Video']) && $section['No-Framing-Video']!="" && file_exists("uploads/".$section['No-Framing-Video']))  
			            <video id="myVideo" loop muted autoplay playsinline  >
			              <source src="{{ config('app.url').'/uploads/'.$section['No-Framing-Video'] }}" type="video/mp4">
			            </video>
			          @else
			            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
			          @endif  
				</div>
			</div>

			<div class="experience">
				<div class="container">
					<div class="row align-items-center">
						<div class="col-sm-12 col-md-12 col-lg-6">
							<div class="title" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
							data-aos-duration="1000" data-aos-easing="ease-in-out">
								<span>RALLICO<sup>TM</sup> </span>
								<h2>eXPERIENCE</h2>
							</div>
						</div>
						<div class="col-sm-12 col-md-12 col-lg-6">
							<div class="text-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
							data-aos-duration="1000" data-aos-easing="ease-in-out">
								<p>{!!nl2br($section['RALLICOTM-eXPERIENCE'])!!}</p>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- <div class="canvas-print">
				<div class="container">
					@foreach($experience as $value )
					<div class="canvas-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
					data-aos-duration="1000" data-aos-easing="ease-in-out">
						<h3><span>Rallico HD Metal</span> vs Canvas Print</h3>
						<div class="canvas-img">
							<img src="{{ config('app.url').'/'.$value->file}}" alt="canvas-block" class="img-fluid">
						</div>
					</div>
					@endforeach

				</div>
			</div> -->

			<div class="commercials">
				<div class="container">
					<div class="row">
						<div class="col-sm-12 col-md-12 col-lg-5">
							<div class="text-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
							data-aos-duration="1000" data-aos-easing="ease-in-out">
								<div class="section-title" >
									<h2>Commercials</h2>
								</div>
								<p>Given rates are inclusive of GST Rates
									Sizes mentioned are in Inches</p>

									<!-- <a href="{{route('pro-member')}}">Pro Members <img src="{{ asset('front-assets/images/caret.png')}}" alt="arrow" class="img-fluid"></a> -->
							</div>
						</div>
						<div class="col-sm-12 col-md-12 col-lg-7">
							<div class="commercial-table">
								<div class="row">
									<div class="col-sm-12 col-md-6 col-lg-7">
										<div class="single-table" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
										data-aos-duration="1000" data-aos-easing="ease-in-out">
											<div class="table-title">
												<h3>Landscapes</h3>
												<span>In Inches</span>
											</div>
											<table class="table">

												<tbody>
													@foreach($price as $val) @if($val->category=="Landscapes")
														<tr><td>{{$val->size}}</td><td> {{$val->new_price}} ₹</td></tr>
													@endif @endforeach
													
												</tbody>
											</table>
										</div>
									</div>
									<div class="col-sm-12 col-md-6 col-lg-5">
										<div class="single-table" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
										data-aos-duration="1000" data-aos-easing="ease-in-out">
											<div class="table-title">
												<h3>Portraits</h3>
												<span>In Inches</span>
											</div>
											<table class="table">

												<tbody>
													@foreach($price as $val) @if($val->category=="Portraits")
														<tr><td>{{$val->size}}</td><td> {{$val->new_price}} ₹</td></tr>
													@endif @endforeach
												</tbody>
											</table>
										</div>
										<!-- <div class="single-table" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
										data-aos-duration="1000" data-aos-easing="ease-in-out">
											<div class="table-title">
												<h3>Panaroma</h3>
												<span>In Inches</span>
											</div>
											<table class="table">
	
												<tbody>
													@foreach($price as $val) @if($val->category=="Panaroma")
														<tr><td>{{$val->size}}</td><td> {{$val->new_price}} ₹</td></tr>
													@endif @endforeach
												</tbody>
											</table>
										</div> -->
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div> 

	@include('slider-section') 
    <?php /*
	<div class="metal-link">
		<a href="{{ route('pro-member') }}">Check <span>Pro Member</span> Rates</a>
	</div>
	*/ ?>

	 @include('order-enquire-content') 

@endsection
