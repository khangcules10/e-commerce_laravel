<div style="border: 3px solid green; padding: 15px; background: lightgreen: width; 600px; margin: auto">
    <h3>xin chao {{ $order->user->username }} </h3>

    <h4>chi tiet don hang</h4>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>stt</th>
            <th>ten san pham</th>
            <th>gia</th>
            <th>so luong</th>
            <th>tong tien</th>
        </tr>
        <?php $total = 0 ?>
        @foreach ($order->details as $detail)       
        <tr>
            <th>{{ $loop->index + 1 }}</th>
            <th>{{ $detail->product->name }}</th>
            <th>{{ $detail->price }}</th>
            <th>{{ $detail->quantity }}</th>
            <th>{{ number_format($detail->price * $detail->quantity) }}</th>
        </tr>
        <?php $total += $detail->price * $detail->quantity ?>
        @endforeach
        <tr>
            <th colspan="4">thanh tien</th>
            <th>{{ number_format($total) }}</th>
        </tr>
    </table>

    <a href="{{ route('order.verify', $token) }}">nhan day de xac nhan don hang</a>
</div>