<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Category::orderBy('id', 'DESC')->paginate();
        return view('admin.category.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'status' => 'required',
        ]);

        $data = $request->only('name', 'status');
        $cate = Category::create($data);

        if($cate) {
            return redirect()->route('category.index')->with('yes', 'Thêm danh mục thành công');
        } else {
            return redirect()->route('category.index')->with('no', 'Thêm danh mục thất bại');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required',
            'status' => 'required',
        ]);
        
        if (Category::where('name', $request->name)->where('id', '!=', $category->id)->exists()) {
            return redirect()->back()->with('no', 'Cập nhật thất bại. danh mục vừa nhập đã sẵn có!');
        }

        $data = $request->only('name', 'status');
        if($category->update($data)) {
            return redirect()->route('category.index')->with('yes', 'Cập nhật danh mục thành công');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if($category->delete()) {
            return redirect()->route('category.index')->with('yes', 'Xoá danh mục thành công');
        } else {
            return redirect()->route('category.index')->with('no', 'Xóa thất bại');
        }
    }
}
