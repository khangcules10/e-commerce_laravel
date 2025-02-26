@extends('master.admin')
@section('title', 'Thêm danh mục')
@section('main')

<div class="row">
    <div class="col-md-4">
        <form action="{{ route('category.store') }}" method="POST" >
            @csrf
            <div class="form-group">
                <label for="">Tên danh mục</label>
                <input type="text" class="form-control" name="name" placeholder="Điền tên danh mục">
            </div>
        
            <div class="form-group">
                <label for="">Trạng thái</label>
                <div class="radio">
                    <label for="">
                        <input type="radio" name="status" value="1" required>
                        Hiển thị
                    </label>
                </div>
                <div class="radio">
                    <label for="">
                        <input type="radio" name="status" value="0" required>
                        Ẩn
                    </label>
                </div>
            </div>
            <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i>&nbsp;Lưu</button>
            <a href="{{ url()->previous() }}" class="btn btn-danger"><i class="fa fa-xmark">&nbsp;</i>Hủy</a>
        </form>

    </div>    
</div>    


@stop()