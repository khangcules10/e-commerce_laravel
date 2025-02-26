@extends('master.admin')
@section('title', 'Thêm sản phẩm')
@section('main')

<div class="row">
    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
        <div class="col-md-9">
            <div class="form-group">
                <label for="">Tên sản phẩm</label>
                <input type="text" name="name" class="form-control" id="" placeholder="Nhập tên sản phẩm">
            </div>
            <div class="form-group">
                <label for="">Mô tả sản phẩm</label>
                <textarea name="description" class="form-control description"></textarea>
            </div>
            <div class="form-group">
                <label for="">Ảnh liên quan</label>
                <input type="file" name="other_img[]" class="form-control" multiple onchange="showOtherImage(this)">
                <hr>
                <div class="row" id="show_other_img">
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Danh mục</label>
                <select name="category_id" class="form-control">
                    <option value="" disabled selected>Chọn danh mục</option>
                    @foreach ($cats as $cat)                    
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="">Giá sản phẩm</label>
                    <input type="text" name="price" class="form-control" placeholder="Nhập giá">
                </div>
                <div class="form-group col-md-6">
                    <label for="">Giá khuyến mãi</label>
                    <input type="text" name="sale_price" class="form-control" placeholder="Nhập giá khuyến mãi">
                </div>
            </div>
            <div class="form-group">
                <label for="">Số lượng</label>
                <input type="number" name="quantity" class="form-control" placeholder="Nhập số lượng">
            </div>
            <div class="form-group">
                <label for="">Ảnh sản phẩm</label>
                <input type="file" name="img" class="form-control" onchange="showImage(this)">
                <img id="show_img" src="" alt="" width="100%">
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