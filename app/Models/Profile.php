<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $table = "profiles";
    protected $primaryKey = 'profile_id';

    protected $fillable = [
        'name',
        'permissions',
        'active',
    ];

    public $timestamps = false;

}
