<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Currency_country extends Model
{
    use HasFactory;

    protected $table = "currencies_countries";
    protected $primaryKey = 'currency_country_id';

    protected $fillable = [
        'currency_id',
        'country_id',
        'active',
    ];

    public $timestamps = false;

    public function currencies(): MorphToMany
    {
        return $this->morphToMany(Currency::class, 'currency_id');
    }

    public function countries(): MorphToMany
    {
        return $this->morphToMany(Country::class, 'country_id');
    }
}
