<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount_specification extends Model
{
    use HasFactory;

    protected $table = "discounts_specifications";
    protected $primaryKey = 'discount_specification_id';

    protected $fillable = [
        'discount_id',
        'specification_id',
        'active',
    ];

    public $timestamps = false;

    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class, 'discount_id');
    }

    public function specification(): BelongsTo
    {
        return $this->belongsTo(Specification::class, 'specification_id');
    }

}
