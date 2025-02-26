@extends('master.admin')
@section('title', 'Quản lý sản phẩm')
@section('main')

<form action="" method="POST" class="form-inline" role="form">       
    <div class="form-group">
        <label for="" class="sr-only">label</label>
        <input id="myInput" type="email" class="form-control" id="" placeholder="Tìm kiếm..." width="150px">
    </div>

    <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i></button>
    <a href="{{ route('product.create') }}" class="btn btn-success pull-right">Thêm sản phẩm</a>
</form>

<br>

<table class="table table-hover">
    <thead>
        <tr>
            <th>STT</th>
            <th>Hình ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Danh mục</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody id="myTable">
        @foreach ($data as $model)
        <tr>
            <td>{{ $loop->index + 1 }}</td>
            <td>
                <img src="uploads/product/{{ $model->image }}" alt="" width="40">
            </td>
            <td>{{ $model->name }}</td>
            <td>{{ $model->cat->name }}</td>
            <td>
                @if( $model->sale_price >0 )
                {{ number_format($model->price) }} <span class="label label-primary">{{ number_format($model->sale_price) }}</span>
                @else
                {{ number_format($model->price) }}
                @endif
            </td>
            <td>{{ $model->quantity }}</td>
            <td>
                <span class="{{ $model->quantity == 0 ? 'label label-danger' : 'label label-success' }}">
                    {{ $model->quantity == 0 ? 'Hết hàng' : 'Còn hàng' }}
                </span>
            </td>
            <td class="text-right">
                <form action="{{ route('product.destroy', $model->id) }}" method="post" >
                    @csrf
                    @method('DELETE')
                    <a href="{{ route('product.edit', $model->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?')"><i class="fa fa-trash"></i></button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div>
    {{ $data->links() }}  <!-- Liên kết phân trang -->
</div>

@stop()