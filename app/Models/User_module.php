<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class User_module extends Model
{
    use HasFactory;

    protected $table = "users_modules";
    protected $primaryKey = 'user_module_id';

    protected $fillable = [
        'user_id',
        'module_id',
        'active',
    ];

    public $timestamps = false;

    public function users(): MorphToMany
    {
        return $this->morphToMany(User::class, 'user_id');
    }

    public function modules(): MorphToMany
    {
        return $this->morphToMany(Module::class, 'module_id');
    }
}
