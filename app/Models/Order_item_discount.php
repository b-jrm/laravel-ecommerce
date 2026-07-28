<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order_item_discount extends Model
{
    use HasFactory;

    protected $table = "orders_items_discounts";
    protected $primaryKey = 'order_item_discount_id';

    protected $fillable = [
        'order_item_id',
        'discount_id',
        'active',
    ];

    public $timestamps = false;

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(Order_item::class, 'order_item_id');
    }

    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class, 'discount_id');
    }

}
