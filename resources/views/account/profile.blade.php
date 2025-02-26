@extends('fe.index')
@section('title', 'Thông tin cá nhân')

@section('css')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endsection

@section('main')
    <section class="profile">
        <h3 class="profile-title text-center">Thông tin cá nhân</h3>
        <div class="col-lg-12 mt-5  d-flex justify-content-center">
            <form action="" method="POST">
                @csrf
                <div class="row">
                    <div class="form-group col-md-8">
                        <label for="username">Tên người dùng <span style="color: red">*</span></label>
                        <input type="text" name="username" class="form-control" value="{{ $auth->username }}" required />
                    </div>
                    <div class="form-group col-md-4 mt-3 mt-md-0">
                        <label for="gender">Giới tính</label>
                        <select name="gender" class="form-control">
                            <option value="1" {{ $auth->gender == 1 ? 'selected' : '' }}>Nam</option>
                            <option value="0" {{ $auth->gender == 0 ? 'selected' : '' }}>Nữ</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="form-group col-md-5 mt-3 mt-md-0">
                        <label for="birthday">Ngày sinh</label>
                        <input type="date" name="birthday" class="form-control" value="{{ $auth->birthday }}">
                    </div>

                    <div class="form-group col-md-7">
                        <label for="phone">Số điện thoại</label>
                        <input type="text" name="phone"  class="form-control" value="{{ $auth->phone }}"/>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label for="name">Email <span style="color: red">*</span></label>
                    <input type="email" name="email"  class="form-control" value="{{ $auth->email }}" required />
                </div>
                <div class="form-group mt-3">
                    <label for="name">Địa chỉ </label>
                    <input type="text" name="address" class="form-control" value="{{ $auth->address }}"/>
                </div>
                <div class="form-group mt-3">
                    <button type="submit" class=" btn btn-primary">Cập nhật</button>
                    <a href="{{ url()->previous() }}" class="btn btn-danger" >Hủy</a>
                </div>
            </form>
        </div>
    </section>


@endsection
