<?php

namespace App\Http\Controllers;

use App\Models\ChildCategory;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ChildCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $categories = DB::table('categories')->get();
        $subcategories = DB::table('sub_categories')->get();
        $childcategories =DB::table('child_categories')
            ->join('categories', 'child_categories.category_id', '=', 'categories.id')
            ->join('sub_categories', 'child_categories.subcategory_id', '=', 'sub_categories.id')
            ->select('child_categories.*', 'categories.name as cat_name', 'sub_categories.name as subcat_name')
            ->get();
        return view('backend.category.childcategory.index', compact('childcategories', 'categories', 'subcategories'));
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
            'child_cat_name' => 'required|unique:child_categories,child_cat_name',
            'category_id' => 'required|:categories,id',
            'subcategory_id' => 'required|:sub_categories,id',
            ],

            [
            'category_id.required' => 'তুমি ক্যাটাগরি নাম সিলেক্ট করনি',
            'subcategory_id.required' => 'তুমি সাবক্যাটাগরি নাম সিলেক্ট করনি ',
            'child_cat_name.unique' => 'এই নামটি ইতিমধ্যেই ব্যবহৃত হয়েছে। অন্য নাম দিন।',
            ]
        );
        DB::table('child_categories')->insert([
            'category_id' =>$request->category_id,
            'subcategory_id' =>$request->subcategory_id,
            'child_cat_name' => $request->child_cat_name,
            'child_cat_slug' => Str::slug($request->child_cat_name),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $notification = array('message' => 'Child Category created successfully.', 'alert-type' => 'success');
        return redirect()->route('childcategories.index')->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(ChildCategory $childCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id){
        $childcategories = DB::table('child_categories')->where('id', $id)->first();
        $categories = DB::table('categories')->get();
        $subcategories = DB::table('sub_categories')->get();
        return view('backend.category.childcategory.edit', compact('childcategories', 'categories', 'subcategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id){
        DB::table('child_categories')->where('id', $id)->update([
            'category_id'       =>$request->category_id,
            'subcategory_id'    =>$request->subcategory_id,
            'child_cat_name'    =>$request->child_cat_name,
            'child_cat_slug'    =>Str::slug($request->child_cat_name),
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        $notification = array('message' => 'Child Category Updated successfully.', 'alert-type' => 'success');
        return redirect()->route('childcategories.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id){
        DB::table('child_categories')->where('id', $id)->delete();
        $notification = array('message' => 'Child Category Deleted successfully.', 'alert-type' => 'danger');
        return redirect()->route('childcategories.index')->with($notification);
    }
}
