<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    use HasFactory;

    protected $table = "discounts";
    protected $primaryKey = 'discount_id';

    protected $fillable = [
        'name',
        'description',
        'date_start',
        'date_end',
        'image',
        'label',
        'percentage',
        'price',
        'column_apply_for',
        'is_combinable',
        'active',
    ];

    public $timestamps = false;

}
