<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Address extends Model
{
    use HasFactory;

    protected $table = "addresses";
    protected $primaryKey = 'address_id';

    protected $fillable = [
        'information_id',
        'firstname',
        'lastname',
        'name',
        'address',
        'parts',
        'description',
        'lat',
        'lng',
        'city_id',
        'location_id',
        'phone',
        'mobile',
        'active',
    ];

    public $timestamps = true;

    public function city() : HasOne
    {
        return $this->hasOne(City::class, 'city_id', 'city_id');
    }

    public function location() : HasOne
    {
        return $this->hasOne(Location::class, 'location_id', 'location_id');
    }

    public function information() : BelongsTo
    {
        return $this->belongsTo(Information::class, 'information_id', 'information_id');
    }

}
