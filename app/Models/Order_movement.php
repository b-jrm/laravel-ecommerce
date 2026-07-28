<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order_movement extends Model
{
    use HasFactory;

    protected $table = "orders_movements";
    protected $primaryKey = 'order_movement_id';

    protected $fillable = [
        'order_item_id',
        'reason',
    ];

    public $timestamps = true;

    public function order(){
        return $this->belongsTo(Order_item::class, 'order_item_id');
    }

}
