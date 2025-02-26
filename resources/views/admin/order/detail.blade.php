@extends('master.admin')
@section('title', 'Chi tiết đơn hàng')
@section('main')
@if($order->status != 2)
    @if($order->status != 3)
    <a href="{{ route('order.update', $order->id) }}?status=2" class="btn btn-danger" onclick="return confirm('Bạn có chắc chắn không?')">Đã thanh toán</a>
    <a href="{{ route('order.update', $order->id) }}?status=3" class="btn btn-warning" onclick="return confirm('Bạn có chắc chắn không?')">Hủy</a>
    @else
    <a href="{{ route('order.update', $order->id) }}?status=0" class="btn btn-warning" onclick="return confirm('Bạn có chắc chắn không?')">Khôi phục</a>
    @endif
@endif
<div class="row">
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
                    <th>Địa chỉ <i class="fa fa-child" aria-hidden="true"></i></th>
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
        @endforeach
    </tbody>
</table>
<br>
<div class="text-center">
    <a href="{{ url()->previous() }}" class="btn btn-primary">Quay lại</a>
</div>

@endsection
