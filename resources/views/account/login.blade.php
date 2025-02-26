<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- bs5 css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css" 
    integrity="sha512-wJgJNTBBkLit7ymC6vvzM1EcSWeM9mmOu+1USHaRBbHkm6W9EgM0HY27+UtUaprntaYQJF75rc8gjxllKs5OIQ==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('login_page/css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fontawesome-free-6.6.0-web/css/all.min.css') }}">
</head>
<body>
    <div class="row vh-100 g-0">
        <!-- left side -->
        <div id="carouselExampleAutoplaying" class="carousel slide col-lg-6 position-relative d-none d-lg-block" data-bs-ride="carousel">
            <div class="carousel-inner h-100">
                <div class="carousel-item active h-100">
                    <img src="{{ asset('imgs/bundau.jpg') }}" class="d-block w-100 h-100 object-fit-cover" alt="...">
                </div>
                 <div class="carousel-item h-100">
                    <img src="{{ asset('imgs/pho.jpg') }}" class="d-block w-100 h-100 object-fit-cover" alt="...">
                </div>
                <div class="carousel-item h-100">
                    <img src="{{ asset('imgs/lauthapcam.jpg') }}" class="d-block w-100 h-100 object-fit-cover" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <!-- right side -->
        <div class="col-lg-6" style="background: url('{{ asset('imgs/bg-paper.jpg') }}') no-repeat; background-size: cover;">
            <a href="{{ url()->previous() }}" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div class="row align-items-center justify-content-center h-100 g-0 px-4 px-sm-0">
                <div class="col col-sm-6 col-lg-7 col-xl-6">
                    <!-- logo -->
                    <div class="logo-holder logo-4 mb-5">
                        <a href="#">
                            <h3 class="mb-2">Bếp của Ông</h3>
                            <p class="">hương vị quê nhà</p>
                        </a>
                    </div>

                    <div class="text-center mb-3">
                        <h3 class="fw-bold">Đăng nhập</h3>
                    </div>

                    <!-- divider -->
                    <div class="position-relative">
                        @if ($message = Session::get('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ $message }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        @endif
                    </div>
                    <!-- form -->
                    <form action="" method="POST">
                        @csrf
                        <!-- user -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" 
                                   name="username" 
                                   required="required" 
                                   class="form-control form-control-lg fs-6" 
                                   placeholder="Tên tài khoản"
                            >
                        </div>
                        <!-- pass -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" 
                                   name="password" 
                                   required="required" 
                                   class="form-control form-control-lg fs-6" 
                                   placeholder="Mật khẩu"
                            >
                        </div>
                        <span class="text-danger"></span>
                        <!-- remember & forgot pass -->
                        <div class="input-group mb-3 d-flex justify-content-between">

                            <div>
                                <small><a href="{{ route('forgot_password') }}">Quên mật khẩu?</a></small>
                            </div>
                        </div>
                        <!-- login btn -->
                        <button type="submit" name="dangnhap" class="btn btn-primary btn-lg w-100 mb-3">Đăng nhập</button>
                    </form>
                    <div class="text-center">
                        <small>Chưa có tài khoản?
                            <a href="{{ route('register') }}" class="fw-bold">Đăng ký</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bs5 js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity=
    "sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="assets/js/app.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js" 
    integrity="sha512-zlWWyZq71UMApAjih4WkaRpikgY9Bz1oXIW5G0fED4vk14JjGlQ1UmkGM392jEULP8jbNMiwLWdM8Z87Hu88Fw==" 
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>    

</body>
</html>
