@extends('fe.index')
@section('title', 'Đặt hàng')
@section('main')

<section class="contact-area" style="margin-top: 100px">
    <div class="contact-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <table class="table">
                        <thead>
                            <tr>
                                <td>STT</td>
                                <td>Ảnh sản phẩm</td>
                                <td>Tên sản phẩm</td>
                                <td>Giá</td>
                                <td>Số lượng</td>
                            </tr>
                        </thead>
        
                        <tbody>
                            @foreach ($carts as $item)
                                <tr>
                                    <td scope="row">{{ $loop -> index + 1 }}</td>
                                    <td>
                                        <img src="/uploads/product/{{ $item->prod->image }}" alt="" width="40">
                                    </td>
                                    <td>{{ $item->prod->name }}</td>
                                    <td>{{ $item->price }}</td>
                                    <td>
                                        {{ $item->quantity }}                                    
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
        
                </div>

                <div class="col-md-4">
                    <form action="" method="post">
                        @csrf
                        <!-- username -->
                        <h3>Thông tin người nhận</h3>
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="fa-solid fa-user"></i>
                            </span>
                            <input type="text" 
                                   required="required" 
                                   name="username" 
                                   class="form-control form-control-lg fs-6" 
                                   placeholder="Tên tài khoản"
                                   value="{{ $auth->username }}"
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
                                   placeholder="VD: nguyenvana@email.com"
                                   value="{{ $auth->email }}"
                            >
                        </div>
                        <!-- phone -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <input type="string" 
                                   required="required" 
                                   name="phone" 
                                   id="phone" 
                                   class="form-control form-control-lg fs-6" 
                                   placeholder="Số điện thoại"
                                   value="{{ $auth->phone }}"
                            >
                        </div>
                        <!-- address -->
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="fa-solid fa-home"></i>
                            </span>
                            <input type="text" 
                                    required="required" 
                                    name="address" 
                                    id="address" 
                                    class="form-control form-control-lg fs-6" 
                                    placeholder="Địa chỉ"
                                    value="{{ $auth->address }}"
                            >
                        </div>
                        <button type="submit" class="btn btn-primary">Đặt hàng</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection
