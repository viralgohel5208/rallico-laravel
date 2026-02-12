@extends('layouts.master')

@section('content')

<div class="content-wrapper" style=" ">

  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Contacts</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('dashboard') }}">Dashboard</a></li>
              <li class="breadcrumb-item active">Contacts</li>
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
              <h3 class="card-title">Manage All Contacts</h3>
            </div>

            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>City</th>
                    <th>Message</th>
                    <th>Action</th>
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
         ajax: "{{route('getContacts')}}",
         columns: [
             { data: 'name' },
             { data: 'email' },
             { data: 'mobile' },
             { data: 'city' },
             { data: 'message' },
             { data: 'action' },
         ]
     });
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
  function deleteContact(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "/contact/delete/" + id,
                type: "DELETE",
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "The contact has been deleted.",
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false
                    });
                    $('#example1').DataTable().ajax.reload(null, false);
                },
                error: function(xhr) {
                    Swal.fire({
                        title: "Error!",
                        text: "Failed to delete the contact.",
                        icon: "error"
                    });
                }
            });
        }
    });
}

</script>
@endsection