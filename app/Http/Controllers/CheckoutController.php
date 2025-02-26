<?php

namespace App\Http\Controllers;

use App\Mail\OrderMail;
use App\Models\Order;
use App\Models\order_details;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{

    public function checkout() {
        $auth = auth('web')->user();
        return view('fe.checkout', compact('auth'));
    }

    public function history() {
        $auth = auth('web')->user();
        return view('fe.history', compact('auth'));
    }

    public function detail(Order $order) {
        $auth = auth('web')->user();
        return view('fe.detail', compact('auth', 'order'));
    }

    public function post_checkout(Request $req) {
        $auth = auth('web')->user();
        $req->validate([
            'username' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $data = $req->only('username', 'email', 'phone', 'address');
        $data['user_id'] = $auth->id;
        
        if($order = Order::create($data)) {
            $token = \Str::random(40);
            foreach($auth->carts as $cart) {
                $data1 = [
                    'order_id' => $order->id,
                    'product_id' => $cart->product_id,
                    'price' => $cart->price,
                    'quantity' => $cart->quantity,
                ];
                
                order_details::create($data1);

                // giảm số lượng sản phẩm đi khi đơn hàng được tạo
                $product = Product::find($cart->product_id); 
                if ($product) {
                    $product->quantity -= $cart->quantity;
                    $product->save(); 
                }
            }
            
            $order->token = $token;
            $order->save();
            Mail::to($auth->email)->send(new OrderMail($order, $token));
            return redirect()->back()->with('yes', 'Đã tạo đơn hàng thành công');

        }
        return redirect()->route('index')->with('no', 'Lỗi tạo đơnđơn');

    }

    public function verify($token) {
        $order = Order::where('token', $token)->first();
        if($order) {
            $order->token = null;
            $order->status =1;
            $order->save();
            return redirect()->route('index')->with('yes', 'Xác nhận đơn hàng thành công');
        }
    }

    public function cancel($id) {
        $order = Order::where('id', $id)->first();
        if($order) {
            $order->status =3;
            $order->save();
            return redirect()->route('index')->with('yes', 'Xóa thành công');
        }
    }
    
}
