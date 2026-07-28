<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory;

    protected $table = "departments";
    protected $primaryKey = 'department_id';

    protected $fillable = [
        'name',
        'zip',
        'indicative',
        'country_id',
        'active',
    ];

    public $timestamps = false;

    public function country() : BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id', 'country_id');
    }
}
