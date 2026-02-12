@extends('layouts.front')

@section('content') 


  	<!-- content start -->
	<div class="content">
		<div class="info-banner">
			<div class="banner-title">
				<h2>Information Desk</h2>
			</div>
		</div>

		<div class="info-tabing" data-aos="fade-up" data-aos-offset="50" data-aos-delay="200"
		data-aos-duration="1000" data-aos-easing="ease-in-out">
			<div class="container">
				<div class="row no-gutters">
					<div class="col-sm-12 col-md-4 col-lg-4 col-xl-3">
						<ul class="nav nav-pills" id="pills-tab" role="tablist">
							<?php $infoDetails=array(); ?>
							@foreach($infoDeskCategories as $key => $value)
								<li class="nav-item " role="presentation">
									<a class="nav-link {{($key=='about')?'active':''}}" id="{{$key}}-tab" data-bs-toggle="pill" href="#{{$key}}"
										role="tab" aria-controls="{{$key}}" aria-selected="true">{{$value}}</a>
								</li>
								<?php  

								foreach ($Infodesk as $k => $v) {
									 if($key==$v->category){

									 	$infoDetails[$key][] = $v;
									 }
								}
								 
								 ?>

							@endforeach 
 
						</ul>
					</div>
					<div class="col-sm-12 col-md-8 col-lg-8 col-xl-9">
						<div class="tab-content" id="pills-tabContent">
							
							@foreach($infoDetails as $key => $val)
								<div class="tab-pane fade {{($key=='about')?'active show':''}}" id="{{$key}}" role="tabpanel" aria-labelledby="{{$key}}-tab">
									<div class="tab-detail">
										@foreach($val as $details)
										<div class="detail-block">
											<h3>{{$details->question}}</h3>
											<p>{!!nl2br($details->answer)!!}</p>
										</div>
										@endforeach
									</div>
								</div>
							@endforeach
							 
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
<script type="text/javascript">
	function hash() {
	    if(window.location.hash){
		    var hash = window.location.hash.substring(1);
		    $('a[href="#'+hash+'"]').get(0).click()
	    }
	}   
	window.onload = function() {
	 	hash();
	};

	$(document).ready(function (e) {
	    $(".infoPg").click(function(){
	    	var link = $(this).prop("hash").substr(1);
	    	$('a[href="#'+link+'"]').get(0).click()
	    });
	});
</script>
@endsection