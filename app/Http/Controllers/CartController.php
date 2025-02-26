<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index() {
        return view('fe.cart');
    }

    public function add(Product $product, Request $req) {
        $quantity = $req->quantity ? floor($req->quantity) : 1;
        $user_id = auth('web')->id();
        $cartExist = Cart::where([
            'user_id' => $user_id,
            'product_id' => $product->id
        ])->first();
        
        if($cartExist) {
            Cart::where([
                'user_id' => $user_id,
                'product_id' => $product->id
            ])->increment('quantity', $quantity);

            return redirect()->back()->with('yes','Đã thêm vào giỏ hàng!');
        } else {
            $data = [
                'user_id' => auth('web')->id(),
                'product_id' => $product->id,
                'price' => $product->sale_price ? $product->sale_price : $product->price,
                'quantity' => $quantity
            ];

            if(Cart::create($data)){
                return redirect()->back()->with('yes','Đã thêm vào giỏ hàng!');
            }
        }
        return redirect()->back()->with('no','Không thêm được!');
    }

    public function update(Product $product, Request $req) {
        $quantity = $req->quantity ? floor($req->quantity) : 1;
        $user_id = auth('web')->id();
        $cartExist = Cart::where([
            'user_id' => $user_id,
            'product_id' => $product->id
        ])->first();
        
        if($cartExist) {
            Cart::where([
                'user_id' => $user_id,
                'product_id' => $product->id
            ])->update([
                'quantity' => $quantity,
            ]);
            return redirect()->route('cart.index')->with('yes','Cập nhật giỏ hàng thành công!');
        } 
        return redirect()->back()->with('no','Cập nhật thất bại!');

    }

    public function delete($product_id) {
        $user_id = auth('web')->id();
        $cartItem = Cart::where([
            'user_id' => $user_id,
            'product_id' => $product_id
        ])->delete();
        
        if($cartItem) {
            return redirect()->back()->with('yes','Xóa thành công!');
        } else {
            return redirect()->back()->with('no','Xóa thất bại!');
        }
    }

    public function clear() {
        $user_id = auth('web')->id();
        $cartItem = Cart::where([
            'user_id' => $user_id,
        ])->delete();
        if($cartItem) {
            return redirect()->back()->with('yes','Xóa thành công!');
        }
            return redirect()->back()->with('no','co loi xay ra');
    }


}
