<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart_item_tax extends Model
{
    use HasFactory;

    protected $table = "carts_items_taxes";
    protected $primaryKey = 'cart_item_tax_id';

    protected $fillable = [
        'cart_item_id',
        'tax_id',
        'active',
    ];

    public $timestamps = false;

    public function cart_item(): BelongsTo
    {
        return $this->belongsTo(Cart_item::class, 'cart_item_id');
    }

    public function tax(): BelongsTo
    {
        return $this->belongsTo(Tax::class, 'tax_id');
    }

}
