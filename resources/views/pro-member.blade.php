@extends('layouts.front')

@section('content') 


	<!-- content start -->
	<div class="content">
		<div class="pro-member-single">
			<div class="pro-member-banner">
				<div class="container">
					<div class="row">
						<div class="col-sm-12 col-md-5">
							<div class="member-left">
								<h2 data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">Be a <span>Pro Member</span></h2>
								<p data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">{!!nl2br($section['Be-a-Pro-Member'])!!}</p>
								<ul data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">
									<li>Amazing Discount on Large Prints</li>
									<li>No Membership Fees</li>
									<li>Direct Drop Shipping to your customers</li>
	
								</ul>
								<div class="logo" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">
									<img src="{{ asset('front-assets/images/red-logo.png')}}" alt="logo" class="img-fluid">
								</div>

							</div>
						</div>
						<div class="col-sm-12 col-md-7">
							<div class="member-text">
								<ul data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">
									<li>photographers</li>
									<li>artists</li>
									<li>interior designers</li>
									<li>print labs</li>
									<li>illustrators</li>
									<li>photo studios</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="member-tools">
				<div class="container">
					<div class="row">
						<div class="col-sm-12 col-md-12 col-lg-12">
							<div class="" id="basicExample">
								@foreach($gallery as $key => $image)
									 

									<a href="{{ config('app.url').'/'.$image->file}}" title="{{$image->name}}">
								        <img alt="{{$image->name}}" src="{{ config('app.url').'/'.$image->file}}"/>
								    </a>
								@endforeach
							</div>
						</div>
						<!-- <div class="col-sm-12 col-md-6 col-lg-7">
							<div class="tools-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
				data-aos-duration="1000" data-aos-easing="ease-in-out">
								<img src="{{ asset('front-assets/images/tool2.png')}}" alt="tool" class="img-fluid">
								<div class="t-detail">
									<span>Artists</span>
								</div>
							</div>
						</div>
						<div class="col-sm-12 col-md-6 col-lg-7">
							<div class="tools-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
				data-aos-duration="1000" data-aos-easing="ease-in-out">
								<img src="{{ asset('front-assets/images/tool3.png')}}" alt="tool" class="img-fluid">
								<div class="t-detail">
									<span>Illustrators </span>
								</div>
							</div>
						</div>
						<div class="col-sm-12 col-md-6 col-lg-5">
							<div class="tools-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
				data-aos-duration="1000" data-aos-easing="ease-in-out">
								<img src="{{ asset('front-assets/images/tool4.png')}}" alt="tool" class="img-fluid">
								<div class="t-detail">
									<span>Interior Designers </span>
								</div>
							</div>
						</div>
						<div class="col-sm-12 col-md-6 col-lg-8">
							<div class="tools-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
				data-aos-duration="1000" data-aos-easing="ease-in-out">
								<img src="{{ asset('front-assets/images/tool5.png')}}" alt="tool" class="img-fluid">
								<div class="t-detail">
									<span>Print Labs</span>
								</div>
							</div>
						</div>
						<div class="col-sm-12 col-md-6 col-lg-4">
							<div class="tools-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
				data-aos-duration="1000" data-aos-easing="ease-in-out">
								<img src="{{ asset('front-assets/images/tool6.png')}}" alt="tool" class="img-fluid">
								<div class="t-detail">
									<span>Photo Studios</span>
								</div>
							</div>
						</div> -->
					</div>
				</div>
			</div>

			<div class="commercials">
				
				<div class="container">
					<div class="member-commercials">
						<div class="member-inner">
							<div class="row">
								<div class="col-sm-12 col-md-6 col-lg-7">
									<div class="text-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
									data-aos-duration="1000" data-aos-easing="ease-in-out">
										<div class="section-title">
											<h2>Commercials</h2>
										</div>
										<p>Given rates are inclusive of GST Rates
											Pro Members enjoy good discount rates on Large format HD Metal Prints.
											
											</p>
										<p>Custom size prints can be ordered too on Large Prints.</p>
										<a href="{{route('pro-member-form')}}" class="btn btn-primary">Become a Pro Member</a>
									</div>
								</div>
								<div class="col-sm-12 col-md-6 col-lg-5">
									@include('commercials-section')  
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
	<!-- content end -->
	
	 @include('order-enquire-content') 


@endsection

@section('script')

  <link href="{{ asset('front-assets/css/justifiedGallery.min.css') }}" rel="stylesheet">
<script src="{{ asset('front-assets/js/jquery.justifiedGallery.min.js')}}"></script>
<script type="text/javascript">
	$("#basicExample").justifiedGallery({
		rowHeight : 380,
	    //lastRow : 'nojustify',
	    //maxRowsCount :2 ,
	    //lastRow : 'justify',
	    margins : 20,
	    border : 0
	});
</script>

@endsection