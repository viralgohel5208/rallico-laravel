<div class="enquiry-sec">
      <div class="container">
        <div class="section-title" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
        data-aos-duration="1000" data-aos-easing="ease-in-out">
          <h2>Order / Enquire</h2>
        </div>

        <div class="row">
          <div class="col-sm-6 col-6 col-md-4">
            <div class="enquire-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
        data-aos-duration="1000" data-aos-easing="ease-in-out">
              <div class="icon">
                <img src="{{ asset('front-assets/images/mail.png')}}" alt="icon" class="img-fluid">
              </div>
              <div class="detail">
                <span>Mail Us</span>
                <a href="mailto:{{$globalSettings['email']}}">{{$globalSettings['email']}}</a>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-6 col-md-4">
            <div class="enquire-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
        data-aos-duration="1000" data-aos-easing="ease-in-out">
              <div class="icon">
                <img src="{{ asset('front-assets/images/whats-app')}}.png" alt="icon" class="img-fluid d-md-block d-none">
                <img src="{{ asset('front-assets/images/whats-app')}}-w.png" alt="icon" class="img-fluid d-md-none d-block">
              </div>
              <div class="detail">
                <span>Whats App</span>
                <a href="https://wa.me/{{$globalSettings['whatsapp-number']}}">{{$globalSettings['whatsapp-number']}}</a>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-6 col-md-4">
            <div class="enquire-block" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
        data-aos-duration="1000" data-aos-easing="ease-in-out">
              <div class="icon">
                <img src="{{ asset('front-assets/images/phone2.png')}}" alt="icon" class="img-fluid d-md-block d-none">
                <img src="{{ asset('front-assets/images/phone-w')}}.png" alt="icon" class="img-fluid d-md-none d-block">
              </div>
              <div class="detail">
                <span>Call Us</span>
                <a href="tel:{{$globalSettings['phone-number']}}">{{$globalSettings['phone-number']}}</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>