<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="description" content="">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
  <title>@if( isset ( $section['Titla']) ){{$section['Titla']." | "}}@endif {{config('app.name')}}</title>
  <meta name="title" content="@if( isset ( $section['Titla']) ){{$section['Titla']}}@endif" />
  <meta name="keywords" content="@if( isset ( $section['Meta-tags']) ){{$section['Meta-tags']}}@endif" />
  <meta name="description" content="@if( isset ( $section['Meta-Description']) ){{$section['Meta-Description']}}@endif" />

  <!-- Favicon -->
  
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

  <!--<link rel="icon" sizes="16x16" href="/favicon.ico">-->
  <!--<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('front-assets/images/apple-touch-icon.png')}}">-->
  <!--<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('front-assets/images/favicon-32x32.png')}}">-->
  <!--<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('front-assets/images/favicon-16x16.png')}}">-->
  <link rel="manifest" href="{{ asset('front-assets/images/site.webmanifest')}}">
  <link rel="mask-icon" href="{{ asset('front-assets/images/safari-pinned-tab.svg')}}" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#da532c">
  <meta name="theme-color" content="#ffffff"> 
  <meta name="csrf-token" content="{{ csrf_token() }}" />

  <!-- Bootstrap -->
  <link href="{{ asset('front-assets/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('front-assets/css/slick.css') }}" rel="stylesheet">
  <link href="{{ asset('front-assets/css/bootstrap-datepicker.min.css') }}" rel="stylesheet">
  <link href="{{ asset('front-assets/css/aos.css') }}" rel="stylesheet">
  <!--=== Add By Designer ===-->
  <link href="{{ asset('front-assets/css/style.css') }}" rel="stylesheet">
  <link href="{{ asset('front-assets/fonts/fonts.css') }}" rel="stylesheet">
  <link href="{{ asset('front-assets/css/responsive.css') }}" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="{{ asset('front-assets/css/fontawesome.min.css') }}" rel="stylesheet">
  <!--=== Windows Phone JS Code Start ===-->
  <script type="text/javascript">
    if (navigator.userAgent.match(/IEMobile\/10\.0/)) {
      var msViewportStyle = document.createElement('style')
      msViewportStyle.appendChild(
        document.createTextNode(
          '@-ms-viewport{width:auto!important}'
        )
      )
      document.querySelector('head').appendChild(msViewportStyle)
    }
  </script>
  <!--=== Windows Phone JS Code End ===-->
  <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
<![endif]-->
  <style>
    .loading-overlay-spin {
      display: none;
      background: rgba(255, 255, 255, 0.7);
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      top: 0;
      z-index: 9998;
      text-align: center;
    }
    .loading-overlay-spin .fa-spinner{
      color: #27b0e4;
    }
    .loading-overlay-spin .tp-cntr{
      margin-top: 20%;
    }
  </style>
  @yield('style')
</head>

<body>

  <div class="loading-overlay-spin">
    <div class="tp-cntr">
      <span class="fas fa-spinner fa-3x fa-spin"></span>
    </div>
  </div>
  <!-- header start -->
  <header class="header">
    <div class="container">
      <div class="h-top">
        <div class="left d-none d-md-block">
          <a href="tel:{{$globalSettings['phone-number']}}"><img src="{{ asset('front-assets/images/phone.png')}}" alt="phone" class="img-fluid">{{$globalSettings['phone-number']}}</a>
        </div>
        <div class="right">
          <ul class="d-none d-md-flex">
            <li>
              <a href="{{$globalSettings['facebook-link']}}" target="_blank"><img src="{{ asset('front-assets/images/facebook.png')}}" alt="icon" class="img-fluid"></a>
            </li>
            <li>
              <a href="{{$globalSettings['instagram-link']}}" target="_blank"><img src="{{ asset('front-assets/images/insta.png')}}" alt="icon" class="img-fluid"></a>
            </li>
            <li>
              <a href="{{$globalSettings['linkedin-link']}}" target="_blank"><img src="{{ asset('front-assets/images/linkedin.png')}}" alt="icon" class="img-fluid"></a>
            </li>
            <li>
              <a href="{{$globalSettings['youtube-link']}}" target="_blank"><img src="{{ asset('front-assets/images/youtube.png')}}" alt="icon" class="img-fluid"></a>
            </li>
          </ul>
          <ul class="d-flex d-md-none">
            <li>
              <a href="{{$globalSettings['phone-number']}}"><img src="{{ asset('front-assets/images/phone-b.png')}}" alt="icon" class="img-fluid"></a>
            </li>
            <li>
              <a href="{{$globalSettings['whatsapp-number']}}"><img src="{{ asset('front-assets/images/whats-app2.png')}}" alt="icon" class="img-fluid"></a>
            </li>
          </ul>
        </div>
      </div>
      <nav class="navbar navbar-expand-md">
        <a class="navbar-brand" href="{{config('app.url') }}">
          <img src=" {{ asset('front-assets/images/rallico-logo.png')}}" width="272" alt="logo" class="img-fluid"></a>

        <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse"
          data-bs-target="#navbar-content">
          <span class="navbar-toggler-icon">
            <span class="toggle-bar"></span>
            <span class="toggle-bar"></span>
            <span class="toggle-bar"></span>
          </span>
        </button>

        <div class="collapse navbar-collapse" id="navbar-content">
          <ul id="navigationMenu" class="navbar-nav m-auto">
            <li class="nav-item">
              <a class="nav-link" href="{{ config('app.url') }}">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('metal-print') }}">Metal Prints</a>
            </li>
            <!-- <li class="nav-item">
              <a class="nav-link" href="{{ route('split-pannels') }}">Split Pannels</a>
            </li> -->
            <!-- <li class="nav-item">
              <a class="nav-link" href="{{ route('memory-wall') }}">Memory Wall</a>
            </li> -->
            <!-- <li class="nav-item">
              <a class="nav-link" href="{{ route('cubicals') }}">Cubicals</a>
            </li> -->
            <!-- <li class="nav-item">
              <a class="nav-link" href="{{ route('pro-member-form') }}">Pricing</a>
            </li> -->
            <!-- <li class="nav-item">
              <a class="nav-link" href="{{ route('pro-member') }}">Pro Member</a>
            </li> -->
            <li class="nav-item">
              <a class="nav-link" href="{{ route('information-desk') }}">Information Desk</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('contact') }}">Contact us</a>
            </li> -->
          </ul>
        </div>
      </nav>
    </div>
  </header>
  <!-- header end -->

 @yield('content')


  <div class="footer">
    <div class="f-top">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-xl-3 text-center mb-3 mb-md-5 mb-xl-0 text-xl-left text-xl-start">
            <a href="{{config('app.url') }}" class="f-logo">
              <img src="{{ asset('front-assets/images/rallico-logo.png')}}" width="262" alt="logo" class="img-fluid">              
            </a>
          </div>
          <div class="col-4 col-md-4 col-lg">
            <div class="footer-menu">
              <h6>Categories</h6>
              <ul>
                <li><a href="{{ route('metal-print') }}">Metal Prints</a></li>
                <li><a href="{{ route('information-desk') }}">Information Desk</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                <!-- <li><a href="{{ route('memory-wall') }}">Memory Wall</a></li> -->
                <!-- <li><a href="{{ route('cubicals') }}">Cubicals</a></li> -->
              </ul>
            </div>
          </div>
          <div class="col-4 col-md-4 col-lg">
            <div class="footer-menu">
              <h6>Information</h6>
              <ul>
                <li><a href="{{ route('information-desk') }}#about" class="infoPg">Why Metal Prints</a></li>
                <li><a href="{{ route('information-desk') }}#hanging" class="infoPg">Hanging Instructions</a></li>
                <li><a href="{{ route('information-desk') }}#clean" class="infoPg">How to Clean</a></li>
                <li><a href="{{ route('information-desk') }}#format" class="infoPg">File Resolution</a></li>
                <li><a href="{{ route('information-desk') }}#shipping" class="infoPg">Shipping and Delivery</a></li>
                <li><a href="{{ route('information-desk') }}#terms" class="infoPg">Terms of Use</a></li>
                <li><a href="{{ route('information-desk') }}#privacy" class="infoPg">Privacy Policy</a></li>
              </ul>
            </div>
          </div>
          <div class="col-4 col-md-4 col-lg">
            <div class="footer-menu">
              <h6>Support</h6>
              <ul>
                <li><a href="#">FAQ’s</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                <li><a href="{{ route('send-file') }}">Send File</a></li>
              </ul>
            </div>
          </div>
          <div class="col-6 mt-5 mt-xl-0 col-lg">
            <div class="footer-menu">
              <h6>Contact Us</h6>
              <ul>
                <li><img src="{{ asset('front-assets/images/icon-phone.png')}}" width="28" alt="" class="footer-contact-icon"><a href="tel:9769964880">9769 964 880</a></li>
                <li><img src="{{ asset('front-assets/images/icon-mail.png')}}" width="28" alt="" class="footer-contact-icon"><a href="mailto:info@rallico.com">info@rallico.com</a></li>
              </ul>
            </div>
          </div>
          <div class="col-6 mt-5 mt-xl-0 col-lg">
            <div class="footer-menu social-links">
                <h6>Follow us</h6>
                <ul>                
                  <li><a href="{{$globalSettings['facebook-link']}}" target="_blank" ><img src="{{ asset('front-assets/images/icon-new-fb.png')}}" alt="icon" class="img-fluid"></a></li>
                  <li><a href="{{$globalSettings['instagram-link']}}" target="_blank" ><img src="{{ asset('front-assets/images/icon-new-insta.png')}}" alt="icon" class="img-fluid"></a></li>
                  <li><a href="{{$globalSettings['youtube-link']}}" target="_blank" ><img src="{{ asset('front-assets/images/icon-new-yt.png')}}" alt="icon" class="img-fluid"></a></li>                
                  <li><a href="{{$globalSettings['linkedin-link']}}" target="_blank"> <img src="{{ asset('front-assets/images/icon-new-in.png')}}" alt="icon" class="img-fluid"></a></li>
                </ul>
                <img src="{{ asset('front-assets/images/Google-Review-Logo.png')}}" alt="" class="googlereview">
            </div>
          </div>
        </div>

        <div class="connect-form footer-connect-form">
          <h6>Subscribe to our Newsletter </h6>              
          <form id="sbcf-form">
              <div class="form-group">
                <input type="email" name="email" id="emailAdd" class="form-control" placeholder="Your email address" required>
                <button type="submit" class="btn">
                  <img src="{{ asset('front-assets/images/icon-mail.png')}}"  />
                  <span class="sr-only">Subscribe</span>
                </button>
              </div>
              <p id="cf-response-message"></p>
          </form>
        </div>        
      </div>
    </div>

    <div class="f-bottom">
      <div class="container">
        <div class="f-bottom-links">
          <ul>
            <li><a href="{{ route('information-desk') }}#terms">Terms of Use</a></li>
            <li><a href="{{ route('information-desk') }}#privacy">Privacy Policy</a></li>
            <li><a href="#">Price List</a></li>
          </ul>
          <ul>
            <li>Copyright Rallico © {{date('Y')}}.</li>
            <li>Prices do not include Shipping charges</li>
          </ul>
        </div>  
        </div>
      </div>
  </div>

  <!-- Newsletter Modal start -->
  <div class="modal fade new-banner-modal" id="newsletterModal" tabindex="-1" aria-labelledby="newsletterModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content" style="background-image: url({{ asset('front-assets/images/newsletter-banner.jpg')}});">
        <div class="modal-body">
          <div class="modal-inner">
            <img class="rallicologo" src="{{ asset('front-assets/images/rallico-logo-black.png')}}" width="203" />
            <h2>You have successfully subscribed to our Newsletter!</h2>
            <div class="social-links">
              <h6>Follow us</h6>
              <ul>
                <li><a href="{{$globalSettings['facebook-link']}}" target="_blank"><img
                      src="{{ asset('front-assets/images/icon-new-fb.png')}}" alt="icon" class="img-fluid"></a></li>
                <li><a href="{{$globalSettings['instagram-link']}}" target="_blank"><img
                      src="{{ asset('front-assets/images/icon-new-insta.png')}}" alt="icon" class="img-fluid"></a></li>
                <li><a href="{{$globalSettings['youtube-link']}}" target="_blank"><img
                      src="{{ asset('front-assets/images/icon-new-yt.png')}}" alt="icon" class="img-fluid"></a></li>
                <li><a href="{{$globalSettings['linkedin-link']}}" target="_blank"> <img
                      src="{{ asset('front-assets/images/icon-new-in.png')}}" alt="icon" class="img-fluid"></a></li>
              </ul>
            </div>
            <div class="outline-text">Turn your Mobile Photos to<br>Metal Prints !</div>

            <button type="button" class="modal-close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Newsletter Modal end -->

    <!-- Contact Modal start -->
    <div class="modal fade new-banner-modal" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="background-image: url({{ asset('front-assets/images/newsletter-banner.jpg')}});">
                <div class="modal-body">
                    <div class="modal-inner">
                        <img class="rallicologo" src="{{ asset('front-assets/images/rallico-logo-black.png')}}" width="203" />
                        <h2>
                            Thank You for contacting us<br />
                            We will reach out to you soon
                        </h2>
                        <div class="social-links">
                            <h6>Follow us</h6>
                            <ul>
                                <li>
                                    <a href="{{$globalSettings['facebook-link']}}" target="_blank"><img src="{{ asset('front-assets/images/icon-new-fb.png')}}" alt="icon" class="img-fluid" /></a>
                                </li>
                                <li>
                                    <a href="{{$globalSettings['instagram-link']}}" target="_blank"><img src="{{ asset('front-assets/images/icon-new-insta.png')}}" alt="icon" class="img-fluid" /></a>
                                </li>
                                <li>
                                    <a href="{{$globalSettings['youtube-link']}}" target="_blank"><img src="{{ asset('front-assets/images/icon-new-yt.png')}}" alt="icon" class="img-fluid" /></a>
                                </li>
                                <li>
                                    <a href="{{$globalSettings['linkedin-link']}}" target="_blank"> <img src="{{ asset('front-assets/images/icon-new-in.png')}}" alt="icon" class="img-fluid" /></a>
                                </li>
                            </ul>
                        </div>
                        <div class="outline-text">
                            Turn your Mobile Photos to<br />
                            Metal Prints !
                        </div>

                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Newsletter Modal end -->

    
    <!-- Send File Modal start -->
    <div class="modal fade sendfile-modal" id="sendFileModal" tabindex="-1" aria-labelledby="sendFileModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-body">
            <div class="modal-inner-row">
              <div class="modal-inner-col">
                <img class="rallicologo" src="{{ asset('front-assets/images/rallico-logo.png')}}" width="203" />
                <h2>Thank you for sending your file.<br>You will receive a call from us before we start printing</h2>
                <div class="social-links">
                  <h6>Follow us</h6>
                  <ul>
                    <li><a href="{{$globalSettings['facebook-link']}}" target="_blank"><img
                          src="{{ asset('front-assets/images/icon-new-fb.png')}}" alt="icon" class="img-fluid"></a></li>
                    <li><a href="{{$globalSettings['instagram-link']}}" target="_blank"><img
                          src="{{ asset('front-assets/images/icon-new-insta.png')}}" alt="icon" class="img-fluid"></a></li>
                    <li><a href="{{$globalSettings['youtube-link']}}" target="_blank"><img
                          src="{{ asset('front-assets/images/icon-new-yt.png')}}" alt="icon" class="img-fluid"></a></li>
                    <li><a href="{{$globalSettings['linkedin-link']}}" target="_blank"> <img
                          src="{{ asset('front-assets/images/icon-new-in.png')}}" alt="icon" class="img-fluid"></a></li>
                  </ul>
                </div>
                <div class="outline-text h5">Scan your old print and our AI tool will covert and print to metal !!!</div>
                <button type="button" class="modal-close-btn" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-inner-col">
                <div class="outline-text h6">Turn your old printed Photos to<br>Metal Prints !</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Send File Modal end -->



  <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
  <script src="{{ asset('front-assets/js/jquery-3.6.0.min.js')}}"></script>
  <script src="{{ asset('front-assets/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{ asset('front-assets/js/slick.min.js')}}"></script>
  <script src="{{ asset('front-assets/js/aos.js')}}"></script>
  <script src="{{ asset('front-assets/js/bootstrap-datepicker.min.js')}}"></script>
  <!-- ofi -->
  <script src="{{ asset('front-assets/js/ofi.min.js')}}"></script>
  <script src="{{ asset('front-assets/js/script.js')}}"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js"></script>
  <script type="text/javascript">
    @if($errors->any()) 
      @foreach ($errors->all() as $error) 
        $.notify("{{$error}}", "error"); 
      @endforeach 
    @endif 

    @if(Session::has('success'))
      $.notify("{{Session::get('success')}}", "success"); 
    @endif
  </script>
  
  @yield('script')

  <script type="text/javascript">
    $(document).ready(function() {
        $('#sbcf-form').submit(function(e) {
          e.preventDefault();
          var email = $('#emailAdd').val();
          $('.loading-overlay-spin').show();
            $.ajax({
                type: 'POST',
                url: '{!! route('subscribers.store.data') !!}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {email:email},
                dataType: 'json',
                success: function(response) {
                  if(response.success == true){
                    $('.loading-overlay-spin').hide();
                    $('#newsletterModal').modal('show');
                    document.getElementById("sbcf-form").reset();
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
</body>

</html>