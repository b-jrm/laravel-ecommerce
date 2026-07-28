<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class City extends Model
{
    use HasFactory;

    protected $table = "cities";
    protected $primaryKey = 'city_id';

    protected $fillable = [
        'name',
        'zip',
        'indicative',
        'department_id',
        'country_id',
        'active',
    ];

    public $timestamps = false;

    public function department() : BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }
    
    public function country() : BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id', 'country_id');
    }
    
}
