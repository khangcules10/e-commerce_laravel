@extends('fe.index')
@section('title', 'Lịch sử đơn hàng')
@section('main')

<section class="contact-area" style="margin-top: 100px">
    <div class="contact-wrap">
        <div class="container">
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
                    @foreach ($auth->orders as $item)
                        <tr>
                            <td scope="row">{{ $loop -> index + 1 }}</td>
                            <td>
                                {{ $item->created_at->format('d/m/Y H:i:s') }}                            
                            </td>
                            <td>
                                @if($item->status == 0)
                                    <span class="text-bg-secondary p-1 rounded-2">Chưa xác nhận</span>
                                @elseif ($item->status ==1)
                                    <span class="text-bg-primary p-1 rounded-2">Đã xác nhận</span>
                                @elseif ($item->status ==2)
                                    <span class="text-bg-success p-1 rounded-2">Đã thanh toán</span>
                                @else
                                    <span class="text-bg-danger p-1 rounded-2">Đã hủy</span>
                                @endif
                            </td>
                            <td>{{ number_format($item->totalPrice) }}vnđ</td>
                            <td>
                                <a href="{{ route('order.detail', $item->id) }}" class="btn btn-primary">Xem chi tiết</a>
                                <a href="{{ route('order.cancel', $item->id) }}" class="{{ $item->status == 0 ? 'btn btn-danger' : 'btn btn-danger disabled' }}" 
                                           title="Hủy đơn hàng" 
                                           onclick="return confirm('Bạn chắc chắn muốn hủy đơn hàng không?')"><i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>


@endsection
