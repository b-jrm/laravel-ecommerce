<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount_product extends Model
{
    use HasFactory;

    protected $table = "discounts_products";
    protected $primaryKey = 'discount_product_id';

    protected $fillable = [
        'discount_id',
        'product_id',
        'active',
    ];

    public $timestamps = false;

    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class, 'discount_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

}
