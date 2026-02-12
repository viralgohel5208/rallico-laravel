<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin | {{config('app.name') }}</title>

  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('front-assets/images/apple-touch-icon.png')}}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('front-assets/images/favicon-32x32.png')}}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('front-assets/images/favicon-16x16.png')}}">
  <link rel="manifest" href="{{ asset('front-assets/images/site.webmanifest')}}">
  <link rel="mask-icon" href="{{ asset('front-assets/images/safari-pinned-tab.svg')}}" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#da532c">
  <meta name="theme-color" content="#ffffff"> 

  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
 
   
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
          <a href="{{route('home')}}" class="nav-link">Website</a>
        </li>
         
      </ul>

       

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">
        <!-- Messages Dropdown Menu -->
        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="far fa-user"></i> 
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            

            <a class="dropdown-item" href="{{ route('admin.account.info') }}" >
                My Account
            </a>


            <a class="dropdown-item" href="{{ route('logout') }}"
               onclick="event.preventDefault();
                             document.getElementById('logout-form').submit();">
                {{ __('Logout') }}
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
            <?php /* <a href="#" class="dropdown-item">
              <!-- Message Start -->
              <div class="media">
                <img src="dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
                <div class="media-body">
                  <h3 class="dropdown-item-title">
                    Brad Diesel
                    <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                  </h3>
                  <p class="text-sm">Call me whenever you can...</p>
                  <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                </div>
              </div>
              <!-- Message End -->
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item">
              <!-- Message Start -->
              <div class="media">
                <img src="dist/img/user8-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
                <div class="media-body">
                  <h3 class="dropdown-item-title">
                    John Pierce
                    <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
                  </h3>
                  <p class="text-sm">I got your message bro</p>
                  <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                </div>
              </div>
              <!-- Message End -->
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item">
              <!-- Message Start -->
              <div class="media">
                <img src="dist/img/user3-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
                <div class="media-body">
                  <h3 class="dropdown-item-title">
                    Nora Silvester
                    <span class="float-right text-sm text-warning"><i class="fas fa-star"></i></span>
                  </h3>
                  <p class="text-sm">The subject goes here</p>
                  <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                </div>
              </div>
              <!-- Message End -->
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item dropdown-footer">See All Messages</a> */ ?>
          </div>
        </li>
        <!-- Notifications Dropdown Menu -->
        <!-- <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="far fa-bell"></i>
            <span class="badge badge-warning navbar-badge">15</span>
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <span class="dropdown-header">15 Notifications</span>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item">
              <i class="fas fa-envelope mr-2"></i> 4 new messages
              <span class="float-right text-muted text-sm">3 mins</span>
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item">
              <i class="fas fa-users mr-2"></i> 8 friend requests
              <span class="float-right text-muted text-sm">12 hours</span>
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item">
              <i class="fas fa-file mr-2"></i> 3 new reports
              <span class="float-right text-muted text-sm">2 days</span>
            </a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
          </div>
        </li>
        <li class="nav-item">
          <a class="nav-link" data-widget="fullscreen" href="#" role="button">
            <i class="fas fa-expand-arrows-alt"></i>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
            <i class="fas fa-th-large"></i>
          </a>
        </li> -->
      </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      <a href="{{config('app.url') }}" class="brand-link">
        <img src="{{ asset('admin-assets/dist/img/AdminLogo.png')}}" alt="{{config('app.name') }}" class="brand-image img-circle elevation-3"
          style="opacity: .8">
        <span class="brand-text font-weight-light">{{config('app.name') }}</span>
      </a>

      <!-- Sidebar -->
      <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
          <div class="image">
            <img src="{{ asset('admin-assets/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
          </div>
          <div class="info">
            <a href="#" class="d-block">{{auth()->user()->name}}</a>
          </div>
        </div>

        <!-- SidebarSearch Form -->
        <!-- <div class="form-inline">
          <div class="input-group" data-widget="sidebar-search">
            <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
            <div class="input-group-append">
              <button class="btn btn-sidebar">
                <i class="fas fa-search fa-fw"></i>
              </button>
            </div>
          </div>
        </div> -->

        <!-- Sidebar Menu -->
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
           

            <li class="nav-item">
              <a href="{{route('dashboard') }}" class="nav-link">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                  Dashboard
                </p>
              </a>
            </li>

            <li class="nav-item  ">
              <a href="#" class="nav-link  ">
                <i class="nav-icon fas fa-book"></i>
                <p>
                  Pages
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <?php   
                  $pages = DB::table('pages')->groupBy('page_id')->orderBy("p_ordr","ASC")->get(); 
                  foreach ( $pages as $key => $value) { ?>
                    <li class="nav-item">
                      <a href="{{ url('page/'.$value->page_id) }}" class="nav-link  ">
                        <!-- <i class="far fa-circle nav-icon"></i>  -->
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - {{ ucfirst(str_replace("-"," " ,$value->page_id))}}</p>
                      </a>
                    </li>

                    <?php
                  }?>
              </ul>
            </li>


            <li class="nav-item  ">
              <a href="#" class="nav-link  ">
                <i class="nav-icon fas fa-copy"></i>
                <p>
                  Comman Section
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview"> 
                    <li class="nav-item">
                      <a href="{{ url('slider') }}" class="nav-link  "> 
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -  Slider</p>
                      </a>
                    </li> 
                    <li class="nav-item">
                      <a href="{{ url('gallery') }}" class="nav-link  "> 
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -  Pro Member Gallery</p>
                      </a>
                    </li> 

                    <li class="nav-item">
                      <a href="{{ url('experience') }}" class="nav-link  "> 
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -  Rallico HD Metal vs Canvas Print</p>
                      </a>
                    </li>

                    <li class="nav-item">
                      <a href="{{ url('/price/list') }}" class="nav-link  "> 
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -  Price</p>
                      </a>
                    </li>

                    <li class="nav-item">
                      <a href="{{ url('/price/promember') }}" class="nav-link  "> 
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -  Promember Price</p>
                      </a>
                    </li> 

                    <li class="nav-item">
                      <a href="{{ url('/Infodesk') }}" class="nav-link  "> 
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -  Information Desk</p>
                      </a>
                    </li> 
                    
              </ul>
            </li>


            <!-- <li class="nav-item">
              <a href="{{route('pages') }}" class="nav-link">
                <i class="nav-icon fas fa-book"></i>
                <p>
                  Pages 
                </p>
              </a>
            </li> -->
            <li class="nav-item">
              <a href="{{route('promembers') }}" class="nav-link">
                <i class="nav-icon fa fa-users"></i>
                <p>
                  Register Pro Member 
                </p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{route('contacts') }}" class="nav-link">
                <i class="nav-icon fas fa-copy"></i>
                <p>
                  Contacts 
                </p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{route('filesdata') }}" class="nav-link">
                <i class="nav-icon fas fa-copy"></i>
                <p>
                  Files Data 
                </p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{route('memoryWalledit') }}" class="nav-link">
                <i class="nav-icon fas fa-book"></i>
                <p>
                  Memory Wall 
                </p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{route('subscribers') }}" class="nav-link">
                <i class="nav-icon far fa-envelope"></i>
                <p>
                  Subscribe 
                </p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{route('settings') }}" class="nav-link">
                <i class="nav-icon fas fa-cog"></i>
                <p>
                  Settings
                  <!-- <span class="right badge badge-danger">New</span> -->
                </p>
              </a>
            </li>
          </ul>
        </nav>
        <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
    </aside>

    
    @yield('content')

  
     
    <!-- Main Footer -->
    <footer class="main-footer">
      <!-- To the right -->
      <div class="float-right d-none d-sm-inline">
        Anything you want
      </div>
      <!-- Default to the left -->
      <strong>Copyright &copy; 2014-2020 <a href="{{config('app.url') }}">{{config('app.name') }}</a>.</strong> All rights reserved.
    </footer>
  </div>
  <!-- ./wrapper -->

  <!-- REQUIRED SCRIPTS -->

  <!-- jQuery -->
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>

  <script src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap4.min.js"></script>
  @yield('script')
</body>

</html>