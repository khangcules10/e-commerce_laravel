<!DOCTYPE html>
<html>
<head>
  <base href="\">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>@yield('title')</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="ad_assets/bootstrap/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="{{ asset('fonts/fontawesome-free-6.6.0-web/css/all.min.css') }}">
  <link rel="shortcut icon" href="{{ asset('imgs/favicon.png') }}" type="image/x-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="ad_assets/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="ad_assets/dist/css/_all-skins.min.css">

  @yield('css')
</head>
<body class="hold-transition skin-blue sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a href="ad_assets/index2.html" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini">bno</span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg">bepnhaong.vn</span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </a>
    </nav>
  </header>

  <!-- =============================================== -->

  <!-- Left side column. contains the sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <span class="pull-left image">
          @if (auth()->user()->gender == 0)
            <img src="ad_assets/dist/img/person-male80x80.png" class="img-circle" alt="User Image">
          @else
            <img src="ad_assets/dist/img/person-female80x80.png" class="img-circle" alt="User Image">
          @endif
        </span>
        <span class="pull-left info">
          <p>{{ auth()->user()->username }}</p>
          <a href="{{ route('login') }}"><i class="fa-solid fa-door-open text-danger"></i></i><span style="margin-left:5px">Đăng xuất</span></a>
        </span>
      </div>
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">
        <li>
          <a href="{{ route('admin.index') }}">
            <i class="fa fa-home"></i> <span>Trang chủ</span>
          </a>
        </li>
        <li>
          <a href="{{ route('starter.index') }}">
            <i class="fa fa-image"></i> <span>Quản lý giao diện</span>
          </a>
        </li>
        <li>
          <a href="{{ route('manage-user.index') }}">
            <i class="fa fa-user"></i> <span>Quản lý người dùng</span>
          </a>
        </li>
        <li>
          <a href="{{ route('category.index') }}">
            <i class="fa-solid fa-list"></i><span style="margin-left:10px">Quản lý danh mục</span>
          </a>
        </li>
        <li>
          <a href="{{ route('product.index') }}">
            <i class="fa-solid fa-store"></i><span style="margin-left:10px">Quản lý sản phẩm</span>
          </a>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa-solid fa-box-open"></i></i><span style="margin-left:10px">Quản lý đơn hàng</span> <i class="fa fa-angle-left pull-right"></i>
          </a>
          <ul class="treeview-menu">
            <li><a href="{{ route('order.index') }}?status=0"><i class="fa fa-circle-o"></i>Chờ xác nhận</a></li>
            <li><a href="{{ route('order.index') }}?status=1"><i class="fa fa-circle-o"></i>Đã xác nhận</a></li>
            <li><a href="{{ route('order.index') }}?status=2"><i class="fa fa-circle-o"></i>Đã thanh toán</a></li>
            <li><a href="{{ route('order.index') }}?status=3"><i class="fa fa-circle-o"></i>Đã hủy</a></li>
          </ul>
        </li>

      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>

  <!-- =============================================== -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        @yield('title')
      </h1>
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="box">
        <div class="box-body">
          @if(Session::has('yes'))
          <div class="alert alert-success" role="alert">
              <button class="close" type="button" data-dismiss="alert" aria-hidden="true">&times;</button>
              {{ Session::get('yes') }}
          </div>
          @endif        

          @if(Session::has('no'))
          <div class="alert alert-danger" role="alert">
              <button class="close" type="button" data-dismiss="alert" aria-hidden="true">&times;</button>
              {{ Session::get('no') }}
          </div>
          @endif
          
          @yield('main')
        </div>
        <!-- /.box-body -->
        <!-- /.box-footer-->
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <strong>Copyright &copy; 2024 <a href="">Bếp nhà ông</a>.</strong>
  </footer>
</div>
<!-- ./wrapper -->

<script src="ad_assets/plugins/jQuery/jQuery-2.2.0.min.js"></script>
<script src="ad_assets/bootstrap/js/bootstrap.min.js"></script>
<script src="ad_assets/dist/js/app.min.js"></script>
<script>
  $(document).ready(function(){
    $("#myInput").on("keyup", function() {
      var value = $(this).val().toLowerCase();
      $("#myTable tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
      });
    });
  });
</script>
@yield('js')
</body>
</html>
