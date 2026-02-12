@extends('layouts.front')
@section('content') 
<!-- content start -->
<div class="content">
	<div class="image-banner">
		@if( isset($section['banner-image']) && file_exists("uploads/".$section['banner-image']))
			<img src="{{ config('app.url').'/uploads/'.$section['banner-image'] }}" alt="banner" class="img-fluid">
		@else
			<img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
		@endif
	</div>

	<div class="contact-sec">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-sm-12 col-md-12 col-lg-6">
					<div class="contact-form" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
					data-aos-duration="1000" data-aos-easing="ease-in-out">
						
				        <form id="contactus-form">
							<div class="form-group">
								<input type="text" placeholder="Full Name" class="form-control" name="name" id="name" required >
							</div>
							<div class="form-group">
								<input type="email" placeholder="Mail Id" class="form-control" name="email" id="email" required >
							</div>
							<div class="form-group">
								<input type="text" placeholder="Mobile" class="form-control" name="mobile" id="mobile" required >
							</div>
							<div class="form-group">
								<input type="text" placeholder="City" class="form-control"  name="city" id="city" required >
							</div>
							<div class="form-group">
								<textarea cols="10" rows="19" type="text" name="message" id="message"  required  placeholder="Message" class="form-control"></textarea>
							</div>
							<div class="form-group text-end">
								<button type="submit" class="btn-send btn">Send</button>
							</div>
							<p id="cf-response-message"></p>
						</form>
					</div>
				</div>
				<div class="col-sm-12 col-md-12 col-lg-6">
					<div class="contact-right">
						<div class="logo" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
						data-aos-duration="1000" data-aos-easing="ease-in-out">
							@if( isset($section['logo']) && file_exists("uploads/".$section['logo']))
								<img src="{{ config('app.url').'/uploads/'.$section['logo'] }}" alt="logo" class="img-fluid">
							@else
								<img src="{{ asset('front-assets/images/blue-logo.png')}}" alt="logo" class="img-fluid">
							@endif
						</div> 
						<p data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
						data-aos-duration="1000" data-aos-easing="ease-in-out">{!!nl2br($section['text'])!!}
						</p>

						<div class="social" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
						data-aos-duration="1000" data-aos-easing="ease-in-out">
							<h6>Follow Us</h6>
							<ul>
								<li>
									<a href="{{$globalSettings['facebook-link']}}" target="_blank" ><img src="{{ asset('front-assets/images/facebook-b.png')}}" alt="icon" class="img-fluid"></a>
								</li>
								<li>
									<a href="{{$globalSettings['instagram-link']}}" target="_blank" ><img src="{{ asset('front-assets/images/insta-b.png')}}" alt="icon" class="img-fluid"></a>
								</li>
								<li>
									<a href="{{$globalSettings['behance-link']}}" target="_blank" ><img src="{{ asset('front-assets/images/be-b.png')}}" alt="icon" class="img-fluid"></a>
								</li>
								<li>
									<a href="{{$globalSettings['youtube-link']}}" target="_blank" ><img src="{{ asset('front-assets/images/youtube-b.png')}}" alt="icon" class="img-fluid"></a>
								</li>
							</ul>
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
<script type="text/javascript">
    $(document).ready(function() {
        $('#contactus-form').submit(function(e) {
          e.preventDefault();
          var form = $("#contactus-form");
          $('.loading-overlay-spin').show();
            $.ajax({
                type: 'POST',
                url: '{{ route('contact.store') }}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: form.serialize(),
                dataType: 'json',
                success: function(response) {
                  if(response.success == true){
                    $('.loading-overlay-spin').hide();
                    $('#contactModal').modal('show');
                    document.getElementById("contactus-form").reset();
                  }else{
                    $('.loading-overlay-spin').hide();
                    $('#cf-response-message').text(response.message);
                  }
                },
                error: function(xhr, status, error) {
                  $('.loading-overlay-spin').hide();
                  console.error(xhr.responseText);
                }
            });
        });
    });
</script>
@endsection