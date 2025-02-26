<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NotifyUser;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function index() {
        return view('admin.index');
    }

    public function manage_user() {
        $data = User::orderBy('id', 'DESC')->where('role', 0)->paginate(10);
        return view('admin.manage-user.index', compact('data'));
    }

    public function lock_account(Request $request, $id) {
        $user = User::find($id);
        if (!$user) {
            return redirect()->back()->with('no', 'Người dùng không tồn tại.');
        }

        $user->status =  $user->status == 0 ? 1 : 0;
        $user->save();

        $message = $user->status == 1 ? 'Đã khóa tài khoản' : 'Mở khóa thành công';
        return redirect()->back()->with('yes', $message);    
    }

    public function email_page() {
        return view('admin.manage-user.email_page');
    }

    public function send_email_notify(Request $request) {
        $request->validate([
            'mail-subject' => 'required|string|max:100',
            'mail-content' => 'required',
        ]);

        $subject = $request->input('mail-subject');
        $content = $request->input('mail-content');

        $users = User::select('username', 'email')->where('status', 0)->get();

        foreach ($users as $user) {
            $data = [
                'name' => $user->username,
                'message' => $content,
            ];

            Mail::to($user->email)->send(new NotifyUser($data, $subject));
        }
        return redirect()->back()->with('yes', 'Gửi email thành công');
    }
}
