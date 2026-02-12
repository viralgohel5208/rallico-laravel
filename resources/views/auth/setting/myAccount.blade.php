@extends('layouts.master')

@section('content')

<div class="content-wrapper" style="">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Profile</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Profile</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Account Info</h3>
                        </div> 
                        <form method="post" action="{{ route('admin.account.info.store') }}" class="form-horizontal" role="form">
                           <div class="card-body">

                            @if ($errors->account->any())
                                <div class="alert alert-error">
                                    <ul class="mt-3 list-none list-inside text-sm text-red-400">
                                        @foreach ($errors->account->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if(session()->has('account_message'))
                                <div class="alert alert-success">
                                    {{ session()->get('account_message') }}
                                </div>
                            @endif
                            {!! csrf_field() !!} 
                                <div class="form-group row">
                                    
                                    <label for="name" class="col-sm-3 col-form-label">{{ __('Name') }}</label>
                                    <div class="col-sm-9">
                                        <input id="name" class="form-control" required type="text" name="name" value="{{ old('name', $user->name) }}" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    
                                    <label for="email" class="col-sm-3 col-form-label">{{ __('Email') }}</label>
                                    <div class="col-sm-9">
                                        <input id="email" class="form-control" required type="email" name="email" value="{{ old('email', $user->email) }}" />
                                    </div>
                                </div> 
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-info"> Save </button> 
                            </div>
                        </form>                         
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Change Password</h3>
                        </div> 
                        <form method="post" action="{{ route('admin.account.password.store') }}" class="form-horizontal" role="form">
                           <div class="card-body">

                            @if ($errors->password->any())
                                <div class="alert alert-danger">
                                    <ul class="mt-1 mb-1 ">
                                        @foreach ($errors->password->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if(session()->has('password_message'))
                                <div class="alert alert-success">
                                    {{ session()->get('password_message') }}
                                </div>
                            @endif
                            {!! csrf_field() !!} 
                                <div class="form-group row">
                                    
                                    <label for="old_password" class="col-sm-3 col-form-label">{{ __('Old Password') }}</label>
                                    <div class="col-sm-9">
                                         <input id="old_password" class="form-control"
                                            type="password"
                                            name="old_password" required 
                                            />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    
                                    <label for="new_password" class="col-sm-3 col-form-label">{{ __('New Password') }}</label>
                                    <div class="col-sm-9">
                                        <input id="new_password" class="form-control"
                                            type="password"
                                            name="new_password" required 
                                            />
                                    </div>
                                </div> 
                                <div class="form-group row">
                                    
                                    <label for="confirm_password" class="col-sm-3 col-form-label">{{ __('Confirm password') }}</label>
                                    <div class="col-sm-9">
                                        <input id="confirm_password" class="form-control"
                                            type="password"
                                            name="confirm_password" required 
                                            />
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
    </section>
</div>
@endsection
