@extends('layouts.front')
@section('style')
<style type="text/css">
    label.error {
        color: red;
        padding-top: 2px;
    }
</style>
@endsection
@section('content')
<!-- content start -->
<section class="sandfile-section">
    <div class="container">
        <img class="letsheatmetal" src="{{ asset('front-assets/images/letsheatmetal.png')}}" alt="" />
        <h2>Send Files</h2>
        <form id="sendFileData">
            <div class="dragfileWrap">
                <input type="file" id="myfile" name="myfile" onchange="fileValue(this)" required>
                <div class="dragfileCaption">
                    <img class="icon-drop-file" id="image-preview" src="{{ asset('front-assets/images/icon-drop-file.png')}}" alt="" width="100px" />
                    <p id="filename" style="margin: 0px;"></p>
                    <h3>Drop your files here</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-6">
                    <div class="form-group mb-3">
                        <input type="text" placeholder="Full Name" class="form-control" name="name" id="name" required="">
                    </div>
                    <div class="form-group mb-3">
                        <input type="email" placeholder="E Mail ID" class="form-control" name="email" id="email" required="">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <input type="text" placeholder="Mobile" class="form-control" name="mobile" id="mobile" required="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <input type="text" placeholder="City" class="form-control" name="city" id="city" required="">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-5">
                        <textarea cols="10" rows="8" type="text" name="message" id="message" required="" placeholder="Message" class="form-control"></textarea>
                    </div>
                    <div class="form-group text-end">
                        <button type="submit" class="btn-send btn">Send</button>
                    </div>
                </div>
                <div class="col-xl-6 mt-5 mt-xl-0">
                    <img class="rallicologocolor" src="{{ asset('front-assets/images/rallico-logo-color.png')}}" alt="" />
                    <div class="social-links">
                        <h6>Follow us</h6>
                        <ul>
                            <li><a href="{{$globalSettings['facebook-link']}}" target="_blank"><img src="{{ asset('front-assets/images/icon-new-fb.png')}}" alt="icon" class="img-fluid"></a></li>
                            <li><a href="{{$globalSettings['instagram-link']}}" target="_blank"><img src="{{ asset('front-assets/images/icon-new-insta.png')}}" alt="icon" class="img-fluid"></a></li>
                            <li><a href="{{$globalSettings['youtube-link']}}" target="_blank"><img src="{{ asset('front-assets/images/icon-new-yt.png')}}" alt="icon" class="img-fluid"></a></li>
                            <li><a href="{{$globalSettings['linkedin-link']}}" target="_blank"> <img src="{{ asset('front-assets/images/icon-new-in.png')}}" alt="icon" class="img-fluid"></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
<!-- content end -->
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/additional-methods.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $("#sendFileData").validate({
        rules: {
            name: {
                required: true
            },
            email: {
                required: true,
                email: true
            },
            mobile: {
                required: true,
                min: 10
            },
            city: {
                required: true
            },
            message: {
                required: true
            },
            myfile: {
                required: true,
                extension: "jpg|jpeg|png|gif|docx|pdf|doc"
            }
        },
        messages: {
            name: {
                required: "Please enter your name"
            },
            email: {
                required: "Please enter your email",
                email: "Please enter valid email address"
            },
            mobile: {
                required: "Please enter your mobile number",
                min: "Please enter 10 digit mobile number"
            },
            city: {
                required: "Please enter your city"
            },
            message: {
                required: "Please enter your message"
            },
            myfile: {
                required: "Please upload your file",
                extension: "Please upload your file with this extension (jpg, jpeg, png, gif, docx, pdf, doc)"
            }
        },
        submitHandler: function(form) {
            $('.loading-overlay-spin').show();
            var formData = new FormData();
            let name = $("input[name=name]").val();
            let email = $("input[name=email]").val();
            let mobile = $("input[name=mobile]").val();
            let city = $("input[name=city]").val();
            let message = $("textarea[name=message]").val();
            var photo = $('#myfile').prop('files')[0];  

            formData.append('photo', photo);
            formData.append('name', name);
            formData.append('email', email);
            formData.append('mobile', mobile);
            formData.append('city', city);
            formData.append('message', message);

            $.ajax({
                type: 'POST',
                url: '{{ route('filesdata.store') }}',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                contentType: 'multipart/form-data',
                cache: false,
                contentType: false,
                processData: false,
                data : formData,
                success: function(response) {
                  if(response.success == true){
                    $('.loading-overlay-spin').hide();
                    $('#sendFileModal').modal('show');
                    document.getElementById("sendFileData").reset();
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
        }
    });
});
</script>
<script type="text/javascript">
    function fileValue(value) {
        var path = value.value;
        var extenstion = path.split('.').pop();
        if(extenstion == "jpg" || extenstion == "svg" || extenstion == "jpeg" || extenstion == "png"|| extenstion == "gif"){
            document.getElementById('image-preview').src = window.URL.createObjectURL(value.files[0]);
            var filename = path.replace(/^.*[\\\/]/, '').split('.').slice(0, -1).join('.');
            document.getElementById("filename").innerHTML = filename;
        }else{
            alert("File not supported. Kindly Upload the Image of below given extension ")
        }
    }
</script>
@endsection