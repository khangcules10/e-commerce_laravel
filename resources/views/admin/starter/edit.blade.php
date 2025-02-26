@extends('master.admin')
@section('title', 'Chỉnh  ')
@section('main')

<div class="row">
    <form action="{{ route('starter.update', $starter->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="col-md-9">
            <div class="form-group">
                <label for="">Tiêu đề</label>
                <input type="text" name="starter_title" class="form-control" value="{{ $starter->starter_title }}">
            </div>
            <div class="form-group">
                <label for="">Mô tả</label>
                <textarea name="starter_description" class="form-control" rows="5">{{ $starter->starter_description }}</textarea>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Ảnh tiêu đề</label>
                <input type="file" name="starter_img" class="form-control" onchange="showImage(this)">
                <img id="show_img" src="/uploads/product/{{ $starter->starter_img }}" alt="" width="100%">
            </div>
            <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i>&nbsp;Lưu</button>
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
    $('.description').summernote({
        height: 250
    });

    function showImage(input) {
        if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#show_img').attr('src', e.target.result);
        };

        reader.readAsDataURL(input.files[0]);
        }
    }

    function showOtherImage(input) {
        if (input.files && input.files.length) {
            
            var _html = '';
            for(let i =0; i < input.files.length; i++) {
                var file = input.files[i];

                var reader = new FileReader();

                reader.onload = function (e) {
                    _html += `
                        <div class="thumbnail col-md-3">
                            <img src="${e.target.result}" alt="" width="100%">
                        </div>
                    `;
                    $('#show_other_img').html(_html);
                };

                reader.readAsDataURL(file);

            }
        }
    }
</script>
@endsection