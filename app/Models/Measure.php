<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Measure extends Model
{
    use HasFactory;

    protected $table = "measures";
    protected $primaryKey = 'measure_id';

    protected $fillable = [
        'symbol',
        'name',
    ];

    public $timestamps = false;

}
