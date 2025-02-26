<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index() {
        $status = request('status', 1);
        $orders = Order::orderBy('id', 'DESC')->where('status', $status)->paginate();
        return view('admin.order.index', compact('orders') );
    }

    public function show(Order $order) {
        $auth = $order->user;
        return view('admin.order.detail', compact('auth', 'order'));
    }

    public function update(Order $order) {
        $status = request('status', 1);    
        if($order->status !=2) {
            $order->update(['status' => $status]);
            return redirect()->route('order.index')->with('yes', 'cap nhat trang thai thanh cong');
        }
        return redirect()->route('order.index')->with('no', 'cap nhat that bai');

    }

}
