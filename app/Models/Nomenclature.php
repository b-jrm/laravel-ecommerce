<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nomenclature extends Model
{
    protected $table = "nomenclatures";
    protected $primaryKey = 'nomenclature_id';

    protected $fillable = [
        'abbrv',
        'name',
        'country_id',
        'active',
    ];

    public $timestamps = false;

    public function country(){
        return $this->belongsTo(Country::class, 'country_id');
    }
}
