<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart_item_provider extends Model
{
    protected $table = "carts_items_providers";
    protected $primaryKey = 'cart_item_provider_id';

    protected $fillable = [
        'cart_id',
        'provider_id',
        'provider_name',
        'product_legado_id',
        'name',
        'sku',
        'upc',
        'type',
        'quantity',
        'price',
        'image',
        'active',
    ];

    public $timestamps = false;

    public function cart(){
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function provider() : HasOne
    {
        return $this->hasOne(Provider::class, 'provider_id');
    }
}
