@extends('fe.index')
@section('title', $product->name)

@section('css')
<link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endsection

@section('main')
<section class="shop-details-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="shop-details-images-wrap">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane show active" id="itemOne-tab-pane" role="tabpanel" aria-labelledby="itemOne-tab" tabindex="0">
                            <a href="/uploads/product/{{ $product->image }}" class="popup-image">
                                <img id="big-img" src="/uploads/product/{{ $product->image }}" alt="{{ $product->name }}">
                            </a>
                        </div>
                    </div>
                    <ul class="nav nav-tabs">
                        {{-- li anh goc --}}
                        <li class="nav-item" role="presentation">
                            <button class="nav-link">
                                <img class="thumb-image" src="/uploads/product/{{ $product->image }}" alt="" width="120px">
                            </button>
                        </li>
                        @foreach ($product->images as $img)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link">
                                <img class="thumb-image" src="/uploads/product/{{ $img->image }}" alt="" width="120px">
                            </button>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="shop-details-content">
                    <h2 class="title">{{ $product->name }}</h2>
                    {{-- <div class="review-wrap">
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span>(4 customer reviews)</span>
                    </div> --}}
                    @if($product->sale_price >0)
                    <span class="text-decoration-line-through fs-4 price" ><small>{{ number_format($product->price) }}</small></span>
                    <span class="price" >{{ number_format($product->sale_price) }}</span>
                    @else
                    <span class="price">{{ number_format($product->price) }}</span>
                    @endif
                    {{-- <div class="product-count-wrap">
                        <span class="title">Hurry Up! Sale ends in:</span>
                        <div class="coming-time" data-countdown="2025/7/6"></div>
                    </div> --}}
                    <div class="product-description">{!! $product->description !!}</div>
                    <div class="shop-details-qty">
                        {{-- <span class="title">SỐ LƯỢNG :</span> --}}
                        <div class="shop-details-qty-inner">
                            {{-- <form action="#">
                                <div class="cart-plus-minus">
                                    <input type="text" value="1">
                                    <div class="dec button">-</div>
                                    <div class="inc button">+</div>
                                </div>
                            </form> --}}
                            <a href="{{ route('cart.add', $product->id) }}" class="add-to-cart">THÊM VÀO GIỎ HÀNG</a>
                        </div>
                    </div>
                    {{-- <a href="#" class="buy-btn">MUA NGAY</a> --}}
                    <div class="payment-method-wrap mb-3">
                        <span class="title">PHƯƠNG THỨC THANH TOÁN:</span>
                        <img src="{{ asset('imgs/payment_method.png') }}" alt="">
                    </div>
                    <div class="title-id">ID: {{ $product->id }}</div>
                    <div class="title-category">DANH MỤC: {{ $product->cat->name }}</div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="product-desc-wrap">
                    <ul class="nav nav-tabs" id="descriptionTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description-tab-pane" type="button" role="tab" aria-controls="description-tab-pane" aria-selected="true">Mô tả sản phẩm</button>
                        </li>
                        {{-- <li class="nav-item" role="presentation">
                            <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-tab-pane" type="button" role="tab" aria-controls="reviews-tab-pane" aria-selected="false">Phản hồi (0)</button>
                        </li> --}}
                    </ul>
                    <div class="tab-content" id="descriptionTabContent">
                        <div class="tab-pane fade show active" id="description-tab-pane" role="tabpanel" aria-labelledby="description-tab" tabindex="0">
                            <div class="product-description-content">
                                {!! $product->description !!}
                            </div>
                        </div>
                        <div class="tab-pane fade" id="reviews-tab-pane" role="tabpanel" aria-labelledby="reviews-tab" tabindex="0">
                            <div class="product-desc-review">
                                <div class="product-desc-review-title mb-15">
                                    <h5 class="title">Phản hồi từ khách hàng (0)</h5>
                                </div>
                                <div class="left-rc">
                                    <p>No reviews yet</p>
                                </div>
                                <div class="right-rc">
                                    <a href="#">Viết phản hồi</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('js')
<script>
    //change image
    $('.thumb-image').click(function(e){
        e.preventDefault();

        var _url = $(this).attr('src');

        $('#big-img').attr('src', _url)
    })
    //change quanlity button
    $(document).ready(function () {
        const $input = $('.cart-plus-minus input');
        const $decButton = $('.cart-plus-minus .dec');
        const $incButton = $('.cart-plus-minus .inc');

        $decButton.on('click', function () {
            let value = parseInt($input.val()) || 0;
            if (value > 0) {
                $input.val(value - 1);
            }
        });

        $incButton.on('click', function () {
            let value = parseInt($input.val()) || 0;
            $input.val(value + 1);
        });
    });
</script>
@endsection