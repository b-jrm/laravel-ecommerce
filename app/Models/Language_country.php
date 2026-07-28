<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Language_country extends Model
{
    use HasFactory;

    protected $table = "languages_countries";
    protected $primaryKey = 'language_country_id';

    protected $fillable = [
        'language_id',
        'country_id',
        'active',
    ];

    public $timestamps = false;

    public function languages(): MorphToMany
    {
        return $this->morphToMany(Language::class, 'language_id');
    }

    public function countries(): MorphToMany
    {
        return $this->morphToMany(Country::class, 'country_id');
    }
}
