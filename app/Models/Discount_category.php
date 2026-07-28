<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount_category extends Model
{
    use HasFactory;

    protected $table = "discounts_categories";
    protected $primaryKey = 'discount_category_id';

    protected $fillable = [
        'discount_id',
        'category_id',
        'active',
    ];

    public $timestamps = false;

    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class, 'discount_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

}
