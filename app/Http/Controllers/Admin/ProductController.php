<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\product_images;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $data = Product::orderBy('id', 'DESC')->paginate(10);
        return view('admin.product.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        $cats = Category::orderBy('name', 'DESC')->select('id', 'name')->get();
        return view('admin.product.create', compact('cats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|min:2|max:150|unique:products',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|lt:price',
            'img' => 'required|file|mimes:png,jpg,jgeg,gif',
            'category_id' => 'required|exists:categories,id'
        ]);

        $data = $request->only('name', 'price', 'sale_price', 'category_id', 'description', 'quantity','status');

        $img_name = $request->img->hashName();
        $request->img->move(public_path('uploads/product'), $img_name);
        $data['image'] = $img_name;
        
        if($product = Product::create($data)) {
            
            if($request->has('other_img')) {
                foreach($request->other_img as $img) {
                    $other_img_name = $img->hashName();
                    $img->move(public_path('uploads/product'), $other_img_name);

                    product_images::create([
                        'image' => $other_img_name,
                        'product_id' => $product->id,
                    ]);
                }
            }
            return redirect()->route('product.index')->with('yes', 'Tạo sản phẩm thành công!');
        }
            return redirect()->back()->with('no', 'tao that bai');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product) {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product) {
        $cats = Category::orderBy('name', 'DESC')->select('id', 'name')->get();
        return view('admin.product.edit', compact('cats', 'product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product) {
        $request->validate([
            'name' => 'required|min:3|max:150|unique:products,name,'.$product->id,
            'description' => 'nullable',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|lt:price',
            'img' => 'file|mimes:png,jpg,jgeg,gif',
            'category_id' => 'required|exists:categories,id'
        ]);

        $data = $request->only('name', 'price', 'sale_price', 'category_id', 'description', 'quantity','status');

        if($request->has('img')) {
            $img_name = $product->image;
            $image_path = public_path('uploads/product').'/'.$img_name;    
            if(file_exists($image_path)) {
                unlink($image_path);
            }
            $img_name = $request->img->hashName();
            $request->img->move(public_path('uploads/product'), $img_name);
            $data['image'] = $img_name;    
        }

        if($product->update($data)) {
            if($request->has('other_img')) {
                if($product->images->count() > 0) {
                    foreach($product->images as $img) {
                        $other_image = $img->image;
                        $other_image_path = public_path('uploads/product').'/'.$other_image;
                        if(file_exists($other_image_path)) {
                            unlink($other_image_path);
                        }
                    }
                }
                product_images::where('product_id', $product->id)->delete();
                foreach($request->other_img as $img) {
                    $other_img_name = $img->hashName();
                    $img->move(public_path('uploads/product'), $other_img_name);

                    product_images::create([
                        'image' => $other_img_name,
                        'product_id' => $product->id,
                    ]);
                }
            }

            return redirect()->route('product.index')->with('yes', 'Chỉnh sửa thành công');
        }
            return redirect()->back()->with('no', 'Chỉnh sửa thất bại');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product) {
        $img_name = $product->image;
        $image_path = public_path('uploads/product').'/'.$img_name;
        if($product->images->count() > 0) {
            foreach($product->images as $img) {
                $other_image = $img->image;
                $other_image_path = public_path('uploads/product').'/'.$other_image;
                if(file_exists($other_image_path)) {
                    unlink($other_image_path);
                }
            }
            product_images::where('product_id', $product->id)->delete();

            if($product->delete()) {
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                return redirect()->route('product.index')->with('yes', 'Xóa thành công');
            }

        } else {
            if($product->delete()) {
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                return redirect()->route('product.index')->with('yes', 'Xóa thành công');
            }
        }
        return redirect()->back()->with('no', 'xoa that bai');
    }

    public function destroyImage(product_images $image) {
        $img_name = $image->image;
        if($image->delete()) {
            $image_path = public_path('uploads/product').'/'.$img_name;
            if(file_exists($image_path)) {
                unlink($image_path);
            }
            return redirect()->back()->with('yes', 'Xóa ảnh thành công');
        }
        return redirect()->back()->with('no', 'xoa that bai');
    }

}
