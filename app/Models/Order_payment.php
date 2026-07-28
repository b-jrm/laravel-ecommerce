<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order_payment extends Model
{
    use HasFactory;

    protected $table = "orders_payments";
    protected $primaryKey = 'order_payment_id';

    protected $fillable = [
        'pay_price',
        'pay_confirmed',
        'pay_canceled',
        'order_id',
        'payment_method_id',
        'active',
    ];

    public $timestamps = false;

    public function order(){
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function payment_method() : HasOne
    {
        return $this->hasOne(Payment_method::class, 'payment_method_id');
    }
}
