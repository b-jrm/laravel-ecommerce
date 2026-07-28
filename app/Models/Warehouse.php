<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $table = "warehouses";
    protected $primaryKey = 'warehouse_id';

    protected $fillable = [
        'own',
        'name',
        'phone',
        'address_id',
        'provider_id',
        'active',
    ];

    public $timestamps = false;

    public function address() : HasOne
    {
        return $this->hasOne(Address::class, 'address_id');
    }

    public function provider() 
    {
        return $this->belongTo(Provider::class, 'provider_id');
    }

}
