@extends('layouts.master')

@section('content')

<div class="content-wrapper" style="">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Pro Member Price</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Commercials</li>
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

                        <form method="post" action="{{ route('pricePromember') }}" class="form-horizontal" role="form" enctype="multipart/form-data">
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
                                    <label for="name" class="col-sm-2 col-form-label">Enter Price Details</label>
                                     
                                    <div class="col-sm-3">
                                        <input id="size" class="form-control" required type="text" name="size"  placeholder="Enter Size" />
                                    </div>
                                    <div class="col-sm-2">
                                        <input id="old_price" class="form-control" required type="number" name="old_price"  placeholder="Enter Old Price" />
                                    </div>
                                    <div class="col-sm-2">
                                        <input id="price" class="form-control" required type="number" name="price" placeholder="Enter New Price"  />
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="submit" class="btn btn-info"> Save </button> 
                                    </div>
                                </div> 
                            </div> 
                        </form>                         
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">ProMember Price List</h3>
                        </div> 
                        <div class="card-body"> 
                                <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                  <tr>
                                    <th>No</th>
                                    <th>Size</th>
                                    <th>Old Price</th>
                                    <th>New Price</th>
                                    <th>Action</th>
                                  </tr>
                                </thead>
                                <tbody>
                                   @foreach($price as $i => $value)
                                   <tr>
                                    <td>{{++$i}}</td>
                                    <td>{{$value->size}}</td>
                                    <td>{{$value->old_price}}</td>
                                    <td>{{$value->new_price}}</td>
                                    <td>
                                        <form action="{{ route('price.destroy',$value->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" title="Remove" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button>
                                        </form>
                                    </td>
                                   </tr>
                                   @endforeach
                                </tbody>
                                 
                                 
                              </table>
                            </div>                        
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('script')

<script>
  $(function () {
    $('#example1').DataTable();
  });
</script>

@endsection
