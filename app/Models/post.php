<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class post extends Model
{
    use HasFactory;
    // protected $fillable = [
    //     'title',
    //     'slug',
    //     'category_id',
    //     'subcategory_id',
    //     'user_id',
    //     'excerpt',
    //     'content',
    //     'featured_image',
    //     'gallery_image',
    //     'status'
    // ];

    public function category() {
    return $this->belongsTo(Category::class);
    }

    public function subcategory() {
        return $this->belongsTo(Subcategory::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function tags() {
        return $this->belongsToMany(Tag::class, 'post_tag');
    }

    protected $casts = [
        'created_at' => 'datetime', // এই লাইনটি নিশ্চিত করুন
        'updated_at' => 'datetime', // এই লাইনটিও নিশ্চিত করুন
        // যদি আপনার কাস্টম ডেট কলাম থাকে যেমন 'published_at', তাহলে সেটিও এখানে যুক্ত করুন:
        // 'published_at' => 'datetime',
    ];

    // public function comments() {
    //     return $this->hasMany(Comment::class);
    // }

    // public function likes() {
    //     return $this->hasMany(Like::class);
    // }

}
