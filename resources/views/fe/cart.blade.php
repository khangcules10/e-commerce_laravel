@extends('fe.index')
@section('title', 'Giỏ hàng')
@section('main')

<section class="contact-area" style="margin-top: 100px">
    <div class="contact-wrap">
        <div class="container">
                <table class="table">
                    <thead>
                        <tr>
                            <td>STT</td>
                            <td>Hình ảnh</td>
                            <td>Tên sản phẩm</td>
                            <td>Giá</td>
                            <td>Số lượng</td>
                            <td>Thành tiền</td> <!-- Thêm cột Thành tiền -->
                            <td></td>
                        </tr>
                    </thead>
                
                    <tbody>
                        @php
                            $total = 0; // Khởi tạo biến tổng tiền giỏ hàng
                        @endphp
                
                        @foreach ($carts as $item)
                            @php
                                $itemTotal = $item->quantity * $item->price; // Tính tổng tiền cho từng sản phẩm
                                $total += $itemTotal; // Cộng dồn vào tổng tiền giỏ hàng
                            @endphp
                            <tr>
                                <td scope="row">{{ $loop->index + 1 }}</td>
                                <td>
                                    <img src="uploads/product/{{ $item->prod->image }}" alt="" width="40">
                                </td>
                                <td>{{ $item->prod->name }}</td>
                                <td>{{ number_format($item->price, 0, ',', '.') }} đ</td> <!-- Hiển thị giá với định dạng tiền tệ -->
                                <td>
                                    <form action="{{ route('cart.update', $item->product_id) }}" method="get">
                                        <input type="number" value="{{ $item->quantity }}" name="quantity" style="width:60px; text-align:center">
                                        <button class="btn btn-success"><i class="fa fa-save"></i></button>
                                    </form>
                                </td>
                                <td>{{ number_format($itemTotal, 0, ',', '') }} đ</td> <!-- Hiển thị thành tiền với định dạng tiền tệ -->
                                <td>
                                    <a href="{{ route('cart.delete', $item->product_id) }}" 
                                       title="Xóa khỏi giỏ hàng" 
                                       class="btn btn-danger"
                                       onclick="return confirm('Bạn có muốn xóa khỏi giỏ hàng không?')">
                                       <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                
                    <tr>
                        <td colspan="5" class="text-right">TỔNG TIỀN :</td>
                        <td>{{ number_format($total, 0, ',', '') }} đ</td> <!-- Hiển thị tổng tiền với dấu chấm -->
                        <td></td>
                    </tr>
                
                    <tr>
                        <td colspan="5" class="text-right"><strong>PHƯƠNG THỨC THANH TOÁN :</strong></td>
                        <td>    
                            <div class="payment-container">
                                <div id="payment_method">
                                    <label>
                                        <input type="radio" name="payment_method" value="cod" checked>
                                        <span style="background-color: #55a880; color:#fdf1f7; padding: 4px 10px; border-radius: 3px; font-family: sans-serif">COD</span>     
                                        Thanh toán khi nhận hàng
                                    </label>
                                    <br>
                                    <label>
                                        <input type="radio" name="payment_method" value="online">
                                        <img src="{{ asset('imgs/vnpay-logo-inkythuatso-01.jpg') }}" alt="" width="55px">
                                        Thanh toán qua ví điện tử VNPAY
                                    </label>
                                </div>
                                <br><br>
                                <a href="" class="btn btn-primary">Mua tiếp</a>
                                @if($carts->count())
                                <a href="{{ route('cart.clear') }}" class="btn btn-danger" onclick="return confirm('Bạn có muốn xóa tất cả không?')">Xóa hết</a>
                                <button type="button" class="btn btn-success" id="btn-submit">Thanh toán</button>                    
                                @endif
                            </div>
                        </td>
                    </tr>
                </table>    
                <form id="vnpay-form" action="{{ route('payment') }}" method="POST" style="display:none;">
                    @csrf
                    <input type="hidden" name="total" value="{{ $total }}">
                    <input type="hidden" name="cart_id" value="{{ $carts->pluck('product_id')->implode(',') }}">
                </form>

                <script>
                    // Lấy các nút radio và nút Thanh toán
                    const confirmButton = document.getElementById('btn-submit');
                
                    // Lắng nghe sự kiện click vào nút Thanh toán
                    confirmButton.addEventListener('click', function () {
                        
                        // Lấy giá trị của nút radio được chọn
                        const selectedValue = document.querySelector('input[name="payment_method"]:checked').value;
                
                        if (selectedValue === 'cod') {
                            // Chuyển hướng tới trang checkout khi chọn "Thanh toán khi nhận hàng"
                            window.location.href = "{{ route('order.checkout') }}";
                        } else if (selectedValue === 'online') {
                            // Gửi form POST khi chọn "Thanh toán online"
                            document.getElementById('vnpay-form').submit();
                        }
                    });
                </script>
                                
            <br>
            <div class="text-center pb-3">
               
            </div>
        </div>
    </div>
</section>

@endsection
