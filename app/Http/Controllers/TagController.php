<?php

namespace App\Http\Controllers;

use App\Models\tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $tags = DB::table('tags')->get();
        return view('backend.post.tags.index', compact('tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(){
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        //dd($request->all());
        $request->validate(
            [
            'name' => 'required|unique:tags,name',
            'description' => 'nullable|string',
            ],

            [
            'name.unique' => 'এই নামটি ইতিমধ্যেই ব্যবহৃত হয়েছে। অন্য নাম দিন।',
            ]
        );

        DB::table('tags')->insert([
            'name'  => $request->name,
            'slug'  => Str::slug($request->name),
        ]);
        $notification = array('message' => 'Tags created successfully.', 'alert-type' => 'success');
        return redirect()->route('tags.index')->with($notification);

    }

    /**
     * Display the specified resource.
     */
    public function show(tag $tag)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tag $tag)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, tag $tag)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(tag $tag)
    {
        //
    }
}
