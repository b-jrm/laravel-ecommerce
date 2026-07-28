<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kardex extends Model
{
    use HasFactory;

    protected $table = "kardex";
    protected $primaryKey = 'kardex_id';

    protected $fillable = [
        'product_id',
        'section_id',
        'quantity',
        'add',
        'price_by_unit',
        'active',
    ];

    public $timestamps = true;

    public function product() : HasOne
    {
        return $this->hasOne(Product::class, 'product_id');
    }

    public function section() : HasOne
    {
        return $this->hasOne(Section::class, 'section_id');
    }
}
