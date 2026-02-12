@extends('layouts.master')

@section('content')

<div class="content-wrapper" style="">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Rallico HD Metal vs Canvas Print</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">RALLICOTM eXPERIENCE</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-info">

                        <form method="post" action="{{ route('experience') }}" class="form-horizontal" role="form" enctype="multipart/form-data">
                           <div class="card-body">

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            
                            @if ($error = Session::get('error'))
                                <div class="alert alert-danger">
                                    <p>{{ $error }}</p>
                                </div>
                            @endif
                            @if ($message = Session::get('success'))
                                <div class="alert alert-success">
                                    <p>{{ $message }}</p>
                                </div>
                            @endif
                            {!! csrf_field() !!} 
                                <div class="form-group row mb-0"> 
                                    <label for="name" class="col-sm-3 col-form-label">{{ __('Upload Image') }}
                                        <br> ( Only Allow: png,jpg,jpeg)</label>
                                    <!-- <div class="col-sm-3">
                                        <input id="name" class="form-control" required type="text" name="name"   />
                                    </div> -->
                                    <div class="col-sm-4">
                                        <input id="file" class="form-control" required type="file" name="file"   />
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="submit" class="btn btn-info"> Upload </button> 
                                    </div>
                                </div> 
                            </div> 
                        </form>                         
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Images</h3>
                        </div> 
                            <div class="card-body">
                             
                                <div class="filter-container p-0 row">
                                    @foreach($experience as $key => $image)
                                        <div class="filtr-item col-sm-3 text-center" data-category="1" data-sort="white sample">
                                            <img src="{{$image->file}}" class="img-fluid mb-2" alt="white sample" />
                                            <form action="{{ route('experience.destroy',$image->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                            <!-- <p class="mb-3">{{$image->name}}</p> -->
                                            <!-- <a href="javascript:;" class="btn btn-sm btn-danger" >Delete</a> -->
                                        </div>
                                    @endforeach 
                                </div>
                            </div>                       
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
