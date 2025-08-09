<?php

namespace App\Http\Controllers;

use App\Models\post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $blogposts = DB::table('posts')
            ->leftJoin('categories', 'posts.category_id', '=', 'categories.id')
            ->leftJoin('sub_categories', 'posts.subcategory_id', '=', 'sub_categories.id')
            ->leftJoin('users', 'posts.user_id', '=', 'users.id')
            ->select('posts.*', 'categories.name as category_name', 'sub_categories.name as subcategory_name', 'users.name as user_name')
            ->get();
        return view('backend.post.index', compact('blogposts'));
    }

    /**
     * Show the form for creating a new resource.
     */



    /*  Post view Count */




    public function create(){
        $categories      = DB::table('categories')->get();
        $subcategories   = DB::table('sub_categories')->get();
        $tags   = DB::table('tags')->get();
        return view('backend.post.create', compact('categories','subcategories','tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        // dd($request->all());

         // Feature Image Upload with Prefix
        $featureImage = null;
        if ($request->hasFile('feature_image')) {
            $img = $request->file('feature_image');
            $filename = 'postfeature_' . Str::uuid() . '.' . $img->getClientOriginalExtension();  // <-- prefix added here
            $path = public_path('uploads/products/' . $filename);
            Image::make($img)->resize(800, 800)->save($path);
            $featureImage = 'uploads/products/' . $filename;
        }

        // Gallery Images Upload with Prefix
        $galleryImages = [];
        if ($request->hasFile('gallery_image')) {
            foreach ($request->file('gallery_image') as $image) {
                $filename = 'postgallery_' . Str::uuid() . '.' . $image->getClientOriginalExtension();  // <-- prefix added here
                $path = public_path('uploads/products/' . $filename);
                Image::make($image)->resize(800, 800)->save($path);
                $galleryImages[] = 'uploads/products/' . $filename;
            }
        }

        $postId = DB::table('posts')->insertGetId([
        'title'              => $request->title,
        'slug'              => Str::slug($request->title),
        'category_id'       => $request->category_id,
        'subcategory_id'    => $request->subcategory_id,
        'user_id'           => $request->user_id,
        'excerpt'          => $request->excerpt,
        'content'           => $request->description,
        'featured_image'    => $featureImage,
        'gallery_image'      => json_encode($galleryImages),
        'created_at'        => now(),
        'updated_at'        => now(),
        ]);



        if ($request->has('tags') && is_array($request->tags)) { // Checking for 'tags' as per form's name attribute
            foreach ($request->tags as $tagId) { // Iterate over the 'tags' array
                // Ensure the tagId is valid (e.g., numeric) before inserting
                if (is_numeric($tagId)) {
                    DB::table('post_tag')->insert([
                        'post_id'    => $postId,
                        'tag_id'     => $tagId,

                    ]);
                }
            }
        }

        $notification = array('message' => 'Post created successfully.', 'alert-type' => 'success');
        return redirect()->route('post.index')->with($notification);

    }

    /**
     * Display the specified resource.
     */
    public function show(post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id){

        $post = DB::table('posts')->where('id', $id)->first();
        $categories = DB::table('categories')->get();
        $subcategories = DB::table('sub_categories')->get();
        $users = DB::table('users')->get();
        $tags   = DB::table('tags')->get();
        $post_tags = DB::table('post_tag')
            ->where('post_id', $post->id)
            ->pluck('tag_id')
            ->toArray();

        return view('backend.post.edit', compact('post', 'categories', 'subcategories', 'users','tags','post_tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id){

        $post = DB::table('posts')->where('id', $id)->first();

        // Handle featured image
        $featuredPath = $post->featured_image;
        if ($request->hasFile('featured_image')) {
            if ($featuredPath && File::exists(public_path($featuredPath))) {
                File::delete(public_path($featuredPath));
            }
            $file = $request->file('featured_image');
            $name = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $name);
            $featuredPath = 'uploads/posts/' . $name;
        }

        // Handle gallery images
        $galleryPaths = [];
        if ($request->hasFile('gallery_image')) {
            if ($post->gallery_image) {
                foreach (json_decode($post->gallery_image) as $img) {
                    if (File::exists(public_path($img))) {
                        File::delete(public_path($img));
                    }
                }
            }

            foreach ($request->file('gallery_image') as $image) {
                $gname = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/posts/gallery'), $gname);
                $galleryPaths[] = 'uploads/posts/gallery/' . $gname;
            }
        } else {
            $galleryPaths = json_decode($post->gallery_image ?? '[]');
        }

        // Update post record
        DB::table('posts')->where('id', $id)->update([
            'title' => $request->title,
            'slug' => $request->slug ?? Str::slug($request->title) . '-' . uniqid(),
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'user_id' => $request->user_id,
            'excerpt' => $request->excerpt,
            'content' => $request->description,
            'featured_image' => $featuredPath,
            'gallery_image' => json_encode($galleryPaths),
            'updated_at' => now(),
        ]);

        // Update tags (many-to-many)
        DB::table('post_tag')->where('post_id', $id)->delete();
        if ($request->has('tags')) {
            foreach ($request->tags as $tagId) {
                DB::table('post_tag')->insert([
                    'post_id' => $id,
                    'tag_id' => $tagId,
                ]);
            }
        }

        $notification = array('message' => 'Post Update successfully.', 'alert-type' => 'success');
        return redirect()->route('post.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id){
        $post = DB::table('posts')->where('id',$id)->first();

        if ($post->featured_image && File::exists(public_path($post->featured_image))) {
            File::delete(public_path($post->featured_image));
        }

        if ($post->gallery_image) {
            foreach (json_decode($post->gallery_image) as $img) {
                if (file_exists(public_path($img))) {
                    unlink(public_path($img));
                }
            }
        }
        DB::table('posts')->where('id', $id)->delete();
        $notification = array('message' => 'Post Delete successfully.', 'alert-type' => 'danger');
        return redirect()->route('post.index')->with($notification);
    }

     public function getSubcategories($category_id){
        $subcategories = DB::table('sub_categories')
            ->where('category_id', $category_id)
            ->select('id', 'name')
            ->get();

        return response()->json($subcategories);
    }


}
