<div style="border: 3px solid green; padding: 15px; background: lightgreen: width; 600px; margin: auto">
    <h3>xin chao {{ $user->name }} </h3>

    <a href="{{ route('reset_password', $token) }}">nhan day de doi mat khau</a>
</div>