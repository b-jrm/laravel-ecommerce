<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specification extends Model
{
    use HasFactory;

    protected $table = "specifications";
    protected $primaryKey = 'specification_id';

    protected $fillable = [
        'name',
        'active',
    ];

    public $timestamps = false;

}
