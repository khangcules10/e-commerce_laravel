@extends('master.admin')
@section('title', 'Quản lý người dùng')
@section('main')

<form action="" method="POST" class="form-inline" role="form">    
    <div class="form-group">
        <label for="" class="sr-only">label</label>
        <input id="myInput" type="email" class="form-control" placeholder="Tìm kiếm...">
    </div>

    <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i></button>
    <a href="{{ route('email_page') }}" class="btn btn-primary pull-right">Gửi email</a>

</form>

<br>

<table class="table table-hover">
    <thead>
        <tr>
            <th>STT</th>
            <th>Tên người dùng <span style="color: red">*</span></th>
            <th>Giới tính</th>
            <th>Email <span style="color: red">*</span></th>
            <th>Số điện thoại <span style="color: red">*</span></th>
            <th>Địa chỉ</th>
            <th>Ngày sinh</th>
            <th></th>
        </tr>
    </thead>
    <tbody id="myTable">
        @foreach ($data as $model)
        <tr>
            <td>{{ $loop->index + 1 }}</td>
            <td>{{ $model->username }}</td>
            <td>{{ $model->gender == 0 ? 'Nữ' : 'Nam'}}</td>
            <td>{{ $model->email }}</td>
            <td>{{ $model->phone }}</td>
            <td>{{ $model->address }}</td>
            <td>{{ $model->birthday }}</td>
            <td>
                <form action="{{ route('lock_account', $model->id) }}" method="POST">
                    @csrf
                    @if($model->status == 0)
                        <button type="submit" class="btn btn-success" onclick="return confirm('Bạn có muốn khóa không?')"><i class="fa fa-unlock"></i></button>
                    @else
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Bạn có muốn mở khóa không?')"><i class="fa fa-lock"></i></button>
                    @endif
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@stop()