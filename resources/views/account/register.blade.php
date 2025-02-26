<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- bs5 css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity=
    "sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css" 
    integrity="sha512-wJgJNTBBkLit7ymC6vvzM1EcSWeM9mmOu+1USHaRBbHkm6W9EgM0HY27+UtUaprntaYQJF75rc8gjxllKs5OIQ==" 
    crossorigin="anonymous" />
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('signup_page/css/signup.css') }}">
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
            <a href="{{ url()->previous() }}" style="position: absolute; top: 0; right: 0; margin: 20px; padding: 12px; font-size: 20px;">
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
                        <h3 class="fw-bold">Đăng ký</h3>
                    </div>
                    @if ($message = Session::get('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>                        
                    @endif
                    <!-- form -->
                    <form action="" method="POST">
                        @csrf
                        <!-- username -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" 
                                   required="required" 
                                   name="username" 
                                   class="form-control form-control-lg fs-6" 
                                   placeholder="Tên tài khoản"
                            >
                        </div>
                        <!-- email -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email" 
                                   required="required" 
                                   name="email" 
                                   id="email" 
                                   class="form-control form-control-lg fs-6" 
                                   placeholder="nguyenvana@gmail.com"
                            >
                        </div>
                        <!-- phone -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <input type="tel" 
                                    required="required" 
                                    name="phone" 
                                    id="phone" 
                                    class="form-control form-control-lg fs-6" 
                                    placeholder="Số điện thoại"
                            >
                        </div>
                        <!-- pass -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" 
                                   required="required" 
                                   name="password" 
                                   id="password" 
                                   class="form-control form-control-lg fs-6" 
                                   placeholder="Mật khẩu"
                            >
                        </div>
                        <!-- repass -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" 
                                   required="required"
                                   name="confirmPassword" 
                                   id="confirmPassword" 
                                   class="form-control form-control-lg fs-6" 
                                   placeholder="Xác nhận mật khẩu"
                            >
                        </div>
                        <!-- signup btn -->
                        <button class="btn btn-primary btn-lg w-100 mb-3">Đăng ký</button>
                    </form>
                    <div class="text-center">
                        <small>Đã có tài khoản?
                            <a href="{{ route('login') }}" class="fw-bold">Đăng nhập</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bs5 js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js" 
    integrity="sha512-zlWWyZq71UMApAjih4WkaRpikgY9Bz1oXIW5G0fED4vk14JjGlQ1UmkGM392jEULP8jbNMiwLWdM8Z87Hu88Fw==" 
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>    
        {{-- <script>
            $.toast({
                heading: 'Tạo tài khoản thành công',
                text: "{{ Session::get('yes') }}",
                showHideTransition: 'slide',
                icon: 'error',
                position: 'top-center',
            })
        </script> --}}
</body>
</html>
