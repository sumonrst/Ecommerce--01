<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\post;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class WebsiteController extends Controller{

    public function website(){
        $foods = DB::table('products')
        ->join('categories', 'products.category_id', '=', 'categories.id' )
        ->select('products.*', 'categories.name as category_name', 'categories.slug')
        ->get();
        $blogposts = DB::table('posts')
            ->leftJoin('categories', 'posts.category_id', '=', 'categories.id')
            ->leftJoin('sub_categories', 'posts.subcategory_id', '=', 'sub_categories.id')
            ->leftJoin('users', 'posts.user_id', '=', 'users.id')
            ->select(
                'posts.*',
                'categories.name as category_name',
                'sub_categories.name as subcategory_name',
                'users.name as user_name',
                'posts.views'
                )
            ->get();
        $uniquecategories = $foods->unique('category_id');
        $latest_products = DB::table('products')->limit(3)->get();

        return view('welcome', compact('foods', 'uniquecategories', 'latest_products','blogposts'));
    }






    //_________Single Product Show __________//


    public function singleproduct($id){

        $singleproducts = DB::table('products')->where('id', $id)->first();
        $relatedProducts = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->where('products.category_id', $singleproducts->category_id)
            ->where('products.id', '!=', $singleproducts->id)
            ->limit(4)
            ->get();
        return view('frontend.partials.single-product', compact('singleproducts', 'relatedProducts'));
    }
    public function singleBlogpost($id){
        $singleblogposts = DB::table('posts')->where('id', $id)->first();
        DB::table('posts')->where('id', $id)->increment('views');

        $recentposts = DB::table('posts')
            ->leftJoin('categories', 'posts.category_id', '=', 'categories.id')
            ->leftJoin('sub_categories', 'posts.subcategory_id', '=', 'sub_categories.id')
            ->leftJoin('users', 'posts.user_id', '=', 'users.id')
            ->select('posts.*', 'categories.name as category_name', 'sub_categories.name as subcategory_name', 'users.name as user_name')
            ->limit(3)->get();

        $post_related_tags = DB::table('tags')
            ->join('post_tag', 'tags.id', '=', 'post_tag.tag_id')
            ->where('post_tag.post_id', $id)
            ->select('tags.*')
            ->get();

        foreach ($recentposts as $post) {
            $post->short_content = Str::words($post->title, 4, '...');
        }

        return view('frontend.partials.blog-single', compact('singleblogposts','recentposts','post_related_tags'));
    }



















}
