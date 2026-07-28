<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment_method extends Model
{
    use HasFactory;

    protected $table = "payments_methods";
    protected $primaryKey = 'payment_method_id';

    protected $fillable = [
        'name',
        'active',
    ];

    public $timestamps = false;
    
}
