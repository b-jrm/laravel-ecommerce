<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order_item_provider extends Model
{
    protected $table = "orders_items_providers";
    protected $primaryKey = 'order_item_provider_id';

    protected $fillable = [
        'order_id',
        'provider_id',
        'product_legado_id',
        'name',
        'sku',
        'upc',
        'type',
        'quantity',
        'price',
        'tax',
        'subtotal',
        'shipping',
        'discount',
        'total',
        'image',
        'active',
    ];

    public $timestamps = false;

    public function order(){
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function provider() : HasOne
    {
        return $this->hasOne(Provider::class, 'provider_id');
    }
}
