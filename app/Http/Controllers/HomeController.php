<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Models\Category;
use App\Models\Product;
use App\Models\Starter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index() {
        $news_products = Product::orderBy('created_at', 'DESC')->limit(2)->get();
        $sale_products = Product::orderBy('sale_price', 'DESC')->where('sale_price', '>', 0)->limit(3)->get();
        $feature_products = Product::inRandomOrder()->limit(6)->get();
        $starter = Starter::where('status', 1)->get();
        return view('fe.home', compact('news_products', 'sale_products', 'feature_products', 'starter'));
    }

    public function category(Category $cat) {
        $products = $cat->products()->paginate(9);
        $news_products = Product::orderBy('created_at', 'DESC')->limit(3)->get();
        return view('fe.menu', compact('cat', 'products', 'news_products'));
    }
    public function product(Product $product) {
        $products = Product::where('category_id', $product->category_id)->limit(4)->get();

        return view('fe.product', compact('product', 'products'));
    }

    public function contact() {
        return view('fe.contact');
    }

    public function about(){
        return view('fe.about');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'contact' => 'required',
        ]);

        // Lấy dữ liệu từ form
        $data = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'contact' => $request->contact,
        ];

        // Gửi email
        Mail::to('duongthanhtri024@gmail.com')->send(new ContactMail($data));

        // Redirect với thông báo
        return redirect()->back()->with('yes', 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm.');
    }
}
