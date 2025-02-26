@extends('fe.index')
@section('title', 'Về chúng tôi')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endsection

@section('main')
    <section class="about-section wrapper">
        <h2 class="about-title text-center mb-5 ">Về chúng tôi</h2>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-12 mb-lg-0 mb-5">
                    <div class="card border-0">
                        <img decoding="async" src="{{ asset('imgs/about-pic-2.jpg') }}" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-5 col-md-12 text-sec">
                    <h2>Chúng tôi mang đến cho bạn những trải nghiệm của mới mẻ về ẩm thực Việt Nam</h2>
                    <p>Ẩm thực Việt Nam là một bức tranh phong phú và đa dạng, được xây dựng từ sự kết
                        hợp tinh tế giữa các nguyên liệu tươi ngon, gia vị độc đáo và cách chế biến khéo léo.
                         Mỗi vùng miền đều có những món ăn đặc trưng mang đậm bản sắc văn hóa.</p>
                    <button class="main-btn mt-3">Tìm hiểu thêm</button>
                </div>
            </div>
        </div>
        <div class="container food-type">
            <div class="row align-items-center">
                <div class="col-lg-5 col-md-12 text-sec mb-lg-0 mb-5">
                    <h2>Chúng tôi tạo nên thương hiệu từ những điều thuần túy đơn giản nhất</h2>
                    <ul class="list-unstyled py-3">
                        <li><i class="fa fa-check fs-3 me-2"></i>Nguyên liệu tươi ngon</li>
                        <li><i class="fa fa-check fs-3 me-2"></i>Hương vị hoàn hảo</li>
                        <li><i class="fa fa-check fs-3 me-2"></i>Đậm đà bản sắc vùng miền</li>
                    </ul>
                    <button class="main-btn mt-3">Tìm hiểu thêm</button>
                </div>
                <div class="col-lg-7 col-md-12">
                    <div class="card border-0">
                        <img decoding="async" src="{{ asset('imgs/about-pic-1.jpg') }}" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="story" style="background: url({{ asset('imgs/about-pic-3.jpg') }}) no-repeat center / cover">
        <div class="background-overlay"></div>
        <div class="story-section">
            <div class="container">
                <h2><q> Món ăn Việt - Yêu thương quay về </q></h2>
            </div>
        </div>
    </section>
@endsection
