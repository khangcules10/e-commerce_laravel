<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Starter;
use Illuminate\Http\Request;

class StarterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $data = Starter::orderBy('id', 'DESC')->paginate(10);
        return view('admin.starter.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        return view('admin.starter.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $request->validate([
            'starter_title' => 'required|min:2|max:150',
            'starter_description' => 'required',
            'starter_img' => 'required|file|mimes:png,jpg,jgeg,gif',
        ]);

        $data = $request->only('starter_title', 'starter_description', 'starter_img');

        $img_name = $request->starter_img->hashName();
        $request->starter_img->move(public_path('uploads/product'), $img_name);
        $data['starter_img'] = $img_name;
        
        if(Starter::create($data)) {
            return redirect()->route('starter.index')->with('yes', 'Thêm giao diện thành công');
        }
            return redirect()->back()->with('no', 'tao that bai');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Starter $starter) {
        return view('admin.starter.edit', compact('starter'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Starter $starter) {
        $request->validate([
            'starter_title' => 'required|min:2|max:150|unique:starters,starter_title,'.$starter->id,
            'starter_description' => 'required',
            'starter_img' => 'file|mimes:png,jpg,jgeg,gif',
        ]);

        $data = $request->only('starter_title', 'starter_description');

        if($request->has('starter_img')) {
            $img_name = $starter->starter_img;
            $image_path = public_path('uploads/product').'/'.$img_name;    
            if(file_exists($image_path)) {
                unlink($image_path);
            }
            $img_name = $request->starter_img->hashName();
            $request->starter_img->move(public_path('uploads/product'), $img_name);
            $data['starter_img'] = $img_name;    
        }

        if($starter->update($data)) {
            return redirect()->route('starter.index')->with('yes', 'Chỉnh sửa thành công');
        }
            return redirect()->back()->with('no', 'Chỉnh sửa thất bại');
    }

    public function toggleStatus($id)
    {
        // Lấy tất cả các starters có trạng thái hiển thị
        $currentActive = Starter::where('status', 1)->get();

        // Lấy starter được chọn
        $starter = Starter::findOrFail($id);

        if ($starter->status == 1) {
            // Nếu starter hiện đang hiển thị, giữ trạng thái hiển thị
            return redirect()->back()->with('yes', 'Starter này đã hiển thị.');
        } else {
            // Nếu starter đang bị ẩn, bật nó lên và tắt các starter khác
            foreach ($currentActive as $item) {
                $item->update(['status' => 0]);
            }
            $starter->update(['status' => 1]);

            return redirect()->back()->with('yes', 'Trạng thái đã được cập nhật.');
        }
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
                return redirect()->route('product.index')->with('yes', 'xoa thanh cong');
            }

        } else {
            if($product->delete()) {
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                return redirect()->route('product.index')->with('yes', 'xoa thanh cong');
            }
        }
        return redirect()->back()->with('no', 'xoa that bai');
    }
}
