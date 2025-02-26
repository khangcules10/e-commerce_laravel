<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- bs5 css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity=
    "sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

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
                        <h3 class="fw-bold">Đặt lại mật khẩu</h3>
                    </div>
                    <!-- form -->
                    <form action="" method="POST">
                        @csrf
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
                        <button class="btn btn-primary btn-lg w-100 mb-3">Xác nhận</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- bs5 js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity=
    "sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
