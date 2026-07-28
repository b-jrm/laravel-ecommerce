<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Profile_submodule extends Model
{
    use HasFactory;

    protected $table = "profiles_submodules";
    protected $primaryKey = 'profile_submodule_id';

    protected $fillable = [
        'profile_id',
        'submodule_id',
        'active',
    ];

    public $timestamps = false;

    public function profiles(): MorphToMany
    {
        return $this->morphToMany(User::class, 'profile_id');
    }

    public function submodules(): MorphToMany
    {
        return $this->morphToMany(Submodule::class, 'submodule_id');
    }
}
