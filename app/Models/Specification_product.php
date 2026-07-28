<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specification_product extends Model
{
    use HasFactory;

    protected $table = "specifications_products";
    protected $primaryKey = 'specification_product_id';

    protected $fillable = [
        'specification_id',
        'product_id',
        'value',
        'active',
    ];

    public $timestamps = false;

    public function specifications(): MorphToMany
    {
        return $this->morphToMany(Specification::class, 'specification_id');
    }

    public function products(): MorphToMany
    {
        return $this->morphToMany(Product::class, 'product_id');
    }

}
