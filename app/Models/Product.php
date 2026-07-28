<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = "products";
    protected $primaryKey = 'product_id';

    protected $fillable = [
        'name',
        'sku',
        'upc',
        'type',
        'measure_id',
        'category_id',
        'description',
        'units',
        'width',
        'height',
        'long',
        'weight',
        'price',
        'tax',
        'images',
        'active',
    ];

    public $timestamps = false;

    public function measure() 
    {
        return $this->hasOne(Measure::class, 'measure_id');
    }

    public function category() 
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

}
