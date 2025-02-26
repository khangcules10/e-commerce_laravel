@extends('fe.index')
@section('title', $cat->name)

@section('css')
<link rel="stylesheet" href="{{ asset('css/menu.css') }}">
@endsection

@section('main')
<section class="shop-area">
    <div class="container">
        <div class="shop-inner-wrap">
            <div class="row">
                <div class="col-xl-9 col-lg-8">
                    <div class="shop-top-wrap mb-4">
                        <div class="row align-items-center text-center">
                            <div class="col-md-6">
                                <div class="shop-showing-result">
                                    <p>Hiển thị {{ $products->firstItem() }}-{{ $products->lastItem() }} kết quả trên {{ $products->total() }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                {{-- <div class="shop-ordering">
                                    <select name="orderby" class="orderby">
                                        <option value="Default sorting">Sắp xếp theo giá</option>
                                        <option value="Sort by popularity">Sort by popularity</option>
                                        <option value="Sort by average rating">Sort by average rating</option>
                                        <option value="Sort by latest">Sort by latest</option>
                                        <option value="Sort by latest">Sort by latest</option>
                                    </select>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    <div class="shop-item-wrap">
                        <div class="row">
                            @foreach ($products as $prod)
                            <div class="col-xl-4 col-md-6">
                                <div class="product-item inner-product-item">
                                    <div class="product-thumb mb-4">
                                        <a href="{{ route('home_product', $prod->id) }}"><img src="/uploads/product/{{ $prod->image }}" alt=""></a>
                                    </div>
                                    <div class="product-content">
                                        <h2 class="title"><a href="{{ route('home_product', $prod->id) }}">{{ $prod ->name }}</a></h2>
                                        @if($prod->sale_price >0)
                                        <span class="text-decoration-line-through price" ><small>{{ number_format($prod->price) }}</small></span>
                                        <span class="price" >{{ number_format($prod->sale_price) }}</span>
                                        @else
                                        <span class="price">{{ number_format($prod->price) }}</span>
                                        @endif
                                    </div>
                                    <div class="product-shape">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 303 445" preserveAspectRatio="none">
                                            <path d="M319,3802H602c5.523,0,10,5.24,10,11.71l-10,421.58c0,6.47-4.477,11.71-10,11.71H329c-5.523,0-10-5.24-10-11.71l-10-421.58C309,3807.24,313.477,3802,319,3802Z" transform="translate(-309 -3802)" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            <div class="pagination-wrap mt-4">
                                {{ $products->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4">
                    <div class="shop-sidebar">
                        <div class="shop-widget mb-4">
                            {{-- <h4 class="sw-title">Lọc theo</h4>
                            <div class="price_filter">
                                <div class="price_amount">
                                    <label for="amount">Giá:</label>
                                    <input type="text" id="amount" name="price" placeholder="Nhập giá sản phẩm"/>
                                    <input type="submit" class="btn" value="Lọc">
                                </div>
                            </div> --}}
                        </div>
                        <div class="shop-widget mb-4">
                            <h4 class="sw-title">Danh mục</h4>
                            <div class="shop-cat-list">
                                <ul class="list-wrap">
                                    @foreach ($categories as $cat)
                                    <li>
                                        <div class="shop-cat-item">
                                            <a href="{{ route('home_category', $cat->id) }}" class="form-check-label" for="catOne">{{ $cat->name }}<span>{{ $cat->products->count() }}</span></a>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="shop-widget">
                            <h4 class="sw-title">Sản phẩm mới nhất</h4>
                            <div class="latest-products-wrap">
                                @foreach ($news_products as $np)
                                <div class="lp-item">
                                    <div class="lp-thumb me-2">
                                        <a href="{{ route('home_product', $np->id) }}"><img src="/uploads/product/{{ $np->image }}" alt="" width="100px"></a>
                                    </div>
                                    <div class="lp-content">
                                        <h4 class="title"><a href="{{ route('home_product', $np->id) }}">{{ $np->name }}</a></h4>
                                        @if($np->sale_price >0)
                                        <span class="text-decoration-line-through price" ><small>{{ number_format($np->price) }}</small></span>
                                        <span class="price">{{ number_format($np->sale_price) }}</span>
                                        @else
                                        <span class="price">{{ number_format($np->price) }} <small></small></span>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
