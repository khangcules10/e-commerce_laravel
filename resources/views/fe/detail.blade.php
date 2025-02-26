@extends('fe.index')
@section('title', 'chi tiet don hang')
@section('main')

<section class="contact-area" style="margin-top: 100px;">
    <div class="contact-wrap">
        <div class="container">
            <div class="row pt-3">
                <div class="col-md-6">
                    <h3>Thông tin người đặt</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Họ và tên</th>
                                <td>{{ $auth->username }}</td>
                            </tr>
                            <tr>
                                <th>Số điện thoại</th>
                                <td>{{ $auth->phone }}</td>
                            </tr>
                            <tr>
                                <th>Địa chỉ</th>
                                <td>{{ $auth->address }}</td>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="col-md-6">
                    <h3>Thông tin người nhận</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Họ và tên</th>
                                <td>{{ $order->username }}</td>
                            </tr>
                            <tr>
                                <th>Số điện thoại</th>
                                <td>{{ $order->phone }}</td>
                            </tr>
                            <tr>
                                <th>Địa chỉ</th>
                                <td>{{ $order->address }}</td>
                            </tr>
                        </thead>
                    </table>
        
                </div>
            </div>
            <h3>Thông tin sản phẩm</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Giá</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $total = 0 ?>
                    @foreach ($order->details as $item)
                        <tr>
                            <td scope="row">{{ $loop -> index + 1 }}</td>
                            <td>
                                <img src="/uploads/product/{{ $item->product->image }}" alt="" width="40">
                            </td>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price) }}vnđ</td>
                            <td>{{ number_format($item->price * $item->quantity) }}vnđ</td>
                        </tr>
                        <?php $total += $item->price * $item->quantity ?>
                    @endforeach
                </tbody>
            </table>
            <div class="row">
                Tổng tiền: {{ number_format($total) }}
            </div>
            <br>
            <div class="text-center pb-3">
                <a href="{{ url()->previous() }}" class="btn btn-primary">Trở về</a>

            </div>
        </div>
    </div>
</section>


@endsection
