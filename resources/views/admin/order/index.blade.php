@extends('master.admin')
@section('title', 'Quản lý đơn hàng')
@section('main')

<table class="table">
    <thead>
        <tr>
            <td>STT</td>
            <td>Ngày đặt</td>
            <td>Trạng thái</td>
            <td>Tổng tiền</td>
            <td></td>
        </tr>
    </thead>

    <tbody>
        @foreach ($orders as $item)
            <tr>
                <td scope="row">{{ $loop -> index + 1 }}</td>
                <td>
                    {{ $item->created_at->format('d/m/Y H:i:s') }}                            
                </td>
                <td>
                    @if($item->status == 0)
                        <span>Chưa xác nhận</span>
                    @elseif ($item->status ==1)
                        <span>Đã xác nhận</span>
                    @elseif ($item->status ==2)
                        <span>Đã thanh toán</span>
                    @else
                        <span>Đã hủy</span>
                    @endif
                </td>
                <td>{{ number_format($item->totalPrice) }}vnđ</td>
                <td>
                    <a href="{{ route('order.show', $item->id) }}" class="btn btn-primary">xem chi tiet</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>


@endsection
