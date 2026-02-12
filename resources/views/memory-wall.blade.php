@extends('layouts.front')
@section('content')


<!-- content start -->
<section class="memorywall-section memorywall-section-01">
    <div class="container">
        <div class="section-header">
            @if(!empty($data->sec_one_heading))
                <h2>{{$data->sec_one_heading}}</h2>
            @endif
            @if(!empty($data->sec_one_sub_heading))
                <p>{{$data->sec_one_sub_heading}}</p>
            @endif
        </div>
        @if(!empty($data->sec_one_video))
            <div class="advertisementVideo">
                <video id="myVideo" loop="" muted="" autoplay="" playsinline="">
                    <source src="{{ config('app.url').'/uploads/'.$data->sec_one_video }}" type="video/mp4">
                </video>
            </div>
        @endif
    </div>
</section>
<section class="memorywall-section memorywall-section-02">
    <div class="container">
        @if(!empty($data->sec_two_heading))
            <div class="section-header">
                <h2>{{$data->sec_two_heading}}</h2>
            </div>
        @endif
        @if(!empty($data->sec_two_image))
            <img class="img-fluid" src="{{ config('app.url').'/uploads/'.$data->sec_two_image }}" alt="">
        @endif
    </div>
</section>
<section class="memorywall-section memorywall-section-03">
    <div class="container">
        @if(!empty($data->sec_three_heading))
            <div class="section-header">
                <h2>{{$data->sec_three_heading}}</h2>
            </div>
        @endif
        
        <div class="row align-items-center">
            <div class="col-lg-6">
                @if(!empty($data->sec_three_sub_heading))
                    <p>{{$data->sec_three_sub_heading}}</p>
                @endif
                @if(!empty($data->sec_three_steps))
                    <p>Steps</p>
                    {!! $data->sec_three_steps !!}
                @endif
            </div>
            @if(!empty($data->sec_three_image))
                <div class="col-lg-6 mt-5 mt-lg-0">
                    <img class="img-fluid" src="{{ config('app.url').'/uploads/'.$data->sec_three_image }}" alt="">
                </div>
            @endif
        </div>
    </div>
</section>
<section class="memorywall-section memorywall-section-04">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4">
                @if(!empty($data->sec_four_heading))
                    <h4>{!! $data->sec_four_heading !!}</h4>
                @endif
                @if(!empty($data->sec_four_sub_heading))
                    <h3>{!! $data->sec_four_sub_heading !!}</h3>
                @endif
                <div class="linksWrap">
                    @if(!empty($data->sec_four_image1))
                        <a class="icon-googleplay" href="#"><img src="{{ config('app.url').'/uploads/'.$data->sec_four_image1 }}" alt=""></a>
                    @endif
                    @if(!empty($data->sec_four_image2))
                        <a class="icon-appleappstore" href="#"><img src="{{ config('app.url').'/uploads/'.$data->sec_four_image2 }}" alt=""></a>
                    @endif
                </div>                
            </div>
            @if(!empty($data->sec_four_video))
                <div class="col-lg-8 mt-5 mt-lg-0">
                    <video id="myVideo" loop="" muted="" autoplay="" playsinline="">
                        <source src="{{ config('app.url').'/uploads/'.$data->sec_four_video }}" type="video/mp4">
                    </video>
                </div>
            @endif
        </div>
    </div>
</section>
<section class="memorywall-section memorywall-section-05">
    <div class="container">
        @if(!empty($data->sec_five_heading))
            <div class="section-header">
                <h2>{!! $data->sec_five_heading !!}</h2>
            </div>
        @endif
        @if(!empty($data->sec_five_after_image))
            <div class="beforeAfterWrap">
                <div class="imgWrap"><img src="{{ config('app.url').'/uploads/'.$data->sec_five_after_image }}"  /></div>
                <div class="btnwrap">
                    <div class="btn-item"><button class="btn">Before</button></div>
                    <div class="btn-item"><button class="btn">After</button></div>
                </div>
            </div>
        @endif
    </div>
</section>
<section class="memorywall-section memorywall-section-06">
    <div class="container">
        @if(!empty($data->sec_six_heading))
            <div class="section-header">
                <h2>{!! $data->sec_six_heading !!}</h2>
            </div>
        @endif
        @if(!empty($data->sec_six_video))
            <video id="myVideo" loop="" muted="" autoplay="" playsinline="">
                <source src="{{ config('app.url').'/uploads/'.$data->sec_six_video }}" type="video/mp4">
            </video>
        @endif
    </div>
</section>
<section class="memorywall-section memorywall-section-07">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4">
                @if(!empty($data->sec_seven_heading))
                    <h4>{!! $data->sec_seven_heading !!}</h4>
                @endif
                @if(!empty($data->sec_seven_description))
                    {!! $data->sec_seven_description !!}
                @endif
            </div>
            @if(!empty($data->sec_seven_video))
                <div class="col-lg-8 mt-5 mt-lg-0">
                    <video id="myVideo" loop="" muted="" autoplay="" playsinline="">
                        <source src="{{ config('app.url').'/uploads/'.$data->sec_seven_video }}" type="video/mp4">
                    </video>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- content end -->


@endsection