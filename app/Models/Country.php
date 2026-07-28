<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Country extends Model
{
    use HasFactory;

    protected $table = "countries";
    protected $primaryKey = 'country_id';

    protected $fillable = [
        'name',
        'code',
        'zip',
        'indicative',
        'continent_id',
        'active',
    ];

    public $timestamps = false;

    public function continent() : BelongsTo
    {
        return $this->belongsTo(Continent::class, 'continent_id', 'continent_id');
    }
}
