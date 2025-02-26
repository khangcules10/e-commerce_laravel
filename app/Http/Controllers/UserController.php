<?php
namespace App\Http\Controllers;

use App\Mail\ForgotPassword;
use App\Models\User;
use App\Models\UserResetToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;


class UserController extends Controller
{
    public function login() {
        return view('account.login');
    }

    public function register() {
        return view('account.register');
    }

    public function postRegister(Request $req) {
        if($req->password != $req->confirmPassword){
            return redirect()->back()->with('error','Mật khẩu không khớp');
        } else {
            $req->merge(['password'=>Hash::make($req->password)]);
            try {
                User::create($req->all());
             } catch (\Throwable $th) {
                dd($th);
            }
            return redirect()->route('login',['message' => 'Đăng ký thành công']);
        }
    }

    public function postLogin(Request $req) {
        if(Auth::attempt(['username' => $req->username, 'password' => $req->password])){
            $user = Auth::user();
            if($user->role == 0 && $user->status == 0) {
                return redirect()->route('index');
            } elseif($user->role == 0 && $user->status == 1) {
                return redirect()->back()->with('error', 'Tài khoản của bạn đã bị khóa');
            } else {
                return redirect()->route('admin.index');
            }
        }
        return redirect()->back()->with('error','Tài khoản hoặc mật khẩu bị sai!');
    }

    public function logout() {
        Auth::logout();
        return redirect()->back();
    }

    public function forgotPassword() {
        return view('account.forgot_password');
    }

    public function check_forgot_password(Request $req) {
        // kiểm tra email có tồn tại trong bảng users không?
        $req->validate([
            'email' => 'required|exists:users'
        ]);
        // lấy thông tin người dùng 
        $user = User::where('email', $req->email)->first();


        // bắt đầu gửi mail
        $token = \Str::random(40);
        $tokenData = [
            'email' => $req->email,
            'token' => $token
        ];
        if(UserResetToken::create($tokenData)) {
            // nếu token được tạo thành công thì bắt đầu gửi mail
            Mail::to($req->email)->send(new ForgotPassword($user, $token));
            return redirect()->back()->with('ok', 'kiem tra email');

        }
        return redirect()->back()->with('no', 'loi');
    }

    public function resetPassword($token) {
        $tokenData = UserResetToken::checkToken($token);
        return view('account.reset_password');
    }

    public function check_reset_password($token) {
        request()->validate([
            'password' => 'required|min:4',
            'confirmPassword' => 'required|same:password',
        ]);

        $tokenData = UserResetToken::checkToken($token);
        $user = $tokenData->user;

        $data = [
            'password' => bcrypt((request('password')))
        ];
        
        $check = $user->update($data);

        if($check) {
            return redirect()->back()->with('ok','thanh cong');
        }
        return redirect()->back()->with('no','sai');
    }

    public function profile() {
        $auth = auth('web')->user();
        return view('account.profile', compact('auth'));
    }

    public function check_profile(Request $req) {
        $auth = auth('web')->user();
        $req->validate([
            'username' => 'required',
            'email' => 'required'
        ]);

        $data = $req->only('username', 'email', 'phone', 'gender', 'birthday', 'address');

        if($auth->update($data)) {
            return redirect()->back()->with('yes', 'Cập nhật thành công');
        } else {
            return redirect()->back()->with('no', 'Cập nhật thất bại');
        }
    }
    
    public function change_password() {
        return view('account.change_password');
    }

    public function check_change_password(Request $req) {
        $auth = auth('web')->user();
        $req->validate([
            'old-password' => ['required', function($attr, $value, $fail) use($auth) {
                if(!Hash::check($value, $auth->password)) {
                    $fail('Mật khẩu cũ không chính xác');
                }
            }],
            'password' => 'required|min:4',
            'confirm-password' => 'required|same:password'
        ]);
        $data['password'] = bcrypt($req->password);

        if($auth->update($data)) {
            return redirect()->route('login')->with('yes', 'Đổi mật khẩu thành công');
        } else {
            return redirect()->back()->with('no', 'Đổi mật khẩu thất bại');
        }
    }
}
