@extends('fe.index')
@section('title', 'Đổi mật khẩu')

@section('css')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endsection

@section('main')
    <section class="profile">
        <h3 class="profile-title text-center">Đổi mật khẩu</h3> {{-- chao ban --}}
        <div class="col-lg-12 d-flex justify-content-center">
            <form action="" method="POST">
                @csrf
                <div class="form-group mt-3">
                    <label for="old-password">Mật khẩu cũ <span style="color: red">*</span></label>
                    <input type="password" name="old-password"  class="form-control" required />
                </div>
                <div class="form-group mt-3">
                    <label for="password">Mật khẩu mới <span style="color: red">*</span></label>
                    <input type="password" name="password"  class="form-control" required />
                </div>
                <div class="form-group mt-3">
                    <label for="confirm-password">Xác nhận mật khẩu mới <span style="color: red">*</span></label>
                    <input type="password" name="confirm-password"  class="form-control" required />
                </div>

                <div class="form-group mt-3">
                    <button type="submit" class=" btn btn-primary">Cập nhật</button>
                    <a href="{{ url()->previous() }}" class="btn btn-danger" >Hủy</a>
                </div>
            </form>
        </div>
    </section>


@endsection
