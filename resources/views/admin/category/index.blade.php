@extends('master.admin')
@section('title', 'Quản lý danh mục')
@section('main')

<form action="" method="POST" class="form-inline" role="form">
    <div class="form-group">
        <label for="" class="sr-only">label</label>
        <input id="myInput" type="email" class="form-control" id="" placeholder="Tìm kiếm...">
    </div>

    <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i></button>
    <a href="{{ route('category.create') }}" class="btn btn-success pull-right" type="submit">Thêm danh mục</a>
</form>

<br>

<table class="table table-hover">
    <thead>
        <tr>
            <th>STT</th>
            <th>Tên danh mục</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody id="myTable">
        @foreach($data as $model)
        <tr>
            <td>{{ $loop->index + 1 }}</td>
            <td>{{ $model->name }}</td>
            <td>{{ $model->status == 0 ? 'Ẩn' : 'Hiển thị' }}</td>
            <td class="text-right">
                <form action="{{ route('category.destroy', $model->id) }}" method="post" >
                    @csrf
                    @method('DELETE')
                    <a href="{{ route('category.edit', $model->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này không?')"><i class="fa fa-trash"></i></button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@stop()