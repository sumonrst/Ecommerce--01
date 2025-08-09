<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug ',
        'description',
    ];

    //_________Category Post Count Number Show__________//
    public function posts()
    {
        return $this->hasMany(Post::class, 'category_id');
    }
}
