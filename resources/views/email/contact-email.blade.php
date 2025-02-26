<!DOCTYPE html>
<html>
<head>
</head>
<body>
    <h2>Thông tin khách hàng</h2>
    <p><strong>Tên:</strong> {{ $data['name'] }}</p>
    <p><strong>Số điện thoại:</strong> {{ $data['phone'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <h3>Nội dung:</h3>
    <p>{{ $data['contact'] }}</p>
</body>
</html>
