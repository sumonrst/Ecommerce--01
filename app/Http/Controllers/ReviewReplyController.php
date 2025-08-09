<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ReviewReplyController extends Controller{

    public function store(Request $request){

        DB::table('review_replies')->insert([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'review_id' => $request->review_id,
            'review_replay_message' => $request->review_replay_message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Review submitted!');
    }

}
