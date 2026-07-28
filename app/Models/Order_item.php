<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order_item extends Model
{
    use HasFactory;

    protected $table = "orders_items";
    protected $primaryKey = 'order_item_id';

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
        'tax',
        'subtotal',
        'shipping',
        'discount',
        'total',
        'active',
    ];

    public $timestamps = false;

    public function order(){
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function product() : HasOne
    {
        return $this->hasOne(Product::class, 'product_id');
    }

}
