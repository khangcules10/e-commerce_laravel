<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\order_details;
use Illuminate\Support\Facades\Auth;


class PaymentController extends Controller
{
    public function vnpay_payment(Request $request)
    {
        
        $include_chars = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $charLength = strlen($include_chars);
        $randomString = '';
        for ($i = 0; $i < 5; $i++) {
            $randomString .= $include_chars[rand(0, $charLength - 1)];
        }
        $data = $request->all();
        $user_id = Auth::id();
        $vnp_Url = "http://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_Returnurl = route('payment.vnpay_return');
        $vnp_TmnCode = "TM8S3QVH"; // Mã website tại VNPAY 
        $vnp_HashSecret = "UTL00L1CV8BFF49PZ1R9GMW3XIUQFV7N"; // Chuỗi bí mật
        
        $vnp_TxnRef = $randomString; // Mã đơn hàng
        $vnp_OrderInfo = 'sdfdsf23';
        $vnp_OrderType = 'sdfsdfd12';
        $vnp_Amount = $data['total'] * 100; // Số tiền thanh toán, phải nhân với 100
        $vnp_Locale = 'VN';
        $vnp_BankCode = 'NCB';
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
    
        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );
    
        // Nếu có BankCode, thêm vào
        if (isset($vnp_BankCode) && $vnp_BankCode != "") {
            $inputData['vnp_BankCode'] = $vnp_BankCode;
        }
    
        // Sắp xếp các tham số theo thứ tự bảng chữ cái
        ksort($inputData);
    
        $query = "";
        $i = 0;
        $hashdata = "";
    
        // Tạo chuỗi hashdata cho chữ ký
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }
    
        // Tạo mã bảo mật cho URL
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
        $query .= 'vnp_SecureHash=' . $vnpSecureHash;
    
        // Tạo URL cuối cùng
        $vnp_Url .= "?" . $query;
        $order = new Order;
        $order->Order_code = $randomString;
        $order->status = 0;
        $order->user_id = $user_id;
        $order->username = Auth::user()->username;
        $order->email = Auth::user()->email;
        $order->phone = Auth::user()->phone;
        $order->address = Auth::user()->address;       
        
        $order->save();
        
        
        // Chuyển hướng đến VNPay
        header('Location: ' . $vnp_Url);
        exit();
    }
    public function vnpay_return(Request $request)
    {
        $vnp_SecureHash = $request->input('vnp_SecureHash');
        $vnp_TxnRef = $request->input('vnp_TxnRef'); 
        $vnp_ResponseCode = $request->input('vnp_ResponseCode');
        $order = Order::where('Order_code', $vnp_TxnRef)->first();
        if ($order) {
            if ($vnp_ResponseCode == '00') {
                $order->status = 2;
                $auth = auth('web')->user();
                foreach($auth->carts as $cart) {
                    $data1 = [
                        'order_id' => $order->id,
                        'product_id' => $cart->product_id,
                        'price' => $cart->price,
                        'quantity' => $cart->quantity,
                    ];
                    
                    order_details::create($data1);
                }
            } else {
                $auth = auth('web')->user();
                foreach($auth->carts as $cart) {
                    $data1 = [
                        'order_id' => $order->id,
                        'product_id' => $cart->product_id,
                        'price' => $cart->price,
                        'quantity' => $cart->quantity,
                    ];
                    
                    order_details::create($data1);
                }
                return redirect()->route('cart.index')->with('no', 'Thanh toán không thành công, vui lòng thử lại.');
            }
            $order->save();
            return redirect()->route('index')->with('yes', 'Thanh toán thành công!');
        } 
        else {
            return redirect()->route('cart.index')->with('error', 'Không tìm thấy đơn hàng.');
        }
    }
    
}