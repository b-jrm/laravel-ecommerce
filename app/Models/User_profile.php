<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class User_profile extends Model
{
    use HasFactory;

    protected $table = "users_profiles";
    protected $primaryKey = 'user_profile_id';

    protected $fillable = [
        'user_id',
        'profile_id',
        'active',
    ];

    public $timestamps = false;

    public function users(): MorphToMany
    {
        return $this->morphToMany(User::class, 'user_id');
    }

    public function profiles(): MorphToMany
    {
        return $this->morphToMany(Profile::class, 'profile_id');
    }
}
