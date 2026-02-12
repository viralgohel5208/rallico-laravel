@extends('layouts.front')

@section('content') 

<!-- content start -->
	<div class="content">
		<div class="pro-member-main">
			<div class="member-banner">
				<div class="container">
					<div class="row">
						<div class="col-sm-12 col-md-6">
							<div class="member-logo">
								<img src="{{ asset('front-assets/images/member-logo.png')}}" alt="member" class="img-fluid" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">

								<div class="text" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
								data-aos-duration="1000" data-aos-easing="ease-in-out">
									<h2>Pro <br> Member</h2>
									<p>REGISTRATION FORM</p>
								</div>
							</div>
						</div>
						<div class="col-sm-12 col-md-6">
							<div class="member-text" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
							data-aos-duration="1000" data-aos-easing="ease-in-out">
								<p>Be a pro member and avail 15% discount on <br>
									Large Format Rallico HD Metal Prints</p>
								<p>No Cost for Registering as a Pro Member</p>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="member-form">
				<div class="container">
					 
					<form  method="post" action="{{ route('pro-member-form.store') }}" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
					data-aos-duration="1000" data-aos-easing="ease-in-out">
						 @csrf
						<div class="row justify-content-center">
							<div class="col-sm-12 col-md-6 col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="Full Name" name="name" id="name" required >
								</div>
							</div>
							<div class="col-sm-12 col-md-6 col-lg-6">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="E Mail ID" name="email" id="email" required>
								</div>
							</div>
							<div class="col-sm-12 col-md-12 col-lg-12">
								<div class="form-group checkbox-group">
									<span class="iam">I am a </span>
									<div class="form-check">
										<input class="form-check-input" type="checkbox" name="profession[]" 
											value="Photographer" id="flexRadioDefault1">
										<label class="form-check-label" for="flexRadioDefault1">
											Photographer
										</label>
									</div>
									<div class="form-check">
										<input class="form-check-input" type="checkbox" name="profession[]" 
											value="Artist" id="flexRadioDefault2">
										<label class="form-check-label" for="flexRadioDefault2">
											Artist
										</label>
									</div>
									<div class="form-check">
										<input class="form-check-input" type="checkbox" name="profession[]" 
											value="Interior Designer" id="flexRadioDefault3">
										<label class="form-check-label" for="flexRadioDefault3">
											Interior Designer
										</label>
									</div>
									<div class="form-check">
										<input class="form-check-input" type="checkbox" name="profession[]" 
											value="Others" id="flexRadioDefault4">
										<label class="form-check-label" for="flexRadioDefault4">
											Others
										</label>
									</div>
								</div>
							</div>

							<div class="col-sm-12 col-md-4 col-lg-4">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="Mobile" name="mobile" id="mobile" required >
								</div>
							</div>
							<div class="col-sm-12 col-md-4 col-lg-4">
								<div class="form-group">

									<input type="text" class="form-control" placeholder="State" name="state" id="state" required >
									 
								</div>
							</div>
							<div class="col-sm-12 col-md-4 col-lg-4">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="City" name="city" id="city" required >
									 
								</div>
							</div>
							<div class="col-sm-12 col-md-8 col-lg-9">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="Address" name="address" id="address" required >
									 
								</div>
							</div>
							<div class="col-sm-12 col-md-4 col-lg-3">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="Pincode" name="pincode" id="pincode" required >
									 
								</div>
							</div>
							<div class="col-sm-12 col-md-9 col-lg-6">
								<div class="form-group text-center">
									<div class="gender-group">
										<div class="gender">
											<select  class="form-control form-select"  name="gender" id="gender" required>
												<option >Gender</option>
												<option value="Male">Male</option>
												<option value="Female">Female</option>
												<option value="Other">Other</option>
											</select>
										</div>
										<div class="date-select">
											<label for="">Date of birth</label>
											<div class="date-input">
												<input type="text" class="form-control" id="datepicker1" name="birthdate[d]" placeholder="dd" required >
												<input type="text" class="form-control" id="datepicker2" name="birthdate[m]" placeholder="mm" required >
												<input type="text" class="form-control" id="datepicker3" name="birthdate[y]" placeholder="yyyy" required >
											</div>
										</div>
									</div>

									<div class="form-check delivery-check">
										<input class="form-check-input" type="checkbox" value="1" name="same_address" id="flexCheckDefault">
										<label class="form-check-label" for="flexCheckDefault">
											Use the address given above as my default delivery address.
										</label>
									</div>
								</div>
							</div> 
							<div class="col-sm-12 col-md-12 col-lg-12">
								<div class="form-group gender-group form-group{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}"> 
		                            <div class="col-md- 6">
		                                {!! app('captcha')->display() !!}
		                                @if ($errors->has('g-recaptcha-response'))
		                                    <span class="help-block">
		                                        <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
		                                    </span>
		                                @endif
		                            </div>
		                        </div>
		                       </div>
							<div class="col-sm-12 col-md-12 col-lg-12">
								<div class="form-group text-center">
									<button type="submit" class="btn-submit">Submit</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>

			<div class="commercials member-commercials">
				 
				<div class="container">
					<div class="row">
						<div class="col-sm-12 col-md-6 col-lg-7">
							<div class="text-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
							data-aos-duration="1000" data-aos-easing="ease-in-out">
								<div class="section-title">
									<h2>Commercials</h2>
								</div>
								<p>Given rates are inclusive of GST Rates</p>
								<p>Commercials do not include shipping cost.</p>
							</div>
						</div>
						<div class="col-sm-12 col-md-6 col-lg-5">
							 @include('commercials-section')  
						</div>
					</div>
				</div>
			</div>
			<div class="image-block">
				@if( isset($section['banner-image']) && file_exists("uploads/".$section['banner-image']))
					<img src="{{ config('app.url').'/uploads/'.$section['banner-image'] }}" alt="gif-image" class="img-fluid">
				@else 
					<img src="{{ asset('front-assets/images/gif-image.png')}}" alt="gif-image" class="img-fluid">
				@endif
			</div>

		</div>
	</div>
	<!-- content end -->

	 @include('order-enquire-content') 


@endsection

@section('script')
{!! NoCaptcha::renderJs() !!}
@endsection