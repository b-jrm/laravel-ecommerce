<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Profile_module extends Model
{
    use HasFactory;

    protected $table = "profiles_modules";
    protected $primaryKey = 'profile_module_id';

    protected $fillable = [
        'profile_id',
        'module_id',
        'active',
    ];

    public $timestamps = false;

    public function profiles(): MorphToMany
    {
        return $this->morphToMany(User::class, 'profile_id');
    }

    public function modules(): MorphToMany
    {
        return $this->morphToMany(Module::class, 'module_id');
    }
}
