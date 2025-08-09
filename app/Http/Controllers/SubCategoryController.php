<?php

namespace App\Http\Controllers;

use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $categories = DB::table('categories')->get();
        $subcategories = DB::table('sub_categories')
            ->join('categories', 'sub_categories.category_id', '=', 'categories.id')
            ->select('sub_categories.*', 'categories.name as category_name')
            ->get();
        return view('backend.subcategory.index', compact('subcategories', 'categories'));
    }



     public function checkName(Request $request){
        $exists = DB::table('sub_categories')->where('name', $request->name)->exists();

        return response()->json(['exists' => $exists]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(){
        // $categories = DB::table('categories')->get();
        // return view('subcategories.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        $request->validate(
            [
            'name' => 'required|unique:sub_categories,name',
            'description' => 'nullable|string',
            ],

            [
            'name.unique' => 'এই নামটি ইতিমধ্যেই ব্যবহৃত হয়েছে। অন্য নাম দিন।',
            ]
        );

        DB::table('sub_categories')->insert([
        'category_id' => $request->category_id,
        'name' => $request->name,
        'slug' => Str::slug($request->name),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $notification = array('message' => 'SubCategory created successfully.', 'alert-type' => 'success');
    return redirect()->route('subcategory.index')->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(SubCategory $subCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id){
        $subcategories = DB::table('sub_categories')->where('id', $id)->first();
        $categories = DB::table('categories')->get();
        return view('backend.subcategory.edit', compact('subcategories', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id){
        DB::table('sub_categories')->where('id', $id)->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $notification = array('message' => 'SubCategory Updated successfully.', 'alert-type' => 'success');
        return redirect()->route('subcategory.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id){
        DB::table('sub_categories')->where('id', $id)->delete();
        $notification = array('message' => 'SubCategory Deleted successfully.', 'alert-type' => 'danger');
        return redirect()->route('subcategory.index')->with($notification);
    }
}
