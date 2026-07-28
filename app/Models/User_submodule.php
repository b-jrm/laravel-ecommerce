<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class User_submodule extends Model
{
    use HasFactory;

    protected $table = "users_submodules";
    protected $primaryKey = 'user_submodule_id';

    protected $fillable = [
        'user_id',
        'submodule_id',
        'active',
    ];

    public $timestamps = false;

    public function users(): MorphToMany
    {
        return $this->morphToMany(User::class, 'user_id');
    }

    public function submodules(): MorphToMany
    {
        return $this->morphToMany(Submodule::class, 'submodule_id');
    }
}
