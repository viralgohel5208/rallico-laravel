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

    <div class="metal-print">
      <div class="container">
        <div class="text-block">
          <div class="title" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
          data-aos-duration="1000" data-aos-easing="ease-in-out">
            <h2>HD Metal Prints</h2>
          </div>
          <p data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
          data-aos-duration="1000" data-aos-easing="ease-in-out">{!!nl2br($section['HD-Metal-Prints'])!!}</p>
        </div>
      </div>
      <div class="video-block">
          @if( isset($section['HD-Metal-Prints-Video']) && $section['HD-Metal-Prints-Video']!="" && file_exists("uploads/".$section['HD-Metal-Prints-Video']))  
            <video id="myVideo" loop muted autoplay playsinline  >
              <source src="{{ config('app.url').'/uploads/'.$section['HD-Metal-Prints-Video'] }}" type="video/mp4">
            </video>
          @else
            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
          @endif
      </div>

      <div class="features">
        <div class="feature-block">
          <div class="container">
            <div class="text-block">
              <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-7">
                  <div class="title" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
                  data-aos-duration="1000" data-aos-easing="ease-in-out">
                    <h2>Unmatched</h2>
                    <h3><span>Color</span>
                      Vibrance</h3>
                  </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-5">
                  <p data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
                  data-aos-duration="1000" data-aos-easing="ease-in-out">{!!nl2br($section['Unmatched-Color-Vibrance'])!!}</p>
                </div>
              </div>

            </div>
          </div>

          <div class="video-block">
          @if( isset($section['Unmatched-Color-Vibrance-Video']) && $section['Unmatched-Color-Vibrance-Video']!="" && file_exists("uploads/".$section['Unmatched-Color-Vibrance-Video']))  
            <video id="myVideo" loop muted autoplay playsinline  >
              <source src="{{ config('app.url').'/uploads/'.$section['Unmatched-Color-Vibrance-Video'] }}" type="video/mp4">
            </video>
          @else
            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
          @endif
           
        </div>

        <div class="feature-block interior-block">
          <div class="container">
            <div class="text-block">
              <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-7">
                  <div class="title" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
                  data-aos-duration="1000" data-aos-easing="ease-in-out">
                    <h2>Amazing
                    </h2>
                    <h3><span>Wall Displays & <br> Interiors</span></h3>
                  </div>
                </div>
                <div class="col-sm-12 col-md-12 col-lg-5">
                  <p data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
                  data-aos-duration="1000" data-aos-easing="ease-in-out">{!!nl2br($section['Amazing-Wall-Displays-Interiors'])!!}</p>
                </div>
              </div>

            </div>
          </div>

          <div class="video-block">
            @if( isset($section['Amazing-Wall-Displays-Interiors-Video']) && $section['Amazing-Wall-Displays-Interiors-Video']!="" && file_exists("uploads/".$section['Amazing-Wall-Displays-Interiors-Video']))  
              <video id="myVideo" loop muted autoplay playsinline  >
                <source src="{{ config('app.url').'/uploads/'.$section['Amazing-Wall-Displays-Interiors-Video'] }}" type="video/mp4">
              </video>
            @else
              <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
            @endif

               
          </div>
        </div>
      </div>


    </div>

    <div class="priting-banner">
      <div class="priting-text">
        <div class="container">
          <div class="title" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
          data-aos-duration="1000" data-aos-easing="ease-in-out">
            <h2>Printing <span>your
                photos have
                never been this</span>
              exciting</h2>
          </div>
        </div>
      </div>
      <div class="paralax-img">
        
        @if( isset($section['Printing-your-photos']) && file_exists("uploads/".$section['Printing-your-photos']))
          <img src="{{ config('app.url').'/uploads/'.$section['Printing-your-photos'] }}" alt="banner" class="img-fluid">
        @else 
         <img src="{{ asset('front-assets/images/printing-img')}}.png" alt="print" class="img-fluid">
        @endif
      </div>
    </div>

    <div class="transfixed-sec">
      <div class="container">
        <div class="text-block">
          <div class="title" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
          data-aos-duration="1000" data-aos-easing="ease-in-out">
            <h2>You will be
              <span>Visually Transfixed</span>
            </h2>
          </div>
        </div>
      </div>

      <div class="video-block">
        @if( isset($section['Visually-Transfixed-Video']) && $section['Visually-Transfixed-Video']!="" && file_exists("uploads/".$section['Visually-Transfixed-Video']))  
            <video id="myVideo" loop muted autoplay playsinline  >
              <source src="{{ config('app.url').'/uploads/'.$section['Visually-Transfixed-Video'] }}" type="video/mp4">
            </video>
          @else
            <img src="{{ asset('front-assets/images/contact-banner.png')}}" alt="banner" class="img-fluid">
          @endif
         
      </div>

      <?php /* <div class="transist-block">
        <div class="t-image" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
        data-aos-duration="1000" data-aos-easing="ease-in-out">
          <img src="{{ asset('front-assets/images/t1.png')}}" alt="transfixed-sec" class="img-fluid">

          <div class="t-text" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
          data-aos-duration="1000" data-aos-easing="ease-in-out">
            <p>Perfect Visuals that make it more rich colors and giving a depth</p>
          </div>
        </div>


        <div class="transist-detail">
          <h2 data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
          data-aos-duration="1000" data-aos-easing="ease-in-out">The Woww
            Factor</h2>

            <div class="video-block">6
              <video id="myVideo" loop muted autoplay playsinline>
                <source src="{{ asset('front-assets/images/video.mp4')}}" type="video/mp4">
              </video>
            </div>

        </div>
      </div>
      <div class="transist-block amazing-block">
        <div class="t-image" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
        data-aos-duration="1000" data-aos-easing="ease-in-out">
          <img src="{{ asset('front-assets/images/t2.png')}}" alt="transfixed-sec" class="img-fluid">

          <div class="t-text" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
          data-aos-duration="1000" data-aos-easing="ease-in-out">
            <p>Perfect Visuals that make it more rich colors and giving a depth</p>
          </div>
        </div>


        <div class="transist-detail" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
        data-aos-duration="1000" data-aos-easing="ease-in-out">
          <h2>Amazing 
          <span>Wall Displays & 
            Interiors</span></h2>

            <div class="video-block">7
              <video id="myVideo" loop muted autoplay playsinline>
                <source src="{{ asset('front-assets/images/video.mp4')}}" type="video/mp4">
              </video>
            </div>

        </div>
      </div>
      <div class="transist-block science-block">
        
        <div class="transist-detail" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
        data-aos-duration="1000" data-aos-easing="ease-in-out">
          <h2>
            <span>not just art,</span>
            Science of 
            Printing 
          </h2>

            <div class="video-block">8
              <video id="myVideo" loop muted autoplay playsinline>
                <source src="{{ asset('front-assets/images/video.mp4')}}" type="video/mp4">
              </video>
            </div>

        </div>
      </div> */ ?>
    </div>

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
      
    @include('slider-section')     
 
    <div class="metal-link">
      <a href="{{ route('metal-print') }}">Know More about Metal Prints <img src="{{ asset('front-assets/images/arrow.png')}}" alt="arrow" class="img-fluid"></a>
    </div>

    @include('order-enquire-content')     
    <!-- introductory Modal start -->
    <div class="modal fade introductory-modal" id="introductoryModal" tabindex="-1" aria-labelledby="introductoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="background-image: url(https://rallico.com/front-assets/images/discount-offer-pop-up-copy.jpg);">
                <div class="modal-body">
                    <div class="modal-inner">
                        <div class="row flex-column">
                            <div class="col-6 align-self-md-end">
                                <button type="button" class="modal-close-btn" data-bs-dismiss="modal" aria-label="Close"><i class="fas fa-times-circle"></i></button>
                                <img class="rallicologo d-none d-md-block" src="https://rallico.com/front-assets/images/rallico-logo.png" width="203" />
                            </div>
                            <div class="col-6">
                                <img class="rallicologo d-md-none" src="https://rallico.com/front-assets/images/rallico-logo-color.png" width="203" />
                                <h2>10% <small>OFF</small></h2>
                                <div class="text">Introductory<br> Offer</div>
                                <div class="btn"><span>HD Metal Prints</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  <!-- introductory Modal end -->
  </div>
@endsection