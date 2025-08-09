<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $categorys = DB::table('categories')->get();
        return view('backend.category.index', compact('categorys'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        $request->validate(
            [
            'name' => 'required|unique:categories,name',
            'description' => 'nullable|string',
            ],

            [
            'name.unique' => 'এই নামটি ইতিমধ্যেই ব্যবহৃত হয়েছে। অন্য নাম দিন।',
            ]
        );

        DB::table('categories')->insert([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->cat_description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $notification = array('message' => 'Category created successfully.', 'alert-type' => 'success');
        return redirect()->route('category.index')->with($notification);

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
    public function edit($id){
        $category = DB::table('categories')->where('id', $id)->first();
        return view('backend.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id){
        $request->validate(
            [
            'name' => 'required|unique:categories,name',
            'description' => 'nullable|string',
            ],

            [
            'name.unique' => 'এই নামটি ইতিমধ্যেই ব্যবহৃত হয়েছে। অন্য নাম দিন।',
            ]
        );

        DB::table('categories')->where('id', $id)->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->cat_description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $notification = array('message' => 'Category Updated successfully.', 'alert-type' => 'success');
        return redirect()->route('category.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id){
        DB::table('categories')->where('id', $id)->delete();
        $notification = array('message' => 'Category Deleted successfully.', 'alert-type' => 'danger');
        return redirect()->route('category.index')->with($notification);
    }
}
