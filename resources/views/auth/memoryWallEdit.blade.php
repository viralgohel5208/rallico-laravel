@extends('layouts.master')

@section('content')

<div class="content-wrapper" style=" ">

  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>{{$page_name}}</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{route('dashboard') }}">Dashboard</a></li>
            <!-- <li class="breadcrumb-item"><a href="{{route('pages') }}">Pages</a></li> -->
            <li class="breadcrumb-item active">Edit Memory Wall</li>
          </ol>
        </div>
      </div>
    </div>
  </section>
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">

          <div class="card">
            <form method="post" action="{{ url('memorywallUpdate/' . $data->id ) }}" class="form-horizontal" enctype="multipart/form-data">
              <div class="card-body"> 
                <input type="hidden" name="id" value="{{$data->id}}">
                @if (session('success'))
                <div class="alert alert-success">
                  {{ session('success') }}
                </div>
                @endif
                {!! csrf_field() !!}

                <div class="form-group row">
                  <div class="col-sm-12">
                    <label for="section_one" class="col-form-label">Section One</label>
                    </hr>
                  </div>
                  <div class="col-sm-12">
                    <label for="section_one" class="col-form-label">Heading</label>
                    <input type="text" class="form-control" id="sec_one_heading" name="sec_one_heading" placeholder="Enter Details" value="{{$data->sec_one_heading}}" required>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_one_sub_heading" class="col-form-label">Sub Heading</label>
                    <input type="text" class="form-control" id="sec_one_sub_heading" name="sec_one_sub_heading" placeholder="Enter Details" value="{{$data->sec_one_sub_heading}}" required>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_one_video" class="col-form-label">File Upload</label>
                    <input type="file" class="form-control" id="sec_one_video" name="sec_one_video" placeholder="Enter Details" value="{{$data->sec_one_video}}">
                    @if(!empty($data->sec_one_video))
                    <video id="myVideo" loop muted  controls width="300px"  >
                      <source src="{{ config('app.url').'/uploads/'.$data->sec_one_video }}" type="video/mp4">
                    </video>
                    @endif
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-sm-12">
                    <label for="section_two" class="col-form-label">Section Two</label>
                    </hr>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_two_heading" class="col-form-label">Heading</label>
                    <input type="text" class="form-control" id="sec_two_heading" name="sec_two_heading" placeholder="Enter Details" value="{{$data->sec_two_heading}}" required>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_two_image" class="col-form-label">File Upload</label>
                    <input type="file" class="form-control" id="sec_two_image" name="sec_two_image" placeholder="Enter Details" value="{{$data->sec_two_image}}">
                    @if(!empty($data->sec_two_image))
                    <img src="{{ config('app.url').'/uploads/'.$data->sec_two_image }}" class="img-size-100 mr-3  img-fluid" style="max-width: 400px;"><br><br>
                    @endif
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-sm-12">
                    <label for="section_three" class="col-form-label">Section Three</label>
                    </hr>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_three_heading" class="col-form-label">Heading</label>
                    <input type="text" class="form-control" id="sec_three_heading" name="sec_three_heading" placeholder="Enter Details" value="{{$data->sec_three_heading}}" required>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_three_sub_heading" class="col-form-label">Sub Heading</label>
                    <input type="text" class="form-control" id="sec_three_sub_heading" name="sec_three_sub_heading" placeholder="Enter Details" value="{{$data->sec_three_sub_heading}}" required>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_three_steps" class="col-form-label">Description</label>
                    <textarea class="form-control" cols="5" rows="6"  id="sec_three_steps" name="sec_three_steps" placeholder="Enter Details" >{{$data->sec_three_steps}}</textarea> 
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_three_image" class="col-form-label">File Upload</label>
                    <input type="file" class="form-control" id="sec_three_image" name="sec_three_image" placeholder="Enter Details" value="{{$data->sec_three_image}}">
                    @if(!empty($data->sec_three_image))
                    <img src="{{ config('app.url').'/uploads/'.$data->sec_three_image }}" class="img-size-100 mr-3  img-fluid" style="max-width: 400px;"><br><br>
                    @endif
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-sm-12">
                    <label for="section_four" class="col-form-label">Section Four</label>
                    </hr>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_four_heading" class="col-form-label">Heading</label>
                    <input type="text" class="form-control" id="sec_four_heading" name="sec_four_heading" placeholder="Enter Details" value="{{$data->sec_four_heading}}" required>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_four_sub_heading" class="col-form-label">Sub Heading</label>
                    <input type="text" class="form-control" id="sec_four_sub_heading" name="sec_four_sub_heading" placeholder="Enter Details" value="{{$data->sec_four_sub_heading}}" required>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_four_video" class="col-form-label">File Upload</label>
                    <input type="file" class="form-control" id="sec_four_video" name="sec_four_video" placeholder="Enter Details" value="{{$data->sec_four_video}}">
                    @if(!empty($data->sec_four_video))
                    <video id="myVideo" loop muted  controls width="300px"  >
                      <source src="{{ config('app.url').'/uploads/'.$data->sec_four_video }}" type="video/mp4">
                    </video>
                    @endif
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_four_image1" class="col-form-label">File Upload</label>
                    <input type="file" class="form-control" id="sec_four_image1" name="sec_four_image1" placeholder="Enter Details" value="{{$data->sec_four_image1}}">
                    @if(!empty($data->sec_four_image1))
                    <img src="{{ config('app.url').'/uploads/'.$data->sec_four_image1 }}" class="img-size-100 mr-3  img-fluid" style="max-width: 400px;"><br><br>
                    @endif
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_four_image2" class="col-form-label">File Upload</label>
                    <input type="file" class="form-control" id="sec_four_image2" name="sec_four_image2" placeholder="Enter Details" value="{{$data->sec_four_image2}}">
                    @if(!empty($data->sec_four_image2))
                    <img src="{{ config('app.url').'/uploads/'.$data->sec_four_image2 }}" class="img-size-100 mr-3  img-fluid" style="max-width: 400px;"><br><br>
                    @endif
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-sm-12">
                    <label for="section_five" class="col-form-label">Section Five</label>
                    </hr>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_five_heading" class="col-form-label">Heading</label>
                    <input type="text" class="form-control" id="sec_five_heading" name="sec_five_heading" placeholder="Enter Details" value="{{$data->sec_five_heading}}" required>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_five_after_image" class="col-form-label">Before After Image</label>
                    <input type="file" class="form-control" id="sec_five_after_image" name="sec_five_after_image" placeholder="Enter Details" value="{{$data->sec_five_after_image}}">
                    @if(!empty($data->sec_five_after_image))
                    <img src="{{ config('app.url').'/uploads/'.$data->sec_five_after_image }}" class="img-size-100 mr-3  img-fluid" style="max-width: 400px;"><br><br>
                    @endif
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-sm-12">
                    <label for="section_six" class="col-form-label">Section Six</label>
                    </hr>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_six_heading" class="col-form-label">Heading</label>
                    <input type="text" class="form-control" id="sec_six_heading" name="sec_six_heading" placeholder="Enter Details" value="{{$data->sec_six_heading}}" required>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_six_video" class="col-form-label">File Upload</label>
                    <input type="file" class="form-control" id="sec_six_video" name="sec_six_video" placeholder="Enter Details" value="{{$data->sec_six_video}}">
                    @if(!empty($data->sec_six_video))
                    <video id="myVideo" loop muted  controls width="300px"  >
                      <source src="{{ config('app.url').'/uploads/'.$data->sec_six_video }}" type="video/mp4">
                    </video>
                    @endif
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-sm-12">
                    <label for="section_seven" class="col-form-label">Section Seven</label>
                    </hr>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_seven_heading" class="col-form-label">Heading</label>
                    <input type="text" class="form-control" id="sec_seven_heading" name="sec_seven_heading" placeholder="Enter Details" value="{{$data->sec_seven_heading}}" required>
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_seven_description" class="col-form-label">Description</label>
                    <textarea class="form-control" cols="5" rows="6"  id="sec_seven_description" name="sec_seven_description" placeholder="Enter Details" >{{$data->sec_seven_description}}</textarea> 
                  </div>
                  <div class="col-sm-12">
                    <label for="sec_seven_video" class="col-form-label">File Upload</label>
                    <input type="file" class="form-control" id="sec_seven_video" name="sec_seven_video" placeholder="Enter Details" value="{{$data->sec_seven_video}}">
                    @if(!empty($data->sec_seven_video))
                    <video id="myVideo" loop muted  controls width="300px"  >
                      <source src="{{ config('app.url').'/uploads/'.$data->sec_seven_video }}" type="video/mp4">
                    </video>
                    @endif
                  </div>
                </div>

              </div>

              <div class="card-footer">
                <button type="submit" class="btn btn-info"> Save </button> 
              </div>
            </form>

          </div>

        </div>

      </div>

    </div>

  </div>

</section>
</div>
@endsection
