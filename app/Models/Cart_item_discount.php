<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart_item_discount extends Model
{
    use HasFactory;

    protected $table = "carts_items_discounts";
    protected $primaryKey = 'cart_item_discount_id';

    protected $fillable = [
        'cart_item_id',
        'discount_id',
        'active',
    ];

    public $timestamps = false;

    public function cart_item(): BelongsTo
    {
        return $this->belongsTo(Cart_item::class, 'cart_item_id');
    }

    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class, 'discount_id');
    }

}
