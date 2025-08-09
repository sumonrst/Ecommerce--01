<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {

    //     $reviews = DB::table('reviews')
    //         ->join('users', 'reviews.user_id', '=', 'users.id')
    //         ->join('products', 'reviews.product_id', '=', 'products.id')
    //         ->select('reviews.*', 'users.name as user_name', 'products.productname')
    //         ->orderBy('reviews.id', 'desc')
    //         ->get();

    //     //return view('reviews.index', compact('reviews'));
    //     return view('frontend.partials.single-product', compact('reviews'));
    // }


    public function index(){
    // $reviewsggg = DB::table('reviews')
    //     ->rightJoin('users', 'reviews.user_id', '=', 'users.id')
    //     ->rightJoin('products', 'reviews.product_id', '=', 'products.id')
    //     ->select('reviews.*', 'users.name as user_name', 'products.name as products_name')
    //     ->orderBy('reviews.id', 'desc')
    //     ->get();

    // return view('frontend.partials.single-product', compact('reviewsggg'));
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
    public function ReviewStore(Request $request)
    {

        // $product = DB::table('products')->find($id);
        // dd($product);

        DB::table('reviews')->insert([
            'product_id' => $request->product_id,
            'user_id' => Auth::id(),
            'review_title' => $request->review_title,
            'rating' => $request->rating,
            'review_message' => $request->review_message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Review submitted!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Review $review)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Review $review)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Review $review)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        //
    }
}
