<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOrderDetails extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function ProductOrder()
    {
        return $this->belongsTo(ProductOrder::class, 'order_id', 'order_id');
    }
}
