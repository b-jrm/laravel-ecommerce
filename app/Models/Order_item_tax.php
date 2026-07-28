<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order_item_tax extends Model
{
    use HasFactory;

    protected $table = "orders_items_taxes";
    protected $primaryKey = 'order_item_tax_id';

    protected $fillable = [
        'order_item_id',
        'tax_id',
        'active',
    ];

    public $timestamps = false;

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(Order_item::class, 'order_item_id');
    }

    public function tax(): BelongsTo
    {
        return $this->belongsTo(Tax::class, 'tax_id');
    }

}
