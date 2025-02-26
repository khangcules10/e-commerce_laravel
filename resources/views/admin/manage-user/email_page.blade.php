@extends('master.admin')
@section('title', 'Gửi email')
@section('main')

<div class="row">
    <form action="" method="POST">
    @csrf
        <div class="col-md-9">
            <div class="form-group">
                <label for="">Tiêu đề</label>
                <input type="text" name="mail-subject" class="form-control" id="" placeholder="Nhập tên sản phẩm">
            </div>
            <div class="form-group">
                <label for="">Nội dung</label>
                <textarea name="mail-content" class="form-control mail-content"></textarea>
            </div>
            <button class="btn btn-primary" type="submit"><i class="fa fa-envelope"></i>&nbsp;Gửi</button>
            <a href="{{ url()->previous() }}" class="btn btn-danger"><i class="fa fa-xmark"></i>&nbsp;Hủy</a>

        </div>
    </form>
</div>    

@endsection

@section('css')
<link rel="stylesheet" href="ad_assets/plugins/summernote/summernote.min.css">
@endsection

@section('js')
<script src="ad_assets/plugins/summernote/summernote.min.js"></script>
<script>
    $('.mail-content').summernote({
        height: 250
    });
</script>
@endsection