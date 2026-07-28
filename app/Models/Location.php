<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Location extends Model
{
    use HasFactory;

    protected $table = "locations";
    protected $primaryKey = 'location_id';

    protected $fillable = [
        'name',
        'zip',
        'city_id',
        'active',
    ];

    public $timestamps = false;

    public function city() : BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id', 'city_id');
    }
    
}
