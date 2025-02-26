@extends('fe.index')
@section('title', 'Bếp Nhà Ông')

@section('css')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/carousel_food.css') }}">
@endsection

@section('main')
    {{-- starter section  --}}
    @foreach ($starter as $data)
    <section class="starter-section container-fluid"> 
        <div class="row">
            <div class="col-lg-1 container d-flex flex-column justify-content-center starter__link">
                <a href="https://www.facebook.com/chieloveCat/"><i class="fa-brands fa-facebook"></i></a>
                <a href="https://www.instagram.com/dthtrii/"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://github.com/thanhtriduong"><i class="fa-brands fa-github"></i></a>
            </div>
            <div class="col-lg-6 p-5 d-flex flex-column justify-content-center">
                <h1 class="starter__title">{{ $data->starter_title }}</h1>
                <p class="starter__description">{{ $data->starter_description }}</p>
                <a href="{{ route('home_category', 1) }}" class="starter__button">Khám phá ngay</a>
            </div>
            <div class="col-lg-5 d-flex justify-content-center">
                <img src="uploads/product/{{ $data->starter_img }}" class="img-fluid" alt="">
            </div>
          </div>
    </section>
    @endforeach

    {{-- news products section --}}
    <section class="new-products-area">
        <div class="container">
            <div class="row">
                @foreach ($news_products as $np)                 
                <div class="col-lg-6 mb-4">
                    <div class="new-products-item">
                        <div class="new-products-content">
                            <span class="mb-3 blink">
                            <i class="fas fa-star"></i>
                            @if (Auth::check())
                                <a href="{{ route('cart.add', $np->id) }}" class="btn btn-danger add-to-cart"><i class="fa-solid fa-cart-shopping"></i></a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-danger add-to-cart" onclick="alert('vui long dang nhap de them gio hang')"><i class="fa-solid fa-cart-shopping"></i></a>
                            @endif

                            </span>
                            <h4 class="title ms-4"><a href="{{ route('home_product', $np->id) }}">{{ $np->name }}</a></h4>
                            @if($np->sale_price >0)
                            <span class="text-decoration-line-through ms-4" ><small>{{ number_format($np->price) }}</small></span>
                            <span class="ms-4 fs-5 text-danger">{{ number_format($np->sale_price) }}</span>
                            @else
                            <span class="ms-4 fs-5 text-danger">{{ number_format($np->price) }} <small> </small></span>
                            @endif
                        </div>
                        <div class="new-products-img">
                            <a href="{{ route('home_product', $np->id) }}">
                                <img src="uploads/product/{{ $np->image }}" alt="">
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- sale products section --}}
    <section class="sale-food wrapper">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                <div class="text-center">
                    <h2>Thưởng thức theo cách của bạn</h2>
                </div>
            </div>
        </div>
        <div class="row pt-5">
            @foreach($sale_products as $sp)
            <div class="col-lg-4 col-md-6 mb-lg-0 mb-5">
                <div class="card">
                    <a href="{{ route('home_product', $sp->id) }}">
                        <img decoding="async" src="uploads/product/{{ $sp->image }}" class="img-fluid">
                    </a>
                    <div class="pt-3">
                        <h4>{{ $sp->name }}</h4>
                        <p>Danh mục: {{ $sp->cat->name }} | Số lượng: {{ $sp->quantity }}</p>
                        @if($sp->sale_price >0)
                        <span>{{ $sp->sale_price }} <del>{{ $sp->price }}</del></span>
                        @else
                        <span>{{ $sp->price }}</span>
                        @endif
                        @if(Auth::check())
                        <a href="{{ route('cart.add', $sp->id) }}" class="mt-3 main-btn">Thêm vào giỏ hàng</a>
                        @else
                        <a href="{{ route('login') }}" class="mt-4 main-btn">Thêm vào giỏ hàng</a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
   

    {{-- feature product section --}}
    <section class="carousel-food">
        <div class="carousel">
            <div class="list">
                @foreach ($feature_products as $fp)                 
                <div class="item">
                    <a href="{{ route('home_product', $fp->id) }}"><img src="uploads/product/{{ $fp->image }}"></a>
                    <div class="introduce">
                        <div class="topic"><a style="color:#743014" href="{{ route('home_product', $fp->id)}}">{{ $fp->name }}</a></div>
                        <div class="specifications">
                            <div>
                                <p>Giá:</p>
                                @if($fp->sale_price >0)
                                <span class="text-decoration-line-through ms-4" ><small>{{ number_format($fp->price) }}vnd</small></span>
                                <span class="ms-4 fs-5 text-danger">{{ number_format($fp->sale_price) }}vnd</span>
                                @else
                                <span class="ms-4 fs-5 text-danger">{{ number_format($fp->price) }} <small>vnd</small></span>
                                @endif
                            </div>
                        </div>
                        <button class="seeMore">Xem thêm &#8599</button>
                    </div>
                    <div class="detail">
                        <div class="title">{{ $fp->name }}</div>
                        <div class="des">
                            <!-- lorem 50 -->
                            {!! $fp->description !!}                    
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('cart.add', $fp->id)}}" class="add-to-cart">ADD TO CART</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="arrows">
                <button id="prev"><</button>
                <button id="next">></button>
                <button id="back">Quay lại  &#8599</button>
            </div>
        </div>
    </section>


    {{-- <section class="newslettar wrapper">
        <div class="container">
        <div class="row">
            <div class="sol-sm-12">
            <div class="text-content text-center pb-4">
                <h2>Nhanh tay nào! Đăng ký để nhận khuyến mãi 25%</h2>
                <p>Limited time offer for this month. No credit card required. </p>
            </div>
            <form class="newsletter">
                <div class="row">
                <div class="col-md-8 col-12">
                    <input class="form-control" placeholder="Nhập gmail của bạn" name="email" type="email" required>
                </div>
                <div class="col-md-4 col-12">
                    <button class="main-btn" type="submit">Xác nhận</button>
                </div>
                </div>
            </form>
            </div>
        </div>
        </div>
    </section> --}}
   

@endsection

@section('js')
<script src="{{asset('js/carousel_food.js')}}"></script>
@endsection