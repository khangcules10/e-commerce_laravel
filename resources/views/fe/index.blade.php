<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <!-- bs5 css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity=
    "sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.css"
        integrity="sha512-wJgJNTBBkLit7ymC6vvzM1EcSWeM9mmOu+1USHaRBbHkm6W9EgM0HY27+UtUaprntaYQJF75rc8gjxllKs5OIQ=="
        crossorigin="anonymous" />
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="{{ asset('imgs/favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('home_page/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fontawesome-free-6.6.0-web/css/all.min.css') }}">
    @yield('css')
</head>

<body>

    {{-- header navbar --}}
    <header class="position-fixed top-0 w-100">
        <nav class="navbar navbar-expand-lg py-lg-0 shadow">
            <div class="container px-4">
                <a href="{{ route('index') }}" class="logo">bepnhaong.</a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#top-navbar" aria-controls="top-navbar">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
                <div class="offcanvas offcanvas-end" tabindex="-1" id="top-navbar" aria-labelledby="top-navbarLabel">
                    {{-- navbar content  --}}
                    <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#top-navbar" aria-controls="top-navbar">
                        <div class="d-flex justify-content-between p-3">
                            <a href="#" class="logo">bepnhaong.</a>
                            <i class="fa-regular fa-circle-xmark"></i>
                        </div>
                    </button>
                    <ul class="navbar-nav ms-lg-auto p-4 p-lg-0">
                        <li class="nav-item px-3 px-md-3 py-1 py-lg-4">
                            <a class="nav-link  nav-link-after active" href="{{ route('about') }}">Giới thiệu</a>
                        </li>
                        {{-- <li class="nav-item px-3 px-md-3 py-1 py-lg-4">
                            <a class="nav-link  nav-link-after active" href="#">Tin tức</a>
                        </li> --}}
                        <li class="nav-item px-3 px-md-3 py-1 py-lg-4 dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Thực đơn
                            </a>
                            <ul class="dropdown-menu">
                                @foreach ($categories as $cats)
                                    <li><a class="dropdown-item"
                                            href="{{ route('home_category', $cats->id) }}">{{ $cats->name }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                        <li class="nav-item px-3 px-md-3 py-1 py-lg-4">
                            <a class="nav-link  nav-link-after active" href="{{ route('contact') }}">Liên hệ</a>
                        </li>
                        <li class="nav-item px-3 py-1 py-lg-4 dropdown">
                            <a class="nav-link dropdown-toggle active" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                @if (Auth::check())
                                    <i class="fa-regular fa-user me-2"></i>{{ Auth::user()->username }}
                                @else
                                    <i class="fa-regular fa-user me-2"></i>Khách
                                @endif
                            </a>
                            <ul class="dropdown-menu">
                                @if (Auth::check())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('account.profile') }}">Thông tin cá
                                            nhân</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('order.history') }}">Lịch sử đơn
                                            hàng</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('account.change_password') }}">Đổi mật
                                            khẩu</a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('logout') }}">Đăng xuất</a>
                                    </li>
                                @else
                                    <li>
                                        <a class="dropdown-item" href="{{ route('login') }}">Đăng nhập</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('register') }}">Đăng ký</a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                        <li class="nav-item px-3 px-md-3 py-1 py-lg-4 header-shop-cart">
                            <a href="{{ route('cart.index') }}" style="padding-top: 5px">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span>{{ $carts->count() }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    {{-- header navbar --}}

    @yield('main')

    {{-- footer section --}}
    {{-- <section class="footer">
        <div class="footer-content">
            <a href="#">bepcuaong</a>
            <p>noi dung mo ta</p>
            <div class="icons">
                <a href="#"><i class='bx bxl-facebook-circle'></i></a>
                <a href="#"><i class='bx bxl-twitter'></i></a>
                <a href="#"><i class='bx bxl-youtube' ></i></a>
                <a href="#"><i class='bx bxl-instagram-alt' ></i></a>
            </div>

        </div>
        <div class="footer-content">
            <h4>Dự án</h4>
            <li><a href="#">Ẩm thực</a></li>
            <li><a href="#">Nhà hàng</a></li>
            <li><a href="#">Menu</a></li>
            <li><a href="#">Tin tức</a></li>
        </div>
        <div class="footer-content">
            <h4>Dự án</h4>
            <li><a href="#">Ẩm thực</a></li>
            <li><a href="#">Nhà hàng</a></li>
            <li><a href="#">Menu</a></li>
            <li><a href="#">Tin tức</a></li>
        </div>
        
        <div class="footer-content">
            <h4>Dự án</h4>
            <li><a href="#">Ẩm thực</a></li>
            <li><a href="#">Nhà hàng</a></li>
            <li><a href="#">Menu</a></li>
            <li><a href="#">Tin tức</a></li>
        </div>
    </section> --}}
    <footer class="footer py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <a class="footer-link" href="#">Trang chủ</a>
                    <a class="footer-link" href="#">Tin tức</a>
                    <a class="footer-link" href="#">Liên hệ</a>
                    <a class="footer-link" href="#">FAQ</a>
                    <div class="footer-social pt-4 text-center">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="footer-copy">
                        <div class="copy-right text-center pt-5">
                            <p class="text-light">© 2024 - Bếp Nhà Ông</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    {{-- footer section --}}

    <!-- bs5 js -->
    @yield('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.min.js"
        integrity="sha512-zlWWyZq71UMApAjih4WkaRpikgY9Bz1oXIW5G0fED4vk14JjGlQ1UmkGM392jEULP8jbNMiwLWdM8Z87Hu88Fw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    @if (Session::has('yes'))
        <script>
            $.toast({
                heading: 'Thông báo',
                text: "{{ Session::get('yes') }}",
                showHideTransition: 'slide',
                icon: 'success',
                position: 'top-center',
            })
        </script>
    @endif

    @if (Session::has('no'))
        <script>
            $.toast({
                heading: 'Thông báo',
                text: "{{ Session::get('no') }}",
                showHideTransition: 'slide',
                icon: 'error',
                position: 'top-center',
            })
        </script>
    @endif
</body>

</html>
