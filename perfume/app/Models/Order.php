<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total',
        'status'
    ];

    // Buyer
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Products in this order
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
