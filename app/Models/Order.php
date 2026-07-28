<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = "orders";
    protected $primaryKey = 'order_id';

    protected $fillable = [
        'user_id',
        'created_at',
        'payment_at',
        'confirmed_at',
        'packed_at',
        'sent_at',
        'finished_at',
        'closed_at',
        'bill_firstname',
        'bill_lasttname',
        'bill_typedocument',
        'bill_numberdocument',
        'bill_address',
        'bill_country',
        'bill_state',
        'bill_city',
        'bill_location',
        'bill_phone',
        'ship_firstname',
        'ship_lasttname',
        'ship_address',
        'ship_country',
        'ship_state',
        'ship_city',
        'ship_location',
        'ship_phone',
    ];

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
