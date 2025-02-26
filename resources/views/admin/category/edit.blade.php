@extends('master.admin')
@section('title', 'Chỉnh sửa danh mục'.'('.$category->name.')')
@section('main')

<div class="row">
    <div class="col-md-4">
        <form action="{{ route('category.update', $category->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label for="">Tên danh mục</label>
                <input type="text" class="form-control" id="" name="name" placeholder="Điền tên danh mục" value="{{ $category->name }}">
            </div>
        
            <div class="form-group">
                <label for="">Trạng thái</label>
                <div class="radio">
                    <label for="">
                        <input type="radio" name="status" value="1" {{ $category->status == 1 ? 'checked' : '' }}>
                        Hiển thị
                    </label>
                </div>
                <div class="radio">
                    <label for="">
                        <input type="radio" name="status" value="0" {{ $category->status == 0 ? 'checked' : '' }}>
                        Ẩn
                    </label>
                </div>
            </div>
            <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i>&nbsp;Lưu</button>
            <a href="{{ route('category.index') }}" class="btn btn-danger"><i class="fa fa-xmark"></i>&nbsp;Hủy</a>
        </form>

    </div>    
</div>    


@stop()