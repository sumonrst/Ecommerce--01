<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $brands = DB::table('brands')->get();
        return view('backend.category.brand.index', compact('brands'));
    }


    //____________Ajax Validation Name Check_____________//
    // public function checkName(Request $request){
    //     $exists = DB::table('brands')->where('brand', $request->brand_name)->exists();

    //     return response()->json(['exists' => $exists]);
    // }

    public function checkName(Request $request) {
    $request->validate([
        'brand_name' => 'required|string'
    ]);

    $exists = DB::table('brands')
                ->where('brand', $request->brand_name)
                ->exists();

    return response()->json(['exists' => $exists]);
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
            'brand_name' => 'required|unique:brands,brand',
            ],

            [
            'brand_name.unique' => 'এই নামটি ইতিমধ্যেই ব্যবহৃত হয়েছে। অন্য নাম দিন।',
            ]
        );

        DB::table('brands')->insert([
            'brand' => $request->brand_name,
            'brand_slug' => Str::slug($request->brand_name),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $notification = array('message' => 'Brand created successfully.', 'alert-type' => 'success');
        return redirect()->route('brand.index')->with($notification);
    }

    /**
     * Display the specified resource.
     */
    public function show(Brand $brand)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id){
        $brands =DB::table('brands')->where('id', $id)->first();
        return view('backend.category.brand.edit', compact('brands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id){

        DB::table('brands')->where('id', $id)->update([
            'brand' => $request->brand_name,
            'brand_slug' => Str::slug($request->brand_name),
            'updated_at' => now(),
        ]);
        $notification = array('message' => 'Brand Updated successfully.', 'alert-type' => 'success');
        return redirect()->route('brand.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id){
        DB::table('brands')->where('id', $id)->delete();
        $notification = array('message' => 'Brand Deleted successfully.', 'alert-type' => 'danger');
        return redirect()->route('brand.index')->with($notification);
    }


}
