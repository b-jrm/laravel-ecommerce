<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cart extends Model
{
    use HasFactory;

    protected $table = "carts";
    protected $primaryKey = 'cart_id';

    protected $fillable = [
        'user_id',
        'bridge',
        'bill_address_id',
        'ship_address_id',
        'payment_method_id',
    ];

    public $timestamps = true;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function billing(): HasOne
    {
        return $this->hasOne(Address::class, 'address_id', 'bill_address_id');
    }

    public function shipping(): HasOne
    {
        return $this->hasOne(Address::class, 'address_id', 'ship_address_id');
    }

    public function paymentMethod(): HasOne
    {
        return $this->hasOne(Payment_method::class, 'payment_method_id');
    }

}
