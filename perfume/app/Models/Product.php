<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'stock',
        'category',
        'user_id'
    ];

    // The seller of the product
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Optional: If you want to access order items for this product
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
