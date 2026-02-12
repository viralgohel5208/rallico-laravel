@extends('layouts.master')

@section('content')

<div class="content-wrapper" style=" ">

  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Pro Member Registration</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item active">Pro Member Registration</li>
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
            <div class="card-header">
              <h3 class="card-title">Manage All Pro Member Registration</h3>
            </div>

            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Profession</th>
                    <th>Mobile</th>
                    <th>State</th>
                    <th>City</th>
                    <th>Address</th>
                    <th>Pincode</th>
                    <th>Gender</th>
                    <th>Birthdate</th> 
                  </tr>
                </thead>
                <tbody>
                   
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
    $('#example1').DataTable({
         processing: true,
         serverSide: true,
         ajax: "{{route('getProMember')}}",
         columns: [ 

{ data: 'name' },
{ data: 'email' },
{ data: 'profession' },
{ data: 'mobile' },
{ data: 'state' },
{ data: 'city' },
{ data: 'address' },
{ data: 'pincode' },
{ data: 'gender' },
{ data: 'birthdate' } 

         ]
     });
  });
</script>

@endsection