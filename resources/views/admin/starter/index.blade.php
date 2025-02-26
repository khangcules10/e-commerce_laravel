@extends('master.admin')
@section('title', 'Quản lý giao diện')
@section('main')

<form action="" method="POST" class="form-inline" role="form">    
    <a href="{{ route('starter.create') }}" class="btn btn-success pull-right"><i class="fa fa-plus"></i></a>

</form>

<br>

<table class="table table-hover">
    <thead>
        <tr>
            <th>STT</th>
            <th>Tiêu đề</th>
            <th style="width: 400px">Mô tả</th>
            <th>Ảnh</th>
            <th>Trạng thái</th>
            <th></th>
        </tr>
    </thead>
    <tbody id="myTable">
        @foreach ($data as $model)
        <tr>
            <td>{{ $loop->index + 1 }}</td>
            <td>{{ $model->starter_title }}</td>
            <td>{{ $model->starter_description }}</td>
            <td>                
                <img src="uploads/product/{{ $model->starter_img }}" alt="" width="40">
            </td>
            <td>
                @if($model->status == 1)
                    <a href="{{ route('starter.toggle-status', $model->id) }}" class="btn btn-success btn-sm">
                        Hiển thị
                    </a>
                @else
                    <a href="{{ route('starter.toggle-status', $model->id) }}" class="btn btn-github btn-sm">
                        Ẩn
                    </a>
                @endif
            </td>
            <td class="text-right">
                <form action="{{ route('starter.destroy', $model->id) }}" method="post" >
                    @csrf
                    @method('DELETE')
                    <a href="{{ route('starter.edit', $model->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                    <button class="btn btn-sm btn-danger" onclick="return confirm('are u sure want to delete')"><i class="fa fa-trash"></i></button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@stop()