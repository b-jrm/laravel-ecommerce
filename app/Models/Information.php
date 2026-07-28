<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Information extends Model
{
    use HasFactory;

    protected $table = "informations";
    protected $primaryKey = 'information_id';

    protected $fillable = [
        'user_id',
        'firstname',
        'lastname',
        'document_id',
        'numberdocument',
        'photo',
        'phone',
        'mobile',
        'birthdate',
        'gender',
        'language_id',
        'country_id',
        'city_id',
        'currency_id',
    ];

    public $timestamps = true;

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function document() : HasOne
    {
        return $this->hasOne(Document::class, 'document_id', 'document_id');
    }

    public function language() : HasOne
    {
        return $this->hasOne(Language::class, 'language_id', 'language_id');
    }

    public function currency() : HasOne
    {
        return $this->hasOne(Currency::class, 'currency_id', 'currency_id');
    }

    public function country() : HasOne
    {
        return $this->hasOne(Country::class, 'country_id', 'country_id');
    }

    public function city() : HasOne
    {
        return $this->hasOne(City::class, 'city_id', 'city_id');
    }

    public function addresses() : HasMany
    {
        return $this->hasMany(Address::class, 'information_id', 'information_id');
    }

}
