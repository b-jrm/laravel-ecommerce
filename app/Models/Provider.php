<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    use HasFactory;

    protected $table = "providers";
    protected $primaryKey = 'provider_id';

    protected $fillable = [
        'user_id',
        'name',
        'logo',
        'nit',
        'active',
    ];

    public $timestamps = false;

    public function user() : HasOne
    {
        return $this->hasOne(User::class, 'user_id');
    }

}
